# Auditoría Integral de QA Testing, Logs y Gobernanza SDLC (VGH SGI)

> **Documento:** `survey_qa_sdlc.md`  
> **Autor:** Explorer 3 — QA Testing & SDLC Governance Spec Miner  
> **Fecha:** 18 de Octubre de 2026  
> **Proyecto:** Sistema de Gestión Integral Vitivinícola (Viña Gran Hidalgo SGI)  
> **Entorno:** PHP 8.4.25, CodeIgniter 4.6+, PostgreSQL 14+/16+ (`vgh2025`), Apache 2.4 Win64  

---

## 1. Resumen Ejecutivo

Esta auditoría técnica exhaustiva examina la infraestructura de pruebas automatizadas, los registros de error en `writable/logs/` y la gobernanza documental del ciclo de vida de desarrollo de software (SDLC) para **Viña Gran Hidalgo SGI**.

### Hallazgos Principales:
1. **Infraestructura de Testing:**
   - La suite de pruebas PHPUnit (`.\vendor\bin\phpunit`) actualmente **falla con código de salida 1** debido a la configuración `failOnWarning="true"` junto con un bloque `<coverage>` en `phpunit.xml.dist` sin driver de cobertura (Xdebug/PCOV) instalado en el CLI de PHP 8.4.
   - Existen únicamente **3 archivos de prueba** con **5 aserciones** genéricas (`HealthTest`, `ExampleDatabaseTest`, `ExampleSessionTest`). Existe una **cobertura del 0%** sobre los controladores del negocio (`Home`, `PersonalController`, `LaborController`, `SectorController`, `InsumoController`, `UsuarioController`, `ApiIntegration`), sus modelos y filtros de seguridad.
   - El grupo de base de datos para tests (`tests`) apunta por defecto a SQLite en memoria (`:memory:`), mientras que la base de datos de producción es PostgreSQL con sintaxis y tipos propios (`TO_CHAR`, `BOOLEAN`, secuencias `BIGINT GENERATED ALWAYS AS IDENTITY`).
2. **Salud de Registros (`writable/logs/`):**
   - Se analizaron 9 archivos de log (desde septiembre 2025 hasta hoy 18-10-2026).
   - Los logs recientes evidencian **117 advertencias de deprecación PHP 8.4** por parámetros implícitamente anulables (`LaborInsumoModel`), **92 advertencias de deprecación** por paso de `null` a `number_format()`, excepciones críticas por discrepancias de claves (`personal_id` vs `id_personal`, `sector_id` vs `id_sector`), errores de tipo `TypeError` en retornos de métodos (`Home::menu()`), y un error fatal potencial en el filtro `CSRFFilter` cuando el token es nulo.
3. **Gobernanza SDLC (R4):**
   - En `docs/celula_ti/` existen perfiles preliminares (5 roles) y un archivo básico de políticas de calidad, pero carecen de especificaciones operativas formales de estándares de ingeniería (PSR-12, convenciones de nombrado, Git Flow, Conventional Commits), manuales de operación y mantenimiento, y planes formales de recuperación ante desastres y rollback.
   - Existen discrepancias factuales entre `README.md` (que menciona erróneamente Bootstrap 5 y PHP 8.1+) y `context.md` (que documenta PHP 8.4+ y CSS BEM Reset 62.5% nativo).

---

## 2. Auditoría de la Infraestructura de Pruebas Automatizadas

### 2.1. Configuración de PHPUnit (`phpunit.xml.dist` y `phpunit.xml`)
- **Archivo evaluado:** `C:\Apache64\Apache24\htdocs\vgh_sgi\phpunit.xml.dist`.
- **Comportamiento observado:**
  Al ejecutar `.\vendor\bin\phpunit`, el ejecutable devuelve código de salida `1`:
  ```text
  PHPUnit 10.5.57 by Sebastian Bergmann and contributors.
  Runtime:       PHP 8.4.25
  Configuration: C:\Apache64\Apache24\htdocs\vgh_sgi\phpunit.xml.dist

  .....                                                               5 / 5 (100%)
  There was 1 PHPUnit test runner warning:
  1) No code coverage driver available
  OK, but there were issues!
  Tests: 5, Assertions: 7, PHPUnit Warnings: 1.
  ```
- **Causa Raíz:**
  En `phpunit.xml.dist`:
  ```xml
  failOnWarning="true"
  failOnRisky="true"
  <coverage ...>
      <report>
          <clover outputFile="build/logs/clover.xml"/>
          ...
      </report>
  </coverage>
  ```
  Al exigir reporte de cobertura sin driver habilitado en el binario CLI de PHP 8.4, PHPUnit genera una advertencia de runner. Debido a `failOnWarning="true"`, la advertencia convierte la ejecución en fallo. Al pasar `--no-coverage`, finaliza con código de salida `0`.
- **Recomendación para Implementación:**
  Crear un archivo local `phpunit.xml` (o actualizar `phpunit.xml.dist`) con `failOnWarning="false"` o desacoplar el bloque `<coverage>` de la ejecución rutinaria por defecto, garantizando que el comando `.\vendor\bin\phpunit` ejecute el 100% de las pruebas exitosamente en cualquier entorno estándar sin requerir flags adicionales.

