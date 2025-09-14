<?php

use Illuminate\Support\Facades\Route;
use App\Enum\Common;
use App\Http\Controllers\V1\Product\ProductCatalogueController;
use App\Http\Controllers\V1\Product\ProductController;


$guard = Common::API;

Route::group(['prefix' => 'v1'], function () use ($guard) {
    $except = ['create', 'edit'];

    Route::middleware(["jwt:{$guard}", 'convertKey', 'checkApiPermission'])->group(function () use ($except) {
        Route::patch('product_catalogues/bulkUpdate', [ProductCatalogueController::class, 'bulkUpdate']);
        Route::put('product_catalogues/bulkUpdate', [ProductCatalogueController::class, 'bulkUpdate']);
        Route::post('product_catalogues/bulkStore', [ProductCatalogueController::class, 'bulkStore']);
        Route::delete('product_catalogues/bulkDelete', [ProductCatalogueController::class, 'bulkDestroy']);
        Route::post('product_catalogues/{id}/attach', [ProductCatalogueController::class, 'attach']);
        Route::delete('product_catalogues/{id}/detach', [ProductCatalogueController::class, 'detach']);
        Route::resource('product_catalogues', ProductCatalogueController::class)->except($except);

        Route::patch('products/bulkUpdate', [ProductController::class, 'bulkUpdate']);
        Route::put('products/bulkUpdate', [ProductController::class, 'bulkUpdate']);
        Route::post('products/bulkStore', [ProductController::class, 'bulkStore']);
        Route::delete('products/bulkDelete', [ProductController::class, 'bulkDestroy']);
        Route::post('products/{id}/attach', [ProductController::class, 'attach']);
        Route::delete('products/{id}/detach', [ProductController::class, 'detach']);
        Route::resource('products', ProductController::class)->except($except);
    });
});
