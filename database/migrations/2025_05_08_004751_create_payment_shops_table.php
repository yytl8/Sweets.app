<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_payments_table.php
    public function up()
    {
        Schema::create('payment_shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores');
            $table->decimal('amount', 8, 2); // مبلغ الدفع
            $table->string('payment_method'); // مثل: 'credit_card', 'paypal', إلخ.
            $table->enum('status', ['pending', 'approved', 'rejected']); // حالة الدفع
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_shops');
    }
};
