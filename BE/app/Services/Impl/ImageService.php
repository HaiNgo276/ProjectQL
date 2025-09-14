<?php
namespace App\Services\Impl;

use App\Services\Interfaces\ImageServiceInterface;
use Intervention\Image\ImageManager;
use App\Pipelines\Image\ImagePipelineManager;

class ImageService implements ImageServiceInterface {

    private $config;
    private $uploadedFiles = [];
    private $errors = [];

    protected $imagePipelineManager;

    public function __construct(ImagePipelineManager $imagePipelineManager) {
        $this->imagePipelineManager = $imagePipelineManager;
        $this->config = config('upload');
    }

    public function upload($files, $folder, $pipeLine, $overrideOptions){
        if($files){
            $this->uploadedFiles = [];
            $this->errors = [];
            if(is_array($files) && count($files)){
                return $this->multipleUpload($files, $folder, $pipeLine, $overrideOptions);
            }

            return $this->singleUpload($files, $folder, $pipeLine, $overrideOptions);
        }
    }

    private function multipleUpload($files, $folder, $pipeLine, $overrideOptions){
        foreach($files as $key => $file){
            try {
                $result = $this->handleUpload($file, $folder, $pipeLine, $overrideOptions);
                $this->uploadedFiles[] = $result;
            } catch (\Throwable $th) {
                $this->errors = [
                    'file' => $file->getClientOriginalName(),
                    'error' => $th->getMessage()
                ];
            }
        }
        return $this->generateResponse();
    }

    private function singleUpload($files, $folder, $pipeLine, $overrideOptions){
        try {
            $result = $this->handleUpload($files, $folder, $pipeLine, $overrideOptions);
            $this->uploadedFiles = $result;
        } catch (\Throwable $th) {
            $this->errors = [
                'file' => $files->getClientOriginalName(),
                'error' => $th->getMessage()
            ];
        }
        return $this->generateResponse();
    }

    private function handleUpload($files, $folder, $pipeLine, $overrideOptions){
        $overrideOptions['storage'] = array_merge(
            $overrideOptions ?? [],
            ['path' => $this->buildPath($folder)]
        );
        $image = ImageManager::gd()->read($files);
        $image->originalFile = $files;
        $process = $this->imagePipelineManager->process($image, $pipeLine, $overrideOptions);
        return [
            'path' => $process->path
        ];
    }

    private function generateResponse() {
        $response = [
            'success' => count($this->errors) === 0,
            'files' => $this->uploadedFiles,
        ];
        if(!empty($this->errors)){
            $response['error'] = $this->errors;
        }
        return $response;
    }

    private function buildPath($folder){
        $path = trim("{$this->config['image']['base_path']}/{$folder}/");
        return $path;
    }
}