@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-md-items-end gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Transactions</p>
        <h1 class="mb-1">Order history</h1>
        <p>Review and open generated store bills.</p>
    </div>
    <a class="btn btn-primary px-4 py-2" href="{{ route('billing') }}"><i class="bi bi-plus-lg me-2"></i>New Bill</a>
</div>
<div class="card table-card">
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th class="ps-4">Order</th><th>Customer</th><th>Date</th><th>Subtotal</th><th>Tax</th><th>Total</th><th class="pe-4 text-end">Bill</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="ps-4"><span class="product-code">{{ $order->order_number }}</span></td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>₹{{ number_format((float) $order->subtotal, 2) }}</td>
                    <td>₹{{ number_format((float) $order->tax_amount, 2) }}</td>
                    <td>₹{{ number_format((float) $order->grand_total, 2) }}</td>
                    <td class="pe-4 text-end"><a class="btn btn-light icon-action" title="View bill" href="{{ route('orders.show', $order) }}"><i class="bi bi-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
