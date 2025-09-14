<?php
namespace App\Services\Impl\Post;

use App\Http\Resources\Post\PostResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\Post\PostServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\Post\PostRepository;
use App\Traits\HashUpload;
use App\Enum\Common;

class PostService extends BaseService implements PostServiceInterface{

    use HashUpload;

    protected $repository;
    protected $auth;
    protected $with = ['post_catalogues', 'users'];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'posts';
    protected $cacheTags = ['posts:collection'];
    public function __construct(PostRepository $repository)
    {
        $this->repository = $repository;
        $this->auth = auth(Common::API);
        parent::__construct($repository);
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? PostResource::collection($resource) : new PostResource($resource);
    }

    public function prepareModelData(Request $request): self
    {
        return $this->initializeBasicData($request)->uploadImage($request, 'post/image');
    }

    protected function initializeBasicData($request) : self {
        $fillable = $this->repository->getFillable();
        $this->modelData = $request->only($fillable);
        return $this;
    }

    protected function afterSave(Request $request): self
    {
        $this->moveImages($request, folder: 'posts/album');
        return $this->clearCacheById()->cacheSingleRecord()->clearCacheByTags();
    }
}