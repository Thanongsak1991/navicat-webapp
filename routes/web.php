<?php

use App\Http\Controllers\DatabaseBrowserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DatabaseBrowserController::class, 'index'])->name('home');
Route::post('/connect', [DatabaseBrowserController::class, 'connect'])->name('connect');
Route::post('/disconnect', [DatabaseBrowserController::class, 'disconnect'])->name('disconnect');

Route::get('/databases', [DatabaseBrowserController::class, 'databases'])->name('databases.index');
Route::get('/databases/{database}/tables', [DatabaseBrowserController::class, 'tables'])->name('databases.tables');
Route::get('/databases/{database}/tables/{table}', [DatabaseBrowserController::class, 'table'])->name('databases.table');
Route::get('/sql', [DatabaseBrowserController::class, 'sql'])->name('sql.index');
Route::post('/sql', [DatabaseBrowserController::class, 'sql'])->name('sql.execute');

// AJAX API for Query Builder
Route::get('/api/databases/{database}/tables', [DatabaseBrowserController::class, 'apiTables'])->name('api.tables');
Route::get('/api/databases/{database}/tables/{table}/columns', [DatabaseBrowserController::class, 'apiColumns'])->name('api.columns');
