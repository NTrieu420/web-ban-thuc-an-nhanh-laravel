<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image', 'category_id']; // Thêm thuộc tính fillable để cho phép mass assignment cho các trường

    //Lấy tên danh mục của sản phẩm
    public function category()
    {
        return $this->belongsTo(Category::class); // Một sản phẩm thuộc về một danh mục (Quan hệ n-1)
    }
}
