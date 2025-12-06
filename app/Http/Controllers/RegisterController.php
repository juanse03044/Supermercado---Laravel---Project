<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // Mostrar formulario de registro
    public function index()
    {
        return view('register'); // tu vista flotante
    }

    // Procesar registro
    public function store(Request $request)
    {
        // Validar los datos del formulario


        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:user,admin',


        ]);


        // Crear el usuario (contraseña segura + rol)
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'role' => $request->role // si quieres asignar rol


        ]);

        // Loguear al usuario automáticamente
        Auth::login($user);

        // Redirigir a la página de productos (o dashboard)
        return redirect()->route('products.index')
            ->with('success', '¡Bienvenido! Has iniciado sesión.');
    }



    
}
