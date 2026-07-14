<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the Imprint Customs riding-jersey catalog and its image pairs.
 *
 * Idempotent — keyed on product_code, so running it repeatedly updates existing
 * rows instead of duplicating. Image filenames refer to files already in public/.
 *
 *   php artisan db:seed --class=ProductCatalogSeeder
 */
class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // code, title, price, category, is_featured, description, default_img, hover_img
        $catalog = [
            ['IC-NEON-001',   'NEONEL Riding Jersey', 1300, 'Activewear', 1, 'Full-print NEONEL riding jersey — neon-green moto graphics, quick-dry mesh.', 'NEONEL.webp',      '21.webp'],
            ['SETT-001',      'SETT Riding Jersey',   1300, 'Activewear', 1, 'Full-print SETT riding jersey — navy race-division print, quick-dry mesh.',  'SETT.webp',        '25.webp'],
            ['SETTAI-001',    'SETTAI Riding Jersey', 1300, 'Activewear', 1, 'Full-print SETTAI riding jersey — black/red race graphics.',                 'SETTAI.webp',      '23.webp'],
            ['ZEON-001',      'ZEON Riding Jersey',   1300, 'Activewear', 1, 'Full-print ZEON riding jersey — black/white graffiti print.',                'ZEON.webp',        '19.webp'],
            ['KSANTE-001',    'KSANTE Riding Jersey', 1300, 'Activewear', 1, 'Full-print KSANTE riding jersey — quick-dry mesh, race styling.',            'KSANTE.webp',      '15.webp'],
            ['IC-FAUST-001',  'FAUST Riding Jersey',  1300, 'Activewear', 1, 'Full-print FAUST riding jersey — red/black moto graphics, quick-dry mesh.',   'FAUST.webp',       '13.webp'],
            ['IC-AELLO-001',  'AELLO Riding Jersey',  1300, 'Activewear', 1, 'Black/yellow AELLO riding jersey with bold checkered detailing.',            'AELLO.webp',       '17.webp'],
            ['IC-AELLA-001',  'AELLA Riding Jersey',  1300, 'Activewear', 0, 'White/red/blue AELLA riding jersey — retro race styling.',                   'AELLA-flat.webp',  'AELLA-model.webp'],
            ['IC-KSANTA-001', 'KSANTA Riding Jersey', 1300, 'Activewear', 0, 'Red/navy KSANTA riding jersey — worldwide race division print.',             'KSANTA-flat.webp', 'KSANTA-model.webp'],
        ];

        foreach ($catalog as [$code, $title, $price, $category, $featured, $desc, $default, $hover]) {
            DB::table('products')->updateOrInsert(
                ['product_code' => $code],
                [
                    'title'       => $title,
                    'price'       => $price,
                    'sale_price'  => null,
                    'category'    => $category,
                    'description' => $desc,
                    'is_featured' => $featured,
                    'created_at'  => $now,
                ]
            );

            $productId = DB::table('products')->where('product_code', $code)->value('id');

            DB::table('product_image_pairs')->updateOrInsert(
                ['product_id' => $productId],
                [
                    'image_url_default' => $default,
                    'image_url_hover'   => $hover,
                    'alt_text'          => $title,
                ]
            );
        }

        $this->command->info('Seeded ' . count($catalog) . ' products with image pairs.');
    }
}
