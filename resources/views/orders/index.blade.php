@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Order History</h1>
    <a class="btn btn-primary" href="{{ url('/') }}">New Order</a>
</div>
<div class="card"><div class="card-body">
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Subtotal</th><th>Tax</th><th>Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>₹{{ number_format((float) $order->subtotal, 2) }}</td>
                    <td>₹{{ number_format((float) $order->tax_amount, 2) }}</td>
                    <td>₹{{ number_format((float) $order->grand_total, 2) }}</td>
                    <td><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show', $order) }}">View Bill</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div></div>
@endsection
