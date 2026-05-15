<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\Review;
use App\Models\Store;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // app/Models/User.php

    public function store()
    {
        return $this->hasOne(Store::class, 'user_id');
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }
    public function seller()
    {
        return $this->hasOne(Seller::class);
    }
    public function wishlist()
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }
    public function cart()
    {
        return $this->belongsToMany(Product::class, 'carts')->withPivot('quantity')->withTimestamps();
    }
    // app/Models/User.php
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
    // public function reviews()
    // {
    //     return $this->hasMany(StoreReview::class);
    // }

    // public function averageRating()
    // {
    //     return $this->reviews()->avg('rating');
    // }



    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
