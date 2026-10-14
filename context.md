# Sistema de Gestión Integral (SGI) — Viña Gran Hidalgo

> Documento de contexto técnico, arquitectónico y operativo del sistema.  
> **Fecha de actualización:** Octubre 2026  
> **Versión:** 2.0.0 (Refactorización Frontend Unificado BEM + Paginación 50 Regs)

---

## 1. Contexto del Negocio y Propósito

**Viña Gran Hidalgo SGI** es una solución tecnológica empresarial concebida para centralizar y coordinar las faenas agrícolas, la administración de personal en terreno, el registro agronómico del cuaderno de campo, el control de existencias en bodega y la gobernanza de usuarios con seguridad por roles.

### Módulos Funcionales
1. **Dashboard Directivo (`/menu`):** Indicadores clave de rendimiento (KPIs vitivinícolas), consumo valorizado de insumos, dotación activa en terreno, bitácora reciente y gráficos analíticos de labores mensuales y tipos de contrato.
2. **Gestión de Trabajadores (`/personal`):** Fichas laborales completas de operarios de campo, bodegueros, enólogos y supervisores; contratos (indefinido, plazo fijo, faena/temporada), sueldos y datos de contacto.
3. **Cuaderno de Campo / Labores (`/labores`):** Bitácora agronómica de labores (poda, raleo, desbrote, riego tecnificado, fertilización, aplicaciones fitosanitarias y vendimia), horas trabajadas, sector atendido y consumo de insumos.
4. **Sectores y Cuarteles (`/sectores`):** Zonificación del viñedo por cuarteles y variedades cepas (Cabernet Sauvignon, Carmenere, Merlot, Syrah, Chardonnay, Sauvignon Blanc, etc.), módulos de bodega y estado operativo.
5. **Insumos y Bodega (`/insumos`):** Inventario de fitosanitarios, fertilizantes, barricas y botellas; control de existencias, precios unitarios, alertas de stock mínimo y registro de movimientos (entradas, salidas y ajustes).
6. **Roles y Usuarios (`/usuarios`):** Gestión de credenciales de acceso, asignación de roles (Administrador, Enólogo, Supervisor de Campo, Operario), estado de cuenta y encriptación robusta con BCRYPT.

---

## 2. Stack Tecnológico

| Capa | Tecnología | Descripción / Rol |
| :--- | :--- | :--- |
| **Backend** | **PHP 8.4+** | Lenguaje del lado del servidor con tipado estricto. |
| **Framework** | **CodeIgniter 4.x** | Arquitectura MVC ligera, enrutamiento semántico y filtros globales. |
| **Base de Datos** | **PostgreSQL 14+ / 16+** | RDBMS relacional (`vgh2025`), esquema `public`, driver Postgre con transacciones. |
| **Servidor Web** | **Apache 2.4 (Win64) / PHP Spark** | Configuración multientorno con detección dinámica de host/puerto (`80` / `8080`). |
| **Diseño / Estilos** | **CSS3 Nativo Puro (Metodología BEM)** | Sistema de diseño vitivinícola sin dependencias de frameworks CSS pesados. |
| **Responsividad** | **Mobile-First con Media Queries** | Adaptación fluida a dispositivos móviles (`< 640px`), tablets (`768px`) y desktop (`>= 1024px`). |
| **Lógica Frontend** | **JavaScript ES6+ Vanilla** | Paginación universal, filtros reactivos, manipulación de DOM y fetch AJAX. |
| **Visualización** | **Chart.js** | Gráficos estadísticos interactivos tipo línea y rosquilla/pie en el Dashboard. |
| **Tipografía** | **Playfair Display & Source Sans Pro** | Google Fonts: Serenidad y elegancia vitivinícola combinada con alta legibilidad técnica. |
| **Iconografía** | **FontAwesome 6** | Iconos semánticos vectoriales en toda la interfaz. |

---

## 3. Estado Actual de la Aplicación

### Frontend Unificado y Diseño BEM
- **Eliminación de Bootstrap CSS Conflicts:** Se desacopló la interfaz de dependencias CSS de Bootstrap, dejando un sistema nativo BEM (`.vgh-*`) consistente en colores, espaciados, bordes redondeados y microinteracciones.
- **Paleta Vitivinícola Noble:**
  - Vino Tinto Reserva: `#5C1D24` / `#2A0810` / `#46141A`
  - Oro Añejo / Acento: `#C5A059` / `#F6EFE0`
  - Verde Viñedo / Éxito: `#2E7D32` / `#1B5E20`
  - Azul Corporativo / Faena: `#1565C0`
  - Fondos / Superficies: Neutro Crema `#F7F5F2` y Blanco puro `#FFFFFF`.
- **Sidebar Dinámico:** Anclado a la izquierda, colapsable a modo minimalista (74px) en pantallas de escritorio con persistencia en `localStorage`, y cajón deslizante con velo (`.vgh-backdrop`) en móviles con botón de cierre sin superposiciones.
- **Topbar Institucional:** Información del usuario en sesión, rol asignado, botón hamburguesa accesible y acceso rápido de cierre de sesión.

