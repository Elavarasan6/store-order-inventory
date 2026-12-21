@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Customers</h1>
    <a class="btn btn-primary" href="{{ route('customers.create') }}">Add Customer</a>
</div>
<div class="card">
    <div class="card-body">
        <form class="row g-2 mb-3" method="GET" action="{{ route('customers.index') }}">
            <div class="col-md-10">
                <input type="search" class="form-control" name="search" value="{{ $search }}" placeholder="Search name or email">
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-outline-secondary">Search</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr><th>Name</th><th>Email</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('customers.show', $customer) }}">View</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('customers.edit', $customer) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('customers.destroy', $customer) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">No customers found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $customers->links() }}
    </div>
</div>
@endsection
