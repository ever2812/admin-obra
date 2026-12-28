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
          <a class="<?php echo $clase_dashboard; ?>" href="../dashboard/" aria-current="page"><i class="bi bi-grid-1x2" aria-hidden="true"></i>Resumen</a>
          <a class="<?php echo $clase_entrada; ?>" href="../entradas/"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i>Entradas<span class="nav-item__count">8</span></a>
          <a class="<?php echo $clase_inventario; ?>" href="../inventario/"><i class="bi bi-box-seam" aria-hidden="true"></i>Inventario</a>
          <a class="<?php echo $clase_resguardo; ?>" href="../resguardos/"><i class="bi bi-shield-check" aria-hidden="true"></i>Resguardos<span class="nav-item__count nav-item__count--warn">3</span></a>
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