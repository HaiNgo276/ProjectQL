<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Enum\Common;
use App\Http\Controllers\V1\Permission\PermissionController;


$guard = Common::API;

Route::group(['prefix' => 'v1'], function () use ($guard) {
    $except = ['create', 'edit'];

    Route::middleware(["jwt:{$guard}", 'convertKey', 'checkApiPermission'])->group(function () use ($except) {
        Route::patch('permissions/bulkUpdate', [PermissionController::class, 'bulkUpdate']);
        Route::put('permissions/bulkUpdate', [PermissionController::class, 'bulkUpdate']);
        Route::post('permissions/bulkStore', [PermissionController::class, 'bulkStore']);
        Route::delete('permissions/bulkDelete', [PermissionController::class, 'bulkDestroy']);
        Route::post('permissions/{id}/attach', [PermissionController::class, 'attach']);
        Route::delete('permissions/{id}/detach', [PermissionController::class, 'detach']);
        Route::resource('permissions', PermissionController::class)->except($except);
    });
});
