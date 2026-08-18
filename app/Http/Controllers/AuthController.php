<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
       public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectForRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'As credenciais introduzidas não correspondem aos nossos registos.',
            ]);
        }

        $user = Auth::user();

        if (! $user->status) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'A sua conta está inativa. Contacte o administrador.',
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectForRole($user->role);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectForRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'lawyer' => redirect()->route('lawyer.dashboard'),
            'client' => redirect()->route('client.dashboard'),
            default => redirect('/'),
        };
    }
}
