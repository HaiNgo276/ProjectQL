<?php

namespace App\Services\Interfaces\User;
use App\Services\Interfaces\BaseServiceInterface;

interface UserCatalogueServiceInterface extends BaseServiceInterface{
    public function getResource($resource, $type = 'model');
}
