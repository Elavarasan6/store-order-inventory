@extends('layouts.app')
@section('title', 'Bill ' . $order->order_number)
@section('content')
<div class="bill-shell card no-print-target">
    <div class="bill-header d-flex justify-content-between align-items-start">
        <div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="brand-mark" style="width:44px;height:44px"><i class="bi bi-bag-check-fill"></i></span>
                <div><div class="fw-bold fs-5">RetailPro</div><div class="small text-white-50">Store Invoice</div></div>
            </div>
            <div class="small text-white-50">Order {{ $order->order_number }}</div>
        </div>
        <button class="btn btn-light no-print" onclick="window.print()"><i class="bi bi-printer me-2"></i>Print Bill</button>
    </div>
    <div class="bill-body">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <div class="text-secondary small fw-bold text-uppercase mb-1">Bill To</div>
                <div class="fw-bold fs-5">{{ $order->customer->name }}</div>
                <div class="text-secondary">{{ $order->customer->email }}</div>
            </div>
            <div class="text-end">
                <div class="text-secondary small fw-bold text-uppercase mb-1">Invoice Date</div>
                <div class="fw-bold">{{ $order->created_at->format('d M Y') }}</div>
                <div class="text-secondary small">{{ $order->created_at->format('h:i A') }}</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Tax</th><th>Subtotal</th><th>Tax Amount</th><th>Total</th></tr>
                </thead>
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₹{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td>{{ number_format((float) $item->tax_percentage, 2) }}%</td>
                        <td>₹{{ number_format((float) $item->subtotal, 2) }}</td>
                        <td>₹{{ number_format((float) $item->tax_amount, 2) }}</td>
                        <td>₹{{ number_format((float) $item->total, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="row justify-content-end">
            <div class="col-md-4">
                <table class="table">
                    <tr><th>Subtotal</th><td class="text-end">₹{{ number_format((float) $order->subtotal, 2) }}</td></tr>
                    <tr><th>Total Tax</th><td class="text-end">₹{{ number_format((float) $order->tax_amount, 2) }}</td></tr>
                    <tr><th>Grand Total</th><td class="text-end fw-bold">₹{{ number_format((float) $order->grand_total, 2) }}</td></tr>
                    @if ($order->amount_paid !== null)
                        <tr><th>Amount Paid</th><td class="text-end">₹{{ number_format((float) $order->amount_paid, 2) }}</td></tr>
                        <tr><th>Balance</th><td class="text-end">₹{{ number_format((float) $order->balance, 2) }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
