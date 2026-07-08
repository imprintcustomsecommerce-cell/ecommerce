<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'usage_limit',
        'used_count',
        'active',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Check whether this coupon can currently be applied to an order of the given subtotal.
     * Returns an error message string, or null if valid.
     */
    public function validationError(float $subtotal): ?string
    {
        if (!$this->active) {
            return 'This coupon is no longer active.';
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'This coupon has expired.';
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'This coupon has reached its usage limit.';
        }
        if ($subtotal < $this->min_order_amount) {
            return 'This coupon requires a minimum order of ₱' . number_format($this->min_order_amount, 0) . '.';
        }
        return null;
    }

    public function discountFor(float $subtotal): float
    {
        $discount = $this->type === 'percent'
            ? $subtotal * ($this->value / 100)
            : $this->value;

        // Whole pesos — prices display without cents throughout the site.
        return round(min($discount, $subtotal));
    }
}
