
@extends('layouts.master')

@section('title', 'Inicio | Lorenas Boutique')

@section('contenido')

    <!-- / Top banner -->
        <section class="vh-50 vh-lg-50 container-fluid rounded overflow-hidden" data-aos="fade-in">
            <!-- Swiper Info -->
            <div class="swiper-container overflow-hidden rounded h-100 bg-light" data-swiper data-options='{
              "spaceBetween": 0,
              "slidesPerView": 1,
              "effect": "fade",
              "speed": 1000,
              "loop": true,
              "parallax": true,
              "observer": true,
              "observeParents": true,
              "lazy": {
                "loadPrevNext": true
                },
                "autoplay": {
                  "delay": 5000,
                  "disableOnInteraction": false
              },
              "pagination": {
                "el": ".swiper-pagination",
                "clickable": true
                }
              }'>
              <div class="swiper-wrapper">
            
                <!-- Slide-->
                <div class="swiper-slide position-relative h-100 w-100">
                  <div class="w-100 h-100 overflow-hidden position-absolute z-index-1 top-0 start-0 end-0 bottom-0">
                    <div class="w-100 h-100 bg-img-cover bg-pos-center-center overflow-hidden" data-swiper-parallax="-100"
                      style=" will-change: transform; background-image: url('{{ asset('theme/assets/images/banners/Banner1.png') }}')">
                    </div>
                  </div>
                  <div
                    class="container position-relative z-index-10 d-flex h-100 align-items-start flex-column justify-content-center">
                    <p class="title-small text-black opacity-75 mb-0" data-swiper-parallax="-100">Todo lo que quieres</p>
                    <h2 class="display-3 tracking-wide fw-bold text-uppercase tracking-wide text-black" data-swiper-parallax="100">
                      <span class="text-outline-dark">PROXIMO DROP</span> SEMANAL</h2>
                    <div data-swiper-parallax-y="-25">
                      <a href="./category.html" class="btn btn-psuedo text-black" role="button">Nuevas prendas unicas en camino</a>
                    </div>
                    
                    <div class="countdown d-flex justify-content-center gap-3">

                        <div>
                            <h2 data-time="dias">00</h2>
                            <small>DÍAS</small>
                        </div>

                        <div>
                            <h2 data-time="horas">00</h2>
                            <small>HORAS</small>
                        </div>

                        <div>
                            <h2 data-time="minutos">00</h2>
                            <small>MIN</small>
                        </div>

                        <div>
                            <h2 data-time="segundos">00</h2>
                            <small>SEG</small>
                        </div>

                    </div>

                  </div>
                </div>
                <!-- /Slide-->

                <!-- Slide-->
                <div class="swiper-slide position-relative h-100 w-100">
                  <div class="w-100 h-100 overflow-hidden position-absolute z-index-1 top-0 start-0 end-0 bottom-0">
                    <div class="w-100 h-100 bg-img-cover bg-pos-center-center overflow-hidden" data-swiper-parallax="-100"
                      style=" will-change: transform; background-image: url('{{ asset('theme/assets/images/banners/Banner2.png') }}')">
                    </div>
                  </div>
                  <div
                    class="container position-relative z-index-10 d-flex h-100 align-items-start flex-column justify-content-center">
                    <p class="title-small text-black opacity-75 mb-0" data-swiper-parallax="-100">Te estan esperando</p>
                    <h2 class="display-3 tracking-wide fw-bold text-uppercase tracking-wide text-black" data-swiper-parallax="100">
                      <span class="text-outline-dark">PROXIMO DROP</span> SEMANAL</h2>
                    <div data-swiper-parallax-y="-25">
                      <a href="./category.html" class="btn btn-psuedo text-black" role="button">Nuevas Prendas Unicas En Camino</a>
                    </div>
                    
                    <div class="countdown d-flex justify-content-center gap-3">

                        <div>
                            <h2 data-time="dias">00</h2>
                            <small>DÍAS</small>
                        </div>

                        <div>
                            <h2 data-time="horas">00</h2>
                            <small>HORAS</small>
                        </div>

                        <div>
                            <h2 data-time="minutos">00</h2>
                            <small>MIN</small>
                        </div>

                        <div>
                            <h2 data-time="segundos">00</h2>
                            <small>SEG</small>
                        </div>

                    </div>

                  </div>
                </div>
                <!-- /Slide-->
            
            
              </div>
            
              <div class="swiper-pagination swiper-pagination-bullet-light"></div>
            
            </div>
        </section>
        <!--/ Top Banner-->

        <!-- Seccion de prendas nuevas -->
         <section class="container py-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Nuestras piezas más recientes</h2>
                <p class="text-muted">Descubre las últimas prendas disponibles en Lorenas Boutique.</p>
            </div>

            <div class="row g-4">
                @forelse($prendas as $prenda)
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card border border-transparent position-relative overflow-hidden h-100 transparent">

                            <div class="card-img position-relative">
                                <div class="card-badges">
                                    <span class="badge badge-card">
                                        <span class="f-w-2 f-h-2 bg-success rounded-circle d-block me-1"></span>
                                        Pieza Única
                                    </span>
                                </div>

                                <picture class="position-relative overflow-hidden d-block bg-light">
                                    @if($prenda->imagen_url)
                                        <img
                                            src="{{ $prenda->imagen_url }}"
                                            alt="{{ $prenda->nombre }}"
                                            class="w-100 img-fluid position-relative z-index-10"
                                            style="aspect-ratio: 4 / 5; object-fit: cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center bg-light"
                                            style="aspect-ratio: 4 / 5;">
                                            <span class="text-muted">Sin imagen</span>
                                        </div>
                                    @endif
                                </picture>
                            </div>

                            <div class="card-body px-0">
                                <small class="text-muted d-block">
                                    {{ $prenda->marca->nombre ?? 'Sin marca' }}
                                </small>

                                <span class="text-decoration-none d-block fw-bold">
                                    {{ $prenda->nombre }}
                                </span>

                                <small class="text-muted d-block">
                                    {{ $prenda->tipoPrenda->nombre ?? 'Sin categoría' }}
                                </small>

                                <small class="text-muted d-block">
                                    Talla: {{ $prenda->talla->nombre ?? 'No especificada' }}
                                </small>

                                <small class="text-muted d-block">
                                    {{ $prenda->condicion->nombre ?? 'Sin condición' }}
                                </small>

                                <p class="mt-2 mb-0 fw-bold">
                                    L. {{ number_format($prenda->precio, 2) }}
                                </p>

                                <div class="d-flex flex-column align-items-start gap-2 mt-3">
                                    <a href="{{ route('prendas.detalle', ['prenda' => $prenda->id]) }}"
                                    class="btn btn-psuedo align-self-start">
                                        Ver prenda
                                    </a>
                                    <button type="button"
                                            class="btn btn-psuedo align-self-start text-success">
                                        <i class="ri-shopping-cart-line me-1"></i>
                                        Agregar al carrito
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No hay prendas disponibles por el momento.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('prendas.catalogo') }}" class="btn btn-dark">
                    Ver todo el catálogo
                </a>
            </div>
        </section>


      <!-- Featured Brands-->
        <div class="brand-section container-fluid" data-aos="fade-in">
            <div class="bg-overlay-sides-white-to-transparent bg-white py-5 py-md-7">
                <section class="marquee marquee-hover-pause">
                    <div class="marquee-body">
                        <div class="marquee-section animation-marquee-50">
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-1.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-2.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-3.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-4.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-5.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-6.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-7.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-8.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-3 mx-lg-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-9.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                        </div>
                        <div class="marquee-section animation-marquee-50">
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-1.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-2.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-3.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-4.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-5.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-6.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-7.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-8.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                            <div class="mx-5 f-w-24">
                                <a class="d-block" href="./category.html">
                                    <picture>
                                        <img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-9.svg') }}" alt="">
                                    </picture>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!--/ Featured Brands-->


