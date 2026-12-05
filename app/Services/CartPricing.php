<?php

namespace App\Services;

use App\Models\District;

/**
 * The only place cart money is calculated. The browser sends product ids and quantities; prices,
 * stock limits, discounts and delivery charges come from the server.
 */
class CartPricing
{
    public function __construct(private ShoppingLists $lists) {}

    public function quote(array $items, ?string $coupon = null, ?string $district = null): array
    {
        $products = $this->lists->products(array_column($items, 'id'));
        $lines = [];
        $subtotal = $saved = 0;

        foreach ($items as $item) {
            $product = $products[(int) $item['id']] ?? null;
            $qty = $product ? min(max(1, (int) $item['qty']), ShoppingLists::limit($product)) : 0;

            if ($qty < 1 || isset($lines[$product->id])) {
                continue;
            }

            $lines[$product->id] = ['id' => $product->id, 'qty' => $qty, 'price' => $product->price, 'oldPrice' => $product->old_price ?? 0];
            $subtotal += $product->price * $qty;
            $saved += max(0, ($product->old_price ?? 0) - $product->price) * $qty;
        }

        // Preview coupons from configuration until coupon management arrives with checkout.
        $code = $coupon ? mb_strtoupper(trim($coupon)) : null;
        $rule = $code ? config("storefront.demo_coupons.{$code}") : null;
        $discount = 0;

        if ($rule && $subtotal >= $rule['min']) {
            $discount = $rule['type'] === 'flat' ? $rule['value'] : min($rule['max'], (int) round($subtotal * $rule['value'] / 100));
            $discount = min($discount, $subtotal);
        }

        $zone = $lines && $district ? District::with('zone')->where('name', $district)->first()?->zone : null;

        return [
            'lines' => array_values($lines),
            'subtotal' => $subtotal,
            'saved' => $saved,
            'discount' => $discount,
            'code' => $discount ? $code : null,
            'pending' => $rule && ! $discount ? $code : null,
            'zone' => $zone ? ['key' => $zone->slug, 'label' => $zone->name, 'charge' => $zone->charge] : null,
            'shipping' => $zone?->charge,
            'total' => $subtotal - $discount + ($zone?->charge ?? 0),
        ];
    }
}
