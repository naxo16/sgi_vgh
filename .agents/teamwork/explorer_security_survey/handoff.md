# Handoff Report — Explorer 2: Security & Transactional Integrity Explorer

## 1. Observation

1. **CSRF Globalmente Desactivado en `app/Config/Filters.php`**:
   - Líneas 74–78:
     ```php
     public array $globals = [
         'before' => [
             // 'honeypot',
             // 'csrf',
             // 'invalidchars',
         ],
     ```
   - Línea 29: `'custom_csrf' => \App\Filters\CSRFFilter::class,` no está asignado a ninguna ruta en `Routes.php` ni a `Filters.php`.
   - `app/Filters/CSRFFilter.php` líneas 24–26 valida `$request->getPost('csrf_token')`, mientras que `Config\Security::$tokenName` está fijado en `'csrf_test_name'`.

2. **Falta de CSRF en Rutas Clave y Error de Bloqueo en Sectores (`app/Config/Routes.php`, `app/Views/sectores/`)**:
   - `app/Config/Routes.php`:
     - Línea 11: `$routes->post('/authenticate', 'Home::authenticate');` — No tiene filtro CSRF.
     - Líneas 83–90: Grupo `api/insumos` (`movimiento-stock`, `eliminarApi`, `movimiento`) — No tiene filtro CSRF.
     - Líneas 57, 59: `/sectores/guardar` y `/sectores/actualizar/(:num)` tienen `['filter' => 'csrf']`.
   - `app/Views/sectores/crear.php` (Línea 14) y `app/Views/sectores/editar.php` (Línea 14):
     - Usan `form_open()`.
     - Según `vendor/codeigniter4/framework/system/Helpers/form_helper.php` líneas 63–67, `form_open()` solo inyecta el campo CSRF si `'csrf'` está en `$globals['before']`. Al no estarlo, el formulario se envía sin token y el servidor responde con error 403 Forbidden.

3. **InsumoController Invalida Peticiones Legítimas**:
   - `app/Controllers/InsumoController.php` Líneas 71 y 120:
     `if (!$this->validate(['csrf_token' => 'required'])) { return redirect()->back()->with('error', 'Token de seguridad inválido'); }`
   - Los formularios en `insumos/crear.php` (Línea 15) y `insumos/editar.php` (Línea 25) generan `name="csrf_test_name"`, por lo que la validación falla siempre.

4. **Desincronización de Token AJAX tras Petición**:
   - `app/Config/Security.php` Línea 74: `public bool $regenerate = true;`.
   - `app/Views/layouts/main.php` Líneas 189–194: `$.ajaxSetup` lee `meta[name="csrf-token"]` una sola vez al cargar la página.
   - Ningún controlador ni script de frontend actualiza la etiqueta meta ni lee la cookie regenerada tras un POST/DELETE, provocando que la siguiente llamada AJAX falle con 403.

5. **Deficiencias de CSP y SecureHeaders**:
   - `app/Config/App.php` Línea 201: `public bool $CSPEnabled = false;`.
   - `app/Views/layouts/main.php` Línea 9 y `app/Views/login.php` Línea 9 contienen `<meta http-equiv="Content-Security-Policy" content="... frame-ancestors 'self'; script-src 'self' 'unsafe-inline' ...">`.
   - La especificación W3C CSP prohíbe `frame-ancestors` en etiquetas `<meta>`, siendo ignorado por navegadores modernos.
   - Se incluye `'unsafe-inline'` y orígenes amplios de CDNs públicas.

6. **Vulnerabilidades de XSS Contextual en PHP y DOM**:
   - `app/Views/layouts/main.php` Líneas 140 y 150:
     `<?= session()->getFlashdata('success') ?>` y `<?= session()->getFlashdata('error') ?>` sin `esc()`.
   - `app/Views/usuarios/index.php` Líneas 94 y 100:
     `onclick="cambiarEstado(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>', ...)"` y `onclick="confirmarEliminacion(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>')"` sin escape de JavaScript.
   - `app/Views/personal/index.php` Línea 91:
     `onclick="confirmDelete('...', '¿Está seguro de eliminar a <?= sanitize_output($persona['nombre_completo']) ?>?')"`. El navegador decodifica `&#039;` antes de ejecutar JS, rompiendo la sintaxis en apóstrofes (`O'Connor`).
   - `app/Views/sectores/index.php` (Líneas 215–269), `app/Views/insumos/index.php` (Líneas 293–345), `app/Views/labores/index.php` (Líneas 250–290):
     Interpolación directa de campos en `tbody.innerHTML` sin invocar `window.vghEscape()`.

7. **Falta de Atomicidad y Omisión de Descuento de Stock**:
   - `app/Controllers/LaborController.php` Líneas 198–236: Mezcla `transStart()` / `transComplete()` con `transRollback()` manual en `catch`. No define `transStrict(true)`.
   - `app/Models/LaborInsumoModel.php` Línea 84: `agregarInsumoALabor()` únicamente inserta en `labores_insumos`. **No descuenta stock** en `insumos`.
   - `app/Controllers/LaborController.php` Líneas 271–304 (`actualizar`) y 309–329 (`eliminar`): No tienen transacciones ni actualización de stock de insumos.
   - `app/Models/InsumoModel.php` Líneas 218–228: `registrarMovimientoStock()` retorna un array mockeado con `rand(1000, 9999)` sin escribir en la base de datos.
   - `database_schema.sql`: No existe tabla de kardex ni movimientos de inventario.

8. **Inconsistencia de Reset 62.5% en Login**:
   - `public/assets/css/login.css` no declara `html { font-size: 62.5%; }`, provocando que las medidas `rem` se sobredimensionen un 160% en móviles frente al resto del sistema.

