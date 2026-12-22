<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class DatabaseHealthService
{
    /**
     * Safely verify database connectivity without exposing secrets or internal infrastructure details.
     *
     * @return array{
     *     connected: bool,
     *     driver: string,
     *     tls_active: bool|null,
     *     tls_cipher: string|null,
     *     tables: array<string, bool>
     * }
     */
    public function check(bool $inspectSchema = false): array
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $tlsActive = null;
        $tlsCipher = null;
        $tables = [];

        try {
            $connection->getPdo();
            $connection->select('SELECT 1 AS ping');

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $sslRow = $connection->selectOne("SHOW SESSION STATUS LIKE 'Ssl_cipher'");
                $cipher = is_object($sslRow) ? ($sslRow->Value ?? $sslRow->value ?? '') : '';
                $tlsActive = is_string($cipher) && $cipher !== '';
                $tlsCipher = $tlsActive ? $cipher : null;
            } elseif ($driver === 'pgsql') {
                $sslRow = $connection->selectOne('SELECT ssl, cipher FROM pg_stat_ssl WHERE pid = pg_backend_pid()');
                $sslEnabled = is_object($sslRow) && in_array($sslRow->ssl ?? false, [true, 't', 1, '1'], true);
                $cipher = is_object($sslRow) ? ($sslRow->cipher ?? '') : '';
                $tlsActive = $sslEnabled;
                $tlsCipher = $sslEnabled && is_string($cipher) && $cipher !== '' ? $cipher : null;
            }

            if ($inspectSchema) {
                foreach (['admin_users', 'confessions', 'confession_responses', 'sessions', 'cache'] as $table) {
                    $tables[$table] = Schema::hasTable($table);
                }
            }

            Log::info('Database connectivity verified.', [
                'driver' => $driver,
                'tls_active' => $tlsActive,
            ]);

            return [
                'connected' => true,
                'driver' => $driver,
                'tls_active' => $tlsActive,
                'tls_cipher' => $tlsCipher,
                'tables' => $tables,
            ];
        } catch (Throwable $exception) {
            Log::error('Database connectivity check failed.', [
                'driver' => $driver,
                'exception' => $exception::class,
                'code' => $exception->getCode(),
            ]);

            return [
                'connected' => false,
                'driver' => $driver,
                'tls_active' => null,
                'tls_cipher' => null,
                'tables' => $tables,
            ];
        }
    }
}
