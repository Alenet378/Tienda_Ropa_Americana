<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Custom Google Fonts-->
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600&family=Roboto:wght@300;400;700&display=auto" rel="stylesheet">

  <!-- Favicon -->
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/login/images/favicon/apple-touch-icon.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/login/images/favicon/favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/login/images/favicon/favicon-16x16.png') }}">
  <meta name="theme-color" content="#ffffff">

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{ asset('assets/login/css/libs.bundle.css') }}" />

  <!-- Main CSS -->
  <link rel="stylesheet" href="{{ asset('assets/login/css/theme.bundle.css') }}" />

  <noscript>
    <style>
      .simplebar-content-wrapper {
        overflow: auto;
      }
    </style>
  </noscript>

  <title>Crear Cuenta | Tienda Ropa Americana</title>
</head>

<body class="bg-light">

    <section class="mt-0 overflow-auto min-vh-100 d-flex justify-content-center align-items-center p-4">
        <div class="col col-md-8 col-lg-6 col-xxl-5">
            <!-- Logo-->
            <a class="navbar-brand fw-bold fs-3 flex-shrink-0 order-0 align-self-center justify-content-center d-flex mx-0 px-0 mb-3" href="{{ url('/') }}">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('Lorenas.png') }}" alt="Logo Lorena's" class="img-fluid" style="max-height: 90px;">
                </div>
            </a>

            <div class="shadow-xl p-4 p-lg-5 bg-white">
                <h1 class="text-center fw-bold mb-4 fs-2">Crear Cuenta</h1>

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <!-- Nombre completo -->
                    <div class="form-group mb-3">
                        <label class="form-label" for="register-name">Nombre completo</label>
                        <input type="text"
                               name="nombre"
                               value="{{ old('nombre') }}"
                               class="form-control @error('nombre') is-invalid @enderror"
                               id="register-name"
                               placeholder="Tu nombre y apellido"
                               required autofocus>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Correo electrónico -->
                    <div class="form-group mb-3">
                        <label class="form-label" for="register-email">Correo electrónico</label>
                        <input type="email"
                               name="correo"
                               value="{{ old('correo') }}"
                               class="form-control @error('correo') is-invalid @enderror"
                               id="register-email"
                               placeholder="nombre@correo.com"
                               required>
                        @error('correo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- DNI y Teléfono en dos columnas -->
                    <div class="row">
                        <div class="col-md-7 form-group mb-3">
                            <label class="form-label" for="register-dni">DNI (sin guiones)</label>
                            <input type="text"
                                   name="dni"
                                   value="{{ old('dni') }}"
                                   maxlength="13"
                                   class="form-control @error('dni') is-invalid @enderror"
                                   id="register-dni"
                                   placeholder="0801199912345"
                                   required>
                            @error('dni')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5 form-group mb-3">
                            <label class="form-label" for="register-telefono">Teléfono</label>
                            <input type="text"
                                   name="telefono"
                                   value="{{ old('telefono') }}"
                                   maxlength="8"
                                   class="form-control @error('telefono') is-invalid @enderror"
                                   id="register-telefono"
                                   placeholder="99887766"
                                   required>
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- RTN (Opcional) -->
                    <div class="form-group mb-3">
                        <label class="form-label" for="register-rtn">RTN <span class="text-muted small">(Opcional - dejar vacío para consumidor final)</span></label>
                        <input type="text"
                               name="rtn"
                               value="{{ old('rtn') }}"
                               maxlength="14"
                               class="form-control @error('rtn') is-invalid @enderror"
                               id="register-rtn"
                               placeholder="08011999123456">
                        @error('rtn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Medidas del cliente (Opcional) -->
                    <div class="border rounded p-3 mb-3 bg-light">
                        <p class="form-label fw-bold mb-1">
                            Medidas corporales <span class="text-muted fw-normal small">(Opcional - en cm)</span>
                        </p>
                        <p class="text-muted small mb-3">
                            Ayúdanos a recomendarte prendas de tu talla exacta. Puedes llenar esto después.
                        </p>

                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <label class="form-label small" for="register-hombro">Hombro</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    name="hombro"
                                    value="{{ old('hombro') }}"
                                    class="form-control form-control-sm @error('hombro') is-invalid @enderror"
                                    id="register-hombro"
                                    placeholder="cm">
                                @error('hombro')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label small" for="register-pecho">Pecho</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    name="pecho"
                                    value="{{ old('pecho') }}"
                                    class="form-control form-control-sm @error('pecho') is-invalid @enderror"
                                    id="register-pecho"
                                    placeholder="cm">
                                @error('pecho')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label small" for="register-cintura">Cintura</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    name="cintura"
                                    value="{{ old('cintura') }}"
                                    class="form-control form-control-sm @error('cintura') is-invalid @enderror"
                                    id="register-cintura"
                                    placeholder="cm">
                                @error('cintura')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label small" for="register-largo">Largo</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    name="largo"
                                    value="{{ old('largo') }}"
                                    class="form-control form-control-sm @error('largo') is-invalid @enderror"
                                    id="register-largo"
                                    placeholder="cm">
                                @error('largo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="form-group mb-3">
                        <label for="register-password" class="form-label">Contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="register-password"
                               placeholder="Mínimo 8 caracteres"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirmar contraseña -->
                    <div class="form-group mb-3">
                        <label for="register-password-confirm" class="form-label">Confirmar contraseña</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               id="register-password-confirm"
                               placeholder="Repite tu contraseña"
                               required>
                    </div>

                    <button type="submit" class="btn btn-dark d-block w-100 my-4">Registrarse</button>
                </form>

                <p class="d-block text-center text-muted mb-0">
                    ¿Ya tienes cuenta? <a class="text-muted" href="{{ route('login') }}">Inicia sesión</a>
                </p>
            </div>
        </div>
    </section>

    <!-- Vendor JS -->
    <script src="{{ asset('assets/login/js/vendor.bundle.js') }}"></script>

    <!-- Theme JS -->
    <script src="{{ asset('assets/login/js/theme.bundle.js') }}"></script>
</body>

</html>
