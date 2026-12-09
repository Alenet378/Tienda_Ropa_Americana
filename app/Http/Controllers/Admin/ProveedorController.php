<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();
        return view('admin.proveedores.index', compact('proveedores'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'   => ['required', 'string', 'max:255', 'unique:proveedores,nombre'],
            'telefono' => ['required', 'string', 'size:8'],
        ]);

        Proveedor::create($validated);
        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor registrado.');
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $validated = $request->validate([
            'nombre'   => ['required', 'string', 'max:255', Rule::unique('proveedores', 'nombre')->ignore($proveedor->id)],
            'telefono' => ['required', 'string', 'size:8'],
        ]);

        $proveedor->update($validated);
        return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor)
    {
        try {
            $proveedor->delete();
            return redirect()->route('admin.proveedores.index')->with('success', 'Proveedor eliminado.');
        } catch (QueryException $e) {
            return redirect()->route('admin.proveedores.index')->with('error', 'No se puede eliminar: tiene fardos asociados.');
        }
    }
}