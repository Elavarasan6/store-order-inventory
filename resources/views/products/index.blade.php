@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-md-items-end gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Inventory</p>
        <h1 class="mb-1">Product catalog</h1>
        <p>Manage pricing, tax rates, and available stock.</p>
    </div>
    <a class="btn btn-primary px-4 py-2" href="{{ route('products.create') }}"><i class="bi bi-plus-lg me-2"></i>Add Product</a>
</div>

<div class="card table-card">
    <div class="surface-toolbar">
        <form class="search-box flex-grow-1" method="GET" action="{{ route('products.index') }}">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control" name="search" value="{{ $search }}" placeholder="Search products by name or code">
        </form>
        <button class="btn btn-light px-3" type="button" onclick="this.form.submit()" hidden>Search</button>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Product</th>
                        <th>Code</th>
                        <th>Price</th>
                        <th>Cost</th>
                        <th>Tax</th>
                        <th>Stock</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="rounded-3 d-grid place-items-center soft-warning" style="width:38px;height:38px"><i class="bi bi-box-seam"></i></span>
                                    <div><div class="fw-bold">{{ $product->name }}</div><div class="text-secondary small">Retail item</div></div>
                                </div>
                            </td>
                            <td><span class="product-code">{{ $product->code }}</span></td>
                            <td class="fw-bold">₹{{ number_format((float) $product->price, 2) }}</td>
                            <td>₹{{ number_format((float) $product->purchase_price, 2) }}</td>
                            <td>{{ number_format((float) $product->tax_percentage, 2) }}%</td>
                            <td>
                                @if ($product->stock_quantity < 10)
                                    <span class="badge rounded-pill soft-danger">{{ $product->stock_quantity }} units</span>
                                @else
                                    <span class="badge rounded-pill soft-success">{{ $product->stock_quantity }} units</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <div class="action-menu">
                                <a class="btn btn-light icon-action" title="Edit" href="{{ route('products.edit', $product) }}"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-light icon-action text-danger" title="Delete"><i class="bi bi-trash3"></i></button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
@endsection
