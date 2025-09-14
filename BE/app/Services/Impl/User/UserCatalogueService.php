<?php
namespace App\Services\Impl\User;

use App\Http\Resources\User\UserCatalogueResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\User\UserCatalogueServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\User\UserCatalogueRepository;
use App\Enum\Common;

class UserCatalogueService extends BaseService implements UserCatalogueServiceInterface{

    protected $repository;

    protected $with = ['users', 'permissions'];
    protected $fieldSearchs = ['name', 'description'];
    protected $relationFilter = ['users', 'permissions'];

    protected $auth;

    protected $cacheKeyPrefix = 'user_catalogues';
    protected $cacheTags = ['user_catalogues:collection'];
    public function __construct(UserCatalogueRepository $repository)
    {
        $this->repository = $repository;
        $this->auth = auth(Common::API);
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? UserCatalogueResource::collection($resource) : new UserCatalogueResource($resource);
    }

    public function prepareModelData(Request $request): self
    {
        return $this->initializeBasicData($request);
    }

    protected function initializeBasicData($request) : self {
        $fillable = $this->repository->getFillable();
        $this->modelData = $request->only($fillable);
        $this->modelData['user_id'] = $this->auth->user()->id;
        return $this;
    }

}