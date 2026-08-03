<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the limited brand collaboration drops.
 *
 * Idempotent — keyed on product_code. Image filenames refer to files already
 * in public/.
 *
 *   php artisan db:seed --class=CollaborationSeeder
 */
class CollaborationSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // code, title, brand, price, image, limited, order
        $collaborations = [
            ['JMAC-002',   'JMAC Signature Tee',        'JMAC',         2599, 'JMAC.jpg',              1, 1],
            ['MAKINA-002', 'Makina White Edition Tee',  'Makina',       2399, 'MAKINA_TEE_WHITE.jpg',  1, 2],
            ['SECRET-002', 'Secret Fresh 23 Edition',   'Secret Fresh', 2799, 'SECRET_FRESH_23.jpg',   1, 3],
        ];

        foreach ($collaborations as [$code, $title, $brand, $price, $image, $limited, $order]) {
            DB::table('collaborations')->updateOrInsert(
                ['product_code' => $code],
                [
                    'title'         => $title,
                    'brand'         => $brand,
                    'price'         => $price,
                    'image_url'     => $image,
                    'is_limited'    => $limited,
                    'display_order' => $order,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]
            );
        }

        $this->command->info('Seeded ' . count($collaborations) . ' collaborations.');
    }
}
