<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id', 'asc')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'price.integer' => 'Giá món ăn phải là số nguyên.',
            'price.min' => 'Giá món ăn không được nhỏ hơn 0.',
        ]);

        $data = $request->all();

        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Tự tạo tên file ngẫu nhiên để tránh lỗi dấu cách/tiếng Việt
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            // Lưu thẳng vào thư mục public/uploads/products
            $file->move(public_path('uploads/products'), $filename);
            // Gán tên file vào mảng data để lưu vào DB
            $data['image'] = 'uploads/products/' . $filename;
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Thêm món ăn thành công!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'price.integer' => 'Giá món ăn phải là số nguyên.',
            'price.min' => 'Giá món ăn không được nhỏ hơn 0.',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Xóa ảnh cũ nếu có (tránh rác ổ cứng)
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
            $data['image'] = 'uploads/products/' . $filename;
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy(Product $product)
    {
        // Không cho xóa món ăn nếu đã từng nằm trong đơn hàng của khách
        if (OrderItem::where('product_id', $product->id)->exists()) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Không thể xóa! Món ăn này đã có trong đơn hàng của khách.');
        }

        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Đã xóa món ăn!');
    }
}