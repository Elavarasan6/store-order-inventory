@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Products</h1>
    <a class="btn btn-primary" href="{{ route('products.create') }}">Add Product</a>
</div>

<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="{{ route('products.index') }}">
            <div class="col-md-10">
                <input type="search" class="form-control" name="search" value="{{ $search }}" placeholder="Search name or code">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-outline-secondary" type="submit">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Tax</th>
                        <th>Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><code>{{ $product->code }}</code></td>
                            <td>{{ $product->name }}</td>
                            <td>₹{{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ number_format((float) $product->tax_percentage, 2) }}%</td>
                            <td>
                                @if ($product->stock_quantity < 10)
                                    <span class="badge text-bg-warning">{{ $product->stock_quantity }}</span>
                                @else
                                    {{ $product->stock_quantity }}
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('products.edit', $product) }}">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</div>
@endsection
