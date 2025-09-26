<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return Inertia::render('Auth/Login', [
            'errors' => session('errors') ?? []
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // ⚡ Return Inertia instead of back()
        return Inertia::render('Auth/Login', [
            'errors' => ['email' => 'Email ou mot de passe incorrect.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Signup form
    public function showSignupForm()
    {
        return Inertia::render('Auth/Signup', [
            'errors' => session('errors') ?? []
        ]);
    }

    // Signup POST
    public function signup(Request $request)
    {
        // Logique création utilisateur
        // ...
        return redirect('/login');
    }
}
