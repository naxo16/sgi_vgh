# Documentación de Base de Datos - SGI VGH 2025

## Información General

- **Nombre de la Base de Datos**: `vgh2025`
- **Motor**: PostgreSQL
- **Puerto**: 5432
- **Usuario**: postgres
- **Schema**: public
- **Codificación**: UTF-8

---

## Estructura de Tablas

### 1. `roles`
Almacena los diferentes roles del sistema.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_rol` | SERIAL | PRIMARY KEY | Identificador único del rol |
| `nombre_rol` | VARCHAR(50) | NOT NULL, UNIQUE | Nombre del rol |

**Roles predeterminados:**
- Administrador
- Supervisor
- Trabajador

---

### 2. `sectores`
Registra los sectores de la viña (parcelas, cuarteles, áreas).

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_sector` | SERIAL | PRIMARY KEY | Identificador único del sector |
| `nombre_sector` | VARCHAR(100) | NOT NULL, UNIQUE | Nombre del sector |
| `tipo_sector` | VARCHAR(50) | NULL | Tipo de sector (Viñedo, Bodega, etc.) |
| `area_hectareas` | NUMERIC(10,2) | NULL | Área en hectáreas |
| `ubicacion` | TEXT | NULL | Ubicación del sector |
| `descripcion` | TEXT | NULL | Descripción adicional |
| `is_active` | SMALLINT | DEFAULT 1 | Estado del sector (1=Activo, 0=Inactivo) |
| `ultima_labor` | TIMESTAMP | NULL | Fecha de la última labor realizada |

**Índices:**
- `idx_sectores_nombre`: Por nombre_sector
- `idx_sectores_tipo`: Por tipo_sector
- `idx_sectores_activos`: Por is_active

---

### 3. `personal`
Información del personal trabajador de la viña.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_personal` | SERIAL | PRIMARY KEY | Identificador único del personal |
| `nombre_completo` | VARCHAR(150) | NOT NULL | Nombre completo del trabajador |
| `rut` | VARCHAR(20) | NOT NULL, UNIQUE | RUT del trabajador |
| `sueldo` | NUMERIC(10,2) | DEFAULT 0 | Sueldo base |
| `tipo_contrato` | VARCHAR(50) | NULL | Tipo de contrato |
| `telefono` | VARCHAR(20) | NULL | Teléfono de contacto |
| `fecha_ingreso` | DATE | NULL | Fecha de ingreso a la empresa |
| `rol_id` | INTEGER | NOT NULL, FK | Rol del trabajador |

**Relaciones:**
- FK: `rol_id` → `roles.id_rol`

**Índices:**
- `idx_personal_rut`: Por RUT
- `idx_personal_nombre`: Por nombre_completo
- `idx_personal_rol`: Por rol_id

---

### 4. `usuarios`
Usuarios con acceso al sistema.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_usuario` | SERIAL | PRIMARY KEY | Identificador único del usuario |
| `username` | VARCHAR(50) | NOT NULL, UNIQUE | Nombre de usuario |
| `password` | VARCHAR(255) | NOT NULL | Contraseña hash (bcrypt) |
| `email` | VARCHAR(100) | UNIQUE, NULL | Email del usuario |
| `nombre_completo` | VARCHAR(150) | NULL | Nombre completo del usuario |
| `is_active` | BOOLEAN | DEFAULT TRUE | Usuario activo |
| `rol_id` | INTEGER | NOT NULL, FK | Rol del usuario |
| `personal_id` | INTEGER | NULL, FK | Personal asociado |
| `created_at` | TIMESTAMP | DEFAULT NOW() | Fecha de creación |
| `updated_at` | TIMESTAMP | DEFAULT NOW() | Fecha de última actualización |

**Relaciones:**
- FK: `rol_id` → `roles.id_rol`
- FK: `personal_id` → `personal.id_personal`

**Índices:**
- `idx_usuarios_username`: Por username
- `idx_usuarios_email`: Por email
- `idx_usuarios_activos`: Por is_active
- `idx_usuarios_rol`: Por rol_id

