<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category; // Sử dụng model Category

class CategoryController extends Controller
{
    //1. Hiển thị danh sách danh mục
    public function index(){
        $categories = Category::orderBy('id', 'asc')->paginate(10); // Lấy danh sách danh mục mới nhất và phân trang 10 danh mục trên mỗi trang
        return view('admin.categories.index', compact('categories')); // Truyền dữ liệu sang view
    }

    //2. Hiển thị form tạo danh mục mới
    public function create(){
        return view('admin.categories.create');
    }

    //3. Xử lý LƯU DỮ LIỆU danh mục mới
    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create($request->all());
        return redirect()->route('admin.categories.index')->with('success', 'Thêm danh mục thành công!');
    }

    //4. Hiển thị form chỉnh sửa danh mục
    public function edit(Category $category){
        return view('admin.categories.edit', compact('category'));
    }

    //5. Xử lý CẬP NHẬT danh mục
    public function update(Request $request, Category $category){
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]); 

        $category->update($request->all());
        return redirect()->route('admin.categories.index')->with('success', 'Cập nhật danh mục thành công!'); // Chuyển hướng về danh sách danh mục với thông báo thành công
    }

    //6. Xử lý XÓA danh mục
    public function destroy(Category $category){
        //Kiểm tra xem danh mục có sản phẩm liên kết không, nếu có thì không cho xóa
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Không thể xóa! Danh mục này đang chứa món ăn.'); // Chuyển hướng về danh sách danh mục
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Xóa danh mục thành công!'); // Chuyển hướng về danh sách danh mục với thông báo thành công 
    }
}