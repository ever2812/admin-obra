# CIMBRA · Interfaz de acceso

Pantalla de login para la administración de obra y el control de resguardos de
cimbras metálicas y accesorios.

## Archivos

```
login.php               Pantalla de acceso (marcado + estructura Bootstrap)
assets/css/login.css    Estilos propios sobre Bootstrap 5.3
assets/js/login.js      Validación, mostrar contraseña, Bloq Mayús y demo de envío
```

## Ver la interfaz

Con XAMPP/LAMPP en ejecución:

```
http://localhost/admin-obra/login.php
```

Bootstrap 5.3.3, Bootstrap Icons y las tipografías (Manrope + Instrument Serif)
se cargan por CDN, por lo que la página necesita conexión a internet.

## Integración

1. En `login.php`, cambie el `action="#"` del formulario por su controlador.
2. Agregue el token CSRF en el bloque comentado dentro del formulario.
3. En `assets/js/login.js`, reemplace el bloque marcado como **DEMOSTRACIÓN**
   por el `fetch` real (hay un ejemplo comentado) y redirija al panel de obra.
4. El botón «Acceso con cuenta corporativa» queda listo para conectar su SSO.

## Personalización

Los colores, tipografías, radios y sombras están centralizados en las variables
CSS de `:root` (por ejemplo `--amber`, `--paper`, `--ink-800`).

Puntos de quiebre:

- Escritorio grande: panel de marca + formulario.
- Menos de 992 px: solo formulario, con marca compacta.
- Alturas menores a 820 px: espaciados y titulares compactos para evitar scroll.
- La animación de entrada se desactiva con `prefers-reduced-motion`.
