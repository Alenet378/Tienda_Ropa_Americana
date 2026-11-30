<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prenda;
use App\Models\EstadoPrenda;

class PrendaController extends Controller
{
    public function index()
    {
        $prenda = Prenda::latest()->paginate(10);
        return view('prenda.index', compact('prenda'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('prenda.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    
    public function store(Request $request){

        $datos = $request->validate([
            'fardo_id' => 'nullable|integer',
            'drop_id' => 'nullable|integer',
            'marca_id' => 'nullable|integer',
            'tipo_prenda_id' => 'nullable|integer',
            'talla_id' => 'nullable|integer',
            'condicion_id' => 'nullable|integer',
            'estado_id' => 'nullable|integer',
            'sku' => 'nullable|string|max:255',
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'precio' => 'nullable|numeric',
            'fecha_ingreso' => 'nullable|date',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Revisa si la prenda trae imagen para guardar su ruta
        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')
                ->store('prendas', 'public');
        }

        Prenda::create($datos);

        return redirect()->route('prenda.index')
            ->with('success', 'Prenda registrada exitosamente en el inventario');
    }


    /**
     * Display the specified resource.
     */
    public function show(Prenda $prenda)
    {
        return redirect()->route('prenda.edit', $prenda);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prenda $prenda)
    {
        return view('prenda.edit', compact('prenda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prenda $prenda){

        $datos = $request->validate([
            'fardo_id' => 'nullable|integer',
            'drop_id' => 'nullable|integer',
            'marca_id' => 'nullable|integer',
            'tipo_prenda_id' => 'nullable|integer',
            'talla_id' => 'nullable|integer',
            'condicion_id' => 'nullable|integer',
            'estado_id' => 'nullable|integer',
            'sku' => 'nullable|string|max:255',
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'precio' => 'nullable|numeric',
            'fecha_ingreso' => 'nullable|date',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Comprueba si hay nueva imagen
        if ($request->hasFile('imagen')) {

            if ($prenda->imagen) {
                \Illuminate\Support\Facades\Storage::disk('public')
                    ->delete($prenda->imagen);
            }

            $datos['imagen'] = $request->file('imagen')
                ->store('prendas', 'public');
        }
        $prenda->update($datos);

        return redirect()->route('prenda.index')
            ->with('success', 'Prenda actualizada correctamente en el inventario');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prenda $prenda)
    {
        $prenda->delete();
        return redirect()->route('prenda.index')->with('success', '¡Cliente eliminado del inventario!');

    }

    
public function buscar(Request $request)
{
    // Validación
    $request->validate([
        'buscar' => 'required|string|max:100',
    ]);

    $termino = trim($request->input('buscar'));

    $prendas = Prenda::with(['marca', 'tipoPrenda', 'estado'])
        ->whereHas('estado', function ($query) {
            $query->where('nombre', 'Disponible');
        })
        ->where(function ($query) use ($termino) {

            // Buscar por nombre, descripción, marca o categoría
            $query->whereRaw(
                "nombre COLLATE utf8mb4_general_ci LIKE ?",
                ["%{$termino}%"]
            )
            ->orWhereRaw(
                "descripcion COLLATE utf8mb4_general_ci LIKE ?",
                ["%{$termino}%"]
            )
            ->orWhereHas('marca', function ($marca) use ($termino) {
                $marca->whereRaw(
                    "nombre COLLATE utf8mb4_general_ci LIKE ?",
                    ["%{$termino}%"]
                );
            })
            ->orWhereHas('tipoPrenda', function ($tipo) use ($termino) {
                $tipo->whereRaw(
                    "nombre COLLATE utf8mb4_general_ci LIKE ?",
                    ["%{$termino}%"]
                );
            });
        })
        ->get();

    // Agregar la URL pública de cada imagen
    $prendas->transform(function ($prenda) {
        $prenda->imagen_url = $prenda->imagen
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($prenda->imagen)
            : null;

        return $prenda;
    });

    return response()->json($prendas);
}

}
