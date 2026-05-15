<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentShop extends Model
{
    protected $fillable = ['store_id', 'amount', 'payment_method', 'status'];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
