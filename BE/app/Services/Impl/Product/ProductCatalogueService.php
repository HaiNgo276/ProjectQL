<?php
namespace App\Services\Impl\Product;

use App\Http\Resources\Product\ProductCatalogueResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Product\ProductCatalogueServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Product\ProductCatalogueRepository;


class ProductCatalogueService extends BaseService implements ProductCatalogueServiceInterface{

    protected $repository;

    protected $with = [];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'product_catalogues';
    protected $cacheTags = ['product_catalogues:collection'];
    public function __construct(ProductCatalogueRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? ProductCatalogueResource::collection($resource) : new ProductCatalogueResource($resource);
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