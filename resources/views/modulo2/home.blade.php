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

    <!-- Sección de prendas nuevas -->
<section class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Nuestras piezas más recientes</h2>
        <p class="text-muted">Descubre las últimas prendas disponibles en Lorenas Boutique.</p>
    </div>

    <div class="row g-4" id="prendasRecientes">
        <div class="col-12 text-center">
            <p class="text-muted">Cargando prendas...</p>
        </div>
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
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-1.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-2.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-3.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-4.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-5.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-6.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-7.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-8.svg') }}" alt=""></picture></a></div>
                        <div class="mx-3 mx-lg-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-9.svg') }}" alt=""></picture></a></div>
                    </div>
                    <div class="marquee-section animation-marquee-50">
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-1.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-2.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-3.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-4.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-5.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-6.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-7.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-8.svg') }}" alt=""></picture></a></div>
                        <div class="mx-5 f-w-24"><a class="d-block" href="./category.html"><picture><img class="img-fluid d-table mx-auto" src="{{ asset('theme/assets/images/logos/logo-9.svg') }}" alt=""></picture></a></div>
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
                    class="form-control" placeholder="Buscar prendas, marcas o categorías...">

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
    function actualizarContadores() {
        const ahora = new Date();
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

        document.querySelectorAll('.countdown').forEach(contador => {
            Object.entries(valores).forEach(([unidad, valor]) => {
                const elemento = contador.querySelector(`[data-time="${unidad}"]`);
                if (elemento) {
                    elemento.textContent = String(valor).padStart(2, '0');
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        actualizarContadores();
        setInterval(actualizarContadores, 1000);
        mostrarPrendasRecientes();
    });

    document.addEventListener('DOMContentLoaded', () => {
        const formulario = document.getElementById('formularioBusqueda');
        const buscador = document.getElementById('buscadorPrendas');
        const resultados = document.getElementById('resultadosBusqueda');
        const boton = formulario.querySelector('button[type="submit"]');
        const urlBusqueda = @json(route('prendas.buscar'));

        window.refrescarBusquedaHome = () => {
            if (buscador && buscador.value.trim() !== '') {
                formulario.dispatchEvent(new Event('submit'));
            }
        };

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
                const parametros = new URLSearchParams({ buscar: termino });

                const respuesta = await fetch(
                    `${urlBusqueda}?${parametros.toString()}`,
                    {
                        method: 'GET',
                        headers: { 'Accept': 'application/json' }
                    }
                );

                const datos = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(datos.message || 'No se pudo realizar la búsqueda.');
                }

                if (!Array.isArray(datos)) {
                    throw new Error('La respuesta del servidor no es válida.');
                }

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
        resultados.replaceChildren();

        if (prendas.length === 0) {
            resultados.textContent = 'No se encontraron prendas disponibles.';
            return;
        }

        const encabezado = document.createElement('h4');
        encabezado.className = 'fw-bold mb-4';
        encabezado.textContent = `Prendas encontradas: ${prendas.length}`;

        const fila = document.createElement('div');
        fila.className = 'row g-4';

        prendas.forEach((prenda) => {
            const columna = document.createElement('div');
            columna.className = 'col-12 col-sm-6 col-lg-3';

            const contenido = document.createElement('div');
            contenido.className = 'h-100';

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
                const espacioImagen = document.createElement('div');
                espacioImagen.className = 'bg-light d-flex align-items-center justify-content-center';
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

                    @auth
                        @if (Auth::user()->rol_id === \App\Models\Usuario::ROL_CLIENTE)
                            ${prenda.reservada
                                ? `<span class="badge bg-warning text-dark align-self-start py-2 px-3">
                                       <i class="ri-time-line me-1"></i>
                                       ${prenda.reservada_por_mi ? 'Reservado en tu carrito' : 'Reservado'}
                                   </span>`
                                : `<button type="button"
                                           class="btn btn-psuedo align-self-start text-success btn-agregar-carrito"
                                           data-prenda-id="${prenda.id}">
                                       <i class="ri-shopping-cart-line me-1"></i>
                                       Agregar al carrito
                                   </button>`
                            }
                        @endif
                    @else
                        ${prenda.reservada
                            ? `<span class="badge bg-warning text-dark align-self-start py-2 px-3">
                                   <i class="ri-time-line me-1"></i> Reservado
                               </span>`
                            : `<a href="{{ route('login') }}" class="btn btn-psuedo align-self-start text-success">
                                   <i class="ri-shopping-cart-line me-1"></i>
                                   Inicia sesión para agregar
                               </a>`
                        }
                    @endauth
                </div>
            `;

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

async function mostrarPrendasRecientes() {
    const resultados = document.getElementById('prendasRecientes');

    try {
        const respuesta = await fetch('/api/v1/prendas/recientes', {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });

        const resultadoApi = await respuesta.json();

        if (!respuesta.ok || !resultadoApi.success) {
            throw new Error('No se pudieron obtener las prendas recientes.');
        }

        const prendas = resultadoApi.data;

        resultados.replaceChildren();

        if (prendas.length === 0) {
            const columna = document.createElement('div');
            columna.className = 'col-12 text-center';

            const mensaje = document.createElement('p');
            mensaje.className = 'text-muted';
            mensaje.textContent = 'No hay prendas disponibles por el momento.';

            columna.appendChild(mensaje);
            resultados.appendChild(columna);
            return;
        }

        const urlDetalle = @json(route('prendas.detalle', ['prenda' => '__ID__']));
        const urlLogin = @json(route('login'));

        const autenticado = @json(auth()->check());

        const esCliente = @json(
            auth()->check() &&
            auth()->user()->rol_id === \App\Models\Usuario::ROL_CLIENTE
        );

        prendas.forEach((prenda) => {
            const columna = document.createElement('div');
            columna.className = 'col-12 col-sm-6 col-lg-3';

            const tarjeta = document.createElement('div');
            tarjeta.className = 'card border border-transparent position-relative overflow-hidden h-100 transparent';
            tarjeta.dataset.prendaId = prenda.id;

            // Imagen y badge superior
            const contenedorImagen = document.createElement('div');
            contenedorImagen.className = 'card-img position-relative';

            const badges = document.createElement('div');
            badges.className = 'card-badges';

            const badge = document.createElement('span');
            badge.className = 'badge badge-card';
            badge.dataset.role = 'badge-superior';

            const indicador = document.createElement('span');
            indicador.className = prenda.reservada
                ? 'f-w-2 f-h-2 bg-warning rounded-circle d-block me-1'
                : 'f-w-2 f-h-2 bg-success rounded-circle d-block me-1';

            badge.appendChild(indicador);
            badge.append(
                document.createTextNode(
                    prenda.reservada ? 'Reservado' : 'Pieza Única'
                )
            );

            badges.appendChild(badge);

            const picture = document.createElement('picture');
            picture.className = 'position-relative overflow-hidden d-block bg-light';

            if (prenda.imagen_url) {
                const fotografia = document.createElement('img');
                fotografia.src = prenda.imagen_url;
                fotografia.alt = prenda.nombre;
                fotografia.className = 'w-100 img-fluid position-relative z-index-10';
                fotografia.style.aspectRatio = '4 / 5';
                fotografia.style.objectFit = 'cover';

                picture.appendChild(fotografia);
            } else {
                const espacioImagen = document.createElement('div');
                espacioImagen.className = 'd-flex align-items-center justify-content-center bg-light';
                espacioImagen.style.aspectRatio = '4 / 5';

                const mensajeImagen = document.createElement('span');
                mensajeImagen.className = 'text-muted';
                mensajeImagen.textContent = 'Sin imagen';

                espacioImagen.appendChild(mensajeImagen);
                picture.appendChild(espacioImagen);
            }

            contenedorImagen.append(badges, picture);

            // Información de la prenda
            const cuerpo = document.createElement('div');
            cuerpo.className = 'card-body px-0';

            const marca = document.createElement('small');
            marca.className = 'text-muted d-block';
            marca.textContent = prenda.marca?.nombre ?? 'Sin marca';

            const nombre = document.createElement('span');
            nombre.className = 'text-decoration-none d-block fw-bold';
            nombre.textContent = prenda.nombre;

            const categoria = document.createElement('small');
            categoria.className = 'text-muted d-block';
            categoria.textContent = prenda.tipo_prenda?.nombre ?? 'Sin categoría';

            const talla = document.createElement('small');
            talla.className = 'text-muted d-block';
            talla.textContent = `Talla: ${prenda.talla?.nombre ?? 'No especificada'}`;

            const condicion = document.createElement('small');
            condicion.className = 'text-muted d-block';
            condicion.textContent = prenda.condicion?.nombre ?? 'Sin condición';

            const precio = document.createElement('p');
            precio.className = 'mt-2 mb-0 fw-bold';
            precio.textContent = `L. ${Number(prenda.precio).toFixed(2)}`;

            // Botones
            const acciones = document.createElement('div');
            acciones.className = 'd-flex flex-column align-items-start gap-2 mt-3';

            const enlaceDetalle = document.createElement('a');
            enlaceDetalle.href = urlDetalle.replace(
                '__ID__',
                encodeURIComponent(prenda.id)
            );
            enlaceDetalle.className = 'btn btn-psuedo align-self-start';
            enlaceDetalle.textContent = 'Ver prenda';

            acciones.appendChild(enlaceDetalle);

            const accionCarrito = document.createElement('div');
            accionCarrito.id = `homeAccionCarrito-${prenda.id}`;

            if (autenticado && esCliente) {
                if (prenda.reservada) {
                    const badgeReserva = document.createElement('span');
                    badgeReserva.className = 'badge bg-warning text-dark align-self-start py-2 px-3';

                    const icono = document.createElement('i');
                    icono.className = 'ri-time-line me-1';

                    badgeReserva.appendChild(icono);
                    badgeReserva.append(
                        document.createTextNode(
                            prenda.reservada_por_mi
                                ? 'Reservado en tu carrito'
                                : 'Reservado'
                        )
                    );

                    accionCarrito.appendChild(badgeReserva);
                } else {
                    const botonCarrito = document.createElement('button');
                    botonCarrito.type = 'button';
                    botonCarrito.className = 'btn btn-psuedo align-self-start text-success btn-agregar-carrito';
                    botonCarrito.dataset.prendaId = prenda.id;

                    botonCarrito.innerHTML = `
                        <i class="ri-shopping-cart-line me-1"></i>
                        Agregar al carrito
                    `;

                    accionCarrito.appendChild(botonCarrito);
                }
            } else if (!autenticado) {
                if (prenda.reservada) {
                    const badgeReserva = document.createElement('span');
                    badgeReserva.className = 'badge bg-warning text-dark align-self-start py-2 px-3';
                    badgeReserva.innerHTML = `
                        <i class="ri-time-line me-1"></i> Reservado
                    `;

                    accionCarrito.appendChild(badgeReserva);
                } else {
                    const enlaceLogin = document.createElement('a');
                    enlaceLogin.href = urlLogin;
                    enlaceLogin.className = 'btn btn-psuedo align-self-start text-success';
                    enlaceLogin.innerHTML = `
                        <i class="ri-shopping-cart-line me-1"></i>
                        Inicia sesión para agregar
                    `;

                    accionCarrito.appendChild(enlaceLogin);
                }
            }

            acciones.appendChild(accionCarrito);

            cuerpo.append(
                marca,
                nombre,
                categoria,
                talla,
                condicion,
                precio,
                acciones
            );

            tarjeta.append(contenedorImagen, cuerpo);
            columna.appendChild(tarjeta);
            resultados.appendChild(columna);
        });

    } catch (error) {
        console.error('Error al cargar prendas recientes:', error);
        resultados.textContent = 'No se pudieron cargar las prendas recientes.';
    }
}

</script>

@endsection