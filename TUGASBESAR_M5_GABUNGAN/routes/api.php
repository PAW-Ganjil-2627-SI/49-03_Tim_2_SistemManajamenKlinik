<?php

use App\Http\Controllers\Api\ObatApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('obat', ObatApiController::class)
    ->only(['index', 'show'])
    ->names('api.obat'); 