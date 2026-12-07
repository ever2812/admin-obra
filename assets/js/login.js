/* =========================================================
   CIMBRA · Control de resguardos
   Pantalla de acceso — interacción
   ========================================================= */

(() => {
  'use strict';

  const form = document.getElementById('loginForm');
  if (!form) return;

  const password = document.getElementById('password');
  const toggle = document.getElementById('togglePassword');
  const capsHint = document.getElementById('capsHint');
  const submitBtn = document.getElementById('submitBtn');
  const submitLabel = submitBtn.querySelector('.btn-login__label');
  const submitIcon = submitBtn.querySelector('.btn-login__icon');
  const submitSpinner = submitBtn.querySelector('.spinner-border');
  const toastEl = document.getElementById('loginToast');
  const loginToast = toastEl && window.bootstrap ? new bootstrap.Toast(toastEl) : null;
  const errorBox = document.getElementById('loginError');

  /* Estado de carga del botón */
  const setLoading = (loading) => {
    submitBtn.disabled = loading;
    submitLabel.textContent = loading ? 'Verificando…' : 'Iniciar sesión';
    submitSpinner.classList.toggle('d-none', !loading);
    submitIcon.classList.toggle('d-none', loading);
  };

  /* Error de autenticación (credenciales incorrectas, sin conexión, etc.) */
  const showError = (message) => {
    if (!errorBox) return;
    errorBox.querySelector('span').textContent = message || 'No fue posible iniciar sesión. Intente nuevamente.';
    errorBox.classList.remove('d-none');
    setLoading(false);
  };

  const hideError = () => {
    if (errorBox) errorBox.classList.add('d-none');
  };

  /* Mostrar / ocultar contraseña */
  if (toggle && password) {
    toggle.addEventListener('click', () => {
      const visible = password.type === 'text';
      password.type = visible ? 'password' : 'text';
      toggle.setAttribute('aria-pressed', String(!visible));
      toggle.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
      toggle.querySelector('.bi').className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
      password.focus({ preventScroll: true });
      password.setSelectionRange(password.value.length, password.value.length);
    });
  }

  /* Aviso de Bloq Mayús */
  if (capsHint && password) {
    const updateCaps = (event) => {
      const active = typeof event.getModifierState === 'function' && event.getModifierState('CapsLock');
      capsHint.classList.toggle('d-none', !active);
    };
    password.addEventListener('keydown', updateCaps);
    password.addEventListener('keyup', updateCaps);
    password.addEventListener('blur', () => capsHint.classList.add('d-none'));
  }

  /* Limpiar error al corregir */
  form.querySelectorAll('.form-control').forEach((input) => {
    input.addEventListener('input', () => {
      hideError();
      if (input.classList.contains('is-invalid') && input.checkValidity()) {
        input.classList.remove('is-invalid');
      }
    });
  });

  /* Envío */
  form.addEventListener('submit', (event) => {
    event.preventDefault();

    const fields = Array.from(form.querySelectorAll('.form-control'));

    if (!form.checkValidity()) {
      fields.forEach((input) => input.classList.toggle('is-invalid', !input.checkValidity()));
      const firstInvalid = form.querySelector('.is-invalid');
      if (firstInvalid) firstInvalid.focus();
      return;
    }

    fields.forEach((input) => input.classList.remove('is-invalid'));
    hideError();
    setLoading(true);

    /* ------------------------------------------------------------------
       DEMOSTRACIÓN
       Sustituya este bloque por el envío real, por ejemplo:

       fetch('api/login.php', {
         method: 'POST',
         headers: { 'Content-Type': 'application/json' },
         body: JSON.stringify({
           usuario: form.usuario.value.trim(),
           password: form.password.value,
           remember: form.remember.checked ? 1 : 0
         })
       })
         .then((res) => res.json())
         .then((data) => {
           if (data.ok) { window.location.href = 'panel.php'; return; }
           throw new Error(data.message || 'No fue posible iniciar sesión.');
         })
         .catch((error) => {
           setLoading(false);
           showError(error.message);
         });
    ------------------------------------------------------------------ */

    window.setTimeout(() => {
      setLoading(false);
      if (loginToast) loginToast.show();
    }, 1400);
  });
})();
