<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Override redirectTo untuk arahkan sesuai role.
     */
    protected function redirectTo()
    {
        $role = auth()->user()->role;

        switch ($role) {
            case 'admin':
                return '/admin/dashboard';
            case 'coach':
                return '/coach/dashboard';
            case 'peserta':
                return '/peserta/dashboard';
            default:
                return RouteServiceProvider::HOME;
        }
    }
    
    protected function authenticated($request, $user)
{
    // Set flash session dengan nama user
    session()->flash('success', 'Selamat datang ' . $user->name . '! 🎉');
}


    /**
     * Override response saat gagal login.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        // kalau mau pakai flash message biasa
        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->with('error', 'Email atau password salah!');
    }
}
