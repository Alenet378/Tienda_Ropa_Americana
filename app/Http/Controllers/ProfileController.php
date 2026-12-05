<?php

namespace App\Http\Controllers;

use App\Models\MedidaCliente;
use App\Models\Orden;
use App\Models\Prenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $usuario = Auth::user()->load(['rol', 'cliente.medidas']);
        $ordenes = collect();
        $recomendaciones = collect();

        if ($usuario->cliente) {
            // 1. Historial de compras y seguimiento de envíos
            $ordenes = Orden::with(['items.prenda.marca', 'factura'])
                ->where('cliente_id', $usuario->cliente->id)
                ->latest()
                ->get();

            // 2. Sugerencia de prendas afines según medidas corporales (± 4 cm)
            $medidas = $usuario->cliente->medidas;

            if ($medidas && ($medidas->hombro || $medidas->pecho || $medidas->cintura || $medidas->largo)) {
                $tolerancia = 4; // cm de margen

                $recomendaciones = Prenda::with(['marca', 'talla', 'condicion', 'medidas'])
                    ->whereHas('estado', function ($q) {
                        $q->where('nombre', 'Disponible');
                    })
                    ->whereHas('medidas', function ($q) use ($medidas, $tolerancia) {
                        foreach (['hombro', 'pecho', 'cintura', 'largo'] as $campo) {
                            if (!is_null($medidas->$campo)) {
                                $min = max(0, $medidas->$campo - $tolerancia);
                                $max = $medidas->$campo + $tolerancia;
                                $q->whereBetween($campo, [$min, $max]);
                            }
                        }
                    })
                    ->latest('fecha_ingreso')
                    ->take(4)
                    ->get();
            }
        }

        return view('profile', compact('usuario', 'ordenes', 'recomendaciones'));
    }

    public function update(Request $request)
    {
        $usuario = Auth::user()->load('cliente.medidas');
        $cliente = $usuario->cliente;

        // Reglas base de la tabla usuarios
        $rules = [
            'nombre'   => ['required', 'string', 'max:255'],
            'correo'   => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', 'correo')->ignore($usuario->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        // Si el usuario tiene perfil de cliente, validamos también clientes y medidas
        if ($cliente) {
            $rules = array_merge($rules, [
                'dni'      => [
                    'required',
                    'digits:13',
                    Rule::unique('clientes', 'dni')->ignore($cliente->id),
                ],
                'telefono' => ['required', 'digits:8'],
                'rtn'      => [
                    'nullable',
                    'digits:14',
                    Rule::unique('clientes', 'rtn')->ignore($cliente->id),
                ],
                'hombro'   => ['nullable', 'numeric', 'min:1', 'max:300'],
                'pecho'    => ['nullable', 'numeric', 'min:1', 'max:300'],
                'cintura'  => ['nullable', 'numeric', 'min:1', 'max:300'],
                'largo'    => ['nullable', 'numeric', 'min:1', 'max:300'],
            ]);
        }

        $validated = $request->validate($rules, [
            'dni.digits'      => 'El DNI debe contener exactamente 13 dígitos sin guiones.',
            'dni.unique'      => 'Este DNI ya pertenece a otra cuenta.',
            'telefono.digits' => 'El teléfono debe contener exactamente 8 dígitos sin guiones.',
            'rtn.digits'      => 'El RTN debe contener exactamente 14 dígitos sin guiones.',
            'rtn.unique'      => 'Este RTN ya pertenece a otra cuenta.',
        ]);

        DB::transaction(function () use ($usuario, $cliente, $validated) {
            // 1. Actualizar datos de cuenta
            $datosUsuario = [
                'nombre' => $validated['nombre'],
                'correo' => $validated['correo'],
            ];

            // Solo actualiza la contraseña si escribió una nueva
            if (filled($validated['password'] ?? null)) {
                $datosUsuario['password'] = $validated['password'];
            }

            $usuario->update($datosUsuario);

            // 2. Actualizar datos de cliente y medidas (si aplica)
            if ($cliente) {
                $cliente->update([
                    'dni'      => $validated['dni'],
                    'telefono' => $validated['telefono'],
                    'rtn'      => $validated['rtn'] ?: null,
                ]);

                $tieneMedidas = filled($validated['hombro'] ?? null)
                    || filled($validated['pecho'] ?? null)
                    || filled($validated['cintura'] ?? null)
                    || filled($validated['largo'] ?? null);

                // Crea la ficha si ingresó medidas nuevas, o actualiza si ya existía
                if ($tieneMedidas || $cliente->medidas) {
                    MedidaCliente::updateOrCreate(
                        ['cliente_id' => $cliente->id],
                        [
                            'hombro'  => $validated['hombro'] ?? null,
                            'pecho'   => $validated['pecho'] ?? null,
                            'cintura' => $validated['cintura'] ?? null,
                            'largo'   => $validated['largo'] ?? null,
                        ]
                    );
                }
            }
        });

        return redirect()->route('profile.edit')
            ->with('status', 'Tus datos se han actualizado correctamente.');
    }
}
