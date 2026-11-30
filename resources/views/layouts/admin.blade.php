<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo') | Admin</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/admin/assets/favicon/favicon-32x32.png') }}">

    <!-- Estilos de librerías -->
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/simplebar/css/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/vendors/simplebar.css') }}">

    <!-- Estilos principales -->
    <link href="{{ asset('assets/admin/css/style.css') }}" rel="stylesheet">
    @stack('estilos')

    <script src="{{ asset('assets/admin/js/config.js') }}"></script>
    <script src="{{ asset('assets/admin/js/color-modes.js') }}"></script>
</head>
<body>
    @include('partials.admin.sidebar')

    <div class="wrapper d-flex flex-column min-vh-100">
        @include('partials.admin.header')

        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                @yield('contenido')
            </div>
        </div>

        <footer class="footer px-4">
            <div>Tienda de Ropa Americana &copy; 2026</div>
        </footer>
    </div>

    <!-- CoreUI y plugins -->
    <script src="{{ asset('assets/admin/vendors/@coreui/coreui/js/coreui.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/simplebar/js/simplebar.min.js') }}"></script>
    @stack('scripts')
</body>
</html>