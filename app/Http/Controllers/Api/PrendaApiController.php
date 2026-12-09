<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prenda;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PrendaApiController extends Controller
{
    /**
     * Obtener todas las prendas con sus datos y relaciones.
     */
    public function index(): JsonResponse
    {
        $clienteId = Auth::user()?->cliente?->id;

        $prendas = Prenda::with([
            'marca',
            'tipoPrenda',
            'carritoItem' => function ($query) {
                $query->where('bloqueada_hasta', '>', now())
                    ->with('carrito');
            },
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $prendas->map(function ($prenda) use ($clienteId) {
                return $this->formatearPrenda($prenda, $clienteId);
            })->values(),
        ]);
    }

    /**
     * Obtener una prenda específica.
     */
    public function show(int $id): JsonResponse
    {
        $prenda = Prenda::with([
            'marca',
            'tipoPrenda',
            'carritoItem' => function ($query) {
                $query->where('bloqueada_hasta', '>', now())
                    ->with('carrito');
            },
        ])->find($id);

        if (!$prenda) {
            return response()->json([
                'success' => false,
                'message' => 'Prenda no encontrada.',
            ], 404);
        }

        $clienteId = Auth::user()?->cliente?->id;

        return response()->json([
            'success' => true,
            'data' => $this->formatearPrenda($prenda, $clienteId),
        ]);
    }

    /**
     * Obtener únicamente la ruta de la imagen principal.
     */
    public function imagenes(int $id): JsonResponse
    {
        $prenda = Prenda::find($id);

        if (!$prenda) {
            return response()->json([
                'success' => false,
                'message' => 'Prenda no encontrada.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'prenda_id' => $prenda->id,
            'imagen' => $prenda->imagen,
        ]);
    }

    /**
     * Formatear los datos de una prenda para la respuesta del API.
     */
    private function formatearPrenda(
        Prenda $prenda,
        ?int $clienteId
    ): array {
        $reserva = $prenda->carritoItem;

        return [
            'id' => $prenda->id,
            'fardo_id' => $prenda->fardo_id,
            'drop_id' => $prenda->drop_id,
            'marca_id' => $prenda->marca_id,
            'tipo_prenda_id' => $prenda->tipo_prenda_id,
            'talla_id' => $prenda->talla_id,
            'condicion_id' => $prenda->condicion_id,
            'estado_id' => $prenda->estado_id,
            'sku' => $prenda->sku,
            'nombre' => $prenda->nombre,
            'descripcion' => $prenda->descripcion,
            'precio' => $prenda->precio,
            'fecha_ingreso' => $prenda->fecha_ingreso,

            'imagen' => $prenda->imagen,
            'imagen_url' => $prenda->imagen
                ? Storage::disk('public')->url($prenda->imagen)
                : null,

            'marca' => $prenda->marca ? [
                'nombre' => $prenda->marca->nombre,
            ] : null,

            'tipo_prenda' => $prenda->tipoPrenda ? [
                'nombre' => $prenda->tipoPrenda->nombre,
            ] : null,
            'talla' => $prenda->talla ? [
            'nombre' => $prenda->talla->nombre,
        ] : null,

        'condicion' => $prenda->condicion ? [
            'nombre' => $prenda->condicion->nombre,
        ] : null,

            'reservada' => $reserva !== null,

            'reservada_por_mi' => $reserva !== null
                && (int) $reserva->carrito?->cliente_id === (int) $clienteId,
        ];
    }

    public function recientes(): JsonResponse
{
    $clienteId = Auth::user()?->cliente?->id;

    $prendas = Prenda::with([
        'marca',
        'tipoPrenda',
        'talla',
        'condicion',
        'carritoItem' => function ($query) {
            $query->where('bloqueada_hasta', '>', now())
                ->with('carrito');
        },
    ])
        ->whereHas('estado', function ($query) {
            $query->where('nombre', 'Disponible');
        })
        ->orderByDesc('fecha_ingreso')
        ->take(4)
        ->get();

    return response()->json([
        'success' => true,
        'data' => $prendas->map(function ($prenda) use ($clienteId) {
            return $this->formatearPrenda($prenda, $clienteId);
        })->values(),
    ]);
}
}
