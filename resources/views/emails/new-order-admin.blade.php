<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đơn hàng mới #{{ $order->id }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px; color: #222;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e5e5e5;">
        <div style="background-color: #D7372B; color: #ffffff; padding: 16px 24px;">
            <h2 style="margin: 0;">Măm Măm - Có đơn hàng mới #{{ $order->id }}</h2>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0;">Xin chào Admin, hệ thống vừa nhận được một đơn hàng mới:</p>

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                <tr>
                    <td style="padding: 6px 0; width: 140px;"><strong>Khách hàng:</strong></td>
                    <td style="padding: 6px 0;">{{ $order->customer_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Số điện thoại:</strong></td>
                    <td style="padding: 6px 0;">{{ $order->phone }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Địa chỉ giao:</strong></td>
                    <td style="padding: 6px 0;">{{ $order->address }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0;"><strong>Thời gian đặt:</strong></td>
                    <td style="padding: 6px 0;">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>

            <h3 style="margin-bottom: 10px;">Chi tiết món ăn</h3>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                <thead>
                    <tr style="background-color: #1A1A1A; color: #ffffff;">
                        <th style="padding: 8px; text-align: left;">Tên món</th>
                        <th style="padding: 8px; text-align: center;">SL</th>
                        <th style="padding: 8px; text-align: right;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr style="border-bottom: 1px solid #eeeeee;">
                            <td style="padding: 8px;">{{ $item->product_name }}</td>
                            <td style="padding: 8px; text-align: center;">{{ $item->quantity }}</td>
                            <td style="padding: 8px; text-align: right;">
                                {{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" style="padding: 10px 8px; text-align: right;"><strong>Tổng cộng:</strong></td>
                        <td style="padding: 10px 8px; text-align: right; color: #D7372B; font-size: 16px;">
                            <strong>{{ number_format($order->total, 0, ',', '.') }} VNĐ</strong>
                        </td>
                    </tr>
                </tfoot>
            </table>

            <p style="margin-bottom: 0; text-align: center;">
                <a href="{{ route('admin.orders.show', $order->id) }}"
                   style="display: inline-block; background-color: #FAC43A; color: #1A1A1A; text-decoration: none; font-weight: bold; padding: 10px 20px; border-radius: 6px;">
                    Xem & Xử lý đơn hàng
                </a>
            </p>
        </div>
    </div>
</body>
</html>
