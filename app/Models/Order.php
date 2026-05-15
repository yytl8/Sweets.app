<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public $timestamps = true;

    // في ملف Order.php
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'total_price',
        'status',
        'payment_status',

    ];

    // مصفوفة الألوان حسب الحالة
    protected static $statusColors = [
        'pending' => 'bg-warning text-dark',
        'processing' => 'bg-primary',
        'shipped' => 'bg-info',
        'delivered' => 'bg-success',
        'completed' => 'bg-success',
        'canceled' => 'bg-danger',
    ];

    // مصفوفة الترجمة العربية للحالات
    protected static $statusLabels = [
        'pending' => 'قيد المراجعة',
        'processing' => 'جار المعالجة',
        'shipped' => 'تم الشحن',
        'delivered' => 'تم التوصيل',
        'completed' => 'مكتمل',
        'canceled' => 'ملغى',
    ];

    // Accessor للون الحالة
    public function getStatusColorAttribute()
    {
        return self::$statusColors[$this->status] ?? 'bg-secondary';
    }

    // Accessor للترجمة العربية للحالة
    public function getStatusLabelAttribute()
    {
        return self::$statusLabels[$this->status] ?? $this->status;
    }
}
