# Sistema de Gestión Integral (SGI) — Viña Gran Hidalgo

> Documento de contexto técnico, arquitectónico y operativo del sistema.  
> **Fecha de actualización:** Octubre 2026  
> **Versión:** 2.3.0 (Estabilización Integral Backend PHP 8.4 + Suite BEM Formularios/Detalles + Hardening OWASP Top 10 + Kardex Transaccional ACID PostgreSQL + Suite Multi-Tier 71 Pruebas PHPUnit + Gobernanza SDLC Célula TI)

---

## 1. Contexto del Negocio y Propósito

**Viña Gran Hidalgo SGI** es una solución tecnológica empresarial concebida para centralizar, coordinar y auditar las faenas agrícolas, la administración de personal en terreno, el registro agronómico del cuaderno de campo, el control de existencias en bodega y la gobernanza de usuarios con seguridad por roles en la industria vitivinícola.

### Módulos Funcionales
1. **Dashboard Directivo (`/menu`):** Indicadores clave de rendimiento (KPIs vitivinícolas), consumo valorizado de insumos, dotación activa en terreno, bitácora reciente y gráficos analíticos interactivos con Chart.js de labores mensuales y distribución de personal.
2. **Gestión de Trabajadores (`/personal`):** Fichas laborales completas de operarios de campo, bodegueros, enólogos y supervisores; contratos (indefinido, plazo fijo, faena/temporada), sueldos, RUT chileno y datos de contacto validados con soporte Unicode (tildes y ñ).
3. **Cuaderno de Campo / Labores Agrícolas (`/labores`):** Bitácora agronómica de labores (poda, raleo, desbrote, riego tecnificado, fertilización, aplicaciones fitosanitarias y vendimia), horas trabajadas, cuartel vitivinícola atendido y descuento transaccional de insumos.
4. **Sectores y Cuarteles (`/sectores`):** Zonificación del viñedo por cuarteles y variedades de cepas nobles (Cabernet Sauvignon, Carmenere, Merlot, Syrah, Chardonnay, Sauvignon Blanc, etc.), módulos de bodega y estado operativo.
5. **Insumos y Bodega (`/insumos`):** Inventario de fitosanitarios, fertilizantes, barricas y botellas; control de existencias (`stock`), unidades de medida (`unidad`), precios unitarios, alertas de reposición y trazabilidad de consumo.
6. **Roles y Usuarios (`/usuarios`):** Gestión de credenciales de acceso, asignación de roles (Administrador, Enólogo, Supervisor de Campo, Operario), control booleano de estado de cuenta (`is_active: bool`) y encriptación robusta con BCRYPT.
7. **Integración B2B (`/apiintegration`):** Endpoint autenticado mediante Bearer token para provisionamiento seguro y sincronización de servicios externos.

---

## 2. Stack Tecnológico

| Capa | Tecnología | Descripción / Rol |
| :--- | :--- | :--- |
| **Backend Runtime** | **PHP 8.4+** | Lenguaje del lado del servidor con tipado estricto (`declare(strict_types=1);`), eliminación de tipos nulos implícitos, formateo seguro de números y erradicación de funciones obsoletas (`strftime`). |
| **Framework MVC** | **CodeIgniter 4.6+** | Arquitectura MVC ligera, enrutamiento semántico, filtros globales de seguridad, inyección de dependencias y Query Builder parametrizado. |
| **Base de Datos** | **PostgreSQL 14+ / 16+** | RDBMS relacional (`vgh2025`), esquema `public`, transacciones ACID atómicas, secuencias sincronizadas e integridad referencial estricta. |
| **Servidor Web** | **Apache 2.4 (Win64) / PHP Spark** | Configuración multientorno con `mod_rewrite`, `mod_headers`, `mod_deflate` y servidor CLI Spark para desarrollo ágil. |
| **Diseño / Estilos** | **CSS3 Nativo Puro (Metodología BEM)** | Sistema de diseño vitivinícola propio sin Bootstrap, con Reset universal 62.5% (`1rem = 10px`). |
| **Responsividad** | **Mobile-First Fluida sin Desbordamiento** | Adaptación matemática exacta a móviles (`< 768px`), tablets (`768px - 1023px`) y desktop (`>= 1024px`) con `scrollWidth <= clientWidth`. |
| **Lógica Frontend** | **JavaScript ES6+ Vanilla** | Paginación universal estricta a 50 registros, filtros reactivos, manipulación segura de DOM y sanitización XSS con `window.vghEscape()`. |
| **Visualización** | **Chart.js** | Gráficos estadísticos interactivos tipo línea y rosquilla/pie en el Dashboard con paleta vitivinícola institucional. |
| **Tipografía** | **Nicholas, Playfair Display & Source Sans Pro** | Indexación institucional de fuente *Nicholas* (`@font-face`) con fallbacks de calidad. |
| **Iconografía** | **FontAwesome 6** | Iconos semánticos vectoriales en toda la interfaz con integridad SRI. |
| **Testing & QA** | **PHPUnit 10.5+** | Suite de pruebas automatizadas multinivel con verificación de cero errores en logs. |
| **Gobernanza SDLC** | **Living Knowledge Base (`docs/celula_ti/`)** | Base de conocimiento viva con perfiles seniors, estándares de ingeniería, manual de operaciones y plan DRP. |

