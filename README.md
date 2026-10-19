# 🍇 SGI VGH - Sistema de Gestión Integrado Vitivinícola
## Plataforma de Gestión Agronómica, Cuaderno de Campo, Bodega y Recursos Humanos

Sistema web empresarial desarrollado para la digitalización, centralización, trazabilidad agronómica y control integral de las operaciones de campo, bodega y personal en **Viña Gran Hidalgo**.

---

## 📌 1. El Problema de Negocio

Históricamente, la gestión de viñedos y bodega en la industria vitivinícola tradicional dependía de procesos manuales y artesanales propensos a fallos críticos:
* **Dispersión y Desorden Digital:** La información de cuarteles, cuadrillas de vendimia, aplicaciones fitosanitarias y fertilización se administraba en múltiples hojas de cálculo de Microsoft Excel aisladas en computadores personales de supervisores.
* **Respaldo Exclusivamente Físico:** El control diario de labores agrícolas descansaba en cuadernos de campo de papel y archivadores expuestos a intemperie, manchas, pérdida física y errores de transcripción.
* **Pérdida Crítica e Irreparable de Datos:** La empresa sufrió la **pérdida irrecuperable de planillas clave de temporadas pasadas** debido a fallas de disco duro y carencia de políticas de versionado y respaldo. Esto borró el histórico de rendimientos por hectárea, costos de insumos y trazabilidad fitosanitaria ante certificaciones agrícolas.

---

## 💡 2. La Solución Integral (SGI VGH)

Para erradicar la vulnerabilidad operativa y dotar a la viña de una plataforma robusta y auditable, se consolidó el **SGI VGH**:

