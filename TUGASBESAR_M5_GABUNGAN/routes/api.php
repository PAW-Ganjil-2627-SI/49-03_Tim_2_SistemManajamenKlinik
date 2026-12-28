<?php

use App\Http\Controllers\Api\PoliApiController;
use App\Http\Controllers\Api\ObatApiController;
use App\Http\Controllers\Api\PasienApiController;
use App\Http\Controllers\DokterApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;


// API USER
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// API OBAT - ADMIN DAN PETUGAS
Route::middleware([
    'auth:sanctum',
    'role:admin,petugas',
    CheckAbilities::class.':obat',
])->group(function () {

    Route::apiResource('obat', ObatApiController::class)
        ->only(['index', 'show'])
        ->where(['obat' => '[0-9]+'])
        ->names('api.obat');

});


// API PASIEN - ADMIN
Route::middleware([
    'auth:sanctum',
    'role:admin',
    CheckAbilities::class.':pasien',
])->group(function () {

    Route::apiResource('pasien', PasienApiController::class)
        ->where(['pasien' => '[0-9]+'])
        ->names('api.pasien');

});


// API POLIKLINIK - ADMIN
Route::middleware([
    'auth:sanctum',
    'role:admin',
    CheckAbilities::class.':poli',
])->group(function () {

    Route::apiResource('poli', PoliApiController::class)
        ->where(['poli' => '[0-9]+'])
        ->names('api.poli');

});


// API DOKTER - ADMIN
Route::middleware([
    'auth:sanctum',
    'role:admin',
    CheckAbilities::class.':dokter',
])->group(function () {

    Route::apiResource('dokters', DokterApiController::class)
        ->names('api.dokters');

});