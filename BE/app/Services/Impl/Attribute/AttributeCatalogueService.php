<?php
namespace App\Services\Impl\Attribute;

use App\Http\Resources\Attribute\AttributeCatalogueResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Attribute\AttributeCatalogueServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Attribute\AttributeCatalogueRepository;


class AttributeCatalogueService extends BaseService implements AttributeCatalogueServiceInterface{

    protected $repository;

    protected $with = [];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'attribute_catalogues';
    protected $cacheTags = ['attribute_catalogues:collection'];
    public function __construct(AttributeCatalogueRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? AttributeCatalogueResource::collection($resource) : new AttributeCatalogueResource($resource);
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