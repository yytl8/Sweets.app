<?php
// app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Store;
use App\Models\PhotoProduct;
use App\Models\User;
use App\Models\Order;
use App\Models\Review;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Rating;


class Product extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'seller_id',
        'store_id',
        'category_id',
        'discount'
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function photosProducts()
    {
        return $this->hasMany(PhotoProduct::class); // أو ما يقابلها
    }
    public function wishlist()
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }
    public function orders()
    {

        return $this->hasMany(Order::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function seller()
    {
        return $this->belongsTo(Seller::class); // وليس User::class!
    }
    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }
    public function cartItems()
    {
        return $this->hasMany(Cart::class);
    }
    public function getReviewsAvgRatingAttribute()
    {
        return $this->reviews()->avg('rating');
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class); // تأكد من أن هذا الاسم مطابق للعلاقة في قاعدة البيانات
    }
}
