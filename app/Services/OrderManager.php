<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Changes an admin makes to an order after it was placed. */
class OrderManager
{
    public function setStage(Order $order, int $stage, Admin $admin): bool
    {
        return DB::transaction(function () use ($order, $stage, $admin) {
            $order = $this->lock($order);

            if ($order->stage === $stage) {
                return false;
            }

            $order->stage = $stage;

            // Cash is collected at the door.
            if ($stage === Order::DELIVERED && $order->payment_method === 'Cash on delivery' && $order->payment_status === 'unpaid') {
                $order->payment_status = 'paid';
            }

            $order->save();
            $this->log($order, 'Status changed to '.Order::STAGES[$stage], $admin);

            return true;
        });
    }

    public function cancel(Order $order, Admin $admin): void
    {
        DB::transaction(function () use ($order, $admin) {
            $order = $this->lock($order);

            if ($order->stage === Order::DELIVERED) {
                throw ValidationException::withMessages(['order' => 'A delivered order cannot be cancelled.']);
            }

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    $qty = (int) $item->qty;
                    Product::withTrashed()->whereKey($item->product_id)->update([
                        'stock' => DB::raw('stock + '.($item->took_stock ? $qty : 0)),
                        'sold_count' => DB::raw("CASE WHEN sold_count >= {$qty} THEN sold_count - {$qty} ELSE 0 END"),
                    ]);
                }
            }

            if ($order->coupon_code) {
                Coupon::where('code', $order->coupon_code)->where('used_count', '>', 0)->decrement('used_count');
            }

            $order->update(['cancelled_at' => now()]);
            $this->log($order, 'Order cancelled and stock returned', $admin);
        });

        CatalogFeed::forget();
    }

    public function setPayment(Order $order, string $status, ?string $reference, ?string $note, Admin $admin): void
    {
        $changed = $order->payment_status !== $status;
        $order->update(['payment_status' => $status, 'payment_reference' => $reference, 'admin_note' => $note]);

        if ($changed) {
            $this->log($order, 'Payment marked '.mb_strtolower(Order::PAYMENT_STATUSES[$status]), $admin);
        }
    }

    /** Reads the order again under a lock; a cancelled order is final. */
    private function lock(Order $order): Order
    {
        $order = Order::with('items')->lockForUpdate()->findOrFail($order->id);

        if ($order->isCancelled()) {
            throw ValidationException::withMessages(['order' => 'This order is already cancelled.']);
        }

        return $order;
    }

    private function log(Order $order, string $label, Admin $admin): void
    {
        $order->events()->create(['label' => $label, 'admin_id' => $admin->id]);
    }
}
