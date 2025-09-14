<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;

class Permission extends Model
{
    use HasQuery;
    
    protected $fillable = [
        'name',
        'module',
        'value',
        'title',
        'description',
        'publish',
        'user_id'
    ];

    public $relationable = [
        
    ];
        
}
