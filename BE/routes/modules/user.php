<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\Auth\AuthController;
use App\Enum\Common;
use App\Http\Controllers\V1\User\UserCatalogueController;
use App\Http\Controllers\V1\User\UserController;


$guard = Common::API;

Route::group(['prefix' => 'v1'], function () use ($guard) {
    $except = ['create', 'edit'];

    Route::middleware(["jwt:{$guard}", 'convertKey', 'checkApiPermission'])->group(function () use ($except) {
        Route::patch('user_catalogues/bulkUpdate', [UserCatalogueController::class, 'bulkUpdate']);
        Route::put('user_catalogues/bulkUpdate', [UserCatalogueController::class, 'bulkUpdate']);
        Route::post('user_catalogues/bulkStore', [UserCatalogueController::class, 'bulkStore']);
        Route::delete('user_catalogues/bulkDelete', [UserCatalogueController::class, 'bulkDestroy']);
        Route::post('user_catalogues/{id}/attach', [UserCatalogueController::class, 'attach']);
        Route::delete('user_catalogues/{id}/detach', [UserCatalogueController::class, 'detach']);
        Route::resource('user_catalogues', UserCatalogueController::class)->except($except);

        Route::patch('users/bulkUpdate', [UserController::class, 'bulkUpdate']);
        Route::put('users/bulkUpdate', [UserController::class, 'bulkUpdate']);
        Route::post('users/bulkStore', [UserController::class, 'bulkStore']);
        Route::delete('users/bulkDelete', [UserController::class, 'bulkDestroy']);
        Route::post('users/{id}/attach', [UserController::class, 'attach']);
        Route::delete('users/{id}/detach', [UserController::class, 'detach']);
        Route::resource('users', UserController::class)->except($except);
    });
});
