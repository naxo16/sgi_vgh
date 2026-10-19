# 🛠️ Manual de Operaciones y Mantenimiento de Infraestructura
## Célula TI — Viña Gran Hidalgo SGI

> **Documento:** `manual_operaciones_mantenimiento.md`  
> **Área:** Operaciones de Servidores, SysAdmin & Base de Datos PostgreSQL  
> **Versión:** 2.1.0  
> **Fecha:** Octubre 2026  
> **Sistemas:** Apache 2.4 Win64, PHP 8.4+, PostgreSQL 14+/16+ (`vgh2025`), CodeIgniter 4 CLI Spark  

---

## 1. Propósito y Alcance

Este manual establece los lineamientos operativos, procedimientos de mantenimiento preventivo, políticas de respaldo de datos y rutinas de optimización de infraestructura para garantizar la alta disponibilidad, integridad y rendimiento óptimo del sistema **VGH SGI** en entornos locales, de prueba y de producción.

---

## 2. Configuración de Servidores Web y Entornos de Ejecución

### 2.1. Configuración de Apache 2.4 (Win64)

El servidor web Apache debe estructurarse apuntando su raíz documental (`DocumentRoot`) al subdirectorio `public/` de la aplicación, aislando el código fuente de `app/`, `system/` y `writable/`:

```apache
# Configuración recomendada de VirtualHost en httpd-vhosts.conf
<VirtualHost *:80>
    ServerName vgh-sgi.local
    ServerAlias www.vgh-sgi.local
    DocumentRoot "C:/Apache64/Apache24/htdocs/vgh_sgi/public"
    
    <Directory "C:/Apache64/Apache24/htdocs/vgh_sgi/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # Cabeceras de seguridad a nivel de servidor web
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"

    # Bitácoras de acceso y error
    ErrorLog "logs/vgh_sgi_error.log"
    CustomLog "logs/vgh_sgi_access.log" combined
</VirtualHost>
```

#### Módulos Obligatorios de Apache:
- `mod_rewrite.so`: Indispensable para el manejo de URLs amigables del enrutador de CodeIgniter 4.
- `mod_headers.so`: Inyección forzada de cabeceras de seguridad HTTP.
- `mod_deflate.so`: Compresión Gzip para hojas de estilo CSS y scripts JS.

### 2.2. Configuración de PHP 8.4 (`php.ini`)
Verificar que los siguientes parámetros se encuentren activos:
```ini
; Extensiones indispensables
extension=php_pgsql.dll
extension=php_pdo_pgsql.dll
extension=php_intl.dll
extension=php_mbstring.dll
extension=php_curl.dll
extension=php_openssl.dll
extension=php_fileinfo.dll

; Límites de memoria y subida de archivos vitivinícolas
memory_limit = 256M
upload_max_filesize = 20M
post_max_size = 25M
max_execution_time = 60

; Tratamiento de errores en producción
display_errors = Off
display_startup_errors = Off
log_errors = On
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT ; Para entorno productivo
```

### 2.3. Ejecución en Entorno de Desarrollo con Spark
Para levantar rápidamente el servidor de desarrollo integrado de CodeIgniter 4:
```powershell
# Iniciar servidor Spark en puerto 8080 (o detectar puerto disponible)
php spark serve --port 8080
```
- Inspección de rutas registradas:
  ```powershell
  php spark routes
  ```

---

## 3. Administración y Copias de Seguridad de PostgreSQL (`vgh2025`)

La base de datos PostgreSQL `vgh2025` contiene el histórico agronómico, inventario de bodega y dotación de personal. Su respaldo debe ser automatizado y riguroso.

### 3.1. Estrategia de Respaldo (`pg_dump`)
Se emplea el formato binario personalizado comprimido (`-F c`), que preserva metadata, tipos de datos, llaves foráneas y secuencias:

```powershell
# Script de Respaldo Diario en PowerShell
$Timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$BackupDir = "C:\backups\postgresql\vgh2025"
$BackupFile = "$BackupDir\vgh2025_$Timestamp.dump"

# Crear directorio si no existe
if (-not (Test-Path $BackupDir)) {
    New-Item -ItemType Directory -Path $BackupDir -Force
}

# Ejecutar pg_dump
& "pg_dump" -h localhost -p 5432 -U postgres -F c -b -v -f $BackupFile vgh2025

Write-Host "Respaldo completado exitosamente en: $BackupFile"
```

### 3.2. Procedimiento de Restauración (`pg_restore`)
Para restaurar la base de datos en caso de contingencia o aprovisionamiento de un nuevo entorno:

```powershell
# Restauración limpia sobre la base de datos vgh2025
& "pg_restore" -h localhost -p 5432 -U postgres -d vgh2025 --clean --if-exists -v "C:\backups\postgresql\vgh2025\vgh2025_target.dump"
```