---

### 5. `insumos`
Catálogo de insumos agrícolas.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_insumo` | SERIAL | PRIMARY KEY | Identificador único del insumo |
| `nombre_insumo` | VARCHAR(100) | NOT NULL, UNIQUE | Nombre del insumo |
| `unidad` | VARCHAR(20) | NULL | Unidad de medida (kg, litro, etc.) |
| `stock` | INTEGER | DEFAULT 0, ≥0 | Stock actual |
| `precio_unitario` | NUMERIC(10,2) | DEFAULT 0, ≥0 | Precio por unidad |
| `categoria` | VARCHAR(50) | NULL | Categoría del insumo |

**Índices:**
- `idx_insumos_nombre`: Por nombre_insumo
- `idx_insumos_categoria`: Por categoria
- `idx_insumos_stock_bajo`: Por stock < 10

---

### 6. `labores`
Registro de labores agrícolas realizadas.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_labor` | SERIAL | PRIMARY KEY | Identificador único de la labor |
| `fecha_labor` | DATE | NOT NULL | Fecha de realización |
| `id_personal` | INTEGER | NULL, FK | Personal que realizó la labor |
| `tipo_labor` | VARCHAR(100) | NOT NULL | Tipo de labor realizada |
| `id_sector` | INTEGER | NULL, FK | Sector donde se realizó |
| `comentarios` | TEXT | NULL | Comentarios adicionales |
| `horas_trabajadas` | NUMERIC(4,2) | DEFAULT 8.00, 0-24 | Horas trabajadas |

**Relaciones:**
- FK: `id_personal` → `personal.id_personal`
- FK: `id_sector` → `sectores.id_sector`

**Índices:**
- `idx_labores_fecha`: Por fecha_labor
- `idx_labores_personal`: Por id_personal
- `idx_labores_sector`: Por id_sector
- `idx_labores_tipo`: Por tipo_labor
- `idx_labores_horas`: Por horas_trabajadas

---

### 7. `labores_insumos`
Relación muchos a muchos entre labores e insumos utilizados.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_labor` | INTEGER | PK, FK | Identificador de la labor |
| `id_insumo` | INTEGER | PK, FK | Identificador del insumo |
| `cantidad` | NUMERIC(10,2) | DEFAULT 0, ≥0 | Cantidad utilizada |

**Relaciones:**
- FK: `id_labor` → `labores.id_labor` (ON DELETE CASCADE)
- FK: `id_insumo` → `insumos.id_insumo`

**Índices:**
- `idx_labores_insumos_labor`: Por id_labor
- `idx_labores_insumos_insumo`: Por id_insumo

---

### 8. `movimientos_insumos_stock`
Historial de movimientos de stock de insumos.

| Campo | Tipo | Restricción | Descripción |
|-------|------|-------------|-------------|
| `id_movimiento` | SERIAL | PRIMARY KEY | Identificador único del movimiento |
| `id_insumo` | INTEGER | NOT NULL, FK | Insumo afectado |
| `id_sector` | INTEGER | NULL, FK | Sector relacionado |
| `tipo_movimiento` | VARCHAR(20) | NOT NULL | entrada/salida/ajuste |
| `cantidad` | NUMERIC(10,2) | NOT NULL | Cantidad del movimiento |
| `fecha_movimiento` | DATE | DEFAULT TODAY | Fecha del movimiento |
| `motivo` | TEXT | NULL | Motivo del movimiento |
| `responsable` | VARCHAR(150) | NULL | Responsable del movimiento |
| `created_at` | TIMESTAMP | DEFAULT NOW() | Fecha de registro |

**Relaciones:**
- FK: `id_insumo` → `insumos.id_insumo`
- FK: `id_sector` → `sectores.id_sector`

**Índices:**
- `idx_movimientos_insumo`: Por id_insumo
- `idx_movimientos_fecha`: Por fecha_movimiento
- `idx_movimientos_tipo`: Por tipo_movimiento
- `idx_movimientos_sector`: Por id_sector

---

## Diagrama de Relaciones (ER)

```
┌──────────────┐
│    roles     │
│──────────────│
│ id_rol (PK)  │
│ nombre_rol   │
└──────┬───────┘
       │
       │ 1:N
       │
   ┌───┴────────────────────────────┐
   │                                │
