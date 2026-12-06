<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarritoItem;
use App\Models\Carrito;
use App\Models\Prenda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CarritoItemController extends Controller
{
    public function index()
    {
        $carrito = CarritoItem::latest()->paginate(10);
        return view('carritoitem.index', compact('carritoitem'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('carritoitem.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'prenda_id' => 'required|integer',
    ]);

    $usuario = Auth::user();
    $clienteId = $usuario?->cliente?->id;

    if (!$clienteId) {
        return response()->json([
            'message' => 'El usuario no tiene un perfil de cliente asociado.',
        ], 422);
    }

    $prenda = Prenda::with('estado')->findOrFail($request->prenda_id);

    if ($prenda->estado->nombre !== 'Disponible') {
        return response()->json([
            'message' => 'Esta prenda ya no está disponible.',
        ], 409);
    }

    try {
        return DB::transaction(function () use ($clienteId, $prenda) {
            $carrito = Carrito::firstOrCreate(
                ['cliente_id' => $clienteId],
                ['created_at' => now()]
            );

            CarritoItem::where('prenda_id', $prenda->id)
                ->where('bloqueada_hasta', '<=', now())
                ->delete();

            $reservaActiva = CarritoItem::where('prenda_id', $prenda->id)
                ->where('bloqueada_hasta', '>', now())
                ->lockForUpdate()
                ->first();

            if ($reservaActiva) {
                if ((int) $reservaActiva->carrito_id === (int) $carrito->id) {
                    return response()->json([
                        'message' => 'Esta prenda ya está reservada en tu carrito.',
                    ], 409);
                }

                return response()->json([
                    'message' => 'Esta prenda está reservada temporalmente por otro cliente.',
                ], 409);
            }

            $item = CarritoItem::create([
                'carrito_id'      => $carrito->id,
                'prenda_id'       => $prenda->id,
                'bloqueada_hasta' => now()->addMinutes(15),
                'created_at'      => now(),
            ]);

            $itemsActivos = $carrito->items()
                ->where('bloqueada_hasta', '>', now())
                ->with('prenda')
                ->get();

            $total = $itemsActivos->sum(fn ($i) => (float) ($i->prenda?->precio ?? 0));

            return response()->json([
                'ok'       => true,
                'item'     => $item->load('prenda'),
                'cantidad' => $itemsActivos->count(),
                'total'    => number_format($total, 2, '.', ''),
            ], 201);
        });
    } catch (QueryException $e) {
        // Código 23000 = violación de unicidad: otro cliente reservó la prenda a la vez
        if ($e->getCode() === '23000') {
            return response()->json([
                'message' => 'Esta prenda acaba de ser reservada por otro cliente.',
            ], 409);
        }

        throw $e;   // cualquier otro error de base de datos no se esconde
    }
}

    /**
     * Display the specified resource.
     */
    public function show(CarritoItem $carritoitem)
    {
        $usuario = Auth::user();
        $clienteId = $usuario?->cliente?->id;

        if (!$clienteId) {
            return response()->json([
                'items' => [],
                'cantidad' => 0,
                'total' => '0.00',
            ]);
        }

        $carrito = Carrito::where('cliente_id', $clienteId)->first();

        if (!$carrito) {
            return response()->json([
                'items' => [],
                'cantidad' => 0,
                'total' => '0.00',
            ]);
        }

        $itemsActivos = $carrito->items()
            ->where('bloqueada_hasta', '>', now())
            ->with('prenda')
            ->get();

        $total = $itemsActivos->sum(fn($i) => (float) ($i->prenda?->precio ?? 0));

        return response()->json([
            'items' => $itemsActivos,
            'cantidad' => $itemsActivos->count(),
            'total' => number_format($total, 2, '.', ''),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CarritoItem $carritoitem)
    {
        return view('carritoitem.edit', compact('carritoitem'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CarritoItem $carritoitem)
    {
        $request->validate([
            'orden_id' => 'required|integer',
            'prenda_id' => 'required|integer',
            'precio' => 'nullable|numeric',
        ]);

        $carritoitem->update($request->all());
        return redirect()->route('carritoitem.index')->with('success', '¡Carrito actualizado correctamente en el sistema!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CarritoItem $carritoItem)
    {
        $usuario = Auth::user();
        $clienteId = $usuario?->cliente?->id;

        if (!$clienteId || (int) $carritoItem->carrito?->cliente_id !== (int) $clienteId) {
            return response()->json([
                'message' => 'No autorizado para eliminar este ítem.',
            ], 403);
        }

        $carrito = $carritoItem->carrito;
        $prendaId = $carritoItem->prenda_id;
        $carritoItem->delete();

        $itemsActivos = $carrito->items()
            ->where('bloqueada_hasta', '>', now())
            ->with('prenda')
            ->get();

        $total = $itemsActivos->sum(fn($i) => (float) ($i->prenda?->precio ?? 0));

        return response()->json([
            'ok' => true,
            'prenda_id' => $prendaId,
            'items' => $itemsActivos,
            'cantidad' => $itemsActivos->count(),
            'total' => number_format($total, 2, '.', ''),
        ]);
    }
}
