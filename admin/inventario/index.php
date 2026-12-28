<?php
/**
 * 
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
        $clase_dashboard='nav-item';
        $clase_entrada ='nav-item';
        $clase_inventario='nav-item is-active';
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
            <h1 class="page-title">Inventario <em>General</em></h1>
            <p class="page-sub">Corte al <time id="today" datetime="2026-12-06">6 de diciembre de 2026</time> · Entradas, existencias y resguardos vigentes.</p>
          </div>
          <div class="page-head__actions">
            <button class="btn btn-quiet" type="button"><i class="bi bi-download" aria-hidden="true"></i>Exportar</button>
            <button class="btn btn-ink" type="button"><i class="bi bi-plus-lg" aria-hidden="true"></i>Registrar entrada</button>
          </div>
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
