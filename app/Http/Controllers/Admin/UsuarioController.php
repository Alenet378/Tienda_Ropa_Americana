<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Usuario::with('cliente')->latest();

        if ($request->filled('rol_id')) {
            $consulta->where('rol_id', $request->rol_id);
        }

        if ($request->filled('buscar')) {
            $termino = trim($request->buscar);
            $consulta->where(function ($q) use ($termino) {
                $q->where('nombre', 'LIKE', "%{$termino}%")
                  ->orWhere('correo', 'LIKE', "%{$termino}%");
            });
        }

        $usuarios = $consulta->paginate(10)->withQueryString();

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:150',
            'correo'   => 'required|email|max:150|unique:usuarios,correo',
            'password' => 'required|string|min:8|confirmed',
            'rol_id'   => ['required', 'integer', Rule::in([
                Usuario::ROL_ADMIN,
                Usuario::ROL_EMPLEADO,
            ])],
        ]);

        // El modelo Usuario cifra automáticamente el password gracias al cast 'hashed'
        Usuario::create([
            'nombre'   => $datos['nombre'],
            'correo'   => $datos['correo'],
            'password' => $datos['password'],
            'rol_id'   => $datos['rol_id'],
            'activo'   => true,
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Operador registrado correctamente en el sistema.');
    }

    public function update(Request $request, Usuario $usuario)
    {
        $datos = $request->validate([
            'nombre'   => 'required|string|max:150',
            'correo'   => ['required', 'email', 'max:150', Rule::unique('usuarios', 'correo')->ignore($usuario->id)],
            'rol_id'   => ['required', 'integer', Rule::in([
                Usuario::ROL_ADMIN,
                Usuario::ROL_CLIENTE,
                Usuario::ROL_EMPLEADO,
            ])],
            'activo'   => 'required|boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Evitar que el administrador logueado se quite su propio rol de Admin o se desactive
        if ($usuario->id === Auth::id()) {
            if ((int) $datos['rol_id'] !== Usuario::ROL_ADMIN || !(bool) $datos['activo']) {
                return redirect()->route('admin.usuarios.index')
                    ->with('error', 'No puedes cambiar tu propio rol ni desactivar tu cuenta activa.');
            }
        }

        $actualizar = [
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'rol_id' => $datos['rol_id'],
            'activo' => (bool) $datos['activo'],
        ];

        if (!empty($datos['password'])) {
            $actualizar['password'] = $datos['password'];
        }

        $usuario->update($actualizar);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleActivo(Usuario $usuario)
    {
        if ($usuario->id === Auth::id()) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $usuario->update(['activo' => !$usuario->activo]);

        $estado = $usuario->activo ? 'activado' : 'desactivado';
        return redirect()->route('admin.usuarios.index')
            ->with('success', "El usuario {$usuario->nombre} ha sido {$estado}.");
    }
}
