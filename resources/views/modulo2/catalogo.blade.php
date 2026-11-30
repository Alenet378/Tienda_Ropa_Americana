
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
                const espacio = document.createElement('div');
                espacio.className = 'bg-light d-flex align-items-center justify-content-center';
                espacio.style.aspectRatio = '4 / 5';

                const icono = document.createElement('i');
                icono.className = 'ri-t-shirt-line text-secondary';
                icono.style.fontSize = '3rem';

                espacio.appendChild(icono);
                imagen.appendChild(espacio);
            }

            // Etiqueta de pieza unica
            const insignia = document.createElement('span');
            insignia.className = 'badge bg-dark mb-2';
            insignia.textContent = 'Pieza Única';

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

            const talla = document.createElement('p');
            talla.className = 'small text-muted mb-2';
            talla.textContent = `Talla: ${prenda.talla?.nombre ?? 'No especificada'}`;

            const condicion = document.createElement('p');
            condicion.className = 'small text-muted mb-2';
            condicion.textContent = prenda.condicion?.nombre ?? 'Sin condición';

            const precio = document.createElement('h5');
            precio.className = 'fw-bold mb-3';
            precio.textContent = `L. ${prenda.precio}`;

            const boton = document.createElement('span');
            boton.className = 'btn btn-psuedo align-self-start';
            boton.textContent = 'Ver prenda';

            contenido.append(
                imagen,
                insignia,
                marca,
                nombre,
                categoria,
                descripcion,
                talla,
                condicion,
                precio,
                boton
            );

            columna.appendChild(contenido);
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
