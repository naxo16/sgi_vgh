# Auditoría Técnica de Arquitectura Backend, Esquema de Base de Datos y Compatibilidad PHP 8.4
**Sistema de Gestión Integral (VGH SGI) — Viña Gran Hidalgo**  
**Fecha de Investigación:** 18 de Octubre de 2026  
**Investigador:** Explorer 1 — Backend Architecture & DB Schema Explorer  
**Entorno de Ejecución:** PHP 8.4.25 | CodeIgniter 4.6+ | PostgreSQL 18.4 / 16+ (`vgh2025`) | Windows NT  

---

## 1. Resumen Ejecutivo

La presente auditoría técnica constituye una radiografía integral y de solo lectura de la capa backend del Sistema de Gestión Integral Vitivinícola (VGH SGI). El sistema opera sobre una base de datos relacional PostgreSQL con un volumen de prueba de más de 300 registros por entidad principal, administrado mediante un monolito MVC en CodeIgniter 4 y ejecutado sobre el motor de tiempo de ejecución PHP 8.4.25.

La investigación evidenció que, si bien la estructura base y los layouts visuales se encuentran presentables, **la capa de controladores, modelos y vistas padece de severas inconsistencias estructurales, discrepancias de claves foráneas y columnas, llamadas a endpoints inexistentes, trampas de tiempo de ejecución de PHP 8.4 y fallas lógicas de validación**. 

Entre los hallazgos críticos destacan:
1. **Discrepancias críticas de esquema**: Claves foráneas y atributos nombrados de forma inconsistente entre tablas de base de datos, modelos y formularios (`personal_id` vs `id_personal`, `sector_id` vs `id_sector`, `area_hectareas` ausente en la tabla `sectores`, `stock_actual`/`stock_minimo`/`unidad_medida` ausentes en la tabla `insumos`, `rol_id` vs `id_rol`, y `is_active` vs `activo`). Esto genera excepciones `ErrorException: Undefined array key`, fallos de sintaxis JavaScript en tiempo de ejecución (`const stockActual = ;`), y excepciones de división por cero (`DivisionByZeroError`).
2. **Columnas inexistentes consultadas en tiempo de ejecución**: El modelo `InsumoModel` ejecuta consultas directas contra columnas que no existen en PostgreSQL (`estado` y `codigo`), además de filtrar erróneamente la columna `unidad` cuando el usuario filtra por `categoria`.
3. **Fallas en mecanismos de seguridad y CSRF**: Los controladores `SectorController`, `InsumoController` y `UsuarioController` validan manualmente `csrf_token` como un campo POST obligatorio mediante `$this->validate(['csrf_token' => 'required'])`, lo cual rechaza sistemáticamente formularios legítimos que envían el token estándar de CodeIgniter 4 (`csrf_test_name`). Asimismo, los grupos de rutas `/insumos` y `/usuarios` aplican filtros CSRF indiscriminadamente a métodos HTTP GET.
4. **Rutas huérfanas y métodos no implementados**: Existen llamadas AJAX en las vistas principales (`/personal/getRoles`, `/sectores/api/estadisticas`) que no están registradas en `Routes.php` ni implementadas en los controladores. A su vez, `Routes.php` declara rutas que apuntan a métodos inexistentes en `UsuarioController` (`resetPassword` y `buscar`).
5. **Rechazo sistemático de caracteres en español y numeraciones**: Las reglas de validación en `SectorModel` e `InsumoModel` emplean la regla nativa `alpha_space` de CodeIgniter 4, cuya expresión regular (`/\A[A-Z ]+\z/i`) rechaza de forma estricta cualquier carácter fuera del alfabeto ASCII inglés. Nombres válidos del negocio vitivinícola que contienen acentos (*Viñedo*, *San José*, *Rincón*, *Ácido Tartárico*, *Fertilización*), eñes (*Cuartel Piña*) o números (*Cuartel 1*, *Sector 4B*, *Barrica 225L*, *Botella 750cc*, *NPK 15-15-15*) son rechazados con falsos positivos de validación.
6. **Trampas de tiempo de ejecución PHP 8.4**: Se detectaron llamadas a `number_format()` recibiendo parámetros nulos en vistas clave, doble encriptación (hashing) de contraseñas en `UsuarioController::actualizar`, bloqueos de edición de usuarios por la regla `password => required`, y validaciones `is_unique` sin exclusión del ID propio en actualizaciones.

---

## 2. Auditoría Integral de Rutas y Controladores

### 2.1. Archivo `app/Config/Routes.php`

El mapeo de rutas presenta asimetrías de diseño y filtros mal acotados:

```php
// app/Config/Routes.php
```

#### Problemas Detectados en `Routes.php`:

1. **Filtro CSRF en grupos completos (GET bloqueados o vulnerables)**:
   - Línea 68: `$routes->group('insumos', ['filter' => 'csrf'], function($routes) { ... });`
   - Línea 93: `$routes->group('usuarios', ['filter' => 'csrf'], function($routes) { ... });`
   - **Diagnóstico:** En CodeIgniter 4, pasar `['filter' => 'csrf']` a un grupo vincula el filtro a cada ruta dentro del grupo, incluyendo `GET /insumos`, `GET /insumos/crear`, `GET /usuarios`, etc. Aunque el filtro nativo de CI4 usualmente solo procesa métodos que alteran estado, asociarlo a nivel de grupo para peticiones GET rompe la consistencia respecto a `personal`, `labores` y `sectores`, donde el filtro solo se aplicó a `post` y `delete`.
