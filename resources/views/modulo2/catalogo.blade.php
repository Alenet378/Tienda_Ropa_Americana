
@extends('layouts.master')

@section('title', 'Catálogo | Lorenas Boutique')

@section('contenido')

<section class="container py-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Catálogo de Piezas Únicas</h2>
        <p class="text-muted">Encuentra prendas únicas para tu estilo.</p>
    </div>

    <!-- Buscador -->
    <div class="input-group input-group-lg mb-4">
        <input type="search" id="buscadorCatalogo" class="form-control" placeholder="Buscar prendas, marcas o categorías...">
        <button class="btn btn-dark" id="btnBuscar" type="button">
            <i class="ri-search-line"></i> Buscar
        </button>
    </div>

    <!-- Filtros -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-lg-3">
            <label for="filtroCategoria" class="form-label">Categoría</label>
            <select id="filtroCategoria" class="form-select">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}">
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <label for="filtroMarca" class="form-label">Marca</label>
            <select id="filtroMarca" class="form-select">
                <option value="">Todas las marcas</option>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->id }}">
                        {{ $marca->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <label for="filtroTalla" class="form-label">Talla</label>
            <select id="filtroTalla" class="form-select">
                <option value="">Todas las tallas</option>
                @foreach($tallas as $talla)
                    <option value="{{ $talla->id }}">
                        {{ $talla->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <label for="filtroCondicion" class="form-label">Condición</label>
            <select id="filtroCondicion" class="form-select">
                <option value="">Todas las condiciones</option>
                @foreach($condiciones as $condicion)
                    <option value="{{ $condicion->id }}">
                        {{ $condicion->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Nuestras prendas</h4>
        <button type="button" id="limpiarFiltros" class="btn btn-outline-dark btn-sm">
            Limpiar filtros
        </button>
    </div>

    <div id="resultadosCatalogo">
        <p class="text-muted">Cargando prendas...</p>
    </div>

</section>


<script>
    // Copia del buscador de home para reutilizar
document.addEventListener('DOMContentLoaded', () => {

    const buscador = document.getElementById('buscadorCatalogo');
    const categoria = document.getElementById('filtroCategoria');
    const marca = document.getElementById('filtroMarca');
    const talla = document.getElementById('filtroTalla');
    const condicion = document.getElementById('filtroCondicion');
    const resultados = document.getElementById('resultadosCatalogo');

    const urlCatalogo = @json(route('prendas.catalogo.filtrar'));

    window.cargarPrendas = cargarPrendas;
    async function cargarPrendas() {

        const parametros = new URLSearchParams({
            buscar: buscador.value.trim(),
            categoria: categoria.value,
            marca: marca.value,
            talla: talla.value,
            condicion: condicion.value
        });

        try {
            resultados.textContent = 'Cargando prendas...';

            const respuesta = await fetch(
                `${urlCatalogo}?${parametros.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const datos = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(datos.message || 'Error al cargar el catálogo.');
            }

            mostrarPrendasCatalogo(datos);

        } catch (error) {
            console.error(error);
            resultados.textContent = error.message;
        }
    }

    
function mostrarPrendasCatalogo(prendas) {

    resultados.replaceChildren();

    if (prendas.length === 0) {
        resultados.textContent = 'No se encontraron prendas disponibles.';
        return;
    }

    const encabezado = document.createElement('h5');
    encabezado.className = 'fw-bold mb-4';
    encabezado.textContent = `Prendas encontradas: ${prendas.length}`;

    const fila = document.createElement('div');
    fila.className = 'row g-4';

    prendas.forEach(prenda => {

        const columna = document.createElement('div');
        columna.className = 'col-12 col-sm-6 col-lg-3';

        // Card
        const card = document.createElement('div');
        card.className = 'card border border-transparent position-relative overflow-hidden h-100 transparent';

        // Contenedor de imagen
        const cardImg = document.createElement('div');
        cardImg.className = 'card-img position-relative';

        // Badge
        const badges = document.createElement('div');
        badges.className = 'card-badges';

        const insignia = document.createElement('span');
        const indicador = document.createElement('span');
        insignia.className = 'badge badge-card';

        if (prenda.reservada) {
            indicador.className = 'f-w-2 f-h-2 bg-warning rounded-circle d-block me-1';
            insignia.append(indicador, document.createTextNode('Reservado'));
        } else {
            indicador.className = 'f-w-2 f-h-2 bg-success rounded-circle d-block me-1';
            insignia.append(indicador, document.createTextNode('Pieza Única'));
        }

        badges.appendChild(insignia); 

        // Imagen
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

            const espacio = document.createElement('div');
            espacio.className = 'd-flex align-items-center justify-content-center';
            espacio.style.aspectRatio = '4 / 5';

            const icono = document.createElement('i');
            icono.className = 'ri-t-shirt-line text-secondary';
            icono.style.fontSize = '3rem';

            espacio.appendChild(icono);
            picture.appendChild(espacio);
        }

        cardImg.append(badges, picture);

        // Información
        const cardBody = document.createElement('div');
        cardBody.className = 'card-body px-0';

        const marca = document.createElement('small');
        marca.className = 'text-muted d-block';
        marca.textContent = prenda.marca?.nombre ?? 'Sin marca';

        const nombre = document.createElement('a');
        nombre.className = 'text-decoration-none d-block fw-bold';
        nombre.textContent = prenda.nombre;

        const categoria = document.createElement('small');
        categoria.className = 'text-muted d-block';
        categoria.textContent = prenda.tipo_prenda?.nombre ?? 'Sin categoría';

        const descripcion = document.createElement('small');
        descripcion.className = 'text-muted d-block mt-1';
        descripcion.textContent = prenda.descripcion ?? 'Sin descripción';

        const talla = document.createElement('small');
        talla.className = 'text-muted d-block';
        talla.textContent = `Talla: ${prenda.talla?.nombre ?? 'No especificada'}`;

        const condicion = document.createElement('small');
        condicion.className = 'text-muted d-block';
        condicion.textContent = prenda.condicion?.nombre ?? 'Sin condición';

        const precio = document.createElement('p');
        precio.className = 'mt-2 mb-0 small fw-bold';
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

        cardBody.append(
            marca,
            nombre,
            categoria,
            descripcion,
            talla,
            condicion,
            precio,
            botones
        );

        card.append(cardImg, cardBody);
        columna.appendChild(card);
        fila.appendChild(columna);
    });

    resultados.append(encabezado, fila);
}


    // Cambios en filtros
    [categoria, marca, talla, condicion].forEach(filtro => {
        filtro.addEventListener('change', cargarPrendas);
    });

    // Buscar
    document.getElementById('btnBuscar')
        .addEventListener('click', cargarPrendas);

    buscador.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            cargarPrendas();
        }
    });

    // Limpiar filtros
    document.getElementById('limpiarFiltros')
        .addEventListener('click', () => {
            buscador.value = '';
            categoria.value = '';
            marca.value = '';
            talla.value = '';
            condicion.value = '';

            cargarPrendas();
        });

    // Carga inicial
    cargarPrendas();
});
</script>


@endsection
