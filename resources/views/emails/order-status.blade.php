<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Update #INV-{{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; color: #1a202c; }
        .wrapper { max-width: 620px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1b4acb 0%, #163da5 100%); padding: 36px 40px; text-align: center; }
        .header h1 { color: #fff; font-size: 26px; font-weight: 800; }
        .header span.hub { color: #fbbf24; }
        .body { padding: 36px 40px; }
        .greeting { font-size: 17px; font-weight: 600; margin-bottom: 16px; color: #1b4acb; }
        .status-box { background: #f7faff; border: 1.5px solid #e2eaff; border-radius: 12px; padding: 24px; margin-bottom: 28px; text-align: center; }
        .status-box h2 { font-size: 20px; margin-bottom: 12px; color: #1a202c; }
        .status-box p { font-size: 15px; color: #4a5568; line-height: 1.6; }
        .cta { text-align: center; margin: 24px 0; }
        .cta a { display: inline-block; background: linear-gradient(135deg, #1b4acb, #163da5); color: #fff; text-decoration: none; padding: 14px 32px; border-radius: 10px; font-weight: 700; font-size: 14px; }
        .footer { background: #1a202c; padding: 28px 40px; text-align: center; color: #718096; font-size: 12px; line-height: 1.8; }
        .footer a { color: #fbbf24; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <h1>Market<span class="hub">Hub</span> 🛒</h1>
    </div>

    <div class="body">
        <p class="greeting">Hello, {{ $order->user->name ?? 'Valued Customer' }} 👋</p>
        
        <div class="status-box">
            @if($order->status === 'processing')
                <h2>⚙️ Order is Processing</h2>
                <p>Your payment has been verified and your order is currently being processed by our team.</p>
            @elseif($order->status === 'shipped')
                <h2>📦 Order Shipped!</h2>
                <p>Good news! Your order has been shipped and is on its way to you.</p>
            @elseif($order->status === 'delivered')
                <h2>🚚 Delivery Scheduled</h2>
                <p>Your order is out for delivery! It is scheduled to arrive on <strong>{{ now()->addDays(2)->format('l, F j, Y') }}</strong> between <strong>10:00 AM - 2:00 PM</strong>.</p>
            @elseif($order->status === 'cancelled')
                <h2>❌ Order Cancelled</h2>
                <p>Your order has been cancelled. If you have any questions, please contact our support team.</p>
            @else
                <h2>Order Update</h2>
                <p>Your order status has been updated to: <strong>{{ ucfirst($order->status) }}</strong>.</p>
            @endif
        </div>

        <div class="cta">
            <a href="{{ url('/account/orders/' . $order->id) }}">View Order Details →</a>
        </div>
    </div>

    <div class="footer">
        <p>© {{ date('Y') }} Smart Market — All rights reserved.</p>
        <p><a href="{{ url('/') }}">Visit our store</a> · <a href="{{ url('/account/orders') }}">My Orders</a></p>
    </div>
</div>
</body>
</html>
