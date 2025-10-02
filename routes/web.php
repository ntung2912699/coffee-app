<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//use App\Http\Controllers\Common\AuthController;
//
//Route::prefix('auth')->group(function () {
//    Route::post('register', [AuthController::class, 'register']);
//    Route::post('login', [AuthController::class, 'login']);
//    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
//    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:api');
//    Route::get('me', [AuthController::class, 'me'])->middleware('auth:api');
//});
