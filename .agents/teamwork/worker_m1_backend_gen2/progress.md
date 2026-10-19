# Progress - Worker M1 Gen 2 Backend Functional Stabilization

Last visited: 2026-10-19T00:53:00Z
Status: Initializing and reading authoritative documents.

## Tasks
- [ ] Read authoritative files (ORIGINAL_REQUEST.md, PROJECT.md, survey_backend.md, handoff.md)
- [ ] Run current test suite to assess baseline status
- [ ] Feature 1: Fix `personal_id` vs `id_personal` schema alignment
- [ ] Feature 2: Fix `sector_id` vs `id_sector` schema alignment
- [ ] Feature 3: Handle missing `area_hectareas` / division by zero / number_format(null) in sectores
- [ ] Feature 4: Fix `stock_actual`, `stock_minimo`, `unidad_medida` references in insumos
- [ ] Feature 5: Harmonize CSRF form validation in controllers
- [ ] Feature 6: Remove manual password_hash in UsuarioController and adjust UsuarioModel
- [ ] Feature 7: Replace alpha_space in SectorModel and InsumoModel with regex allowing accents etc.
- [ ] Feature 8: Resolve PHP 8.4 deprecations (?float $cantidad = null, number_format(null))
- [ ] Feature 9: PostgreSQL boolean mapping (is_active)
- [ ] Feature 10: Implement missing controller methods and wire routes
- [ ] Verification and test runs
- [ ] Write handoff report and message orchestrator
