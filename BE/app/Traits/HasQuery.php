<?php
namespace App\Traits;

use Illuminate\Support\Carbon;

trait HasQuery {
    
    public function scopeCustomWith($query, array $with =[]){
        $query->with($with);
        // $query->withCount($with);
        return $query;
    }

    public function scopeKeyword($query, array $keyword = []){
        if(!empty($keyword['q'])){
            foreach($keyword['fields'] as $key => $field){
                $query->orWhere($field, 'LIKE', '%'.$keyword['q'].'%');
            }
        }
        return $query;
    }

    public function scopeSimple($query, array $filters = []){
        if(count($filters)){
            foreach($filters as $key => $val){
                if($val !== 0 && !empty($val) && !is_null($val)){
                    $query->where($key, $val);
                }
            }
        }
        return $query;
    }

    public function scopeComplex($query, array $filters = [])
    {
        if(count($filters)){
            foreach($filters as $field => $conditions){
                foreach($conditions as $operator => $val){
                    switch ($operator) {
                        case 'gt':
                            $query->where($field, '>', $val);
                            break;
                        case 'gte':
                            $query->where($field, '>=', $val);
                            break;
                        case 'lt':
                            $query->where($field, '<', $val);
                            break;
                        case 'lte':
                            $query->where($field, '<=', $val);
                            break;
                        case 'eq':
                            $query->where($field, '=', $val);
                            break;
                        case 'between':
                            [$min, $max] = explode(',', $val);
                            if($max > $min){
                                $query->whereBetween($field, [$min, $max]);
                            }
                            break;
                        case 'in':
                            $in = explode(',', $val);
                            if (count($in)) {
                                $query->whereIn($field, $in);
                            }
                            break;
                        default:
                            # code...
                            break;
                    }
                }
            }
        }
        return $query;
    }

    public function scopeDate($query, array $filters = []){
        if(count($filters)){
            foreach($filters as $field => $conditions){
                foreach($conditions as $operator => $date){
                    $explodeDate = explode(',', $date);
                    if(count($explodeDate) === 1){
                        $dateFormat = Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
                    }
                    switch ($operator) {
                        case 'gt':
                            $query->whereDate($field, '>', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'gte':
                            $query->whereDate($field, '>=', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'lt':
                            $query->whereDate($field, '<', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'lte':
                            $query->whereDate($field, '<=', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'eq':
                            $query->whereDate($field, '=', Carbon::parse($dateFormat)->startOfDay());
                            break;
                        case 'between':
                            [$startDate, $endDate] = $explodeDate;
                            $startDate = Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
                            $endDate = Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
                            
                            $query->whereBetween($field,
                            [Carbon::parse($startDate)->startOfDay(), 
                            Carbon::parse($endDate)->startOfDay()
                            ]);
                            break;
                        default:
                            # code...
                            break;
                    }
                }
            }
        }
        return $query;
    }

    public function scopeRelation($query, array $relationFilter = []){
        if(count($relationFilter)){
            foreach($relationFilter as $model => $conditions){
                $query->whereHas($model, function($subQuery) use ($conditions){
                    $this->applyRelationRecursive($subQuery, $conditions);
                });
            }
        }
        return $query;
    }

    private function applyRelationRecursive($query, $conditions){
        $fieldConditions = [];
        $relationConditions = [];

        foreach($conditions as $key => $val){
            if(isset($val) && is_array($val) && array_intersect_key($val, array_flip(['gt', 'lt', 'gte', 'lte', 'eq', 'in', 'between']))){
                $fieldConditions[$key] = $val;
            }else{
                $relationConditions[$key] = $val;
            }
        }
        $this->scopeComplex($query, $fieldConditions);
        if(count($relationConditions)){
            foreach($relationConditions as $key => $val){
                if (!empty($val)) {
                    $query->whereHas($key, function ($recursiveQuery) use ($val) {
                        $this->applyRelationRecursive($recursiveQuery, $val);
                    });
                } else {
                    $query->whereHas($key);
                }
            }
        }
    }

}