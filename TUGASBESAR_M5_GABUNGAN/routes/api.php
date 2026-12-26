<?php

use App\Http\Controllers\Api\ObatApiController;
use App\Http\Controllers\Api\PasienApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('obat', ObatApiController::class)
    ->only(['index', 'show'])
    ->where(['obat' => '[0-9]+'])
    ->names('api.obat');

// API pasien hanya untuk admin dengan izin pasien.
Route::middleware(['auth:sanctum', 'role:admin', CheckAbilities::class.':pasien'])
    ->group(function () {
        Route::apiResource('pasien', PasienApiController::class)
            ->where(['pasien' => '[0-9]+'])
            ->names('api.pasien');
    });