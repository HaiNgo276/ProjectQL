<?php

use Illuminate\Support\Facades\Route;
use App\Enum\Common;
use App\Http\Controllers\V1\Post\PostCatalogueController;
use App\Http\Controllers\V1\Post\PostController;


$guard = Common::API;

Route::group(['prefix' => 'v1'], function () use ($guard) {
    $except = ['create', 'edit'];

    Route::middleware(["jwt:{$guard}", 'convertKey', 'checkApiPermission'])->group(function () use ($except) {
        Route::patch('post_catalogues/bulkUpdate', [PostCatalogueController::class, 'bulkUpdate']);
        Route::put('post_catalogues/bulkUpdate', [PostCatalogueController::class, 'bulkUpdate']);
        Route::post('post_catalogues/bulkStore', [PostCatalogueController::class, 'bulkStore']);
        Route::delete('post_catalogues/bulkDelete', [PostCatalogueController::class, 'bulkDestroy']);
        Route::post('post_catalogues/{id}/attach', [PostCatalogueController::class, 'attach']);
        Route::delete('post_catalogues/{id}/detach', [PostCatalogueController::class, 'detach']);
        Route::resource('post_catalogues', PostCatalogueController::class)->except($except);

        Route::patch('posts/bulkUpdate', [PostController::class, 'bulkUpdate']);
        Route::put('posts/bulkUpdate', [PostController::class, 'bulkUpdate']);
        Route::post('posts/bulkStore', [PostController::class, 'bulkStore']);
        Route::delete('posts/bulkDelete', [PostController::class, 'bulkDestroy']);
        Route::post('posts/{id}/attach', [PostController::class, 'attach']);
        Route::delete('posts/{id}/detach', [PostController::class, 'detach']);
        Route::resource('posts', PostController::class)->except($except);
    });
});