<!-- Buscador -->
<section class="container py-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Encuentra tu próximo estilo</h2>
        <p class="text-muted">Busca entre nuestras piezas únicas.</p>
    </div>

    <form id="formularioBusqueda">
        <div class="input-group input-group-lg">
            <input
                type="search" id="buscadorPrendas" name="buscar"
                class="form-control"placeholder="Buscar prendas, marcas o categorías...">

            <button class="btn btn-dark" type="submit">
                <i class="ri-search-line"></i> Buscar
            </button>
        </div>
    </form>

    <!-- Contenedor de busqueda -->
    <div id="resultadosBusqueda" class="mt-4">
    </div>
</section>




<script>
    //Actualiza el contador de drops
    function actualizarContadores() {

        const ahora = new Date();

        // Calcula el próximo viernes a las 9:00 AM
        const proximoDrop = new Date(ahora);

        let diasRestantes = (5 - ahora.getDay() + 7) % 7;

        proximoDrop.setDate(ahora.getDate() + diasRestantes);
        proximoDrop.setHours(9, 0, 0, 0);

        if (proximoDrop <= ahora) {
            proximoDrop.setDate(proximoDrop.getDate() + 7);
        }

        const diferencia = proximoDrop - ahora;

        const valores = {
            dias: Math.floor(diferencia / 86400000),
            horas: Math.floor((diferencia / 3600000) % 24),
            minutos: Math.floor((diferencia / 60000) % 60),
            segundos: Math.floor((diferencia / 1000) % 60)
        };

        // Actualizar todos los contadores en la pagina
        document.querySelectorAll('.countdown').forEach(contador => {

            Object.entries(valores).forEach(([unidad, valor]) => {

                const elemento = contador.querySelector(
                    `[data-time="${unidad}"]`
                );

                if (elemento) {
                    elemento.textContent = String(valor).padStart(2, '0');
                }

            });

        });
    }

    // Esperar a que el HTML esté disponible para empezar la cuenta
    document.addEventListener('DOMContentLoaded', () => {
        actualizarContadores();
        setInterval(actualizarContadores, 1000);
    });


    //Comportamiento del buscador
