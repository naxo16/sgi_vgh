# Handoff Report — Explorer 3 (QA Testing & SDLC Governance Spec Miner)

## 1. Observation

1. **PHPUnit Execution & Warning Failure:**
   - Command executed: `.\vendor\bin\phpunit`
   - Result: Exited with code `1`.
   - Output verbatim:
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
   - In `phpunit.xml.dist` lines 11-12: `failOnWarning="true"` with `<coverage>` configured.
   - Command executed: `.\vendor\bin\phpunit --no-coverage` -> Exited with code `0` (5 tests, 7 assertions).

2. **Existing Test Coverage:**
   - Files in `tests/`: Only 3 test files exist: `tests/unit/HealthTest.php`, `tests/database/ExampleDatabaseTest.php`, `tests/session/ExampleSessionTest.php`.
   - Coverage: Exactly 0 tests for `Home.php`, `PersonalController.php`, `LaborController.php`, `SectorController.php`, `InsumoController.php`, `UsuarioController.php`, and `ApiIntegration.php`. Exactly 0 tests for all 7 application models.

3. **Log Audit in `writable/logs/`:**
   - 9 log files scanned (`log-2025-09-29.log` to `log-2026-10-18.log`).
   - `WARNING - [DEPRECATED] App\Models\LaborInsumoModel::agregarInsumoALabor(): Implicitly marking parameter $cantidad as nullable is deprecated` (117 occurrences).
   - `WARNING - [DEPRECATED] number_format(): Passing null to parameter #1 ($num) of type float is deprecated in APPPATH\Views\personal\index.php on line 77` (92 occurrences).
   - `WARNING - [DEPRECATED] Function strftime() is deprecated since 8.1, use IntlDateFormatter::format() instead in APPPATH\Views\labores\ver.php on line 37` (1 occurrence).
   - `CRITICAL - ErrorException: Undefined array key "personal_id" [Method: GET, Route: labores/editar/348] in APPPATH\Views\labores\editar.php on line 41` (2 occurrences).
   - `CRITICAL - TypeError: App\Controllers\Home::menu(): Return value must be of type string, CodeIgniter\HTTP\RedirectResponse returned` (1 occurrence).
   - `ERROR - SQLite3Exception: Unable to prepare statement: no such table: information_schema.columns` (1 occurrence).

4. **Schema Discrepancies and Inactive/Missing Columns:**
   - Ground truth in `database_schema.sql` and PostgreSQL `vgh2025`:
     - `personal`: `id_personal`, `nombre_completo`, `rut`, `sueldo`, `tipo_contrato`, `telefono`, `fecha_ingreso`, `rol_id`.
     - `labores`: `id_labor`, `fecha_labor`, `id_personal`, `tipo_labor`, `id_sector`, `comentarios`. (No `personal_id`, no `sector_id`, no `horas_trabajadas`).
     - `sectores`: `id_sector`, `nombre_sector`. (No `area_hectareas`, no `is_active`, no `ubicacion`).
     - `insumos`: `id_insumo`, `nombre_insumo`, `unidad`, `stock`, `precio_unitario`, `categoria`, `valor_total`. (No `stock_actual`, no `unidad_medida`, no `stock_minimo`).
     - `usuarios`: `id_usuario`, `username`, `password`, `email`, `is_active` (BOOLEAN), `rol_id`, `personal_id`. (No `activo`, no `nombre_completo`).
   - Views still referencing non-existent columns:
     - `app/Views/sectores/ver.php` lines 52, 60, 263, 271, 280, 421: `$sector['area_hectareas']`, `$sector['is_active']`.
     - `app/Views/insumos/ver.php` lines 82, 88, 97, 123, 323: `$insumo['stock_actual']`, `$insumo['unidad_medida']`, `$insumo['stock_minimo']`.
     - `app/Controllers/UsuarioController.php` lines 82, 137, 225: passes `'activo'` instead of `'is_active'`, passes `'nombre_completo'`.

5. **Validation Rules Rejecting Valid Inputs:**
   - In `app/Models/SectorModel.php` line 22: `'nombre_sector' => 'required|max_length[100]|is_unique[sectores.nombre_sector]|alpha_space'`.
   - In `app/Models/InsumoModel.php` lines 22-26: `'nombre_insumo'`, `'unidad'`, `'categoria'` validated with `alpha_space`.
   - `alpha_space` in CodeIgniter 4 strictly rejects digits (0-9), accented characters (á, é, í, ó, ú, ñ), slashes, and symbols. Sectors like "Cuartel 4 - Viñedo" or insumos like "Botella 750ml" and "NPK 20-20-20" are falsely rejected.

