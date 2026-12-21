@extends('layouts.app')
@section('title', 'Bill ' . $order->order_number)
@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="h3">Store Bill</h1>
                <div><strong>Order:</strong> {{ $order->order_number }}</div>
                <div><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</div>
            </div>
            <button class="btn btn-outline-secondary" onclick="window.print()">Print Bill</button>
        </div>
        <div class="mb-4">
            <strong>Customer:</strong> {{ $order->customer->name }}<br>
            <strong>Email:</strong> {{ $order->customer->email }}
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
