<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\Auth\AuthController;
use App\Enum\Common;
use App\Http\Controllers\V1\Image\ImageController;

$guard = Common::API;

Route::group(['prefix' => 'v1'], function() use ($guard) {
    Route::group(['prefix' => 'auth'], function() use ($guard){
        Route::post('login', [AuthController::class, 'login']);
        Route::post('refresh', [AuthController::class, 'refresh']);

        Route::middleware(["jwt:{$guard}", 'convertKey'])->group(function (){
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });
    Route::middleware(["jwt:{$guard}", 'convertKey'])->group(function () {
        Route::post('upload-temp', [ImageController::class, 'uploadTemp']);
    });
});
