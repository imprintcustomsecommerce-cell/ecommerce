<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the category list the admin product form reads.
 *
 * Idempotent — keyed on slug, so running it repeatedly updates existing rows
 * instead of duplicating.
 *
 *   php artisan db:seed --class=CategorySeeder
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // name, slug, display_order
        $categories = [
            ['SETT Collection', 'sett-collection', 1],
            ['ZEON Collection', 'zeon-collection', 3],
            ['Bags',            'bags',            10],
            ['Caps',            'caps',            11],
            ['Gadgets',         'gadgets',         12],
            ['Headwear',        'headwear',        13],
            ['Helmet',          'helmet',          14],
            ['Lighting',        'lighting',        15],
            ['Others',          'others',          16],
        ];

        foreach ($categories as [$name, $slug, $order]) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name'          => $name,
                    'display_order' => $order,
                ]
            );
        }

        $this->command->info('Seeded ' . count($categories) . ' categories.');
    }
}
