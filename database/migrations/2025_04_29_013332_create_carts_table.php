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
    // database/migrations/xxxx_xx_xx_xxxxxx_create_carts_table.php

    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // مرجع للمستخدم
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // مرجع للمنتج
            $table->integer('quantity')->default(1); // الكمية
            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade'); // مرجع للبائع
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('carts');
    }
};
