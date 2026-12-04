<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupoTalla;
use App\Models\TipoPrenda;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoPrendaController extends Controller
{
    public function index()
    {
        $tipos = TipoPrenda::with('grupoTalla')->orderBy('nombre')->get();
        $grupos = GrupoTalla::orderBy('nombre')->get();
        return view('admin.tipos-prenda.index', compact('tipos', 'grupos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'grupo_talla_id' => ['required', 'integer', 'exists:grupos_talla,id'],
            'nombre'         => ['required', 'string', 'max:255', 'unique:tipos_prenda,nombre'],
        ]);

        TipoPrenda::create($validated);
        return redirect()->route('admin.tipos-prenda.index')->with('success', 'Tipo de prenda registrado.');
    }

    public function update(Request $request, TipoPrenda $tipoPrenda)
    {
        $validated = $request->validate([
            'grupo_talla_id' => ['required', 'integer', 'exists:grupos_talla,id'],
            'nombre'         => ['required', 'string', 'max:255', Rule::unique('tipos_prenda', 'nombre')->ignore($tipoPrenda->id)],
        ]);

        $tipoPrenda->update($validated);
        return redirect()->route('admin.tipos-prenda.index')->with('success', 'Tipo de prenda actualizado.');
    }

    public function destroy(TipoPrenda $tipoPrenda)
    {
        try {
            $tipoPrenda->delete();
            return redirect()->route('admin.tipos-prenda.index')->with('success', 'Tipo de prenda eliminado.');
        } catch (QueryException $e) {
            return redirect()->route('admin.tipos-prenda.index')->with('error', 'No se puede eliminar: hay prendas de este tipo.');
        }
    }
}