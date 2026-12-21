@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="page-heading d-flex flex-column flex-md-row justify-content-between align-md-items-end gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-1">Access Management</p>
        <h1 class="mb-1">Employees</h1>
        <p>Owner/Admin can add and assign store accounts.</p>
    </div>
    <a class="btn btn-primary px-4 py-2" href="{{ route('employees.create') }}"><i class="bi bi-person-plus me-2"></i>Add Employee</a>
</div>
<div class="card table-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th class="ps-4">Name</th><th>Email</th><th>Role</th><th class="pe-4">Created</th></tr></thead>
            <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td class="ps-4 fw-bold">{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td><span class="badge rounded-pill {{ $employee->role === 'admin' ? 'soft-danger' : 'soft-success' }}">{{ ucfirst($employee->role) }}</span></td>
                    <td class="pe-4">{{ $employee->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-5">No employees found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $employees->links() }}</div>
</div>
@endsection
