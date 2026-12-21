@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h3 mb-4">Add Product</h1>
        <form method="POST" action="{{ route('products.store') }}">
            @include('products.form')
            <button class="btn btn-primary">Save Product</button>
            <a class="btn btn-secondary" href="{{ route('products.index') }}">Cancel</a>
        </form>
    </div>
</div>
@endsection