2. **Métodos de controlador inexistentes declarados en `Routes.php`**:
   - Línea 102: `$routes->post('resetPassword/(:num)', 'UsuarioController::resetPassword/$1');`
     - **Fallo:** La clase `App\Controllers\UsuarioController` **NO tiene** implementado el método `resetPassword()`. Al invocarse esta ruta, CodeIgniter arroja `PageNotFoundException` o `BadMethodCallException: Controller method is not found: App\Controllers\UsuarioController::resetPassword`.
   - Línea 103: `$routes->get('buscar', 'UsuarioController::buscar');`
     - **Fallo:** La clase `App\Controllers\UsuarioController` **NO tiene** implementado el método `buscar()`. Invocar `/usuarios/buscar` produce un error 404/500 de método no encontrado.
3. **Ruta exclusiva `PUT` en `usuarios/actualizar`**:
   - Línea 98: `$routes->put('actualizar/(:num)', 'UsuarioController::actualizar/$1');`
   - **Diagnóstico:** A diferencia de `personal`, `labores`, `sectores` e `insumos` (que usan `$routes->post('actualizar/(:num)', ...)`), `usuarios` se configuró exclusivamente como `PUT`. Aunque la vista `usuarios/editar.php` incluye `<input type="hidden" name="_method" value="PUT">`, cualquier petición AJAX o POST directa sin spoofing falla con `404 - Method Not Allowed`. Debería admitir tanto `POST` como `PUT` mediante `$routes->match(['post', 'put'], ...)`.
4. **Rutas huérfanas requeridas por vistas pero no declaradas en `Routes.php`**:
   - `/personal/getRoles`: Solicitada por `app/Views/personal/index.php` (Línea 142) y `app/Views/usuarios/index.php` (Línea 152). No existe en `Routes.php` ni en `PersonalController.php`.
   - `/sectores/api/estadisticas`: Solicitada por `app/Views/sectores/index.php` (Línea 273). No existe en `Routes.php` ni en `SectorController.php`.
   - `/insumos/listar`: El método `InsumoController::listar()` existe pero no tiene ruta directa mapeada en el grupo `insumos` (solo `index`, `crear`, etc.).

---

### 2.2. Inspección Detallada por Controlador

#### A. `App\Controllers\Home.php`
- **Líneas 22-108 (`menu`)**:
  - Consulta de KPIs vitivinícolas directamente mediante el Query Builder de PostgreSQL.
  - El cálculo de consumo valorizado en pesos (Líneas 38-42) hace `JOIN labores_insumos li JOIN insumos i ON i.id_insumo = li.id_insumo`. Es correcto, pero no verifica si la tabla de insumos tiene precios nulos (retorna `COALESCE`, lo cual es seguro).
  - La actividad reciente (Líneas 83-90) hace `LEFT JOIN personal` y `LEFT JOIN sectores`.
  - **Recomendación:** Desacoplar las consultas directas hacia métodos especializados en los modelos o capas de servicio correspondientes.
- **Líneas 115-177 (`authenticate`)**:
  - Sanitiza el nombre de usuario y valida obligatoriedad.
  - Implementa `session()->regenerate()` tras autenticación exitosa, mitigando Session Fixation.

#### B. `App\Controllers\PersonalController.php`
- **Líneas 99-105 y 154-159 (`guardar` y `actualizar`)**:
  - Se implementó la verificación de token dinámico:
    ```php
    $csrfTokenName = csrf_token();
    $hasCsrf = $this->request->getPost($csrfTokenName) || $this->request->getPost('csrf_token') || $this->request->getHeaderLine('X-CSRF-TOKEN');
    if (!$hasCsrf) {
        return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
    }
    ```
- **Línea 110 y 170 (`sueldo`)**:
  - Convierte correctamente a `null` si el sueldo está vacío: `($sueldo !== null && $sueldo !== '') ? (float)$sueldo : null`.
- **Línea 193 (`eliminar`)**:
  - Usa `strtolower($this->request->getMethod()) !== 'delete'`, protegiendo contra variaciones de casing.
- **Carencia crítica**:
  - Falta el método `getRoles()`, requerido para poblar dinámicamente los filtros de roles en `personal/index` y `usuarios/index`.

#### C. `App\Controllers\LaborController.php`
- **Líneas 84-85 (`listar`)**:
  - Parámetros de filtro: `'personal_id'` y `'sector_id'`.
- **Líneas 186-187 (`guardar`) y Líneas 288-289 (`actualizar`)**:
  - Soporta ambos nombres de parámetros:
    ```php
    $idPersonal = $this->request->getPost('id_personal') ?: $this->request->getPost('personal_id');
    $idSector = $this->request->getPost('id_sector') ?: $this->request->getPost('sector_id');
    ```
- **Líneas 197-236 (`guardar`) — Inconsistencia Transaccional de Inventario**:
  - Se abre transacción: `$db->transStart()`.
  - Se inserta la labor en `labores`.
  - Se insertan los registros en `labores_insumos`.
  - **FALLA DE NEGOCIO CRÍTICA:** **NO se descuenta el stock de los insumos en la tabla `insumos`**. No se ejecuta un `UPDATE insumos SET stock = stock - :cantidad: WHERE id_insumo = :id:`. Tampoco se valida previamente si `stock >= cantidad`.
  - **En `actualizar()`**: No se actualizan ni reasignan los insumos vinculados a la labor.
  - **En `eliminar()`**: Se elimina la labor, y la clave foránea en cascada (`ON DELETE CASCADE`) borra los registros de `labores_insumos`, pero **el stock descontado nunca se devuelve a inventario**.
