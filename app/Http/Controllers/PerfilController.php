<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    // 1. Mostrar el formulario
    public function edit()
    {
        return view('perfil.password');
    }

    // 2. Guardar
    public function update(Request $request)
    {
        // Validamos
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        // Actualizamos
        $user = auth()->user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('tienda.index')->with('status', '¡Contraseña actualizada correctamente! 🛍️');
      }
}