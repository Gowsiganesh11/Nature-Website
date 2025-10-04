@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Admin Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name ?? 'Admin' }}!</p>

    <div class="row">
        <div class="col-md-6">
            <a href="{{ route('companies.index') }}" class="btn btn-primary w-100 mb-3">
                Manage Companies
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('employees.index') }}" class="btn btn-success w-100 mb-3">
                Manage Employees
            </a>
        </div>
    </div>
</div>
@endsection
