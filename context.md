# Contexto del Proyecto: SGI VGH (Sistema de Gestión Integrado Vitivinícola)

---

## 1. Contexto del Negocio y Dominio

La industria vitivinícola combina procesos agrícolas de alta precisión (gestión de cuarteles, labores de poda, control fitosanitario, cosecha) con procesos logísticos y de manufactura (control de insumos agrícolas, embotellado, inventario y gestión de cuadrillas de campo). 

Históricamente, muchas viñas han administrado estas operaciones de forma artesanal y descentralizada. En este contexto nace **SGI VGH**, una solución diseñada a la medida para modernizar la operación de campo y bodega de una viña tradicional.

---

## 2. La Problemática Real

Antes de la implementación del sistema, la viña enfrentaba un escenario de vulnerabilidad operativa significativo:

### 2.1 Dependencia Excesiva de Hojas de Cálculo (Excel)
* Toda la información diaria sobre jornales, tipos de labores agrícolas, rendimientos por sector y movimientos de bodega se anotaba en múltiples archivos Excel repartidos en distintas computadoras.
* No existía estandarización: cada supervisor creaba fórmulas, columnas y formatos distintos, lo que generaba inconsistencias semánticas (por ejemplo, nombres de insumos o sectores mal tipografiados).

### 2.2 Respaldo Exclusivamente Físico y Riesgo Latente
* El único "respaldo seguro" eran carpetas físicas con anotaciones en papel y cuadernos de campo llenados a mano por los capataces.
* Dichos respaldos físicos eran propensos al deterioro por intemperie, extravío o ilegibilidad de la caligrafía, imposibilitando la generación rápida de reportes ejecutivos.

### 2.3 Pérdida Crítica de Respaldos Digitales
* El detonante de este proyecto fue la **pérdida irrecuperable de varias hojas de cálculo clave** producto de fallos en equipos locales, sobrescrituras accidentales y carencia de políticas automáticas de backup en la nube.
* Esta pérdida provocó la desaparición de registros históricos de aplicaciones fitosanitarias, gastos en fertilizantes y trazabilidad de cuarteles durante periodos agrícolas completos.

---

## 3. Objetivos de la Solución

1. **Centralización Integral:** Establecer un único punto de verdad alojado en una base de datos relacional para erradicar las planillas aisladas.
2. **Garantía de Persistencia e Integridad:** Implementar restricciones relacionales estrictas (FKs, tipos de datos validados, secuencias) que impidan la inconsistencia o pérdida de datos.
3. **Control de Acceso Basado en Roles (RBAC):** Restringir y segmentar las funciones según la responsabilidad de cada trabajador en la viña.
4. **Trazabilidad de Labores e Insumos:** Asociar qué trabajador realizó qué labor, en qué sector o viñedo específico, en qué fecha y consumiendo qué insumos exactos.
5. **Modernización Tecnológica:** Proveer una arquitectura escalable lista tanto para consumo web tradicional (MVC) como para interfaces desacopladas (SPA en Vue 3) y pasarelas externas.

---

## 4. Arquitectura y Componentes Técnicos

```
┌─────────────────────────────────────────────────────────────┐
│                      CAPA DE CLIENTE                        │
│   • Vistas Web PHP / HTML5 / Bootstrap 5 (SSR MVC)          │
│   • Gráficos dinámicos con Chart.js                         │
└──────────────────────────────┬──────────────────────────────┘
                               │ HTTP / JSON API
┌──────────────────────────────▼──────────────────────────────┐
│                   BACKEND (CodeIgniter 4)                   │
│   • Auth / Filtros de Sesión                                │
│   • Home & Dashboard Controllers                            │
│   • Gestión de Sectores, Personal, Insumos y Labores        │
│   • ApiIntegration Controller (B2B Server-to-Server)        │
└──────────────────────────────┬──────────────────────────────┘
                               │ Driver Postgre (PDO / pgsql)
┌──────────────────────────────▼──────────────────────────────┐
│                BASE DE DATOS (PostgreSQL 15+)                │
│   • Esquema: roles, personal, sectores, insumos,            │
│              labores, labores_insumos, usuarios             │
│   • Integridad Referencial & Políticas de Cascada           │
└─────────────────────────────────────────────────────────────┘
```

### 4.1 Modelo de Datos Principal
* **`roles`**: Niveles de privilegio (`Administrador`, `Supervisor`, `Operario`, `Encargado de Inventario`).
* **`personal`**: Ficha laboral de los trabajadores agrícolas (RUT, sueldo, tipo de contrato, teléfono, fecha de ingreso).
* **`usuarios`**: Cuentas de acceso al sistema con contraseñas hasheadas en BCRYPT, vinculadas opcionalmente a un registro de personal.
* **`sectores`**: Cuarteles y divisiones geográficas de la viña (ej: Viñedo Norte, Viñedo Sur, Bodega, Empaque).
* **`insumos`**: Inventario de productos (fertilizantes, químicos, herramientas, cajas, botellas) con precio unitario, categoría y stock disponible.
* **`labores`**: Registro de actividades (cosecha, poda, fertilización, control de malezas) asociadas a un sector y personal responsable.
* **`labores_insumos`**: Detalle cuantitativo del insumo consumido por cada labor realizada, garantizando el balance de inventario.

---

## 5. Resultados e Impacto Obtenido

* **Eliminación del Papel y el Excel:** Proceso de toma de datos digitalizado desde el primer contacto en terreno.
* **Cero Pérdida de Datos:** Con la base de datos PostgreSQL y políticas de respaldo transaccional, se eliminó el riesgo de perder temporadas de datos por errores en archivos locales.
* **Trazabilidad Total:** Conocimiento exacto del historial de cada cuartel y lote vitivinícola para fines de control de calidad y auditorías sanitarias.
* **Eficiencia Operativa:** Reducción drástica en el tiempo requerido para calcular balances de insumos, costos por cuartel y nómina de labores.
