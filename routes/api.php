<?php

use App\Http\Controllers\MessengerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/webhook', [MessengerController::class, 'handle']);
Route::post('/webhook', [MessengerController::class, 'handle']);