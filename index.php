<?php
/**
 * CIMBRA · Control de resguardos de cimbra metálica
 * Pantalla de acceso (Bootstrap 5.3)
 *
 * Integración:
 *  1. Apunte el <form> a su controlador (action) o envíelo por fetch desde assets/js/login.js.
 *  2. Agregue el token CSRF dentro del formulario (ver comentario HTML).
 *  3. Reemplace el bloque de demostración del final de assets/js/login.js.
 */
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Acceso al sistema de administración de obra: control de resguardos de cimbras metálicas y accesorios.">
  <meta name="theme-color" content="#0E141C">
  <title>Iniciar sesión · CIMBRA — Control de resguardos</title>

  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23E9A23B'/%3E%3Cpath d='M8 11h16M8 16h16M8 21h10' stroke='%2311171F' stroke-width='2.6' stroke-linecap='round'/%3E%3C/svg%3E">

  <!-- Tipografías -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 + iconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/login.css" rel="stylesheet">
</head>
<body class="login-page">

  <main class="container-fluid p-0">
    <div class="row g-0 login-shell">

      <!-- ============ Panel de marca ============ -->
      <aside class="col-lg-6 d-none d-lg-flex brand-panel">
        <div class="brand-panel__inner">

          <header class="brand">
            <a class="brand__link" href="login.php" aria-label="CIMBRA, ir al inicio de sesión">
              <span class="brand__mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4.5 6.5h15M4.5 12h15M4.5 17.5h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
              </span>
              <span class="brand__text">
                <span class="brand__name">ADMIN-OBRA</span>
                <span class="brand__tag">Control de resguardos</span>
              </span>
            </a>
          </header>

          <div class="brand__copy reveal">
            <p class="eyebrow"><span aria-hidden="true"></span>Administración de obra</p>
            <h1 class="brand__title">Cada cosa,<br><em>en su lugar.</em></h1>
            <p class="brand__lead">
              Controle el ingreso, la salida y el resguardo de cimbras metálicas y accesorios.
              Inventario exacto, trazabilidad por movimiento y reportes listos para su obra.
            </p>
          </div>

          <div class="brand__foot">
            <ul class="feature-list" aria-label="Beneficios del sistema">
              <li><i class="bi bi-box-seam" aria-hidden="true"></i><span>Inventario</span></li>
              <li><i class="bi bi-shield-check" aria-hidden="true"></i><span>Resguardos</span></li>
              <li><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Reportes</span></li>
            </ul>
            <!-- <p class="brand__secure">
              <i class="bi bi-lock" aria-hidden="true"></i>
              Conexión cifrada · Acceso exclusivo para personal autorizado
            </p> -->
            <p class="brand__legal">© 2026 CIMBRA · Sistema interno de administración de obra</p>
          </div>

        </div>

        <!-- Ilustración técnica de referencia -->
        <svg class="blueprint" viewBox="0 0 560 330" fill="none" aria-hidden="true" focusable="false">
          <path class="bp-line" d="M8 300h544" stroke-dasharray="2 6"/>

          <g class="bp-line">
            <rect x="44" y="206" width="74" height="94" rx="1"/>
            <path d="M44 230h74M44 254h74M44 278h74"/>

            <rect x="126" y="178" width="58" height="122" rx="1"/>
            <path d="M126 208h58M126 238h58M126 268h58"/>

            <rect x="192" y="152" width="92" height="148" rx="1"/>
            <path d="M192 188h92M192 224h92M192 260h92"/>
            <path d="M200 152v148M238 152v148M276 152v148" stroke-dasharray="3 5" opacity=".55"/>

            <rect x="298" y="196" width="62" height="104" rx="1"/>
            <path d="M298 226h62M298 256h62M298 286h62"/>

            <rect x="372" y="164" width="80" height="136" rx="1"/>
            <path d="M372 200h80M372 236h80M372 272h80"/>
            <path d="M412 164v136" stroke-dasharray="3 5" opacity=".55"/>

            <rect x="462" y="210" width="54" height="90" rx="1"/>
            <path d="M462 234h54M462 258h54M462 282h54"/>

            <path d="M284 190l54 110" opacity=".7"/>
            <path d="M300 200l38 100" opacity=".3"/>
            <path d="M52 306h58M300 306h58" stroke-dasharray="1 3"/>
          </g>

          <g class="bp-accent">
            <path d="M192 116h92"/>
            <path d="M192 111v10M284 111v10"/>
            <circle cx="284" cy="152" r="3.5"/>
          </g>
          <text class="bp-label" x="215" y="108">1.20 m</text>

          <g class="bp-accent">
            <path d="M532 152v148"/>
            <path d="M527 152h10M527 300h10"/>
          </g>
          <text class="bp-label" x="504" y="142">2.40</text>
        </svg>
      </aside>

      <!-- ============ Panel de acceso ============ -->
      <section class="col-12 col-lg-6 form-panel">

        <div class="form-panel__top d-none d-sm-flex">
          <span class="status">
            <span class="status__dot" aria-hidden="true"></span>
            Sistema operativo
          </span>
          <a class="link-quiet" href="mailto:soporte@constructora.com?subject=Soporte%20CIMBRA">
            <i class="bi bi-question-circle" aria-hidden="true"></i>
            Soporte de obra
          </a>
        </div>

        <div class="form-panel__body">
          <div class="login-card reveal-2">

            <!-- Marca en móvil -->
            <a class="brand brand--mobile d-lg-none" href="" aria-label="CIMBRA, ir al inicio de sesión">
              <span class="brand__mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                  <path d="M4.5 6.5h15M4.5 12h15M4.5 17.5h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
              </span>
              <span class="brand__text">
                <span class="brand__name">ADMIN-OBRA</span>
                <span class="brand__tag">Control de resguardos</span>
              </span>
            </a>

            <p class="eyebrow eyebrow--dark"><span aria-hidden="true"></span>Acceso al sistema</p>
            <h2 class="login-title">Bienvenido de nuevo</h2>
            <p class="login-sub">Ingrese sus credenciales para administrar los resguardos de la obra.</p>

            <form id="loginForm" class="mt-4" action="#" method="post" novalidate>
              <!-- Integre su token CSRF:
                   <input type="hidden" name="_token" value="TOKEN_CSRF"> -->

              <div id="loginError" class="login-error d-none" role="alert" aria-live="assertive">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                <span></span>
              </div>

              <div class="mb-3">
                <label class="form-label" for="usuario">Usuario o correo corporativo</label>
                <div class="field">
                  <i class="bi bi-person field__icon" aria-hidden="true"></i>
                  <input class="form-control" type="text" id="usuario" name="usuario"
                         placeholder="nombre@constructora.com" autocomplete="username"
                         inputmode="email" autocapitalize="none" spellcheck="false" required>
                  <div class="invalid-feedback">Ingrese su usuario o correo corporativo.</div>
                </div>
              </div>

              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-baseline">
                  <label class="form-label" for="password">Contraseña</label>
                  <a class="link-sm" href="#">¿Olvidó su contraseña?</a>
                </div>
                <div class="field">
                  <i class="bi bi-lock field__icon" aria-hidden="true"></i>
                  <input class="form-control" type="password" id="password" name="password"
                         placeholder="Su contraseña" autocomplete="current-password" required>
                  <button class="field__toggle" type="button" id="togglePassword"
                          aria-label="Mostrar contraseña" aria-pressed="false">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                  <div class="invalid-feedback">Ingrese su contraseña para continuar.</div>
                  <p class="caps-hint d-none" id="capsHint" aria-live="polite">
                    <i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Bloq Mayús está activado
                  </p>
                </div>
              </div>

              <div class="form-options">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                  <label class="form-check-label" for="remember">Mantener mi sesión</label>
                </div>
              </div>

              <button class="btn btn-login w-100 mt-4" type="submit" id="submitBtn">
                <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                <span class="btn-login__label">Iniciar sesión</span>
                <i class="bi bi-arrow-right btn-login__icon" aria-hidden="true"></i>
              </button>

              <!-- <div class="divider"><span>o</span></div> -->

<!-- 
              <p class="form-help">
                ¿No tiene acceso? <a href="#">Solicite credenciales</a> al administrador de obra.
              </p> -->
            </form>
          </div>
        </div>

        <footer class="form-panel__footer">
          <span>© 2026 CIMBRA · Uso interno</span>
          <span>Acceso restringido al personal autorizado de obra</span>
        </footer>

      </section>

    </div>
  </main>

  <!-- Aviso de demostración -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="loginToast" class="toast login-toast" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="7000">
      <div class="toast-body d-flex gap-3">
        <span class="login-toast__icon" aria-hidden="true"><i class="bi bi-check2"></i></span>
        <div>
          <p class="login-toast__title mb-1">Validación correcta</p>
          <p class="login-toast__text mb-0">
            Interfaz lista. Conecte su endpoint de autenticación en <code>assets/js/login.js</code>.
          </p>
        </div>
        <button class="btn-close ms-auto" type="button" data-bs-dismiss="toast" aria-label="Cerrar"></button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
  <script src="assets/js/login.js" defer></script>
</body>
</html>
