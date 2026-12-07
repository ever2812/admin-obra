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
  <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-page">

  <div class="admin-shell">

    <!-- ============ Barra lateral (fija en escritorio, offcanvas en móvil) ============ -->
    <aside class="sidebar offcanvas-lg offcanvas-start" id="sidebar" tabindex="-1" aria-label="Navegación principal">
      <div class="sidebar__inner">

        <div class="sidebar__head">
          <a class="brand__link" href="dashboard.php" aria-label="CIMBRA, ir al resumen">
            <span class="brand__mark" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none">
                <path d="M4.5 6.5h15M4.5 12h15M4.5 17.5h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </span>
            <span class="brand__text">
              <span class="brand__name">CIMBRA</span>
              <span class="brand__tag">Control de resguardos</span>
            </span>
          </a>
          <button class="sidebar__close d-lg-none" type="button" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Cerrar menú">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
          </button>
        </div>

        <nav class="nav-group">
          <p class="nav-group__label">General</p>
          <a class="nav-item is-active" href="dashboard.php" aria-current="page"><i class="bi bi-grid-1x2" aria-hidden="true"></i>Resumen</a>
          <a class="nav-item" href="#entradas"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>Entradas<span class="nav-item__count">8</span></a>
          <a class="nav-item" href="#stock"><i class="bi bi-box-seam" aria-hidden="true"></i>Inventario</a>
          <a class="nav-item" href="#resguardos"><i class="bi bi-shield-check" aria-hidden="true"></i>Resguardos<span class="nav-item__count nav-item__count--warn">3</span></a>
        </nav>

        <nav class="nav-group">
          <p class="nav-group__label">Catálogos</p>
          <a class="nav-item" href="#"><i class="bi bi-buildings" aria-hidden="true"></i>Obras y frentes</a>
          <a class="nav-item" href="#"><i class="bi bi-people" aria-hidden="true"></i>Personal</a>
          <a class="nav-item" href="#"><i class="bi bi-truck" aria-hidden="true"></i>Proveedores</a>
          <a class="nav-item" href="#"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i>Reportes</a>
        </nav>

        <div class="sidebar__foot">
          <div class="user-card">
            <span class="user-card__avatar" aria-hidden="true">JR</span>
            <span class="user-card__text">
              <span class="user-card__name">Jorge Ramírez</span>
              <span class="user-card__role">Almacenista de obra</span>
            </span>
            <a class="user-card__out" href="../login.php" aria-label="Cerrar sesión" title="Cerrar sesión">
              <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            </a>
          </div>
        </div>

      </div>
    </aside>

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
            <h1 class="page-title">Material <em>en obra</em></h1>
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

        <!-- ============ Entradas de material ============ -->
        <section class="card-panel mt-3" id="entradas" aria-labelledby="t-entradas">
          <header class="card-panel__head">
            <div>
              <h2 class="card-panel__title" id="t-entradas">Entradas de material</h2>
              <p class="card-panel__sub">Recepciones registradas en almacén</p>
            </div>
            <a class="link-sm" href="#">Ver todas</a>
          </header>

          <div class="table-responsive">
            <table class="table data-table" data-filterable>
              <thead>
                <tr>
                  <th scope="col">Folio</th>
                  <th scope="col">Fecha</th>
                  <th scope="col">Material</th>
                  <th scope="col">Origen</th>
                  <th scope="col" class="text-end">Cantidad</th>
                  <th scope="col">Recibió</th>
                  <th scope="col">Estado</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="mono">ENT-0418</td>
                  <td>06 dic 2026</td>
                  <td><span class="item">Panel metálico 0.60 × 1.20 m</span><span class="item__sub">PAN-6012</span></td>
                  <td>Cimbras del Bajío S.A.</td>
                  <td class="text-end num">120 pz</td>
                  <td>J. Ramírez</td>
                  <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Recibido</span></td>
                </tr>
                <tr>
                  <td class="mono">ENT-0417</td>
                  <td>05 dic 2026</td>
                  <td><span class="item">Puntal metálico 3.00 m</span><span class="item__sub">PUN-300</span></td>
                  <td>Devolución · Obra Plaza Sur</td>
                  <td class="text-end num">64 pz</td>
                  <td>J. Ramírez</td>
                  <td><span class="pill pill--review"><i class="bi bi-search" aria-hidden="true"></i>En revisión</span></td>
                </tr>
                <tr>
                  <td class="mono">ENT-0416</td>
                  <td>04 dic 2026</td>
                  <td><span class="item">Moño de amarre 30 cm</span><span class="item__sub">MOÑ-030</span></td>
                  <td>Ferretera Industrial MX</td>
                  <td class="text-end num">500 pz</td>
                  <td>L. Sánchez</td>
                  <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Recibido</span></td>
                </tr>
                <tr>
                  <td class="mono">ENT-0415</td>
                  <td>03 dic 2026</td>
                  <td><span class="item">Esquinero interior 1.20 m</span><span class="item__sub">ESQ-I120</span></td>
                  <td>Cimbras del Bajío S.A.</td>
                  <td class="text-end num">40 de 60 pz</td>
                  <td>L. Sánchez</td>
                  <td><span class="pill pill--warn"><i class="bi bi-hourglass-split" aria-hidden="true"></i>Parcial</span></td>
                </tr>
                <tr>
                  <td class="mono">ENT-0414</td>
                  <td>02 dic 2026</td>
                  <td><span class="item">Viga madrina 2.40 m</span><span class="item__sub">VIG-240</span></td>
                  <td>Devolución · Obra Torre Norte</td>
                  <td class="text-end num">36 pz</td>
                  <td>J. Ramírez</td>
                  <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Recibido</span></td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="empty d-none">Sin coincidencias para la búsqueda.</p>
        </section>

        <!-- ============ Stock + Resguardos ============ -->
        <div class="row g-3 mt-0">

          <!-- Material en stock -->
          <div class="col-12">
            <section class="card-panel h-100" id="stock" aria-labelledby="t-stock">
              <header class="card-panel__head">
                <div>
                  <h2 class="card-panel__title" id="t-stock">Material en stock</h2>
                  <p class="card-panel__sub">Disponible en almacén frente al mínimo de operación</p>
                </div>
                <a class="link-sm" href="#">Inventario completo</a>
              </header>

              <div class="table-responsive">
                <table class="table data-table" data-filterable>
                  <thead>
                    <tr>
                      <th scope="col">Material</th>
                      <th scope="col" class="text-end">Disponible</th>
                      <th scope="col" class="w-level">Nivel vs. mínimo</th>
                      <th scope="col">Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><span class="item">Panel metálico 0.60 × 1.20 m</span><span class="item__sub">PAN-6012 · mín. 300</span></td>
                      <td class="text-end num">842</td>
                      <td><span class="level" style="--v:100%"><span></span></span></td>
                      <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Suficiente</span></td>
                    </tr>
                    <tr>
                      <td><span class="item">Panel metálico 0.30 × 1.20 m</span><span class="item__sub">PAN-3012 · mín. 200</span></td>
                      <td class="text-end num">418</td>
                      <td><span class="level" style="--v:100%"><span></span></span></td>
                      <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Suficiente</span></td>
                    </tr>
                    <tr>
                      <td><span class="item">Moño de amarre 30 cm</span><span class="item__sub">MOÑ-030 · mín. 600</span></td>
                      <td class="text-end num">1,260</td>
                      <td><span class="level" style="--v:100%"><span></span></span></td>
                      <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Suficiente</span></td>
                    </tr>
                    <tr>
                      <td><span class="item">Puntal metálico 3.00 m</span><span class="item__sub">PUN-300 · mín. 150</span></td>
                      <td class="text-end num">132</td>
                      <td><span class="level level--warn" style="--v:88%"><span></span></span></td>
                      <td><span class="pill pill--warn"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Bajo</span></td>
                    </tr>
                    <tr>
                      <td><span class="item">Esquinero interior 1.20 m</span><span class="item__sub">ESQ-I120 · mín. 80</span></td>
                      <td class="text-end num">58</td>
                      <td><span class="level level--warn" style="--v:72%"><span></span></span></td>
                      <td><span class="pill pill--warn"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Bajo</span></td>
                    </tr>
                    <tr>
                      <td><span class="item">Viga madrina 2.40 m</span><span class="item__sub">VIG-240 · mín. 60</span></td>
                      <td class="text-end num">14</td>
                      <td><span class="level level--crit" style="--v:23%"><span></span></span></td>
                      <td><span class="pill pill--crit"><i class="bi bi-x-octagon" aria-hidden="true"></i>Crítico</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <p class="empty d-none">Sin coincidencias para la búsqueda.</p>
            </section>
          </div>

          <!-- Material en resguardo -->
          <div class="col-12">
            <section class="card-panel h-100" id="resguardos" aria-labelledby="t-resguardos">
              <header class="card-panel__head">
                <div>
                  <h2 class="card-panel__title" id="t-resguardos">Material en resguardo</h2>
                  <p class="card-panel__sub">Resguardos activos por responsable y frente de obra</p>
                </div>
                <a class="link-sm" href="#">Ver los 14</a>
              </header>

              <div class="table-responsive">
                <table class="table data-table" data-filterable>
                  <thead>
                    <tr>
                      <th scope="col">Resguardo</th>
                      <th scope="col">Responsable</th>
                      <th scope="col" class="text-end">Piezas</th>
                      <th scope="col">Devolución</th>
                      <th scope="col">Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><span class="item mono">RES-0092</span><span class="item__sub">Torre Norte · Losa nivel 7</span></td>
                      <td><span class="person"><span class="person__avatar" aria-hidden="true">MH</span>Miguel Hernández</span></td>
                      <td class="text-end num">640</td>
                      <td>02 dic 2026</td>
                      <td><span class="pill pill--crit"><i class="bi bi-x-octagon" aria-hidden="true"></i>Vencido</span></td>
                    </tr>
                    <tr>
                      <td><span class="item mono">RES-0095</span><span class="item__sub">Torre Norte · Muros eje C</span></td>
                      <td><span class="person"><span class="person__avatar" aria-hidden="true">AG</span>Ana García</span></td>
                      <td class="text-end num">312</td>
                      <td>08 dic 2026</td>
                      <td><span class="pill pill--warn"><i class="bi bi-clock" aria-hidden="true"></i>Vence en 2 días</span></td>
                    </tr>
                    <tr>
                      <td><span class="item mono">RES-0097</span><span class="item__sub">Plaza Sur · Columnas</span></td>
                      <td><span class="person"><span class="person__avatar" aria-hidden="true">RT</span>Raúl Torres</span></td>
                      <td class="text-end num">186</td>
                      <td>09 dic 2026</td>
                      <td><span class="pill pill--warn"><i class="bi bi-clock" aria-hidden="true"></i>Vence en 3 días</span></td>
                    </tr>
                    <tr>
                      <td><span class="item mono">RES-0098</span><span class="item__sub">Torre Norte · Losa nivel 8</span></td>
                      <td><span class="person"><span class="person__avatar" aria-hidden="true">MH</span>Miguel Hernández</span></td>
                      <td class="text-end num">520</td>
                      <td>20 dic 2026</td>
                      <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Vigente</span></td>
                    </tr>
                    <tr>
                      <td><span class="item mono">RES-0099</span><span class="item__sub">Plaza Sur · Trabes</span></td>
                      <td><span class="person"><span class="person__avatar" aria-hidden="true">SP</span>Sofía Peña</span></td>
                      <td class="text-end num">274</td>
                      <td>23 dic 2026</td>
                      <td><span class="pill pill--ok"><i class="bi bi-check2" aria-hidden="true"></i>Vigente</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <p class="empty d-none">Sin coincidencias para la búsqueda.</p>
            </section>
          </div>
        </div>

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
