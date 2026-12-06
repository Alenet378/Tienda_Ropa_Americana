
@extends('layouts.master')

@section('contenido')

<!-- barra superior -->
<section class="bg-dark py-4">
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item breadcrumb-light">
                    <a href="{{ route('home') }}">Inicio</a>
                </li>
                <li class="breadcrumb-item breadcrumb-light">
                    <a href="{{ route('prendas.catalogo') }}">Catálogo</a>
                </li>
                <li class="breadcrumb-item breadcrumb-light">
                    {{ $prenda->tipoPrenda->nombre ?? 'Categoría' }}
                </li>
                <li class="breadcrumb-item breadcrumb-light active" aria-current="page">
                    {{ $prenda->nombre }}
                </li>
            </ol>
        </nav>
    </div>
</section>

<main class="container-fluid mt-5">

    <!-- Información principal de la prenda -->
    <section class="row g-4">

        <!-- Imagen -->
        <div class="col-12 col-lg-6" data-aos="fade-right">
            <picture class="d-block bg-light">
                @if($prenda->imagen_url)
                    <img
                        src="{{ $prenda->imagen_url }}"
                        alt="{{ $prenda->nombre }}"
                        class="img-fluid w-100"
                        style="aspect-ratio: 4 / 5; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="aspect-ratio: 4 / 5;">
                        <span class="text-muted">Sin imagen disponible</span>
                    </div>
                @endif
            </picture>
        </div>

        <!-- Información -->
        <div class="col-12 col-lg-6" data-aos="fade-in">

            <div class="mb-3">
                <small class="text-uppercase fw-bold text-muted">
                    {{ $prenda->marca->nombre ?? 'Sin marca' }}
                </small>
            </div>

            <h1 class="fs-2 fw-bold mb-2">
                {{ $prenda->nombre }}
            </h1>

            <p class="fs-3 fw-bold mb-4">
                L. {{ number_format($prenda->precio, 2) }}
            </p>

            <div class="border-top border-bottom py-4 mb-4">

                <p class="mb-2">
                    <strong>Categoría:</strong>
                    {{ $prenda->tipoPrenda->nombre ?? 'No especificada' }}
                </p>

                <p class="mb-2">
                    <strong>Talla:</strong>
                    {{ $prenda->talla->nombre ?? 'No especificada' }}
                </p>

                <p class="mb-2">
                    <strong>Condición:</strong>
                    {{ $prenda->condicion->nombre ?? 'No especificada' }}
                </p>

                <p class="mb-0">
                <strong>Disponibilidad:</strong>
                <span id="detalleDisponibilidad" class="{{ $prenda->reservada ? 'text-warning' : 'text-success' }} fw-bold">
                    {{ $prenda->reservada ? 'Reservado' : ($prenda->estado->nombre ?? 'No especificada') }}
                </span>
            </p>

            </div>

            <p class="text-muted mb-4">
                {{ $prenda->descripcion ?? 'Sin descripción disponible.' }}
            </p>

            <!-- Agregar al carrito -->
            <div id="detalleAccionCarrito" data-prenda-id="{{ $prenda->id }}">
                @auth
                    @if (Auth::user()->rol_id === \App\Models\Usuario::ROL_CLIENTE)
                        @if ($prenda->reservada)
                            <span class="badge bg-warning text-dark py-2 px-3">
                                <i class="ri-time-line me-1"></i>
                                {{ $prenda->reservada_por_mi ? 'Reservado en tu carrito' : 'Reservado' }}
                            </span>
                        @else
                            <button type="button"
                                    class="btn btn-psuedo align-self-start text-success btn-agregar-carrito"
                                    data-prenda-id="{{ $prenda->id }}">
                                <i class="ri-shopping-cart-line me-1"></i>
                                Agregar al carrito
                            </button>
                        @endif
                    @endif
                @else
                    @if ($prenda->reservada)
                        <span class="badge bg-warning text-dark py-2 px-3">
                            <i class="ri-time-line me-1"></i> Reservado
                        </span>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-psuedo align-self-start text-success">
                            <i class="ri-shopping-cart-line me-1"></i>
                            Inicia sesión para agregar
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Características -->
            <div class="row g-3 my-4">
                <div class="col-4 text-center">
                    <i class="ri-shopping-bag-line ri-2x"></i>
                    <small class="d-block mt-1">Pieza única</small>
                </div>

                <div class="col-4 text-center">
                    <i class="ri-secure-payment-line ri-2x"></i>
                    <small class="d-block mt-1">Compra segura</small>
                </div>

                <div class="col-4 text-center">
                    <i class="ri-store-2-line ri-2x"></i>
                    <small class="d-block mt-1">Lorenas Boutique</small>
                </div>
            </div>

        </div>
    </section>

    <!-- Prendas relacionadas -->
    <section class="mt-7" data-aos="fade-up">

        <h2 class="fs-4 fw-bold mb-4">
            También te puede interesar
        </h2>

        @if($relacionadas->isNotEmpty())

            <div class="position-relative">

                <div class="swiper-container"
                     data-swiper
                     data-options='{
                        "spaceBetween": 20,
                        "slidesPerView": 1,
                        "navigation": {
                            "nextEl": ".detalle-swiper-next",
                            "prevEl": ".detalle-swiper-prev"
                        },
                        "breakpoints": {
                            "600": {
                                "slidesPerView": 2
                            },
                            "1024": {
                                "slidesPerView": 3
                            },
                            "1400": {
                                "slidesPerView": 4
                            }
                        }
                     }'>

                    <div class="swiper-wrapper">

                        @foreach($relacionadas as $relacionada)

                            <div class="swiper-slide">

                                <div class="card border border-transparent position-relative overflow-hidden h-100 transparent">

                                    <div class="card-img position-relative">

                                        <div class="card-badges">
                                            @if ($relacionada->reservada)
                                                <span class="badge badge-card">
                                                    <span class="f-w-2 f-h-2 bg-warning rounded-circle d-block me-1"></span>
                                                    Reservado
                                                </span>
                                            @else
                                                <span class="badge badge-card">
                                                    <span class="f-w-2 f-h-2 bg-success rounded-circle d-block me-1"></span>
                                                    Pieza Única
                                                </span>
                                            @endif
                                        </div>

                                        <picture class="position-relative overflow-hidden d-block bg-light">

                                            @if($relacionada->imagen_url)
                                                <img
                                                    src="{{ $relacionada->imagen_url }}"
                                                    alt="{{ $relacionada->nombre }}"
                                                    class="w-100 img-fluid position-relative z-index-10"
                                                    style="aspect-ratio: 4 / 5; object-fit: cover;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center"
                                                     style="aspect-ratio: 4 / 5;">
                                                    <span class="text-muted">Sin imagen</span>
                                                </div>
                                            @endif

                                        </picture>
                                    </div>

                                    <div class="card-body px-0">

                                        <small class="text-muted d-block">
                                            {{ $relacionada->marca->nombre ?? 'Sin marca' }}
                                        </small>

                                        <a href="{{ route('prendas.detalle', ['prenda' => $relacionada->id]) }}"
                                           class="text-decoration-none d-block fw-bold">
                                            {{ $relacionada->nombre }}
                                        </a>

                                        <small class="text-muted d-block">
                                            {{ $relacionada->tipoPrenda->nombre ?? 'Sin categoría' }}
                                        </small>

                                        <p class="mt-2 mb-2 fw-bold">
                                            L. {{ number_format($relacionada->precio, 2) }}
                                        </p>

                                        <a href="{{ route('prendas.detalle', ['prenda' => $relacionada->id]) }}"
                                           class="btn btn-psuedo">
                                            Ver prenda
                                        </a>

                                    </div>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

                <!-- Flechas -->
                <div class="detalle-swiper-prev position-absolute top-50 start-0 translate-middle-y z-index-30 cursor-pointer bg-white px-3 py-4 shadow-sm">
                    <i class="ri-arrow-left-s-line ri-lg"></i>
                </div>

                <div class="detalle-swiper-next position-absolute top-50 end-0 translate-middle-y z-index-30 cursor-pointer bg-white px-3 py-4 shadow-sm">
                    <i class="ri-arrow-right-s-line ri-lg"></i>
                </div>

            </div>

        @else

            <p class="text-muted">
                No hay otras prendas disponibles de esta categoría.
            </p>

        @endif

    </section>

</main>

@endsection