---

## 3. Estado Actual de la Aplicación y Mejoras Implementadas

### 3.1. Estabilización y Corrección Funcional Backend (PHP 8.4 + CI4 + PostgreSQL)
- **Alineación de Esquema de Base de Datos:**
  - Unificación de claves foráneas: `id_personal` (en `personal` y `labores`) reconciliada con `personal_id` en vistas y formularios de edición.
  - Normalización de sectores: Uso de `id_sector` en `sectores` y `labores`, previniendo errores por `sector_id`.
  - Manejo de columnas de cuarteles: Prevención de `DivisionByZeroError` y excepciones por `area_hectareas` ausente en PostgreSQL, asignando valores predeterminados defensivos.
  - Inventario de insumos: Mapeo exacto a las columnas `stock` y `unidad` (eliminando discrepancias con `stock_actual` y `unidad_medida`), corrigiendo la sintaxis en JavaScript (`const stockActual`).
  - Mapeo de booleanos en PostgreSQL: Mapeo explícito de `is_active` (`true`/`false`) en `UsuarioController` y `UsuarioModel`.
- **Eliminación Total de Deprecaciones en PHP 8.4:**
  - Declaración explícita de tipos anulables: En `LaborInsumoModel::agregarInsumoALabor(?float $cantidad = null)` y métodos afines.
  - Formateo numérico a prueba de nulos: Coalescencia defensiva `number_format((float)($valor ?? 0), ...)` en `personal/index.php`, `personal/ver.php`, `sectores/ver.php` e `insumos/ver.php`.
  - Reemplazo de funciones discontinuadas: Eliminación completa de `strftime()` en vistas, adoptando formateo en español nativo.
- **Validación Permisiva Unicode:**
  - Reemplazo de la regla restrictiva `alpha_space` en `SectorModel`, `InsumoModel` y `PersonalModel` por expresiones regulares UTF-8 (`regex_match[/^[\p{L}\p{N}\s\.\'\-\/\%\#]+$/u]`), admitiendo tildes, ñ, números, guiones y símbolos vitivinícolas legítimos.
