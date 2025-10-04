<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('auth.login');
});

// Auth routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
// Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard routes (simple placeholders)
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth:web')->name('admin.dashboard');

// company & employee dashboards (after login)
Route::get('/company/dashboard', function () { return view('companies.dashboard'); })->middleware('auth:company');
Route::get('/employee/dashboard', function () { return view('employees.dashboard'); })->middleware('auth:employee');




// Resource routes for admin area
Route::resource('companies', CompanyController::class);
Route::resource('employees', EmployeeController::class);


