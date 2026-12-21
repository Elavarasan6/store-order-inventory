@extends('layouts.app')

@section('title', 'Counter Dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Employee workspace</p>
        <h1 class="h3 fw-bold mb-1">Good {{ now()->format('H') < 12 ? 'morning' : 'day' }}</h1>
        <p class="text-secondary mb-0">Create bills and monitor store-wide activity from the counter workspace.</p>
    </div>
    <a href="{{ route('billing') }}" class="btn btn-primary px-4 py-2"><i class="bi bi-plus-lg me-2"></i>New Bill</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Today's Orders</p>
            <h2 class="h3 fw-bold mb-0">{{ $metrics['today_orders'] }}</h2>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Today's Sales</p>
            <h2 class="h3 fw-bold mb-0 text-success">₹{{ number_format($metrics['today_sales'], 2) }}</h2>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body p-4">
            <p class="text-secondary small mb-2">Low Stock Alerts</p>
            <h2 class="h3 fw-bold mb-0 text-danger">{{ $metrics['low_stock'] }}</h2>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body p-4"><p class="text-secondary small mb-2">Gross Revenue</p><h3 class="fw-bold mb-0">₹{{ number_format($metrics['gross_revenue'], 2) }}</h3></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body p-4"><p class="text-secondary small mb-2">Gross Profit</p><h3 class="fw-bold mb-0 text-success">₹{{ number_format($metrics['gross_profit'], 2) }}</h3></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body p-4"><p class="text-secondary small mb-2">Profit Margin</p><h3 class="fw-bold mb-0">{{ number_format($metrics['profit_margin'], 1) }}%</h3></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
                <div><h2 class="h6 fw-bold mb-1">Recent Store Orders</h2><p class="text-secondary small mb-0">Store-wide transaction activity</p></div>
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th class="ps-4">Order</th><th>Customer</th><th>Total</th><th class="pe-4">Status</th></tr></thead>
                    <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="ps-4"><a class="fw-bold text-decoration-none" href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer->name }}</td>
                            <td>₹{{ number_format((float) $order->grand_total, 2) }}</td>
                            <td class="pe-4"><span class="badge rounded-pill {{ $order->status === 'cancelled' ? 'soft-danger' : 'soft-success' }}">{{ ucfirst($order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-5">No orders created yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header px-4 py-3"><h2 class="h6 fw-bold mb-1">Low Stock</h2><p class="text-secondary small mb-0">Check before billing</p></div>
            <div class="px-4">
                @forelse ($lowStock as $product)
                    <div class="d-flex justify-content-between py-3 border-bottom">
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
