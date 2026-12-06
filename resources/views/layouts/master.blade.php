<!doctype html>
<html lang="en">

<!-- Head -->
<head>
  <!-- Page Meta Tags-->
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="keywords" content="">

  <!-- Custom Google Fonts-->
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600&family=Roboto:wght@300;400;700&display=auto"
    rel="stylesheet">

  <!-- Favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('theme/assets/images/favicon/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('theme/assets/images/favicon/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('theme/assets/images/favicon/favicon-16x16.png') }}">
  <link rel="mask-icon" href="{{ asset('theme/assets/images/favicon/safari-pinned-tab.svg') }}" color="#5bbad5">

  <meta name="msapplication-TileColor" content="#da532c">
  <meta name="theme-color" content="#ffffff">

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{ asset('theme/assets/css/libs.bundle.css') }}" />

  <!-- Main CSS -->
  <link rel="stylesheet" href="{{ asset('theme/assets/css/theme.bundle.css') }}" />

  <!-- Fix for custom scrollbar if JS is disabled-->
  <noscript>
    <style>
      /**
          * Reinstate scrolling for non-JS clients
          */
      .simplebar-content-wrapper {
        overflow: auto;
      }
    </style>
  </noscript>

  <!-- Page Title -->
  <title>@yield('title', 'Lorenas Boutique')</title>

