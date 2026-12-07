/* =========================================================
   CIMBRA · Panel de administración
   - Tooltip de las gráficas (elementos con data-tip="Título|Valor")
   - Búsqueda rápida sobre las tablas con [data-filterable]
   - Fecha de corte y cierre del menú móvil al navegar
   ========================================================= */
(() => {
  'use strict';

  /* ---------- Fecha de corte ---------- */
  const today = document.getElementById('today');
  if (today) {
    const now = new Date();
    today.dateTime = now.toISOString().slice(0, 10);
    today.textContent = now.toLocaleDateString('es-MX', { day: 'numeric', month: 'long', year: 'numeric' });
  }

  /* ---------- Tooltip de gráficas ---------- */
  const tip = document.getElementById('chartTip');
  const tipTitle = tip?.querySelector('.chart-tip__title');
  const tipValue = tip?.querySelector('.chart-tip__value');

  const showTip = (el) => {
    const [title, value] = (el.dataset.tip || '').split('|');
    tipTitle.textContent = title || '';
    tipValue.textContent = value || '';
    const box = (el.querySelector('.col-bar__fill') || el).getBoundingClientRect();
    tip.style.left = `${box.left + box.width / 2}px`;
    tip.style.top = `${box.top}px`;
    tip.hidden = false;
  };

  if (tip) {
    document.querySelectorAll('[data-tip]').forEach((el) => {
      el.addEventListener('mouseenter', () => showTip(el));
      el.addEventListener('mouseleave', () => { tip.hidden = true; });
    });
    window.addEventListener('scroll', () => { tip.hidden = true; }, { passive: true });
  }

  /* ---------- Búsqueda rápida en tablas ---------- */
  const search = document.getElementById('globalSearch');
  const normalize = (s) => s.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();

  const filterTables = () => {
    const q = normalize(search.value.trim());
    document.querySelectorAll('table[data-filterable]').forEach((table) => {
      let visible = 0;
      table.querySelectorAll('tbody tr').forEach((row) => {
        const match = !q || normalize(row.textContent).includes(q);
        row.hidden = !match;
        if (match) visible += 1;
      });
      const empty = table.closest('.card-panel')?.querySelector('.empty');
      empty?.classList.toggle('d-none', visible > 0);
    });
  };

  if (search) {
    search.addEventListener('input', filterTables);

    // Atajo "/" para enfocar la búsqueda; Esc la limpia
    document.addEventListener('keydown', (e) => {
      const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement?.tagName);
      if (e.key === '/' && !typing) {
        e.preventDefault();
        search.focus();
      } else if (e.key === 'Escape' && document.activeElement === search) {
        search.value = '';
        filterTables();
        search.blur();
      }
    });
  }

  /* ---------- Menú móvil: cerrar al elegir una sección ---------- */
  const sidebar = document.getElementById('sidebar');
  sidebar?.querySelectorAll('.nav-item[href^="#"]').forEach((link) => {
    link.addEventListener('click', () => {
      if (window.bootstrap && window.matchMedia('(max-width: 991.98px)').matches) {
        window.bootstrap.Offcanvas.getInstance(sidebar)?.hide();
      }
    });
  });
})();
