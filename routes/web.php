<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthGoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SsoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::prefix('sso')->group(function () {
    Route::get('/login', [SsoController::class, 'loginPage']);
    Route::get('/callback', [SsoController::class, 'callback']);
    Route::get('/logout', [SsoController::class, 'logout']);
});

Route::prefix('auth')->group(function () {
    Route::get('/', [AuthController::class, 'loginPage']);
    Route::post('/doLogin', [AuthController::class, 'doLogin']);
    Route::get('/logout', [AuthController::class, 'logout']);

    Route::prefix('google')->group(function () {
        Route::get('/', [AuthGoogleController::class, 'redirect']);
        Route::get('/callback', [AuthGoogleController::class, 'callback']);
    });
});

// Route::middleware(['sso_login'])->group(function () {
Route::middleware(['logged_in'])->group(function () {
    Route::get('/', [ScheduleController::class, 'calendar']);
    Route::get('/dashboard', [HomeController::class, 'dashboard']);

    Route::prefix('sched')->group(function () {
        Route::get('/', [ScheduleController::class, 'index']);
        Route::get('/report', [ScheduleController::class, 'report']);
        
        // Route::get('/verification', [PermitController::class, 'page_verification']);
        // Route::get('/approval', [PermitController::class, 'page_approval']);
        
        // Route::get('/verify/{req_id}', [PermitController::class, 'page_verify']);
        // Route::prefix('document')->group(function () {
        //     Route::get('/preview/{req_doc_id}', [PermitController::class, 'document_preview']);
        // });
    });

    Route::prefix('admin')->group(function () {
        Route::prefix('user')->group(function () {
            Route::get('/', [UserController::class, 'index']);
        });
    });
});
