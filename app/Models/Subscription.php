<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'duration',
        'features',
    ];

    // إذا كانت الخصائص مخزنة كـ JSON
    // protected $casts = [
    //     'features' => 'array',
    // ];

    // علاقة الاشتراك بالمتاجر (Stores)
    public function stores()
    {
        return $this->hasMany(Store::class);
    }
}
