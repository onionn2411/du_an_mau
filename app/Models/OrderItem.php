<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_image',
        'price',
        'quantity',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Thuộc về đơn hàng
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Thuộc về sản phẩm (nếu cần)
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Tổng tiền của dòng này
    public function getSubTotalAttribute(): float
    {
        return $this->price * $this->quantity;
    }
}