<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesa el login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cierre de sesión forzado si el usuario cambió de rol en otra sesión
            session(['last_role' => Auth::user()->role]);

            // Redirección por rol
            return redirect()->route(Auth::user()->role === 'admin' ? 'dashboard.admin' : 'dashboard.user');
        }

        return back()->withErrors([
            'email' => 'Credenciales Incorrectas',
        ]);
    }

    // Muestra el formulario de registro
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Procesa el registro
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users',
            'password'              => 'required|string|min:8|confirmed',
        ]);

        // Crea el usuario con rol predeterminado "usuario"
        User::create([
            'name'     => $validatedData['name'],
            'email'    => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role'     => 'usuario',
        ]);

        return redirect()->route('login')->with('success', 'Cuenta creada exitosamente. Ahora puedes iniciar sesión.');
    }

    // Cierra sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function users(){  //Metodo para ver los usuarios
        return view('crud.users')
        ->with(['users' => User::all()]);
    }
    public function users_borrar(User $id){ //Metodo para eliminar los usuarios
            $id->delete();
            return redirect()->route('users');
    }

    



}
