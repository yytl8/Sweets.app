<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');

            // الحقول الإضافية المتوافقة مع نموذج التسجيل
            $table->string('store_name')->nullable();    // userstore في النموذج
            $table->date('birth_date')->nullable();     // تاريخ الميلاد
            $table->string('passport')->nullable();     // جواز السفر
            $table->string('state')->nullable();       // المنطقة
            $table->string('city')->nullable();       // المدينة

            // اختيارية
            $table->string('phone')->unique();
            $table->string('profile_image')->nullable();
            $table->boolean('is_active')->default(true);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sellers');
    }
};
