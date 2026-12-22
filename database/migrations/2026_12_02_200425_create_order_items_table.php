<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade'); //thêm khóa ngoại liên kết với bảng orders
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); //thêm khóa ngoại liên kết với bảng products
            $table->string('product_name');  //thêm tên sản phẩm
            $table->integer('price');  //thêm giá sản phẩm
            $table->integer('quantity');  //thêm số lượng sản phẩm
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
