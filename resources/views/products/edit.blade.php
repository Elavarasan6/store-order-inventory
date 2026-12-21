@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h3 mb-4">Edit Product</h1>
        <form method="POST" action="{{ route('products.update', $product) }}">
            @method('PUT')
            @include('products.form')
            <button class="btn btn-primary">Update Product</button>
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Cancel</a>
        </form>
    </div>
</div>
@endsection
