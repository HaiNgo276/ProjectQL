<?php

namespace App\Http\Controllers\V1\Attribute;

use App\Http\Controllers\V1\BaseController;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Attribute\Attribute\StoreRequest;
use App\Http\Requests\Attribute\Attribute\UpdateRequest;
use App\Services\Interfaces\Attribute\AttributeServiceInterface as AttributeService;
use App\Http\Requests\Attribute\Attribute\BulkStoreRequest;
use App\Http\Requests\Attribute\Attribute\BulkUpdateRequest;
use App\Http\Requests\Attribute\Attribute\RelationRequest;


class AttributeController extends BaseController{
    
    protected $service;

    public function __construct(AttributeService $service)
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