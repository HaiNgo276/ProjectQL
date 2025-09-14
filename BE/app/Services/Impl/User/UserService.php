<?php
namespace App\Services\Impl\User;

use App\Http\Resources\User\UserResource;
use App\Services\Impl\BaseService;
use App\Services\Interfaces\User\UserServiceInterface;
use Illuminate\Http\Request;
use App\Repositories\User\UserRepository;
use Illuminate\Support\Str;
use App\Enum\Common;
use App\Services\Interfaces\ImageServiceInterface as ImageService;
use App\Traits\HashUpload;
use Illuminate\Support\Facades\Log;

class UserService extends BaseService implements UserServiceInterface{

    use HashUpload;
    protected $repository;

    protected $with = ['user_catalogues.permissions'];
    protected $fieldSearchs = ['name'];
    protected $relationFilter = [];

    protected $cacheKeyPrefix = 'users';
    protected $cacheTags = ['users:collection'];

    protected $auth;
    protected $baseFolder = '';
    private const PIPELINE = 'default';
    protected $imageSerive;


    public function __construct(UserRepository $repository, ImageService $imageSerive)
    {
        $this->repository = $repository;
        $this->imageSerive = $imageSerive;
        $this->auth = auth(Common::API);
        $this->baseFolder = $this->generateBasePath();
        parent::__construct($repository);
    }

    public function generateBasePath(){
        if($this->auth && $this->auth->user()){
            return Str::before($this->auth->user()->email, '@');
        }
    }

    public function getResource($resource, $type = 'model'){
        return $type === 'collection' ? UserResource::collection($resource) : new UserResource($resource);
    }

    public function prepareModelData(Request $request, ?int $id = null): self
    {
        return $this->initializeBasicData($request)
                    ->uploadImage($request);
    }

    protected function initializeBasicData($request) : self {
        $fillable = $this->repository->getFillable();
        $this->modelData = $request->only($fillable);
        $this->modelData['user_id'] = $this->auth->user()->id;
        return $this;
    }

    protected function uploadImage(Request $request) : self{
        if($request->has('image')){
            $config = [
                'files' => $request->file('image'),
                'folder' => "{$this->baseFolder}/avatar",
                'pipeLine' => self::PIPELINE,
                'overrideOptions' => [
                    'optimize' => [
                        'quality' => 100
                    ]
                ]
            ];
            $process = $this->imageSerive->upload(...$config);
            $this->modelData['image'] = $process['files']['path'];
           
        }

        return $this;
    }

    // public function uploadAlbum(Request $request): self
    // {
    //     if ($request->has('album')) {
    //         $config = [
    //             'files' => $request->album,
    //             'folder' => "{$this->baseFolder}/user/album",
    //             'pipeLine' => self::PIPELINE,
    //             'overrideOptions' => []
    //         ];
    //         $process = $this->imageSerive->upload(...$config);
    //         Log::info('ProcessImage: ', $process);
    //         $this->modelData['album'] = [...$this->existingImage, ...$process['files']];
    //     }
    //     else{
    //         $this->modelData['album'] = $this->existingImage;
    //     }
    //     return $this;
    // }
}