- **Líneas 117 y 352 (`horas_trabajadas`)**:
  - Se asume el campo `'horas_trabajadas'` en la labor. La tabla `labores` en PostgreSQL no contiene esta columna. Se fuerza `$labor['horas_trabajadas'] = $labor['horas_trabajadas'] ?? 8;` para evitar excepciones en la vista `labores/ver.php`.

#### D. `App\Controllers\SectorController.php`
- **Línea 96 y Línea 141 (`guardar` y `actualizar`) — Quiebre de CSRF**:
  ```php
  // SectorController.php:96 y 141
  if (!$this->validate(['csrf_token' => 'required'])) {
      return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
  }
  ```
  - **Diagnóstico:** La vista `sectores/crear.php` usa `form_open('/sectores/guardar')`, la cual genera un campo hidden con el nombre configurado en CodeIgniter 4 (por defecto `csrf_test_name`). Como el campo no se llama `csrf_token`, `$this->validate(['csrf_token' => 'required'])` **siempre evalúa a falso**.
  - **Resultado:** Ningún sector puede ser creado ni actualizado desde la interfaz gráfica web; siempre devuelve "Token de seguridad inválido".
- **Líneas 100-104 y Líneas 150-154 (`guardar` y `actualizar`)**:
  - Solo extrae `'nombre_sector'`.
  - Los campos enviados por el formulario (`area_hectareas`, `tipo_sector`, `ubicacion`, `descripcion`, `is_active`) son descartados silenciosamente.
- **Línea 170 (`eliminar`)**:
  - `if ($this->request->getMethod() !== 'delete')` es sensible a mayúsculas; debe ser `strtolower(...) !== 'delete'`.
- **Carencia**:
  - No existe el endpoint `estadisticasApi()` ni la ruta `/sectores/api/estadisticas`.

#### E. `App\Controllers\InsumoController.php`
- **Línea 71 y Línea 120 (`guardar` y `actualizar`) — Quiebre de CSRF**:
  - Al igual que en `SectorController`, valida estrictamente `['csrf_token' => 'required']`, provocando el rechazo de envíos legítimos generados con `csrf_field()`.
- **Línea 153 (`eliminar`)**:
  - `if ($this->request->getMethod() !== 'delete')` sensible a mayúsculas.
- **Líneas 360-398 (`listarApi`)**:
  - Recibe JSON o POST y llama a `InsumoModel::getInsumosConFiltros($filtros)`.
  - Si el usuario filtra por estado en `insumos/index.php`, desencadena error fatal en PostgreSQL por columna `estado` inexistente.

#### F. `App\Controllers\UsuarioController.php`
- **Línea 72 y Línea 123 (`guardar` y `actualizar`) — Quiebre de CSRF**:
  - Valida estrictamente `['csrf_token' => 'required']`.
- **Línea 81 vs Línea 136 (`rol_id` vs `id_rol`)**:
  - En `guardar()`: `'rol_id' => $this->request->getPost('id_rol')`.
  - En `actualizar()`: `'rol_id' => $this->request->getPost('rol_id')`.
  - **Diagnóstico:** La vista `usuarios/editar.php` (Línea 64) define el campo con `name="id_rol"`. Por tanto, en `actualizar()`, `$this->request->getPost('rol_id')` es `null`, violando la regla de validación de rol obligatorio.
- **Líneas 82, 137 y 225 (`is_active` vs `activo`)**:
  - En `guardar()`: asigna `'is_active' => $this->request->getPost('activo') ? 1 : 0`.
  - En `actualizar()`: asigna `'activo' => $this->request->getPost('activo') ? 1 : 0`. La columna en DB y en `$allowedFields` es `is_active`, por lo que el estado nunca se actualiza.
  - En `cambiarEstado()` (Línea 225):
    ```php
    $nuevoEstado = $usuario['activo'] ? 0 : 1;
    $this->usuarioModel->update($id, ['activo' => $nuevoEstado]);
    ```
    Como la columna es `is_active`, `$usuario['activo']` es `null` (evalúa siempre a 0 -> 1) y el array update envía `'activo'`, el cual es descartado por `$allowedFields`. El estado del usuario jamás cambia.
- **Línea 143 (`actualizar`) — Doble Hashing de Contraseñas**:
  ```php
  // UsuarioController.php:143
  if (!empty($nuevaPassword)) {
      $datos['password'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
  }
  $this->usuarioModel->update($id, $datos);
  ```
  - **Diagnóstico:** El modelo `UsuarioModel` tiene registrado el hook `protected $beforeUpdate = ['sanitizeInput', 'hashPasswordOnUpdate']`. En `hashPasswordOnUpdate` (Líneas 114-121):
    ```php
    if (isset($data['data']['password']) && !empty($data['data']['password'])) {
        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
    }
    ```
  - **Resultado:** La contraseña ya hasheada por el controlador es hasheada por segunda vez por el modelo (`password_hash($hash, PASSWORD_DEFAULT)`). La contraseña resultante en la base de datos es el hash de un hash, haciendo matemáticamente imposible que el usuario inicie sesión posteriormente con su nueva clave.
- **Línea 79 y 134 (`nombre_completo`)**:
  - Se intenta asignar `nombre_completo` directamente a la tabla `usuarios`, pero dicha columna no existe en dicha tabla (pertenece a la tabla `personal`).

---

## 3. Discrepancias de Esquema y Modelos de Base de Datos

### 3.1. Esquema Real de PostgreSQL (`database_schema.sql` y `backup_vgh2025_13102026.sql`)

El esquema DDL de PostgreSQL define las siguientes 7 tablas canónicas:

