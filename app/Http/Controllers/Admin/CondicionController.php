<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Condicion;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CondicionController extends Controller
{
    public function index()
    {
        $condiciones = Condicion::orderBy('nombre')->get();
        return view('admin.condiciones.index', compact('condiciones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:condiciones,nombre'],
        ], ['nombre.unique' => 'Esa condición ya existe.']);

        Condicion::create($validated);
        return redirect()->route('admin.condiciones.index')->with('success', 'Condición registrada.');
    }

    public function update(Request $request, Condicion $condicion)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', Rule::unique('condiciones', 'nombre')->ignore($condicion->id)],
        ], ['nombre.unique' => 'Esa condición ya existe.']);

        $condicion->update($validated);
        return redirect()->route('admin.condiciones.index')->with('success', 'Condición actualizada.');
    }

    public function destroy(Condicion $condicion)
    {
        try {
            $condicion->delete();
            return redirect()->route('admin.condiciones.index')->with('success', 'Condición eliminada.');
        } catch (QueryException $e) {
            return redirect()->route('admin.condiciones.index')->with('error', 'No se puede eliminar: hay prendas con esta condición.');
        }
    }
}