### 2.2. Dependencias en `composer.json`
- `php`: `^8.1` (el sistema corre actualmente en PHP 8.4.25).
- `codeigniter4/framework`: `^4.0`.
- `phpunit/phpunit`: `^10.5.16`.
- `fakerphp/faker`: `^1.9`.
- `mikey179/vfsstream`: `^1.6`.
- `autoload-dev`: Mapeo PSR-4 de `Tests\Support\` a `tests/_support`.

### 2.3. Pruebas Existentes en `tests/`
Actualmente existen únicamente tres clases de prueba en todo el repositorio:
1. `tests/unit/HealthTest.php`:
   - `testIsDefinedAppPath()`: Comprueba la constante `APPPATH`.
   - `testBaseUrlHasBeenSet()`: Valida formato de URL de `baseURL` en `.env` y `app/Config/App.php`.
2. `tests/database/ExampleDatabaseTest.php`:
   - `testModelFindAll()`: Valida inserción de 3 registros de prueba con `ExampleSeeder` sobre una tabla ficticia `factories` en SQLite.
   - `testSoftDeleteLeavesRow()`: Comprueba borrado lógico en `ExampleModel`.
3. `tests/session/ExampleSessionTest.php`:
   - `testSessionSimple()`: Comprueba lectura/escritura básica del servicio `session`.

### 2.4. Brechas de Cobertura (Gap Analysis)
Existe una ausencia absoluta de pruebas para la lógica de negocio de Viña Gran Hidalgo:

| Módulo / Componente | Archivo | Métodos Sin Cobertura | Riesgo Operativo |
| :--- | :--- | :--- | :--- |
| **Autenticación & Login** | `app/Controllers/Home.php` | `index()`, `login()`, `authenticate()`, `logout()` | **Crítico:** Vulnerabilidad a credenciales inválidas, bloqueo de sesión, bypass. |
| **Dashboard Directivo** | `app/Controllers/Home.php` | `menu()` | **Crítico:** Fallo en cálculo de KPIs vitivinícolas, error de tipado en redirect. |
| **Personal** | `app/Controllers/PersonalController.php` | `index()`, `listar()`, `crear()`, `guardar()`, `editar()`, `actualizar()`, `eliminar()`, `ver()`, `buscar()` | **Alto:** Falsos rechazos por caracteres especiales en nombres, manejo de sueldos nulos. |
| **Labores Agrícolas** | `app/Controllers/LaborController.php` | `index()`, `listar()`, `crear()`, `guardar()`, `editar()`, `actualizar()`, `eliminar()`, `ver()`, `filtrarPorFecha()` | **Crítico:** Discrepancias de claves (`personal_id` vs `id_personal`), falta de atomicidad en insumos. |
| **Sectores & Cuarteles** | `app/Controllers/SectorController.php` | `index()`, `listar()`, `crear()`, `guardar()`, `editar()`, `actualizar()`, `eliminar()`, `ver()`, `buscar()`, `getSectoresActivos()` | **Alto:** Excepciones por columnas inexistentes (`area_hectareas`), rechazo de números en nombres. |
| **Insumos & Bodega** | `app/Controllers/InsumoController.php` | `index()`, `crear()`, `guardar()`, `editar()`, `actualizar()`, `eliminar()`, `ver()`, `buscar()`, `listarApi()`, `movimientoStockApi()` | **Crítico:** Referencias a `stock_actual` en lugar de `stock`, falta de trazabilidad en Kardex. |
| **Usuarios & Roles** | `app/Controllers/UsuarioController.php` | `index()`, `crear()`, `guardar()`, `editar()`, `actualizar()`, `eliminar()`, `ver()`, `cambiarEstado()` | **Crítico:** Manejo de booleanos en PostgreSQL (`is_active` vs `activo`), hash BCRYPT, auto-eliminación. |
| **Filtro de Seguridad** | `app/Filters/CSRFFilter.php` | `before()` | **Crítico:** `TypeError` fatal cuando el token es nulo (`hash_equals()`). |
| **Modelos de Datos** | `app/Models/*` (7 modelos) | Validaciones, sanitización, joins, callbacks | **Alto:** Reglas de validación que bloquean caracteres válidos de idioma español y números. |

### 2.5. Estrategia de Base de Datos para Pruebas
Actualmente `Database.php` define:
```php
if (ENVIRONMENT === 'testing') {
    $this->defaultGroup = 'tests';
}
```
Donde el grupo `tests` utiliza `SQLite3` en memoria (`:memory:`).
- **Problema de Compatibilidad:**
  El código de `Home::menu()` y otros módulos hace uso de funciones SQL exclusivas de PostgreSQL como `TO_CHAR(fecha_labor, 'YYYY-MM')` y tipos `BOOLEAN`. En SQLite, `TO_CHAR()` arroja una excepción de sintaxis.
- **Estrategia Recomendada:**
  1. **Pruebas Unitarias Aisladas (Feature & Model):** Mocking de servicios o ejecución contra un esquema de pruebas estructurado.
  2. **Pruebas de Integración con PostgreSQL:** Configurar el grupo `tests` en `phpunit.xml` para conectarse a una base de datos PostgreSQL de prueba o utilizar transacciones atómicas (`DatabaseTestTrait`) sobre la base PostgreSQL local (`vgh2025`), ejecutando rollback automático al finalizar cada test para evitar alterar los 300+ registros existentes.

---

## 3. Auditoría de Registros en `writable/logs/` & Análisis de Causa Raíz

Se realizó un escaneo completo de los 9 archivos de registro históricos y actuales almacenados en `writable/logs/`:
- `log-2025-09-29.log` a `log-2025-10-03.log` (etapa temprana de prototipado).
- `log-2026-09-07.log`, `log-2026-10-13.log`, `log-2026-10-14.log`, `log-2026-10-16.log`, `log-2026-10-18.log` (etapa reciente).

### 3.1. Tabla de Frecuencia de Alertas en Logs Recientes (2026)

| Nivel | Mensaje / Excepción Normalizada | Ocurrencias (2026) | Módulo / Archivo Afectado | Causa Raíz Identificada |
| :--- | :--- | :---: | :--- | :--- |
| **WARNING** | `[DEPRECATED] App\Models\LaborInsumoModel::agregarInsumoALabor(): Implicitly marking parameter $cantidad as nullable is deprecated` | **110+** | `app/Models/LaborInsumoModel.php:84` | **RC-1:** Parámetro opcional en PHP 8.4 declarado sin tipo explícito nullable `?float $cantidad = null`. |
| **WARNING** | `[DEPRECATED] number_format(): Passing null to parameter #1 ($num) of type float is deprecated` | **92+** | `app/Views/personal/index.php:77`, `personal/ver.php` | **RC-2:** Paso de valores nulos (`sueldo`, `precio_unitario`) a `number_format()` sin conversión previa `(float)($var ?? 0)`. |
| **WARNING** | `[DEPRECATED] Function strftime() is deprecated since 8.1, use IntlDateFormatter::format() instead` | **1** | `app/Views/labores/ver.php:37` | **RC-3:** Uso de la función obsoleta `strftime()` para obtener el día de la semana. |
| **CRITICAL** | `ErrorException: Undefined array key "personal_id"` | **2** | `app/Views/labores/editar.php:41` | **RC-4:** Discrepancia entre la clave en base de datos (`id_personal`) y la consumida en la vista (`personal_id`). |
| **CRITICAL** | `ErrorException: Undefined array key "nombre_personal"` | **1** | `app/Views/labores/ver.php:46` | **RC-4:** Discrepancia en alias de consulta SQL (`nombre_completo` vs `nombre_personal`). |
| **CRITICAL** | `TypeError: App\Controllers\Home::menu(): Return value must be of type string, CodeIgniter\HTTP\RedirectResponse returned` | **1** | `app/Controllers/Home.php:22` | **RC-5:** Declaración estricta de retorno `: string` en método que retorna `RedirectResponse` ante sesión no iniciada. |
| **ERROR** | `SQLite3Exception: Unable to prepare statement: no such table: information_schema.columns` | **1** | `tests/inspect_db.php:5` | **RC-6:** Ejecución de consultas específicas de PostgreSQL/MySQL (`information_schema`) sobre conexión SQLite. |
| **ERROR** | `Error connecting to the database: ... Connection refused (port 5432 / 3307)` | **3** | Conexión de base de datos | **RC-7:** Intentos de conexión cuando el servicio PostgreSQL no estaba levantado o puerto erróneo. |

### 3.2. Desglose Detallado de Causas Raíz

#### RC-1: Deprecaciones de PHP 8.4 (Tipos Nulos Implícitos)
- **Evidencia:** `Implicitly marking parameter $cantidad as nullable is deprecated`.
- **Explicación:** En PHP 8.4, definir `function f(float $param = null)` emite `E_DEPRECATED`. Debe declararse explícitamente `?float $param = null`.
- **Impacto:** Llena los logs de producción con cientos de entradas diarias de advertencia.

#### RC-2: Paso de `null` a Funciones Nativas de Formato (`number_format`)
- **Evidencia:** `number_format(): Passing null to parameter #1 ($num) of type float is deprecated`.
- **Explicación:** Ocurre cuando un trabajador tiene contrato temporal o sueldo no especificado (`sueldo = null`). La vista evalúa directamente `number_format($persona['sueldo'], ...)`.
- **Solución Estándar:** `number_format((float)($persona['sueldo'] ?? 0), 0, ',', '.')`.

#### RC-3: Uso de Funciones Discontinuadas (`strftime`)
- **Evidencia:** En `app/Views/labores/ver.php`, `strftime('%A', strtotime($labor['fecha_labor']))`.
- **Explicación:** `strftime` fue marcada como obsoleta en PHP 8.1 y se elimina en versiones modernas.
- **Solución Estándar:** Reemplazo por arreglo de días en español mapeado con `date('w')` o `IntlDateFormatter`.

#### RC-4: Discrepancias de Esquema Relacional (Columnas Inexistentes)
El esquema real en `database_schema.sql` y PostgreSQL `vgh2025` define:
- `personal`: clave primaria `id_personal`, `sueldo`, `nombre_completo`.
- `labores`: claves foráneas `id_personal` e `id_sector` (**no** `personal_id` ni `sector_id`).
- `sectores`: únicamente tiene `id_sector` y `nombre_sector`. **No existen** `area_hectareas`, `ubicacion`, ni `is_active`.
- `insumos`: tiene `stock` y `unidad`. **No existen** `stock_actual`, `unidad_medida`, ni `stock_minimo`.
- `usuarios`: tiene `is_active` (tipo `BOOLEAN`), `personal_id`, `rol_id`. **No existen** `nombre_completo` ni `activo`.
- **Impacto:** Cuando las vistas intentan acceder a estas claves (`$sector['area_hectareas']`, `$insumo['stock_actual']`, `$labor['personal_id']`), PHP 8.4 emite `ErrorException: Undefined array key` o falla con error de cálculo.

#### RC-5: Inconsistencia Booleana en PostgreSQL (`boolean = integer`)
- **Evidencia histórica:** `ERROR: el operador no existe: boolean = integer`.
- **Explicación:** En `UsuarioController.php` y vistas, se pasa `activo = 1` o `0`. PostgreSQL rechaza comparaciones implícitas entre booleanos y enteros sin cast explícito.

#### RC-6: Vulnerabilidad Fatal en Filtro CSRF (`CSRFFilter.php`)
- **Evidencia:** En `app/Filters/CSRFFilter.php`:
  ```php
  if (!hash_equals(csrf_hash(), $token))
  ```
  Si una petición no contiene el campo CSRF (`$token === null`), en PHP 8.4 `hash_equals(string, null)` arroja inmediatamente un `Uncaught TypeError`, interrumpiendo el flujo con un error 500 en lugar de retornar una respuesta HTTP 403 o una redirección limpia.

---

## 4. Auditoría de Gobernanza SDLC y Documentación Técnica (R4)

### 4.1. Estado Actual de `docs/celula_ti/`
El directorio cuenta actualmente con 7 archivos markdown:
1. `docs/celula_ti/README.md`: Manifiesto y resumen de integrantes.
2. `docs/celula_ti/perfil_tech_lead.md`: Perfil resumido (28 líneas).
3. `docs/celula_ti/perfil_backend_dev.md`: Perfil resumido (47 líneas).
4. `docs/celula_ti/perfil_frontend_dev.md`: Perfil resumido (29 líneas).
5. `docs/celula_ti/perfil_qa_security.md`: Perfil resumido (32 líneas).
6. `docs/celula_ti/perfil_devops_doc.md`: Perfil resumido (26 líneas).
7. `docs/celula_ti/politicas_calidad_sdlc.md`: Políticas preliminares (58 líneas).

### 4.2. Especificaciones Requeridas para Cumplir con R4
Para convertir este repositorio en la **base de conocimientos viva** exigida por la Célula TI, se deben formalizar y expandir las siguientes especificaciones:

#### A. Definición Profunda de Roles Seniors
Cada perfil debe incluir:
- **Misión y Alcance Técnico:** Nivel de autonomía y áreas de veto.
- **Herramientas & Tecnologías Específicas:** Versiones exactas, linter rules, extensiones.
- **Protocolos de Interacción Inter-Rol:**
  - Cómo el Tech Lead autoriza PRs arquitectónicos.
  - Cómo QA & Security bloquea pasos a producción si PHPUnit o análisis OWASP fallan.
  - Cómo DevOps & Docs valida la reproducibilidad de despliegues y runbooks.
- **Listas de Verificación Autoevaluadas (Self-Checklists):** Criterios rigurosos antes de transferir una tarea.

#### B. Estándares de Ingeniería (`docs/celula_ti/estandares_ingenieria.md`) [NUEVO DOCUMENTO]
Se requiere un documento maestro que unifique:
1. **Estilo de Código (Code Style):**
   - PHP: Estándar PSR-12 / PER-CS 2.0. Declaración estricta de tipos `declare(strict_types=1);` donde aplique, tipado explícito en argumentos y retornos.
   - JS: ECMAScript 2022+ Vanilla, indentación a 4 espacios, nombrado camelCase para variables y PascalCase para clases.
   - CSS: Metodología BEM rigurosa (`.bloque__elemento--modificador`), unidades relativas `rem` basadas en Reset 62.5% (`1rem = 10px`).
2. **Convenciones de Nombrado:**
   - Base de Datos: `snake_case` en plural para tablas (`labores_insumos`), singular con prefijo para claves primarias (`id_personal`, `id_labor`), sufijos claros para llaves foráneas (`rol_id`, `personal_id`).
   - Controladores: `PascalCase` con sufijo `Controller` (`PersonalController`) salvo `Home`.
   - Modelos: `PascalCase` con sufijo `Model` (`InsumoModel`).
   - Vistas: Nombres semánticos en minúsculas organizados por subdirectorios (`app/Views/<entidad>/<accion>.php`).
3. **Flujo de Trabajo Git (Git Flow) & Ramas:**
   - `main`: Código productivo, estable y auditado.
   - `develop`: Rama base para integración continua.
   - `feature/<modulo>-<descripcion>`: Nuevas funcionalidades.
   - `fix/<incidencia>`: Corrección de bugs.
   - `release/<version>`: Preparación de versión y congelamiento de pruebas.
4. **Convención de Commits (Conventional Commits):**
   - Formato: `<tipo>(<alcance>): <descripción concisa>`
   - Tipos permitidos: `feat`, `fix`, `refactor`, `test`, `docs`, `chore`, `perf`, `security`.
5. **Buenas Prácticas CodeIgniter 4:**
   - Desacoplamiento de controladores hacia capas de Servicio (`Services/`).
   - Uso de Query Builder con parámetros enlazados; prohibición total de interpolación directa de variables en consultas SQL.
   - Manejo de transacciones ACID en operaciones compuestas (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`).

#### C. Políticas de Calidad & SDLC (`docs/celula_ti/politicas_calidad_sdlc.md` [EXPANSIÓN])
1. **Criterios de Aceptación por Módulo:**
   - Requisitos funcionales explícitos para Personal, Labores, Insumos, Sectores, Usuarios y Dashboard.
2. **Definition of Ready (DoR):**
   - Requisito documentado, modelo de datos definido, impacto en seguridad evaluado.
3. **Definition of Done (DoD):**
   - Código libre de deprecaciones PHP 8.4.
   - 100% de tests PHPUnit aprobados.
   - Verificación de cero entradas `CRITICAL`, `ERROR` o `WARNING` en `writable/logs/`.
   - Cero scroll horizontal (`scrollWidth <= clientWidth`).
   - Documentación actualizada en `context.md` y `README.md`.
4. **Guía de Revisión de Código (Code Review Guidelines):**
   - Matriz de revisión por pares, criterios de aprobación y rechazo inmediato.

#### D. Manual de Operaciones y Mantenimiento (`docs/celula_ti/manual_operaciones_mantenimiento.md`) [NUEVO DOCUMENTO]
1. **Configuración de Servidor:**
   - Apache 2.4 Win64 con `mod_rewrite`, `mod_headers`, `mod_deflate`.
   - PHP 8.4 con extensiones `pgsql`, `pdo_pgsql`, `intl`, `mbstring`, `curl`.
2. **Mantenimiento Periódico:**
   - Tareas en PostgreSQL: `VACUUM ANALYZE`, reindexación de índices B-tree concurrentes.
   - Rotación y purga de logs en `writable/logs/` (política de retención a 30 días).
   - Depuración de sesiones inactivas y limpieza de cache con `php spark cache:clear`.

#### E. Plan de Recuperación ante Desastres y Procedimiento de Rollback (`docs/celula_ti/plan_recuperacion_desastres_rollback.md`) [NUEVO DOCUMENTO]
1. **Estrategia de Respaldos de Base de Datos:**
   - Respaldos diarios automáticos con `pg_dump`:
     ```bash
     pg_dump -U postgres -d vgh2025 -F c -b -v -f "backups/vgh2025_%date:~10,4%%date:~4,2%%date:~7,2%.dump"
     ```
   - Procedimiento de restauración rápida con `pg_restore`.
2. **Procedimientos de Rollback en Despliegue:**
   - Rollback de código: Retroceso a tag estable mediante `git checkout tags/<version_estable>`.
   - Rollback de esquema: Scripts reversibles en migraciones o restauración de snapshot de base de datos.
3. **Protocolo de Triage de Incidentes:**
   - Clasificación por severidad (P1 Bloqueante, P2 Mayor, P3 Menor) y tiempos máximos de respuesta (SLA).

#### F. Actualización y Conciliación de `context.md` y `README.md`
- **En `README.md`:**
  - Corregir la referencia obsoleta a PHP 8.1+ y Bootstrap 5 (reemplazar por PHP 8.4+ y Sistema BEM nativo Reset 62.5%).
  - Vincular formalmente la documentación viva en `docs/celula_ti/`.
  - Detallar el procedimiento de ejecución de la suite de pruebas unitarias (`.\vendor\bin\phpunit`).
- **En `context.md`:**
  - Actualizar la Sección 6 ("Próximos Pasos") reflejando los avances de estabilización backend, resolución de discrepancias de esquema y la nueva suite de pruebas automatizadas de 4 niveles.

---

## 5. Estrategia de Pruebas Automatizadas en Cuatro Niveles (Test Tiers)

Para garantizar un **100% de aprobación en PHPUnit** y **cero errores en logs**, la suite de pruebas debe organizarse bajo una arquitectura de 4 niveles:

```text
tests/
├── unit/                       # Nivel 1 & 2: Pruebas unitarias de modelos, helpers y validadores
│   ├── HealthTest.php          # Sanidad de entorno
│   ├── PersonalModelTest.php   # Validaciones y callbacks de Personal
│   ├── SectorModelTest.php     # Validaciones con acentos y números
│   ├── InsumoModelTest.php     # Validaciones alfanuméricas y cálculos de valor
│   ├── LaborModelTest.php      # Validaciones y joins de labores
│   └── UsuarioModelTest.php    # Hash BCRYPT y validación is_active booleano
├── feature/                    # Nivel 1, 2 & 3: Pruebas HTTP de controladores y filtros
│   ├── AuthControllerTest.php  # Login, autenticación, sesión y logout
│   ├── DashboardTest.php       # KPIs y métricas en /menu
│   ├── PersonalTest.php        # CRUD completo de trabajadores
│   ├── LaboresTest.php         # CRUD y transacciones de labores con insumos
│   ├── SectoresTest.php        # CRUD y detalles de sectores
│   ├── InsumosTest.php         # CRUD, control de existencias y búsqueda
│   └── UsuariosTest.php        # Gestión de cuentas, roles y activación
├── security/                   # Nivel 3: Pruebas de defensividad OWASP
│   ├── CSRFProtectionTest.php  # Verificación de tokens y seguridad ante null
│   ├── XSSSanitizationTest.php # Escape en vistas y sanitización de salida
│   └── AccessControlTest.php   # RBAC y protección de rutas sin sesión
└── integration/                # Nivel 4: Flujos de negocio integrales E2E
    └── AgronomicWorkflowTest.php # Ciclo completo de faena agrícola y Kardex
```

### 5.1. Nivel 1: Cobertura de Funcionalidad Base (Tier 1: Feature Coverage)
Valida que cada ruta, método HTTP y controlador responda de acuerdo a su contrato:
- **`Home`:**
  - `GET /` y `GET /login`: Retorna 200 OK con formulario de acceso.
  - `POST /authenticate`: Validación exitosa genera variables de sesión (`usuario_logueado`, `usuario_id`, `rol_id`) y retorna JSON de redirección a `/menu`.
  - `GET /menu`: Con sesión activa retorna 200 OK y vista con datos calculados (`totalTrabajadores`, `totalLabores`, `totalSectores`, `totalInsumos`, `totalConsumo`).
  - `GET /menu`: Sin sesión activa redirige con 302 a `/`.
  - `GET /logout`: Destruye la sesión y redirige a `/`.
- **`PersonalController`:**
  - `GET /personal`: 200 OK con listado de operarios.
  - `GET /personal/listar`: 200 OK con arreglo JSON.
  - `POST /personal/guardar`: Inserción de operario válido redirige a `/personal` con mensaje de éxito.
  - `GET /personal/ver/{id}` y `GET /personal/editar/{id}`: 200 OK con datos precargados.
  - `POST /personal/actualizar/{id}`: Modificación exitosa del trabajador.
  - `DELETE /personal/eliminar/{id}`: Eliminación física retorna JSON exitoso.
- **`LaborController`:**
  - `GET /labores`: 200 OK con bitácora agronómica.
  - `GET /labores/listar`: 200 OK con estructura paginada a 50 registros y estadísticas.
  - `POST /labores/guardar`: Registra labor y relaciones de insumos en tabla `labores_insumos`.
  - `GET /labores/editar/{id}`: Acceso compatible a `id_personal` y `id_sector`.
- **`SectorController`:**
  - `GET /sectores` y `GET /sectores/listar`: 200 OK con cuarteles.
  - `POST /sectores/guardar`: Creación de cuartel vitícola.
  - `GET /sectores/ver/{id}`: Renderizado seguro sin fallar por ausencia de `area_hectareas`.
- **`InsumoController`:**
  - `GET /insumos`: 200 OK con existencias.
  - `POST /insumos/guardar`: Registro de insumo con cálculo automático de `valor_total`.
  - `GET /insumos/ver/{id}`: Renderizado seguro sin fallar por ausencia de `stock_actual`.
- **`UsuarioController`:**
  - `GET /usuarios`: 200 OK con dotación de usuarios y roles.
  - `POST /usuarios/guardar`: Encriptación BCRYPT automática y asignación de `is_active`.
  - `POST /usuarios/cambiarEstado/{id}`: Modificación booleana de estado.

### 5.2. Nivel 2: Casos Límite y Datos Extremos (Tier 2: Boundary & Edge Cases)
Garantiza que la aplicación maneje datos reales del entorno vitivinícola chileno sin falsos rechazos:
- **Caracteres con Tildes, Ñ y Números en Nombres:**
  - Creación de Trabajador con nombre "María José Ñuñoa O'Higgins" -> Aprobado (regex `\p{L}`).
  - Creación de Sector con nombre "Cuartel N° 4 - Añada 2024" o "Lote B-12" -> Aprobado (reemplazo de regla restrictiva `alpha_space` por regex alfanumérica permisiva).
  - Creación de Insumo "Fertilizante NPK 20-20-20" o "Botella Burdeos 750ml" -> Aprobado.
- **Valores Nulos y Campos Opcionales:**
  - Creación y visualización de trabajador con `sueldo = null` -> Vista formatea `$0` o `-` sin deprecación.
  - Visualización de trabajador sin `telefono` ni `fecha_ingreso` -> Formateo limpio.
  - Labor sin trabajador asignado (`id_personal = null`) o sin sector -> Vista muestra "Sin asignar".
- **Límites Numéricos:**
  - Insumo con `stock = 0`, `precio_unitario = 0.00`.
  - Personal con `sueldo = 99999999.99`.
- **Identificadores Inexistentes:**
  - Consulta a `/personal/ver/999999`, `/labores/editar/999999`, `/sectores/ver/999999` -> Emite `PageNotFoundException` con HTTP 404 limpio, sin errores no controlados.

### 5.3. Nivel 3: Seguridad y Defensividad OWASP Top 10 (Tier 3: Security & Combinations)
Auditoría automatizada de los vectores de ataque más comunes:
- **A01: Broken Access Control & RBAC:**
  - Intento de acceso a `/menu`, `/personal`, `/labores`, `/sectores`, `/insumos`, `/usuarios` sin cookie de sesión activa -> 302 Redirect inmediato a `/login`.
  - Intento de usuario autenticado de eliminar su propia cuenta en `/usuarios/eliminar/{propio_id}` -> Rechazado con mensaje de seguridad.
  - Intento de auto-desactivación en `/usuarios/cambiarEstado/{propio_id}` -> Rechazado.
- **A02: Cryptographic Failures:**
  - Comprobación de que las contraseñas en `usuarios` se almacenan exclusivamente con algoritmo BCRYPT (`$2y$10$...`) y nunca en texto plano.
  - Verificación de que los endpoints JSON y vistas nunca devuelven el hash del campo `password`.
- **A03: Injection (SQLi & XSS):**
  - Parámetros de búsqueda con payloads SQL (`' OR '1'='1`, `1; DROP TABLE personal;`) en `/personal/buscar?q=...` -> Manejo parametrizado seguro por el Query Builder.
  - Payloads de XSS (`<script>alert(1)</script>`, `<img src=x onerror=alert(1)>`) ingresados en `nombre_completo` o `comentarios` -> Verificación de que las vistas renderizan `&lt;script&gt;` mediante `esc()` o `vghEscape()`.
- **A05: Security Misconfiguration & Cabeceras HTTP:**
  - Inspección de cabeceras de respuesta en peticiones web: Verificación de presencia de `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, y `Content-Security-Policy`.
- **A08: Robustez del Filtro CSRF:**
  - Petición POST sin token CSRF (token nulo) -> Comprobación de que `CSRFFilter` no arroje `TypeError` en `hash_equals()` y retorne código 403 o redirección controlada.
  - Petición con token CSRF inválido -> Rechazada.
  - Petición con token CSRF válido -> Aprobada.

### 5.4. Nivel 4: Flujos de Negocio Integrales y Verificación de Cero Logs (Tier 4: Real-World Scenarios)
Simulación de operaciones reales de campo y verificación estricta de registros:
- **Flujo E2E Cuaderno de Campo & Descuento de Insumos:**
  1. Supervisor inicia sesión mediante `/authenticate`.
  2. Crea un sector vitícola ("Cuartel 9 - Syrah").
  3. Registra un trabajador ("Pedro Morales", RUT "15.432.198-7").
  4. Crea un insumo de bodega ("Fungicida Sistémico", stock: 50 kg, precio: $20.000).
  5. Registra una labor agrícola ("Aplicación Preventiva", sector: Cuartel 9, operario: Pedro Morales, insumo: Fungicida Sistémico, cantidad: 5 kg).
  6. **Verificación de Transaccionalidad:** Confirmar que la labor se insertó y que el stock del insumo se descontó atómicamente a 45 kg.
  7. **Verificación de Dashboard:** Confirmar que las métricas reflejan los incrementos y costos asociados.
- **Flujo de Rollback por Error en Insumos:**
  - Intento de registrar labor solicitando una cantidad superior al stock disponible (o provocando un error intencional en la transacción):
  - Confirmar que la transacción ejecuta `$db->transRollback()`, no se crea la labor y el inventario permanece intacto.
- **Aserción de Cero Registros en Logs:**
  - Al concluir la suite completa de pruebas, el script de aserción lee el archivo `writable/logs/log-{Y-m-d}.log` generado durante la prueba y comprueba que contenga **0 líneas** con prefijos `CRITICAL`, `ERROR` o `WARNING`.

---

## 6. Matriz de Características Descubiertas (Features Discovered)

| # | Categoría | Característica | Descripción | Entradas | Salidas | Comportamiento ante Error | Descubierto Vía |
|---|---|---|---|---|---|---|---|
| 1 | Auth | Login Web | Muestra pantalla de inicio de sesión con frame-busting y CSP | `GET /`, `GET /login` | HTML de vista `login.php` | Redirección estándar | `Home.php`, `Routes.php` |
| 2 | Auth | Autenticación BCRYPT | Valida credenciales contra `usuarios` con hash BCRYPT y delay anti-fuerza bruta | `POST /authenticate` (usuario, clave) | JSON `{success: true, redirect: '...'}` | JSON `{success: false, message: '...'}` | `Home.php:116` |
| 3 | Dashboard | Panel Directivo | Renderiza KPIs, gráficos Chart.js y últimas 5 labores | `GET /menu` (requiere sesión) | HTML de vista `menu.php` | 302 Redirect a `/` si no está logueado | `Home.php:22` |
| 4 | Personal | Listado Web & API | Lista trabajadores con sus roles asociados y paginación a 50 | `GET /personal`, `GET /personal/listar` | HTML vista o JSON `{success: true, data: [...]}` | Mensaje en flash o JSON `{success: false}` | `PersonalController.php:40` |
| 5 | Personal | Registro de Trabajador | Inserta ficha laboral con RUT chileno único y sueldo | `POST /personal/guardar` (datos trabajador + CSRF) | 302 Redirect a `/personal` con flash `success` | 302 Redirect back con errores de validación | `PersonalController.php:94` |
| 6 | Personal | Edición de Trabajador | Modifica ficha laboral de operario existente | `POST /personal/actualizar/{id}` | 302 Redirect a `/personal` con flash `success` | 302 Redirect back con errores de validación | `PersonalController.php:149` |
| 7 | Personal | Eliminación de Personal | Borra trabajador mediante verbo DELETE | `DELETE /personal/eliminar/{id}` | JSON `{success: true, message: '...'}` | JSON `{success: false}` | `PersonalController.php:187` |
| 8 | Labores | Bitácora Agronómica | Cuaderno de campo con filtro por fechas, sector, operario | `GET /labores`, `GET /labores/listar` | HTML o JSON paginado a 50 registros + stats | JSON `{success: false, message: '...'}` | `LaborController.php:40` |
| 9 | Labores | Registro de Labor & Insumos | Guarda faena de campo y vincula insumos utilizados | `POST /labores/guardar` (fecha, personal, sector, insumos[]) | 302 Redirect a `/labores` con flash `success` | Transacción rollback, redirect back con error | `LaborController.php:174` |
| 10 | Labores | Edición de Faena | Modifica labor y resuelve claves `id_personal` / `id_sector` | `GET /labores/editar/{id}`, `POST /actualizar/{id}` | HTML formulario o 302 Redirect con éxito | 404 si ID no existe, redirect back con error | `LaborController.php:242` |
| 11 | Sectores | Cuarteles Vitícolas | Gestión de zonas de viñedo y variedades de uva | `GET /sectores`, `GET /sectores/listar` | HTML vista o JSON de sectores | JSON `{success: false}` | `SectorController.php:40` |
| 12 | Sectores | Detalle de Cuartel | Muestra cuartel y labores históricas asociadas | `GET /sectores/ver/{id}` | HTML de vista `sectores/ver.php` | 404 PageNotFoundException | `SectorController.php:201` |
| 13 | Insumos | Inventario & Bodega | Control de existencias, precios y categorías | `GET /insumos`, `GET /insumos/activos` | HTML vista o JSON `{success: true}` | JSON `{success: false}` | `InsumoController.php:40` |
| 14 | Insumos | Detalle de Insumo | Muestra ficha de insumo y consumo en últimos 30 días | `GET /insumos/ver/{id}` | HTML de vista `insumos/ver.php` | 404 PageNotFoundException | `InsumoController.php:184` |
| 15 | Usuarios | Control de Accesos | Administración de cuentas de usuario del sistema | `GET /usuarios`, `POST /usuarios/guardar` | HTML vista o 302 Redirect con éxito | Redirect back con errores | `UsuarioController.php:34` |
| 16 | Usuarios | Cambio de Estado Activo | Conmuta estado `is_active` evitando auto-desactivación | `POST /usuarios/cambiarEstado/{id}` | JSON `{success: true, message: '...'}` | JSON `{success: false, message: '...'}` | `UsuarioController.php:210` |
| 17 | Seguridad | Filtro Anti-CSRF | Valida tokens CSRF en métodos mutantes POST/PUT/DELETE | Headers HTTP o campo POST `csrf_token` | Permite el paso al controlador | 403 Forbidden o Redirect back con error | `CSRFFilter.php` |
| 18 | Seguridad | Filtro SecureHeaders | Inyecta CSP, X-Frame-Options, X-Content-Type-Options | Todas las peticiones HTTP | Cabeceras añadidas al objeto Response | N/A | `Config\Filters.php:81` |
| 19 | Integración | API B2B Provisionar | Endpoint para creación temporal de prospectos trial | `POST /apiintegration/provisionar` (Bearer token) | 201 Created JSON con credenciales | 401 Unauthorized si token es inválido | `ApiIntegration.php:20` |

---

## 7. Casos Límite Descubiertos (Edge Cases)

| # | Característica | Entrada / Condición | Comportamiento Observado / Esperado | Riesgo / Estado |
|---|---|---|---|---|
| 1 | PHPUnit Runner | Ejecución `.\vendor\bin\phpunit` sin flags | Exits con código 1 por warning de cobertura (`failOnWarning="true"`) | **Fallo Crítico:** Rompe CI/CD si no se pasa `--no-coverage` o se ajusta configuración. |
| 2 | Personal Index | Trabajador con `sueldo = null` | `number_format(null)` arroja aviso `E_DEPRECATED` en PHP 8.4 | **Defecto:** Requiere cast estricto `(float)($sueldo ?? 0)`. |
| 3 | LaborInsumo Model | Llamada a `agregarInsumoALabor()` | Parámetro `$cantidad = null` implícito genera `E_DEPRECATED` | **Defecto corregido localmente:** Requiere validación de tipado `?float`. |
| 4 | Labores Ver | Vista de detalle de labor | `strftime()` arroja aviso `E_DEPRECATED` | **Defecto corregido localmente:** Reemplazado por mapeo de días en español. |
| 5 | Labores Editar | Registro con `id_personal` | Vista accede a `$labor['personal_id']` y arroja `Undefined array key` | **Defecto corregido localmente:** Controlador mapea `personal_id` = `id_personal`. |
| 6 | Sectores Ver | Visualización de sector `/sectores/ver/{id}` | Vista evalúa `$sector['area_hectareas']` y `$sector['is_active']` inexistentes en DB | **Defecto Activo:** Arroja `Undefined array key` en tiempo de ejecución. |
| 7 | Insumos Ver | Visualización de insumo `/insumos/ver/{id}` | Vista evalúa `$insumo['stock_actual']`, `$unidad_medida`, `$estadisticas` no enviadas | **Defecto Activo:** Arroja `Undefined array key` y `Undefined variable`. |
| 8 | Usuarios Actualizar | Envío de formulario de edición | Controlador usa clave `'activo'` que no coincide con `is_active` ni es permitida en modelo | **Defecto Activo:** El estado no se actualiza y en PostgreSQL falla comparación integer. |
| 9 | CSRFFilter | Petición POST sin token CSRF (`$token === null`) | `hash_equals(csrf_hash(), null)` provoca `Fatal TypeError` no capturado | **Vulnerabilidad Activa:** Causa error 500 en lugar de 403 Forbidden. |
| 10 | Sector Model | Nombre con acentos o números ("Sector 4 - Viñedo") | Regla `alpha_space` rechaza el nombre ("solo puede contener letras") | **Defecto Activo:** Falso positivo de validación; impide nombrar cuarteles vitivinícolas reales. |
| 11 | Insumo Model | Insumo "Botella 750ml" o "NPK 20-20-20" | Regla `alpha_space` en `nombre_insumo`, `unidad`, `categoria` rechaza el insumo | **Defecto Activo:** Falso positivo; bloquea nombres de fertilizantes y medidas estándar. |
| 12 | Home Controller | Usuario no autenticado accede a `/menu` | Anteriormente método tipado `: string` retornaba `RedirectResponse`, arrojando `TypeError` | **Defecto corregido:** Verificado en logs de 2026-10-13. |
| 13 | Tests Database | Modelo ejecutando `information_schema.columns` en tests | Falla con `SQLite3Exception: no such table: information_schema.columns` | **Defecto de Arquitectura:** Desconexión entre entorno de test SQLite y sintaxis PostgreSQL. |
| 14 | Labores Guardar | Creación de faena con insumos | No descuenta stock en tabla `insumos` ni valida si la existencia es suficiente | **Brecha Funcional:** Incumple requerimiento de Kardex transaccional atómico. |
| 15 | Usuario Eliminar | Administrador intenta eliminar su propia cuenta logueada | Controlador valida `if ($id == session()->get('usuario_id'))` y rechaza | **Comportamiento Seguro:** Mitiga auto-bloqueo del administrador. |

---

## 8. Conclusiones y Hoja de Ruta para los Agentes Implementadores

1. **Corrección de PHPUnit (`phpunit.xml`):**
   - Asegurar que `phpunit.xml` tenga `failOnWarning="false"` o configure la cobertura condicionalmente para que el comando `.\vendor\bin\phpunit` ejecute con 100% de éxito de forma inmediata.
2. **Corrección de Errores y Deprecaciones (R1):**
   - En `SectorModel` e `InsumoModel`, reemplazar la regla `alpha_space` por regex unicode que acepte letras con tildes, números, guiones, puntos y espacios (`regex_match[/^[\p{L}\p{N}\s\.\'\-\/\%\#]+$/u]`).
   - En `app/Views/sectores/ver.php` y `app/Views/insumos/ver.php`, reemplazar el acceso a columnas inexistentes (`area_hectareas`, `stock_actual`, `unidad_medida`) por coalescencia defensiva y alias de columnas reales (`stock`, `unidad`).
   - En `CSRFFilter.php`, asegurar que `$token` sea convertido a string antes de llamar a `hash_equals()` (`hash_equals(csrf_hash(), (string)($token ?? ''))`).
   - En `UsuarioController.php`, unificar el uso de `is_active` con booleanos nativos de PostgreSQL.
3. **Despliegue de la Suite de Pruebas de 4 Niveles (R2):**
   - Implementar pruebas unitarias y de integración para todos los controladores y modelos.
   - Utilizar `FeatureTestTrait` de CodeIgniter 4 con sesiones simuladas (`withSession()`) para auditar todas las rutas de la aplicación.
   - Configurar pruebas de transaccionalidad atómica para el consumo de insumos en faenas agrícolas.
4. **Institucionalización de la Gobernanza SDLC en `docs/celula_ti/` (R4):**
   - Formalizar `estandares_ingenieria.md`, `manual_operaciones_mantenimiento.md` y `plan_recuperacion_desastres_rollback.md`.
   - Expandir los perfiles de los roles seniors con protocolos de interacción y checklists de autoevaluación.
   - Sincronizar y actualizar `context.md` y `README.md`.
