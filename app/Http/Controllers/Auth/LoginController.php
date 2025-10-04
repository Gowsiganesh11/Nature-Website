<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'guard' => 'required|in:web,company,employee',
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $guard = $data['guard'];
        $credentials = $request->only('email','password');

        if (Auth::guard($guard)->attempt($credentials, $request->filled('remember'))) {
            // regenerate session
            $request->session()->regenerate();
            // redirect based on guard
            if ($guard === 'web') {
                return redirect()->intended('/dashboard');
            } elseif ($guard === 'company') {
                return redirect()->intended('/company/dashboard');
            } else {
                return redirect()->intended('/employee/dashboard');
            }
        }

        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
        ]);
    }

    // public function logout(Request $request)
    // {
    //     // log out whichever guard was used
    //     if (Auth::guard('web')->check()) {
    //         Auth::guard('web')->logout();
    //     }
    //     if (Auth::guard('company')->check()) {
    //         Auth::guard('company')->logout();
    //     }
    //     if (Auth::guard('employee')->check()) {
    //         Auth::guard('employee')->logout();
    //     }

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect('/');
    // }

public function logout(Request $request)
{
    // Check which guard is currently logged in
    if (Auth::guard('company')->check()) {
        Auth::guard('company')->logout();
    } elseif (Auth::guard('employee')->check()) {
        Auth::guard('employee')->logout();
    } else {
        Auth::guard('web')->logout();
    }

    // Invalidate the session and regenerate token
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Redirect to login page
    return redirect('/login');
}

}

