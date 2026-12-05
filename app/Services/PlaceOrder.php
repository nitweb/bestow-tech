<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Turns a checkout into an order. Everything is priced again from the database inside one
 * transaction, with the products and coupon locked so two buyers cannot take the same unit.
 */
class PlaceOrder
{
    public function __construct(private CartPricing $pricing, private ShoppingLists $lists) {}

    public function handle(array $data, ?User $user): Order
    {
        $order = DB::transaction(function () use ($data, $user) {
            $ids = array_column($data['items'], 'id');
            Product::whereKey($ids)->orderBy('id')->lockForUpdate()->get();

            $code = $data['mode'] === 'cart' ? ($data['coupon'] ?? null) : null;
            if ($code) {
                Coupon::where('code', mb_strtoupper(trim($code)))->lockForUpdate()->first();
            }

            $quote = $this->pricing->quote($data['items'], $code, $data['district']);
            $wanted = collect($data['items'])->mapWithKeys(fn ($i) => [(int) $i['id'] => (int) $i['qty']]);
            $got = collect($quote['lines'])->mapWithKeys(fn ($l) => [$l['id'] => $l['qty']]);

            if ($wanted->count() !== $got->count() || $wanted->contains(fn ($qty, $id) => ($got[$id] ?? 0) !== $qty)) {
                $this->fail('items', 'Some items are no longer available in that quantity. Please review your order.');
            }

            if ($code && ! $quote['code']) {
                $this->fail('coupon', 'That coupon can no longer be used. Remove it and try again.');
            }

            if (! $quote['zone']) {
                $this->fail('district', 'Please choose a valid district.');
            }

            // The buyer agreed to the total on screen. A different one is never charged silently.
            if ((int) $data['total'] !== $quote['total']) {
                $this->fail('total', 'Prices or delivery charges changed. Please check the new total and place the order again.');
            }

            $products = $this->lists->products($ids)->load('images');

            $order = Order::create([
                'number' => $this->number(),
                'request_id' => $data['request_id'],
                'user_id' => $user?->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'district' => $data['district'],
                'area' => $data['area'],
                'address' => $data['address'],
                'note' => $data['note'] ?? null,
                'payment_method' => $data['payment'],
                'subtotal' => $quote['subtotal'],
                'discount' => $quote['discount'],
                'coupon_code' => $quote['code'],
                'shipping' => $quote['shipping'],
                'zone' => $quote['zone']['label'],
                'total' => $quote['total'],
                'source' => $data['mode'],
            ]);

            foreach ($quote['lines'] as $line) {
                $product = $products[$line['id']];
                $takes = ! $product->is_preorder;

                $order->items()->create([
                    'product_id' => $product->id, 'name' => $product->name, 'slug' => $product->slug, 'sku' => $product->sku,
                    'image' => $product->mainImage(), 'price' => $line['price'], 'qty' => $line['qty'], 'took_stock' => $takes,
                ]);

                Product::whereKey($product->id)->update([
                    'sold_count' => DB::raw('sold_count + '.(int) $line['qty']),
                    'stock' => DB::raw('stock - '.($takes ? (int) $line['qty'] : 0)),
                ]);
            }

            if ($quote['code']) {
                Coupon::where('code', $quote['code'])->increment('used_count');
            }

            if ($user && $data['mode'] === 'cart') {
                DB::table('cart_items')->where('user_id', $user->id)->whereIn('product_id', $ids)->delete();
            }

            $order->events()->create(['label' => 'Order placed']);

            return $order;
        });

        CatalogFeed::forget();

        return $order;
    }

    private function number(): string
    {
        do {
            $number = 'BT'.random_int(10000000, 99999999);
        } while (Order::where('number', $number)->exists());

        return $number;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
