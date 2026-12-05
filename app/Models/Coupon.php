<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'type', 'value', 'max_discount', 'min_spend', 'starts_at', 'ends_at', 'usage_limit', 'is_active'])]
class Coupon extends Model
{
    protected $attributes = ['is_active' => true, 'min_spend' => 0, 'used_count' => 0];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'is_active' => 'boolean'];
    }

    /** Switched on, inside its dates and not used up. */
    public function isUsable(): bool
    {
        return $this->is_active
            && ! $this->starts_at?->isFuture()
            && ! $this->ends_at?->isPast()
            && ($this->usage_limit === null || $this->used_count < $this->usage_limit);
    }

    /** The discount in taka for a cart of this size; 0 below the minimum spend. */
    public function discountFor(int $subtotal): int
    {
        if ($subtotal < $this->min_spend) {
            return 0;
        }

        $discount = $this->type === 'flat' ? $this->value : (int) round($subtotal * $this->value / 100);

        if ($this->type === 'percent' && $this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }

        return min($discount, $subtotal);
    }
}
