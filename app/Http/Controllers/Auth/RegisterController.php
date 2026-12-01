<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre'   => ['required', 'string', 'max:255'],
            'correo'   => ['required', 'email', 'max:255', 'unique:usuarios,correo'],
            'dni'      => ['required', 'digits:13', 'unique:clientes,dni'],
            'telefono' => ['required', 'digits:8'],
            'rtn'      => ['nullable', 'digits:14', 'unique:clientes,rtn'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'dni.digits'      => 'El DNI debe contener exactamente 13 dígitos numéricos sin guiones.',
            'dni.unique'      => 'Este DNI ya está registrado.',
            'telefono.digits' => 'El teléfono debe contener exactamente 8 dígitos sin guiones.',
            'rtn.digits'      => 'El RTN debe contener exactamente 14 dígitos numéricos sin guiones.',
            'rtn.unique'      => 'Este RTN ya está registrado.',
        ]);

        $rolCliente = Rol::where('nombre', 'Cliente')->firstOrFail();

        $usuario = DB::transaction(function () use ($validated, $rolCliente) {
            $user = Usuario::create([
                'rol_id'   => $rolCliente->id,
                'nombre'   => $validated['nombre'],
                'correo'   => $validated['correo'],
                'password' => $validated['password'],
                'activo'   => true,
            ]);

            Cliente::create([
                'usuario_id' => $user->id,
                'dni'        => $validated['dni'],
                'rtn'        => $validated['rtn'] ?: null, 
                'telefono'   => $validated['telefono'],
            ]);

            return $user;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        
        // Genera el token de Sanctum para el carrito / API cuando a Usuario le implementemos HasApiTokens
        if (method_exists($usuario, 'createToken')) 
        {
            $token = $usuario->createToken('storefront-cart')->plainTextToken;
            session(['api_token' => $token]);

        }

        // Redirige a la tienda pública
        return redirect('/');
    }
}