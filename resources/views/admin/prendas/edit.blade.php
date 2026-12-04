@extends('layouts.admin')

@section('titulo', 'Editar prenda')

@section('contenido')
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Editar prenda: {{ $prenda->sku }}</strong>
            <a href="{{ route('admin.prendas.index') }}" class="btn btn-sm btn-secondary">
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

            <form action="{{ route('admin.prendas.update', $prenda) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    {{-- Fardo --}}
                    <div class="col-md-6">
                        <label for="fardo_id" class="form-label">Fardo *</label>
                        <select name="fardo_id" id="fardo_id" class="form-select @error('fardo_id') is-invalid @enderror" required>
                            <option value="">Selecciona un fardo...</option>
                            @foreach ($fardos as $fardo)
                                <option value="{{ $fardo->id }}" @selected(old('fardo_id', $prenda->fardo_id) == $fardo->id)>
                                    {{ $fardo->codigo }} ({{ \Carbon\Carbon::parse($fardo->fecha_llegada)->format('Y-m-d') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Drop semanal --}}
                    <div class="col-md-6">
                        <label for="drop_id" class="form-label">Drop semanal</label>
                        <select name="drop_id" id="drop_id" class="form-select @error('drop_id') is-invalid @enderror">
                            <option value="">Ninguno / Sin drop</option>
                            @foreach ($drops as $drop)
                                <option value="{{ $drop->id }}" @selected(old('drop_id', $prenda->drop_id) == $drop->id)>
                                    {{ $drop->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- SKU --}}
                    <div class="col-md-4">
                        <label for="sku" class="form-label">SKU *</label>
                        <input type="text" name="sku" id="sku" maxlength="30"
                               value="{{ old('sku', $prenda->sku) }}"
                               class="form-control @error('sku') is-invalid @enderror" required>
                    </div>

                    {{-- Nombre --}}
                    <div class="col-md-8">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" name="nombre" id="nombre" maxlength="255"
                               value="{{ old('nombre', $prenda->nombre) }}"
                               class="form-control @error('nombre') is-invalid @enderror" required>
                    </div>

                    {{-- Tipo de prenda --}}
                    <div class="col-md-4">
                        <label for="tipo_prenda_id" class="form-label">Tipo de prenda *</label>
                        <select name="tipo_prenda_id" id="tipo_prenda_id" class="form-select @error('tipo_prenda_id') is-invalid @enderror" required>
                            <option value="">Selecciona...</option>
                            @foreach ($tiposPrenda as $tipo)
                                <option value="{{ $tipo->id }}" @selected(old('tipo_prenda_id', $prenda->tipo_prenda_id) == $tipo->id)>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Marca --}}
                    <div class="col-md-4">
                        <label for="marca_id" class="form-label">Marca *</label>
                        <select name="marca_id" id="marca_id" class="form-select @error('marca_id') is-invalid @enderror" required>
                            <option value="">Selecciona...</option>
                            @foreach ($marcas as $marca)
                                <option value="{{ $marca->id }}" @selected(old('marca_id', $prenda->marca_id) == $marca->id)>
                                    {{ $marca->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Talla --}}
                    <div class="col-md-4">
                        <label for="talla_id" class="form-label">Talla *</label>
                        <select name="talla_id" id="talla_id" class="form-select @error('talla_id') is-invalid @enderror" required>
                            <option value="">Selecciona...</option>
                            @foreach ($tallas as $talla)
                                <option value="{{ $talla->id }}" @selected(old('talla_id', $prenda->talla_id) == $talla->id)>
                                    {{ $talla->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Condición --}}
                    <div class="col-md-6">
                        <label for="condicion_id" class="form-label">Condición *</label>
                        <select name="condicion_id" id="condicion_id" class="form-select @error('condicion_id') is-invalid @enderror" required>
                            <option value="">Selecciona...</option>
                            @foreach ($condiciones as $condicion)
                                <option value="{{ $condicion->id }}" @selected(old('condicion_id', $prenda->condicion_id) == $condicion->id)>
                                    {{ $condicion->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Estado --}}
                    <div class="col-md-6">
                        <label for="estado_id" class="form-label">Estado *</label>
                        <select name="estado_id" id="estado_id" class="form-select @error('estado_id') is-invalid @enderror" required>
                            <option value="">Selecciona...</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->id }}" @selected(old('estado_id', $prenda->estado_id) == $estado->id)>
                                    {{ $estado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Precio --}}
                    <div class="col-md-6">
                        <label for="precio" class="form-label">Precio (L) *</label>
                        <input type="number" step="0.01" min="0" name="precio" id="precio"
                               value="{{ old('precio', $prenda->precio) }}"
                               class="form-control @error('precio') is-invalid @enderror" required>
                    </div>

                    {{-- Fecha ingreso --}}
                    <div class="col-md-6">
                        <label for="fecha_ingreso" class="form-label">Fecha de ingreso *</label>
                        <input type="date" name="fecha_ingreso" id="fecha_ingreso"
                               value="{{ old('fecha_ingreso', \Carbon\Carbon::parse($prenda->fecha_ingreso)->format('Y-m-d')) }}"
                               class="form-control @error('fecha_ingreso') is-invalid @enderror" required>
                    </div>

                    {{-- Descripción --}}
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="2" maxlength="255"
                                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $prenda->descripcion) }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.prendas.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar prenda</button>
                </div>
            </form>
        </div>
    </div>
@endsection