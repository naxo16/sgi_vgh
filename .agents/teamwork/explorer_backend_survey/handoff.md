# Handoff Report — Explorer 1: Backend Architecture & DB Schema Explorer

## 1. Observation

Durante la investigación técnica exhaustiva de solo lectura sobre el backend, base de datos PostgreSQL y estabilidad en PHP 8.4 para VGH SGI, se registraron las siguientes observaciones directas:

1. **Discrepancia `personal_id` vs `id_personal`**:
   - En PostgreSQL (`database_schema.sql:37-47` y `database_schema.sql:53-61`):
     - Tabla `personal`: Llave primaria `id_personal BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY`.
     - Tabla `labores`: Columna de referencia `id_personal BIGINT REFERENCES personal(id_personal)`.
     - Tabla `usuarios`: Columna de referencia `personal_id BIGINT REFERENCES personal(id_personal)`.
   - En vistas:
     - `app/Views/labores/crear.php:36`: `<select class="form-select" id="personal_id" name="personal_id" required>`.
     - `app/Views/labores/editar.php:36`: `<select class="form-select" id="personal_id" name="personal_id" required>`.
   - En registros de log (`writable/logs/log-2026-10-18.log:63-65`):
     ```text
     CRITICAL - 2026-10-18 06:11:54 --> ErrorException: Undefined array key "personal_id"
     [Method: GET, Route: labores/editar/348] in APPPATH\Views\labores\editar.php on line 41.
     ```

2. **Discrepancia `sector_id` vs `id_sector`**:
   - En PostgreSQL (`database_schema.sql:29-32` y `53-61`):
     - Tabla `sectores`: Llave primaria `id_sector`.
     - Tabla `labores`: Columna foránea `id_sector`.
   - En vistas:
     - `app/Views/labores/crear.php:54`: `<select class="form-select" id="sector_id" name="sector_id" required>`.
     - `app/Views/labores/editar.php:54`: `<select class="form-select" id="sector_id" name="sector_id" required>`.
     - `app/Views/labores/index.php:208`: `sector_id: document.getElementById('filtro_sector').value`.

3. **Discrepancia `area_hectareas` en `sectores`**:
   - En PostgreSQL (`database_schema.sql:29-32` y `backup_vgh2025_13102026.sql`):
     - La tabla `sectores` solo contiene: `id_sector` y `nombre_sector`.
   - En vistas:
     - `app/Views/sectores/crear.php:63`: `<input type="number" ... id="area_hectareas" name="area_hectareas" required min="0.01" max="10000" step="0.01">`.
     - `app/Views/sectores/ver.php:52`: `<?= number_format($sector['area_hectareas'], 2, ',', '.') ?>` -> Dispara deprecación por pasar `null` a `number_format` en PHP 8.4.
     - `app/Views/sectores/ver.php:263, 271, 280, 454`:
       `number_format(($estadisticas['horas_trabajadas'] ?? 0) / $sector['area_hectareas'], 1)` -> Arroja `Fatal error: Uncaught DivisionByZeroError: Division by zero` cuando `$sector['area_hectareas']` es nulo o 0.

4. **Discrepancia `stock_actual` vs `stock` / `stock_minimo` / `unidad_medida`**:
   - En PostgreSQL (`database_schema.sql:66-74`):
     - La tabla `insumos` tiene las columnas: `id_insumo`, `nombre_insumo`, `unidad`, `stock`, `precio_unitario`, `categoria`, `valor_total`.
     - NO existen `stock_actual`, `stock_minimo` ni `unidad_medida`.
   - En vistas:
     - `app/Views/insumos/ver.php:375, 424, 469`: `const stockActual = <?= $insumo['stock_actual'] ?>;` renderiza `const stockActual = ;` provocando `Uncaught SyntaxError: Unexpected token ';'` en JavaScript.
     - `app/Views/insumos/editar.php:556`: `const stockActual = <?= $insumo['stock_actual'] ?>;` idéntico error de sintaxis JS.
     - `app/Views/insumos/editar.php:304, 347, 478`: Script busca `document.getElementById('stock_actual')`, pero el input tiene `id="stock"`, arrojando `TypeError: Cannot read properties of null`.

