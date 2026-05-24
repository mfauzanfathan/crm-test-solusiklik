<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\DealController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('leads', LeadController::class);

    Route::resource('deals', DealController::class);
});

Route::post('/leads/import-csv', [LeadController::class, 'importCsv'])
    ->name('leads.import.csv');

require __DIR__.'/auth.php';

Route::get('/leads/kanban', [LeadController::class, 'kanban']);
Route::post('/leads/update-status', [LeadController::class, 'updateStatus']);