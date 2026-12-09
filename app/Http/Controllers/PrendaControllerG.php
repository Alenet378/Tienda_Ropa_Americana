<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prenda;
use App\Models\EstadoPrenda;
use App\Models\Marca;
use App\Models\TipoPrenda;
use App\Models\Talla;
use App\Models\Condicion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PrendaControllerG extends Controller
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
    $request->validate([
        'buscar' => 'required|string|max:100',
    ]);

    $termino = trim($request->input('buscar'));
    $clienteId = Auth::user()?->cliente?->id;

    $prendas = Prenda::with([
        'marca',
        'tipoPrenda',
        'estado',
        'carritoItem' => function ($query) {
            $query->where('bloqueada_hasta', '>', now())->with('carrito');
        },
    ])
        ->whereHas('estado', function ($query) {
            $query->where('nombre', 'Disponible');
        })
        ->where(function ($query) use ($termino) {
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

    $prendas->transform(function ($prenda) use ($clienteId) {
        $prenda->imagen_url = $prenda->imagen
            ? Storage::disk('public')->url($prenda->imagen)
            : null;

        $reserva = $prenda->carritoItem;
        $prenda->reservada = $reserva !== null;
        $prenda->reservada_por_mi = $reserva !== null
            && (int) $reserva->carrito?->cliente_id === (int) $clienteId;

        return $prenda;
    });

    return response()->json($prendas);
}

// Funcion para mostrar el catalogo de prendas
public function catalogo()
{
    $marcas = Marca::orderBy('nombre')->get();
    $categorias = TipoPrenda::orderBy('nombre')->get();
    $tallas = Talla::orderBy('nombre')->get();
    $condiciones = Condicion::orderBy('nombre')->get();

    return view('modulo2.catalogo', compact(
        'marcas',
        'categorias',
        'tallas',
        'condiciones'
    ));
}

// Funcion para los filtros
public function filtrarCatalogo(Request $request)
{
    $request->validate([
        'buscar' => 'nullable|string|max:100',
        'categoria' => 'nullable|integer',
        'marca' => 'nullable|integer',
        'talla' => 'nullable|integer',
        'condicion' => 'nullable|integer',
    ]);

    $clienteId = Auth::user()?->cliente?->id;

    $consulta = Prenda::with([
        'marca',
        'tipoPrenda',
        'talla',
        'condicion',
        'estado',
        'carritoItem' => function ($query) {
            $query->where('bloqueada_hasta', '>', now())->with('carrito');
        },
    ])->whereHas('estado', function ($query) {
        $query->where('nombre', 'Disponible');
    });

    if ($request->filled('buscar')) {
        $termino = trim($request->buscar);

        $consulta->where(function ($query) use ($termino) {
            $query->where('nombre', 'LIKE', "%{$termino}%")
                ->orWhere('descripcion', 'LIKE', "%{$termino}%");
        });
    }

    foreach ([
        'categoria' => 'tipo_prenda_id',
        'marca' => 'marca_id',
        'talla' => 'talla_id',
        'condicion' => 'condicion_id',
    ] as $filtro => $columna) {
        if ($request->filled($filtro)) {
            $consulta->where($columna, $request->$filtro);
        }
    }

    $prendas = $consulta->get();

    $prendas->transform(function ($prenda) use ($clienteId) {
        $prenda->imagen_url = $prenda->imagen
            ? Storage::disk('public')->url($prenda->imagen)
            : null;

        $reserva = $prenda->carritoItem;
        $prenda->reservada = $reserva !== null;
        $prenda->reservada_por_mi = $reserva !== null
            && (int) $reserva->carrito?->cliente_id === (int) $clienteId;

        return $prenda;
    });

    return response()->json($prendas);
}


// Mostrar prendas nuevas en home
public function home()
{
    $clienteId = Auth::user()?->cliente?->id;

    $prendas = Prenda::with([
        'marca',
        'tipoPrenda',
        'talla',
        'condicion',
        'estado',
        'carritoItem' => function ($query) {
            $query->where('bloqueada_hasta', '>', now())->with('carrito');
        },
    ])
    ->whereHas('estado', function ($query) {
        $query->where('nombre', 'Disponible');
    })
    ->orderByDesc('fecha_ingreso')
    ->take(4)
    ->get();

    $prendas->transform(function ($prenda) use ($clienteId) {
        $prenda->imagen_url = $prenda->imagen
            ? Storage::disk('public')->url($prenda->imagen)
            : null;

        $reserva = $prenda->carritoItem;
        $prenda->reservada = $reserva !== null;
        $prenda->reservada_por_mi = $reserva !== null
            && (int) $reserva->carrito?->cliente_id === (int) $clienteId;

        return $prenda;
    });

    return view('modulo2.home', [
        'prendas' => $prendas,
        'buscar' => request('buscar')
    ]);
}

// Funcion para listar prendas en la pagina detalles

public function detalle(Prenda $prenda)
{
    $clienteId = Auth::user()?->cliente?->id;

    $prenda->load([
        'marca',
        'tipoPrenda',
        'talla',
        'condicion',
        'estado',
        'carritoItem' => function ($query) {
            $query->where('bloqueada_hasta', '>', now())->with('carrito');
        },
    ]);

    abort_unless(
        $prenda->estado &&
        $prenda->estado->nombre === 'Disponible',
        404
    );

    $prenda->imagen_url = $prenda->imagen
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($prenda->imagen)
        : null;

    $reservaPrincipal = $prenda->carritoItem;
    $prenda->reservada = $reservaPrincipal !== null;
    $prenda->reservada_por_mi = $reservaPrincipal !== null
        && (int) $reservaPrincipal->carrito?->cliente_id === (int) $clienteId;

    $relacionadas = Prenda::with([
        'marca',
        'tipoPrenda',
        'talla',
        'condicion',
        'estado',
        'carritoItem' => function ($query) {
            $query->where('bloqueada_hasta', '>', now())->with('carrito');
        },
    ])
        ->where('tipo_prenda_id', $prenda->tipo_prenda_id)
        ->where('id', '!=', $prenda->id)
        ->whereHas('estado', function ($query) {
            $query->where('nombre', 'Disponible');
        })
        ->latest('fecha_ingreso')
        ->get();

    $relacionadas->transform(function ($item) use ($clienteId) {
        $item->imagen_url = $item->imagen
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->imagen)
            : null;

        $reserva = $item->carritoItem;
        $item->reservada = $reserva !== null;
        $item->reservada_por_mi = $reserva !== null
            && (int) $reserva->carrito?->cliente_id === (int) $clienteId;

        return $item;
    });

    return view('modulo2.detalle', compact(
        'prenda',
        'relacionadas'
    ));
}
}
