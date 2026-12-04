<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Condicion;
use App\Models\DropSemanal;
use App\Models\EstadoPrenda;
use App\Models\Fardo;
use App\Models\Marca;
use App\Models\Prenda;
use App\Models\Talla;
use App\Models\TipoPrenda;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PrendaController extends Controller
{
    public function index()
    {
        $prendas = Prenda::with(['fardo', 'marca', 'tipoPrenda', 'talla', 'condicion', 'estado'])
            ->orderByDesc('id')
            ->get();

        return view('admin.prendas.index', compact('prendas'));
    }

    public function create()
    {
        $fardos      = Fardo::orderByDesc('id')->get();
        $drops       = DropSemanal::orderByDesc('fecha_lanzamiento')->get();
        $marcas      = Marca::orderBy('nombre')->get();
        $tiposPrenda = TipoPrenda::orderBy('nombre')->get();
        $tallas      = Talla::orderBy('orden')->orderBy('nombre')->get();
        $condiciones = Condicion::orderBy('nombre')->get();
        $estados     = EstadoPrenda::orderBy('id')->get();

        return view('admin.prendas.create', compact(
            'fardos', 'drops', 'marcas', 'tiposPrenda', 'tallas', 'condiciones', 'estados'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fardo_id'       => ['required', 'integer', 'exists:fardos,id'],
            'drop_id'        => ['nullable', 'integer', 'exists:drops_semanales,id'],
            'marca_id'       => ['required', 'integer', 'exists:marcas,id'],
            'tipo_prenda_id' => ['required', 'integer', 'exists:tipos_prenda,id'],
            'talla_id'       => ['required', 'integer', 'exists:tallas,id'],
            'condicion_id'   => ['required', 'integer', 'exists:condiciones,id'],
            'estado_id'      => ['required', 'integer', 'exists:estados_prenda,id'],
            'sku'            => ['required', 'string', 'max:30', 'unique:prendas,sku'],
            'nombre'         => ['required', 'string', 'max:255'],
            'descripcion'    => ['nullable', 'string', 'max:255'],
            'precio'         => ['required', 'numeric', 'min:0'],
            'fecha_ingreso'  => ['required', 'date'],
        ]);

        Prenda::create($validated);

        return redirect()
            ->route('admin.prendas.index')
            ->with('success', 'Prenda registrada correctamente.');
    }

    public function edit(Prenda $prenda)
    {
        $fardos      = Fardo::orderByDesc('id')->get();
        $drops       = DropSemanal::orderByDesc('fecha_lanzamiento')->get();$marcas      = Marca::orderBy('nombre')->get();
        $tiposPrenda = TipoPrenda::orderBy('nombre')->get();$tallas      = Talla::orderBy('orden')->orderBy('nombre')->get();
        $condiciones = Condicion::orderBy('nombre')->get();$estados     = EstadoPrenda::orderBy('id')->get();

        return view('admin.prendas.edit', compact(
            'prenda', 'fardos', 'drops', 'marcas', 'tiposPrenda', 'tallas', 'condiciones', 'estados'
        ));
    }

    public function update(Request $request, Prenda$prenda)
    {
        $validated =$request->validate([
            'fardo_id'       => ['required', 'integer', 'exists:fardos,id'],
            'drop_id'        => ['nullable', 'integer', 'exists:drops_semanales,id'],
            'marca_id'       => ['required', 'integer', 'exists:marcas,id'],
            'tipo_prenda_id' => ['required', 'integer', 'exists:tipos_prenda,id'],
            'talla_id'       => ['required', 'integer', 'exists:tallas,id'],
            'condicion_id'   => ['required', 'integer', 'exists:condiciones,id'],
            'estado_id'      => ['required', 'integer', 'exists:estados_prenda,id'],
            'sku'            => ['required', 'string', 'max:30', Rule::unique('prendas', 'sku')->ignore($prenda->id)],
            'nombre'         => ['required', 'string', 'max:255'],
            'descripcion'    => ['nullable', 'string', 'max:255'],
            'precio'         => ['required', 'numeric', 'min:0'],
            'fecha_ingreso'  => ['required', 'date'],
        ]);

        $prenda->update($validated);

        return redirect()
            ->route('admin.prendas.index')
            ->with('success', 'Prenda actualizada correctamente.');
    }

    public function destroy(Prenda $prenda)
    {
        try {
            $prenda->delete();

            return redirect()
                ->route('admin.prendas.index')
                ->with('success', 'Prenda eliminada correctamente.');
        } catch (QueryException $e) {
            return redirect()
                ->route('admin.prendas.index')
                ->with('error', 'No se puede eliminar la prenda porque tiene registros asociados (órdenes, facturas, costos o fotos).');
        }
    }

}