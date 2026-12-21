@extends('layouts.app')
@section('title', $customer->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $customer->name }}</h1>
    <a class="btn btn-primary" href="{{ route('customers.edit', $customer) }}">Edit</a>
</div>
<div class="card mb-3"><div class="card-body">
    <strong>Email:</strong> {{ $customer->email }}
</div></div>
<div class="card"><div class="card-body">
    <h2 class="h5">Order History</h2>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Order</th><th>Date</th><th>Subtotal</th><th>Tax</th><th>Total</th></tr></thead>
            <tbody>
            @forelse ($customer->orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>₹{{ number_format((float) $order->subtotal, 2) }}</td>
                    <td>₹{{ number_format((float) $order->tax_amount, 2) }}</td>
                    <td>₹{{ number_format((float) $order->grand_total, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection
