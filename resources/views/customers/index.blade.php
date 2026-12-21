@extends('layouts.app')

@section('title', 'Customers')

@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-md-items-end gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Directory</p>
        <h1 class="mb-1">Customers</h1>
        <p>Manage customer profiles and order history.</p>
    </div>
    <a class="btn btn-primary px-4 py-2" href="{{ route('customers.create') }}"><i class="bi bi-person-plus me-2"></i>Add Customer</a>
</div>
<div class="card table-card">
    <div class="surface-toolbar">
        <form class="search-box flex-grow-1" method="GET" action="{{ route('customers.index') }}">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control" name="search" value="{{ $search }}" placeholder="Search customers by name or email">
        </form>
    </div>
    <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th class="ps-4">Customer</th><th>Email</th><th class="pe-4 text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rounded-circle soft-success d-grid place-items-center fw-bold" style="width:38px;height:38px">{{ strtoupper(substr($customer->name,0,1)) }}</span>
                                <div class="fw-bold">{{ $customer->name }}</div>
                            </div>
                        </td>
                        <td>{{ $customer->email }}</td>
                        <td class="pe-4 text-end">
                            <div class="action-menu">
                            <a class="btn btn-light icon-action" title="View" href="{{ route('customers.show', $customer) }}"><i class="bi bi-eye"></i></a>
                            <a class="btn btn-light icon-action" title="Edit" href="{{ route('customers.edit', $customer) }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-light icon-action text-danger" title="Delete"><i class="bi bi-trash3"></i></button>
                            </form>
                            </div>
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
@endsection
