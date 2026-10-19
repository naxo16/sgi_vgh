## 2026-10-18T06:52:11Z
You are Worker M1: Backend Functional Stabilization Worker.
Your working directory is C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\worker_m1_backend.

MANDATORY INTEGRITY WARNING:
DO NOT CHEAT. All implementations must be genuine. DO NOT hardcode test results, create dummy/facade implementations, or circumvent the intended task. A teamwork_preview_auditor will independently verify your work. Integrity violations WILL be detected and your work WILL be rejected.

You MUST read the following authoritative files before writing any code:
1. C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\ORIGINAL_REQUEST.md
2. C:\Apache64\Apache24\htdocs\vgh_sgi\PROJECT.md
3. C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\survey_backend.md
4. C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_backend_survey\handoff.md

Your exclusive write ownership:
- app/Controllers/PersonalController.php
- app/Controllers/LaborController.php
- app/Controllers/SectorController.php
- app/Controllers/InsumoController.php
- app/Controllers/UsuarioController.php
- app/Controllers/Home.php
- app/Models/PersonalModel.php
- app/Models/LaborModel.php
- app/Models/SectorModel.php
- app/Models/InsumoModel.php
- app/Models/UsuarioModel.php
- app/Models/LaborInsumoModel.php
- app/Views/labores/crear.php, app/Views/labores/editar.php, app/Views/labores/index.php
- app/Views/sectores/crear.php, app/Views/sectores/editar.php, app/Views/sectores/ver.php
- app/Views/insumos/ver.php, app/Views/insumos/editar.php
- app/Views/personal/index.php
- app/Config/Routes.php

Your implementation scope (Features 1 to 10 in PROJECT.md):
1. Fix `personal_id` vs `id_personal` schema alignment in `labores/crear.php`, `labores/editar.php`, `LaborModel.php`, `UsuarioModel.php`. Resolve `Undefined array key "personal_id"` on `labores/editar/348`.
2. Fix `sector_id` vs `id_sector` schema alignment in `labores/crear.php`, `labores/editar.php`, `labores/index.php`.
3. Handle missing `area_hectareas` in `sectores` table: provide fallback safe values in `sectores/ver.php`, prevent `DivisionByZeroError` and `number_format(null)` in `sectores/ver.php`.
4. Fix `stock_actual`, `stock_minimo`, `unidad_medida` references in `insumos/ver.php` and `insumos/editar.php` so they map to actual columns (`stock`, `unidad`), fixing JS syntax error `const stockActual = ;`.
5. Harmonize CSRF form validation in `SectorController.php`, `InsumoController.php`, and `UsuarioController.php`: remove broken `$this->validate(['csrf_token' => 'required'])`, allowing standard CI4 tokens (`csrf_test_name`).
6. Remove manual `password_hash()` in `UsuarioController::actualizar()` to prevent double-hashing, and adjust `UsuarioModel` validation to allow updating without requiring password change.
7. Replace `alpha_space` in `SectorModel.php` and `InsumoModel.php` with regex allowing Spanish accented characters (á, é, í, ó, ú, Á, É, Í, Ó, Ú, ñ, Ñ), numbers, hyphens, slashes, and periods.
8. Resolve PHP 8.4 deprecations: fix implicit nullable parameter `?float $cantidad = null` in `LaborInsumoModel::agregarInsumoALabor`, fix `number_format(null)` in `personal/index.php:77`, `sectores/ver.php:52`, `insumos/ver.php:82`.
9. PostgreSQL boolean mapping: ensure `is_active` in `UsuarioController`/`UsuarioModel` is properly cast to boolean `true`/`false` and maps `activo` form input.
10. Implement missing controller methods and wire routes in `Routes.php`:
    - `PersonalController::getRoles()`
    - `SectorController::estadisticasApi()`
    - `UsuarioController::buscar()`
    - `UsuarioController::resetPassword()`

Verification:
- Execute `.\vendor\bin\phpunit --no-coverage` to verify existing tests pass.
- Execute validation tests to verify accented and numeric inputs are accepted.
- Document all modified files, line numbers, and verification command output in `handoff.md`.
- Write report to your working directory and message the orchestrator when complete.