- **Kardex Transaccional Atómico con PostgreSQL:**
  - Deducción automática y atómica de existencias de insumos en `LaborController::guardar()` y `LaborInsumoModel`.
  - Envoltura en bloques transaccionales (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`) con verificación previa de disponibilidad de stock para evitar saldos negativos.

### 3.2. Hardening de Seguridad OWASP Top 10 y Defensividad
- **Protección Global contra CSRF:**
  - Validación activa de tokens `csrf_test_name` en todas las rutas mutantes (POST/PUT/DELETE) mediante el filtro `CSRFFilter`.
  - Manejo seguro en `CSRFFilter.php` convirtiendo tokens nulos a cadenas vacías antes de llamar a `hash_equals()`, evitando fallos fatales de tipo `TypeError`.
  - Captura y refresco asíncrono de tokens en `public/assets/js/dashboard.js`, actualizando dinámicamente `<meta name="csrf-token">` para prevenir errores 403 en peticiones AJAX sucesivas.
- **Cabeceras de Seguridad y Content Security Policy (CSP):**
  - Filtro global `secureheaders` activo en `app/Config/Filters.php`.
  - Inyección de cabeceras `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin` y CSP contextual.
  - Script de protección Frame-Busting en cliente en [`main.php`](app/Views/layouts/main.php) y [`login.php`](app/Views/login.php).
- **Prevención de Cross-Site Scripting (XSS):**
  - Escape nativo con `esc()` en mensajes de sesión flash y datos de usuario en vistas.
  - Sanitización universal en frontend con `window.vghEscape()` y uso de `textContent` en la construcción dinámica del DOM.
- **Protección Criptográfica y RBAC:**
  - Almacenamiento exclusivo de credenciales con hash BCRYPT y prevención de exposición de hashes en respuestas JSON.
  - Salvaguardas en `UsuarioController` para impedir la auto-eliminación o auto-desactivación del usuario administrador con sesión activa.

### 3.3. Arquitectura Frontend: Reset 62.5% e Inmunidad al Desbordamiento
- **Reset Estandarizado Universal:**
  ```css
  html {
    box-sizing: border-box;
    font-size: 62.5%; /* 1 rem = 10px */
    scroll-behavior: smooth;
  }
  *, *:before, *:after {
    box-sizing: inherit;
    margin: 0;
    padding: 0;
  }
  ```
- **Cero Desbordamiento Horizontal (`scrollWidth <= clientWidth`):**
  - Desktop expandido (`>= 1024px`): `width: calc(100% - 260px); margin-left: 260px;`.
  - Tablets (`768px - 1023.98px`): Modo docking compacto automático (74px) con `calc(100% - 74px)`.
  - Móviles (`< 768px`): Cajón deslizante off-canvas con velo y `width: 100%`.
- **Tipografía Institucional Nicholas:** Indexación mediante `@font-face` con fallbacks *Playfair Display* y *Source Sans Pro*.
- **Paginación Uniforme a 50 Registros:** Paginación de alta densidad en Trabajadores, Cuaderno de Campo, Sectores, Insumos y Usuarios.

### 3.4. Infraestructura de Pruebas Automatizadas (PHPUnit) y Cero Logs
- **Suite Multi-Tier:** 71 pruebas automatizadas y 366 aserciones que validan controladores, modelos, casos límite agronómicos, filtros OWASP CSRF/CSP, acciones de usuario y transaccionalidad de inventario.
- **Ejecución Estándar:** `.\vendor\bin\phpunit --no-coverage` ejecutando con 100% de éxito (71 tests, 366 assertions, 0 failures, 0 errors).
- **Política de Cero Logs:** El directorio `writable/logs/` se mantiene verificado sin registros `CRITICAL`, `ERROR` ni `WARNING`.

### 3.5. Base de Conocimientos Viva (Living SDLC Knowledge Base)
- Se consolidó y formalizó el repositorio documental en [`docs/celula_ti/`](docs/celula_ti/README.md):
  * **Perfiles de Roles Seniors** en [`docs/celula_ti/roles/`](docs/celula_ti/README.md):
    - [Tech Lead / Software Architect](docs/celula_ti/roles/tech_lead_architect.md)
    - [Senior Backend Developer (PHP 8.4, CI4, PostgreSQL)](docs/celula_ti/roles/senior_backend_dev.md)
    - [Senior Frontend Developer (CSS3 BEM 62.5%, Vanilla ES6+)](docs/celula_ti/roles/senior_frontend_dev.md)
    - [QA & Security Specialist (OWASP Top 10, PHPUnit, Static Analysis)](docs/celula_ti/roles/qa_security_specialist.md)
    - [DevOps & Documentation Specialist (CI/CD, PostgreSQL, Runbooks)](docs/celula_ti/roles/devops_documentation_specialist.md)
  * **Estándares de Ingeniería:** [`docs/celula_ti/estandares_ingenieria.md`](docs/celula_ti/estandares_ingenieria.md) (PSR-12, tipado estricto en PHP 8.4, patrones CI4, Git Flow, Conventional Commits y OWASP Top 10).
  * **Manual de Operaciones y Mantenimiento:** [`docs/celula_ti/manual_operaciones_mantenimiento.md`](docs/celula_ti/manual_operaciones_mantenimiento.md) (Apache 2.4, Spark, respaldos `pg_dump`/`pg_restore`, crons, rotación de logs, tuning de índices).
  * **Plan de Recuperación ante Desastres y Rollback:** [`docs/celula_ti/plan_recuperacion_desastres_rollback.md`](docs/celula_ti/plan_recuperacion_desastres_rollback.md) (Escenarios A-D, rollback de código y BD, script de sincronización de secuencias, matriz de SLA).
  * **Políticas de Calidad y Ciclo de Vida SDLC:** [`docs/celula_ti/politicas_calidad_sdlc.md`](docs/celula_ti/politicas_calidad_sdlc.md) (Fases SSDLC, Definition of Ready DoR, Definition of Done DoD, matriz de revisión por pares).

### 3.6. Armonización Integral de Formularios, Acciones y Vistas (Ver, Editar, Eliminar)
- **Suite de Formularios BEM en CSS3 Puro:**
  - Se añadieron estilos nativos en `public/assets/css/dashboard.css` para todas las vistas de creación (`/crear`) y edición (`/editar`), incorporando el layout card vitivinícola, grids responsivos, controles de formulario, inputs flotantes y badges, preservando el reset universal 62.5% sin depender de hojas externas de Bootstrap.
- **Resiliencia ante Marcas de Auditoría Ausentes en PHP 8.4:**
  - Dado que las tablas en PostgreSQL (`personal`, `labores`, `sectores`, `insumos`) no cuentan con columnas `created_at` ni `updated_at`, se implementó coalescencia defensiva y verificación `!empty()` en todas las vistas de detalle (`ver.php`) y edición (`editar.php`), eliminando las excepciones `Undefined array key` y deprecaciones de `strtotime(null)`.
- **Modernización Asíncrona de Eliminación (Acción "Eliminar"):**
  - Reemplazo del submit de formularios POST tradicionales con `_method: DELETE` por llamadas AJAX asíncronas (`$.ajax` con cabecera `X-CSRF-TOKEN`), mostrando notificaciones toast amigables y redirigiendo a la lista principal (`index`) al completar la eliminación.
  - Soporte bimodal en todos los controladores (`PersonalController`, `LaborController`, `SectorController`, `InsumoController`, `UsuarioController`): respuesta JSON si es AJAX, y redirección con mensaje flash (`with('success')`/`with('error')`) si es petición HTTP tradicional.
- **Normalización de Métodos HTTP y Endpoints de Usuarios:**
  - Corrección de verificación de método HTTP case-insensitive (`strtolower($this->request->getMethod()) !== 'delete'`) en `InsumoController` y `UsuarioController`.
  - Implementación de `resetPassword($id)` con generación segura de credenciales temporales y hash BCRYPT.
  - Implementación de `buscar()` en `UsuarioController` para búsquedas en tiempo real.
  - Corrección del campo booleano `is_active` en `cambiarEstado` y `actualizar` de usuarios.

---

## 4. Estructura del Repositorio

```text
vgh_sgi/
├── app/
│   ├── Config/
│   │   ├── App.php             # Configuración general, baseURL por defecto y detección dinámica
│   │   ├── Database.php        # Parámetros de conexión a PostgreSQL vgh2025
│   │   ├── Filters.php         # Filtros globales (CSRFFilter, secureheaders activados)
│   │   └── Routes.php          # Rutas semánticas del sistema y endpoints API
│   ├── Controllers/
│   │   ├── Home.php            # Login, autenticación BCRYPT y Dashboard directivo
│   │   ├── PersonalController.php   # Fichas laborales y gestión de cuadrillas
│   │   ├── LaborController.php      # Bitácora agronómica y Kardex de insumos
│   │   ├── SectorController.php     # Gestión y API de cuarteles vitícolas
│   │   ├── InsumoController.php     # Existencias, bodega y movimientos de stock
│   │   ├── UsuarioController.php    # Seguridad, roles y usuarios del sistema
│   │   └── ApiIntegration.php       # Integración B2B autenticada con Bearer token
│   ├── Filters/
│   │   ├── CSRFFilter.php      # Filtro anti-CSRF robusto ante tokens nulos
│   │   └── SecureHeadersFilter.php # Inyección de cabeceras de seguridad HTTP
│   ├── Models/
│   │   ├── PersonalModel.php   # Validaciones Unicode y persistencia de operarios
│   │   ├── LaborModel.php      # Bitácora agronómica
│   │   ├── SectorModel.php     # Cuarteles vitícolas
│   │   ├── InsumoModel.php     # Inventario y control de stock
│   │   ├── LaborInsumoModel.php # Relación transaccional labor-insumo
│   │   └── UsuarioModel.php    # Encriptación BCRYPT y booleanos is_active
│   └── Views/
│       ├── layouts/
│       │   └── main.php        # Layout maestro BEM universal con CSP, OWASP y Nicholas font
│       ├── login.php           # Pantalla de acceso con frame-busting y CSP
│       ├── menu.php            # Dashboard ejecutivo con métricas y Chart.js
│       ├── personal/           # Vistas de Trabajadores (index, crear, editar, ver)
│       ├── labores/            # Vistas de Cuaderno de Campo (index, crear, editar, ver)
│       ├── sectores/           # Vistas de Sectores y Cuarteles (index, crear, editar, ver)
│       ├── insumos/            # Vistas de Insumos y Bodega (index, crear, editar, ver)
│       └── usuarios/           # Vistas de Usuarios y Roles (index, crear, editar, ver)
├── docs/
│   └── celula_ti/              # Base de conocimientos viva de la Célula TI
│       ├── roles/              # Perfiles seniors (Tech Lead, Backend, Frontend, QA, DevOps)
│       ├── scripts/            # Scripts de automatización (sync_sequences.sql)
│       ├── estandares_ingenieria.md
│       ├── manual_operaciones_mantenimiento.md
│       ├── plan_recuperacion_desastres_rollback.md
│       └── politicas_calidad_sdlc.md
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── dashboard.css   # Sistema BEM CSS3 con Reset 62.5%, Nicholas font y fix responsive
│   │   │   └── login.css       # Estilos temáticos de login con tipografía Nicholas
│   │   ├── fonts/
│   │   │   ├── Nicholas.woff2  # Tipografía institucional vitivinícola
│   │   │   └── README.md       # Guía para alojamiento de fuentes institucionales
│   │   └── js/
│   │       ├── dashboard.js    # JS ES6+ (Sidebar responsive, sanitización XSS y paginador 50)
│   │       └── login.js        # Validación AJAX de credenciales y delay anti-brute force
│   └── index.php               # Punto de entrada de la aplicación
├── tests/                      # Suite de pruebas automatizadas PHPUnit 10.5+
├── writable/
│   └── logs/                   # Bitácoras de ejecución auditadas (política de cero errores)
├── .env                        # Variables de entorno locales
├── context.md                  # Este documento
├── database_schema.sql         # Esquema DDL de PostgreSQL vgh2025
├── phpunit.xml.dist            # Configuración de pruebas automatizadas
└── README.md                   # Resumen ejecutivo y guía de inicio rápido
```

---

## 5. Datos y Volumen Operativo

La base de datos PostgreSQL (`vgh2025`) contiene registros operativos consistentes:
- **Trabajadores:** 320 registros con RUT chileno y asignación de cuadrillas.
- **Labores Agrícolas:** 350 tareas registradas en historial agronómico.
- **Sectores y Cuarteles:** 350 cuarteles mapeados por cepas y zonas.
- **Insumos de Bodega:** 320 ítems valorizados con existencias y unidades.
- **Usuarios del Sistema:** 310 cuentas operativas para control de permisos.

---

## 6. Próximos Pasos y Roadmap Tecnológico

Habiendo alcanzado la estabilización funcional del backend, la erradicación de deprecaciones de PHP 8.4, el blindaje de seguridad OWASP Top 10, la transaccionalidad atómica del Kardex y la formalización de la gobernanza SDLC, las futuras iteraciones abordarán:

1. **Modo Offline PWA para Operarios en Terreno:**
   - Implementación de Service Workers e IndexedDB para permitir el registro de labores y toma de datos de cosecha en sectores del viñedo sin cobertura 4G/5G, con sincronización automática al recuperar conectividad.
2. **Telemetría e Integración IoT Agrícola:**
   - Incorporación de sensores de humedad de suelo, estaciones meteorológicas y tensiómetros conectados vía API REST para optimizar las recomendaciones de riego tecnificado en el Cuaderno de Campo.
3. **Generación Automatizada de Certificaciones Agrícolas:**
   - Módulo de exportación en PDF/Excel de bitácoras de trazabilidad fitosanitaria y buenas prácticas agrícolas (BPA) requeridas por los mercados de exportación vitivinícola.
4. **Desacoplamiento hacia Servicios de Dominio:**
   - Extracción de la lógica de negocio de los modelos hacia una capa formal de servicios (`App\Services\PersonalService`, `App\Services\KardexService`).
