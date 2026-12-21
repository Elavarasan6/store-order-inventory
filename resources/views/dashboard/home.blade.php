@extends('layouts.app')

@section('title', 'Overview')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-md-items-center mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Store command center</p>
        <h1 class="h3 fw-bold mb-1">Good morning</h1>
        <p class="text-secondary mb-0">Here's what is happening in your store today.</p>
    </div>
    <a href="{{ route('billing') }}" class="btn btn-primary px-4 py-2">
        <i class="bi bi-plus-lg me-2"></i>Create New Bill
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div><p class="text-secondary small mb-2">Total Products</p><h2 class="h3 fw-bold mb-0">{{ $metrics['products'] }}</h2></div>
                    <span class="rounded-3 d-grid place-items-center text-primary" style="width:46px;height:46px;background:#eef2ff"><i class="bi bi-box-seam fs-5"></i></span>
                </div>
                <a href="{{ route('products.index') }}" class="small text-decoration-none d-inline-block mt-3">Manage catalog <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div><p class="text-secondary small mb-2">Customers</p><h2 class="h3 fw-bold mb-0">{{ $metrics['customers'] }}</h2></div>
                    <span class="rounded-3 d-grid place-items-center text-success" style="width:46px;height:46px;background:#ecfdf3"><i class="bi bi-people fs-5"></i></span>
                </div>
                <a href="{{ route('customers.index') }}" class="small text-decoration-none d-inline-block mt-3">View customers <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div><p class="text-secondary small mb-2">Orders Created</p><h2 class="h3 fw-bold mb-0">{{ $metrics['orders'] }}</h2></div>
                    <span class="rounded-3 d-grid place-items-center" style="width:46px;height:46px;background:#fff7ed;color:#ea580c"><i class="bi bi-bag-check fs-5"></i></span>
                </div>
                <a href="{{ route('orders.index') }}" class="small text-decoration-none d-inline-block mt-3">View all orders <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between">
                    <div><p class="text-secondary small mb-2">Low Stock</p><h2 class="h3 fw-bold mb-0 text-danger">{{ $metrics['low_stock'] }}</h2></div>
                    <span class="rounded-3 d-grid place-items-center text-danger" style="width:46px;height:46px;background:#fff1f2"><i class="bi bi-exclamation-triangle fs-5"></i></span>
                </div>
                <a href="{{ route('products.index') }}" class="small text-decoration-none d-inline-block mt-3">Review inventory <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
                <div><h2 class="h6 fw-bold mb-1">Recent Orders</h2><p class="text-secondary small mb-0">Latest transactions from all counters</p></div>
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th class="ps-4">Order</th><th>Customer</th><th>Date</th><th>Total</th><th class="pe-4">Status</th></tr></thead>
                    <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="ps-4"><a class="fw-bold text-decoration-none" href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
                            <td>{{ $order->customer->name }}</td>
                            <td class="text-secondary">{{ $order->created_at->format('d M, Y') }}</td>
                            <td class="fw-bold">₹{{ number_format((float) $order->grand_total, 2) }}</td>
                            <td class="pe-4"><span class="badge rounded-pill text-success" style="background:#ecfdf3">Completed</span></td>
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
            <div class="card-header d-flex justify-content-between align-items-center px-4 py-3">
                <div><h2 class="h6 fw-bold mb-1">Low Stock</h2><p class="text-secondary small mb-0">Items needing attention</p></div>
                <span class="badge text-danger" style="background:#fff1f2">{{ $lowStock->count() }} alerts</span>
            </div>
            <div class="px-4">
                @forelse ($lowStock as $product)
                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <span class="rounded-3 d-grid place-items-center" style="width:38px;height:38px;background:#fff7ed;color:#ea580c"><i class="bi bi-box"></i></span>
                            <div><div class="fw-bold small">{{ $product->name }}</div><div class="text-secondary small">{{ $product->code }}</div></div>
                        </div>
                        <span class="badge rounded-pill text-danger" style="background:#fff1f2">{{ $product->stock_quantity }} left</span>
                    </div>
                @empty
                    <div class="text-center text-secondary py-5"><i class="bi bi-check-circle fs-3 d-block mb-2 text-success"></i>Inventory levels are healthy</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
