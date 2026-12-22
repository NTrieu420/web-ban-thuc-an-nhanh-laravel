<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Hiển thị giỏ hàng
    public function index()
    {
        $cart = session()->get('cart', []); // Lấy giỏ hàng từ session, nếu không có thì trả về mảng rỗng
        return view('cart.index', compact('cart')); // Truyền giỏ hàng vào view
    }
    //THÊM vào giỏ hàng
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id); // Tìm sản phẩm theo ID 
        $quantity = max(1, (int) $request->input('quantity', 1)); // Lấy số lượng (mặc định là 1)
        $cart = session()->get('cart', []); // Lấy giỏ hàng từ session, nếu không có thì trả về mảng rỗng

        // Nếu sản phẩm đã tồn tại trong giỏ hàng, tăng số lượng
        if(isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            // Nếu sản phẩm chưa tồn tại trong giỏ hàng, thêm mới
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart); // Lưu giỏ hàng vào session
        return redirect()->back()->with('success', 'Sản phẩm đã được thêm vào giỏ hàng!'); // Chuyển hướng về trang trước với thông báo thành công
    }

    // CẬP NHẬT số lượng món trong giỏ
    public function update(Request $request)
    {
        $id = $request->input('id');
        $action = $request->input('action'); // 'increase' hoặc 'decrease'
        $cart = session()->get('cart', []);

        if ($id && isset($cart[$id])) {
            if ($action === 'increase') {
                $cart[$id]['quantity']++;
            } elseif ($action === 'decrease') {
                if ($cart[$id]['quantity'] > 1) {
                    $cart[$id]['quantity']--;
                } else {
                    unset($cart[$id]);
                }
            }
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Đã cập nhật giỏ hàng!');
    }

    // XÓA 1 món khỏi giỏ
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Đã xóa khỏi giỏ hàng!');
        }
    }
}
