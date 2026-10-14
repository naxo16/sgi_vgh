# 🍇 SGI VGH - Sistema de Gestión Integrado Vitivinícola

Sistema web empresarial desarrollado para la digitalización, centralización y control integral de las operaciones agrícolas y de bodega en una empresa vitivinícola.

---

## 📌 1. El Problema

Una viña tradicional gestionaba el 100% de su operación de campo y bodega de manera manual y artesanal:
* **Sin orden digital:** Toda la información de cuarteles, cuadrillas de trabajo, aplicaciones de fertilizantes y cosecha se administraba en múltiples hojas de cálculo de Microsoft Excel dispersas en computadores individuales.
* **Respaldo exclusivamente físico:** El control operativo diario dependía de cuadernos de campo en papel y archivadores físicos expuestos a extravío, daño por intemperie y errores de tipeo.
* **Pérdida crítica de datos:** La empresa sufrió la **pérdida irreparable de los respaldos digitales de varias hojas de Excel clave** debido a fallos de hardware y falta de versionado. Esto provocó la pérdida total del historial de aplicaciones fitosanitarias, costos de insumos y registros de productividad agrícola de temporadas pasadas.

---

## 💡 2. La Solución

Para solucionar la falta de control y evitar futuras pérdidas de información, se construyó el **SGI VGH** (Sistema de Gestión Integrado):
* **Base de Datos Centralizada:** Implementación de PostgreSQL con esquema relacional estricto e integridad referencial, asegurando que ningún dato pueda perderse ni quedar huérfano.
* **Gestión Integral de Módulos:**
  * 🌾 **Sectores / Cuarteles:** Mapeo y segmentación de cada área de la viña (Viñedo Norte, Viñedo Sur, Bodega, etc.).
  * 🚜 **Labores Agrícolas:** Registro diario de labores (cosecha, poda, control fitosanitario) indicando fecha, cuartel y responsable.
  * 📦 **Insumos y Bodega:** Control de stock, categorías (químicos, empaque, herramientas) y precios unitarios.
  * 🔗 **Consumo de Insumos por Labor:** Descuento y trazabilidad de insumos utilizados en cada actividad en terreno.
  * 👥 **Personal y Roles (RBAC):** Gestión de trabajadores con control de acceso por perfiles (`Administrador`, `Supervisor`, `Operario`, `Encargado de Inventario`).
* **Seguridad y Auditoría:** Autenticación con cifrado BCRYPT, mitigación de ataques por fuerza bruta, protección CSRF y filtros de sesión seguros.
* **Arquitectura Moderna:** Backend MVC en CodeIgniter 4, con soporte para módulos desacoplados (Frontend SPA en Vue 3 + Vite) y endpoints de integración REST B2B.

---

## 📈 3. El Resultado

* **100% Digitalizado:** Se eliminó por completo la dependencia del papel y las planillas Excel individuales.
* **Cero Pérdida de Información:** Respaldos automáticos transaccionales y consistencia garantizada en base de datos.
* **Trazabilidad en Tiempo Real:** Conocimiento exacto del costo, insumos y horas de trabajo invertidas por cuartel o lote vitivinícola.
* **Toma de Decisiones Informada:** Generación ágil de reportes operativos, optimizando compras de insumos y rendimientos de cuadrillas.

---

## 🚀 4. Acceso y Despliegue (Vista Web de Vista Previa)

Para facilitar la evaluación del sistema sin necesidad de configurar entornos de desarrollo ni bases de datos locales, el proyecto está preparado para desplegarse en una **vista web de demostración / preview**:

### 🔗 Enlace de Acceso Online
> **URL de la Demostración:** `https://[TU_DOMINIO_O_HOSTING_AQUI]`  
*(Reemplaza este enlace con la URL de tu despliegue web)*

### 🔑 Credenciales de Prueba

Puedes ingresar al sistema con cualquiera de las siguientes cuentas de demostración preconfiguradas:

| Perfil | Usuario | Contraseña | Alcance de Permisos |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin` | `admin` | Acceso total al sistema, configuración, usuarios, personal, insumos, sectores y reportes. |
| **Operario** | `user` | `user` | Acceso operativo orientado a visualización y registro de actividades de campo. |

---

## 🛠️ 5. Stack Tecnológico

* **Lenguaje Backend:** PHP 8.1+
* **Framework:** CodeIgniter 4.6+ (Patrón MVC)
* **Base de Datos:** PostgreSQL 15+
* **Frontend MVC:** HTML5, CSS3, JavaScript, Bootstrap
* **Frontend SPA (Módulo Opcional):** Vue 3, Vite, Pinia, Vue Router
* **Servidor Web:** Apache 2.4 con módulo `mod_rewrite` habilitado

---

## 📂 6. Estructura del Repositorio

```text
├── app/
│   ├── Config/          # Configuración de base de datos, rutas, filtros y app
│   ├── Controllers/     # Controladores (Home, Personal, Sectores, Insumos, Labores, ApiIntegration)
│   ├── Models/          # Modelos de datos (UsuarioModel, PersonalModel, SectorModel, etc.)
│   └── Views/           # Vistas y plantillas de interfaz
├── frontend/            # Módulo desacoplado en Vue 3 + Vite + Pinia
├── public/              # DocumentRoot web (index.html, assets CSS/JS, .htaccess)
├── context.md           # Documentación profunda del contexto de negocio y arquitectura
├── database_schema.sql  # Esquema DDL de PostgreSQL
└── README.md            # Este archivo
```
