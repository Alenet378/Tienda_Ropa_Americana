<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fardo;
use App\Models\Proveedor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FardoController extends Controller
{
    public function index()
    {
        $fardos = Fardo::with('proveedor')
            ->withCount('prendas')
            ->orderByDesc('id')
            ->get();

        $proveedores = Proveedor::orderBy('nombre')->get();

        return view('admin.fardos.index', compact('fardos', 'proveedores'));
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'proveedor_id' => ['required', 'integer', 'exists:proveedores,id'],
            'codigo' => ['required', 'string', 'max:255', 'unique:fardos,codigo'],
            'costo_usd' => ['required', 'numeric', 'min:0'],
            'tipo_cambio' => ['required', 'numeric', 'min:0.0001'],
            'costos_adicionales' => ['required', 'numeric', 'min:0'],
            'peso' => ['required', 'numeric', 'min:0'],
            'cantidad_estimada'  => ['required', 'integer', 'min:1'],
            'fecha_llegada' => ['required', 'date'],
        ]);

        $fardo = Fardo::create($validated);

        return response()->json([
            'message' => 'Fardo registrado correctamente.',
            'fardo' => $fardo->load('proveedor')->loadCount('prendas'),
        ], 201);
    }



    public function update(Request $request, Fardo $fardo)
    {
        $validated = $request->validate([
            'proveedor_id' => ['required', 'integer', 'exists:proveedores,id'],
            'codigo' => ['required', 'string', 'max:255', Rule::unique('fardos', 'codigo')->ignore($fardo->id)],
            'costo_usd' => ['required', 'numeric', 'min:0'],
            'tipo_cambio' => ['required', 'numeric', 'min:0.0001'],
            'costos_adicionales' => ['required', 'numeric', 'min:0'],
            'peso' => ['required', 'numeric', 'min:0'],
            'cantidad_estimada'  => ['required', 'integer', 'min:1'],
            'fecha_llegada' => ['required', 'date'],
        ]);

        $fardo->update($validated);

        return response()->json([
            'message' => 'Fardo actualizado correctamente.',
            'fardo' => $fardo->load('proveedor')->loadCount('prendas'),
        ]);
    }

    public function destroy(Request $request, Fardo $fardo)
    {
        try {
            $fardo->delete();
        } catch (QueryException $e) {
            $mensaje = 'No se puede eliminar el fardo porque tiene prendas o registros asociados.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $mensaje], 409);
            }

            return redirect()->route('admin.fardos.index')->with('error', $mensaje);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Fardo eliminado correctamente.']);
        }

        return redirect()->route('admin.fardos.index')->with('success', 'Fardo eliminado correctamente.');
    }
}