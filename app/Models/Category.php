<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description']; // Thêm thuộc tính fillable để cho phép mass assignment cho trường 'name'

    public function products()
    {
        return $this->hasMany(Product::class); // Một danh mục có nhiều sản phẩm (Quan hệ 1-n)
    }
}
