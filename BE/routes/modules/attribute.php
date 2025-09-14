<?php

use Illuminate\Support\Facades\Route;
use App\Enum\Common;
use App\Http\Controllers\V1\Attribute\AttributeCatalogueController;
use App\Http\Controllers\V1\Attribute\AttributeController;


$guard = Common::API;

Route::group(['prefix' => 'v1'], function () use ($guard) {
    $except = ['create', 'edit'];

    Route::middleware(["jwt:{$guard}", 'convertKey', 'checkApiPermission'])->group(function () use ($except) {
        Route::patch('attribute_catalogues/bulkUpdate', [AttributeCatalogueController::class, 'bulkUpdate']);
        Route::put('attribute_catalogues/bulkUpdate', [AttributeCatalogueController::class, 'bulkUpdate']);
        Route::post('attribute_catalogues/bulkStore', [AttributeCatalogueController::class, 'bulkStore']);
        Route::delete('attribute_catalogues/bulkDelete', [AttributeCatalogueController::class, 'bulkDestroy']);
        Route::post('attribute_catalogues/{id}/attach', [AttributeCatalogueController::class, 'attach']);
        Route::delete('attribute_catalogues/{id}/detach', [AttributeCatalogueController::class, 'detach']);
        Route::resource('attribute_catalogues', AttributeCatalogueController::class)->except($except);

        Route::patch('attributes/bulkUpdate', [AttributeController::class, 'bulkUpdate']);
        Route::put('attributes/bulkUpdate', [AttributeController::class, 'bulkUpdate']);
        Route::post('attributes/bulkStore', [AttributeController::class, 'bulkStore']);
        Route::delete('attributes/bulkDelete', [AttributeController::class, 'bulkDestroy']);
        Route::post('attributes/{id}/attach', [AttributeController::class, 'attach']);
        Route::delete('attributes/{id}/detach', [AttributeController::class, 'detach']);
        Route::resource('attributes', AttributeController::class)->except($except);
    });
});
