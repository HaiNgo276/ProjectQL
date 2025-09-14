<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
 
class PostCatalogue extends Model
{
    use HasQuery, SoftDeletes;
    
    protected $fillable = [
        'name',
        'canonical',
        'description',
        'content',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'schema',
        'iframe',
        'parent_id',
        'lft',
        'rgt',
        'level',
        'image',
        'icon',
        'album',
        'extra_album',
        'publish',
        'order',
        'user_id',
        'deleted_at',

    ];

    public $relationable = [
        
    ];

    public function users(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function posts(): BelongsToMany {
        return $this->belongsToMany(Post::class, 'post_catalogue_post');
    }
        
}
