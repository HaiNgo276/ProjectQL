<?php

namespace App\Http\Controllers\V1\Product;

use App\Http\Controllers\V1\BaseController;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Product\Product\StoreRequest;
use App\Http\Requests\Product\Product\UpdateRequest;
use App\Services\Interfaces\Product\ProductServiceInterface as ProductService;
use App\Http\Requests\Product\Product\BulkStoreRequest;
use App\Http\Requests\Product\Product\BulkUpdateRequest;
use App\Http\Requests\Product\Product\RelationRequest;


class ProductController extends BaseController{
    
    protected $service;

    public function __construct(ProductService $service)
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