<?php

namespace App\Console\Commands;

use Database\Seeders\AdminSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Everything a fresh copy of the project needs before it can serve a request.
 *
 * Called by start.bat / start.sh, but safe to run by hand at any time — each
 * step checks whether it is needed first, so running it on a working install
 * does nothing except report.
 */
class SetupApp extends Command
{
    protected $signature = 'app:setup {--seed-anyway : Re-run the seeders even when the catalog already has rows}';

    protected $description = 'Prepare the database for a fresh install: create the SQLite file, migrate, and seed the catalog';

    public function handle(): int
    {
        $this->components->info('Preparing the database...');

        if (! $this->ensureSqliteFileExists()) {
            return self::FAILURE;
        }

        if (! $this->ensureDatabaseReachable()) {
            return self::FAILURE;
        }

        $this->call('migrate', ['--force' => true]);

        if ($this->shouldSeed()) {
            $this->call('db:seed', ['--force' => true]);

            $this->components->twoColumnDetail('Admin panel', url('/admin/login'));
            $this->components->twoColumnDetail('Admin email', AdminSeeder::EMAIL);
            $this->components->twoColumnDetail('Admin password', AdminSeeder::PASSWORD);
            $this->components->warn('Change that admin password before putting this online.');
        } else {
            $this->components->info('Catalog already has products — skipping seeders.');
        }

        return self::SUCCESS;
    }

    /**
     * SQLite will not create its own database file, and Laravel reports the
     * resulting "database does not exist" as a confusing driver error.
     */
    private function ensureSqliteFileExists(): bool
    {
        if (config('database.default') !== 'sqlite') {
            return true;
        }

        $path = config('database.connections.sqlite.database');

        if (! is_string($path) || $path === ':memory:' || file_exists($path)) {
            return true;
        }

        $directory = dirname($path);

        if (! is_dir($directory) && ! @mkdir($directory, 0755, true)) {
            $this->components->error("Could not create the folder for the database: {$directory}");

            return false;
        }

        if (@touch($path) === false) {
            $this->components->error("Could not create the database file: {$path}");

            return false;
        }

        $this->components->twoColumnDetail('Created database file', $path);

        return true;
    }

    private function ensureDatabaseReachable(): bool
    {
        try {
            DB::connection()->getPdo();
        } catch (Throwable $e) {
            $connection = config('database.default');

            $this->components->error("Could not connect to the '{$connection}' database.");
            $this->line('  ' . $e->getMessage());

            if ($connection !== 'sqlite') {
                $this->newLine();
                $this->line('  Is the database server running, and do the DB_* settings in .env match it?');
                $this->line('  To run without a database server instead, set DB_CONNECTION=sqlite in .env.');
            }

            return false;
        }

        return true;
    }

    private function shouldSeed(): bool
    {
        if ($this->option('seed-anyway')) {
            return true;
        }

        // Seeding an already-populated catalog would overwrite titles and prices
        // that were edited in the admin panel, so only seed an empty one.
        return Schema::hasTable('products') && DB::table('products')->count() === 0;
    }
}
