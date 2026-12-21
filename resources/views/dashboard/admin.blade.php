@extends('layouts.app')

@section('title', 'Owner Dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Owner command center</p>
        <h1 class="h3 fw-bold mb-1">Business overview</h1>
        <p class="text-secondary mb-0">Sales, profit, inventory, customers and recent transactions.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.export') }}" class="btn btn-outline-secondary px-3"><i class="bi bi-download me-2"></i>Export</a>
        <a href="{{ route('billing') }}" class="btn btn-primary px-4"><i class="bi bi-plus-lg me-2"></i>Create Bill</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Gross Revenue</p>
            <h2 class="h3 fw-bold mb-1">₹{{ number_format($metrics['gross_revenue'], 2) }}</h2>
            <small class="text-secondary">Subtotal after completed orders</small>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Gross Profit</p>
            <h2 class="h3 fw-bold mb-1 text-success">₹{{ number_format($metrics['gross_profit'], 2) }}</h2>
            <small class="text-secondary">Revenue minus purchase cost</small>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Profit Margin</p>
            <h2 class="h3 fw-bold mb-1">{{ number_format($metrics['profit_margin'], 1) }}%</h2>
            <small class="text-secondary">Gross profit percentage</small>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Low Stock Items</p>
            <h2 class="h3 fw-bold mb-1 text-danger">{{ $metrics['low_stock'] }}</h2>
            <a href="{{ route('products.index') }}" class="small text-decoration-none">Review inventory</a>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body p-4"><p class="text-secondary small mb-2">Products</p><h3 class="fw-bold mb-0">{{ $metrics['products'] }}</h3></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body p-4"><p class="text-secondary small mb-2">Customers</p><h3 class="fw-bold mb-0">{{ $metrics['customers'] }}</h3></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body p-4"><p class="text-secondary small mb-2">Orders</p><h3 class="fw-bold mb-0">{{ $metrics['orders'] }}</h3></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
                <div><h2 class="h6 fw-bold mb-1">Recent Orders</h2><p class="text-secondary small mb-0">Latest transactions</p></div>
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th class="ps-4">Order</th><th>Customer</th><th>Employee</th><th>Total</th><th class="pe-4">Status</th></tr></thead>
                    <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="ps-4"><a class="fw-bold text-decoration-none" href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->creator?->name ?? 'System' }}</td>
                            <td class="fw-bold">₹{{ number_format((float) $order->grand_total, 2) }}</td>
                            <td class="pe-4"><span class="badge rounded-pill {{ $order->status === 'cancelled' ? 'soft-danger' : 'soft-success' }}">{{ ucfirst($order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">No orders created yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header px-4 py-3"><h2 class="h6 fw-bold mb-1">Low Stock</h2><p class="text-secondary small mb-0">Items requiring restock</p></div>
            <div class="px-4">
                @forelse ($lowStock as $product)
                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                        <div><div class="fw-bold small">{{ $product->name }}</div><div class="text-secondary small">{{ $product->code }}</div></div>
                        <span class="badge rounded-pill soft-danger">{{ $product->stock_quantity }} left</span>
                    </div>
                @empty
                    <div class="text-center text-secondary py-5">Inventory levels are healthy</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