5. **Fallas en Validación CSRF en Formularios**:
   - En `SectorController.php:96, 141`, `InsumoController.php:71, 120`, y `UsuarioController.php:72, 123`:
     ```php
     if (!$this->validate(['csrf_token' => 'required'])) {
         return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
     }
     ```
   - Las vistas usan `form_open()` o `csrf_field()`, las cuales envían el nombre de token por defecto de CI4 (`csrf_test_name`), NO `csrf_token`. Todas las peticiones legítimas son rechazadas con error 302 hacia atrás.

6. **Doble Hasheo de Contraseña en `UsuarioController`**:
   - `app/Controllers/UsuarioController.php:143`:
     `$datos['password'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);`
   - `app/Models/UsuarioModel.php:116`:
     El hook `hashPasswordOnUpdate` ejecuta `password_hash($data['data']['password'], PASSWORD_DEFAULT)` nuevamente sobre el hash previo.

7. **Rechazo de Caracteres en Español y Números en `alpha_space`**:
   - `system/Validation/FormatRules.php:57`:
     `return (bool) preg_match('/\A[A-Z ]+\z/i', $value);`
   - Aplicado en:
     - `SectorModel.php:22`: `'nombre_sector' => '...|alpha_space'` -> Rechaza nombres vitivinícolas como `"Cuartel 1"`, `"Viñedo Norte"`, `"Sector San José"`.
     - `InsumoModel.php:22, 23, 26`: `'nombre_insumo' => '...|alpha_space'`, `'unidad' => '...|alpha_space'`, `'categoria' => '...|alpha_space'` -> Rechaza `"Botellas 750cc"`, `"Sulfato 25kg"`, `"NPK 15-15-15"`, `"m²"`, `"Fertilización"`.

8. **Rutas Huérfanas y Métodos Faltantes**:
   - Vistas solicitan `fetch('/personal/getRoles')` (`personal/index.php:142` y `usuarios/index.php:152`) y `fetch('/sectores/api/estadisticas')` (`sectores/index.php:273`). Ambas rutas retornan 404.
   - `app/Config/Routes.php:102, 103` apunta a `UsuarioController::resetPassword` y `UsuarioController::buscar`, métodos inexistentes en la clase.

9. **Estado de `strftime()` y Logs de Deprecación PHP 8.4**:
   - Registro histórico en `writable/logs/log-2026-10-16.log:207`:
     `WARNING - 2026-10-16 21:23:06 --> [DEPRECATED] Function strftime() is deprecated since 8.1, use IntlDateFormatter::format() instead in APPPATH\Views\labores\ver.php on line 37.`
   - Verificado con `grep_search`: En `app/` existen actualmente **0 llamadas a `strftime()`**.
   - Pasos de nulos a `number_format`: Confirmados en `personal/index.php:77` (registrado en `log-2026-10-18.log:4`), `sectores/ver.php:52`, e `insumos/ver.php:82`.

---

## 2. Logic Chain

1. **De la Observación 1 a la Causa Raíz**:
   - Debido a que `database_schema.sql` nombró la clave primaria como `id_personal` y la clave foránea en `labores` como `id_personal`, pero los formularios de labores (`crear.php` y `editar.php`) enviaban `name="personal_id"`, al consultar una labor para edición mediante `$laborModel->find($id)`, el array resultante carecía de la clave `personal_id`. Esto provocó directamente la excepción fatal registrada en `log-2026-10-18.log:63`.
2. **De la Observación 3 a la Causa Raíz**:
   - Dado que la tabla `sectores` en PostgreSQL carece de la columna `area_hectareas`, cualquier consulta a `$sector['area_hectareas']` retorna `null`. En PHP 8.4, ejecutar `($estadisticas / $sector['area_hectareas'])` genera un `DivisionByZeroError` inmediato que aborta el renderizado de la vista de detalle de cuarteles.
3. **De la Observación 4 a la Causa Raíz**:
   - Al no existir `stock_actual` en `insumos`, la interpolación en bloques `<script>` mediante `const stockActual = <?= $insumo['stock_actual'] ?>;` produce código JavaScript inválido (`const stockActual = ;`). El analizador léxico del navegador aborta la ejecución de todos los scripts posteriores en `insumos/ver` e `insumos/editar`.
4. **De la Observación 5 a la Causa Raíz**:
   - El helper de formularios `form_open()` y el generador de tokens `csrf_field()` usan la configuración global de CI4 (`Config\Security::$tokenName = 'csrf_test_name'`). Dado que `SectorController`, `InsumoController` y `UsuarioController` validan explícitamente `$this->validate(['csrf_token' => 'required'])`, buscan una clave POST que no existe en el envío, bloqueando todo intento de guardado o edición.
