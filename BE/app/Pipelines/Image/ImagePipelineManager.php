<?php
namespace App\Pipelines\Image;

use App\Pipelines\Image\Pipes\GenerateFileNamePipeline;
use App\Pipelines\Image\Pipes\OptimizeImagePipeline;
use App\Pipelines\Image\Pipes\StorageImagePipeline;
use Illuminate\Pipeline\Pipeline;

class ImagePipelineManager {
    
    protected $defaultPipeline = [
        'generate_filename' => GenerateFileNamePipeline::class,
        'optimize' => OptimizeImagePipeline::class,
        'storage' => StorageImagePipeline::class
    ];

    public function process($image, string $pipelineKey = 'default', array $overrideOptions = []){
        $pipeLineConfig = config("upload.image.pipeLines.{$pipelineKey}");
        $pipes = collect($pipeLineConfig)->filter(fn($config) => $config['enabled'] ?? true)
                ->map(function($config, $pipename) use ($overrideOptions){
                    $class = $this->defaultPipeline[$pipename] ?? null;
                    if(!$class) return null;
                    return new $class(array_merge(
                        $config,
                        $overrideOptions[$pipename] ?? []
                    ));
                })->filter()->values()->toArray();
        return app(Pipeline::class)->send($image)->through($pipes)->thenReturn();  
    }
}