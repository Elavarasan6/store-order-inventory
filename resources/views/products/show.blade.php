@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h1 class="h3">{{ $product->name }}</h1>
                <code>{{ $product->code }}</code>
            </div>
            <a class="btn btn-primary" href="{{ route('products.edit', $product) }}">Edit</a>
        </div>
        <dl class="row mb-0">
            <dt class="col-sm-3">Price</dt>
            <dd class="col-sm-9">₹{{ number_format((float) $product->price, 2) }}</dd>
            <dt class="col-sm-3">Tax Percentage</dt>
            <dd class="col-sm-9">{{ number_format((float) $product->tax_percentage, 2) }}%</dd>
            <dt class="col-sm-3">Available Stock</dt>
            <dd class="col-sm-9">{{ $product->stock_quantity }}</dd>
        </dl>
    </div>
</div>
@endsection