| Tabla | Columnas Reales en PostgreSQL | Llave Primaria | Claves Foráneas |
| :--- | :--- | :--- | :--- |
| **`roles`** | `id_rol`, `nombre_rol` | `id_rol` | Ninguna |
| **`sectores`** | `id_sector`, `nombre_sector` | `id_sector` | Ninguna |
| **`personal`** | `id_personal`, `nombre_completo`, `rut`, `sueldo`, `tipo_contrato`, `telefono`, `fecha_ingreso`, `rol_id` | `id_personal` | `rol_id -> roles.id_rol` |
| **`labores`** | `id_labor`, `fecha_labor`, `id_personal`, `tipo_labor`, `id_sector`, `comentarios` | `id_labor` | `id_personal -> personal.id_personal`<br>`id_sector -> sectores.id_sector` |
| **`insumos`** | `id_insumo`, `nombre_insumo`, `unidad`, `stock`, `precio_unitario`, `categoria`, `valor_total` *(GENERATED)* | `id_insumo` | Ninguna |
| **`labores_insumos`** | `id_labor`, `id_insumo`, `cantidad` | `(id_labor, id_insumo)` | `id_labor -> labores.id_labor`<br>`id_insumo -> insumos.id_insumo` |
| **`usuarios`** | `id_usuario`, `username`, `password`, `email`, `is_active`, `rol_id`, `personal_id`, `created_at`, `updated_at` | `id_usuario` | `rol_id -> roles.id_rol`<br>`personal_id -> personal.id_personal` |

---

### 3.2. Matriz Detallada de Discrepancias y Desajustes

#### 1. `personal_id` vs `id_personal`
- **En Base de Datos:** La columna en la tabla `personal` y en la tabla `labores` es `id_personal`. En la tabla `usuarios`, la columna es `personal_id`.
- **En Formularios:** `labores/crear.php` (Línea 36) y `labores/editar.php` (Línea 36) envían el campo como `name="personal_id"`.
- **En Filtros:** `labores/index.php` (Líneas 207, 327) envía `personal_id`.
- **En Modelos:** `LaborModel` usa `id_personal` en `$allowedFields` y en validación. En `LaborModel::getLaboresCompletas()`, la línea 127 consulta `$filtros['personal_id']` y aplica `$builder->where('labores.id_personal', ...)`.
- **Error Registrado en Logs:** El archivo `writable/logs/log-2026-10-18.log` (Línea 63) evidencia una falla crítica en producción:
  ```text
  CRITICAL - 2026-10-18 06:11:54 --> ErrorException: Undefined array key "personal_id"
  [Method: GET, Route: labores/editar/348] in APPPATH\Views\labores\editar.php on line 41.
  ```
- **Remediación:** En `LaborController::editar()`, garantizar el aliasing bidireccional en el array de datos:
  `$labor['personal_id'] = $labor['id_personal'];` y viceversa, o unificar las vistas para utilizar `id_personal`.

#### 2. `sector_id` vs `id_sector`
- **En Base de Datos:** La columna en `sectores` y en `labores` es `id_sector`.
- **En Formularios:** `labores/crear.php` (Línea 54) y `labores/editar.php` (Línea 54) envían el campo como `name="sector_id"`.
- **En Modelos:** `LaborModel::$allowedFields` incluye `id_sector`. En `LaborModel::getLaboresCompletas()`, la línea 131 recibe `$filtros['sector_id']`.
- **Remediación:** En `LaborController::guardar()` y `actualizar()`, asegurar la lectura flexible:
  `$idSector = $this->request->getPost('id_sector') ?: $this->request->getPost('sector_id');`
  Y en `LaborController::editar()`, inyectar `$labor['sector_id'] = $labor['id_sector'] ?? null;`.

#### 3. `area_hectareas` (y atributos agronómicos de Sectores)
- **En Base de Datos:** La tabla `sectores` **únicamente contiene** `id_sector` y `nombre_sector`.
- **En Vistas:**
  - `sectores/crear.php`: Solicita obligatoriamente `area_hectareas` (Línea 59), `tipo_sector` (Línea 39), `ubicacion` (Línea 79) y `descripcion` (Línea 106).
  - `sectores/editar.php`: Muestra `value="<?= old('area_hectareas', $sector['area_hectareas']) ?>"`, generando aviso de clave no definida.
  - `sectores/index.php`: Línea 218 lee `sector.area_hectareas || sector.superficie_hectareas || '3.5'`.
  - `sectores/ver.php`:
    - Líneas 52 y 421: `number_format($sector['area_hectareas'], 2, ',', '.')` -> lanza aviso de deprecación en PHP 8.4 al recibir null.
    - Líneas 263, 271, 280 y 454: Cálculos de rendimiento y costos dividiendo directamente por `$sector['area_hectareas']`:
      ```php
      number_format(($estadisticas['horas_trabajadas'] ?? 0) / $sector['area_hectareas'], 1)
      ```
      **Error Fatal en PHP 8.4:** Al ser `$sector['area_hectareas']` nulo o 0, PHP 8.4 arroja `Fatal error: Uncaught DivisionByZeroError: Division by zero`.
- **Remediación:**
  - En la vista `sectores/ver.php`, proteger cualquier operación matemática contra división por cero y valores nulos:
    `$area = (float)($sector['area_hectareas'] ?? 0);`
    `$rendimiento = $area > 0 ? number_format($horas / $area, 1) : 'N/A';`
  - Agregar soporte en `SectorModel` o migración a PostgreSQL si el negocio vitivinícola requiere persistir formalmente la superficie en hectáreas y tipo de cuartel.

