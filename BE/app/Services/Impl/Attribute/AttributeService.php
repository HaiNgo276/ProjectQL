<?php
namespace App\Services\Impl\Attribute;

use App\Http\Resources\Attribute\AttributeResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Attribute\AttributeServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Attribute\AttributeRepository;


class AttributeService extends BaseService implements AttributeServiceInterface{

    protected $repository;

    protected $with = [];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'attributes';
    protected $cacheTags = ['attributes:collection'];
    public function __construct(AttributeRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? AttributeResource::collection($resource) : new AttributeResource($resource);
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