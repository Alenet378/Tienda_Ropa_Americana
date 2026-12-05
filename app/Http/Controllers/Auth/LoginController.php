<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'correo'   => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Solo permite iniciar sesión si el usuario está activo (activo = 1 / true)
        $credentials['activo'] = true;

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $usuario = Auth::user();
           if (in_array($usuario->rol_id, [Usuario::ROL_ADMIN, Usuario::ROL_EMPLEADO])) 
            {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'correo' => 'Las credenciales no coinciden o el usuario está inactivo.',
        ])->onlyInput('correo');
    }

    public function logout(Request $request)
    {

        $usuario = Auth::user();
        // Revoca los tokens activos de Sanctum si el modelo usa HasApiTokens
        if ($usuario && method_exists($usuario, 'tokens')) {
            $usuario->tokens()->delete();
        }
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}