#### 4. `stock_actual` vs `stock` / `stock_minimo` / `unidad_medida`
- **En Base de Datos:** La tabla `insumos` tiene la columna `stock` (entero). No existen las columnas `stock_actual`, `stock_minimo` ni `unidad_medida` (se llama `unidad`).
- **En Vistas:**
  - `insumos/ver.php`:
    - Línea 81: `obtenerColorStock($insumo['stock_actual'], $insumo['stock_minimo'])` -> claves indefinidas.
    - Líneas 82, 88, 323: `number_format($insumo['stock_actual'], 2)` -> deprecación en PHP 8.4.
    - Líneas 375, 424 y 469:
      ```javascript
      const stockActual = <?= $insumo['stock_actual'] ?>;
      ```
      **Quiebre de Frontend:** Al ser nulo `$insumo['stock_actual']`, PHP genera una salida vacía, renderizando `const stockActual = ;`, lo que ocasiona un error de sintaxis en el motor de JavaScript del navegador (`Uncaught SyntaxError: Unexpected token ';'`), deteniendo la ejecución de scripts en la página.
  - `insumos/editar.php`:
    - Línea 556: Mismo error de sintaxis JavaScript `const stockActual = <?= $insumo['stock_actual'] ?>;`.
    - Líneas 304, 347, 478, 537: El script busca `document.getElementById('stock_actual')`, pero el input en el HTML tiene `id="stock"`. Esto arroja `TypeError: Cannot read properties of null (reading 'addEventListener')`.
  - `labores/crear.php` y `labores/editar.php`:
    - Las opciones del selector de insumos leen `${insumo.stock_actual}` y `${insumo.unidad_medida}`, mostrando `undefined` en pantalla.
- **Remediación:**
  - En `InsumoModel::sanitizeOutput()` o en el método de consulta, mapear automáticamente los alias:
    ```php
    $row['stock_actual'] = $row['stock'];
    $row['unidad_medida'] = $row['unidad'];
    $row['stock_minimo'] = $row['stock_minimo'] ?? 0;
    ```
  - En las vistas, sustituir los echos crudos en JavaScript por formato JSON seguro:
    `const stockActual = <?= json_encode((float)($insumo['stock'] ?? $insumo['stock_actual'] ?? 0)) ?>;`

#### 5. Columnas Inexistentes Consultadas en `InsumoModel`
- **Líneas 164-167 y 191-194 de `InsumoModel.php`**:
  ```php
  if (!empty($filtros['estado'])) {
      $builder->where('estado', $filtros['estado']);
  }
  ```
  - **Fallo:** La tabla `insumos` no tiene columna `estado`.
- **Líneas 160-162 y 187-189 de `InsumoModel.php`**:
  ```php
  if (!empty($filtros['categoria'])) {
      $builder->like('unidad', $filtros['categoria']); // BUG: Debería ser 'categoria'
  }
  ```
  - **Fallo:** Al filtrar por categoría, consulta la columna `unidad`.
- **Líneas 233-243 de `InsumoModel.php` (`validarCodigo`)**:
  ```php
  $builder->where('codigo', $codigo);
  ```
  - **Fallo:** La tabla `insumos` no tiene columna `codigo`.

#### 6. Desacople entre `usuarios` y `personal`
- En `UsuarioController::guardar()` y `actualizar()` se procesa el campo `nombre_completo`.
- En la base de datos relacional, la tabla `usuarios` no almacena el nombre del usuario; almacena `personal_id`, el cual apunta a la ficha en `personal` donde reside `nombre_completo`.
- `UsuarioModel::$allowedFields` no contiene `nombre_completo`. Si se requiere asociar un trabajador existente al crear un usuario, el formulario debe vincular `personal_id`.

---

## 4. Compatibilidad con PHP 8.4 y Runtime Traps

### 4.1. Auditoría de `strftime()`

- **Antecedentes:** La función `strftime()` fue deprecada en PHP 8.1 y eliminada definitivamente en PHP 8.2+. Su invocación genera un error fatal en versiones modernas de PHP.
- **Evidencia Forense en Logs:** En `writable/logs/log-2026-10-16.log` (Línea 207) se constató la falla histórica:
  ```text
  WARNING - 2026-10-16 21:23:06 --> [DEPRECATED] Function strftime() is deprecated since 8.1, use IntlDateFormatter::format() instead in APPPATH\Views\labores\ver.php on line 37.
  ```
- **Estado Actual en el Repositorio:** Se ejecutó una búsqueda estricta (`grep_search`) en todo el árbol de directorios `app/`. **Actualmente existen 0 llamadas a `strftime()` en el código fuente de la aplicación**.
- **Solución implementada:** La vista `labores/ver.php` (Líneas 37-43) sustituyó `strftime` por el cálculo de índice de día en español mediante arreglo nativo:
  ```php
  $diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
  $diaNombre = $diasSemana[date('w', strtotime($labor['fecha_labor']))] ?? '';
  ```
- **Estándar Recomendado:** Continuar usando `date()` con formateo contextual o `IntlDateFormatter` para fechas localizadas completas.

---

### 4.2. Paso de Valores Nulos a `number_format()` en PHP 8.4

En PHP 8.4, pasar `null` al primer argumento de `number_format()` genera una advertencia de deprecación inmediata:
`Deprecated: number_format(): Passing null to parameter #1 ($num) of type float is deprecated`.

#### Puntos Identificados con Riesgo de Nulos:

1. **`app/Views/personal/index.php` (Línea 77)**:
   - Registro en `log-2026-10-18.log`:
     ```text
     WARNING - 2026-10-18 06:11:50 --> [DEPRECATED] number_format(): Passing null to parameter #1 ($num) of type float is deprecated in APPPATH\Views\personal\index.php on line 77.
     ```
   - Código corregido recientemente: `number_format((float)($persona['sueldo'] ?? 0), 0, ',', '.')`.
