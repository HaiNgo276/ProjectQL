<?php

namespace App\Repositories;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class BaseRepository
{

    protected $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function paginate(array $specs = []){
        return $this->model
        ->customWith($specs['with'])
        ->keyword($specs['keyword'])
        ->simple($specs['filters']['simple'])
        ->complex($specs['filters']['complex'])
        ->date($specs['filters']['date'])
        ->relation($specs['filters']['relation'])
        ->orderBy($specs['sort'][0], $specs['sort'][1])
        ->when(
            $specs['type'],
            fn($q) => $q->get(),
            fn($q) => $q->paginate($specs['perpage']),
        );
    }
    
    public function insert(array $payload = []){
        return $this->model->insert($payload);
    }
    public function create(array $payload = []): Model | null
    {
        return $this->model->create($payload)->fresh();
    }
    
    public function update(int $id = 0, array $payload = []) {
        $model = $this->findById($id);
        $model->fill($payload);
        $model->save();
        return $model;
    }

    public function upsert(array $payload = [], array $key = []) {
        return  $this->model->upsert($payload, $key);
    }

    public function findById(int $id = 0, $with = [], array $column = ['*']) : mixed {
        return $this->model->select($column)->with($with)->find($id);
    }

    public function getFillable() : array {
        return $this->model->getFillable();
    }

    public function exists(int $id = 0) : bool {
        return $this->model->where('id', $id)->exists();
    }

    public function delete(int $id) : bool {
        return $this->model->where('id', $id) ->delete();
    }

    public function bulkDelete(array $ids = []) : bool {
        return $this->model->whereIn('id', $ids)->delete();
    }

    public function findByWhereIn(string $whereInField = '', array $whereIn = []){
        return $this->model->whereIn($whereInField, $whereIn)->get();
    }

    public function getRelationable() : array {
        return $this->model->relationable ?? [];
    }

    public function findLimit(int $limit = 0){
        return $this->model->limit($limit)->orderBy('id', 'desc')->get();
    }

    public function findByField(string $field = '', mixed $value = '', array $with = []){
        return $this->model->where($field, '=', $value)->with($with)->first();
    }
}
