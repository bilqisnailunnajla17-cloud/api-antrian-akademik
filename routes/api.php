<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CounterController;
use App\Http\Controllers\Api\V1\MahasiswaController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->middleware('throttle:api')->group(function (): void {
    // ---------- Publik ----------
    Route::post('auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('auth.login');

    Route::apiResource('services', ServiceController::class)
        ->only(['index', 'show']);

    Route::get('counters', [CounterController::class, 'index'])
        ->name('counters.index');

    Route::get('display/tickets', [TicketController::class, 'display'])
        ->name('display.tickets');

    // ---------- Wajib Token (Sanctum) ----------
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('auth/logout', [AuthController::class, 'logout'])
            ->name('auth.logout');

        Route::get('me', [AuthController::class, 'me'])
            ->name('me');

        Route::get('mahasiswa/{nim}', [MahasiswaController::class, 'show'])
            ->middleware('abilities:tickets:read')
            ->name('mahasiswa.show');

        Route::get('tickets', [TicketController::class, 'index'])
            ->middleware('abilities:tickets:read')
            ->name('tickets.index');

        Route::get('tickets/{ticket}', [TicketController::class, 'show'])
            ->middleware('abilities:tickets:read')
            ->name('tickets.show');

        Route::post('tickets', [TicketController::class, 'store'])
            ->middleware(['abilities:tickets:create', 'throttle:tickets'])
            ->name('tickets.store');

        Route::post('tickets/call-next', [TicketController::class, 'callNext'])
            ->middleware('abilities:tickets:call')
            ->name('tickets.call-next');

        // Hanya admin (Gate manage-services)
        Route::apiResource('services', ServiceController::class)
            ->only(['store', 'update', 'destroy'])
            ->middleware('can:manage-services');
    });
});