</head>
<body class="">

    <!-- Navbar -->
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white flex-column border-0  ">
        <div class="container-fluid">
            <div class="w-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
    
                    <!-- Logo-->
                    <a class="navbar-brand fw-bold fs-3 m-0 p-0 flex-shrink-0 order-0" href="{{ route('home') }}">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('Lorenas.png') }}" alt="Logo lorenas" class="img-fluid" style="height: 75px; width: auto; object-fit: contain;">
                        </div>
                    </a>
                    <!-- / Logo-->
    
                    <!-- Navbar Icons-->
                    <ul class="list-unstyled mb-0 d-flex align-items-center order-1 order-lg-2 nav-sidelinks">
    
                        <!-- Mobile Nav Toggler-->
                        <li class="d-lg-none">
                            <span class="nav-link text-body d-flex align-items-center cursor-pointer" data-bs-toggle="collapse"
                                data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                                aria-label="Toggle navigation"><i class="ri-menu-line ri-lg me-1"></i> Menu</span>
                        </li>
                        <!-- /Mobile Nav Toggler-->
                         
                        <!-- Navbar Login / Logout-->
                      
                      <!-- /Navbar Login / Logout-->
    
                        <!-- Navbar Cart Icon-->
                        <li class="ms-1 d-inline-block position-relative dropdown-cart">
                            <button class="nav-link me-0 disable-child-pointer border-0 p-0 bg-transparent text-body"
                                type="button" id="contadorCarrito">
                                Carrito
                            </button>
                            <div class="cart-dropdown dropdown-menu">
                            
                                <!-- Cart Header-->
                                <div class="d-flex justify-content-between align-items-center border-bottom pt-3 pb-4">
                                    <h6 class="fw-bolder m-0">Resumen del carrito</h6>
                                    <i class="ri-close-circle-line text-muted ri-lg cursor-pointer btn-close-cart"></i>
                                </div>
                                <!-- / Cart Header-->
                            
                                <div id="row_product">
                                </div>
                                <!-- /Cart Items-->
                            
                                <!-- Cart Summary-->
                                <div>
                                    <div class="pt-3">
                                        <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-start mb-4 mb-md-2">
                                            <div>
                                                <p class="m-0 fw-bold fs-5">Total</p>
                                                <span class="text-muted small">Impuestos incluidos de <!-- Impuestos incluidos en HNL --></span>
                                            </div>
                                            <p class="m-0 fs-5 fw-bold"><!-- Total de el carrito en HNL --></p>
                                        </div>
                                    </div>
                                    @auth
                                        @if (Auth::user()->rol_id === \App\Models\Usuario::ROL_CLIENTE)
                                            <a href="{{ route('cart') }}" class="btn btn-outline-dark w-100 text-center mt-4" role="button">Ver Carrito</a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-dark w-100 text-center mt-4" role="button">Ver Carrito</a>
                                    @endauth
                                    <a href="./checkout.html" class="btn btn-dark w-100 text-center mt-2" role="button">Proceder a comprar</a>
                                </div>
                                <!-- / Cart Summary-->
                              </div>
                            
    
                        </li>
                        <!-- /Navbar Cart Icon-->
    
                    </ul>
                    <!-- Navbar Icons-->                

                    <!-- Main Navigation-->
                    <div class="flex-shrink-0 collapse navbar-collapse navbar-collapse-light w-auto flex-grow-1 order-2 order-lg-1"
                        id="navbarNavDropdown">

                        <!-- Menu-->
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                            <!-- Visible para TODOS (visitantes, clientes, empleados y admin) -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('prendas.catalogo') }}" role="button">
                                    Catálogo
                                </a>
                            </li>

                            <!-- Módulos operativos: SOLO Administrador y Empleado -->
                            @auth
                                @if (in_array(Auth::user()->rol_id, [\App\Models\Usuario::ROL_ADMIN, \App\Models\Usuario::ROL_EMPLEADO]))
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Inventario
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="./category.html">Registro De Fardos</a></li>
                                            <li><a class="dropdown-item" href="./category.html">Clasificación Rápida De Prendas</a></li>
                                            <li><a class="dropdown-item" href="./category.html">Monitor De Inventario</a></li>
                                        </ul>
                                    </li>

                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Facturación
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="./category.html">Emisión De Factura</a></li>
                                            <li><a class="dropdown-item" href="./category.html">Vista De Impresión Y Descarga</a></li>
                                            <li><a class="dropdown-item" href="./category.html">Historial Fiscal</a></li>
                                        </ul>
                                    </li>

                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Dashboard
                                        </a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Administrativo</a></li>
                                            <li><a class="dropdown-item" href="./category.html">Reporte De Rendimiento</a></li>
                                        </ul>
                                    </li>
                                @endif
                            @endauth

                            <!-- Menú de Cuenta -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    @auth
                                        {{ Auth::user()->nombre }}
                                    @else
                                        Cuenta
                                    @endauth
                                </a>
                                <ul class="dropdown-menu">
                                    @auth
                                        <li>
                                            
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('profile.edit') }}">Mi Perfil</a>
                                        </li>

                                        <!-- SOLO Administrador (1) -->
                                        @if (Auth::user()->rol_id === \App\Models\Usuario::ROL_ADMIN)
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.usuarios.index') }}">Administración De Usuarios</a>
                                            </li>
                                        @endif

                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger">
                                                    Cerrar sesión
                                                </button>
                                            </form>
                                        </li>
                                    @else
                                        <li><a class="dropdown-item" href="{{ route('login') }}">Iniciar Sesión</a></li>
                                        <li><a class="dropdown-item" href="{{ route('register') }}">Registrarse</a></li>
                                    @endauth
                                </ul>
                            </li>

                        </ul>
                        <!-- / Menu-->

                    </div>
                    <!-- / Main Navigation-->
    
                </div>
            </div>
        </div>
    </nav>
    <!-- / Navbar-->    <!-- / Navbar-->

    <!-- Main Section-->
    <section class="mt-0 overflow-hidden ">
        <!-- Page Content Goes Here -->

       

