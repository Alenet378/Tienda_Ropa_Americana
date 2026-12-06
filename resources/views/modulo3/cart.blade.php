@extends('layouts.master')

@section('title', 'Mi Carrito | Lorenas Boutique')

@section('contenido')
    <!-- Main Section-->
    <section class="mt-0 overflow-lg-hidden vh-lg-100">
        <div class="container">
            <div class="row g-0 vh-lg-100">
                <div class="col-12 col-lg-7 pt-5 pt-lg-10">
                    <div class="pe-lg-5">
                        <!-- Breadcrumb / Navegación -->
                        <nav class="d-none d-md-block">
                            <ul class="list-unstyled d-flex justify-content-start mt-2 align-items-center fw-bolder small">
                                <li class="me-4">
                                    <a class="nav-link-checkout active" href="{{ route('cart') }}">Tu Carrito</a>
                                </li>
                                <li class="me-4">
                                    <a class="nav-link-checkout" href="{{ route('prendas.catalogo') }}">Seguir comprando</a>
                                </li>
                            </ul>
                        </nav>

                        <div class="mt-4">
                            <h3 class="fs-5 fw-bolder mb-0 border-bottom pb-4">
                                Tu Carrito (<span id="cartPageCantidad">{{ $items->count() }}</span>)
                            </h3>

                            <div id="cartPageLista">
                                @forelse ($items as $item)
                                    @php
                                        $prenda = $item->prenda;
                                        $imagenUrl = $prenda?->imagen
                                            ? \Illuminate\Support\Facades\Storage::disk('public')->url($prenda->imagen)
                                            : null;
                                    @endphp

                                    <div class="row mx-0 py-4 g-0 border-bottom cart-page-item"
                                         data-item-id="{{ $item->id }}"
                                         data-prenda-id="{{ $prenda?->id }}">
                                        <div class="col-2 position-relative">
                                            <picture class="d-block border bg-light">
                                                @if ($imagenUrl)
                                                    <img class="img-fluid w-100"
                                                         src="{{ $imagenUrl }}"
                                                         alt="{{ $prenda->nombre }}"
                                                         style="aspect-ratio: 4 / 5; object-fit: cover;">
                                                @else
                                                    <div class="d-flex align-items-center justify-content-center"
                                                         style="aspect-ratio: 4 / 5;">
                                                        <i class="ri-t-shirt-line text-secondary ri-2x"></i>
                                                    </div>
                                                @endif
                                            </picture>
                                        </div>

                                        <div class="col-9 offset-1">
                                            <div>
                                                <h6 class="justify-content-between d-flex align-items-start mb-2">
                                                    <a href="{{ $prenda ? route('prendas.detalle', ['prenda' => $prenda->id]) : '#' }}"
                                                       class="text-decoration-none text-dark">
                                                        {{ $prenda->nombre ?? 'Prenda' }}
                                                    </a>
                                                    <button type="button"
                                                            class="btn btn-sm btn-link text-danger p-0 ms-3 btn-eliminar-item"
                                                            data-item-id="{{ $item->id }}"
                                                            aria-label="Quitar prenda">
                                                        <i class="ri-close-line ri-lg"></i>
                                                    </button>
                                                </h6>

                                                <span class="d-block text-muted fw-bolder text-uppercase fs-9">
                                                    Talla: {{ $prenda?->talla?->nombre ?? 'Única' }} / Cant: 1
                                                </span>
                                                <small class="text-warning d-block mt-1">
                                                    <i class="ri-time-line me-1"></i>
                                                    Reservado hasta {{ \Carbon\Carbon::parse($item->bloqueada_hasta)->format('h:i A') }}
                                                </small>
                                            </div>

                                            <p class="fw-bolder text-end text-muted m-0">
                                                L. {{ number_format((float) ($prenda?->precio ?? 0), 2) }}
                                            </p>
                                        </div>
                                    </div>
                                @empty
                                    <div class="py-5 text-center" id="cartPageVacio">
                                        <p class="text-muted mb-3">Tu carrito está vacío o tus reservas han expirado.</p>
                                        <a href="{{ route('prendas.catalogo') }}" class="btn btn-dark">
                                            Explorar catálogo
                                        </a>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-5 bg-light pt-lg-10 aside-checkout pb-5 pb-lg-0 my-5 my-lg-0">
                    <div class="p-4 py-lg-0 pe-lg-0 ps-lg-5">
                        <div class="pb-4 border-bottom">
                            <div class="d-flex flex-column flex-md-row justify-content-md-between mb-4 mb-md-2">
                                <div>
                                    <p class="m-0 fw-bold fs-5">Total</p>
                                    <span class="text-muted small">Prendas únicas reservadas por 15 minutos</span>
                                </div>
                                <p class="m-0 fs-5 fw-bold" id="cartPageTotal">
                                    L. {{ number_format($total, 2) }}
                                </p>
                            </div>
                        </div>

                        <div class="py-4">
                            @if ($items->isNotEmpty())
                                <a href="./checkout.html" id="btnProcederCompra" class="btn btn-dark w-100 text-center" role="button">
                                    Proceder a comprar
                                </a>
                            @else
                                <a href="{{ route('prendas.catalogo') }}" class="btn btn-outline-dark w-100 text-center" role="button">
                                    Ir al catálogo
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('click', (event) => {
            const btn = event.target.closest('.btn-eliminar-item');
            if (!btn) return;

            const itemId = btn.dataset.itemId;
            const filaCart = document.querySelector(`.cart-page-item[data-item-id="${itemId}"]`);
            if (filaCart) {
                filaCart.style.opacity = '0.5';
            }
        });
    </script>
@endsection