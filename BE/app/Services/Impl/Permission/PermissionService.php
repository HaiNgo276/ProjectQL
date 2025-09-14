<?php
namespace App\Services\Impl\Permission;

use App\Http\Resources\Permission\PermissionResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Permission\PermissionServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Permission\PermissionRepository;


class PermissionService extends BaseService implements PermissionServiceInterface{

    protected $repository;

    protected $with = [];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'permissions';
    protected $cacheTags = ['permissions:collection'];
    public function __construct(PermissionRepository $repository)
    {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? PermissionResource::collection($resource) : new PermissionResource($resource);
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