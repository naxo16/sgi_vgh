# E2E Test Infra: VGH SGI — Sistema de Gestión Integral Vitivinícola

## Test Philosophy
- Opaque-box, requirement-driven. Tests verify functional endpoints, HTTP response codes, data integrity, security policies, and zero log exceptions.
- Methodology: Category-Partition + Boundary Value Analysis (BVA) + Pairwise Combinatorial Testing + Real-World Workload Testing.

## Feature Inventory & Test Mapping
| # | Feature | Source (requirement) | Tier 1 (Feature) | Tier 2 (Boundary) | Tier 3 (Cross/Security) |
|---|---------|---------------------|:----------------:|:-----------------:|:-----------------------:|
| 1 | Personal CRUD & Listing (`/personal`) | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 2 | Labores CRUD & Schema (`/labores`) | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 3 | Sectores CRUD & Metrics (`/sectores`) | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 4 | Insumos CRUD & Stock (`/insumos`) | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 5 | Usuarios & RBAC (`/usuarios`) | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 6 | Dashboard Directivo (`/menu`) | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 7 | Global CSRF & Form Protection | ORIGINAL_REQUEST §R3 | 5 | 5 | ✓ |
| 8 | Secure Headers & CSP Directives | ORIGINAL_REQUEST §R3 | 5 | 5 | ✓ |
| 9 | Contextual XSS Prevention | ORIGINAL_REQUEST §R3 | 5 | 5 | ✓ |
| 10 | Transactional Kardex & Stock Atomicity | ORIGINAL_REQUEST §R3 | 5 | 5 | ✓ |
| 11 | Spanish Unicode & Alphanumeric Input | ORIGINAL_REQUEST §R1 | 5 | 5 | ✓ |
| 12 | Zero Error/Warning Logs Compliance | ORIGINAL_REQUEST §R2 | 5 | 5 | ✓ |
| 13 | Pure CSS3 BEM Form & Card Views | User Feedback (Oct 2026) | 5 | 5 | ✓ |
| 14 | Bimodal AJAX Delete & Guard Rails | User Feedback (Oct 2026) | 5 | 5 | ✓ |
| 15 | Live Search & Password Reset Actions | User Feedback (Oct 2026) | 5 | 5 | ✓ |

## Test Architecture
- **Test Runner**: PHPUnit 10.5+ invoked via `.\vendor\bin\phpunit --no-coverage` (or `.\vendor\bin\phpunit`).
- **Test Invocation**:
  ```powershell
  .\vendor\bin\phpunit --testdox
  ```
- **Pass/Fail Semantics**: Exit code 0, 71 tests, 366 assertions, 0 failures, 0 errors, 0 warnings.
- **Directory Layout**:
  - `tests/unit/`: Model logic, validation rules, formatting, null safety.
  - `tests/controllers/`: Route dispatch, HTTP response codes (200 OK), view data structure.
  - `tests/feature/`: Full route smoke tests, authenticated CRUD views, search endpoints, delete guards.
  - `tests/security/`: CSRF enforcement, secureheaders, XSS escaping, SQL injection guards.
  - `tests/integration/`: Multi-table transactional flows (Labores + Insumo stock deduction).
  - `tests/system/`: Log file health checks (`writable/logs/` zero error audit).

## Real-World Application Scenarios (Tier 4)
| # | Scenario | Features Exercised | Complexity |
|---|----------|--------------------|------------|
| 1 | Ciclo Agronómico de Poda con Descuento de Tijeras y Guantes | F1, F2, F4, F10, F11 | High |
| 2 | Creación de Cuartel con Nombre Alfanumérico Acentuado y Consulta de KPIs | F3, F6, F7, F11 | Medium |
| 3 | Registro de Operario con RUT y Asignación de Usuario sin Doble Hash | F1, F5, F7, F9 | High |
| 4 | Peticiones Asíncronas AJAX Consecutivas con Renovación de Token CSRF | F4, F7, F8, F9 | High |
| 5 | Intento de Consumo de Insumo sin Stock Suficiente y Verificación de Rollback | F2, F4, F10 | Critical |

## Coverage Thresholds
- Tier 1: ≥ 60 test cases (≥5 per major feature)
- Tier 2: ≥ 60 test cases (boundary and error conditions)
- Tier 3: ≥ 20 cross-feature and security interaction tests
- Tier 4: ≥ 5 realistic agronomic end-to-end workload tests
- Total Target: ≥ 145 robust, deterministic automated assertions.
