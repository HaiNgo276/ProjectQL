<?php
namespace App\Traits;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;

trait HashCache {
    
    protected $cacheKeyPrefix = '';
    protected $cacheTTL = 3600;

    protected function getRandomTTL():int {
        return rand(3600, 7200);
    }

    protected function setCacheTTL(?int $ttl= null){
        $this->cacheTTL = $ttl ?? $this->getRandomTTL();
    }

    protected function generateSingleCacheKey(?int $id = null) : string {
        if(!$id){
            $id = $this->model ? $this->model->getKey() : request()->route(substr($this->cacheKeyPrefix, 0, -1));
        }
        return "{$this->cacheKeyPrefix}:single:{$id}";
    }

    protected function cacheSingleRecord() :self{
        $cacheKey = $this->generateSingleCacheKey();
        $cacheData = $this->getResult();
        Cache::put($cacheKey, $cacheData, $this->cacheTTL);
        return $this;
    }

    protected function cacheCollectionRecord(Collection $collection): self {
        foreach ($collection as $item) {
            $this->clearCacheById($item->id);
            $cacheKey = $this->generateSingleCacheKey($item->id);
            $cacheData = $this->getResource($item);
            Cache::put($cacheKey, $cacheData, $this->cacheTTl);
        }

        return $this;
    }

    protected function clearCacheById(?int $id = null) : self {
        $cacheKey = $this->generateSingleCacheKey($id);
        Cache::forget($cacheKey);
        return $this;
    }

    protected function generateCollectionCacheKey(array $params = []){
        krsort($params);
        $hash = md5(serialize($params));
        return "{$this->cacheKeyPrefix}:collection:{$hash}";
    }

    protected function clearCacheByTags() : self{
        Cache::tags($this->cacheTags)->flush();
        return $this;
    }
}