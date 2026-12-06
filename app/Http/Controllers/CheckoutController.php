<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\EstadoPrenda;
use App\Models\Orden;
use App\Services\FacturaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function show()
    {
        $cliente = Auth::user()->cliente;
        abort_unless($cliente, 403);

        $items = $this->itemsVigentes($cliente);

        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }

        return view('modulo3.checkout', array_merge(
            ['items' => $items],
            $this->montos($items)
        ));
    }

    public function store(Request $request, FacturaService $facturas)
    {
        $cliente = Auth::user()->cliente;
        abort_unless($cliente, 403);

        $datos = $request->validate([
            'departamento'    => ['required', Rule::in(config('tienda.departamentos'))],
            'ciudad'          => ['required', 'string', 'max:100'],
            'direccion'       => ['required', 'string', 'max:255'],
            'tarjeta_titular' => ['required', 'string', 'max:100'],
            'tarjeta_numero'  => ['required', 'regex:/^[0-9 ]+$/'],
            'tarjeta_vence'   => ['required', 'regex:/^(0[1-9]|1[0-2])\/[0-9]{2}$/'],
            'tarjeta_cvv'     => ['required', 'digits_between:3,4'],
        ]);

        $this->simularPago($datos);

        $factura = DB::transaction(function () use ($cliente, $datos, $facturas) {
            $carrito = Carrito::where('cliente_id', $cliente->id)->first();

            // Bloquea las filas del carrito mientras se procesa el pago
            $items = $carrito
                ? $carrito->items()->lockForUpdate()->with('prenda')->get()
                : collect();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'carrito' => 'Tu carrito está vacío.',
                ]);
            }

            if ($items->contains(fn ($i) => $i->bloqueada_hasta->isPast())) {
                throw ValidationException::withMessages([
                    'carrito' => 'Una o más reservas expiraron. Revisa tu carrito.',
                ]);
            }

            $montos  = $this->montos($items);
            $vendida = EstadoPrenda::where('nombre', 'Vendida')->value('id');

            $orden = Orden::create([
                'cliente_id'   => $cliente->id,
                'estado'       => 'pagada',
                'departamento' => $datos['departamento'],
                'ciudad'       => $datos['ciudad'],
                'direccion'    => $datos['direccion'],
                'subtotal'     => $montos['subtotal'],
                'isv'          => $montos['isv'],
                'flete'        => $montos['flete'],
                'total'        => $montos['total'],
            ]);

            foreach ($items as $item) {
                $orden->items()->create([
                    'prenda_id' => $item->prenda_id,
                    'precio'    => $item->prenda->precio,   // precio congelado, sin ISV
                ]);
                $item->prenda->update(['estado_id' => $vendida]);
            }

            $carrito->items()->delete();

            return $facturas->emitir($orden);
        });

        return response()->json([
            'message'  => 'Compra realizada correctamente.',
            'redirect' => route('cliente.facturas.imprimir', $factura),
        ]);
    }

    // Solo cuenta las prendas cuyo bloqueo de 15 minutos sigue vigente
    private function itemsVigentes($cliente)
    {
        $carrito = Carrito::where('cliente_id', $cliente->id)->first();

        if (! $carrito) {
            return collect();
        }

        return $carrito->items()
            ->where('bloqueada_hasta', '>', now())
            ->with('prenda.talla')
            ->get();
    }

    private function montos($items): array
    {
        $subtotal = round($items->sum(fn ($i) => (float) $i->prenda->precio), 2);
        $isv      = round($subtotal * config('tienda.isv'), 2);
        $flete    = (float) config('tienda.flete');

        return [
            'subtotal' => $subtotal,
            'isv'      => $isv,
            'flete'    => $flete,
            'total'    => round($subtotal + $isv + $flete, 2),
        ];
    }

    // Pasarela simulada: valida los datos y nunca guarda la tarjeta
    private function simularPago(array $datos): void
    {
        $numero = preg_replace('/\D/', '', $datos['tarjeta_numero']);

        if (strlen($numero) < 13 || strlen($numero) > 19) {
            throw ValidationException::withMessages([
                'tarjeta_numero' => 'El número de tarjeta debe tener entre 13 y 19 dígitos.',
            ]);
        }

        [$mes, $anio] = explode('/', $datos['tarjeta_vence']);

        if (Carbon::create(2000 + (int) $anio, (int) $mes, 1)->endOfMonth()->isPast()) {
            throw ValidationException::withMessages([
                'tarjeta_vence' => 'La tarjeta está vencida.',
            ]);
        }

        // Tarjeta de prueba para mostrar un pago rechazado en la demostración
        if (str_ends_with($numero, '0000')) {
            throw ValidationException::withMessages([
                'pago' => 'Pago rechazado por el banco (simulación).',
            ]);
        }
    }
}