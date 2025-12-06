<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('products.index');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas.',
        ]);


    }

        public function logout() {
    Auth::logout();
    return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
}

public function index()
{
    return view('login'); // la vista con tu formulario de login
}

}
