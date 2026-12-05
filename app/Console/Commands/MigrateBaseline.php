<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

/**
 * Reconciles the `migrations` table with a database whose tables already exist
 * (e.g. imported from a dump or created outside `php artisan migrate`).
 *
 * A pending migration is marked as run only when every table it creates already
 * exists. Migrations whose tables are missing are left for `migrate` to run, and
 * partially-present or non-create migrations are reported, never touched.
 */
class MigrateBaseline extends Command
{
    protected $signature = 'migrate:baseline
        {--force : Record the matching migrations (without it, only a preview is shown)}';

    protected $description = 'Mark pending migrations as run when the tables they create already exist';

    public function handle(): int
    {
        $migrator = app('migrator');
        $repository = $migrator->getRepository();

        if (! $repository->repositoryExists()) {
            if (! $this->option('force')) {
                $this->warn('The migrations table does not exist yet; it will be created with --force.');
            } else {
                $repository->createRepository();
            }
        }

        $ran = $repository->repositoryExists() ? $repository->getRan() : [];
        $files = $migrator->getMigrationFiles(database_path('migrations'));
        $pending = array_diff_key($files, array_flip($ran));

        if ($pending === []) {
            $this->info('Nothing to do: every migration is already recorded.');

            return self::SUCCESS;
        }

        $toMark = [];
        $rows = [];

        foreach ($pending as $name => $path) {
            preg_match_all("/Schema::create\(\s*['\"]([A-Za-z0-9_]+)['\"]/", file_get_contents($path), $m);
            $tables = array_unique($m[1]);
            $existing = array_values(array_filter($tables, fn ($t) => Schema::hasTable($t)));

            if ($tables === []) {
                $status = 'run normally (does not create tables)';
            } elseif (count($existing) === count($tables)) {
                $status = 'mark as run (tables already exist)';
                $toMark[] = $name;
            } elseif ($existing === []) {
                $status = 'run normally (tables missing)';
            } else {
                $status = 'NEEDS ATTENTION: only '.implode(', ', $existing).' exist';
            }

            $rows[] = [$name, implode(', ', $tables) ?: '-', $status];
        }

        $this->table(['Pending migration', 'Creates', 'Action'], $rows);

        if ($toMark === []) {
            $this->info('No migrations need to be marked. Run php artisan migrate.');

            return self::SUCCESS;
        }

        if (! $this->option('force')) {
            $this->warn(count($toMark).' migration(s) would be marked as run. Re-run with --force to apply.');

            return self::SUCCESS;
        }

        $batch = $repository->getNextBatchNumber();
        foreach ($toMark as $name) {
            $repository->log($name, $batch);
        }

        $this->info('Marked '.count($toMark)." migration(s) as run (batch {$batch}). Now run: php artisan migrate --force");

        return self::SUCCESS;
    }
}
