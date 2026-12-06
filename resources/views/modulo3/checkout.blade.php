@extends('layouts.master')

@section('title', 'Finalizar compra | Lorenas Boutique')

@section('contenido')
    <section class="mt-0 overflow-lg-hidden vh-lg-100">
        <div class="container">
            <div class="row g-0 vh-lg-100">

                {{-- Columna izquierda: envío y pago --}}
                <div class="col-12 col-lg-7 pt-5 pt-lg-10">
                    <div class="pe-lg-5">
                        <nav class="d-none d-md-block">
                            <ul class="list-unstyled d-flex justify-content-start mt-2 align-items-center fw-bolder small">
                                <li class="me-4"><a class="nav-link-checkout" href="{{ route('cart') }}">Tu Carrito</a></li>
                                <li class="me-4"><a class="nav-link-checkout active" href="{{ route('checkout') }}">Finalizar compra</a></li>
                            </ul>
                        </nav>

                        <form id="formCheckout" class="mt-4" novalidate>
                            @csrf

                            <div id="erroresCheckout" class="alert alert-danger d-none"><ul class="mb-0"></ul></div>

                            <h3 class="fs-5 fw-bolder mb-3 border-bottom pb-4">Datos de envío</h3>
                            <p class="small text-muted">
                                Compra a nombre de {{ auth()->user()->nombre }} ({{ auth()->user()->correo }})
                            </p>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="departamento" class="form-label">Departamento</label>
                                        <select class="form-select" id="departamento" name="departamento" required>
                                            <option value="">Selecciona...</option>
                                            @foreach (['Atlántida', 'Choluteca', 'Colón', 'Comayagua', 'Copán', 'Cortés', 'El Paraíso', 'Francisco Morazán', 'Gracias a Dios', 'Intibucá', 'Islas de la Bahía', 'La Paz', 'Lempira', 'Ocotepeque', 'Olancho', 'Santa Bárbara', 'Valle', 'Yoro'] as $depto)
                                                <option value="{{ $depto }}">{{ $depto }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="ciudad" class="form-label">Ciudad</label>
                                        <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="100" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="direccion" class="form-label">Dirección de entrega</label>
                                        <input type="text" class="form-control" id="direccion" name="direccion" maxlength="255"
                                               placeholder="Colonia, calle, número de casa" required>
                                    </div>
                                </div>
                            </div>

                            <h3 class="fs-5 fw-bolder mt-5 mb-3 border-bottom pb-4">Pago</h3>
                            <p class="small text-muted">Pasarela simulada: los datos de la tarjeta no se guardan.</p>

                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="tarjeta_titular" class="form-label">Nombre en la tarjeta</label>
                                        <input type="text" class="form-control" id="tarjeta_titular" name="tarjeta_titular" maxlength="100" required>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="tarjeta_numero" class="form-label">Número de tarjeta</label>
                                        <input type="text" class="form-control" id="tarjeta_numero" name="tarjeta_numero"
                                               inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" required>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="tarjeta_vence" class="form-label">Vencimiento</label>
                                        <input type="text" class="form-control" id="tarjeta_vence" name="tarjeta_vence"
                                               maxlength="5" placeholder="MM/AA" required>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="form-group">
                                        <label for="tarjeta_cvv" class="form-label">CVV</label>
                                        <input type="text" class="form-control" id="tarjeta_cvv" name="tarjeta_cvv"
                                               inputmode="numeric" maxlength="4" required>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 mt-4 pb-5 border-top d-flex justify-content-between align-items-center">
                                <a href="{{ route('cart') }}" class="btn btn-outline-dark">Volver al carrito</a>
                                <button type="submit" class="btn btn-dark" id="btnPagar">
                                    Pagar L. {{ number_format($total, 2) }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Columna derecha: resumen del pedido --}}
                <div class="col-12 col-lg-5 bg-light pt-lg-10 aside-checkout pb-5 pb-lg-0 my-5 my-lg-0">
                    <div class="p-4 py-lg-0 pe-lg-0 ps-lg-5">
                        <div class="pb-3">
                            @foreach ($items as $item)
                                @php
                                    $prenda = $item->prenda;
                                    $imagenUrl = $prenda->imagen
                                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($prenda->imagen)
                                        : null;
                                @endphp
                                <div class="row mx-0 py-4 g-0 border-bottom">
                                    <div class="col-2 position-relative">
                                        <picture class="d-block border bg-light">
                                            @if ($imagenUrl)
                                                <img class="img-fluid w-100" src="{{ $imagenUrl }}" alt="{{ $prenda->nombre }}"
                                                     style="aspect-ratio: 4 / 5; object-fit: cover;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center" style="aspect-ratio: 4 / 5;">
                                                    <i class="ri-t-shirt-line text-secondary ri-2x"></i>
                                                </div>
                                            @endif
                                        </picture>
                                    </div>
                                    <div class="col-9 offset-1">
                                        <h6 class="mb-2">{{ $prenda->nombre }}</h6>
                                        <span class="d-block text-muted fw-bolder text-uppercase fs-9">
                                            Talla: {{ $prenda->talla?->nombre ?? 'Única' }} / Cant: 1
                                        </span>
                                        <small class="text-warning d-block mt-1">
                                            <i class="ri-time-line me-1"></i>
                                            Reservado hasta {{ \Carbon\Carbon::parse($item->bloqueada_hasta)->format('h:i A') }}
                                        </small>
                                        <p class="fw-bolder text-end text-muted m-0">L. {{ number_format((float) $prenda->precio, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="py-4 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="m-0 fw-bolder fs-6">Subtotal</p>
                                <p class="m-0 fs-6 fw-bolder">L. {{ number_format($subtotal, 2) }}</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="m-0 fw-bolder fs-6">ISV 15%</p>
                                <p class="m-0 fs-6 fw-bolder">L. {{ number_format($isv, 2) }}</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="m-0 fw-bolder fs-6">Flete nacional</p>
                                <p class="m-0 fs-6 fw-bolder">L. {{ number_format($flete, 2) }}</p>
                            </div>
                        </div>

                        <div class="py-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="m-0 fw-bold fs-5">Total</p>
                                    <span class="text-muted small">Facturación fiscal SAR incluida</span>
                                </div>
                                <p class="m-0 fs-5 fw-bold">L. {{ number_format($total, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        const form = document.getElementById('formCheckout');
        const btnPagar = document.getElementById('btnPagar');
        const cajaErrores = document.getElementById('erroresCheckout');
        const textoBoton = btnPagar.textContent;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();   // evita el envío normal que recarga la página
            btnPagar.disabled = true;
            btnPagar.textContent = 'Procesando...';
            cajaErrores.classList.add('d-none');

            try {
                const res = await fetch("{{ url('/checkout') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify(Object.fromEntries(new FormData(form)))
                });
                const data = await res.json();

                if (res.ok) {
                    window.location.href = data.redirect;   // lleva a la factura
                    return;
                }

                const mensajes = res.status === 422
                    ? Object.values(data.errors).flat()
                    : [data.message || 'No se pudo completar la compra.'];

                const lista = cajaErrores.querySelector('ul');
                lista.innerHTML = '';
                mensajes.forEach(m => {
                    const li = document.createElement('li');
                    li.textContent = m;
                    lista.appendChild(li);
                });
                cajaErrores.classList.remove('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (err) {
                const lista = cajaErrores.querySelector('ul');
                lista.innerHTML = '<li>No se pudo conectar con el servidor.</li>';
                cajaErrores.classList.remove('d-none');
            } finally {
                btnPagar.disabled = false;
                btnPagar.textContent = textoBoton;
            }
        });
    </script>
@endsection