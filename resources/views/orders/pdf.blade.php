<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #182230; font-size: 12px; }
        .header { background: #111827; color: white; padding: 24px; }
        .brand { font-size: 22px; font-weight: bold; }
        .muted { color: #667085; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f2f4f7; color: #475467; text-align: left; }
        th, td { border: 1px solid #e4e7ec; padding: 8px; }
        .text-right { text-align: right; }
        .totals { width: 45%; margin-left: auto; margin-top: 18px; }
        .totals td { border: 0; }
        .grand { border-top: 2px solid #111827; font-size: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">RetailPro Store Invoice</div>
        <div>{{ $order->order_number }}</div>
    </div>
    <table style="margin-top:20px">
        <tr>
            <td><strong>Bill To</strong><br>{{ $order->customer->name }}<br>{{ $order->customer->email }}</td>
            <td class="text-right"><strong>Invoice Date</strong><br>{{ $order->created_at->format('d M Y, h:i A') }}<br>{{ ucfirst($order->payment_status) }} / {{ ucfirst($order->status) }}</td>
        </tr>
    </table>
    <table style="margin-top:20px">
        <thead>
            <tr><th>#</th><th>Product</th><th class="text-right">Qty</th><th class="text-right">Unit Price</th><th class="text-right">Tax</th><th class="text-right">Subtotal</th><th class="text-right">Tax Amount</th><th class="text-right">Total</th></tr>
        </thead>
        <tbody>
        @foreach ($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->product->name }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                <td class="text-right">{{ number_format((float) $item->tax_percentage, 2) }}%</td>
                <td class="text-right">₹{{ number_format((float) $item->subtotal, 2) }}</td>
                <td class="text-right">₹{{ number_format((float) $item->tax_amount, 2) }}</td>
                <td class="text-right"><strong>₹{{ number_format((float) $item->total, 2) }}</strong></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <table class="totals">
        <tr><td>Subtotal</td><td class="text-right">₹{{ number_format((float) $order->subtotal, 2) }}</td></tr>
        <tr><td>Total Tax</td><td class="text-right">₹{{ number_format((float) $order->tax_amount, 2) }}</td></tr>
        <tr class="grand"><td>Grand Total</td><td class="text-right">₹{{ number_format((float) $order->grand_total, 2) }}</td></tr>
        @if ($order->amount_paid !== null)
            <tr><td>Amount Paid</td><td class="text-right">₹{{ number_format((float) $order->amount_paid, 2) }}</td></tr>
            <tr><td>Change to Return</td><td class="text-right">₹{{ number_format((float) ($order->balance ?? 0), 2) }}</td></tr>
        @endif
    </table>
</body>
</html>
