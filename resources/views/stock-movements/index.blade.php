@extends('layouts.app')

@section('title', 'Stock Ledger')

@section('content')
<div class="page-heading d-flex justify-content-between align-items-end">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Inventory</p>
        <h1 class="mb-1">Stock movement ledger</h1>
        <p>Track sales and restored stock from cancelled orders.</p>
    </div>
</div>
<div class="card table-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th class="ps-4">Product</th><th>Reason</th><th>Change</th><th>Before</th><th>After</th><th>Order</th><th class="pe-4">Date</th></tr></thead>
            <tbody>
            @forelse ($movements as $movement)
                <tr>
                    <td class="ps-4"><span class="fw-bold">{{ $movement->product->name }}</span><br><span class="product-code">{{ $movement->product->code }}</span></td>
                    <td><span class="badge rounded-pill {{ $movement->reason === 'sale' ? 'soft-danger' : 'soft-success' }}">{{ ucfirst($movement->reason) }}</span></td>
                    <td class="fw-bold {{ $movement->change_quantity < 0 ? 'text-danger' : 'text-success' }}">{{ $movement->change_quantity > 0 ? '+' : '' }}{{ $movement->change_quantity }}</td>
                    <td>{{ $movement->stock_before }}</td>
                    <td>{{ $movement->stock_after }}</td>
                    <td>{{ $movement->order?->order_number ?? '-' }}</td>
                    <td class="pe-4">{{ $movement->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No stock movements yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $movements->links() }}</div>
</div>
@endsection
