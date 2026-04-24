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
            background-color: #333333;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .content {
            padding: 30px;
        }

        .status-box {
            background: #fff9eb;
            border: 1px solid #fde68a;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
            color: #92400e;
            font-size: 14px;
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
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
        }

        .product-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #f9f9f9;
        }

        .product-img {
            width: 55px;
            height: 55px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #eee;
        }

        .summary-card {
            background: #fdfdfd;
            border: 1px solid #f3f4f6;
            padding: 20px;
            border-radius: 12px;
            margin-top: 25px;
        }

        .total-text {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .footer {
            background: #fafafa;
            color: #9ca3af;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #eeeeee;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px; letter-spacing: 1px;">ORDER RECEIVED</h1>
            <p style="margin:10px 0 0; opacity: 0.8; font-size: 14px;">We're reviewing your request</p>
        </div>

        <div class="content">
            <p>Dear <strong>{{ $order->user_name }}</strong>,</p>
            <p>Thank you for shopping with us! Your order <strong>#{{ $order->order_number }}</strong> has been
                successfully placed. Our team is currently reviewing the details, and we will notify you as soon as it
                is confirmed.</p>

            <div class="status-box">
                <strong>Current Status:</strong> Under Review (Pending Confirmation)
            </div>

            <h4 style="margin: 0; color: #333; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px;">Order
                Summary</h4>

            <table class="product-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($order->items) && count($order->items) > 0)
                        @foreach ($order->items as $item)
                            <tr>
                                <td style="display: flex; align-items: center; gap: 12px;">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="product-img"
                                        alt="{{ $item->name }}">
                                    <div>
                                        <span
                                            style="font-size: 14px; font-weight: 600; color: #333;">{{ $item->name }}</span>
                                        <br>
                                        <span style="font-size: 12px; color: #888;">Unit Price:
                                            ${{ number_format($item->price, 2) }}</span>
                                    </div>
                                </td>
                                <td style="text-align: center; color: #666;">{{ $item->quantity }}</td>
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

            <div class="summary-card">
                <table width="100%">
                    <tr>
                        <td style="font-size: 14px; color: #666; padding-bottom: 8px;">Payment Method:</td>
                        <td
                            style="font-size: 14px; color: #333; font-weight: bold; text-align: right; padding-bottom: 8px;">
                            {{ $order->payment_method }}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px; color: #666;">Shipping Address:</td>
                        <td style="font-size: 14px; color: #333; text-align: right;">{{ $order->shipping_address }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="border-top: 1px solid #eee; margin-top: 15px; padding-top: 15px;">
                            <table width="100%">
                                <tr>
                                    <td class="total-text">Total Amount:</td>
                                    <td class="total-text" style="text-align: right; color: #333;">
                                        ${{ number_format($order->total, 2) }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>

            <p style="margin-top: 30px; font-size: 14px; color: #666; line-height: 1.6;">
                You will receive another email from us once your order has been officially confirmed and moved to the
                shipping phase.
            </p>
        </div>

        <div class="footer">
            <p style="margin: 0;">&copy; {{ date('Y') }} Shop.co. All rights reserved.</p>
            <p style="margin: 5px 0 0;">Need help? Reach out to us at support@shop.co</p>
        </div>
    </div>
</body>

</html>
