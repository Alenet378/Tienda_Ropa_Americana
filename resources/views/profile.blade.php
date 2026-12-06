@extends('layouts.master')

@section('title', 'Mi Perfil | Lorenas Boutique')

@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">

            <!-- Encabezado -->
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <div>
                    <p class="title-small text-muted mb-1">CONFIGURACIÓN DE CUENTA</p>
                    <h1 class="fw-bold text-uppercase m-0 fs-2">Mi Perfil</h1>
                </div>
                <span class="badge bg-dark text-uppercase px-3 py-2">
                    @switch($usuario->rol_id)
                        @case(\App\Models\Usuario::ROL_ADMIN) Administrador @break
                        @case(\App\Models\Usuario::ROL_EMPLEADO) Empleado @break
                        @default Cliente
                    @endswitch
                </span>
            </div>

            <!-- Alerta de confirmación -->
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show rounded-0 border-0 shadow-sm mb-4" role="alert">
                    <i class="ri-checkbox-circle-line me-1 align-middle"></i> {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- SECCIÓN 1: Datos de Acceso -->
                <div class="bg-white border p-4 mb-4 shadow-sm">
                    <h5 class="fw-bold text-uppercase mb-3">Datos de Cuenta</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="profile-nombre">Nombre completo</label>
                            <input type="text"
                                   id="profile-nombre"
                                   name="nombre"
                                   value="{{ old('nombre', $usuario->nombre) }}"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="profile-correo">Correo electrónico</label>
                            <input type="email"
                                   id="profile-correo"
                                   name="correo"
                                   value="{{ old('correo', $usuario->correo) }}"
                                   class="form-control @error('correo') is-invalid @enderror"
                                   required>
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4">
                    <p class="text-muted small mb-3">
                        Deja estos campos en blanco si no deseas cambiar tu contraseña actual.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="profile-password">Nueva contraseña</label>
                            <input type="password"
                                   id="profile-password"
                                   name="password"
                                   placeholder="Mínimo 8 caracteres"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="profile-password-confirm">Confirmar nueva contraseña</label>
                            <input type="password"
                                   id="profile-password-confirm"
                                   name="password_confirmation"
                                   placeholder="Repite la nueva contraseña"
                                   class="form-control">
                        </div>
                    </div>
                </div>

                @if ($usuario->cliente)
                    <!-- SECCIÓN 2: Datos Personales y Facturación -->
                    <div class="bg-white border p-4 mb-4 shadow-sm">
                        <h5 class="fw-bold text-uppercase mb-3">Información Personal y Facturación</h5>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="profile-dni">DNI (sin guiones)</label>
                                <input type="text"
                                       id="profile-dni"
                                       name="dni"
                                       maxlength="13"
                                       value="{{ old('dni', $usuario->cliente->dni) }}"
                                       class="form-control @error('dni') is-invalid @enderror"
                                       required>
                                @error('dni')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="profile-telefono">Teléfono</label>
                                <input type="text"
                                       id="profile-telefono"
                                       name="telefono"
                                       maxlength="8"
                                       value="{{ old('telefono', $usuario->cliente->telefono) }}"
                                       class="form-control @error('telefono') is-invalid @enderror"
                                       required>
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="profile-rtn">RTN <span class="text-muted small">(Opcional)</span></label>
                                <input type="text"
                                       id="profile-rtn"
                                       name="rtn"
                                       maxlength="14"
                                       placeholder="Consumidor final"
                                       value="{{ old('rtn', $usuario->cliente->rtn) }}"
                                       class="form-control @error('rtn') is-invalid @enderror">
                                @error('rtn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: Ficha de Medidas -->
                    <div class="bg-light border p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold text-uppercase m-0">Mis Medidas Corporales</h5>
                            <span class="text-muted small">En centímetros (cm)</span>
                        </div>
                        <p class="text-muted small mb-3">
                            Mantén tus medidas actualizadas para encontrar prendas que te queden a la medida.
                        </p>

                        @php
                            $medidas = $usuario->cliente->medidas;
                        @endphp

                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <label class="form-label small fw-bold" for="profile-hombro">Hombro</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="profile-hombro"
                                       name="hombro"
                                       placeholder="cm"
                                       value="{{ old('hombro', $medidas?->hombro) }}"
                                       class="form-control @error('hombro') is-invalid @enderror">
                                @error('hombro')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label small fw-bold" for="profile-pecho">Pecho</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="profile-pecho"
                                       name="pecho"
                                       placeholder="cm"
                                       value="{{ old('pecho', $medidas?->pecho) }}"
                                       class="form-control @error('pecho') is-invalid @enderror">
                                @error('pecho')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label small fw-bold" for="profile-cintura">Cintura</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="profile-cintura"
                                       name="cintura"
                                       placeholder="cm"
                                       value="{{ old('cintura', $medidas?->cintura) }}"
                                       class="form-control @error('cintura') is-invalid @enderror">
                                @error('cintura')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label small fw-bold" for="profile-largo">Largo</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="profile-largo"
                                       name="largo"
                                       placeholder="cm"
                                       value="{{ old('largo', $medidas?->largo) }}"
                                       class="form-control @error('largo') is-invalid @enderror">
                                @error('largo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Botones de acción -->
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ url('/') }}" class="btn btn-outline-dark">
                        Volver a la tienda
                    </a>
                    <button type="submit" class="btn btn-dark px-4">
                        Guardar cambios
                    </button>
                </div>
            </form>

            @if ($usuario->cliente)
                <!-- SECCIÓN 4: Prendas Sugeridas según tus Medidas -->
                <div class="bg-white border p-4 mt-5 mb-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-uppercase m-0">Prendas Sugeridas para Ti</h5>
                            <p class="text-muted small mb-0">
                                Seleccionadas según tus medidas registradas (± 4 cm de holgura).
                            </p>
                        </div>
                        <a href="{{ route('prendas.catalogo') }}" class="btn btn-outline-dark btn-sm">
                            Ver catálogo
                        </a>
                    </div>

                    @php $tieneMedidas = $usuario->cliente->medidas && ($usuario->cliente->medidas->hombro || $usuario->cliente->medidas->pecho || $usuario->cliente->medidas->cintura || $usuario->cliente->medidas->largo); @endphp

                    @if (!$tieneMedidas)
                        <div class="alert alert-light border text-muted small mb-0">
                            Aún no has guardado tus medidas corporales arriba. Regístralas para recomendarte prendas disponibles a tu medida.
                        </div>
                    @elseif ($recomendaciones->isEmpty())
                        <div class="alert alert-light border text-muted small mb-0">
                            Por ahora no hay prendas disponibles en inventario que coincidan exactamente con tus medidas. Revisa nuestro próximo drop semanal.
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach ($recomendaciones as $prenda)
                                <div class="col-6 col-md-3">
                                    <div class="card h-100 border rounded-0">
                                        @if ($prenda->imagen)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($prenda->imagen) }}"
                                                 alt="{{ $prenda->nombre }}"
                                                 class="card-img-top rounded-0"
                                                 style="height: 170px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center text-muted small"
                                                 style="height: 170px;">
                                                Sin imagen
                                            </div>
                                        @endif

                                        <div class="card-body p-2 d-flex flex-column">
                                            <span class="text-muted small text-uppercase">
                                                {{ $prenda->marca->nombre ?? 'Sin marca' }} · Talla {{ $prenda->talla->nombre ?? 'N/A' }}
                                            </span>
                                            <h6 class="fw-bold mb-1 text-truncate" title="{{ $prenda->nombre }}">
                                                {{ $prenda->nombre }}
                                            </h6>
                                            <p class="text-muted mb-2" style="font-size: 0.75rem;">
                                                @if($prenda->medidas?->pecho) Pecho: {{ $prenda->medidas->pecho }}cm · @endif
                                                @if($prenda->medidas?->largo) Largo: {{ $prenda->medidas->largo }}cm @endif
                                            </p>
                                            <div class="mt-auto fw-bold">
                                                L {{ number_format($prenda->precio, 2) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- SECCIÓN 5: Historial de Compras y Seguimiento de Envíos -->
                <div class="bg-white border p-4 shadow-sm">
                    <h5 class="fw-bold text-uppercase mb-3">Historial de Compras y Envíos</h5>

                    @if ($ordenes->isEmpty())
                        <p class="text-muted small mb-0">
                            Todavía no has realizado ninguna compra en la tienda.
                        </p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="small text-uppercase">
                                        <th>Orden</th>
                                        <th>Fecha</th>
                                        <th>Prendas</th>
                                        <th>Destino de Envío</th>
                                        <th>Estado</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Factura</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ordenes as $orden)
                                        <tr>
                                            <td class="fw-bold">#{{ str_pad($orden->id, 5, '0', STR_PAD_LEFT) }}</td>
                                            <td class="small text-muted">
                                                {{ $orden->created_at ? $orden->created_at->format('d/m/Y') : '—' }}
                                            </td>
                                            <td class="small">
                                                @foreach ($orden->items as $item)
                                                    <div>• {{ $item->prenda->nombre ?? 'Prenda #' . $item->prenda_id }}</div>
                                                @endforeach
                                            </td>
                                            <td class="small">
                                                <div class="fw-semibold">{{ $orden->ciudad }}, {{ $orden->departamento }}</div>
                                                <div class="text-muted text-truncate" style="max-width: 200px;" title="{{ $orden->direccion }}">
                                                    {{ $orden->direccion }}
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $estadoLower = strtolower($orden->estado ?? 'pendiente');
                                                    $badgeClass = match (true) {
                                                        str_contains($estadoLower, 'entregad') => 'bg-success',
                                                        str_contains($estadoLower, 'enviad') || str_contains($estadoLower, 'camino') => 'bg-info text-dark',
                                                        str_contains($estadoLower, 'cancelad') => 'bg-danger',
                                                        default => 'bg-warning text-dark',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }} text-uppercase">
                                                    {{ $orden->estado ?? 'Pendiente' }}
                                                </span>
                                            </td>
                                            <td class="text-end fw-bold">
                                                L {{ number_format($orden->total, 2) }}
                                            </td>
                                            <td class="text-end">
                                                @if ($orden->factura)
                                                 <a href="{{ route('cliente.facturas.imprimir', $orden->factura) }}"target="_blank" class="btn btn-outline-dark btn-sm">
                                                     Ver factura
                                                    </a>
                                                @else
                                                    <span class="text-muted small">—</span>
                                                @endif
                                            </td>   
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        </div>
    </div>
</div>
@endsection