5. **De la Observación 6 a la Causa Raíz**:
   - Al existir un hook `beforeUpdate` que ejecuta `password_hash()` de forma automática sobre `$data['data']['password']`, el código manual en `UsuarioController::actualizar()` que también ejecuta `password_hash()` genera una doble encriptación irreversible que impide el inicio de sesión del usuario.
6. **De la Observación 7 a la Causa Raíz**:
   - La regla nativa `alpha_space` de CI4 evalúa estrictamente `/\A[A-Z ]+\z/i`. Dado que los nombres de cuarteles e insumos vitivinícolas contienen acentos españoles (á, é, í, ó, ú, ñ) y números indispensables (dosis, volúmenes, números de cuartel), la validación genera falsos positivos constantes de rechazo.

---

## 3. Caveats

- **No modificaciones aplicadas en código**: Por directiva de rol Explorer, esta investigación es 100% de solo lectura. Ningún archivo fuente ha sido modificado.
- **Base de datos local PostgreSQL**: La base de datos local `vgh2025` se encuentra en localhost:5432 con usuario `postgres`. Se inspeccionó el DDL de `database_schema.sql` y el respaldo SQL de producción `backup_vgh2025_13102026.sql`.

---

## 4. Conclusion

El backend de VGH SGI presenta 20 defectos catalogados (clasificados de B01 a B20 en `survey_backend.md`). Los bloqueos operativos prioritarios a resolver en la fase de implementación son:
1. **Unificar la validación de tokens CSRF** en `SectorController`, `InsumoController` y `UsuarioController` para reconocer dinámicamente `csrf_token()` y peticiones AJAX.
2. **Eliminar el doble hash de contraseñas** en `UsuarioController::actualizar()` y relajar la regla `'password' => 'required'` en actualizaciones de `UsuarioModel`.
3. **Reemplazar `alpha_space` por expresiones regulares Unicode UTF-8 (`\p{L}`, `\p{N}`)** en `SectorModel` e `InsumoModel` para admitir acentos, eñes y números.
4. **Resolver las discrepancias de claves y campos** (`personal_id`/`id_personal`, `sector_id`/`id_sector`, `area_hectareas`, `stock_actual`/`stock`), asegurando valores por defecto seguros y previniendo división por cero.
5. **Implementar los métodos faltantes** `PersonalController::getRoles()`, `SectorController::estadisticasApi()`, `UsuarioController::buscar()`, `UsuarioController::resetPassword()` y registrar sus rutas en `Routes.php`.
6. **Integrar el descuento atómico de existencias (Kardex)** en `LaborController::guardar()` con validación previa de stock suficiente en la tabla `insumos`.

---

## 5. Verification Method

Para verificar independientemente los hallazgos descritos:

1. **Ejecutar Suite de Pruebas PHPUnit**:
   ```powershell
   cd C:\Apache64\Apache24\htdocs\vgh_sgi
   .\vendor\bin\phpunit
   ```
2. **Inspección de logs en tiempo de ejecución**:
   - Revisar `writable/logs/log-2026-10-18.log` y `log-2026-10-16.log` para confirmar las excepciones registradas.
3. **Verificación de archivos fuente**:
   - Validar regla `alpha_space` en `app/Models/SectorModel.php:22` y `app/Models/InsumoModel.php:22-26`.
   - Validar quiebre CSRF en `app/Controllers/SectorController.php:96,141`, `InsumoController.php:71,120` y `UsuarioController.php:72,123`.
   - Validar doble hash en `app/Controllers/UsuarioController.php:143` y `app/Models/UsuarioModel.php:114-121`.
   - Validar sintaxis JS vulnerable en `app/Views/insumos/ver.php:375` y `app/Views/insumos/editar.php:556`.
   - Validar división por cero en `app/Views/sectores/ver.php:263, 271, 280, 454`.

**Condición de Invalidación:** Si en el código de producción ya existiese un validador que intercepte `csrf_test_name` dentro de `$this->validate(['csrf_token' => 'required'])`, o si la tabla `sectores` ya tuviera la columna `area_hectareas`, lo cual se demostró falso mediante la inspección directa del DDL.
