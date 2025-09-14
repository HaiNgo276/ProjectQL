<?php

namespace App\Pipelines\Image\Pipes;

abstract class AbstractImagePipeline {

    protected $options;

    public function __construct(array $options = [])
    {
        $this->options = $options;
    }
}