2. **`app/Views/personal/ver.php` (Línea 89)**:
   - Protegido con `number_format((float)($personal['sueldo'] ?? 0), 0, ',', '.')`.
3. **`app/Views/sectores/ver.php` (Líneas 52 y 421)**:
   - Código vulnerable: `number_format($sector['area_hectareas'], 2, ',', '.')`.
   - Como `area_hectareas` no existe en la base de datos, llega como `null`, disparando la advertencia.
4. **`app/Views/insumos/ver.php` (Líneas 82, 88 y 323)**:
   - Código vulnerable: `number_format($insumo['stock_actual'], 2)` y `number_format($insumo['stock_minimo'], 2)`.
   - Ambos campos son `null`, disparando la advertencia.
5. **`app/Views/labores/ver.php` (Línea 374)**:
   - Código: `number_format($insumo['precio_unitario'], 0, ',', '.')`.
   - Si un insumo fue registrado con precio nulo, dispara la advertencia.
6. **`app/Helpers/security_helper.php` (Línea 99)**:
   - En `format_rut($rut)`: `$numero = number_format($numero, 0, '', '.');`. Si se pasa un RUT malformado o vacío, genera aviso en PHP 8.4.

---

### 4.3. Tipos de Parámetros Implícitamente Anulables (PHP 8.4 Deprecation)

En PHP 8.4, declarar un parámetro tipado con valor por defecto `null` sin marcarlo explícitamente con `?` o tipo unión `null` genera advertencia de deprecación:
`Deprecated: Implicitly marking parameter $param as nullable is deprecated, the explicit nullable type must be used instead`.

- **Evidencia en Logs:** `log-2026-10-18.log` (Línea 28):
  ```text
  WARNING - 2026-10-18 06:11:51 --> [DEPRECATED] App\Models\LaborInsumoModel::agregarInsumoALabor(): Implicitly marking parameter $cantidad as nullable is deprecated, the explicit nullable type must be used instead in APPPATH\Models\LaborInsumoModel.php on line 84.
  ```
- **Inspección de `app/Models/LaborInsumoModel.php` (Línea 84)**:
  - Ha sido corregido a: `public function agregarInsumoALabor(int $laborId, int $insumoId, ?float $cantidad = null)`.
- Se verificó mediante expresiones regulares que **no quedan otros parámetros implícitamente anulables** en `app/Controllers/` ni en `app/Models/`.

---

### 4.4. Bloqueo de Edición y Actualización en `UsuarioModel`

El modelo `UsuarioModel` tiene definidas las siguientes reglas de validación estáticas:
```php
// app/Models/UsuarioModel.php:30-37
protected $validationRules = [
    'username'    => 'required|max_length[50]|is_unique[usuarios.username]|alpha_numeric_punct',
    'password'    => 'required|min_length[8]|max_length[255]',
    'email'       => 'permit_empty|max_length[100]|valid_email|is_unique[usuarios.email]',
    'is_active'   => 'permit_empty|in_list[0,1]',
    'rol_id'      => 'required|integer|is_not_unique[roles.id_rol]',
    'personal_id' => 'permit_empty|integer|is_not_unique[personal.id_personal]'
];
```

#### Problemas Críticos en Actualización:
1. **Regla `'password' => 'required'` bloquea la edición normal**:
   - En `UsuarioController::actualizar($id)`, si el usuario deja el campo de contraseña en blanco para conservar la clave actual, el array `$datos` no incluye `password`.
   - Sin embargo, como la regla del modelo exige `required`, la validación de CodeIgniter 4 falla con el error `"La contraseña es obligatoria"`.
2. **Reglas `is_unique` sin excepción de ID propio**:
   - `'username' => 'is_unique[usuarios.username]'`
   - `'email' => 'is_unique[usuarios.email]'`
   - Al actualizar cualquier dato del usuario (por ejemplo, su rol o estado) manteniendo su mismo nombre de usuario o email, la validación falla indicando `"Este nombre de usuario ya existe"` o `"Este email ya está registrado"`.
   - **Solución requerida:** En CI4, las reglas deben usar placeholders dinámicos de exclusión:
     `'username' => 'required|max_length[50]|is_unique[usuarios.username,id_usuario,{id_usuario}]|alpha_numeric_punct'`
     `'email' => 'permit_empty|max_length[100]|valid_email|is_unique[usuarios.email,id_usuario,{id_usuario}]'`
     Y en edición, relajar la regla de contraseña:
     `$this->usuarioModel->setValidationRule('password', 'permit_empty|min_length[8]|max_length[255]');`

---

## 5. Auditoría de Reglas de Validación y Rechazo de Caracteres en Español

### 5.1. Mecánica de la Regla `alpha_space` de CodeIgniter 4

En el núcleo de CodeIgniter 4 (`system/Validation/FormatRules.php`, Líneas 46-58), la regla `alpha_space` está definida exactamente así:

```php
public function alpha_space($value = null): bool
{
    if ($value === null) {
        return true;
    }
    if (! is_string($value)) {
        $value = (string) $value;
    }
    return (bool) preg_match('/\A[A-Z ]+\z/i', $value);
}
```

La expresión regular `/\A[A-Z ]+\z/i` opera exclusivamente sobre el rango ASCII `A-Z` y `a-z` y el espacio simple.

### 5.2. Casos de Falso Rechazo por Módulo

