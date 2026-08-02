<html>
<head>
    <title>Invoice - {{ $order->order_number }}</title>
    <style>body{font-family: Arial, sans-serif; padding: 20px;} table{width:100%; border-collapse: collapse;} th,td{border:1px solid #ccc; padding:6px;} </style>
    </head>
<body>
    <h2>Invoice: {{ $order->order_number }}</h2>
    <p>Customer: {{ $order->user->name ?? 'N/A' }} | Branch: {{ $order->branch->name ?? 'N/A' }}</p>
    <table>
        <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
        <tbody>
        @foreach ($order->items as $item)
            <tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->price, 2) }}</td><td>{{ number_format($item->quantity * $item->price, 2) }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <p>Subtotal: {{ number_format($order->subtotal, 2) }} | Tax: {{ number_format($order->tax_amount, 2) }} | Shipping: {{ number_format($order->shipping_amount, 2) }}</p>
    <p>Discount: {{ number_format($order->discount_amount, 2) }} | Total: {{ number_format($order->total_amount, 2) }}</p>
    <p>Payment Status: {{ ucfirst($order->payment_status) }}</p>
</body>
</html>
