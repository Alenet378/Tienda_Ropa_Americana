@extends('layouts.admin')

@section('titulo', 'Editar fardo')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Editar fardo: {{ $fardo->codigo }}</strong>
            <a href="{{ route('admin.fardos.index') }}" class="btn btn-sm btn-secondary">
                Volver al listado
            </a>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.fardos.update', $fardo) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="codigo" class="form-label">Código *</label>
                        <input type="text" name="codigo" id="codigo" maxlength="255"
                               value="{{ old('codigo', $fardo->codigo) }}"
                               class="form-control @error('codigo') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-6">
                        <label for="proveedor_id" class="form-label">Proveedor *</label>
                        <select name="proveedor_id" id="proveedor_id" class="form-select @error('proveedor_id') is-invalid @enderror" required>
                            <option value="">Selecciona un proveedor...</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" @selected(old('proveedor_id', $fardo->proveedor_id) == $proveedor->id)>
                                    {{ $proveedor->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="costo_usd" class="form-label">Costo (USD) *</label>
                        <input type="number" step="0.01" min="0" name="costo_usd" id="costo_usd"
                               value="{{ old('costo_usd', $fardo->costo_usd) }}"
                               class="form-control @error('costo_usd') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-4">
                        <label for="tipo_cambio" class="form-label">Tipo de cambio *</label>
                        <input type="number" step="0.0001" min="0.0001" name="tipo_cambio" id="tipo_cambio"
                               value="{{ old('tipo_cambio', $fardo->tipo_cambio) }}"
                               class="form-control @error('tipo_cambio') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-4">
                        <label for="costos_adicionales" class="form-label">Costos adicionales (L) *</label>
                        <input type="number" step="0.01" min="0" name="costos_adicionales" id="costos_adicionales"
                               value="{{ old('costos_adicionales', $fardo->costos_adicionales) }}"
                               class="form-control @error('costos_adicionales') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-4">
                        <label for="peso" class="form-label">Peso *</label>
                        <input type="number" step="0.01" min="0" name="peso" id="peso"
                               value="{{ old('peso', $fardo->peso) }}"
                               class="form-control @error('peso') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-4">
                        <label for="cantidad_estimada" class="form-label">Cantidad estimada</label>
                        <input type="number" min="1" name="cantidad_estimada" id="cantidad_estimada"
                               value="{{ old('cantidad_estimada', $fardo->cantidad_estimada) }}"
                               class="form-control @error('cantidad_estimada') is-invalid @enderror">
                    </div>

                    <div class="col-md-4">
                        <label for="fecha_llegada" class="form-label">Fecha de llegada *</label>
                        <input type="date" name="fecha_llegada" id="fecha_llegada"
                               value="{{ old('fecha_llegada', \Carbon\Carbon::parse($fardo->fecha_llegada)->format('Y-m-d')) }}"
                               class="form-control @error('fecha_llegada') is-invalid @enderror" required>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.fardos.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar fardo</button>
                </div>
            </form>
        </div>
    </div>
@endsection