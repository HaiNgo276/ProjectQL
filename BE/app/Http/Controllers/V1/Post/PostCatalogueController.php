<?php

namespace App\Http\Controllers\V1\Post;

use App\Http\Controllers\V1\BaseController;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Post\PostCatalogue\StoreRequest;
use App\Http\Requests\Post\PostCatalogue\UpdateRequest;
use App\Services\Interfaces\Post\PostCatalogueServiceInterface as PostCatalogueService;
use App\Http\Requests\Post\PostCatalogue\BulkStoreRequest;
use App\Http\Requests\Post\PostCatalogue\BulkUpdateRequest;
use App\Http\Requests\Post\PostCatalogue\RelationRequest;


class PostCatalogueController extends BaseController{
    
    protected $service;

    public function __construct(PostCatalogueService $service)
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