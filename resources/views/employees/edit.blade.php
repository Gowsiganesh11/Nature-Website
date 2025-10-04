@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Employee</h1>

    <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>First Name</label>
            <input name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required>
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required>
        </div>

        <div class="mb-3">
            <label>Company</label>
            <select name="company_id" class="form-select">
                <option value="">-- none --</option>
                @foreach(\App\Models\Company::all() as $c)
                    <option value="{{ $c->id }}" {{ $employee->company_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" value="{{ old('email', $employee->email) }}">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
        </div>

        <div class="mb-3">
            <label>Password (leave blank to keep current)</label>
            <input name="password" type="password" class="form-control">
        </div>

        <div class="mb-3">
            <label>Resume (PDF)</label>
            <input name="resume" type="file" accept=".pdf" class="form-control">
            <!-- @if($employee->resume)
                <a href="{{ asset('storage/'.$employee->resume) }}" target="_blank">Current Resume</a>
            @endif -->
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
