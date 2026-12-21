@extends('layouts.app')
@section('title', 'Bill ' . $order->order_number)
@section('content')
<div class="bill-shell card">
    <div class="bill-header d-flex justify-content-between align-items-start">
        <div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="brand-mark" style="width:44px;height:44px"><i class="bi bi-bag-check-fill"></i></span>
                <div><div class="fw-bold fs-5">RetailPro</div><div class="small text-white-50">Store Invoice</div></div>
            </div>
            <div class="small text-white-50">Contact-free retail billing</div>
        </div>
        <div class="d-flex gap-2 no-print">
            <a class="btn btn-light" href="{{ route('orders.pdf', $order) }}"><i class="bi bi-file-earmark-pdf me-2"></i>Download PDF</a>
            <button class="btn btn-light" onclick="window.print()"><i class="bi bi-printer me-2"></i>Print Bill</button>
            @if ($order->status !== 'cancelled' && auth()->user()?->isAdmin())
                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order and restore all stock?')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger"><i class="bi bi-x-circle me-2"></i>Cancel Order</button>
                </form>
            @endif
        </div>
    </div>
    <div class="bill-body">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start mb-4 gap-3">
            <div>
                <div class="text-secondary small fw-bold text-uppercase mb-1">Bill To</div>
                <div class="fw-bold fs-5">{{ $order->customer->name }}</div>
                <div class="text-secondary">{{ $order->customer->email }}</div>
            </div>
            <div class="text-end">
                <div class="text-secondary small fw-bold text-uppercase mb-1">Invoice Details</div>
                <div><span class="text-secondary">Invoice:</span> <strong>{{ $order->order_number }}</strong></div>
                <div><span class="text-secondary">Date:</span> <strong>{{ $order->created_at->format('d M Y, h:i A') }}</strong></div>
                <span class="badge rounded-pill {{ $order->payment_status === 'paid' ? 'soft-success' : ($order->payment_status === 'refunded' ? 'soft-danger' : 'soft-warning') }} mt-2">Payment {{ ucfirst($order->payment_status) }}</span>
                <span class="badge rounded-pill {{ $order->status === 'cancelled' ? 'soft-danger' : 'soft-success' }} mt-1">Order {{ ucfirst($order->status) }}</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr><th>#</th><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Tax</th><th class="text-end">Subtotal</th><th class="text-end">Tax Amount</th><th class="text-end">Line Total</th></tr>
                </thead>
                <tbody>
                @foreach ($order->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-end">{{ $item->quantity }}</td>
                        <td class="text-end">₹{{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="text-end">{{ number_format((float) $item->tax_percentage, 2) }}%</td>
                        <td class="text-end">₹{{ number_format((float) $item->subtotal, 2) }}</td>
                        <td class="text-end">₹{{ number_format((float) $item->tax_amount, 2) }}</td>
                        <td class="text-end fw-bold">₹{{ number_format((float) $item->total, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="bill-footer row justify-content-end mt-4">
            <div class="col-sm-7 col-lg-5">
                <table class="table table-borderless mb-0">
                    <tr><th>Subtotal</th><td class="text-end">₹{{ number_format((float) $order->subtotal, 2) }}</td></tr>
                    <tr><th>Total Tax</th><td class="text-end">₹{{ number_format((float) $order->tax_amount, 2) }}</td></tr>
                    <tr class="border-top"><th class="fs-5 pt-3">Grand Total</th><td class="text-end fs-5 fw-bold pt-3">₹{{ number_format((float) $order->grand_total, 2) }}</td></tr>
                    @if ($order->amount_paid !== null)
                        <tr><th>Amount Paid</th><td class="text-end">₹{{ number_format((float) $order->amount_paid, 2) }}</td></tr>
                        <tr><th>Change to Return</th><td class="text-end fw-bold">₹{{ number_format((float) $order->balance ?? 0, 2) }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
        <div class="border-top mt-4 pt-3 d-flex justify-content-between text-secondary small">
            <span>Thank you for shopping with RetailPro.</span>
            <span>Invoice: {{ $order->order_number }}</span>
        </div>
    </div>
</div>
@endsection
