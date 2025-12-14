<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
    'name',
    'slug',
    'description',
    'price',
    'sale_price',
    'stock',
    'image',
    'images',
    'category_id',
    'featured',
    'status'
];

    // THÊM HÀM NÀY LÀ XONG 100%
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}