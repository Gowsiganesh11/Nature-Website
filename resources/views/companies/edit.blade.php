@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Company</h1>
  
    <form action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input name="name" class="form-control" value="{{ old('name', $company->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" value="{{ old('email', $company->email) }}">
        </div>

        <div class="mb-3">
            <label>Website</label>
            <input name="website" class="form-control" value="{{ old('website', $company->website) }}">
        </div>

        <div class="mb-3">
            <label>Logo (jpg/png)</label>
            <input name="logo" type="file" accept=".jpg,.jpeg,.png" class="form-control">
            @if($company->logo)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$company->logo) }}" alt="Current Logo" style="height:40px;">
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label>Password (leave blank to keep current)</label>
            <input name="password" type="password" class="form-control">
        </div>

        <div class="mb-3">
            <button class="btn btn-secondary" type="button" onclick="window.history.back()">Cancel</button>
            <button class="btn btn-primary" type="submit">Update</button>
        </div>
    </form>
</div>
@endsection
