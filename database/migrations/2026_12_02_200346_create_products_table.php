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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); //thêm khóa ngoại liên kết với bảng categories
            
            $table->string('name');  //thêm tên
            $table->integer('price')->unsigned();  //thêm giá, dùng integer là giá số nguyên, về sau có thể dùng decimal nếu muốn giá có phần thập phân
            $table->string('image')->nullable();  //thêm hình ảnh
            $table->text('description')->nullable();  //thêm mô tả

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
