<?php

namespace App\Services;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DatabaseConnectionService
{
    public const SESSION_KEY = 'mysql_connection';

    /**
     * Store connection config in session and register dynamic connection.
     */
    public function connect(string $host, string $port, string $username, string $password, ?string $database = null): void
    {
        $config = [
            'driver' => 'mysql',
            'host' => $host,
            'port' => $port,
            'database' => $database ?? '',
            'username' => $username,
            'password' => $password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => null,
        ];

        Session::put(self::SESSION_KEY, $config);
        $this->registerConnection();
    }

    /**
     * Register the dynamic connection in Laravel's database config.
     */
    public function registerConnection(): void
    {
        $config = Session::get(self::SESSION_KEY);
        if (!$config) {
            return;
        }

        Config::set('database.connections.mysql_remote', $config);
        DB::purge('mysql_remote');
    }

    /**
     * Get the remote connection (must call registerConnection first when session exists).
     */
    public function connection(): \Illuminate\Database\Connection
    {
        $this->registerConnection();
        return DB::connection('mysql_remote');
    }

    public function isConnected(): bool
    {
        return Session::has(self::SESSION_KEY);
    }

    public function getConfig(): ?array
    {
        return Session::get(self::SESSION_KEY);
    }

    public function disconnect(): void
    {
        Session::forget(self::SESSION_KEY);
        Config::set('database.connections.mysql_remote', null);
        DB::purge('mysql_remote');
    }

    /**
     * Test connection without storing in session.
     */
    public function testConnection(string $host, string $port, string $username, string $password, ?string $database = null): bool
    {
        try {
            $config = [
                'driver' => 'mysql',
                'host' => $host,
                'port' => $port,
                'database' => $database ?? 'information_schema',
                'username' => $username,
                'password' => $password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
                'engine' => null,
            ];
            Config::set('database.connections.mysql_test', $config);
            DB::purge('mysql_test');
            DB::connection('mysql_test')->getPdo();
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
