<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\NewOrderAdminMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    // Xem lịch sử đơn hàng của User đang đăng nhập
    public function index()
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        
        // Nếu giỏ hàng trống thì không cho thanh toán
        if(!$cart || count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // Kiểm tra thông tin giao hàng người dùng nhập
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên người nhận.',
            'phone.required' => 'Vui lòng nhập số điện thoại liên hệ.',
            'address.required' => 'Vui lòng nhập địa chỉ giao hàng.',
        ]);

        // Kiểm tra lại xem các món trong giỏ còn tồn tại trong DB không
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        foreach ($cart as $id => $item) {
            if (! isset($products[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
                return redirect()->route('cart.index')
                    ->with('error', 'Món "' . $item['name'] . '" hiện không còn kinh doanh và đã được gỡ khỏi giỏ hàng.');
            }
        }

        try {
            DB::beginTransaction(); // Bắt đầu giao dịch an toàn

            $total = 0;
            foreach($cart as $id => $item) {
                $total += $products[$id]->price * $item['quantity'];
            }

            // 1. Tạo Đơn Hàng (Lưu thông tin giao hàng và user đang đăng nhập)
            $order = Order::create([
                'user_id' => Auth::id(), 
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'total' => $total,
                'status' => 'pending'
            ]);

            // 2. Lưu Chi Tiết Đơn Hàng (dùng tên & giá mới nhất từ DB)
            foreach($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'product_name' => $products[$id]->name,
                    'price' => $products[$id]->price,
                    'quantity' => $item['quantity']
                ]);
            }

            DB::commit(); // Hoàn tất giao dịch

            // 3. Xóa giỏ hàng
            session()->forget('cart');

            // 4. Gửi email thông báo cho Admin (bọc try/catch riêng để không làm lỗi đơn nếu mail gặp sự cố)
            $adminEmail = config('mail.admin_address') ?: config('mail.from.address');
            if ($adminEmail) {
                try {
                    Mail::to($adminEmail)->send(new NewOrderAdminMail($order));
                } catch (\Exception $mailException) {
                    Log::warning('Không gửi được email thông báo đơn hàng #' . $order->id . ': ' . $mailException->getMessage());
                }
            }

            return redirect()->route('orders.index')->with('success', 'Đặt hàng thành công! Vui lòng chờ Admin xử lý.');

        } catch (\Exception $e) {
            DB::rollBack(); // Nếu có lỗi thì hủy bỏ toàn bộ quá trình
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage()); // In ra lỗi chi tiết để dễ fix
        }
    }

    // Cho phép User tự hủy đơn hàng khi đơn đang ở trạng thái chờ xử lý (pending)
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return redirect()->route('orders.index')
                ->with('error', 'Chỉ có thể hủy đơn hàng đang ở trạng thái chờ xử lý!');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('orders.index')
            ->with('success', 'Đã hủy đơn hàng #' . $order->id . ' thành công!');
    }
}