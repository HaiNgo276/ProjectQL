<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasQuery;
    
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
        'post_catalogue_id',
        'image',
        'album',
        'publish',
        'order',
        'user_id',
        'deleted_at',
    ];

    public $relationable = [
        'post_catalogues'
    ];

    protected function casts(): array
    {
        return [
            'album' => 'json',
        ];
    }

    public function post_catalogues() : BelongsToMany{
        return $this->belongsToMany(PostCatalogue::class, 'post_catalogue_post');
    }

    public function  users() : BelongsTo {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
