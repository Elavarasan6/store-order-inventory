@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-md-items-end gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Transactions</p>
        <h1 class="mb-1">Order history</h1>
        <p>Review and open generated store bills.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary px-3 py-2" href="{{ route('orders.export') }}"><i class="bi bi-download me-2"></i>Export CSV</a>
        <a class="btn btn-primary px-4 py-2" href="{{ route('billing') }}"><i class="bi bi-plus-lg me-2"></i>New Bill</a>
    </div>
</div>
<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th class="ps-4">Order</th><th>Customer</th><th>Date</th><th>Subtotal</th><th>Tax</th><th>Total</th><th>Payment</th><th>Status</th><th class="pe-4 text-end">Bill</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="ps-4"><span class="product-code">{{ $order->order_number }}</span></td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>₹{{ number_format((float) $order->subtotal, 2) }}</td>
                    <td>₹{{ number_format((float) $order->tax_amount, 2) }}</td>
                    <td>₹{{ number_format((float) $order->grand_total, 2) }}</td>
                    <td><span class="badge rounded-pill {{ $order->payment_status === 'paid' ? 'soft-success' : ($order->payment_status === 'refunded' ? 'soft-danger' : 'soft-warning') }}">{{ ucfirst($order->payment_status) }}</span></td>
                    <td><span class="badge rounded-pill {{ $order->status === 'cancelled' ? 'soft-danger' : 'soft-success' }}">{{ ucfirst($order->status) }}</span></td>
                    <td class="pe-4 text-end"><a class="btn btn-light icon-action" title="View bill" href="{{ route('orders.show', $order) }}"><i class="bi bi-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
