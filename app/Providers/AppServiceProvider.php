<?php

namespace App\Providers;

use App\Services\DatabaseConnectionService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            try {
                $connectionService = app(DatabaseConnectionService::class);
                $sidebarDatabases = [];
                if ($connectionService->isConnected()) {
                    try {
                        $conn = $connectionService->connection();
                        $rows = $conn->select('SHOW DATABASES');
                        $sidebarDatabases = array_map(fn ($row) => array_values((array) $row)[0], $rows);
                        $sidebarDatabases = array_values(array_filter($sidebarDatabases, fn ($n) => !in_array($n, ['information_schema', 'performance_schema', 'sys'], true)));
                    } catch (\Throwable $e) {
                        $sidebarDatabases = [];
                    }
                }
                $view->with('sidebarDatabases', $sidebarDatabases);
            } catch (\Throwable $e) {
                $view->with('sidebarDatabases', []);
            }
        });
    }
}
