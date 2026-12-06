<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand me-auto">
            <span class="sidebar-brand-full fw-bold">Lorena Boutique</span>
            <span class="sidebar-brand-narrow fw-bold">LB</span>
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close"
            onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
    </div>

    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>

        <li class="nav-item">
            <a class="nav-link" href="{{ url('/admin') }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M425.706 142.294A240 240 0 0 0 16 312v88h144v-32H48v-56c0-114.691 93.309-208 208-208s208 93.309 208 208v56H352v32h144v-88a238.43 238.43 0 0 0-70.294-169.706"
                        class="ci-primary" />
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M80 264h32v32H80zm160-136h32v32h-32zm-104 40h32v32h-32zm264 96h32v32h-32zm-102.778 71.1 69.2-144.173-28.85-13.848-69.183 144.135a64.141 64.141 0 1 0 28.833 13.886M256 416a32 32 0 1 1 32-32 32.036 32.036 0 0 1-32 32"
                        class="ci-primary" />
                </svg>
                Dashboard
            </a>
        </li>

        <li class="nav-title">Catálogos</li>
        <li class="nav-group">
            <a class="nav-link nav-group-toggle" href="#">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M112 152h288v32H112zm0 88h288v32H112zm0 88h152v32H112z" class="ci-primary" />
                    <path fill="var(--ci-primary-color, currentcolor)" d="M480 48H32v416h448Zm-32 384H64V80h384Z"
                        class="ci-primary" />
                </svg>
                Catálogos maestros
            </a>
            <ul class="nav-group-items compact">
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.marcas.index') }}"><span
                            class="nav-icon"><span class="nav-icon-bullet"></span></span>Marcas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.condiciones.index') }}"><span
                            class="nav-icon"><span class="nav-icon-bullet"></span></span>Condiciones</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.grupos-talla.index') }}"><span
                            class="nav-icon"><span class="nav-icon-bullet"></span></span>Grupos de talla</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.tallas.index') }}"><span
                            class="nav-icon"><span class="nav-icon-bullet"></span></span>Tallas</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.tipos-prenda.index') }}"><span
                            class="nav-icon"><span class="nav-icon-bullet"></span></span>Tipos de prenda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('admin.proveedores.index') }}"><span
                            class="nav-icon"><span class="nav-icon-bullet"></span></span>Proveedores</a></li>
            </ul>
        </li>

        <li class="nav-title">Inventario</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.fardos.index') }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M472 40H40a24.03 24.03 0 0 0-24 24v384a24.03 24.03 0 0 0 24 24h432a24.03 24.03 0 0 0 24-24V64a24.03 24.03 0 0 0-24-24m-8 400H48V72h416Z"
                        class="ci-primary" />
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M288 168h112v32H288zm0 120h112v32H288zm0 64h112v32H288z" class="ci-primary" />
                </svg>
                Fardos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.prendas.index') }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M472 40H40a24.03 24.03 0 0 0-24 24v384a24.03 24.03 0 0 0 24 24h432a24.03 24.03 0 0 0 24-24V64a24.03 24.03 0 0 0-24-24m-8 400H48V72h416Z"
                        class="ci-primary" />
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M288 168h112v32H288zm0 120h112v32H288zm0 64h112v32H288z" class="ci-primary" />
                </svg>
                Prendas
            </a>
        </li>

        <li class="nav-title">Ventas</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.ordenes.index') }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M334.627 16H48v480h424V153.373ZM440 166.627V168H320V48h1.373ZM80 464V48h208v152h152v264Z"
                        class="ci-primary" />
                    <path fill="var(--ci-primary-color, currentcolor)" d="M136 296h224v32H136zm0 80h224v32H136z"
                        class="ci-primary" />
                </svg>
                Órdenes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.facturas.index') }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M334.627 16H48v480h424V153.373ZM440 166.627V168H320V48h1.373ZM80 464V48h208v152h152v264Z"
                        class="ci-primary" />
                    <path fill="var(--ci-primary-color, currentcolor)" d="M136 296h224v32H136zm0 80h224v32H136z"
                        class="ci-primary" />
                </svg>
                Facturación
            </a>
        </li>

        <li class="nav-title">Administración</li>

        <!-- SOLO Administrador (rol_id = 1) -->
        @if (Auth::user()->rol_id === \App\Models\Usuario::ROL_ADMIN)
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.usuarios.index') }}">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path fill="var(--ci-primary-color, currentcolor)"
                            d="M384 200v-56a128 128 0 0 0-256 0v56H88v128c0 92.635 75.364 168 168 168s168-75.365 168-168V200Zm-224-56a96 96 0 0 1 192 0v56H160Zm232 184c0 74.99-61.01 136-136 136s-136-61.01-136-136v-96h272Z"
                            class="ci-primary" />
                    </svg>
                    Usuarios
                </a>
            </li>
        @endif

        <li class="nav-item">
            <a class="nav-link" href="{{ route('home') }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="var(--ci-primary-color, currentcolor)"
                        d="M256 19.27 25.637 249.638 19.27 256 32 268.73l6.363-6.367L64 236.727V496h384V236.727l25.637 25.636L480 268.73 492.73 256l-6.367-6.363ZM416 464H96V204.727l160-160 160 160Z"
                        class="ci-primary" />
                </svg>
                Volver a la tienda
            </a>
        </li>

        <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent text-danger w-100 text-start">
                    <svg class="nav-icon text-danger" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                        <path fill="currentColor"
                            d="M400 48H112a24.028 24.028 0 0 0-24 24v120h32V80h272v352H120V320H88v120a24.028 24.028 0 0 0 24 24h288a24.028 24.028 0 0 0 24-24V72a24.028 24.028 0 0 0-24-24" />
                        <path fill="currentColor"
                            d="M244.686 331.314 316 260l-71.314-71.314-22.627 22.628L254.745 244H40v32h214.745l-32.686 32.686z" />
                    </svg>
                    Cerrar sesión
                </button>
            </form>
        </li>
    </ul>

    <div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
    </div>
</div>