<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'method',
        'reference',
        'screenshot',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // في ملف Payment.php
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