┌──▼───────────────┐        ┌───────▼──────────┐
│    personal      │        │    usuarios      │
│──────────────────│        │──────────────────│
│ id_personal (PK) │◄───┐   │ id_usuario (PK)  │
│ nombre_completo  │    │   │ username         │
│ rut              │    │   │ password         │
│ sueldo           │    │   │ email            │
│ tipo_contrato    │    │   │ nombre_completo  │
│ telefono         │    │   │ is_active        │
│ fecha_ingreso    │    │   │ rol_id (FK)      │
│ rol_id (FK)      │    └───│ personal_id (FK) │
└──────┬───────────┘        │ created_at       │
       │                    │ updated_at       │
       │ 1:N                └──────────────────┘
       │
┌──────▼───────────┐        ┌──────────────────┐
│    labores       │        │    sectores      │
│──────────────────│        │──────────────────│
│ id_labor (PK)    │        │ id_sector (PK)   │
│ fecha_labor      │        │ nombre_sector    │
│ id_personal (FK) │        │ tipo_sector      │
│ tipo_labor       │        │ area_hectareas   │
│ id_sector (FK)   │◄───────│ ubicacion        │
│ comentarios      │   1:N  │ descripcion      │
│ horas_trabajadas │        │ is_active        │
└──────┬───────────┘        │ ultima_labor     │
       │                    └──────────────────┘
       │ N:M
       │
┌──────▼─────────────────┐
│  labores_insumos       │
│────────────────────────│
│ id_labor (PK,FK)       │
│ id_insumo (PK,FK)      │
│ cantidad               │
└──────┬─────────────────┘
       │
       │ N:1
       │
┌──────▼───────────────────┐
│      insumos             │
│──────────────────────────│
│ id_insumo (PK)           │
│ nombre_insumo            │
│ unidad                   │
│ stock                    │
│ precio_unitario          │
│ categoria                │
└──────┬───────────────────┘
       │
       │ 1:N
       │
┌──────▼──────────────────────┐
│  movimientos_insumos_stock  │
│─────────────────────────────│
│ id_movimiento (PK)          │
│ id_insumo (FK)              │
│ id_sector (FK)              │
│ tipo_movimiento             │
│ cantidad                    │
│ fecha_movimiento            │
│ motivo                      │
│ responsable                 │
│ created_at                  │
└─────────────────────────────┘
```

---

## Vistas Disponibles

### `v_labores_completas`
Vista consolidada de labores con información de personal y sectores.

### `v_insumos_por_labor`
Resumen de insumos utilizados por labor con costos calculados.

### `v_inventario_insumos`
Stock actual de insumos con valor total y estado.

### `v_personal_activo`
Personal con información completa y años de antigüedad.

### `v_usuarios_activos`
Usuarios activos del sistema con información relacionada.

---

## Funciones Disponibles

### `fn_horas_trabajadas_personal(id_personal, fecha_desde, fecha_hasta)`
Retorna el total de horas trabajadas por un personal en un período.

**Ejemplo:**
```sql
SELECT fn_horas_trabajadas_personal(1, '2025-01-01', '2025-01-31');
```

### `fn_costo_insumos_labor(id_labor)`
Calcula el costo total de los insumos utilizados en una labor.

**Ejemplo:**
```sql
SELECT fn_costo_insumos_labor(15);
```

### `fn_consumo_insumo_periodo(id_insumo, fecha_desde, fecha_hasta)`
Retorna el consumo total de un insumo en un período.

**Ejemplo:**
```sql
SELECT fn_consumo_insumo_periodo(5, '2025-01-01', '2025-12-31');
```

---

## Triggers

### `trigger_usuarios_updated_at`
Actualiza automáticamente el campo `updated_at` en la tabla usuarios.

### `trigger_sectores_ultima_labor`
Actualiza el campo `ultima_labor` en sectores cuando se registra una nueva labor.

---

## Consultas Útiles

### Obtener labores del mes actual con costos
```sql
SELECT 
    l.*,
    p.nombre_completo,
    s.nombre_sector,
    fn_costo_insumos_labor(l.id_labor) as costo_insumos
