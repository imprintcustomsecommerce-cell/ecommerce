<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds promo coupons. Idempotent — keyed on code, so re-running updates the
 * existing row instead of duplicating.
 *
 *   php artisan db:seed --class=CouponSeeder
 */
class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // code, type, value, min_order_amount, usage_limit, active, expires_at
        $coupons = [
            // Advertised in the storefront announcement bar ("Use code IMPRINT10 for 10% off").
            ['IMPRINT10', 'percent', 10, 0, null, true, null],
        ];

        foreach ($coupons as [$code, $type, $value, $minOrder, $usageLimit, $active, $expiresAt]) {
            DB::table('coupons')->updateOrInsert(
                ['code' => $code],
                [
                    'type'             => $type,
                    'value'            => $value,
                    'min_order_amount' => $minOrder,
                    'usage_limit'      => $usageLimit,
                    'active'           => $active,
                    'expires_at'       => $expiresAt,
                    'updated_at'       => $now,
                    'created_at'       => $now,
                ]
            );
        }

        $this->command->info('Seeded ' . count($coupons) . ' coupon(s).');
    }
}
