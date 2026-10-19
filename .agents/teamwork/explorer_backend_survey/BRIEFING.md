# BRIEFING — 2026-10-18T06:46:00Z

## Mission
Conduct a thorough, read-only technical investigation of the backend architecture, PostgreSQL database integration, and PHP 8.4 runtime stability for VGH SGI.

## 🔒 My Identity
- Archetype: explorer
- Roles: Backend Architecture & DB Schema Explorer
- Working directory: C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey
- Original parent: 833070fa-fa93-41e7-a3ee-e760dc76831e
- Milestone: Explorer 1 Backend & Schema Survey

## 🔒 Key Constraints
- Read-only investigation — do NOT implement
- Audit routes, controllers, models, migrations/schema, PHP 8.4 deprecations, validation regexes
- Output survey_backend.md and handoff.md, notify parent via send_message

## Current Parent
- Conversation ID: 833070fa-fa93-41e7-a3ee-e760dc76831e
- Updated: not yet

## Investigation State
- **Explored paths**:
  - `app/Config/Routes.php`, `Database.php`, `Filters.php`, `App.php`
  - All Controllers: `Home.php`, `PersonalController.php`, `LaborController.php`, `SectorController.php`, `InsumoController.php`, `UsuarioController.php`, `DebugController.php`, `ApiIntegration.php`, `BaseController.php`
  - All Models: `PersonalModel.php`, `LaborModel.php`, `SectorModel.php`, `InsumoModel.php`, `UsuarioModel.php`, `LaborInsumoModel.php`, `RolModel.php`
  - All Views in `app/Views/` (layouts, personal, labores, sectores, insumos, usuarios, menu, login)
  - Schema files: `database_schema.sql`, `esquema_actual_completo.sql`, `backup_vgh2025_13102026.sql`
  - Logs: `writable/logs/log-2026-10-18.log`, `log-2026-10-16.log`
  - Test suites: `tests/unit/HealthTest.php`, `tests/database/ExampleDatabaseTest.php`
- **Key findings**:
  1. **Schema Mismatches**:
     - `personal_id` vs `id_personal`: DB has `id_personal` in `personal` and `labores`, but `personal_id` in `usuarios`. Views `labores/crear.php` and `labores/editar.php` submit `personal_id`. `LaborController::editar` crashed with `Undefined array key "personal_id"` on 2026-10-18.
     - `sector_id` vs `id_sector`: DB has `id_sector`. Views `labores/crear.php` and `editar.php` send `sector_id`.
     - `area_hectareas`: Missing in PostgreSQL `sectores` table (only `id_sector`, `nombre_sector`). Views `sectores/ver.php`, `crear.php`, `editar.php` use `area_hectareas`, causing division by zero and PHP 8.4 `number_format(null)` deprecations.
     - `stock_actual` vs `stock` / `stock_minimo`: DB `insumos` only has `stock`. Views `insumos/ver.php` and `insumos/editar.php` use `stock_actual` and `stock_minimo`, causing JS crashes (`const stockActual = ;`) and `number_format(null)` deprecations.
     - `unidad_medida` vs `unidad`: Views expect `unidad_medida`, DB column is `unidad`.
     - `rol_id` vs `id_rol`: Views submit `id_rol`, `UsuarioController::actualizar` reads `rol_id` (sets null).
     - `activo` vs `is_active`: DB column is `is_active`, `UsuarioController::actualizar` and `cambiarEstado` attempt to write `activo`, failing or doing nothing.
     - Non-existent columns queried in `InsumoModel`: `estado` and `codigo` do not exist in table `insumos`. In `InsumoModel::getInsumosConFiltros`, category searches `unidad` (`$builder->like('unidad', $filtros['categoria'])`).
  2. **PHP 8.4 Runtime Traps**:
     - `strftime()`: Deprecated in 8.1, removed in 8.2+. Historical log in `log-2026-10-16.log` confirms `labores/ver.php` crashed on line 37. Currently 0 occurrences remain in `app/`.
     - `number_format(null)`: Deprecated in 8.1 / 8.4. Found in `personal/index.php`, `sectores/ver.php`, `insumos/ver.php`.
     - Case sensitivity of HTTP methods: `SectorController`, `InsumoController`, `UsuarioController` check `$this->request->getMethod() !== 'delete'` (risking casing mismatch in CI4).
     - Double password hashing in `UsuarioController::actualizar`: Hashes with `password_hash()` in controller, then `UsuarioModel::beforeUpdate` hashes it a second time.
     - Update validation lock in `UsuarioModel`: `password` is `'required'`, blocking profile updates without changing password; `is_unique` on `username`/`email` lacks ID ignore exceptions.
  3. **Spanish Validation Issues**:
     - `alpha_space` rule in CI4 strictly enforces `/\A[A-Z ]+\z/i`, rejecting all Spanish accents (`á, é, í, ó, ú, ñ, Ñ`), numbers (`0-9`), and punctuation in `SectorModel` (`nombre_sector`), `InsumoModel` (`nombre_insumo`, `unidad`, `categoria`).
  4. **Routes & CSRF**:
     - Dead routes called by frontend: `personal/getRoles` (called by `personal/index.php` and `usuarios/index.php`), `sectores/api/estadisticas` (called by `sectores/index.php`).
     - Dead route targets in `Routes.php`: `UsuarioController::resetPassword` and `UsuarioController::buscar` do not exist in the controller.
     - CSRF validation mismatch: `SectorController`, `InsumoController`, and `UsuarioController` do `$this->validate(['csrf_token' => 'required'])`, failing when forms submit standard CI4 token `csrf_test_name`.
     - Route groups for `insumos` and `usuarios` apply CSRF filter to all methods, including GET requests.
- **Unexplored areas**: None, full sweep complete.

## Key Decisions Made
- Audited all 9 controllers, 7 models, 8 views, 3 schema definitions, and 10 log files.
- Compiled exhaustive evidence chain with line numbers, code snippets, and remediation specifications.

## Artifact Index
- C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\DISPATCH.md — Dispatch log
- C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\BRIEFING.md — Persistent context & state
- C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\progress.md — Liveness heartbeat
- C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\survey_backend.md — Complete technical findings report
- C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\handoff.md — 5-component handoff report
