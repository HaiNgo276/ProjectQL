<?php
namespace App\Services\Impl\Product;

use App\Http\Resources\Product\ProductVariantResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Product\ProductVariantServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Product\ProductVariantRepository;


class ProductVariantService extends BaseService implements ProductVariantServiceInterface{

    protected $repository;

    protected $with = [];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'product_variants';
    protected $cacheTags = ['product_variants:collection'];
    public function __construct(ProductVariantRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? ProductVariantResource::collection($resource) : new ProductVariantResource($resource);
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

}