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
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PrendaController extends Controller
{
    private array $relaciones = [
        'fardo',
        'marca',
        'tipoPrenda',
        'talla',
        'condicion',
        'estado',
        'medidas',
        'costo',
    ];

    private array $camposPrenda = [
        'fardo_id',
        'drop_id',
        'marca_id',
        'tipo_prenda_id',
        'talla_id',
        'condicion_id',
        'estado_id',
        'sku',
        'nombre',
        'descripcion',
        'precio',
        'fecha_ingreso',
    ];

    private array $camposMedidas = ['hombro', 'pecho', 'cintura', 'largo'];

    public function index()
    {
        $prendas = Prenda::with($this->relaciones)->orderByDesc('id')->get();

        return view('admin.prendas.index', [
            'prendas' => $prendas,
            'fardos' => Fardo::orderByDesc('id')->get(),
            'drops' => DropSemanal::orderByDesc('fecha_lanzamiento')->get(),
            'marcas' => Marca::orderBy('nombre')->get(),
            'tiposPrenda' => TipoPrenda::orderBy('nombre')->get(),
            'tallas' => Talla::select('id', 'nombre', 'grupo_talla_id')
                ->orderBy('orden')
                ->orderBy('nombre')
                ->get(),
            'condiciones' => Condicion::orderBy('nombre')->get(),
            'estados' => EstadoPrenda::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas());
        $this->validarTalla($datos);

        $fardo = Fardo::findOrFail($datos['fardo_id']);
        $this->exigirCantidad($fardo);

        $prenda = DB::transaction(function () use ($datos, $fardo) {
            $prenda = Prenda::create(Arr::only($datos, $this->camposPrenda));
            $prenda->medidas()->create(Arr::only($datos, $this->camposMedidas));
            $prenda->costo()->create([
                'fardo_id' => $fardo->id,
                'costo' => $this->costoPorPrenda($fardo),
            ]);

            return $prenda;
        });

        return response()->json([
            'message' => 'Prenda registrada correctamente.',
            'prenda' => $prenda->load($this->relaciones),
        ], 201);
    }

    public function update(Request $request, Prenda $prenda)
    {
        $datos = $request->validate($this->reglas($prenda));
        $this->validarTalla($datos);

        $cambioFardo = (int) $datos['fardo_id'] !== (int) $prenda->fardo_id;
        $fardo = null;

        if ($cambioFardo) {
            $fardo = Fardo::findOrFail($datos['fardo_id']);
            $this->exigirCantidad($fardo);
        }

        DB::transaction(function () use ($prenda, $datos, $cambioFardo, $fardo) {
            $prenda->update(Arr::only($datos, $this->camposPrenda));
            $prenda->medidas()->updateOrCreate([], Arr::only($datos, $this->camposMedidas));

            // El costo queda congelado, salvo que la prenda cambie de fardo
            if ($cambioFardo) {
                $prenda->costo()->updateOrCreate([], [
                    'fardo_id' => $fardo->id,
                    'costo' => $this->costoPorPrenda($fardo),
                ]);
            }
        });

        return response()->json([
            'message' => 'Prenda actualizada correctamente.',
            'prenda' => $prenda->fresh($this->relaciones),
        ]);
    }

    public function destroy(Prenda $prenda)
    {
        if (
            $prenda->ordenItems()->exists()
            || $prenda->carritoItem()->exists()
            || $prenda->facturaDetalles()->exists()
        ) {
            return response()->json([
                'message' => 'No se puede eliminar: la prenda está en un carrito, una orden o una factura.',
            ], 409);
        }

        try {
            DB::transaction(function () use ($prenda) {
                $prenda->costo()->delete();
                $prenda->medidas()->delete();
                $prenda->fotos()->delete();
                $prenda->delete();
            });
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'No se puede eliminar la prenda porque tiene registros asociados.',
            ], 409);
        }

        return response()->json(['message' => 'Prenda eliminada correctamente.']);
    }

    // ---------- Apoyo ----------

    private function reglas(?Prenda $prenda = null): array
    {
        return [
            'fardo_id' => ['required', 'integer', 'exists:fardos,id'],
            'drop_id' => ['nullable', 'integer', 'exists:drops_semanales,id'],
            'marca_id' => ['required', 'integer', 'exists:marcas,id'],
            'tipo_prenda_id' => ['required', 'integer', 'exists:tipos_prenda,id'],
            'talla_id' => ['required', 'integer', 'exists:tallas,id'],
            'condicion_id' => ['required', 'integer', 'exists:condiciones,id'],
            'estado_id' => ['required', 'integer', 'exists:estados_prenda,id'],
            'sku' => [
                'required',
                'string',
                'max:30',
                Rule::unique('prendas', 'sku')->ignore($prenda?->id)
            ],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'fecha_ingreso' => ['required', 'date'],
            'hombro' => ['nullable', 'numeric', 'min:0'],
            'pecho' => ['nullable', 'numeric', 'min:0'],
            'cintura' => ['nullable', 'numeric', 'min:0'],
            'largo' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    // La talla debe pertenecer al mismo grupo que el tipo de prenda
    private function validarTalla(array $datos): void
    {
        $grupoTipo = TipoPrenda::find($datos['tipo_prenda_id'])->grupo_talla_id;
        $grupoTalla = Talla::find($datos['talla_id'])->grupo_talla_id;

        if ($grupoTipo != $grupoTalla) {
            throw ValidationException::withMessages([
                'talla_id' => 'La talla no corresponde al tipo de prenda elegido.',
            ]);
        }
    }

    private function exigirCantidad(Fardo $fardo): void
    {
        if (!$fardo->cantidad_estimada) {
            throw ValidationException::withMessages([
                'fardo_id' => 'Este fardo no tiene cantidad estimada. Edítalo antes de agregarle prendas.',
            ]);
        }
    }

    // (costo en USD x tipo de cambio + costos adicionales) / cantidad estimada
    //Falta agregar lo del API del BCH despues lo busco
    private function costoPorPrenda(Fardo $fardo): float
    {
        $total = ($fardo->costo_usd * $fardo->tipo_cambio) + $fardo->costos_adicionales;

        return round($total / $fardo->cantidad_estimada, 2);
    }
}