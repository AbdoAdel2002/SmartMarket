<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #INV-{{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; color: #1a202c; }
        .wrapper { max-width: 620px; margin: 40px auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }

        /* Header */
        .header { background: linear-gradient(135deg, #1b4acb 0%, #163da5 100%); padding: 36px 40px; text-align: center; }
        .header h1 { color: #fff; font-size: 26px; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 4px; }
        .header span.hub { color: #fbbf24; }
        .header p { color: rgba(255,255,255,0.75); font-size: 13px; margin-top: 6px; }

        /* Body */
        .body { padding: 36px 40px; }
        .greeting { font-size: 17px; font-weight: 600; margin-bottom: 8px; color: #1b4acb; }
        .intro { font-size: 14px; color: #4a5568; line-height: 1.7; margin-bottom: 28px; }

        /* Order Summary Box */
        .summary-box { background: #f7faff; border: 1.5px solid #e2eaff; border-radius: 12px; padding: 20px 24px; margin-bottom: 28px; }
        .summary-box h3 { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #1b4acb; margin-bottom: 16px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 13.5px; padding: 7px 0; border-bottom: 1px solid #e8edf5; color: #4a5568; }
        .summary-row:last-child { border-bottom: none; }
        .summary-row.total { font-weight: 700; font-size: 15px; color: #1a202c; padding-top: 12px; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }

        /* Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 28px; font-size: 13.5px; }
        .items-table thead tr { background: #1b4acb; color: white; }
        .items-table thead th { padding: 10px 14px; text-align: left; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; }
        .items-table tbody tr { border-bottom: 1px solid #edf2f7; }
        .items-table tbody tr:nth-child(even) { background: #f9fafb; }
        .items-table tbody td { padding: 10px 14px; color: #4a5568; }
        .items-table tfoot tr { background: #f0f4f8; font-weight: 700; }
        .items-table tfoot td { padding: 12px 14px; color: #1a202c; }

        /* CTA Button */
        .cta { text-align: center; margin: 24px 0; }
        .cta a { display: inline-block; background: linear-gradient(135deg, #1b4acb, #163da5); color: #fff; text-decoration: none; padding: 14px 32px; border-radius: 10px; font-weight: 700; font-size: 14px; letter-spacing: 0.02em; }

        /* Footer */
        .footer { background: #1a202c; padding: 28px 40px; text-align: center; color: #718096; font-size: 12px; line-height: 1.8; }
        .footer a { color: #fbbf24; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Header -->
    <div class="header">
        <h1>Market<span class="hub">Hub</span> 🛒</h1>
        <p>Your Order Invoice — Smart Market</p>
    </div>

    <!-- Body -->
    <div class="body">
        <p class="greeting">Hello, {{ $order->user->name ?? 'Valued Customer' }} 👋</p>
        <p class="intro">
            Thank you for your order! Your invoice is attached to this email as a PDF.<br>
            Here's a quick summary of your purchase:
        </p>

        <!-- Order Summary -->
        <div class="summary-box">
            <h3>📋 Order Details</h3>
            <div class="summary-row">
                <span>Order Number</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
            <div class="summary-row">
                <span>Invoice Number</span>
                <strong>INV-{{ $order->order_number }}</strong>
            </div>
            <div class="summary-row">
                <span>Order Date</span>
                <span>{{ $order->created_at->format('M d, Y') }}</span>
            </div>
            <div class="summary-row">
                <span>Branch</span>
                <span>{{ $order->branch->name ?? '—' }}</span>
            </div>
            <div class="summary-row">
                <span>Payment Method</span>
                <span>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
            </div>
            <div class="summary-row">
                <span>Payment Status</span>
                <span class="badge {{ $order->payment_status === 'paid' ? 'badge-success' : ($order->payment_status === 'failed' ? 'badge-danger' : 'badge-warning') }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
            <div class="summary-row">
                <span>Order Status</span>
                <span class="badge {{ in_array($order->status, ['delivered', 'completed']) ? 'badge-success' : ($order->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width:50px;">Image</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th style="text-align:center">Qty</th>
                    <th style="text-align:right">Price</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                @php
                    $product = $item->product;
                    $img = null;
                    if ($product) {
                        if (!empty($product->featured_image_url)) $img = $product->featured_image_url;
                        elseif (!empty($product->primary_image)) $img = str_starts_with($product->primary_image, 'http') ? $product->primary_image : asset('storage/'.$product->primary_image);
                    }
                @endphp
                <tr>
                    <td>
                        @if($img)
                            <img src="{{ $img }}" alt="{{ $item->product_name }}" style="width:40px;height:40px;object-fit:cover;border-radius:6px;">
                        @else
                            <div style="width:40px;height:40px;border-radius:6px;background:#f3f4f6;color:#9ca3af;text-align:center;line-height:40px;">-</div>
                        @endif
                    </td>
                    <td>{{ $item->product_name }}</td>
                    <td style="color:#a0aec0">{{ $item->product_sku ?? '—' }}</td>
                    <td style="text-align:center">{{ $item->quantity }}</td>
                    <td style="text-align:right">{{ number_format($item->price, 2) }} EGP</td>
                    <td style="text-align:right"><strong>{{ number_format($item->quantity * $item->price, 2) }} EGP</strong></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right">Subtotal</td>
                    <td style="text-align:right">{{ number_format($order->subtotal, 2) }} EGP</td>
                </tr>
                @if($order->discount_amount > 0)
                <tr>
                    <td colspan="5" style="text-align:right;color:#065f46">Discount</td>
                    <td style="text-align:right;color:#065f46">- {{ number_format($order->discount_amount, 2) }} EGP</td>
                </tr>
                @endif
                <tr>
                    <td colspan="5" style="text-align:right">Tax (14%)</td>
                    <td style="text-align:right">{{ number_format($order->tax_amount, 2) }} EGP</td>
                </tr>
                <tr>
                    <td colspan="5" style="text-align:right;font-size:15px">TOTAL</td>
                    <td style="text-align:right;font-size:15px;color:#1b4acb">{{ number_format($order->total_amount, 2) }} EGP</td>
                </tr>
            </tfoot>
        </table>

        <!-- CTA -->
        <div class="cta">
            <a href="{{ url('/account/orders/' . $order->id) }}">View Order Details →</a>
        </div>

        <p style="font-size:13px;color:#718096;text-align:center">
            The full invoice PDF is attached to this email. Keep it for your records.<br>
            Questions? Reply to this email or contact our support team.
        </p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© {{ date('Y') }} Smart Market — All rights reserved.</p>
        <p><a href="{{ url('/') }}">Visit our store</a> · <a href="{{ url('/account/orders') }}">My Orders</a></p>
    </div>
</div>
</body>
</html>
