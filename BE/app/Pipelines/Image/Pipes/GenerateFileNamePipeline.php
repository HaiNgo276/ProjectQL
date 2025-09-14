<?php

namespace App\Pipelines\Image\Pipes;

use App\Pipelines\Image\Pipes\AbstractImagePipeline;
use Illuminate\Support\Str;

class GenerateFileNamePipeline extends AbstractImagePipeline
{

    public function handle($image, \Closure $next)
    {
        if(!isset($image->fileName)) {
            $originalFileName = $image->originalFile->getClientOriginalName();
            $extension = $image->originalFile->getClientOriginalExtension();
            $image->fileName = Str::uuid() . '.' . $extension;
            $image->originalName = $originalFileName;
        }
        return $next($image);
    }
}
