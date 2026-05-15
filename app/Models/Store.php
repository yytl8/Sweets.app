<?php

// app/Models/Store.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'name',
        'city',
        'logo',
        'description',
        'location',
        'phone',
        'seller_id',
        'created_at',
        'updated_at',
    ];



    public function seller()
    {
        return $this->belongsTo(\App\Models\Seller::class, 'seller_id');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'store_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
    public function paymentShops()
    {
        return $this->hasMany(\App\Models\PaymentShop::class);
    }
    // Store.php

    public function reviews()
    {
        return $this->hasMany(StoreReview::class);
    }
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    // public function averageRating()
    // {
    //     return $this->reviews()->avg('rating');
    // }
}
