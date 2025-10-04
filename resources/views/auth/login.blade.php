@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h3 class="mb-3">Login</h3>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="guard" class="form-select" required>
                    <option value="web">Admin</option>
                    <option value="company">Company</option>
                    <option value="employee">Employee</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>

            <button class="btn btn-primary">Login</button>
        </form>
    </div>
</div>
@endsection
