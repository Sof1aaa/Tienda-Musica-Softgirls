<?php

namespace App\Http\Controllers;

use App\Models\User; // Usamos User porque es la tabla que tiene la autenticación de Laravel
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    // ------------------------------------------------------------------
    // 1. REGISTRO
    // ------------------------------------------------------------------

    public function mostrarFormularioRegistro()
    {
        return view('auth.registro');
    }

    public function registrarCliente(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed', // Requiere campo 'password_confirmation' en el form
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', '¡Registro exitoso! Bienvenido a Harmony Music Store.');
    }

    // ------------------------------------------------------------------
    // 2. LOGIN (INICIO DE SESIÓN)
    // ------------------------------------------------------------------

    public function mostrarFormularioLogin()
    {
        return view('auth.login');
    }
 
    public function iniciarSesion(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->route('admin.productos.index')->with('success', 'Bienvenido Administrador.');
            }

            return redirect()->route('home')->with('success', '¡Hola de nuevo!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // ------------------------------------------------------------------
    // 3. PERFIL DE CLIENTE
    // ------------------------------------------------------------------

    public function verPedidos()
    {
        $user = Auth::user();

        $pedidos = Pedido::where('idCliente', $user->id)
                         ->with('detalles.producto')
                         ->orderBy('fechaPedido', 'desc')
                         ->get();

        return view('perfil.pedidos', compact('pedidos'));
    }
}