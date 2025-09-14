<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;

trait HasTransaction
{

    protected function beginTransaction(): self
    {
        DB::beginTransaction();
        return $this;
    }

    protected function rollback(): self
    {
        DB::rollback();
        return $this;
    }

    protected function commit(): self
    {
        DB::commit();
        return $this;
    }

    protected function checkModelExists(?int $id = null): self
    {
        if ($id && !$this->model = $this->repository->findById($id)) {
            throw new ModelNotFoundException("Ban ghi khong ton tai");
        }
        return $this;
    }

    protected function beforeSave(?int $id = null): self
    {
        return $this->checkModelExists($id);
    }


    protected function afterSave(Request $request): self
    {
        return $this->clearCacheById()->cacheSingleRecord()->clearCacheByTags();
    }

    protected function handleRelation(Request $request): self
    {
        $relationable = $this->repository->getRelationable();
        if (count($relationable)) {
            foreach ($relationable as $key => $relation) {
                if ($request->has($relation) && !is_null($request->{$relation})) {
                    $this->model->{$relation}()->sync($request->{$relation});
                }
            }
        }
        return $this;
    }

    protected function getResult()
    {
        if($this->result instanceof LengthAwarePaginator){
            $this->result->through(function($item){
                return $this->getResource($item);
            });
        }else if($this->result instanceof Collection) {
            return $this->getResource($this->result, 'collection');
        }else if ($this->result instanceof Model) {
            if($this->model){ 
                $this->result->load($this->with);
            }
            return $this->getResource($this->result);
        }
        return $this->result;
    }

    protected function saveModel(?int $id = null): self
    {

        $this->model = ($id)
            ? $this->repository->update($id, $this->modelData)
            : $this->repository->create($this->modelData);
        $this->result = $this->model;
        return $this;
    }

    protected function beforeDelete(int $id): self
    {
        return $this->checkModelExists($id);
    }

    protected function deleteModel(int $id): self
    {
        $this->result = $this->repository->delete($id);
        return $this;
    }

    protected function afterDelete(): self
    {
        return $this->clearCacheById()->clearCacheByTags();
    }

    protected function beforeBulkDelete(Request $request): self
    {
        $records = $this->repository->findByWhereIn('id', $request->ids);
        if (count($records) !== count($request->ids)) {
            throw new ModelNotFoundException("Có một số bản ghi không tồn tại, hãy kiểm tra lại");
        }
        return $this;
    }

    protected function bulkDeleteModel(Request $request): self
    {
        $this->result = $this->repository->bulkDelete($request->ids);
        return $this;
    }

    protected function afterBulkDelete(Request $request): self
    {
        foreach($request as $key => $val){
            $this->clearCacheById($val);
        }
        return $this->clearCacheByTags();
    }

    protected function beforeBulkSave(Request $request, string $action = ''): self
    {
        if ($action === 'update') {
            $payload = $request->input('data', []);
            $ids = [];
            foreach ($payload as $key => $val) {
                $ids[] = $val['id'];
            }
            $this->model = $this->repository->findByWhereIn('id', $ids);
            if (count($this->model) !== count($ids)) {
                $idDiff = array_values(array_diff($ids, $this->model->pluck('id')->toArray()));
                throw new ModelNotFoundException("Có một số bản ghi không tồn tại, hãy kiểm tra lại");
            }
        }

        return $this;
    }

    protected function bulkSaveModel(Request $request, string $action = ''): self
    {
        $newData = [];
        $fillable = $this->repository->getFillable();
        array_push($fillable, 'created_at', 'updated_at');
        foreach ($request->data as $key => $val) {
            foreach ($val as $keyVal => $itemVal) {
                if (in_array($keyVal, $fillable)) {
                    $newData[$key][$keyVal] = $itemVal;
                }
            }
        }

        $this->result = match ($action) {
            'store' => $this->repository->insert($newData),
            'update' => $this->repository->upsert($newData, ['id'])
        };

        return $this;
    }

    protected function bulkHandleRelation(Request $request, String $action = ''): self
    {

        if ($action === 'store') {
            $this->model = $this->repository->findLimit(count($request->data));
        }
        $relationable = $this->repository->getRelationable();
        $payload = $request->data;
        krsort($payload);
        $payload = array_values($payload);
        if (count($relationable)) {
            foreach ($relationable as $key => $relation) {
                foreach($this->model as $keyModel => $item){
                    if (isset($payload[$keyModel][$relation]) && !is_null($payload[$keyModel][$relation])) {
                        $item->{$relation}()->sync($payload[$keyModel][$relation]);
                    }
                }
            }
        }

        return $this;
    }

    protected function afterBulkSave(): self
    {
        return $this->cacheCollectionRecord($this->model)->clearCacheByTags();
    }

    protected function beforeProcesRelation(Request $request) : self{
        return $this->checkModelExists($request->id);
    }

    protected function mainProcessRelation(Request $request, string $action = '') : self{
        $this->result = $this->model->{$request->with}()->{$action}($request->ids);
        return $this;
    }
    
    protected function aferProcessRelation() : self{
        return $this->clearCacheByTags();
    }
}
