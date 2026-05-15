<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class Seller extends Authenticatable implements MustVerifyEmail
{
    public function store()
    {
        return $this->hasOne(Store::class);
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'userstore',
        'birth_date',
        'is_active',
        'phone',
        'country_code',
        // 'country_key', // إضافة هذا الحقل لتخزين مفتاح الدولة
        'city',
        'state',
        'api_token',
        'remember_token',
        // 'dial_code', // إضافة هذا الحقل لتخزين رمز الاتصال الدولي
        'role', // إضافة هذا الحقل لتحديد نوع المستخدم
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