#### A. Módulo de Sectores y Cuarteles (`SectorModel.php:22`)
- **Regla actual:**
  ```php
  'nombre_sector' => 'required|max_length[100]|is_unique[sectores.nombre_sector]|alpha_space'
  ```
- **Nombres vitivinícolas rechazados ilegítimamente:**
  - `"Cuartel 1"` -> Rechazado (contiene dígitos).
  - `"Viñedo Norte"` -> Rechazado (contiene `ñ`).
  - `"Sector San José"` -> Rechazado (contiene `é`).
  - `"Cuartel Café-Rincón"` -> Rechazado (contiene acentos y guión).
  - `"Bodega Módulo 2"` -> Rechazado (contiene acento y número).
- **En Actualización:** Además, al no tener exclusión de ID (`is_unique[sectores.nombre_sector,id_sector,{id_sector}]`), actualizar cualquier sector sin cambiar el nombre es rechazado con `"Este nombre de sector ya existe"`.

#### B. Módulo de Insumos y Bodega (`InsumoModel.php:22-26`)
- **Reglas actuales:**
  ```php
  'nombre_insumo'   => 'required|max_length[100]|is_unique[insumos.nombre_insumo]|alpha_space',
  'unidad'          => 'permit_empty|max_length[20]|alpha_space',
  'categoria'       => 'permit_empty|max_length[50]|alpha_space'
  ```
- **Insumos agrícolas rechazados ilegítimamente:**
  - `"Botella Burdeos 750cc"` -> Rechazado (contiene números).
  - `"Sulfato de Cobre 25kg"` -> Rechazado (contiene números).
  - `"Ácido Tartárico"` -> Rechazado (contiene `Á` y `á`).
  - `"Fertilizante NPK 15-15-15"` -> Rechazado (contiene números y guiones).
  - `"Barrica Roble Francés 225L"` -> Rechazado (contiene acento y número).
- **Unidades de medida rechazadas:**
  - `"m²"`, `"m3"` -> Rechazadas (contiene superíndice o número).
  - `"1/2L"`, `"750ml"` -> Rechazadas (contiene números y barras).
- **Categorías rechazadas:**
  - `"Fertilización"` -> Rechazada (contiene `ó`).
  - `"Químicos Fitosanitarios"` -> Rechazada (contiene `í`).

#### C. Módulo de Personal (`PersonalModel.php:30`)
- **Regla actual:**
  ```php
  'nombre_completo' => 'required|max_length[150]|regex_match[/^[\p{L}\s\.\'-]+$/u]'
  ```
- **Diagnóstico:** Esta regla utiliza `\p{L}` (propiedad Unicode para cualquier letra en cualquier idioma), lo cual **acepta correctamente acentos y la letra ñ**. Sin embargo, en caso de nombres con tildes invertidas o dobles apellidos complejos, el delimitador `u` es imprescindible para evitar errores de byte multibyte.

---

### 5.3. Expresiones Regulares Seguras Recomendadas

Para cumplir con el estándar vitivinícola y permitir nombres comunes sin vulnerar la seguridad, las reglas deben reemplazarse por:

1. **Para Nombres de Sectores (`nombre_sector`):**
   - Permitir letras con acentos y eñes, números, espacios, guiones, puntos y paréntesis:
   ```php
   'nombre_sector' => 'required|max_length[100]|is_unique[sectores.nombre_sector,id_sector,{id_sector}]|regex_match[/^[\p{L}\p{N}\s\.\'#\/\(\)\-]+$/u]'
   ```
2. **Para Nombres de Insumos (`nombre_insumo`):**
   - Permitir letras Unicode, números, porcentajes, guiones, puntos y signos de peso/medida:
   ```php
   'nombre_insumo' => 'required|max_length[100]|is_unique[insumos.id_insumo,{id_insumo}]|regex_match[/^[\p{L}\p{N}\s\.\'#\/\(\)\-%+]+$/u]'
   ```
3. **Para Unidades de Medida (`unidad`):**
   ```php
   'unidad' => 'permit_empty|max_length[20]|regex_match[/^[\p{L}\p{N}\s\.\/²³-]+$/u]'
   ```
4. **Para Categorías de Insumos (`categoria`):**
   ```php
   'categoria' => 'permit_empty|max_length[50]|regex_match[/^[\p{L}\p{N}\s\.\/\(\)\-]+$/u]'
   ```

---

## 6. Matriz de Hallazgos y Plan de Remediación Paso a Paso

