<?php

namespace App\Console\Commands;

use App\Services\DatabaseHealthService;
use Illuminate\Console\Command;

class VerifyDatabaseConnection extends Command
{
    protected $signature = 'luna:db-verify {--require-tls : Fail if the database session does not use TLS}';

    protected $description = 'Safely verify database connectivity, schema readiness, and TLS encryption without exposing credentials';

    public function handle(DatabaseHealthService $healthService): int
    {
        $result = $healthService->check(inspectSchema: true);

        if (! $result['connected']) {
            $this->error('Database connection check failed. Inspect application stderr logs for sanitized diagnostics.');

            return self::FAILURE;
        }

        $this->info(sprintf('Database connection verified (driver: %s).', $result['driver']));

        if ($result['tls_active'] !== null) {
            if ($result['tls_active']) {
                $this->info(sprintf('TLS session active (cipher: %s).', $result['tls_cipher']));
            } else {
                $this->warn('TLS session is NOT active for this database connection.');
                if ($this->option('require-tls')) {
                    $this->error('Failing because --require-tls was specified.');

                    return self::FAILURE;
                }
            }
        }

        foreach ($result['tables'] as $table => $exists) {
            $status = $exists ? 'READY' : 'MISSING';
            $this->line(sprintf('  - Table %-22s [%s]', $table, $status));
        }

        if (in_array(false, $result['tables'], true)) {
            $this->warn('One or more tables are missing. Run: php artisan migrate --force');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
