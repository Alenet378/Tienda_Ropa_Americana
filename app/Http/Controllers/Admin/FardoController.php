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

        return view('admin.fardos.index', compact('fardos'));
    }

    public function create()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();

        return view('admin.fardos.create', compact('proveedores'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'proveedor_id'       => ['required', 'integer', 'exists:proveedores,id'],
            'codigo'             => ['required', 'string', 'max:255', 'unique:fardos,codigo'],
            'costo_usd'          => ['required', 'numeric', 'min:0'],
            'tipo_cambio'        => ['required', 'numeric', 'min:0.0001'],
            'costos_adicionales' => ['required', 'numeric', 'min:0'],
            'peso'               => ['required', 'numeric', 'min:0'],
            'cantidad_estimada'  => ['nullable', 'integer', 'min:1'],
            'fecha_llegada'      => ['required', 'date'],
        ]);

        Fardo::create($validated);

        return redirect()
            ->route('admin.fardos.index')
            ->with('success', 'Fardo registrado correctamente.');
    }

    public function edit(Fardo $fardo)
    {
        $proveedores = Proveedor::orderBy('nombre')->get();

        return view('admin.fardos.edit', compact('fardo', 'proveedores'));
    }

    public function update(Request $request, Fardo $fardo)
    {
        $validated = $request->validate([
            'proveedor_id'       => ['required', 'integer', 'exists:proveedores,id'],
            'codigo'             => ['required', 'string', 'max:255', Rule::unique('fardos', 'codigo')->ignore($fardo->id)],
            'costo_usd'          => ['required', 'numeric', 'min:0'],
            'tipo_cambio'        => ['required', 'numeric', 'min:0.0001'],
            'costos_adicionales' => ['required', 'numeric', 'min:0'],
            'peso'               => ['required', 'numeric', 'min:0'],
            'cantidad_estimada'  => ['nullable', 'integer', 'min:1'],
            'fecha_llegada'      => ['required', 'date'],
        ]);

        $fardo->update($validated);

        return redirect()
            ->route('admin.fardos.index')
            ->with('success', 'Fardo actualizado correctamente.');
    }

    public function destroy(Fardo $fardo)
    {
        try {
            $fardo->delete();

            return redirect()
                ->route('admin.fardos.index')
                ->with('success', 'Fardo eliminado correctamente.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.fardos.index')
                ->with('error', 'No se puede eliminar el fardo porque tiene prendas o registros asociados.');
        }
    }
}