### 3.3. Sincronización de Secuencias Post-Restauración
Tras cualquier restauración o carga masiva de datos, se deben sincronizar las secuencias de claves primarias para evitar errores de colisión de llave duplicada:
```sql
SELECT setval('personal_id_personal_seq', COALESCE((SELECT MAX(id_personal) + 1 FROM personal), 1), false);
SELECT setval('sectores_id_sector_seq', COALESCE((SELECT MAX(id_sector) + 1 FROM sectores), 1), false);
SELECT setval('insumos_id_insumo_seq', COALESCE((SELECT MAX(id_insumo) + 1 FROM insumos), 1), false);
SELECT setval('labores_id_labor_seq', COALESCE((SELECT MAX(id_labor) + 1 FROM labores), 1), false);
SELECT setval('usuarios_id_usuario_seq', COALESCE((SELECT MAX(id_usuario) + 1 FROM usuarios), 1), false);
```

---

## 4. Tareas Programadas y Automatización (Cron Jobs)

En servidores Windows Server o Apache local, se configuran tareas programadas en el **Programador de Tareas de Windows (Task Scheduler)** o cron en Linux:

| Frecuencia | Tarea / Comando | Propósito |
| :--- | :--- | :--- |
| **Diario (01:00 AM)** | Script de respaldo `backup_vgh2025.ps1` | Respaldo binario completo de la base de datos. |
| **Semanal (Domingo 03:00 AM)** | `VACUUM (VERBOSE, ANALYZE);` en PostgreSQL | Mantenimiento de estadísticas del optimizador y liberación de espacio. |
| **Semanal (Domingo 04:00 AM)** | Script de rotación y purga de logs | Eliminar logs en `writable/logs/` con antigüedad mayor a 30 días. |
| **Quincenal** | `php spark cache:clear` | Purgar archivos de caché residuales en `writable/cache/`. |

### Script de Purga de Logs Antiguos (PowerShell):
```powershell
$LogDir = "C:\Apache64\Apache24\htdocs\vgh_sgi\writable\logs"
$DiasRetencion = 30
$FechaLimite = (Get-Date).AddDays(-$DiasRetencion)

Get-ChildItem -Path $LogDir -Filter "log-*.log" | Where-Object { $_.LastWriteTime -lt $FechaLimite } | Remove-Item -Force
```

---

## 5. Monitoreo y Auditoría de Bitácoras (`writable/logs/`)

CodeIgniter 4 registra eventos en archivos diarios dentro de `writable/logs/log-YYYY-MM-DD.log`.

### 5.1. Jerarquía de Alertas y Severidades:
- **`CRITICAL`:** Fallo severo de infraestructura, base de datos caída o excepción no capturada en tiempo de ejecución. **Acción:** Notificación inmediata al Tech Lead e intervención de emergencia.
- **`ERROR`:** Error de validación de persistencia, violación de regla de negocio o insumo sin stock suficiente en transacción. **Acción:** Revisión por el Backend Developer.
- **`WARNING`:** Métodos obsoletos o paso de tipos nulos (ej. advertencias de PHP 8.4). **Acción:** Corregir en el siguiente ciclo de mantenimiento.
- **`INFO`:** Auditoría de acciones administrativas y cambios de estado.

### 5.2. Comando de Inspección Rápida de Errores:
```powershell
# Inspeccionar las alertas críticas o de advertencia del día
Select-String -Path "writable\logs\log-$(Get-Date -Format 'yyyy-MM-dd').log" -Pattern "CRITICAL|ERROR|WARNING"
```

---

## 6. Gestión de Caché y Optimización de Rendimiento

1. **Vaciado de Caché de Aplicación:**
   ```powershell
   php spark cache:clear
   ```
2. **Caché de Código PHP (OPcache):**
   Asegurar que `opcache.enable=1` se encuentre activo en producción para maximizar la velocidad de interpretación de scripts PHP 8.4:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.interned_strings_buffer=8
   opcache.max_accelerated_files=10000
   opcache.revalidate_freq=2
   ```

---

## 7. Afinamiento de Índices en PostgreSQL (Index Tuning)

Para garantizar que las consultas de reportes, bitácora agronómica y Kardex se ejecuten en menos de 50 milisegundos sobre dotaciones de miles de registros:

### 7.1. Índices Críticos del Negocio:
```sql
-- Índice para filtrado ágil de labores por rango de fechas
CREATE INDEX IF NOT EXISTS idx_labores_fecha ON labores (fecha_labor DESC);

-- Índice para acelerar joins de cuadrillas y trabajadores
CREATE INDEX IF NOT EXISTS idx_labores_personal ON labores (id_personal);

-- Índice para acelerar búsquedas de labores por sector vitivinícola
CREATE INDEX IF NOT EXISTS idx_labores_sector ON labores (id_sector);

-- Índice para el Kardex de insumos en tabla pivote
CREATE INDEX IF NOT EXISTS idx_labores_insumos_insumo ON labores_insumos (id_insumo);
CREATE INDEX IF NOT EXISTS idx_labores_insumos_labor ON labores_insumos (id_labor);

-- Índice para búsqueda rápida de trabajadores por RUT único
CREATE INDEX IF NOT EXISTS idx_personal_rut ON personal (rut);

-- Índice para búsqueda de usuarios activos
CREATE INDEX IF NOT EXISTS idx_usuarios_username ON usuarios (usuario);
```

### 7.2. Reindexación Periódica:
Para evitar la fragmentación de índices B-tree tras intensas operaciones de cosecha y registro de vendimia:
```sql
REINDEX TABLE labores;
REINDEX TABLE labores_insumos;
REINDEX TABLE personal;
```