FROM labores l
LEFT JOIN personal p ON l.id_personal = p.id_personal
LEFT JOIN sectores s ON l.id_sector = s.id_sector
WHERE EXTRACT(MONTH FROM l.fecha_labor) = EXTRACT(MONTH FROM CURRENT_DATE)
  AND EXTRACT(YEAR FROM l.fecha_labor) = EXTRACT(YEAR FROM CURRENT_DATE)
ORDER BY l.fecha_labor DESC;
```

### Insumos con stock bajo
```sql
SELECT * FROM v_inventario_insumos
WHERE estado_stock = 'Stock bajo'
ORDER BY stock ASC;
```

### Personal con más horas trabajadas este mes
```sql
SELECT 
    p.nombre_completo,
    fn_horas_trabajadas_personal(
        p.id_personal, 
        DATE_TRUNC('month', CURRENT_DATE)::DATE,
        CURRENT_DATE
    ) as horas_mes
FROM personal p
ORDER BY horas_mes DESC
LIMIT 10;
```

### Consumo de insumos por sector
```sql
SELECT 
    s.nombre_sector,
    i.nombre_insumo,
    SUM(li.cantidad) as total_usado,
    i.unidad
FROM sectores s
INNER JOIN labores l ON s.id_sector = l.id_sector
INNER JOIN labores_insumos li ON l.id_labor = li.id_labor
INNER JOIN insumos i ON li.id_insumo = i.id_insumo
GROUP BY s.nombre_sector, i.nombre_insumo, i.unidad
ORDER BY s.nombre_sector, total_usado DESC;
```

---

## Respaldo y Restauración

### Crear respaldo
```bash
pg_dump -U postgres -d vgh2025 -F c -b -v -f "vgh2025_backup_$(date +%Y%m%d).backup"
```

### Restaurar respaldo
```bash
pg_restore -U postgres -d vgh2025 -v "vgh2025_backup_20251016.backup"
```

### Exportar a SQL
```bash
pg_dump -U postgres -d vgh2025 > vgh2025_export.sql
```

---

## Notas Importantes

1. **Seguridad**: Las contraseñas se almacenan usando bcrypt (PASSWORD_DEFAULT en PHP).

2. **Integridad Referencial**: 
   - Las eliminaciones en `labores` eliminan automáticamente los registros en `labores_insumos` (CASCADE).
   - Las eliminaciones en `personal` no se permiten si tienen labores asociadas (RESTRICT).

3. **Stock de Insumos**:
   - El stock se descuenta automáticamente al agregar insumos a una labor.
   - Los movimientos se registran en `movimientos_insumos_stock`.

4. **Timestamps**:
   - `usuarios` tiene gestión automática de `created_at` y `updated_at`.
   - `movimientos_insumos_stock` registra automáticamente la fecha de creación.

5. **Validaciones**:
   - El stock no puede ser negativo.
   - Las horas trabajadas deben estar entre 0 y 24.
   - Los precios no pueden ser negativos.

---

## Mantenimiento

### Análisis de tablas
```sql
ANALYZE VERBOSE;
```

### Vacuum completo
```sql
VACUUM FULL ANALYZE;
```

### Reindexar base de datos
```sql
REINDEX DATABASE vgh2025;
```

---

**Última actualización**: 16 de Octubre de 2025
**Versión del esquema**: 1.0
**Autor**: Sistema SGI VGH
