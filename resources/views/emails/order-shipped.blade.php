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
            background-color: #2563eb;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .content {
            padding: 30px;
        }

        .shipment-card {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .product-table th {
            text-align: left;
            border-bottom: 1px solid #eeeeee;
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
            width: 50px;
            height: 50px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .footer {
            background: #f9fafb;
            color: #9ca3af;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #eeeeee;
        }

        .btn {
            background: #2563eb;
            color: white !important;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            display: inline-block;
            margin-top: 15px;
        }

        .address-box {
            margin-top: 30px;
            padding: 15px;
            background: #fdfdfd;
            border: 1px dashed #ddd;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">Your Order is on its Way! 🚚</h1>
            <p style="margin:10px 0 0; opacity: 0.9;">Great news! Your package has been shipped.</p>
        </div>

        <div class="content">
            <p>Hi <strong>{{ $order->user_name }}</strong>,</p>
            <p>Your order <strong>#{{ $order->order_number }}</strong> has been handed over to our delivery partner and
                is currently in transit. You will receive it very soon!</p>

            <div class="shipment-card">
                <p style="margin: 0; color: #1e40af; font-weight: bold; font-size: 14px;">Estimated Delivery</p>
                <h2 style="margin: 5px 0; color: #1e3a8a;">2 - 4 Business Days</h2>
                <p style="margin: 0; font-size: 12px; color: #60a5fa;">Carrier: Standard Express Shipping</p>
            </div>

            <h4 style="margin: 0; color: #333; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px;">Items in this
                Shipment:</h4>
            <table class="product-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($order->items) && count($order->items) > 0)
                        @foreach ($order->items as $item)
                            <tr>
                                <td style="display: flex; align-items: center; gap: 10px;">
                                    <img src="{{ asset('storage/' . $item->image) }}" class="product-img">
                                    <span style="font-size: 14px;">{{ $item->name }}</span>
                                </td>
                                <td style="text-align: center;">{{ $item->quantity }}</td>
                                <td style="text-align: right;">${{ number_format($item->price * $item->quantity, 2) }}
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

            <div class="address-box">
                <strong>Shipping to:</strong><br>
                {{ $order->shipping_address }}
            </div>

            <p style="margin-top: 30px; font-size: 14px; color: #4b5563; line-height: 1.6; text-align: center;">
                We hope you enjoy your purchase! Thank you for choosing Shop.co.
            </p>

            <p style="text-align: center;">
                <a href="{{ url('/') }}" class="btn">Track Your Order</a>
            </p>
        </div>

        <div class="footer">
            <p style="margin: 0;">&copy; {{ date('Y') }} Shop.co. All rights reserved.</p>
            <p style="margin: 5px 0 0;">If you have any questions, please contact us at support@shop.co</p>
        </div>
    </div>
</body>

</html>
