<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        .container {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 600px;
            margin: auto;
            border: 1px solid #eeeeee;
            padding: 0;
        }

        .header {
            background-color: #01AB31;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .content {
            padding: 30px;
        }

        .order-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .product-table th {
            text-align: left;
            border-bottom: 2px solid #eeeeee;
            padding: 10px;
            font-size: 13px;
            color: #888;
            text-transform: uppercase;
        }

        .product-table td {
            padding: 15px 10px;
            border-bottom: 1px solid #eeeeee;
        }

        .product-img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .total-section {
            margin-top: 20px;
            float: right;
            width: 200px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }

        .footer {
            background: #333;
            color: #ccc;
            padding: 20px;
            text-align: center;
            font-size: 12px;
        }

        .badge {
            background: #01AB31;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">Order Confirmed!</h1>
            <p style="margin:10px 0 0; opacity: 0.9;">Thank you for shopping with Shop.co</p>
        </div>

        <div class="content">
            <p>Hi <strong>{{ $order->user_name }}</strong>,</p>
            <p>Great news! Your order <span class="badge">#{{ $order->order_number }}</span> has been received and is
                currently being processed.</p>

            <div class="order-info">
                <table width="100%">
                    <tr>
                        <td width="50%" style="vertical-align: top;">
                            <h4 style="margin:0 0 10px; color: #333;">Shipping Address:</h4>
                            <p style="margin:0; font-size: 14px; color: #666; line-height: 1.5;">
                                {{ $order->shipping_address }}
                            </p>
                        </td>
                        <td width="50%" style="vertical-align: top;">
                            <h4 style="margin:0 0 10px; color: #333;">Payment Method:</h4>
                            <p style="margin:0; font-size: 14px; color: #666;">{{ $order->payment_method }}
                            </p>
                        </td>
                    </tr>
                </table>
            </div>

            <h4 style="margin: 0; color: #333;">Items Ordered:</h4>
            <table class="product-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th style="text-align: right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($order->items) && count($order->items) > 0)
                        @foreach ($order->items as $item)
                            <tr>
                                <td style="display: flex; align-items: center; gap: 10px;">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="product-img"
                                        alt="{{ $item->name }}">
                                    <div>
                                        <span
                                            style="font-weight: bold; color: #333; display: block;">{{ $item->name }}</span>
                                    </div>
                                </td>
                                <td style="color: #666;">x{{ $item->quantity }}</td>
                                <td style="text-align: right; font-weight: bold; color: #333;">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 20px; color: #888;">
                                Order details are being processed.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <div style="overflow: hidden;">
                <div class="total-section">
                    <div class="total-row">
                        <span style="color: #888;">Subtotal:</span>
                        <span style="font-weight: bold;">${{ number_format($order->total, 2) }}</span>
                    </div>
                    <div class="total-row" style="border-top: 1px solid #ddd; margin-top: 10px; padding-top: 10px;">
                        <span style="font-size: 18px; font-weight: bold; color: #333;">Total:</span>
                        <span
                            style="font-size: 18px; font-weight: bold; color: #01AB31;">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <p style="margin-top: 40px; font-size: 14px; color: #666; text-align: center;">
                If you have any questions, reply to this email or contact our support team.
            </p>
        </div>

        <div class="footer">
            <p style="margin: 0;">&copy; {{ date('Y') }} Shop.co. All rights reserved.</p>
            <p style="margin: 5px 0 0;">Karachi, Pakistan</p>
        </div>
    </div>
</body>

</html>
