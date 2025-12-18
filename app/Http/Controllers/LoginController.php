<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // 1. Mostrar el formulario de Login
    public function showLoginForm() {
        return view('login');
    }

    // 2. Procesar el Login (Entrar)
    public function login(Request $request) {
        
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

        
            if (Auth::user()->role === 'cliente') {
                return redirect()->intended('/tienda');
            }

            return redirect()->intended('/articulos');
            
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden.',
        ]);
    }

    // 3. Procesar el Logout
    public function logout(Request $request) {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}