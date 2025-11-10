<?php

use App\Http\Api\MasterApi;
use App\Http\Api\ScheduleApi;
use App\Http\Api\UserApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('master')->group(function () {
    Route::get('/roles', [MasterApi::class, 'roles']);
});

Route::prefix('sched')->group(function () {
    Route::get('/dt_list', [ScheduleApi::class, 'dt_list']);
    
    Route::post('/save', [ScheduleApi::class, 'save']);
    Route::get('/info/{sch_id}', [ScheduleApi::class, 'info']);
    
    Route::post('/delete', [ScheduleApi::class, 'delete']);

    Route::get('/report', [ScheduleApi::class, 'report']);

    Route::get('/report-excel', [ScheduleApi::class, 'reportExcel']);

    // Route::post('/reqdoc_update', [PermitApi::class, 'reqdoc_update']);
    // Route::post('/request_update', [PermitApi::class, 'request_update']);
});

Route::prefix('user')->group(function () {
    Route::get('/dt_list', [UserApi::class, 'dt_list']);
    Route::get('/list', [UserApi::class, 'dt_list']);
    Route::post('/roles_save', [UserApi::class, 'roles_save']);
    Route::post('/save', [UserApi::class, 'save']);
});