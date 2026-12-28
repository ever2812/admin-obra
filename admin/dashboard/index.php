<?php
/**
 * CIMBRA · Control de resguardos de cimbra metálica
 * Panel de administración — Resumen (dashboard)
 *
 * Vista estática con datos de ejemplo. Para integrarla:
 *  1. Valide la sesión al inicio de este archivo (redirija a ../login.php si no existe).
 *  2. Sustituya las filas de cada tabla por un foreach sobre los datos de la API (../api/).
 *  3. Las columnas de la gráfica semanal leen su altura de --h y su valor de data-value.
 */
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0E141C">
  <title>Resumen · CIMBRA — Control de resguardos</title>

  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23E9A23B'/%3E%3Cpath d='M8 11h16M8 16h16M8 21h10' stroke='%2311171F' stroke-width='2.6' stroke-linecap='round'/%3E%3C/svg%3E">

  <!-- Tipografías -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 + iconos -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-page">

  <div class="admin-shell">

    
    <?php
        $clase_dashboard='nav-item is-active';
        $clase_entrada ='nav-item';
        $clase_inventario='nav-item';
        $clase_resguardo='nav-item';

        include '../nav/nav.php'; ?>

    <!-- ============ Contenido ============ -->
    <div class="main">

      <header class="topbar">
        <button class="topbar__menu d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Abrir menú">
          <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        <label class="search" for="globalSearch">
          <i class="bi bi-search" aria-hidden="true"></i>
          <input type="search" id="globalSearch" placeholder="Buscar en las tablas: material, folio, responsable…" autocomplete="off">
          <kbd class="d-none d-md-inline">/</kbd>
        </label>

        <div class="topbar__right">
          <span class="status d-none d-md-inline-flex">
            <span class="status__dot" aria-hidden="true"></span>
            Obra Torre Norte · Almacén central
          </span>
          <button class="icon-btn" type="button" aria-label="Notificaciones, 3 resguardos por vencer">
            <i class="bi bi-bell" aria-hidden="true"></i>
            <span class="icon-btn__badge" aria-hidden="true"></span>
          </button>
        </div>
      </header>

      <main class="content">

        <!-- Encabezado -->
        <section class="page-head reveal">
          <div>
            <p class="eyebrow eyebrow--dark"><span aria-hidden="true"></span>Resumen de obra</p>
            <h1 class="page-title">Resumen <em>General</em></h1>
            <p class="page-sub">Corte al <time id="today" datetime="2026-12-06">6 de diciembre de 2026</time> · Entradas, existencias y resguardos vigentes.</p>
          </div>
          <div class="page-head__actions">
            <button class="btn btn-quiet" type="button"><i class="bi bi-download" aria-hidden="true"></i>Exportar</button>
            <button class="btn btn-ink" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i>Registrar entrada</button>
          </div>
        </section>

        <!-- Indicadores -->
        <section class="row g-3 kpis reveal-2" aria-label="Indicadores principales">
          <div class="col-6 col-xl-3">
            <article class="kpi">
              <p class="kpi__label"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>Entradas · últimas 4 semanas</p>
              <p class="kpi__value">1,284 <small>pz</small></p>
              <p class="kpi__delta is-up"><i class="bi bi-arrow-up-right" aria-hidden="true"></i>+28% vs. las 4 semanas previas</p>
            </article>
          </div>
          <div class="col-6 col-xl-3">
            <article class="kpi">
              <p class="kpi__label"><span class="swatch swatch--stock" aria-hidden="true"></span>En stock</p>
              <p class="kpi__value">3,410 <small>pz</small></p>
              <p class="kpi__meta">Disponible en almacén · 24 claves</p>
            </article>
          </div>
          <div class="col-6 col-xl-3">
            <article class="kpi">
              <p class="kpi__label"><span class="swatch swatch--resguardo" aria-hidden="true"></span>En resguardo</p>
              <p class="kpi__value">2,186 <small>pz</small></p>
              <p class="kpi__meta">En 14 resguardos activos</p>
            </article>
          </div>
          <div class="col-6 col-xl-3">
            <article class="kpi kpi--alert">
              <p class="kpi__label"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Por vencer o vencidos</p>
              <p class="kpi__value">3 <small>resguardos</small></p>
              <p class="kpi__meta">1 vencido · 2 vencen en ≤ 3 días</p>
            </article>
          </div>
        </section>

        <!-- Gráficas -->
        <section class="row g-3 mt-0">
          <div class="col-12 col-xl-7">
            <article class="card-panel h-100">
              <header class="card-panel__head">
                <div>
                  <h2 class="card-panel__title">Distribución del inventario</h2>
                  <p class="card-panel__sub">5,908 piezas de cimbra y accesorios registradas</p>
                </div>
              </header>

              <div class="dist" role="img" aria-label="En stock 3,410 piezas (57.7%), en resguardo 2,186 (37.0%), en mantenimiento 312 (5.3%)">
                <div class="dist__bar">
                  <span class="dist__seg dist__seg--stock" style="--w:57.7%" data-tip="En stock|3,410 pz · 57.7%"></span>
                  <span class="dist__seg dist__seg--resguardo" style="--w:37.0%" data-tip="En resguardo|2,186 pz · 37.0%"></span>
                  <span class="dist__seg dist__seg--mant" style="--w:5.3%" data-tip="En mantenimiento|312 pz · 5.3%"></span>
                </div>
              </div>

              <ul class="legend">
                <li><span class="swatch swatch--stock" aria-hidden="true"></span><span class="legend__name">En stock</span><span class="legend__val">3,410</span><span class="legend__pct">57.7%</span></li>
                <li><span class="swatch swatch--resguardo" aria-hidden="true"></span><span class="legend__name">En resguardo</span><span class="legend__val">2,186</span><span class="legend__pct">37.0%</span></li>
                <li><span class="swatch swatch--mant" aria-hidden="true"></span><span class="legend__name">En mantenimiento</span><span class="legend__val">312</span><span class="legend__pct">5.3%</span></li>
              </ul>
            </article>
          </div>

          <div class="col-12 col-xl-5">
            <article class="card-panel h-100">
              <header class="card-panel__head">
                <div>
                  <h2 class="card-panel__title">Entradas por semana</h2>
                  <p class="card-panel__sub">Piezas recibidas · últimas 8 semanas</p>
                </div>
              </header>

              <div class="cols" role="img" aria-label="Entradas semanales: 120, 180, 96, 240, 310, 285, 402 y 287 piezas en la semana actual">
                <div class="cols__grid" aria-hidden="true">
                  <span data-tick="400"></span><span data-tick="200"></span><span data-tick="0"></span>
                </div>
                <div class="cols__plot">
                  <div class="col-bar" style="--h:30%"  data-tip="13 – 19 oct|120 pz"><span class="col-bar__fill"></span><span class="col-bar__x">13 oct</span></div>
                  <div class="col-bar" style="--h:45%"  data-tip="20 – 26 oct|180 pz"><span class="col-bar__fill"></span><span class="col-bar__x">20</span></div>
                  <div class="col-bar" style="--h:24%"  data-tip="27 oct – 2 nov|96 pz"><span class="col-bar__fill"></span><span class="col-bar__x">27</span></div>
                  <div class="col-bar" style="--h:60%"  data-tip="3 – 9 nov|240 pz"><span class="col-bar__fill"></span><span class="col-bar__x">3 nov</span></div>
                  <div class="col-bar" style="--h:77.5%" data-tip="10 – 16 nov|310 pz"><span class="col-bar__fill"></span><span class="col-bar__x">10</span></div>
                  <div class="col-bar" style="--h:71.25%" data-tip="17 – 23 nov|285 pz"><span class="col-bar__fill"></span><span class="col-bar__x">17</span></div>
                  <div class="col-bar" style="--h:100.5%" data-tip="24 – 30 nov|402 pz"><span class="col-bar__val">402</span><span class="col-bar__fill"></span><span class="col-bar__x">24</span></div>
                  <div class="col-bar is-current" style="--h:71.75%" data-tip="1 – 7 dic (en curso)|287 pz"><span class="col-bar__val">287</span><span class="col-bar__fill"></span><span class="col-bar__x">1 dic</span></div>
                </div>
              </div>
            </article>
          </div>
        </section>



        <footer class="content__footer">
          <span>© 2026 CIMBRA · Uso interno</span>
          <span>Datos de ejemplo · Conecte la vista a <code>api/</code></span>
        </footer>
      </main>
    </div>
  </div>

  <!-- Tooltip compartido de las gráficas -->
  <div class="chart-tip" id="chartTip" role="tooltip" hidden>
    <span class="chart-tip__title"></span>
    <span class="chart-tip__value"></span>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
  <script src="../assets/js/admin.js" defer></script>
</body>
</html>
