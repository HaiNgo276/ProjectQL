<?php

namespace App\Http\Controllers\V1\Attribute;

use App\Http\Controllers\V1\BaseController;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Attribute\AttributeCatalogue\StoreRequest;
use App\Http\Requests\Attribute\AttributeCatalogue\UpdateRequest;
use App\Services\Interfaces\Attribute\AttributeCatalogueServiceInterface as AttributeCatalogueService;
use App\Http\Requests\Attribute\AttributeCatalogue\BulkStoreRequest;
use App\Http\Requests\Attribute\AttributeCatalogue\BulkUpdateRequest;
use App\Http\Requests\Attribute\AttributeCatalogue\RelationRequest;


class AttributeCatalogueController extends BaseController{
    
    protected $service;

    public function __construct(AttributeCatalogueService $service)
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