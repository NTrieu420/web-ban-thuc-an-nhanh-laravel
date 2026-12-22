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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); //thêm khóa ngoại liên kết với bảng users
            $table->string('customer_name');  //thêm tên khách hàng
            $table->string('phone');  //thêm số điện thoại khách hàng
            $table->text('address');  //thêm địa chỉ khách hàng
            $table->integer('total');  //thêm tổng giá trị đơn hàng
            $table->string('status')->default('pending');  //thêm trạng thái đơn hàng, mặc định là pending (đang chờ xử lý)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
