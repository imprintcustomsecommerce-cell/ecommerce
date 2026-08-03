<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the starter account for /admin/login so a fresh install has a way in.
 *
 * Only ever inserts — an existing admin with this email is left completely
 * alone, so re-running `db:seed` never resets a password that has been changed.
 *
 *   php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public const EMAIL = 'admin@imprintcustoms.ph';

    public const PASSWORD = 'imprint1234';

    public function run(): void
    {
        if (DB::table('admins')->where('email', self::EMAIL)->exists()) {
            $this->command->info('Admin ' . self::EMAIL . ' already exists — left unchanged.');

            return;
        }

        DB::table('admins')->insert([
            'name'       => 'Imprint Admin',
            'email'      => self::EMAIL,
            'password'   => Hash::make(self::PASSWORD),
            'role'       => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->warn('Created admin ' . self::EMAIL . ' / ' . self::PASSWORD . ' — change this password before going live.');
    }
}
