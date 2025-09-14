<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;

class UserCatalogue extends Model
{
    use HasQuery;
    
    protected $fillable = [
        'name',
        'publish',
        'description',
        'canonical'
    ];

    public $relationable = [
        'users',
        'permissions'
    ];

    protected $attributes = [
        'publish' => 2
    ];
        
    public function users(): BelongsToMany{
        return $this->belongsToMany(User::class, 'user_catalogue_user');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_catalogue_permission');
    }
    
}