### Paginación Estricta a 50 Registros
- **50 Registros por Página:** Se implementó una paginación rigurosa a exactamente 50 registros por vista en:
  - Trabajadores (`#tablaPersonal`)
  - Cuaderno de Campo (`#tabla_labores`)
  - Sectores (`#tablaSectoresContainer`)
  - Insumos (`#tabla-insumos`)
  - Usuarios (`#tablaUsuarios`)
- **Protección contra FOUC (Flash of Unpaginated Content):** Reglas CSS que limitan la visualización inicial a 50 filas mientras el JavaScript ES6+ hidrata la interfaz, evitando que listados de más de 300 filas desborden la vista.
- **Paginación AJAX y DOM Híbrida:** Soporte tanto para tablas renderizadas en servidor (`VGHTablePaginator`) como para módulos con carga asíncrona (`renderVGHPagination`).

### Robustez y Compatibilidad de Red
- **Detección Dinámica de `baseURL` (`app/Config/App.php`):** Constructor inteligente que lee `$_SERVER['HTTP_HOST']`. Elimina problemas de CORS o cookies cruzadas cuando se navega en Apache (`http://localhost/vgh_sgi/public/`) o en el servidor interno de desarrollo (`http://localhost:8080/`).
- **Aislamiento de la Barra de Depuración (`app/Config/Filters.php`):** Se excluyeron explícitamente los endpoints API y respuestas JSON de la inyección de Kint/DebugToolbar, garantizando respuestas limpias sin errores de parseo `SyntaxError`.
- **Cache Busting Automático:** Inclusión de parámetros `?v=<?= filemtime(...) ?>` en enlaces de CSS y JS en la plantilla principal (`main.php`) y pantalla de login (`login.php`).

---

## 4. Estructura del Proyecto

```text
vgh_sgi/
├── app/
│   ├── Config/
│   │   ├── App.php             # Configuración general y detección dinámica de baseURL
│   │   ├── Database.php        # Parámetros de conexión a PostgreSQL
│   │   ├── Filters.php         # Filtros globales y exención de Toolbar en APIs
│   │   └── Routes.php          # Definición de rutas del sistema
│   ├── Controllers/
│   │   ├── Home.php            # Login, autenticación BCRYPT y Dashboard principal
│   │   ├── PersonalController.php   # CRUD y listados de trabajadores
│   │   ├── LaborController.php      # Bitácora agronómica y API de cuaderno
│   │   ├── SectorController.php     # Gestión y API de cuarteles vitícolas
│   │   ├── InsumoController.php     # Existencias, kardex y movimientos de stock
│   │   └── UsuarioController.php    # Seguridad y usuarios del sistema
│   ├── Models/
│   │   ├── PersonalModel.php
│   │   ├── LaborModel.php
│   │   ├── SectorModel.php
│   │   ├── InsumoModel.php
│   │   └── UsuarioModel.php
│   └── Views/
│       ├── layouts/
│       │   └── main.php        # Layout maestro BEM universal (Navbar, Sidebar, Footer)
│       ├── login.php           # Pantalla de inicio de sesión temática
│       ├── menu.php            # Dashboard ejecutivo con métricas y Chart.js
│       ├── personal/           # Vistas de Trabajadores (index, crear, editar, ver)
│       ├── labores/            # Vistas de Cuaderno de Campo
│       ├── sectores/           # Vistas de Sectores y Cuarteles
│       ├── insumos/            # Vistas de Insumos y Bodega
│       └── usuarios/           # Vistas de Usuarios y Roles
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   ├── dashboard.css   # Sistema BEM CSS3 unificado (~44KB pura sin librerías)
│   │   │   └── login.css       # Estilos específicos del login
│   │   └── js/
│   │       ├── dashboard.js    # Arquitectura JS ES6+ (Sidebar, Paginador, Gráficos)
│   │       └── login.js        # Validación AJAX de credenciales
│   └── index.php               # Punto de entrada de la aplicación
├── .env                        # Variables de entorno locales
├── context.md                  # Este documento
└── README.md                   # Documentación general previa
```

---

## 5. Datos y Volumen de Prueba

La base de datos PostgreSQL (`vgh2025`) se encuentra poblada con más de **300 registros simulados por entidad principal**:
- **Trabajadores:** 320 registros reales y vigentes.
- **Labores Agrícolas:** 350 tareas registradas en historial agronómico.
- **Sectores y Cuarteles:** 350 cuarteles mapeados por cepas y zonas.
- **Insumos de Bodega:** 320 ítems valorizados.
- **Usuarios del Sistema:** 310 cuentas operativas para control de permisos.

---

## 6. Próximos Pasos (Fase Backend)

1. **Refactorización hacia Servicios y Repositorios:** Desacoplar los controladores extrayendo las consultas SQL directas y la lógica de negocio a capas de servicio (`PersonalService`, `LaborService`, `InventarioService`).
2. **Estandarización de Respuestas API:** Implementar un `APIResponseTrait` unificado para garantizar que todas las respuestas JSON sigan la misma estructura (`success`, `data`, `message`, `pagination`, `errors`).
3. **Validación de Formularios Desacoplada:** Migrar las reglas de validación en controladores a clases `RequestValidator` dedicadas con sanitización automática.
4. **Kardex Transaccional de Bodega:** Reforzar las operaciones de entrada/salida de stock con transacciones estrictas de base de datos (`$db->transBegin()`, `$db->transCommit()`) y registro de auditoría.