---

## 2. Logic Chain

1. **De Obs 1 y 2 a Fallo de Creación de Sectores**:
   - Dado que `'csrf'` está comentado en `$globals['before']`, `form_open()` no incluye campos ocultos CSRF (Obs 1 y 2).
   - Dado que `/sectores/guardar` requiere `['filter' => 'csrf']` (Obs 2), cualquier envío del formulario legítimo desde `sectores/crear.php` no contiene token CSRF.
   - Por tanto, el servidor rechaza toda creación legítima de sectores con un error HTTP 403 Forbidden.

2. **De Obs 1 y 3 a Bloqueo de Gestión de Insumos**:
   - En `InsumoController`, los métodos `guardar` y `actualizar` validan que exista un campo POST llamado `csrf_token` (Obs 3).
   - Las vistas de insumos utilizan `csrf_field()`, el cual genera un campo con el nombre configurado en `Security::$tokenName` (`csrf_test_name`) (Obs 1 y 3).
   - Como `csrf_token` nunca viene en el POST, la validación falla siempre y redirige con "Token de seguridad inválido", haciendo imposible registrar o actualizar insumos.

3. **De Obs 1 y 4 a Fallas en Peticiones AJAX Repetidas**:
   - El sistema regenera el token en cada mutación (`$regenerate = true`) (Obs 4).
   - Tras el primer AJAX exitoso, la cookie en el cliente cambia, pero la etiqueta `<meta name="csrf-token">` mantiene el hash anterior (Obs 4).
   - Cualquier petición AJAX posterior toma el token obsoleto de la etiqueta meta, mismatching con la cookie, desencadenando un 403 CSRF.

4. **De Obs 6 a Ejecución de XSS**:
   - Los datos en `tbody.innerHTML` no pasan por `window.vghEscape()` (Obs 6).
   - Un registro en la base de datos que contenga `<img src=x onerror=...>` será inyectado directamente como HTML en el DOM del navegador, ejecutando script arbitrario.
   - Los eventos `onclick` con cadenas PHP sin escape de JS decodifican apóstrofes o inyectan caracteres de escape, permitiendo manipulación del contexto de ejecución JS.

5. **De Obs 7 a Incoherencia en Cuaderno de Campo y Bodega**:
   - Las labores se registran en `labores`, pero el inventario en `insumos` nunca se reduce porque `agregarInsumoALabor()` sólo inserta en la tabla pivote y no ejecuta un `UPDATE insumos SET stock = stock - ?` (Obs 7).
   - Al no existir transacciones atómicas con bloqueo pesimista (`FOR UPDATE`), múltiples peticiones simultáneas pueden sobrepasar el stock físico sin control.

---

## 3. Caveats

- **Pruebas de Carga Concurrente**: No se ejecutaron simulaciones de concurrencia multihilo sobre PostgreSQL para medir contención de bloqueos (`SELECT FOR UPDATE`), ya que el entorno actual es de investigación en modo desarrollo.
- **Rutas de Terceros / APIs Externas**: `ApiIntegration.php` contiene una clave estática hardcodeada (`TechCore_Super_Secret_Key_2026`), pero dicha ruta no se encuentra activada en `Routes.php`. Si se habilita a futuro, requerirá migrar el secreto a `.env` y aplicar autenticación HMAC/Bearer con validación de IP.

---

## 4. Conclusion

El sistema VGH SGI presenta un diseño visual robusto y consultas SQL bien estructuradas, pero su capa de seguridad e integridad de datos sufre de desarticulación entre configuración, controladores y vistas:
1. **CSRF está roto funcionalmente** en Sectores e Insumos, y deshabilitado a nivel global y en endpoints clave.
2. **CSP es inoperante** contra Clickjacking en `<meta>` y permisiva con `'unsafe-inline'`.
3. **Existen brechas de XSS** en vistas de lista AJAX y atributos de eventos.
4. **La integridad transaccional de bodega es inexistente**: el inventario nunca se descuenta de forma persistente ni atómica.

Las remediaciones documentadas en `survey_security.md` permitirán corregir estas vulnerabilidades de forma precisa sin romper la compatibilidad operativa con PHP 8.4 y PostgreSQL.

---

## 5. Verification Method

Para verificar independientemente estos hallazgos:
1. **Verificar estado de pruebas PHPUnit**:
   ```powershell
   .\vendor\bin\phpunit --no-coverage
   ```
   (Comprueba que las aserciones de sanidad de la app sigan pasando).
2. **Verificar ausencia de campo CSRF en Sectores**:
   Inspeccionar `app/Views/sectores/crear.php` (Línea 14) y verificar que no existe `csrf_field()`. Comprobar `form_open()` en `vendor/codeigniter4/framework/system/Helpers/form_helper.php` líneas 63–67 para constatar que requiere `'csrf'` en `$globals['before']`.
3. **Verificar discrepancia de token en Insumos**:
   Revisar `app/Controllers/InsumoController.php` líneas 71 y 120 frente a `app/Config/Security.php` línea 36 (`$tokenName = 'csrf_test_name'`).
4. **Verificar omisión de descuento en Labores**:
   Inspeccionar `app/Models/LaborInsumoModel.php` líneas 84–93 y confirmar que no existe sentencia de actualización sobre la tabla `insumos`.
5. **Condición de Invalidación**:
   Este reporte se considerará invalidado si se demuestra que `form_open()` genera tokens CSRF sin estar `'csrf'` en `$globals['before']`, o si existe un trigger en PostgreSQL que descuente stock automáticamente desde `labores_insumos` (ambos desmentidos en las observaciones directas de esta auditoría).
