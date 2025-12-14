<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'total',
        'status',
        'note',
    ];
    protected $casts = [
        'total' => 'decimal:2',
    ];

    // Quan hệ với User (nếu khách đăng nhập thì có)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Chi tiết đơn hàng
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper để lấy trạng thái đẹp hơn
    public function getStatusBadgeAttribute()
    {
        return match ($this->status) {
            'pending'     => '<span class="badge bg-warning">Chờ xử lý</span>',
            'processing'  => '<span class="badge bg-info">Đang xử lý</span>',
            'completed'   => '<span class="badge bg-success">Hoàn thành</span>',
            'cancelled'   => '<span class="badge bg-danger">Đã hủy</span>',
            default       => '<span class="badge bg-secondary">Không xác định</span>',
        };
    }
}