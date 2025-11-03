<?php
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\SocialController;
use App\Http\Controllers\Api\v1\ProductController;

Route::group(['prefix' => 'v1/v2/auth', 'middleware' => ['ApiLocalization']], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('signup', [AuthController::class, 'signup']);
    Route::post('resetPassword', [AuthController::class, 'resetPassword']);
    Route::post('forgotPassword', [AuthController::class, 'forgotPassword']);
    Route::post('logout', [AuthController::class, 'logout']);  
});
Route::group(['prefix' => 'v1/v2', 'middleware' => ['ApiLocalization']], function () {
   
 
});
