<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttributeCatalogue extends Model
{
    use HasQuery;
    
    protected $fillable = [
        'name',
        'data_type',
        'unit',
        'publish',
        'user_id'
    ];

    public $relationable = [
        
    ];
        
    public function attributes() : HasMany {
        return $this->hasMany(Attribute::class, 'attribute_catalogue_id');
    }

    public function users() : BelongsTo {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
