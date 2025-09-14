<?php

namespace App\Services\Interfaces;

interface ImageServiceInterface {
    public function upload($files, $folder, $pipeLine, $overrideOptions);
}