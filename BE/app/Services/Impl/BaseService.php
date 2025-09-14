<?php

namespace App\Services\Impl;

use App\Classes\Nestedset;
use App\Services\Interfaces\BaseServiceInterface;
use App\Traits\HasTransaction;
use Illuminate\Http\Request;
use Exception;
use App\Traits\HashCache;
use Illuminate\Support\Facades\Cache;

abstract class BaseService implements BaseServiceInterface {

    use HasTransaction, HashCache;


    private const RECORD_TYPE = 'all';

    protected $repository;
    protected $model;
    protected $modelData;
    protected $result;
    protected $with = [];
 
    protected $perpage = 20;
    protected $sort = ['id', 'desc'];
    protected $fieldSearchs = ['name'];
    protected $simpleFilter = ['publish'];
    protected $complexFilter = ['id'];
    protected $dateFilter = ['created_at'];
    protected $relationFilter = [];

    protected $nested;

    public function __construct($repository)
    {
        $this->repository = $repository;
        $this->setCacheTTL();
    }

    public abstract function getResource($resource, $type = 'model');
    protected abstract function prepareModelData(Request $request) : self;


    private function buildFilter(Request $request, array $filter = []) : array {
        $conditions = [];
        foreach($filter as $key => $val){
            if($request->has($val)){
                $conditions[$val] = $request->{$val};
            }
        }
        return $conditions;
    }

    private function specifications(Request $request) : array {
        // $sort = explode(',', $request->sort);
        // if(count($sort) < 2){
        //     throw new Exception("Tham số sắp xếp không hợp lệ");
        // }
        return [
            'type' => $request->type === self::RECORD_TYPE,
            'perpage' => $request->perpage ?? $this->perpage,
            'sort' => $request->sort ? explode(',', $request->sort) : $this->sort,
            'with' => $this->with,
            'keyword' => [
                'q' => $request->keyword,
                'fields' => $this->fieldSearchs
            ],
            'filters' => [
                'simple' => $this->buildFilter($request, $this->simpleFilter),
                'complex' => $this->buildFilter($request, $this->complexFilter),
                'date' => $this->buildFilter($request, $this->dateFilter),
                'relation' => $this->buildFilter($request, $this->relationFilter),
            ]
        ];
    }

    public function paginate(Request $request){
        $cacheKey = $this->generateCollectionCacheKey($request->all());
        $lockKey = "lock:{$cacheKey}";
        $cacheTags = "{$this->cacheKeyPrefix}:collection";

        $this->result = Cache::lock($lockKey, 5)->block(5, function() use ($request, $cacheTags, $cacheKey){
            $specifications = $this->specifications($request);
            return Cache::tags([$cacheTags])->remember($cacheKey, $this->cacheTTL, function() use ($specifications){
                return $this->repository->paginate($specifications);
            });
        });   
        return $this->getResult();
    }

    public function save(Request $request, ?int $id = null){

        try {
            return $this->beginTransaction()
                        ->prepareModelData($request, $id)
                        ->beforeSave($id)
                        ->saveModel($id)
                        ->afterSave($request)
                        ->handleRelation($request)
                        ->commit()
                        ->getResult();
        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    public function delete(int $id){
        try {
            return $this->beginTransaction()
                        ->beforeDelete($id)
                        ->deleteModel($id)
                        ->afterDelete()
                        ->commit()
                        ->getResult();

        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    public function show(int $id) {
        return $this->checkModelExists($id)
                    ->findById($id)
                    ->getResult();
    }

    protected function findById($id) : self {
        // $cacheKey = $this->generateSingleCacheKey($id);
        // $lockKey = "lock:{$cacheKey}";
        // $this->result = Cache::lock($lockKey, 5) ->block(5, function() use ($cacheKey, $id){
        //     return Cache::remember($cacheKey, $this->cacheTTL, function() use ($id){
        //         return $this->repository->findById($id, $this->with);
        //     });
        // });
        $this->result = $this->repository->findById($id, $this->with);
        return $this;
    }

    public function bulkDestroy(Request $request){
        try {
            return $this->beginTransaction()
                        ->beforeBulkDelete($request)
                        ->bulkDeleteModel($request)
                        ->afterBulkDelete($request)
                        ->commit()
                        ->getResult();
        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    public function bulkSave(Request $request, string $action = ''){
        try {
            return $this->beginTransaction()
                        ->beforeBulkSave($request, $action)
                        ->bulkSaveModel($request, $action)
                        ->afterBulkSave()
                        ->bulkHandleRelation($request, $action)
                        ->commit()
                        ->getResult();
        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    public function processRelation(Request $request, string $action = ''){
        try {
            return $this->beginTransaction()
                        ->beforeProcesRelation($request)
                        ->mainProcessRelation($request, $action)
                        ->aferProcessRelation()
                        ->commit()
                        ->getResult();
        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    public function findByField(string $field = '', mixed $value = ''){
        $cacheKey = "{$this->cacheKeyPrefix}:{$field}:{$value}";
        $lockKey = "lock:{$cacheKey}";
        $this->result = Cache::lock($lockKey, 5)->block(5, function () use ($cacheKey, $field, $value) {
            return Cache::remember($cacheKey, $this->cacheTTL, function () use ($field, $value) {
                return $this->repository->findByField($field, $value, $this->with);
            });
        });
        return $this->getResult();
       
    }

    public function initializeNestedset():self {
        $this->nested = new Nestedset([
            'table' => $this->cacheKeyPrefix
        ]);

        $this->nested->get();
        $this->nested->recursive(0, $this->nested->set());
        $this->nested->action();
        return $this;
    }

}