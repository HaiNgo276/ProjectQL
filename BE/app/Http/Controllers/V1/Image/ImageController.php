<?php
namespace App\Http\Controllers\V1\Image;

use App\Http\Controllers\Controller;
use App\Enum\Common;
use App\Http\Resources\ApiResource;
use Illuminate\Support\Str;
use App\Services\Interfaces\ImageServiceInterface as ImageService;
use Illuminate\Http\Request;

class ImageController extends Controller{
    
    protected $imageService;
    protected $auth;
    protected $basePath;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
        $this->auth = auth(Common::API);
        $this->basePath = Str::before($this->auth->user()->email, '@');
    }

    public function uploadTemp(Request $request){
        $config = [
            'files' => $request->file('file'),
            'folder' => "{$this->basePath}/temp/".$request->input('session_id'),
            'pipeLine' => 'default',
            'overrideOptions' => []
        ];
        $result = $this->imageService->upload(...$config);
        $response = [
            'id' => uniqid('temp_', true),
            'url' => asset('storage/'.$result['files']['path'])
        ];
        return ApiResource::ok($response, 'Upload thành công');
    }
}