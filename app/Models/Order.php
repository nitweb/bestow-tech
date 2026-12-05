<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['number', 'request_id', 'user_id', 'name', 'phone', 'email', 'district', 'area', 'address', 'note', 'payment_method', 'payment_status', 'payment_reference', 'stage', 'cancelled_at', 'subtotal', 'discount', 'coupon_code', 'shipping', 'zone', 'total', 'source', 'admin_note'])]
class Order extends Model
{
    public const STAGES = ['Order placed', 'Confirmed', 'Packed', 'On the way', 'Delivered'];

    public const DELIVERED = 4;

    public const PAYMENT_METHODS = ['Cash on delivery', 'bKash', 'Nagad', 'Card', 'Bank transfer', 'EMI'];

    public const PAYMENT_STATUSES = ['unpaid' => 'Unpaid', 'paid' => 'Paid', 'refunded' => 'Refunded'];

    protected $attributes = ['stage' => 0, 'payment_status' => 'unpaid'];

    protected function casts(): array
    {
        return ['cancelled_at' => 'datetime', 'stage' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(OrderEvent::class)->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }

    public function statusLabel(): string
    {
        return $this->isCancelled() ? 'Cancelled' : self::STAGES[$this->stage];
    }

    public function paymentLabel(): string
    {
        if ($this->payment_status !== 'unpaid') {
            return self::PAYMENT_STATUSES[$this->payment_status];
        }

        if ($this->isCancelled()) {
            return 'Not charged';
        }

        return $this->payment_method === 'Cash on delivery' ? 'Due on delivery' : 'Pending verification';
    }

    /** The shape the storefront scripts draw. Characters that could open a tag are swapped for look-alikes. */
    public function toStorefront(): array
    {
        $clean = fn (?string $text) => strtr((string) $text, ['<' => '‹', '>' => '›', '"' => '″', '`' => "'"]);

        return [
            'no' => $this->number,
            'at' => $this->created_at->getTimestampMs(),
            'stage' => $this->stage,
            'cancelled' => $this->isCancelled(),
            'items' => $this->items->map(fn (OrderItem $i) => [
                'id' => $i->product_id, 'slug' => $i->slug, 'name' => $clean($i->name), 'price' => $i->price, 'qty' => $i->qty,
                'img' => $clean($i->image ?: Product::PLACEHOLDER),
            ])->all(),
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'coupon' => $this->coupon_code,
            'shipping' => $this->shipping,
            'zone' => $clean($this->zone),
            'total' => $this->total,
            'payment' => $this->payment_method,
            'paymentLabel' => $this->paymentLabel(),
            'customer' => [
                'name' => $clean($this->name), 'phone' => $this->phone, 'email' => $clean($this->email),
                'district' => $clean($this->district), 'area' => $clean($this->area), 'address' => $clean($this->address),
            ],
            'note' => $clean($this->note),
        ];
    }
}