6. **Filter Null-Safety Flaw:**
   - In `app/Filters/CSRFFilter.php` line 30: `if (!hash_equals(csrf_hash(), $token))`.
   - In PHP 8.4: `hash_equals('abc', null)` throws `Uncaught TypeError: hash_equals(): Argument #2 ($user_string) must be of type string, null given`. Any POST without token triggers a fatal error 500.

7. **SDLC Governance State:**
   - `docs/celula_ti/` contains 7 introductory markdown files, but lacks `estandares_ingenieria.md`, `manual_operaciones_mantenimiento.md`, and `plan_recuperacion_desastres_rollback.md`.
   - `README.md` states "PHP 8.1+" and "Bootstrap 5", conflicting with `context.md` (PHP 8.4+ and CSS3 BEM Reset 62.5% without Bootstrap).

---

## 2. Logic Chain

1. From Observation 1: PHPUnit exits with code 1 solely due to `failOnWarning="true"` reacting to the absence of a code coverage driver. Removing coverage via `--no-coverage` or setting `failOnWarning="false"` resolves the runner exit code to 0.
2. From Observation 2: The current test suite does not exercise any controller, model, or route of the application. Therefore, passing tests does not guarantee operational stability until a multi-tiered test suite covering all modules is implemented.
3. From Observation 3 & 4: The 200+ warnings and critical exceptions in `writable/logs/` are caused by:
   - Deprecations in PHP 8.4 (null passed to `number_format`, implicit nullable parameters).
   - Inconsistencies between database column names (`id_personal`, `id_sector`, `stock`, `unidad`, `is_active`) and code/views accessing legacy or imagined names (`personal_id`, `sector_id`, `stock_actual`, `unidad_medida`, `area_hectareas`, `activo`).
4. From Observation 5: Agricultural entities inherently possess numerical and accent-bearing names. `alpha_space` directly conflicts with business reality and requirement R1.
5. From Observation 6: A security filter that throws an unhandled TypeError upon receiving a missing token represents an availability vulnerability. Coalescing `$token` to `(string)($token ?? '')` is mandatory.
6. From Observation 7: SDLC governance requirement R4 cannot be met without creating formal engineering standards, operations manuals, and disaster recovery runbooks, along with reconciling `README.md` and `context.md`.

---

## 3. Caveats

- The PostgreSQL database `vgh2025` is active and populated with 300+ records per table. Database tests running mutations (insert/update/delete) must be executed either within transactions that roll back (`transRollback()`) or against a dedicated test database/fixtures to prevent corrupting test data.
- SQLite cannot fully substitute PostgreSQL for tests that invoke PostgreSQL-specific SQL functions (`TO_CHAR`) unless queries are refactored to cross-database standards or mocked.

---

## 4. Conclusion

The testing infrastructure and codebase have been thoroughly audited. The root causes of all runtime errors, log deprecations, and validation failures have been identified, isolated, and documented with exact line numbers and remediation strategies.

A comprehensive survey report has been generated at:
`C:\Apache64\Apache24\htdocs\vgh_sgi\.agents\teamwork\explorer_qa_sdlc_survey\survey_qa_sdlc.md`

This document details:
1. The exact PHPUnit configuration adjustments needed.
2. Root-cause categorization of all logged errors in `writable/logs/`.
3. Complete specifications for `docs/celula_ti/` to fulfill requirement R4.
4. A four-tier testing strategy (Feature Coverage, Boundary/Edge Cases, Security OWASP Top 10, Real-World Business Workflows) to achieve 100% test pass and zero log errors.

---

## 5. Verification Method

To independently verify the observations:
1. **PHPUnit Warning Verification:**
   ```powershell
   .\vendor\bin\phpunit
   ```
   *Expected:* Code 1 with warning "No code coverage driver available".
   ```powershell
   .\vendor\bin\phpunit --no-coverage
   ```
   *Expected:* Code 0 with 5 tests, 7 assertions passed.
2. **Log Error Inspection:**
   ```powershell
   php .agents/teamwork/explorer_qa_sdlc_survey/parse_logs.php
   ```
   *Expected:* Outputs aggregated counts matching Section 3 of `survey_qa_sdlc.md`.
3. **Database Connection & Schema Verification:**
   ```powershell
   php .agents/teamwork/explorer_qa_sdlc_survey/test_pg_conn.php
   ```
   *Expected:* Outputs 300+ rows across all 7 PostgreSQL tables in `vgh2025`.
4. **Validation Rule Inspection:**
   Inspect `app/Models/SectorModel.php:22` and `app/Models/InsumoModel.php:22` to confirm `alpha_space` rule.
