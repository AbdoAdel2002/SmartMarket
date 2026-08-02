<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f5f5f5; text-align: left; }
        .left { text-align: left; }
    </style>
    </head>
<body>
    <h2>Invoice {{ 'INV-' . $order->order_number }}</h2>
    <p>Invoice Date: {{ now()->toDateString() }}</p>
    <p>Invoice Number: {{ 'INV-' . $order->order_number }}</p>
    <p>Order Number: {{ $order->order_number }}</p>
    <p>Customer: {{ ($order->user->name ?? 'N/A') . ' (' . ($order->user->email ?? 'N/A') . ')' }}</p>
    <p>Branch: {{ $order->branch->name ?? 'N/A' }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">Image</th>
                <th>Item</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        @php
            $arabic = new \ArPHP\I18N\Arabic();
        @endphp
        @foreach ($order->items as $item)
            @php
                $product = $item->product;
                $img = null;
                if ($product) {
                    if (!empty($product->featured_image_url)) $img = $product->featured_image_url;
                    elseif (!empty($product->primary_image)) $img = str_starts_with($product->primary_image, 'http') ? $product->primary_image : asset('storage/'.$product->primary_image);
                }
                // Reshape Arabic product name for correct dompdf rendering
                $rawName = $item->product_name ?? '';
                $productName = preg_match('/\p{Arabic}/u', $rawName)
                    ? $arabic->utf8Glyphs($rawName)
                    : $rawName;
            @endphp
            <tr>
                <td>
                    @if($img)
                        <img src="{{ $img }}" alt="img" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                    @else
                        -
                    @endif
                </td>
                <td>{!! $productName !!}</td>
                <td>{{ $item->product_sku }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->price, 2) }}</td>
                <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p>Subtotal: {{ number_format($order->subtotal, 2) }}</p>
    <p>Discount: {{ number_format($order->discount_amount, 2) }}</p>
    <p>Tax: {{ number_format($order->tax_amount, 2) }}</p>
    <p>Shipping: {{ number_format($order->shipping_amount, 2) }}</p>
    <p><strong>Total: {{ number_format($order->total_amount, 2) }}</strong></p>
    <p>Payment Status: {{ ucfirst($order->payment_status) }}</p>
    <p>Order Status: {{ ucfirst($order->status) }}</p>
</body>
</html>
