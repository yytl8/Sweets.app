<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhotoProduct extends Model
{

        use HasFactory;
    protected $table = 'photos_products';
    public $timestamps = false;

    protected $fillable = ['PRODUCTS_ID', 'PATH'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
