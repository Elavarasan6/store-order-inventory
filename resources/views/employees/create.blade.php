@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold mb-1">Add Employee Account</h1>
        <p class="text-secondary mb-4">Create an Owner or Counter login.</p>
        <form method="POST" action="{{ route('employees.store') }}">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="counter">Counter / Employee</option>
                        <option value="admin">Owner / Admin</option>
                    </select>
                </div>
            </div>
            <button class="btn btn-primary px-4" type="submit"><i class="bi bi-person-plus me-2"></i>Create Account</button>
            <a class="btn btn-light" href="{{ route('employees.index') }}">Cancel</a>
        </form>
    </div>
</div>
@endsection
