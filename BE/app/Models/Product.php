<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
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
        'price',
        'product_catalogue_id',
        'image',
        'album',
        'publish',
        'order',
        'user_id',
        'deleted_at',
        'code',
        'made_in'
    ];

    public $relationable = [
        'product_catalogues'
    ];

    protected function casts(): array
    {
        return [
            'album' => 'json',
        ];
    }

    public function product_catalogues(): BelongsToMany
    {
        return $this->belongsToMany(ProductCatalogue::class, 'product_catalogue_product');
    }

    public function  users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    public function product_variants() : HasMany {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }
}