| ID | Componente / Archivo | Líneas | Severidad | Descripción del Defecto | Recomendación de Remediación |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **B01** | `app/Controllers/SectorController.php` | 96, 141 | **CRÍTICA** | Validación estricta `$this->validate(['csrf_token' => 'required'])` rechaza envíos legítimos con `csrf_test_name`. | Adoptar validación unificada: `$csrfName = csrf_token(); if (!($this->request->getPost($csrfName) \|\| $this->request->getPost('csrf_token') \|\| $this->request->getHeaderLine('X-CSRF-TOKEN'))) ...`. |
| **B02** | `app/Controllers/InsumoController.php` | 71, 120 | **CRÍTICA** | Quiebre de CSRF idéntico a B01. | Aplicar el mismo patrón unificado de detección de token CSRF. |
| **B03** | `app/Controllers/UsuarioController.php` | 72, 123 | **CRÍTICA** | Quiebre de CSRF idéntico a B01. | Aplicar el mismo patrón unificado de detección de token CSRF. |
| **B04** | `app/Controllers/UsuarioController.php` | 143 | **CRÍTICA** | Doble hash de contraseñas: se aplica `password_hash()` en el controlador y `UsuarioModel::beforeUpdate` lo vuelve a hashear. | Pasar la contraseña en texto plano en `$datos['password']` y dejar que el hook `hashPasswordOnUpdate` del modelo aplique el hash una sola vez. |
| **B05** | `app/Controllers/UsuarioController.php` | 136 | **ALTA** | La vista `usuarios/editar.php` envía `id_rol`, pero el controlador lee `rol_id` (llega `null`). | Leer `$this->request->getPost('rol_id') ?: $this->request->getPost('id_rol')`. |
| **B06** | `app/Controllers/UsuarioController.php` | 137, 225 | **ALTA** | El controlador intenta actualizar el campo inexistente `'activo'` en lugar de `'is_active'`. | Usar `'is_active' => $this->request->getPost('activo') ? 1 : 0`, y en `cambiarEstado()` invocar `$this->usuarioModel->cambiarEstado($id, !$usuario['is_active'])`. |
| **B07** | `app/Models/UsuarioModel.php` | 32 | **ALTA** | `'password' => 'required'` impide actualizar usuarios conservando su contraseña actual. | En el controlador, si `password` está vacío, remover la regla antes de validar: `$this->usuarioModel->setValidationRule('password', 'permit_empty|min_length[8]|max_length[255]')`. |
| **B08** | `app/Models/UsuarioModel.php` | 31, 33 | **ALTA** | `is_unique` en `username` y `email` no excluye el ID propio, bloqueando actualizaciones. | Cambiar a `is_unique[usuarios.username,id_usuario,{id_usuario}]` y `is_unique[usuarios.email,id_usuario,{id_usuario}]`. |
| **B09** | `app/Models/SectorModel.php` | 22 | **ALTA** | Regla `alpha_space` rechaza nombres vitivinícolas con números ("Cuartel 1") y tildes ("Viñedo"). | Reemplazar por `regex_match[/^[\p{L}\p{N}\s\.\'#\/\(\)\-]+$/u]` y agregar exclusión `id_sector,{id_sector}`. |
| **B10** | `app/Models/InsumoModel.php` | 22, 23, 26 | **ALTA** | Regla `alpha_space` en `nombre_insumo`, `unidad` y `categoria` rechaza acentos y números ("750cc", "NPK 15-15-15"). | Reemplazar por expresiones regulares con soporte Unicode `\p{L}` y `\p{N}`. |
| **B11** | `app/Models/InsumoModel.php` | 161, 188 | **MEDIA** | Filtro de categoría ejecuta `like('unidad', $filtros['categoria'])`. | Corregir a `$builder->like('categoria', $filtros['categoria'])`. |
| **B12** | `app/Models/InsumoModel.php` | 166, 193, 236 | **ALTA** | Consulta columnas inexistentes en PostgreSQL: `estado` y `codigo`. | Eliminar las cláusulas `where('estado', ...)` y `where('codigo', ...)` o mapearlas a campos reales si se definen. |
| **B13** | `app/Views/sectores/ver.php` | 263, 271, 280, 454 | **CRÍTICA** | División por `$sector['area_hectareas']` provoca `DivisionByZeroError` en PHP 8.4 al ser nulo o cero. | Proteger con guardas: `$area = (float)($sector['area_hectareas'] ?? 0); if ($area > 0) ...`. |
| **B14** | `app/Views/insumos/ver.php` y `editar.php` | 375, 424, 469 (ver), 556 (editar) | **ALTA** | `const stockActual = <?= $insumo['stock_actual'] ?>;` renderiza `const stockActual = ;` provocando syntax error en JS. | Reemplazar por `const stockActual = <?= json_encode((float)($insumo['stock'] ?? 0)) ?>;`. |
| **B15** | `app/Views/insumos/editar.php` | 304, 347, 478 | **ALTA** | JavaScript referencia `document.getElementById('stock_actual')`, pero el input es `id="stock"`. | Corregir selector a `document.getElementById('stock')`. |
| **B16** | `app/Config/Routes.php` | 102, 103 | **MEDIA** | Rutas `/usuarios/resetPassword` y `/usuarios/buscar` apuntan a métodos inexistentes en `UsuarioController`. | Implementar los métodos en `UsuarioController` o limpiar las rutas no utilizadas. |
| **B17** | `app/Controllers/PersonalController.php` | - | **MEDIA** | Falta método `getRoles()`, provocando 404 en las vistas `personal/index.php` y `usuarios/index.php`. | Implementar `public function getRoles() { return $this->response->setJSON($this->rolModel->getRolesActivos()); }` y registrar `$routes->get('getRoles', 'PersonalController::getRoles');`. |
| **B18** | `app/Controllers/SectorController.php` | - | **MEDIA** | Falta método y ruta para `/sectores/api/estadisticas` solicitada por `sectores/index.php`. | Implementar `public function estadisticasApi()` calculando totales y registrar la ruta en `Routes.php`. |
| **B19** | `app/Controllers/LaborController.php` | 197-236 | **ALTA** | Registro de labores no descuenta el stock de insumos en la base de datos (ausencia de control Kardex atómico). | Implementar decremento atómico de stock con validación de saldo disponible y rollback en caso de stock insuficiente. |
| **B20** | `app/Controllers/BaseController.php` | 38 | **BAJA** | `$helpers = []` vacío obliga a cada controlador a cargar `helper(['form', 'url'])` manualmente. Si falta `'security'`, `sanitize_output()` falla. | Configurar `protected $helpers = ['form', 'url', 'security'];` en `BaseController`. |

---
*Reporte técnico elaborado bajo protocolo de investigación de solo lectura.*  
*Fin del documento.*
