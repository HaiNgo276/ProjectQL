<?php

namespace App\Http\Controllers\V1\User;

use App\Http\Controllers\V1\BaseController;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\User\UserCatalogue\StoreRequest;
use App\Http\Requests\User\UserCatalogue\UpdateRequest;
use App\Services\Interfaces\User\UserCatalogueServiceInterface as UserService;
use App\Http\Requests\User\UserCatalogue\BulkStoreRequest;
use App\Http\Requests\User\UserCatalogue\BulkUpdateRequest;
use App\Http\Requests\User\UserCatalogue\RelationRequest;


class UserCatalogueController extends BaseController{
    
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function store(StoreRequest $request) : JsonResponse{
        return $this->baseSave($request);
    }

    public function update(UpdateRequest $request, int $id): JsonResponse
    {
        return $this->baseSave($request, $id);
    }

    public function bulkStore(BulkStoreRequest $request): JsonResponse
    {
        
        return $this->baseBulkSave($request, 'store');
    }

    public function bulkUpdate(BulkUpdateRequest $request): JsonResponse
    {
        return $this->baseBulkSave($request, 'update');
    }

    public function attach(RelationRequest $request) : JsonResponse
    {
        return $this->baseHandleRelation($request, 'attach');
    }

    public function detach(RelationRequest $request): JsonResponse
    {
        return $this->baseHandleRelation($request, 'detach');
    }

    public function getService()
    {
        return $this->service;
    }
}