<!-- Contenido dinamico del home -->
        <!-- <div class="container-fluid px-4 mt-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
        </div> -->
        @yield('contenido')

        <div class="container-fluid">
            <!-- Instagram-->
            <!-- Swiper Instagram -->
            <div data-aos="fade-in">
              <h3 class="title-small text-muted text-center mb-3 mt-5"><i class="ri-instagram-line align-bottom"></i>
                #OLDSKOOL
            </h3>
            <div class="overflow-hidden">
              <div class="swiper-container swiper-overflow-visible"
                data-swiper
                data-options='{
                    "spaceBetween": 20,
                    "loop": true,
                    "autoplay": {
                      "delay": 5000,
                      "disableOnInteraction": false
                    },
                    "breakpoints": {
                      "400": {
                        "slidesPerView": 2
                      },
                      "600": {
                        "slidesPerView": 3
                      },       
                      "999": {
                        "slidesPerView": 5
                      },
                      "1024": {
                        "slidesPerView": 6
                      }
                    }
                  }'>
                <div class="swiper-wrapper mb-5">
            
                  <!-- Start of instagram slideshow loop for items-->
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1586396874197-b8fc676a5187?ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib&#x3D;rb-1.2.1&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1538329972958-465d6d2144ed?ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib&#x3D;rb-1.2.1&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1503341338985-c0477be52513?ixlib&#x3D;rb-1.2.1&amp;ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1566677914817-56426959ae9c?ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib&#x3D;rb-1.2.1&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1582657233895-0f37a3f150c0?ixlib&#x3D;rb-1.2.1&amp;ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1550246140-5119ae4790b8?ixlib&#x3D;rb-1.2.1&amp;ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1520048480367-7a6a4b6efb2a?ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib&#x3D;rb-1.2.1&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <div class="swiper-slide flex-column">
                    <picture>
                      <img
                        class="rounded shadow-sm img-fluid"
                        data-zoomable
                        src="https://images.unsplash.com/photo-1550246140-29f40b909e5a?ixlib&#x3D;rb-1.2.1&amp;ixid&#x3D;MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto&#x3D;format&amp;fit&#x3D;crop&amp;w&#x3D;700&amp;h&#x3D;700"
                        title=""
                        alt="">
                    </picture>
                  </div>
                  <!-- / end of items loop-->
            
                </div>
              </div>
            </div>
            </div>
            <!-- /Swiper Instagram-->
            <!-- / Instagram-->

        </div>

        <!-- /Page Content -->
    </section>
    <!-- / Main Section-->

    <!-- Footer -->
    <footer class="border-top py-5 mt-4  ">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-column flex-lg-row">
                <div>
                    <ul class="list-unstyled">
                        <li class="d-inline-block me-1"><a class="text-decoration-none text-dark-hover transition-all"
                                href="#"><i class="ri-instagram-fill"></i></a></li>
                        <li class="d-inline-block me-1"><a class="text-decoration-none text-dark-hover transition-all"
                                href="#"><i class="ri-facebook-fill"></i></a></li>
                        <li class="d-inline-block me-1"><a class="text-decoration-none text-dark-hover transition-all"
                                href="#"><i class="ri-twitter-fill"></i></a></li>
                        <li class="d-inline-block me-1"><a class="text-decoration-none text-dark-hover transition-all"
                                href="#"><i class="ri-snapchat-fill"></i></a></li>
                    </ul>
                </div>
                <div class="d-flex align-items-center justify-content-end flex-column flex-lg-row">
                    <p class="small m-0 text-center text-lg-start">&copy; 2026 Lorenas Boutique, Todos los derechos reservados.</p>
                    <ul class="list-unstyled mb-0 ms-lg-4 mt-3 mt-lg-0 d-flex justify-content-end align-items-center">
                        <li class="bg-light p-2 d-flex align-items-center justify-content-center me-2">
                            <i class="pi pi-sm pi-paypal"></i></li>
                        <li class="bg-light p-2 d-flex align-items-center justify-content-center me-2">
                            <i class="pi pi-sm pi-mastercard"></i></li>
                        <li class="bg-light p-2 d-flex align-items-center justify-content-center me-2">
                            <i class="pi pi-sm pi-american-express"></i></li>
                        <li class="bg-light p-2 d-flex align-items-center justify-content-center"><i
                                class="pi pi-sm pi-visa"></i>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>    <!-- / Footer-->


    <!-- Theme JS -->
    <!-- Vendor JS -->
    <script src="{{ asset('theme/assets/js/vendor.bundle.js') }}"></script>
    
    <!-- Theme JS -->
    <script src="{{ asset('theme/assets/js/theme.bundle.js') }}"></script>

    <script>
    const rowProduct = document.getElementById('row_product');
    const contadorCarrito = document.getElementById('contadorCarrito');

    function renderizarCarrito(data) {
        const totalTexto = document.querySelector('.cart-dropdown .fs-5.fw-bold:last-of-type');

        if (contadorCarrito && typeof data.cantidad !== 'undefined') {
            contadorCarrito.textContent = `Carrito (${data.cantidad})`;
        }

        if (totalTexto && typeof data.total !== 'undefined') {
            totalTexto.textContent = `L.${data.total}`;
        }

        if (!rowProduct) return;
        rowProduct.replaceChildren();

        const items = Array.isArray(data.items)
            ? data.items
            : (data.item ? [data.item] : []);

        if (items.length === 0) {
            const vacio = document.createElement('p');
            vacio.className = 'text-muted small py-3 mb-0 text-center';
            vacio.textContent = 'Tu carrito está vacío.';
            rowProduct.appendChild(vacio);
            return;
        }

        items.forEach(item => {
            if (!item?.prenda) return;

            const fila = document.createElement('div');
            fila.className = 'row align-items-center border-bottom py-2';
            fila.dataset.itemId = item.id;
            fila.dataset.prendaId = item.prenda.id;

            const colCant = document.createElement('div');
            colCant.className = 'col-auto';
            colCant.innerHTML = '<span>1</span>';

            const colNombre = document.createElement('div');
            colNombre.className = 'col';
            const pNombre = document.createElement('p');
            pNombre.className = 'mb-0 small fw-bold';
            pNombre.textContent = item.prenda.nombre;
            colNombre.appendChild(pNombre);

            const colPrecio = document.createElement('div');
            colPrecio.className = 'col-auto';
            const spanPrecio = document.createElement('span');
            spanPrecio.className = 'small';
            spanPrecio.textContent = `L.${item.prenda.precio}`;
            colPrecio.appendChild(spanPrecio);

            const colEliminar = document.createElement('div');
            colEliminar.className = 'col-auto';
            const btnEliminar = document.createElement('button');
            btnEliminar.type = 'button';
            btnEliminar.className = 'btn btn-sm btn-link text-danger p-0 text-decoration-none btn-eliminar-item';
            btnEliminar.dataset.itemId = item.id;
            btnEliminar.setAttribute('aria-label', 'Quitar prenda');
            btnEliminar.innerHTML = '<i class="ri-close-line ri-lg"></i>';
            colEliminar.appendChild(btnEliminar);

            fila.append(colCant, colNombre, colPrecio, colEliminar);
            rowProduct.appendChild(fila);
        });
    }

    async function cargarCarritoDesdeBD() {
        try {
            const respuesta = await fetch("{{ route('carrito.show') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!respuesta.ok) return;
            const data = await respuesta.json();
            if (!Array.isArray(data.items) && typeof data.cantidad === 'undefined') return;
            renderizarCarrito(data);
        } catch (error) {
            console.error('Error al cargar el carrito:', error);
        }
    }

    function actualizarTarjetaHome(prendaId, reservada) {
        const card = document.querySelector(`.card[data-prenda-id="${prendaId}"]`);
        if (card) {
            const badgeSuperior = card.querySelector('[data-role="badge-superior"]');
            if (badgeSuperior) {
                badgeSuperior.innerHTML = reservada
                    ? '<span class="f-w-2 f-h-2 bg-warning rounded-circle d-block me-1"></span>Reservado'
                    : '<span class="f-w-2 f-h-2 bg-success rounded-circle d-block me-1"></span>Pieza Única';
            }
        }

        const contenedorAccion = document.getElementById(`homeAccionCarrito-${prendaId}`);
        if (contenedorAccion) {
            contenedorAccion.innerHTML = reservada
                ? `<span class="badge bg-warning text-dark align-self-start py-2 px-3">
                       <i class="ri-time-line me-1"></i>
                       Reservado en tu carrito
                   </span>`
                : `<button type="button"
                           class="btn btn-psuedo align-self-start text-success btn-agregar-carrito"
                           data-prenda-id="${prendaId}">
                       <i class="ri-shopping-cart-line me-1"></i>
                       Agregar al carrito
                   </button>`;
        }

        if (typeof window.refrescarBusquedaHome === 'function') {
            window.refrescarBusquedaHome();
        }
    }

    function actualizarVistaDetalle(prendaId, reservada) {
        const contenedorDetalle = document.querySelector(`#detalleAccionCarrito[data-prenda-id="${prendaId}"]`);
        if (!contenedorDetalle) return;

        const disponibilidad = document.getElementById('detalleDisponibilidad');

        if (reservada) {
            if (disponibilidad) {
                disponibilidad.className = 'text-warning fw-bold';
                disponibilidad.textContent = 'Reservado';
            }
            contenedorDetalle.innerHTML = `
                <span class="badge bg-warning text-dark py-2 px-3">
                    <i class="ri-time-line me-1"></i>
                    Reservado en tu carrito
                </span>
            `;
        } else {
            if (disponibilidad) {
                disponibilidad.className = 'text-success fw-bold';
                disponibilidad.textContent = 'Disponible';
            }
            contenedorDetalle.innerHTML = `
                <button type="button"
                        class="btn btn-psuedo align-self-start text-success btn-agregar-carrito"
                        data-prenda-id="${prendaId}">
                    <i class="ri-shopping-cart-line me-1"></i>
                    Agregar al carrito
                </button>
            `;
        }
    }

    function sincronizarPaginaCarrito(data, itemIdEliminado = null) {
        if (itemIdEliminado) {
            document.querySelector(`.cart-page-item[data-item-id="${itemIdEliminado}"]`)?.remove();
        }

        const cartPageCantidad = document.getElementById('cartPageCantidad');
        if (cartPageCantidad && typeof data.cantidad !== 'undefined') {
            cartPageCantidad.textContent = data.cantidad;
        }

        const cartPageTotal = document.getElementById('cartPageTotal');
        if (cartPageTotal && typeof data.total !== 'undefined') {
            cartPageTotal.textContent = `L. ${data.total}`;
        }

        const cartPageLista = document.getElementById('cartPageLista');
        if (cartPageLista && data.cantidad === 0) {
            cartPageLista.innerHTML = `
                <div class="py-5 text-center" id="cartPageVacio">
                    <p class="text-muted mb-3">Tu carrito está vacío o tus reservas han expirado.</p>
                    <a href="{{ route('prendas.catalogo') }}" class="btn btn-dark">
                        Explorar catálogo
                    </a>
                </div>
            `;
            document.getElementById('btnProcederCompra')?.remove();
        }
    }

    document.addEventListener('DOMContentLoaded', cargarCarritoDesdeBD);

    document.addEventListener('click', async (event) => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // 1. Agregar prenda al carrito
        const botonAgregar = event.target.closest('.btn-agregar-carrito');
        if (botonAgregar) {
            event.preventDefault();
            const prendaId = botonAgregar.dataset.prendaId;
            botonAgregar.disabled = true;

            try {
                const respuesta = await fetch("{{ route('carrito.items.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ prenda_id: prendaId })
                });

                const data = await respuesta.json();

                if (!respuesta.ok) {
                    console.error('Error al agregar al carrito:', data.message || data);
                    return;
                }

                await cargarCarritoDesdeBD();
                actualizarTarjetaHome(prendaId, true);
                actualizarVistaDetalle(prendaId, true);

                if (typeof window.cargarPrendas === 'function') {
                    window.cargarPrendas();
                }
            } catch (error) {
                console.error('Error de red al agregar:', error);
            } finally {
                botonAgregar.disabled = false;
            }
            return;
        }

        // 2. Eliminar prenda del carrito
        const botonEliminar = event.target.closest('.btn-eliminar-item');
        if (botonEliminar) {
            event.preventDefault();
            event.stopPropagation();
            const itemId = botonEliminar.dataset.itemId;
            const urlEliminar = "{{ route('carrito.items.destroy', ':id') }}".replace(':id', itemId);
            botonEliminar.disabled = true;

            try {
                const respuesta = await fetch(urlEliminar, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const data = await respuesta.json();

                if (!respuesta.ok) {
                    console.error('Error al quitar del carrito:', data.message || data);
                    return;
                }

                renderizarCarrito(data);
                sincronizarPaginaCarrito(data, itemId);

                if (data.prenda_id) {
                    actualizarTarjetaHome(data.prenda_id, false);
                    actualizarVistaDetalle(data.prenda_id, false);
                }

                if (typeof window.cargarPrendas === 'function') {
                    window.cargarPrendas();
                }
            } catch (error) {
                console.error('Error de red al eliminar:', error);
            } finally {
                botonEliminar.disabled = false;
            }
        }
    });
</script>
</body>

</html>