document.addEventListener('DOMContentLoaded', () => {

    // Obtiene los elementos del DOM
    const formulario = document.getElementById('formularioBusqueda');
    const buscador = document.getElementById('buscadorPrendas');
    const resultados = document.getElementById('resultadosBusqueda');
    const boton = formulario.querySelector('button[type="submit"]');
    const urlBusqueda = @json(route('prendas.buscar'));


    formulario.addEventListener('submit', async (event) => {
        event.preventDefault();

        const termino = buscador.value.trim();
        if (!termino) {
            resultados.textContent = 'Describe tu prenda';
            buscador.focus();
            return;
        }

        try {
            boton.disabled = true;
            resultados.textContent = 'Buscando prendas...';
            const parametros = new URLSearchParams({
                buscar: termino
            });

            const respuesta = await fetch(
                `${urlBusqueda}?${parametros.toString()}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const datos = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(
                    datos.message || 'No se pudo realizar la búsqueda.'
                );
            }

            if (!Array.isArray(datos)) {
                throw new Error('La respuesta del servidor no es válida.');
            }

            console.table(datos);
            mostrarPrendas(datos, resultados);

        
        } catch (error) {

            console.error('Error en la búsqueda:', error);
            resultados.textContent = error.message;

        } finally {

            boton.disabled = false;
        }
    });
});


function mostrarPrendas(prendas, resultados) {

    // Limpiar resultados anteriores
    resultados.replaceChildren();

    // Comprobar si existen prendas
    if (prendas.length === 0) {
        resultados.textContent =
            'No se encontraron prendas disponibles.';
        return;
    }

    const encabezado = document.createElement('h4');
    encabezado.className = 'fw-bold mb-4';
    encabezado.textContent = `Prendas encontradas: ${prendas.length}`;

    // Contenedor en malla
    const fila = document.createElement('div');
    fila.className = 'row g-4';

    prendas.forEach((prenda) => {

        const columna = document.createElement('div');
        columna.className = 'col-12 col-sm-6 col-lg-3';

        const contenido = document.createElement('div');
        contenido.className = 'h-100';

        // Imagen
        const imagen = document.createElement('picture');
        imagen.className = 'd-block mb-3 img-clip-shape-one';

        if (prenda.imagen_url) {

            const fotografia = document.createElement('img');
            fotografia.src = prenda.imagen_url;
            fotografia.alt = prenda.nombre;
            fotografia.className = 'img-fluid w-100';
            fotografia.style.aspectRatio = '4 / 5';
            fotografia.style.objectFit = 'cover';

            imagen.appendChild(fotografia);

        } else {

            // Imagen temporal si la prenda no tiene fotografía
            const espacioImagen = document.createElement('div');
            espacioImagen.className =
                'bg-light d-flex align-items-center justify-content-center';

            espacioImagen.style.aspectRatio = '4 / 5';

            const icono = document.createElement('i');
            icono.className = 'ri-t-shirt-line text-secondary';
            icono.style.fontSize = '3rem';

            espacioImagen.appendChild(icono);
            imagen.appendChild(espacioImagen);
        }

        const marca = document.createElement('p');
        marca.className = 'title-small mb-2 text-muted';
        marca.textContent = prenda.marca?.nombre ?? 'Sin marca';

        const nombre = document.createElement('h4');
        nombre.className = 'lead fw-bold';
        nombre.textContent = prenda.nombre;

        const categoria = document.createElement('p');
        categoria.className = 'text-muted mb-2';
        categoria.textContent = prenda.tipo_prenda?.nombre ?? 'Sin categoría';

        const descripcion = document.createElement('p');
        descripcion.className = 'small text-muted mb-2';
        descripcion.textContent = prenda.descripcion ?? 'Sin descripción';

        const precio = document.createElement('h5');
        precio.className = 'fw-bold mb-3';
        precio.textContent = `L. ${prenda.precio}`;

        const urlDetalle = @json(route('prendas.detalle', ['prenda' => '__ID__']));
        const botones = document.createElement('div');
        botones.innerHTML = `
            <div class="d-flex flex-column align-items-start gap-2 mt-3">

                <a href="${urlDetalle.replace('__ID__', encodeURIComponent(prenda.id))}"
                class="btn btn-psuedo align-self-start">
                    Ver prenda
                </a>

                <button type="button" class="btn btn-psuedo align-self-start text-success">
                    <i class="ri-shopping-cart-line me-1"></i>
                    Agregar al carrito
                </button>

            </div>
        `;

        // Construir tarjeta
        contenido.append(
            imagen,
            marca,
            nombre,
            categoria,
            descripcion,
            precio,
            botones
        );

        columna.appendChild(contenido);
        fila.appendChild(columna);
    });

    resultados.append(encabezado, fila);
}



</script>

@endsection