* **Persistencia Relacional Transaccional en PostgreSQL:** Implementación de un modelo relacional en PostgreSQL 14+/16+ (`vgh2025`) con restricciones de integridad referencial, transacciones ACID para Kardex y respaldos binarios automatizados.
* **Gestión Integral de Módulos Agronómicos y Administrativos:**
  * 🌾 **Sectores y Cuarteles (`/sectores`):** Zonificación de paños vitícolas segmentados por cepas nobles (Cabernet Sauvignon, Carmenere, Merlot, Syrah, Chardonnay, Sauvignon Blanc) y módulos de bodega.
  * 🚜 **Cuaderno de Campo / Labores Agrícolas (`/labores`):** Bitácora agronómica de faenas (poda, raleo, desbrote, riego tecnificado, fertilización, fitosanitarios y vendimia), horas hombre y asignación de cuarteles.
  * 📦 **Insumos y Bodega (`/insumos`):** Inventario valorizado de fitosanitarios, fertilizantes, barricas y botellas; control de existencias (`stock`), precios unitarios y alertas de reposición.
  * 🔗 **Kardex Transaccional de Insumos:** Descuento atómico de existencias al registrar labores en terreno dentro de bloques de transacción PostgreSQL (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`).
  * 👥 **Gestión de Personal y Cuadrillas (`/personal`):** Fichas laborales completas de operarios de campo, bodegueros y supervisores, modalidades de contrato (indefinido, plazo fijo, temporada) y datos de contacto con validación Unicode.
  * 🔐 **Seguridad, Roles y Accesos RBAC (`/usuarios`):** Autenticación segura con cifrado BCRYPT, mitigación de ataques por fuerza bruta, protección contra auto-desactivación y roles jerárquicos (Administrador, Enólogo, Supervisor, Operario).
  * 📊 **Dashboard Directivo (`/menu`):** Indicadores clave de rendimiento (KPIs vitivinícolas), consumo valorizado de insumos, dotación activa y analítica visual interactiva con Chart.js.

---

## 🛠️ 3. Stack Tecnológico de Vanguardia

La arquitectura del sistema ha sido estandarizada bajo prácticas de ingeniería de software defensivo y moderno:

| Capa | Tecnología | Características y Rol en el Sistema |
| :--- | :--- | :--- |
| **Backend Runtime** | **PHP 8.4+** | Tipado estricto (`declare(strict_types=1);`), erradicación de tipos nulos implícitos (`?tipo`), manejo seguro de `number_format()` y eliminación total de funciones obsoletas (`strftime`). |
| **Framework MVC** | **CodeIgniter 4.6+** | Arquitectura Modelo-Vista-Controlador ligera, enrutamiento semántico, inyección de dependencias, Query Builder parametrizado y filtros HTTP. |
| **Base de Datos** | **PostgreSQL 14+ / 16+** | Base de datos relacional empresarial (`vgh2025`), esquema `public`, transacciones ACID, secuencias sincronizadas y llaves foráneas estrictas. |
| **Servidor Web** | **Apache 2.4 (Win64) / Spark** | Soporte multientorno con `mod_rewrite`, `mod_headers` y `mod_deflate`; servidor de desarrollo integrado mediante CLI Spark. |
| **Sistema de Diseño UI** | **CSS3 Nativo Puro (Metodología BEM)** | Sistema de diseño vitivinícola propio **sin dependencias de Bootstrap ni frameworks externos**. Reset CSS universal 62.5% (`1rem = 10px`). |
| **Identidad Tipográfica** | **Nicholas Font (@font-face)** | Tipografía serif vitivinícola indexada localmente con fallbacks institucionales (*Playfair Display*, *Source Sans Pro*). |
| **Lógica Frontend** | **JavaScript Vanilla ES6+** | Paginación universal estricta a 50 registros, filtros reactivos, manipulación segura de nodos DOM con `textContent` y sanitización XSS con `window.vghEscape()`. |
| **Visualización** | **Chart.js** | Gráficos adaptativos de línea y rosquilla con paleta cromática vitivinícola institucional (vino, dorado, verde viñedo). |
| **Ciberseguridad** | **OWASP Top 10 Defensivo** | Validación universal de tokens anti-CSRF con sincronización en peticiones AJAX, filtro global `secureheaders` (CSP, X-Frame-Options, X-Content-Type-Options) y escape contextual `esc()`. |
| **Testing Automatizado** | **PHPUnit 10.5+** | Suite de pruebas automatizadas multinivel (unitarias, integración, controladores, modelos y seguridad defensiva). |

---

## 📐 4. Arquitectura Frontend: Reset 62.5% y Cero Desbordamiento

A diferencia de plantillas convencionales que sufren de desbordamiento lateral, el frontend de **VGH SGI** aplica un modelo matemático estricto:
- **Reset 62.5% (`1rem = 10px`):** Escala métrica simplificada que garantiza consistencia dimensional en toda la plataforma.
- **Inmunidad al Scroll Horizontal (`scrollWidth <= clientWidth`):**
  - **Desktop (`>= 1024px`):** Sidebar expandido de 260px con layout calculado `width: calc(100% - 260px); margin-left: 260px;`.
  - **Tablets (`768px` a `1023.98px`):** Modo docking compacto de 74px con layout `width: calc(100% - 74px); margin-left: 74px;`.
  - **Móviles (`< 768px`):** Cajón deslizante off-canvas con velo oscuro y `width: 100%; margin-left: 0;`.
- **Paginación Uniforme:** 50 registros por página en todas las tablas operativas para un rendimiento óptimo en terreno.

---

## 🧪 5. Pruebas Automatizadas y Aseguramiento de Calidad (QA)

El sistema cuenta con una suite de pruebas automatizadas multinivel ejecutada a través de **PHPUnit 10.5+** (71 tests, 366 aserciones, 100% éxito):

### Ejecución de la Suite de Pruebas:
```powershell
# Ejecución estándar de la suite completa
.\vendor\bin\phpunit --no-coverage
```

### Métricas de Certificación:
- **Pruebas Automatizadas:** 71 test suites / 366 assertions ejecutadas exitosamente.
- **Cobertura Funcional:** Validación de todos los controladores (`Home`, `Personal`, `Labor`, `Sector`, `Insumo`, `Usuario`), vistas (`index`, `crear`, `ver`, `editar`), acciones de borrado bimodal, protección CSRF y filtros de seguridad.
- **Calidad de Bitácoras (`writable/logs/`):**
  - `0 registros CRITICAL`
  - `0 registros ERROR`
  - `0 registros WARNING` (cero avisos de deprecación en PHP 8.4)

---

## 🚀 6. Instalación Rápida y Puesta en Marcha

### 6.1. Requisitos Previos del Sistema
- **PHP 8.4+** con extensiones activas: `pgsql`, `pdo_pgsql`, `intl`, `mbstring`, `curl`, `openssl`, `fileinfo`.
- **PostgreSQL 14+ / 16+** con base de datos `vgh2025` creada.
- **Composer 2.x** para gestión de dependencias PHP.
- **Apache 2.4 (Win64)** o servidor CLI **Spark** de CodeIgniter 4.

### 6.2. Inicialización Paso a Paso

1. **Instalar dependencias de Composer:**
   ```powershell
   composer install
   ```

2. **Configurar variables de entorno (`.env`):**
   Asegurar los parámetros de conexión a PostgreSQL en `.env`:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = localhost
   database.default.database = vgh2025
   database.default.username = postgres
   database.default.password = postgrespassword
   database.default.DBDriver = Postgre
   database.default.port = 5432
   ```

3. **Cargar esquema inicial (si es una instalación nueva):**
   ```powershell
   psql -U postgres -d vgh2025 -f database_schema.sql
   ```

4. **Iniciar el servidor de desarrollo Spark:**
   ```powershell
   php spark serve --port 8080
   ```
   Acceso web disponible en: `http://localhost:8080` (o `http://localhost/vgh_sgi/public` bajo Apache).

---

## 📚 7. Base de Conocimiento y Gobernanza SDLC (`docs/celula_ti/`)

El repositorio cuenta con una **base de conocimientos viva** elaborada por la Célula TI, que define estándares, manuales y perfiles profesionales:

- 🏛️ **[Perfiles de Roles Seniors (`docs/celula_ti/roles/`)](docs/celula_ti/README.md):**
  - [Tech Lead / Software Architect](docs/celula_ti/roles/tech_lead_architect.md)
  - [Senior Backend Developer (PHP 8.4, CI4, PostgreSQL)](docs/celula_ti/roles/senior_backend_dev.md)
  - [Senior Frontend Developer (CSS3 BEM 62.5%, Vanilla ES6+)](docs/celula_ti/roles/senior_frontend_dev.md)
  - [QA & Security Specialist (OWASP Top 10, PHPUnit)](docs/celula_ti/roles/qa_security_specialist.md)
  - [DevOps & Documentation Specialist (CI/CD, Runbooks)](docs/celula_ti/roles/devops_documentation_specialist.md)
- 📐 **[Estándares de Ingeniería (`docs/celula_ti/estandares_ingenieria.md`)](docs/celula_ti/estandares_ingenieria.md):** Guía de estilo PSR-12, tipado en PHP 8.4, validaciones Unicode, Git Flow y Conventional Commits.
- 🛠️ **[Manual de Operaciones y Mantenimiento (`docs/celula_ti/manual_operaciones_mantenimiento.md`)](docs/celula_ti/manual_operaciones_mantenimiento.md):** Configuración Apache/Spark, respaldos PostgreSQL (`pg_dump`/`pg_restore`), tareas programadas y afinamiento de índices.
- 🚨 **[Plan de Recuperación ante Desastres y Rollback (`docs/celula_ti/plan_recuperacion_desastres_rollback.md`)](docs/celula_ti/plan_recuperacion_desastres_rollback.md):** Escenarios de contingencia, rollback de código y base de datos, auditorías de integridad y SLAs.
- 📋 **[Políticas de Calidad SDLC (`docs/celula_ti/politicas_calidad_sdlc.md`)](docs/celula_ti/politicas_calidad_sdlc.md):** Ciclo de vida seguro, Definition of Ready (DoR) y Definition of Done (DoD).

---

## 🔑 8. Credenciales de Demostración y Acceso

| Perfil | Usuario | Contraseña | Alcance de Permisos |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin` | `admin` | Acceso irrestricto al sistema: panel directivo, gestión de usuarios, personal, insumos, sectores y cuaderno de campo. |
| **Operario** | `user` | `user` | Acceso enfocado en la consulta de inventario, visualización de cuarteles y registro de labores agrícolas. |

---

## 📂 9. Estructura del Repositorio

```text
vgh_sgi/
├── app/
│   ├── Config/          # Configuración de base de datos, rutas, filtros y app
│   ├── Controllers/     # Controladores (Home, Personal, Labores, Sectores, Insumos, Usuarios, ApiIntegration)
│   ├── Filters/         # Filtros globales de seguridad (CSRFFilter, SecureHeadersFilter)
│   ├── Models/          # Modelos de datos (PersonalModel, LaborModel, SectorModel, InsumoModel, etc.)
│   └── Views/           # Vistas BEM (layouts/main.php, login.php, menu.php, personal/, labores/, etc.)
├── docs/
│   └── celula_ti/       # Living Knowledge Base: roles/, estándares, manuales y DRP
├── public/              # DocumentRoot web (index.php, .htaccess)
│   └── assets/
│       ├── css/         # Estilos BEM (dashboard.css, login.css con Reset 62.5%)
│       ├── fonts/       # Archivos de fuente institucional Nicholas
│       └── js/          # Lógica ES6+ (dashboard.js, login.js con sanitización XSS)
├── tests/               # Suite de pruebas automatizadas PHPUnit 10.5+
├── writable/
│   └── logs/            # Bitácoras diarias de auditoría (política de cero errores)
├── .env                 # Variables de entorno locales
├── context.md           # Documentación arquitectónica y contexto técnico vivo
├── database_schema.sql  # Esquema relacional DDL de PostgreSQL
├── phpunit.xml.dist     # Configuración de ejecución de pruebas PHPUnit
└── README.md            # Este documento
```
