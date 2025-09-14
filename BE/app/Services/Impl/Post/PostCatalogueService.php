<?php
namespace App\Services\Impl\Post;

use App\Http\Resources\Post\PostCatalogueResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Post\PostCatalogueServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Post\PostCatalogueRepository;


class PostCatalogueService extends BaseService implements PostCatalogueServiceInterface{

    protected $repository;

    protected $with = ['users'];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'post_catalogues';
    protected $cacheTags = ['post_catalogues:collection'];
    public function __construct(PostCatalogueRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? PostCatalogueResource::collection($resource) : new PostCatalogueResource($resource);
    }

    public function prepareModelData(Request $request): self
    {
        return $this->initializeBasicData($request);
    }

    protected function initializeBasicData($request) : self {
        $fillable = $this->repository->getFillable();
        $this->modelData = $request->only($fillable);
        return $this;
    }

    protected function afterSave(Request $request): self
    {
        $this->initializeNestedset();
        return $this->clearCacheById()->cacheSingleRecord()->clearCacheByTags();
    }

}