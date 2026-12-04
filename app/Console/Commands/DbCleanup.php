<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DbCleanup extends Command
{
    protected $signature = 'db:cleanup';
    protected $description = 'Truncate all dummy data tables while preserving users, roles, school profile, and system tables';

    protected array $protected = [
        'users', 'roles', 'permissions',
        'model_has_roles', 'model_has_permissions', 'role_has_permissions',
        'personal_access_tokens',
        'school_profiles', 'settings', 'media',
        'migrations', 'cache', 'cache_locks', 'sessions',
        'failed_jobs', 'job_batches', 'jobs', 'password_reset_tokens',
    ];

    public function handle(): int
    {
        $tables = DB::select('SHOW TABLES');
        $db = env('DB_DATABASE');
        $key = "Tables_in_$db";

        $truncated = 0;
        $skipped = 0;

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($tables as $table) {
            $name = $table->$key;

            if (in_array($name, $this->protected, true)) {
                $this->line("  <fg=yellow>SKIP</> {$name}");
                $skipped++;
                continue;
            }

            DB::table($name)->truncate();
            $this->line("  <fg=green>OK</> {$name}");
            $truncated++;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->newLine();
        $this->info("Cleaned {$truncated} tables, skipped {$skipped} protected tables.");

        return self::SUCCESS;
    }
}
