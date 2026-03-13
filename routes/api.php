<?php

use App\Http\Controllers\api\MovieController;
use App\Http\Controllers\api\ListaController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/api/register', [AuthController::class, 'store']);
Route::post('/api/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('/api/movies', MovieController::class);
    Route::apiResource('/lists', ListaController::class);
    Route::post('/api/logout', [AuthController::class, 'logout']);


});
