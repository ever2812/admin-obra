/* =========================================================
   CIMBRA · Entradas — modal "Registrar entrada de material"
   - Carga los catálogos (api/catalogos.php) al abrir el modal por primera vez
   - Filtra los sistemas según la marca elegida
   - Vista previa y validación de la imagen de evidencia
   - Envía el formulario a api/entradas/crear.php y muestra los errores por campo
   ========================================================= */
(() => {
  'use strict';

  const modalEl = document.getElementById('modalEntrada');
  const form = document.getElementById('formEntrada');
  if (!modalEl || !form) return;

  const MAX_BYTES = 5 * 1024 * 1024;
  const TIPOS = ['image/jpeg', 'image/png', 'image/webp'];

  const $ = (id) => document.getElementById(id);
  const alertBox = $('entradaAlert');
  const submitBtn = $('entradaSubmit');
  const marcaSel = $('marca_id');
  const sistemaSel = $('sistema_id');
  const fechaInput = $('fecha_recepcion');
  const fileInput = $('evidencia_imagen');
  const dropzone = $('dropzone');

  let catalogos = null;   // respuesta de api/catalogos.php
  let cargando = null;    // promesa en curso, evita cargas duplicadas
  let previewUrl = null;

  /* ---------- Utilidades ---------- */

  const hoyISO = () => {
    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset()); // fecha local, no UTC
    return d.toISOString().slice(0, 10);
  };

  const showAlert = (msg) => {
    alertBox.querySelector('span').textContent = msg;
    alertBox.classList.remove('d-none');
  };
  const hideAlert = () => alertBox.classList.add('d-none');

  const feedbackOf = (field) =>
    field.closest('[class*="col-"]')?.querySelector('.invalid-feedback');

  // Guarda el mensaje original de cada campo para restaurarlo al limpiar errores
  form.querySelectorAll('.invalid-feedback').forEach((fb) => { fb.dataset.default = fb.textContent; });

  const markInvalid = (field, msg) => {
    const target = field === fileInput ? dropzone : field;
    target.classList.add('is-invalid');
    field.setAttribute('aria-invalid', 'true');
    const fb = feedbackOf(field);
    if (fb && msg) fb.textContent = msg;
  };

  const clearInvalid = (field) => {
    const target = field === fileInput ? dropzone : field;
    target.classList.remove('is-invalid');
    field.removeAttribute('aria-invalid');
    const fb = feedbackOf(field);
    if (fb) fb.textContent = fb.dataset.default || '';
  };

  const fillSelect = (select, items, label, placeholder) => {
    select.replaceChildren(new Option(placeholder, ''));
    items.forEach((it) => select.add(new Option(label(it), it.id)));
  };

  const setBusy = (busy) => {
    submitBtn.disabled = busy || !catalogos;
    submitBtn.querySelector('.spinner-border').classList.toggle('d-none', !busy);
    submitBtn.querySelector('.btn-label').textContent = busy ? 'Guardando…' : 'Guardar entrada';
  };

  /* ---------- Catálogos ---------- */

  const cargarCatalogos = async () => {
    if (catalogos) return;
    if (cargando) return cargando;

    cargando = (async () => {
      try {
        const res = await fetch(form.dataset.apiCatalogos, { headers: { Accept: 'application/json' } });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) throw new Error(data.error || 'No se pudieron cargar los catálogos.');

        fillSelect($('material_id'), data.materiales, (m) => m.descripcion, 'Seleccione el material');
        fillSelect($('unidad_id'), data.unidades, (u) => `${u.clave} · ${u.nombre}`, 'Unidad');
        fillSelect($('medida_id'), data.medidas, (m) => m.nombre, 'Seleccione la medida');
        fillSelect(marcaSel, data.marcas, (m) => m.nombre, 'Seleccione la marca');
        fillSelect($('responsable_id'), data.responsables, (r) => r.nombre, 'Seleccione quién recibió');

        // Con una sola unidad (p. ej. PZ) se preselecciona
        if (data.unidades.length === 1) $('unidad_id').value = String(data.unidades[0].id);

        catalogos = data;
        hideAlert();
      } catch (err) {
        showAlert(`${err.message} Cierre y vuelva a abrir el formulario para reintentar.`);
      } finally {
        cargando = null;
        setBusy(false);
      }
    })();
    return cargando;
  };

  /* ---------- Marca → sistemas ---------- */

  const actualizarSistemas = () => {
    const marcaId = marcaSel.value;
    clearInvalid(sistemaSel);

    if (!marcaId || !catalogos) {
      sistemaSel.replaceChildren(new Option('Elija primero la marca', ''));
      sistemaSel.disabled = true;
      return;
    }

    const propios = catalogos.sistemas.filter((s) => String(s.marca_id) === marcaId);
    if (propios.length === 0) {
      sistemaSel.replaceChildren(new Option('No aplica · la marca no tiene sistemas', ''));
      sistemaSel.disabled = true;
      return;
    }

    fillSelect(sistemaSel, propios, (s) => s.nombre, 'No aplica');
    sistemaSel.disabled = false;
  };

  marcaSel.addEventListener('change', actualizarSistemas);

  /* ---------- Imagen de evidencia ---------- */

  const quitarImagen = () => {
    fileInput.value = '';
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = null;
    dropzone.querySelector('.dropzone__preview').classList.add('d-none');
    dropzone.querySelector('.dropzone__empty').classList.remove('d-none');
    dropzone.classList.remove('has-file');
  };

  const mostrarImagen = (file) => {
    clearInvalid(fileInput);
    if (!TIPOS.includes(file.type)) {
      quitarImagen();
      markInvalid(fileInput, 'Solo se aceptan imágenes JPG, PNG o WEBP.');
      return;
    }
    if (file.size > MAX_BYTES) {
      quitarImagen();
      markInvalid(fileInput, 'La imagen no debe pasar de 5 MB.');
      return;
    }
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = URL.createObjectURL(file);
    dropzone.querySelector('img').src = previewUrl;
    const kb = file.size / 1024;
    dropzone.querySelector('.dropzone__name').textContent =
      `${file.name} · ${kb < 1024 ? `${Math.max(1, Math.round(kb))} KB` : `${(kb / 1024).toFixed(1)} MB`}`;
    dropzone.querySelector('.dropzone__empty').classList.add('d-none');
    dropzone.querySelector('.dropzone__preview').classList.remove('d-none');
    dropzone.classList.add('has-file');
  };

  fileInput.addEventListener('change', () => {
    if (fileInput.files[0]) mostrarImagen(fileInput.files[0]);
    else quitarImagen();
  });

  dropzone.querySelector('.dropzone__remove').addEventListener('click', (e) => {
    e.preventDefault(); // dentro del <label>: no reabrir el selector de archivos
    quitarImagen();
    clearInvalid(fileInput);
  });

  ['dragenter', 'dragover'].forEach((ev) => dropzone.addEventListener(ev, (e) => {
    e.preventDefault();
    dropzone.classList.add('is-drag');
  }));
  ['dragleave', 'drop'].forEach((ev) => dropzone.addEventListener(ev, (e) => {
    e.preventDefault();
    dropzone.classList.remove('is-drag');
  }));
  dropzone.addEventListener('drop', (e) => {
    const file = e.dataTransfer?.files?.[0];
    if (!file) return;
    const dt = new DataTransfer();
    dt.items.add(file);
    fileInput.files = dt.files;
    mostrarImagen(file);
  });

  /* ---------- Validación ---------- */

  form.querySelectorAll('input, select').forEach((field) => {
    field.addEventListener(field.tagName === 'SELECT' ? 'change' : 'input', () => {
      if (field !== fileInput) clearInvalid(field);
    });
  });

  const validar = () => {
    let primero = null;
    form.querySelectorAll('input:not([type="file"]), select').forEach((field) => {
      clearInvalid(field);
      if (field.disabled) return;
      if (field.type !== 'date' && field.value !== field.value.trim()) field.value = field.value.trim();
      if (!field.checkValidity()) {
        markInvalid(field);
        primero ??= field;
      }
    });

    if (fechaInput.value && fechaInput.value > hoyISO()) {
      markInvalid(fechaInput, 'La fecha de recepción no puede ser futura.');
      primero ??= fechaInput;
    }
    if (dropzone.classList.contains('is-invalid')) primero ??= fileInput;

    primero?.focus();
    return !primero;
  };

  /* ---------- Envío ---------- */

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideAlert();
    if (!catalogos || !validar()) return;

    setBusy(true);
    try {
      const res = await fetch(form.dataset.apiCrear, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json' },
      });
      const data = await res.json().catch(() => ({}));

      if (res.ok && data.ok) {
        const material = $('material_id').selectedOptions[0]?.text ?? '';
        const unidad = catalogos.unidades.find((u) => String(u.id) === $('unidad_id').value)?.clave ?? '';
        const toastEl = $('entradaToast');
        toastEl.querySelector('.app-toast__text').textContent =
          `Folio #${data.id} · ${material} · ${$('cantidad').value} ${unidad}`;
        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
        bootstrap.Toast.getOrCreateInstance(toastEl).show();
        document.dispatchEvent(new CustomEvent('entrada:creada', { detail: { id: data.id } }));
        return;
      }

      if (data.errors) {
        let primero = null;
        Object.entries(data.errors).forEach(([name, msg]) => {
          const field = form.elements[name];
          if (field) { markInvalid(field, msg); primero ??= field; }
        });
        primero?.focus();
      }
      showAlert(data.error || 'No se pudo guardar la entrada. Intente de nuevo.');
    } catch {
      showAlert('Sin conexión con el servidor. Revise la red e intente de nuevo.');
    } finally {
      setBusy(false);
    }
  });

  /* ---------- Ciclo de vida del modal ---------- */

  modalEl.addEventListener('show.bs.modal', () => {
    fechaInput.max = hoyISO();
    if (!fechaInput.value) fechaInput.value = hoyISO();
    cargarCatalogos();
  });

  modalEl.addEventListener('shown.bs.modal', () => $('material_id').focus());

  // Al cerrar, el formulario queda limpio para la siguiente captura
  modalEl.addEventListener('hidden.bs.modal', () => {
    form.reset();
    form.querySelectorAll('input, select').forEach(clearInvalid);
    quitarImagen();
    hideAlert();
    actualizarSistemas();
    fechaInput.value = '';
    if (catalogos?.unidades.length === 1) $('unidad_id').value = String(catalogos.unidades[0].id);
  });
})();
