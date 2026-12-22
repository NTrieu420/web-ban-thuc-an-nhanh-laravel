<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Lấy toàn bộ danh mục để hiển thị ở sidebar (kể cả danh mục chưa có món)
        $categories = Category::orderBy('id', 'asc')->get();

        // Nếu có chọn danh mục (?category=ID) thì lọc theo danh mục đó
        $products = Product::with('category')
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest()
            ->get();

        // ID danh mục đang được chọn, dùng để tô sáng trên sidebar
        $activeCategory = $request->integer('category') ?: null;

        return view('welcome', compact('products', 'categories', 'activeCategory'));
    }
    // Hiển thị chi tiết sản phẩm
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show', compact('product'));
    }
}