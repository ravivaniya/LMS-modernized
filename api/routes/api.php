<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BookRequestController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\ImportController;
use App\Http\Controllers\Api\LoanController;
use App\Http\Controllers\Api\ReferenceController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/health', HealthController::class);
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);

// Authenticated
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/change-password', [AuthController::class, 'changePassword']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Dashboard — admin + librarian
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])
        ->middleware('role:admin,librarian');

    // Books — read: all; write: admin + librarian
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{book}', [BookController::class, 'show']);
    Route::middleware('role:admin,librarian')->group(function () {
        Route::post('/books', [BookController::class, 'store']);
        Route::put('/books/{book}', [BookController::class, 'update']);
        Route::delete('/books/{book}', [BookController::class, 'destroy']);
        Route::post('/books/import', [ImportController::class, 'import']);
    });

    // Loans — admin + librarian manage; member views own
    Route::get('/loans/user/{userId}', [LoanController::class, 'forUser']);
    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/loans', [LoanController::class, 'index']);
        Route::post('/loans', [LoanController::class, 'store']);
        Route::get('/loans/{loan}', [LoanController::class, 'show']);
        Route::put('/loans/{loan}/return', [LoanController::class, 'returnBook']);
        Route::put('/loans/{loan}/renew', [LoanController::class, 'renew']);
        Route::put('/loans/{loan}/pay-fine', [LoanController::class, 'payFine']);
        Route::post('/loans/{loan}/notify', [LoanController::class, 'notify']);
        Route::get('/loans/{loan}/receipt', [LoanController::class, 'receipt']);
    });

    // Reports — admin + librarian
    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/reports/loans', [ReportController::class, 'loans']);
        Route::get('/reports/fines', [ReportController::class, 'fines']);
    });

    // Reference data — read: all authenticated; write: admin + librarian
    Route::get('/{type}', [ReferenceController::class, 'index'])
        ->where('type', 'authors|publishers|categories|book-types');
    Route::get('/{type}/{id}', [ReferenceController::class, 'show'])
        ->where('type', 'authors|publishers|categories|book-types');
    Route::middleware('role:admin,librarian')->group(function () {
        Route::post('/{type}', [ReferenceController::class, 'store'])
            ->where('type', 'authors|publishers|categories|book-types');
        Route::put('/{type}/{id}', [ReferenceController::class, 'update'])
            ->where('type', 'authors|publishers|categories|book-types');
        Route::delete('/{type}/{id}', [ReferenceController::class, 'destroy'])
            ->where('type', 'authors|publishers|categories|book-types');
    });

    // Users — admin only for write
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    // Book requests — members submit; admin+librarian manage
    Route::post('/book-requests', [BookRequestController::class, 'store']);
    Route::get('/book-requests', [BookRequestController::class, 'index']);
    Route::put('/book-requests/{bookRequest}', [BookRequestController::class, 'update'])
        ->middleware('role:admin,librarian');
});
