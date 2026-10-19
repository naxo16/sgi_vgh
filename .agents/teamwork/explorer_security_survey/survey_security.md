# Informe de Auditoría Técnica: Seguridad OWASP Top 10, Hardening e Integridad Transaccional
**Sistema de Gestión Integral Vitivinícola (VGH SGI)**  
**Célula de Trabajo TI — Viña Gran Hidalgo**  
**Fecha:** Octubre 2026 | **Integrity Mode:** Development | **PHP Version:** 8.4+ | **RDBMS:** PostgreSQL  

---

## Resumen Ejecutivo

Se ha completado una investigación técnica exhaustiva, en modo de sólo lectura, sobre el estado de seguridad, defensividad, protección contra ataques web (OWASP Top 10) e integridad transaccional de la base de datos en VGH SGI.

La auditoría reveló **vulnerabilidades críticas y fallas de diseño estructural** que comprometen la integridad de las sesiones, la coherencia de inventario en bodega y la resistencia ante ataques de Cross-Site Scripting (XSS) y Cross-Site Request Forgery (CSRF). 

### Resumen de Hallazgos Principales:
1. **CSRF Deshabilitado Globalmente y Desincronización de Tokens:** En `app/Config/Filters.php`, el filtro `'csrf'` está comentado en `$globals['before']`. Múltiples rutas POST y DELETE críticas (`/authenticate`, `api/insumos/*`) carecen de protección CSRF. En formularios de sectores (`sectores/crear.php` y `sectores/editar.php`), la ausencia de `csrf_field()` genera un fallo bloqueante 403. Además, con `$regenerate = true` en `Security.php`, no existe mecanismo de refresco de tokens en el frontend tras llamadas AJAX, invalidando solicitudes subsecuentes.
2. **Deficiencias en CSP y Cabeceras de Seguridad:** El motor nativo de CSP de CodeIgniter 4 está desactivado (`$CSPEnabled = false` en `App.php`). La directiva `frame-ancestors 'self'` se intenta aplicar mediante etiquetas `<meta>`, lo cual es inválido según la especificación W3C e ignorado por los navegadores. Además, la CSP incluye `'unsafe-inline'` y comodines de CDNs públicas.
3. **Vulnerabilidades de XSS Contextual (DOM y Reflejado):** Múltiples salidas PHP (`session()->getFlashdata('success')`, `session()->getFlashdata('error')` en `layouts/main.php`) carecen de escape nativo `esc()`. En el frontend, las tablas dinámicas de Sectores, Insumos y Labores inyectan variables no sanitizadas directamente en `innerHTML` y en eventos en línea `onclick="..."` sin invocar `window.vghEscape()` ni `esc(..., 'js')`.
4. **Falta Total de Atomicidad en Deducción de Insumos (Kardex):** La creación de labores (`LaborController::guardar`) sólo inserta registros en la tabla pivote `labores_insumos`, pero **nunca descuenta el stock** en la tabla `insumos`. La edición y eliminación de labores no gestionan stock ni aplican transacciones atómicas de PostgreSQL (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`). La API de stock en `InsumoController::movimientoStockApi()` ejecuta una función simulada (`rand()`) sin persistencia en base de datos.
5. **Inconsistencia de Reset 62.5% en Login CSS:** `public/assets/css/login.css` carece de la regla raíz `html { font-size: 62.5%; }`, lo que provoca que las unidades `rem` se sobredimensionen en un factor de 1.6× en pantallas móviles, arriesgando desbordamientos y recortes visuales.

---

## 1. Auditoría Detallada de Protección CSRF (Cross-Site Request Forgery)

### 1.1 Configuración en `app/Config/Filters.php` y `app/Config/Security.php`

* **Ubicación:** `app/Config/Filters.php` (Líneas 74–78, 107, 118)
  ```php
  74:     public array $globals = [
  75:         'before' => [
  76:             // 'honeypot',
  77:             // 'csrf',
  78:             // 'invalidchars',
  79:         ],
  ```
  **Hallazgo Crítico:** La protección anti-CSRF **está comentada** a nivel global. CodeIgniter 4 no aplica el filtro CSRF de manera uniforme a todas las peticiones POST/PUT/DELETE.

* **Filtro Inutilizado:** En `app/Config/Filters.php` (Línea 29):
  `'custom_csrf' => \App\Filters\CSRFFilter::class,`
  Este alias nunca se asocia a ninguna ruta ni a filtros globales. Además, dentro de `app/Filters/CSRFFilter.php` (Líneas 24–26):
  ```php
  24: $token = $request->getHeaderLine('X-CSRF-TOKEN') ?: $request->getPost('csrf_token');
  ...
  26: $token = $request->getPost('csrf_token');
  ```
  El filtro busca `csrf_token`, mientras que `Config\Security::$tokenName` está configurado como `'csrf_test_name'`. Si se activara, rechazaría formularios estándar que usen `csrf_field()`.

* **Regeneración de Tokens vs AJAX:** En `app/Config/Security.php` (Línea 74):
  `public bool $regenerate = true;`
  Al regenerar el token en cada petición POST/PUT/DELETE, el valor de la cookie `csrf_cookie_name` cambia en el servidor. Sin embargo, no existe ningún mecanismo en el backend para enviar el nuevo token en una cabecera de respuesta o cuerpo JSON, ni en el frontend para actualizar la etiqueta `<meta name="csrf-token">`.

### 1.2 Auditoría de Rutas en `app/Config/Routes.php`

| Ruta | Método | Filtro CSRF Aplicado | Estado de Seguridad | Impacto |
| :--- | :--- | :--- | :--- | :--- |
| `/authenticate` | POST | **Ninguno** | **VULNERABLE** | Login CSRF / Ataques de fuerza bruta desprotegidos. |
| `/personal/guardar` | POST | `csrf` | Protegido | Correcto si el formulario envía token. |
| `/personal/actualizar/(:num)` | POST | `csrf` | Protegido | Correcto si el formulario envía token. |
| `/personal/eliminar/(:num)` | DELETE | `csrf` | Protegido | Requiere token en header o formulario. |
| `/labores/guardar` | POST | `csrf` | Protegido | Formulario envía token. |
| `/labores/actualizar/(:num)` | POST | `csrf` | Protegido | Formulario envía token. |
| `/labores/eliminar/(:num)` | DELETE | `csrf` | Protegido | Requiere token en header o formulario. |
| `/sectores/guardar` | POST | `csrf` | **BLOQUEADO (Bug)** | Vista no genera token; filtro rechaza con 403. |
| `/sectores/actualizar/(:num)` | POST | `csrf` | **BLOQUEADO (Bug)** | Vista no genera token; filtro rechaza con 403. |
| `/sectores/eliminar/(:num)` | DELETE | `csrf` | Protegido | AJAX envía `X-CSRF-TOKEN`. |
| `insumos/*` (Grupo completo) | ALL | `csrf` | **Inconsistente** | Aplica filtro CSRF a rutas GET (`/insumos`, `/insumos/crear`). |
| `api/insumos/movimiento-stock` | POST | **Ninguno** | **VULNERABLE** | Permite alterar existencias de bodega vía CSRF externo. |
| `api/insumos/(:num)` | DELETE | **Ninguno** | **VULNERABLE** | Permite eliminar insumos vía peticiones cross-site. |
| `api/insumos/movimiento/(:num)`| POST | **Ninguno** | **VULNERABLE** | Permite registrar movimientos de insumos vía CSRF. |
| `usuarios/*` (Grupo completo) | ALL | `csrf` | Protegido | Aplica CSRF a todo el grupo. |

### 1.3 Auditoría de Formularios en Vistas (`app/Views/`)

1. **Defecto Bloqueante en Formulario de Sectores (`sectores/crear.php` y `sectores/editar.php`):**
   - En `app/Views/sectores/crear.php` (Línea 14):
     `<?= form_open('/sectores/guardar', ['id' => 'formSector', 'class' => 'needs-validation', 'novalidate' => true]) ?>`
   - En `app/Views/sectores/editar.php` (Línea 14):
     `<?= form_open('/sectores/actualizar/' . $sector['id_sector'], ['id' => 'formSector', ...]) ?>`
   - **Causa Raíz:** Según el helper nativo `vendor/codeigniter4/framework/system/Helpers/form_helper.php` (Líneas 63–67):
     ```php
     $before = service('filters')->getFilters()['before'];
     if ((in_array('csrf', $before, true) || array_key_exists('csrf', $before)) ...) {
         $form .= csrf_field($csrfId ?? null);
     }
     ```
     Como `'csrf'` no está en `$globals['before']`, `form_open()` **no incluye el campo oculto CSRF**. Al no existir una llamada explícita a `<?= csrf_field() ?>`, el formulario se renderiza sin token. Al enviar a `/sectores/guardar`, la ruta exige `['filter' => 'csrf']` y aborta la petición con error 403.
   - **Remediación:** Agregar `<?= csrf_field() ?>` inmediatamente después de `form_open()`, o activar `'csrf'` globalmente en `Filters.php`.

2. **Falso Rechazo de Validación en `InsumoController`:**
   - En `app/Controllers/InsumoController.php` (Líneas 71 y 120):
     ```php
     if (!$this->validate(['csrf_token' => 'required'])) {
         return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
     }
     ```
   - En `app/Views/insumos/crear.php` (Línea 15) y `insumos/editar.php` (Línea 25):
     `<?= csrf_field() ?>` genera `<input type="hidden" name="csrf_test_name" value="...">`.
   - **Efecto:** Como el campo POST se llama `csrf_test_name` y no `csrf_token`, la validación en el controlador falla siempre, mostrando el mensaje de error "Token de seguridad inválido" e impidiendo guardar o editar insumos.

3. **Inconsistencia de Respuesta en Eliminación (`personal/ver.php` y `labores/ver.php`):**
   - En `personal/ver.php` (Líneas 206–226) y `labores/ver.php` (Líneas 283–303):
     `confirmarEliminacion()` crea dinámicamente un formulario `<form method="POST">` con campos ocultos `csrf_token` y `_method=DELETE`, y ejecuta `form.submit()`.
   - Sin embargo, `PersonalController::eliminar()` (Línea 203) y `LaborController::eliminar()` (Línea 325) devuelven una respuesta `return $this->response->setJSON(...)`.
   - Al ejecutarse un submit tradicional de formulario en el navegador, el usuario es redirigido a una página en blanco con texto JSON sin procesar, destruyendo la experiencia de usuario.

### 1.4 Auditoría de Peticiones AJAX y Desincronización de Token

1. **Configuración jQuery vs Native `fetch()`:**
   - En `app/Views/layouts/main.php` (Líneas 189–194):
     ```javascript
     $.ajaxSetup({
         headers: {
             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
             'X-Requested-With': 'XMLHttpRequest'
         }
     });
     ```
   - Esto inyecta el token en peticiones de jQuery (`confirmDelete()`), pero **no tiene ningún efecto sobre la API nativa `fetch()`**, utilizada intensivamente en `public/assets/js/login.js`, `insumos/index.php`, `sectores/index.php` y `labores/index.php`.
2. **Falta de Actualización del Token tras Operaciones Asíncronas:**
   - Debido a que `$regenerate = true` en `Security.php`, tras una petición DELETE o POST vía AJAX, el token se regenera en el servidor y en la cookie `csrf_cookie_name`.
   - Sin embargo, la etiqueta `<meta name="csrf-token" content="...">` en el DOM conserva el valor estático renderizado al cargar la página.
   - Cualquier petición AJAX posterior (por ejemplo, registrar dos movimientos de stock consecutivos o eliminar dos elementos sin recargar la página completa) fallará inmediatamente con `403 Forbidden: Action not allowed`.

---

## 2. Auditoría de Cabeceras de Seguridad y Content Security Policy (CSP)

### 2.1 Análisis del Filtro `SecureHeaders`

* **Ubicación:** `app/Config/Filters.php` (Línea 81) activa `SecureHeaders::class`.
* **Implementación:** `vendor/codeigniter4/framework/system/Filters/SecureHeaders.php` (Líneas 29–49).
* **Cabeceras HTTP Inyectadas en Respuesta:**
  - `X-Frame-Options: SAMEORIGIN` (Mitigación de Clickjacking para navegadores legacy).
  - `X-Content-Type-Options: nosniff` (Previene MIME-type sniffing).
  - `X-Download-Options: noopen` (Específico de IE).
  - `X-Permitted-Cross-Domain-Policies: none` (Restringe políticas de Flash/PDF).
  - `Referrer-Policy: same-origin` (Política de referencia).
* **Cabeceras Críticas Ausentes en la Respuesta HTTP:**
  1. `Content-Security-Policy`: No es generada por `SecureHeaders`.
  2. `Strict-Transport-Security` (HSTS): No está configurada (`max-age=31536000; includeSubDomains; preload`).
  3. `Permissions-Policy`: No se inyecta como cabecera HTTP del servidor.

### 2.2 Auditoría de Content Security Policy (CSP) en Vistas

* **Ubicación:** `app/Views/layouts/main.php` (Línea 9) y `app/Views/login.php` (Línea 9).
  ```html
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self';">
  ```
* **Vulnerabilidades y Errores Estructurales de CSP:**
  1. **Directiva `frame-ancestors` Inválida en `<meta>`:** Según la especificación oficial W3C CSP (Nivel 2 y 3), la directiva `frame-ancestors` **es estrictamente ignorada por los navegadores si se entrega mediante una etiqueta `<meta>`**. Sólo tiene validez jurídica y técnica cuando se emite como cabecera de respuesta HTTP (`header('Content-Security-Policy: frame-ancestors ...')`). Por ende, la protección anti-embedding depende exclusivamente de `X-Frame-Options` y del script de frame-busting en JS.
  2. **Inclusión de `'unsafe-inline'`:** Al permitir `'unsafe-inline'` en `script-src` y `style-src`, se anula la principal fortaleza de CSP frente a ataques XSS, permitiendo la ejecución de payloads inyectados en atributos HTML (`onclick`, `onload`) o bloques `<script>`.
  3. **Inclusión de CDNs Públicas Amplias:** Se autorizan dominios completos de CDNs (`cdn.jsdelivr.net`, `cdnjs.cloudflare.com`), los cuales albergan bibliotecas con vulnerabilidades conocidas y scripts multipropósito que facilitan bypasses de CSP mediante técnicas de script gadgets / JSONP endpoints.
  4. **Conflicto de Políticas de Referrer:** `login.php` define `<meta name="referrer" content="strict-origin-when-cross-origin">`, contradiciendo la cabecera enviada por el servidor `Referrer-Policy: same-origin`.
  5. **Motor de CSP de CI4 Deshabilitado:** En `app/Config/App.php` (Línea 201), `$CSPEnabled = false;`. Si se configurara `app/Config/ContentSecurityPolicy.php` con nonces automáticos (`$autoNonce = true; $scriptNonceTag = '{csp-script-nonce}'`), CodeIgniter podría gestionar nonces criptográficos por solicitud en cabeceras reales.

---

## 3. Auditoría de Prevención y Escape Contextual de XSS (Cross-Site Scripting)

### 3.1 Salidas No Escapadas en Vistas PHP (`app/Views/`)

1. **Mensajes Flash en `app/Views/layouts/main.php` (Líneas 140 y 150):**
   ```php
   140: <?= session()->getFlashdata('success') ?>
   ...
   150: <?= session()->getFlashdata('error') ?>
   ```
   **Vulnerabilidad:** Se utiliza la etiqueta de impresión corta `<?=` sin la función de escape contextual `esc()`. Si un controlador o excepción refleja datos ingresados por el usuario dentro del mensaje de error (ejemplo: `->with('error', 'El registro ' . $nombre . ' no es válido')`), un atacante puede ejecutar código malicioso (Reflected XSS).
   - *Corrección:* Reemplazar por `<?= esc(session()->getFlashdata('success')) ?>` y `<?= esc(session()->getFlashdata('error')) ?>`.

2. **Categoría sin Escapar en `app/Views/insumos/ver.php` (Línea 54):**
   ```php
   54: <?= ucfirst($insumo['categoria']) ?>
   ```
   `ucfirst()` no realiza saneamiento HTML. Si la categoría contiene caracteres `<script>` o etiquetas HTML, se inyectan en el DOM.

3. **Corte Previo a Sanitización en `app/Views/sectores/ver.php` (Líneas 178–180):**
   ```php
   178: <?= strlen($labor['descripcion_labor']) > 50 ? 
   179:     substr(sanitize_output($labor['descripcion_labor']), 0, 50) . '...' : 
   180:     sanitize_output($labor['descripcion_labor']) ?>
   ```
   **Riesgo:** `sanitize_output` convierte entidades (`&` en `&amp;`, `'` en `&#039;`). Ejecutar `substr(..., 0, 50)` posteriormente puede truncar una entidad a la mitad (por ejemplo, cortando `&amp;` en `&am`), lo que corrompe el parser del navegador o genera vectores de inyección.
   - *Corrección:* `<?= esc(mb_substr($labor['descripcion_labor'] ?? '', 0, 50)) . '...' ?>`.

### 3.2 Inyección Directa en Atributos de Eventos (`onclick="..."`)

En múltiples vistas, se insertan cadenas de texto PHP directamente dentro de parámetros de funciones JavaScript en atributos HTML `onclick`:

1. **`app/Views/usuarios/index.php` (Líneas 94 y 100):**
   ```html
   94: onclick="cambiarEstado(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>', <?= $usuario['is_active'] ? 1 : 0 ?>)"
   100: onclick="confirmarEliminacion(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>')"
   ```
2. **`app/Views/usuarios/ver.php` (Líneas 173 y 180):**
   ```html
   173: onclick="cambiarEstado(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>', <?= $usuario['is_active'] ?>)"
   180: onclick="confirmarEliminacion(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>')"
   ```
3. **`app/Views/personal/index.php` (Línea 91):**
   ```html
   91: onclick="confirmDelete('<?= base_url('/personal/eliminar/' . $persona['id_personal']) ?>', '¿Está seguro de eliminar a <?= sanitize_output($persona['nombre_completo']) ?>?')"
   ```
   **Análisis de Vulnerabilidad:** En atributos HTML de eventos (`onclick="..."`), el navegador decodifica las entidades HTML (`&#039;` generado por `sanitize_output`) a comillas simples reales **antes** de enviarlas al intérprete de JavaScript. Por lo tanto, si un nombre de usuario o trabajador contiene un apóstrofe (ej. `O'Connor`), el string de JS se rompe, provocando un error de sintaxis (`Uncaught SyntaxError: Unexpected identifier`) o permitiendo inyección de código JavaScript si el campo es manipulable por el usuario.
   - *Corrección Obligatoria:* Utilizar `esc($var, 'js')` o pasar los parámetros mediante atributos de datos `data-*` (ej: `data-username="<?= esc($usuario['username'], 'attr') ?>"`) y capturarlos con `addEventListener`.

### 3.3 DOM Stored XSS mediante `innerHTML` en Frontend (`dashboard.js` y Vistas)

Aunque `public/assets/js/dashboard.js` declara la función global `window.vghEscape` (Líneas 18–26), **las vistas que renderizan datos por AJAX omiten completamente su uso e insertan contenido sin escapar en `innerHTML`**:

1. **`app/Views/sectores/index.php` (Líneas 215–269):**
   ```javascript
   tbody.innerHTML = sectores.map(sector => {
       ...
       return `
       <tr class="vgh-table__row">
           <td class="vgh-table__td">
               <strong>${sector.nombre_sector}</strong>
               ${sector.descripcion ? `<br><small ...>${sector.descripcion}</small>` : ''}
           </td>
           ...
           <td class="vgh-table__td">${ubicacion}</td>
           ...
           <button ... onclick="confirmarEliminacion(${sector.id_sector}, '${sector.nombre_sector}')">
       `;
   }).join('');
   ```
   `sector.nombre_sector`, `sector.descripcion` y `ubicacion` se concatenan en el string HTML sin filtrar. Si un sector contiene `<img src=x onerror=alert(document.cookie)>`, se ejecuta de forma persistente (Stored XSS). Además, `'${sector.nombre_sector}'` en el `onclick` rompe la ejecución si incluye comillas.

2. **`app/Views/insumos/index.php` (Líneas 293–345):**
   ```javascript
   return `
   <tr class="vgh-table__row">
       <td class="vgh-table__td"><span class="vgh-badge ...">${codigo}</span></td>
       <td class="vgh-table__td">
           <strong>${insumo.nombre_insumo}</strong>
           ${insumo.descripcion ? ... : ''}
       </td>
       ...
       <td class="vgh-table__td">${unidad}</td>
       ...
       <button ... onclick="abrirModalMovimiento(${insumo.id_insumo}, '${insumo.nombre_insumo}', ${stockNum}, '${unidad}')">
       <button ... onclick="confirmarEliminacion(${insumo.id_insumo}, '${insumo.nombre_insumo}')">
   `;
   ```
   Insumos presenta idéntica vulnerabilidad de Stored DOM XSS en `insumo.nombre_insumo`, `codigo`, `insumo.descripcion` y `unidad`.

3. **`app/Views/labores/index.php` (Líneas 250–290):**
   ```javascript
   return `
   <tr class="vgh-table__row">
       <td class="vgh-table__td">${labor.nombre_completo || ...}</td>
       <td class="vgh-table__td">...${labor.nombre_sector || 'General'}</td>
       <td class="vgh-table__td">
           <div style="..." title="${labor.comentarios || desc}">
               <strong>${desc}</strong>
               ${labor.comentarios ? ... : ''}
           </div>
       </td>
   `;
   ```
   Concatenación insegura en `title="${labor.comentarios || desc}"` (escape de atributo) y en el cuerpo de la celda.

4. **`public/assets/js/dashboard.js` (Líneas 178, 190, 194, 294, 298):**
   `emptyRow.innerHTML = ... ${this.entityName} ...`
   `infoEl.innerHTML = ... ${this.entityName} ...`
   Si bien `entityName` suele ser una constante interna, se interpola en `innerHTML` sin control.

---

## 4. Auditoría de Atomicidad Transaccional en PostgreSQL

### 4.1 Análisis del Flujo de Labores e Insumos (`LaborController`, `LaborInsumoModel`, `InsumoModel`)

La operación de registrar o modificar una labor agronómica que consume insumos de bodega es una **operación de negocio compuesta crítica**:
- Debe registrar la labor en `labores`.
- Para cada insumo seleccionado:
  - Verificar que haya existencias suficientes en `insumos` (`stock >= cantidad`).
  - Descontar el stock en la tabla `insumos`.
  - Registrar el detalle en la tabla de consumo `labores_insumos`.
- Si cualquiera de los pasos falla (falta de stock, fallo de red, restricción de clave foránea), la operación completa debe ser cancelada sin dejar datos huérfanos.

### 4.2 Estado Actual del Código

1. **`LaborController::guardar()` (Líneas 197–236):**
   ```php
   197: $db = \Config\Database::connect();
   198: $db->transStart();
   199: 
   200: try {
   201:     $laborId = $this->laborModel->insert($datos);
   ...
   216:     $this->laborInsumoModel->agregarInsumoALabor(
   217:         $laborId, 
   218:         (int)$insumoId, 
   219:         (float)$cantidades[$index]
   220:     );
   ...
   225:     $db->transComplete();
   226: 
   227:     if ($db->transStatus() === false) {
   228:         throw new \Exception('Error en la transacción');
   229:     }
   ...
   233: } catch (\Exception $e) {
   234:     $db->transRollback();
   ...
   236: }
   ```
   **Deficiencias Transaccionales:**
   - **Antipatrón de Transacciones CI4:** Mezcla `$db->transStart()` / `$db->transComplete()` con `$db->transRollback()` manual en el bloque `catch`. En CI4, `transComplete()` ya ejecuta automáticamente el `COMMIT` o `ROLLBACK` según el estado. Si se lanza una excepción en la línea 228 y luego se llama a `transRollback()`, se intenta un rollback sobre una transacción ya cerrada, arriesgando excepciones adicionales en el driver de PostgreSQL.
   - **No se define `$db->transStrict(true)`:** Sin modo estricto, si una sentencia intermedia falla pero no arroja error fatal, CI4 podría intentar confirmar transacciones anidadas.
   - **CERO Descuento de Insumos:** Como se constató en `LaborInsumoModel::agregarInsumoALabor()` (Líneas 84–93):
     ```php
     public function agregarInsumoALabor(int $laborId, int $insumoId, ?float $cantidad = null)
     {
         $data = [
             'id_labor' => $laborId,
             'id_insumo' => $insumoId,
             'cantidad' => $cantidad
         ];
         return $this->insert($data);
     }
     ```
     **El sistema NUNCA descuenta el stock de bodega**. La columna `stock` en la tabla `insumos` permanece inmutable independientemente de cuántas labores se ejecuten.
   - **Falta de Bloqueo Pesimista (`FOR UPDATE`):** No se realiza `SELECT stock FROM insumos WHERE id_insumo = ? FOR UPDATE`. Si dos supervisores registran labores consumiendo el mismo insumo al mismo tiempo, se generará una condición de carrera (Race Condition).
   - **Falta de Validación de Stock Negativo:** No se valida si `stock >= cantidad`. Si se restara directamente en base de datos, violaría la restricción de PostgreSQL `CHECK (stock >= 0)` (Línea 70 de `database_schema.sql`), provocando un crash no controlado si no se captura limpiamente.

2. **`LaborController::actualizar()` (Líneas 271–304):**
   - **Cero Transacciones:** No existe `$db->transBegin()` ni `$db->transStart()`.
   - **No gestiona insumos:** Si el usuario modifica los insumos o cantidades en la vista `labores/editar.php`, `actualizar()` ignora por completo los campos `insumos` y `cantidades`.

3. **`LaborController::eliminar()` (Líneas 309–329):**
   - **Cero Transacciones:** Ejecuta `$this->laborModel->delete($id)`.
   - La base de datos elimina los registros de `labores_insumos` por clave foránea con `ON DELETE CASCADE` (Línea 81 de `database_schema.sql`), pero el stock de los insumos consumidos nunca es devuelto al inventario de la bodega.

4. **Operación de Kardex y Movimientos en `InsumoController`:**
   - En `app/Models/InsumoModel.php` (Líneas 218–228):
     ```php
     public function registrarMovimientoStock(array $datos)
     {
         // This would typically involve a stock movements table
         // For now, return a simple response
         return [
             'id_movimiento' => rand(1000, 9999),
             'fecha' => date('Y-m-d H:i:s'),
             'tipo' => $datos['tipo'] ?? 'entrada',
             'cantidad' => $datos['cantidad'] ?? 0
         ];
     }
     ```
   - En `database_schema.sql`, **no existe tabla de movimientos de inventario ni de kardex**.
   - En `InsumoController::movimientoStockApi()` (Línea 432), se lee `$this->request->getJSON(true)`, mientras que el modal envía `FormData` (multipart), por lo que `$input` es nulo y la operación no tiene efecto real alguno.

---

## 5. Auditoría de Responsividad Frontend y Sistema de Diseño BEM

### 5.1 Evaluación de Desbordamiento Horizontal en `dashboard.css`

* **Reset y Escala Root:**
  - `public/assets/css/dashboard.css` (Líneas 111–134) define correctamente:
    ```css
    html {
      box-sizing: border-box;
      font-size: 62.5%; /* 1 rem = 10px */
      scroll-behavior: smooth;
    }
    body {
      overflow-x: hidden;
      max-width: 100vw;
      width: 100%;
    }
    ```
* **Comportamiento del Layout según Viewport:**
  - **Móvil (`< 768px`):** `.vgh-main` se mantiene en `width: 100%; margin-left: 0;`. El sidebar se oculta con `transform: translateX(-100%)`. No hay desplazamiento lateral indeseado.
  - **Tablets (`768px - 1023.98px`):** El sidebar se fija en modo dock compacto de 74px (`--vgh-sidebar-collapsed-w`), y `.vgh-main` ocupa `width: calc(100% - 74px); margin-left: 74px;`. Previene el desbordamiento horizontal de 260px que ocurría históricamente.
  - **Escritorio (`>= 1024px`):** `.vgh-main` utiliza `width: calc(100% - var(--vgh-sidebar-w)); margin-left: var(--vgh-sidebar-w);`.
* **Riesgo Detectado en Tablas y Formularios:**
  - En vistas de creación y edición (`personal/crear.php`, `labores/crear.php`, `sectores/crear.php`, `insumos/crear.php`), se utilizan clases de Bootstrap como `.row` y `.card` sin encapsulamiento BEM.
  - La clase `.row` de Bootstrap aplica márgenes negativos (`margin-right: -0.75rem; margin-left: -0.75rem`). Si `.vgh-content` tiene padding sin padding compensatorio o si un elemento hijo tiene ancho fijo, se produce una condición de desbordamiento horizontal (`scrollWidth > clientWidth`) en dispositivos de 375px a 414px.
  - Las tablas están correctamente envueltas en `.vgh-table-wrapper` con `overflow-x: auto; -webkit-overflow-scrolling: touch;`.

### 5.2 Evaluación de `login.css`

* **Ubicación:** `public/assets/css/login.css` (Líneas 39–51).
* **Hallazgo:** `login.css` **NO incluye `html { font-size: 62.5%; }`**.
* **Impacto:** Todas las declaraciones de tamaño en `rem` (como `brand-title` a `2.8rem`, `padding: 3rem`) se calculan sobre la base estándar del navegador de 16px por rem, resultando en elementos 1.6 veces más grandes de lo previsto por el sistema de diseño BEM. En pantallas móviles pequeñas (<= 375px de ancho), el contenedor `.login-container` excede el área visual.

---

## 6. Plan de Remediación Técnica

A continuación se presenta la matriz de remediación con los pasos concretos recomendados para los desarrolladores de la célula de trabajo:

### R1. Unificación y Habilitación Estricta de CSRF
1. **Activar CSRF Global:** En `app/Config/Filters.php`, descomentar `'csrf'` en `$globals['before']`.
2. **Excepciones de Rutas Externas (si aplica):** Si existen webhooks o APIs externas (como `/api/integration/*`), agregarlas a la lista de excepciones `'except'` del filtro CSRF.
3. **Refuerzo de `/authenticate`:** Asegurar que el login procese token anti-CSRF para prevenir Login CSRF y ataques de desincronización de credenciales.
4. **Corregir Formularios de Sectores:** En `app/Views/sectores/crear.php` y `app/Views/sectores/editar.php`, agregar explícitamente `<?= csrf_field() ?>`.
5. **Corregir Validación en `InsumoController`:** En `InsumoController::guardar()` y `actualizar()`, corregir la validación de token a:
   `$csrfToken = csrf_token(); if (!$this->validate([$csrfToken => 'required'])) ...` o delegar la validación al filtro global `csrf`.
6. **Mecanismo Universal de Refresco CSRF en Frontend:**
   - En `app/Views/layouts/main.php`, crear un interceptor AJAX y helper de `fetch` que lea la cookie `csrf_cookie_name` antes de cada petición o actualice la etiqueta meta:
     ```javascript
     function getCsrfToken() {
         const match = document.cookie.match(new RegExp('(^| )csrf_cookie_name=([^;]+)'));
         return match ? match[2] : $('meta[name="csrf-token"]').attr('content');
     }
     ```
   - Si se requiere una SPA/AJAX continuo sin recarga, evaluar en `app/Config/Security.php`:
     `public bool $regenerate = false;` (específicamente recomendado por CodeIgniter 4 para aplicaciones con alto volumen de llamadas AJAX concurrentes).

### R2. Endurecimiento de Cabeceras HTTP y CSP Nativo
1. **Activar CSP en CodeIgniter 4:** En `app/Config/App.php`, establecer `public bool $CSPEnabled = true;`.
2. **Configurar Directivas en `app/Config/ContentSecurityPolicy.php`:**
   - Definir `frameAncestors = 'self'` en la cabecera HTTP.
   - Definir fuentes controladas para scripts, estilos y fuentes.
   - Habilitar nonces automáticos `$autoNonce = true` y remover `'unsafe-inline'`.
3. **Eliminar Metas Inconsistentes:** Remover de `layouts/main.php` y `login.php` la etiqueta `<meta http-equiv="Content-Security-Policy">` duplicada y las metas de `X-Frame-Options` (que no tienen soporte como meta).
4. **Agregar HSTS:** En `SecureHeaders.php` o archivo de configuración de Apache / CI4, agregar:
   `Strict-Transport-Security: max-age=31536000; includeSubDomains`.

### R3. Eliminación de XSS y Sanitización Contextual
1. **Escapar Salidas PHP en Layout y Vistas:**
   - `layouts/main.php`: Reemplazar `<?= session()->getFlashdata(...) ?>` por `<?= esc(session()->getFlashdata(...)) ?>`.
   - `insumos/ver.php`: Escapar categorías y valores dinámicos con `esc()`.
2. **Refactorizar Atributos `onclick` a Data Attributes:**
   - En `usuarios/index.php`, `usuarios/ver.php` y `personal/index.php`, reemplazar funciones en línea por atributos de datos:
     ```html
     <button type="button" class="btn-eliminar" data-id="<?= (int)$usuario['id_usuario'] ?>" data-username="<?= esc($usuario['username'], 'attr') ?>">
     ```
   - Manejar el evento con JavaScript limpio sin evaluar expresiones dinámicas en strings.
3. **Sanitizar `innerHTML` en Vistas AJAX:**
   - En `sectores/index.php`, `insumos/index.php` y `labores/index.php`, invocar sistemáticamente `window.vghEscape()` en cada interpolación de variables dentro de los templates de tabla:
     ```javascript
     <strong>${window.vghEscape(sector.nombre_sector)}</strong>
     ```

### R4. Implementación de Transacciones Atómicas en Bodega y Labores
1. **Esquema de Transacciones Estrictas en `LaborController::guardar()`:**
   ```php
   $db = \Config\Database::connect();
   $db->transStrict(true);
   $db->transBegin();

   try {
       $laborId = $this->laborModel->insert($datos);
       if (!$laborId) {
           throw new \Exception('Error al crear la labor: ' . implode(', ', $this->laborModel->errors()));
       }

       if (!empty($insumos) && !empty($cantidades)) {
           foreach ($insumos as $index => $insumoId) {
               $cant = (float)($cantidades[$index] ?? 0);
               if ($insumoId > 0 && $cant > 0) {
                   // Bloqueo pesimista y validación de stock
                   $insumo = $db->query("SELECT stock, nombre_insumo FROM insumos WHERE id_insumo = ? FOR UPDATE", [$insumoId])->getRowArray();
                   if (!$insumo) {
                       throw new \Exception("Insumo ID {$insumoId} no existe.");
                   }
                   if ($insumo['stock'] < $cant) {
                       throw new \Exception("Stock insuficiente para '{$insumo['nombre_insumo']}'. Disponible: {$insumo['stock']}, Solicitado: {$cant}");
                   }

                   // Descontar stock
                   $db->query("UPDATE insumos SET stock = stock - ? WHERE id_insumo = ?", [$cant, $insumoId]);

                   // Registrar en labores_insumos
                   $this->laborInsumoModel->insert([
                       'id_labor' => $laborId,
                       'id_insumo' => (int)$insumoId,
                       'cantidad' => $cant
                   ]);
               }
           }
       }

       $db->transCommit();
       return redirect()->to('/labores')->with('success', 'Labor e insumos registrados exitosamente');
   } catch (\Throwable $e) {
       $db->transRollback();
       return redirect()->back()->withInput()->with('error', $e->getMessage());
   }
   ```
2. **Reversión de Stock en `eliminar()` y `actualizar()` de Labores:**
   - Al eliminar una labor, dentro de una transacción atómica, reintegrar el stock de cada insumo antes de eliminar el registro de la labor.
   - Al actualizar una labor, reintegrar las cantidades anteriores y descontar las nuevas en un único bloque atómico.
3. **Persistencia Real de Movimientos de Stock en `InsumoController`:**
   - Crear una tabla relacional `movimientos_insumos` (`id_movimiento`, `id_insumo`, `tipo_movimiento`, `cantidad`, `stock_anterior`, `stock_posterior`, `motivo`, `usuario_id`, `created_at`).
   - Reemplazar la función simulada `registrarMovimientoStock()` por una transacción real que altere el stock y guarde la traza en la bitácora de auditoría.

### R5. Estandarización de CSS Reset en Login
1. Agregar en `public/assets/css/login.css` el bloque de reset estándar:
   ```css
   html {
     box-sizing: border-box;
     font-size: 62.5%;
   }
   *, *:before, *:after {
     box-sizing: inherit;
   }
   ```
2. Reevaluar `overflow: hidden;` en el body de `login.css` para permitir scroll vertical en dispositivos con pantallas pequeñas y teclado virtual desplegado.

---
*Reporte generado por Explorer 2: Security & Transactional Integrity Explorer.*
