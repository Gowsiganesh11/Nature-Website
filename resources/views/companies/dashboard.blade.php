@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Welcome to the company Dashboard</h1>
    <p>Welcome, {{ auth()->user()->name ?? 'Admin' }}!</p>


      
</div>
@endsection
