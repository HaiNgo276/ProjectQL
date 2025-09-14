<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\HasQuery;

class ProductVariant extends Model
{
    use HasQuery;
    
    protected $fillable = [
        'uuid',
        'product_id',
        'user_id',
        'code',
        'stock',
        'sku',
        'price',
        'barcode',
        'album',
        'publish'
    ];

    public $relationable = [
        
    ];
        
    public function attributes() : BelongsToMany {
        return $this->belongsToMany(Attribute::class, 'product_variant_attribute');
    }
}
