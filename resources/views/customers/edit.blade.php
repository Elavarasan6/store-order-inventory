@extends('layouts.app')
@section('title', 'Edit Customer')
@section('content')
<div class="card"><div class="card-body">
    <h1 class="h3 mb-4">Edit Customer</h1>
    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @method('PUT')
        @include('customers.form')
        <button class="btn btn-primary">Update Customer</button>
        <a class="btn btn-secondary" href="{{ route('customers.index') }}">Cancel</a>
    </form>
</div></div>
@endsection
