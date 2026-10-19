# Project: VGH SGI — Sistema de Gestión Integral Vitivinícola

## Architecture
- **Framework**: CodeIgniter 4.x (MVC, Routing, Filters, CSRF, Security Headers)
- **Runtime**: PHP 8.4+ (Strict typing, IntlDateFormatter, Null-safe formatting, explicit nullable types)
- **Database**: PostgreSQL 14+/16+ (`vgh2025`, schema `public`, ACID transaction blocks)
- **Frontend**: Vanilla ES6+ JS, CSS3 Nativo BEM con Reset 62.5% (1rem = 10px), Chart.js
- **Testing**: PHPUnit 10.5+ (`.\vendor\bin\phpunit`)
- **Documentation**: Living SDLC Knowledge Base (`docs/celula_ti/`), `context.md`, `README.md`

## Feature Inventory
| # | Feature | Description | Milestone | Source |
|---|---------|-------------|-----------|--------|
| 1 | Schema: Personal ID Alignment | Unify `id_personal` and `personal_id` across models, controllers, and views (`labores/crear`, `labores/editar`, `usuarios`). Eliminate `Undefined array key "personal_id"`. | M1 | Survey B01 |
| 2 | Schema: Sector ID Alignment | Unify `id_sector` and `sector_id` across views (`labores/crear`, `labores/editar`, `labores/index`), models, and controllers. | M1 | Survey B02 |
| 3 | Schema: Sector Metrics & DivisionByZero | Safely handle `area_hectareas` (absent in PostgreSQL `sectores`) and prevent `DivisionByZeroError` and `number_format(null)` in `sectores/ver.php`. | M1 | Survey B03 |
| 4 | Schema: Insumos Stock & Units Alignment | Unify `stock_actual`, `stock_minimo`, `unidad_medida` with actual table columns (`stock`, `unidad`). Fix broken JavaScript syntax (`const stockActual = ;`). | M1 | Survey B04 |
| 5 | Form CSRF Validation Harmonization | Remove hardcoded `['csrf_token' => 'required']` in `SectorController`, `InsumoController`, `UsuarioController`. Support native CI4 `csrf_test_name` and AJAX token validation. | M1 | Survey B05 / S01 |
| 6 | Password Double-Hashing Fix | Prevent double-hashing in `UsuarioController::actualizar()` and allow updating user records without forcing password reset. | M1 | Survey B06 |
| 7 | Spanish & Alphanumeric Input Validation | Replace `alpha_space` in `SectorModel` and `InsumoModel` with Unicode UTF-8 regexes supporting accents (á, é, í, ó, ú, ñ, Ñ), numbers, and symbols. | M1 | Survey B07 |
| 8 | PHP 8.4 Deprecation & Null-Safety | Fix implicit nullable parameter in `LaborInsumoModel::agregarInsumoALabor`, fix `number_format(null)` in `personal/index.php`, `sectores/ver.php`, `insumos/ver.php`, verify zero `strftime` usages. | M1 | Survey B08 |
| 9 | PostgreSQL Boolean Type Casting | Ensure `is_active` in `UsuarioController`/`UsuarioModel` maps to PostgreSQL boolean (`true`/`false`), reconciling `activo` form input. | M1 | Survey B09 |
| 10 | Missing API & Controller Endpoints | Implement `PersonalController::getRoles()`, `SectorController::estadisticasApi()`, `UsuarioController::buscar()`, `UsuarioController::resetPassword()`, and wire them in `Routes.php`. | M1 | Survey B10 |
| 11 | OWASP Top 10: Global CSRF Hardening | Activate CSRF protection in `Filters.php` `$globals['before']`, protect all POST/DELETE routes (`/authenticate`, `api/insumos/*`), and ensure `form_open()` emits tokens. | M2 | Survey S01 |
| 12 | OWASP Top 10: AJAX CSRF Token Refresh | Update `dashboard.js` and `layouts/main.php` to capture refreshed CSRF tokens and update `meta[name="csrf-token"]` to prevent 403 on sequential AJAX requests. | M2 | Survey S02 |
| 13 | OWASP Top 10: CSP & Security Headers | Enable CSP headers properly via `App.php` and `Filters.php` (`secureheaders`), remove invalid `frame-ancestors` from `<meta>`, enforce X-Frame-Options and X-Content-Type-Options. | M2 | Survey S03 |
| 14 | OWASP Top 10: Contextual XSS Prevention | Add `esc()` to session flash messages in `layouts/main.php`, escape JS event handlers in `usuarios/index` and `personal/index`, sanitize AJAX DOM innerHTML with `window.vghEscape()`. | M2 | Survey S04 |
| 15 | PostgreSQL Transactional Kardex & Stock | Implement real stock deduction in `LaborController::guardar()` and `LaborInsumoModel`, wrap in PostgreSQL atomic transactions (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`) with stock availability validation. | M2 | Survey S05 |
| 16 | CSS BEM & Responsive Overflow Immunity | Add `html { font-size: 62.5%; }` to `login.css`, ensure `scrollWidth <= clientWidth` across all breakpoints (mobile, tablet, desktop). | M2 | Survey S06 |
| 17 | Test Infrastructure & Configuration | Resolve PHPUnit runner warning in `phpunit.xml.dist` (decouple missing coverage driver, configure `failOnWarning="false"`), configure automated test runner. | M-E2E | Survey T01 |
| 18 | Automated Multi-Tier Test Suite | Implement comprehensive tests for all 6 controllers (`Home`, `Personal`, `Labor`, `Sector`, `Insumo`, `Usuario`), models, filters, and business flows across Tiers 1-4. | M-E2E | Survey T02 |
| 19 | Zero Log Errors & Warnings Verification | Verify `writable/logs/` remains 100% free of CRITICAL, ERROR, WARNING during test runs and full route navigation. | M-E2E | Survey T03 |
| 20 | SDLC Governance & Engineering Standards | Author `estandares_ingenieria.md`, `manual_operaciones_mantenimiento.md`, `plan_recuperacion_desastres_rollback.md`, senior role profiles in `docs/celula_ti/`, and sync `context.md` + `README.md`. | M3 | Survey G01 |
| 21 | Final Acceptance & Tier 5 Hardening | Execute 100% E2E test pass across all modules, followed by adversarial coverage hardening and integrity verification. | M-Final | Final Acceptance |
| 22 | Pure CSS3 BEM Form & Card Design System | Unify vitivinícola styling for all module creation (`/crear`) and edition (`/editar`) forms in `dashboard.css`, eliminating unstyled HTML without Bootstrap. | M1/Frontend | Bugfix |
| 23 | PHP 8.4 Nullable Audit Timestamp Immunity | Safe null-coalescing and `!empty()` checks for missing PostgreSQL `created_at`/`updated_at` across `personal`, `labores`, `sectores`, `insumos`, `usuarios`. | M1/Backend | Bugfix |
| 24 | Bimodal AJAX Delete & Case-Insensitive Verif | Modernize `confirmarEliminacion` to AJAX with CSRF and toast redirection; dual-mode controllers (JSON/HTTP redirect); fix `strtolower($method) !== 'delete'`. | M1/M2 | Bugfix |
| 25 | User Password Reset, Search & State | Implement `UsuarioController::resetPassword()`, `buscar()`, and align `is_active` boolean field across model, controller, and views. | M1/Backend | Bugfix |

## Milestones
| # | Name | Scope | Dependencies | Status |
|---|------|-------|-------------|--------|
| M1 | Backend Functional Stabilization | Features 1–10, 22–25: Schema fixes, CSRF controller validation, double-hash fix, Unicode regexes, PHP 8.4 null safety, missing routes, form styles, AJAX delete. | None | DONE |
| M2 | OWASP Top 10 & Transactional Kardex | Features 11–16: Global CSRF filter, AJAX token refresh, CSP/headers, XSS contextual escaping, PostgreSQL atomic stock deduction, CSS BEM login fix. | M1 | DONE |
| M3 | SDLC Governance & Living Knowledge Base | Feature 20: Living docs in `docs/celula_ti/`, senior role definitions, engineering standards, maintenance manuals, rollback plans, `context.md` and `README.md` sync. | None | DONE |
| M-E2E | E2E Testing Track (Tiers 1–4) | Features 17–19: PHPUnit runner configuration, comprehensive test suite covering all controllers, models, and critical flows; zero log errors verification. | None | DONE |
| M-Final | Final Acceptance & Tier 5 Hardening | Feature 21: Full test suite execution against stabilized codebase (71 tests, 366 assertions, 100% pass, 0 log warnings/errors). | M1, M2, M3, M-E2E | DONE |

## Interface Contracts
### PersonalController ↔ Views & Usuarios
- `PersonalController::getRoles()`: GET endpoint returning JSON `[{id: int, nombre: string}]` for dynamic select hydration in worker forms.
- Schema contract: `personal.id_personal` is primary key; `labores.id_personal` is foreign key; `usuarios.personal_id` is foreign key.

### Sectores ↔ Cuaderno de Campo (Labores)
- `sectores.id_sector`: integer primary key.
- `labores.id_sector`: integer foreign key referencing `sectores.id_sector`.
- `SectorController::estadisticasApi()`: GET returning JSON `{horas_trabajadas: float, total_labores: int, insumos_usados: int}`.
- If `area_hectareas` is referenced, default to `1.0` or calculated surface, preventing division by zero.

### Insumos ↔ Labores (Kardex Transaccional)
- Deduct stock: Before completing labor creation, verify `insumos.stock >= required_quantity`.
- Transaction block:
  ```php
  $db->transBegin();
  // 1. Insert labor record
  // 2. Insert labor_insumos pivot record
  // 3. Update insumos: SET stock = stock - ? WHERE id_insumo = ? AND stock >= ?
  if ($db->transStatus() === false) {
      $db->transRollback();
      throw new \RuntimeException('Error en transacción de stock');
  }
  $db->transCommit();
  ```

### CSRF Protocol Contract (Frontend ↔ Backend)
- Token Name: `csrf_test_name` (configured in `Config\Security`).
- Header Name: `X-CSRF-TOKEN` or `X-Requested-With` + POST body field `csrf_test_name`.
- AJAX Interceptor: Reads `meta[name="csrf-token"]` or `csrf_test_name` cookie; on AJAX completion, updates `meta[name="csrf-token"]` and subsequent request headers.

## Code Layout
- Controllers: `app/Controllers/`
  - `Home.php`, `PersonalController.php`, `LaborController.php`, `SectorController.php`, `InsumoController.php`, `UsuarioController.php`
- Models: `app/Models/`
  - `PersonalModel.php`, `LaborModel.php`, `SectorModel.php`, `InsumoModel.php`, `UsuarioModel.php`, `LaborInsumoModel.php`
- Views: `app/Views/`
  - `layouts/main.php`, `login.php`, `menu.php`, `personal/`, `labores/`, `sectores/`, `insumos/`, `usuarios/`
- Configuration & Filters: `app/Config/`
  - `Routes.php`, `Filters.php`, `Security.php`, `App.php`, `Database.php`
- Public Assets: `public/assets/`
  - `css/dashboard.css`, `css/login.css`, `js/dashboard.js`, `js/login.js`
- Tests: `tests/`
  - `tests/unit/`, `tests/feature/`, `tests/controllers/`, `tests/models/`, `tests/security/`
- Documentation: `docs/celula_ti/`
  - `roles/`, `estandares_ingenieria.md`, `manual_operaciones_mantenimiento.md`, `plan_recuperacion_desastres_rollback.md`
