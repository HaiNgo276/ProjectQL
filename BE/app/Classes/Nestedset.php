<?php
namespace App\Classes;

use App\Enum\Common;
use Illuminate\Support\Facades\DB;

class Nestedset {

    protected $data;
    protected $auth;
    protected $lft;
    protected $rgt;
    protected $level;
    protected $params;
    protected $count;
    protected $count_level;
    protected $checked;

    public function __construct(mixed $params = null)
    {
        $this->params = $params;
        $this->data = null;
        $this->auth = auth(Common::API);
        $this->lft = null;
        $this->rgt = null;
        $this->level = null;
        $this->count = 0;
        $this->count_level = 0;
        $this->checked = null;
    }
    
    public function get(){
        $this->data = DB::table($this->params['table'])
                    ->select(['id', 'name', 'parent_id', 'lft', 'rgt', 'level'])
                    ->whereNull('deleted_at')
                    ->orderBy('lft', 'asc')
                    ->get()
                    ->toArray();
    }
    
    public function set(){
        $arr = null;
        if(isset($this->data) && count($this->data)){
            foreach($this->data as $key => $val){
                $arr[$val->id][$val->parent_id] = 1;
                $arr[$val->parent_id][$val->id] = 1;
            }
        }
        return $arr;
    }

    public function recursive($start = 0, $arr = null){
        $this->lft[$start] = ++$this->count;
        $this->level[$start] = $this->count_level;
        if(isset($arr) && is_array($arr) && count($arr)){
            foreach($arr as $key => $val){
                if((isset($arr[$start][$key]) || isset($arr[$key][$start])) && (!isset($this->checked[$start][$key]) && !isset($this->checked[$key][$start]))){
                    $this->count_level++;
                    $this->checked[$start][$key] = 1;
                    $this->checked[$key][$start] = 1;
                    $this->recursive($key, $arr);
                    $this->count_level--;
                }
            }
        }
        $this->rgt[$start] = ++$this->count;
    }

    public function action(){
        if(isset($this->level) && is_array($this->level) && isset($this->lft) && is_array($this->lft) && isset($this->rgt) && is_array($this->rgt)){
            $data = null;
            foreach($this->level as $key => $val){
                if($key == 0) continue;
                $data[] = [
                    'id' => $key,
                    'level' => $val,
                    'lft' => $this->lft[$key],
                    'rgt' => $this->rgt[$key],
                    'user_id' => $this->auth->user()->id
                ];
            }
            if(isset($data) && is_array($data) && count($data)){
                DB::table($this->params['table'])->upsert($data, 'id', ['lft', 'rgt', 'level']);
            }
        }
    }
}