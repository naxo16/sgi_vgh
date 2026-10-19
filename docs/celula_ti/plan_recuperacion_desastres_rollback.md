# 🚨 Plan de Recuperación ante Desastres y Procedimientos de Rollback (DRP)
## Célula TI — Viña Gran Hidalgo SGI

> **Documento:** `plan_recuperacion_desastres_rollback.md`  
> **Área:** Continuidad de Negocio, Gestión de Incidentes & Recuperación ante Desastres  
> **Versión:** 2.1.0  
> **Fecha:** Octubre 2026  
> **SLA de Recuperación:** RTO <= 1 hora | RPO <= 24 horas  

---

## 1. Propósito y Objetivos de Continuidad de Negocio

El **Plan de Recuperación ante Desastres (Disaster Recovery Plan - DRP)** de **Viña Gran Hidalgo SGI** define los protocolos de contingencia técnica, procedimientos de reversión (rollback) de código y base de datos, y matrices de triage ante incidentes críticos que amenacen la continuidad operativa de las faenas agrícolas, la administración de personal y la bodega.

### Métricas Clave de Continuidad:
- **RTO (Recovery Time Objective):** Tiempo máximo admisible de recuperación del servicio: **60 minutos**.
- **RPO (Recovery Point Objective):** Pérdida máxima admisible de datos: **24 horas** (respaldos diarios automatizados).

---

## 2. Escenarios de Desastre y Matriz de Triage

| Escenario | Causa Raíz Típica | Nivel de Severidad | Impacto Operativo | Procedimiento Primario |
| :--- | :--- | :---: | :--- | :--- |
| **Escenario A: Regresión Crítica de Código** | Despliegue de versión con errores fatales 500 o fallos de autenticación. | **P1 - Crítico** | Bloqueo total de acceso a directivos y supervisores de campo. | Rollback inmediato de versión Git (`git checkout tags/<stable>`). |
| **Escenario B: Corrupción o Fallo de Esquema BD** | Migración fallida, discrepancia de llaves foráneas o eliminación de columnas. | **P1 - Crítico** | Fallo en inserción de labores o distorsión en Kardex. | Rollback transaccional de base de datos (`pg_restore` o migración `down`). |
| **Escenario C: Pérdida o Alteración Accidental de Datos** | Actualización masiva errónea (`UPDATE` sin `WHERE`) o borrado accidental. | **P2 - Mayor** | Pérdida de bitácora agronómica reciente o inventario alterado. | Restauración de snapshot diario a esquema temporal y merge selectivo. |
| **Escenario D: Caída de Servidor Físico / Apache** | Falla de hardware, saturación de disco o corrupción de binarios. | **P1 - Crítico** | Servidor web inaccesible. | Levantamiento de servidor de contingencia / reinicio de servicios Apache y PostgreSQL. |

---

## 3. Protocolo de Rollback de Código en Despliegue

Si una versión recién desplegada introduce fallos no detectados en pruebas:

```mermaid
sequenceDiagram
    participant QA as QA / Tech Lead
    participant DevOps as DevOps & Docs
    participant Apache as Apache Web Server
    participant Cache as Spark Cache
    
    QA->>DevOps: 1. Declarar Incidente P1 y solicitar Rollback
    DevOps->>Apache: 2. Activar página de mantenimiento (503 Service Unavailable)
    DevOps->>DevOps: 3. Ejecutar git checkout tag anterior (ej. v2.0.9)
    DevOps->>DevOps: 4. composer install --no-dev
    DevOps->>Cache: 5. php spark cache:clear
    DevOps->>QA: 6. Ejecutar smoke test de validación
    DevOps->>Apache: 7. Desactivar página de mantenimiento
    DevOps->>QA: 8. Confirmar restablecimiento del servicio
```

### Comandos de Ejecución de Rollback de Código:
```powershell
# 1. Navegar al directorio de la aplicación
cd C:\Apache64\Apache24\htdocs\vgh_sgi

# 2. Revertir al último tag estable conocido
git checkout tags/v2.0.9 -f

# 3. Restaurar dependencias estables
composer install --no-dev --optimize-autoloader

# 4. Purgar caché del framework
php spark cache:clear

# 5. Reiniciar servidor Apache
Restart-Service -Name Apache2.4
```

---

## 4. Protocolo de Rollback de Base de Datos PostgreSQL

Cuando una actualización estructural de la base de datos `vgh2025` genera anomalías de integridad referencial o inconsistencias de tipos:

### 4.1. Rollback Mediante Migraciones Reversibles (`php spark migrate:rollback`)
Si el cambio fue ejecutado a través de migraciones de CodeIgniter:
```powershell
php spark migrate:rollback
```

### 4.2. Restauración Rápida de Snapshot Pre-Despliegue
Antes de cualquier despliegue a producción, el DevOps genera un snapshot `vgh2025_pre_deploy.dump`. El procedimiento de restauración ante contingencia es:

```powershell
# 1. Terminar conexiones activas a la base de datos vgh2025
$terminateQuery = @"
SELECT pg_terminate_backend(pid) 
FROM pg_stat_activity 
WHERE datname = 'vgh2025' AND pid <> pg_backend_pid();
"@
& "psql" -U postgres -d postgres -c $terminateQuery

# 2. Restaurar la base de datos al snapshot previo al despliegue
& "pg_restore" -h localhost -p 5432 -U postgres -d vgh2025 --clean --if-exists -v "C:\backups\postgresql\vgh2025\vgh2025_pre_deploy.dump"

# 3. Sincronizar secuencias de auto-incremento
& "psql" -U postgres -d vgh2025 -f "C:\Apache64\Apache24\htdocs\vgh_sgi\docs\celula_ti\scripts\sync_sequences.sql"
```

---

## 5. Scripts de Verificación de Consistencia e Integridad de Datos

Tras ejecutar cualquier procedimiento de recuperación o rollback, el equipo técnico debe ejecutar inmediatamente el siguiente script SQL de auditoría de consistencia:

```sql
-- 1. Verificación de Labores Huérfanas (Personal inexistente)
SELECT l.id_labor, l.fecha_labor, l.id_personal 
FROM labores l 
LEFT JOIN personal p ON l.id_personal = p.id_personal 
WHERE p.id_personal IS NULL;

-- 2. Verificación de Labores Huérfanas (Sector inexistente)
SELECT l.id_labor, l.fecha_labor, l.id_sector 
FROM labores l 
LEFT JOIN sectores s ON l.id_sector = s.id_sector 
WHERE s.id_sector IS NULL;

-- 3. Verificación de Kardex Huérfano (Insumos inexistentes)
SELECT li.id_labor, li.id_insumo, li.cantidad 
FROM labores_insumos li 
LEFT JOIN insumos i ON li.id_insumo = i.id_insumo 
WHERE i.id_insumo IS NULL;

-- 4. Verificación de Stocks Negativos Anómalos
SELECT id_insumo, nombre_insumo, stock 
FROM insumos 
WHERE stock < 0;

-- 5. Verificación de Usuarios Huérfanos de Personal
SELECT u.id_usuario, u.usuario, u.personal_id 
FROM usuarios u 
LEFT JOIN personal p ON u.personal_id = p.id_personal 
WHERE u.personal_id IS NOT NULL AND p.id_personal IS NULL;
```

> **Criterio de Aceptación:** Todas las consultas anteriores deben retornar **0 registros**.

---

## 6. Clasificación de Incidentes y Matriz de SLA

| Nivel | Definición | SLA de Respuesta | SLA de Resolución | Responsable Principal |
| :--- | :--- | :---: | :---: | :--- |
| **P1 - Crítico** | Caída completa de la aplicación, corrupción de datos en BD o bloqueo total de inicio de sesión. | 15 min | <= 1 hora | `celula_tech_lead` + `celula_devops_doc` |
| **P2 - Mayor** | Falla en módulo individual (ej. no se pueden registrar labores o insumos), pero el resto opera. | 30 min | <= 4 horas | `celula_backend_dev` + `celula_qa_security` |
| **P3 - Menor** | Inconsistencia cosmética, desalineación en pantallas intermedias o advertencia en logs. | 2 horas | <= 24 horas | `celula_frontend_dev` / Backend |
| **P4 - Consulta** | Solicitud de información o aclaración de funcionalidad agronómica. | 4 horas | Siguiente iteración | `celula_devops_doc` |

---

## 7. Protocolo de Comunicación de Emergencias

1. **Declaración:** El integrante de la célula que detecte una incidencia P1 o P2 debe notificar de inmediato al Tech Lead con el resumen del impacto y logs relevantes.
2. **Contención:** Se activa de inmediato la página de mantenimiento para evitar que los usuarios generen estados inconsistentes adicionales.
3. **Rollback o Hotfix:** Según el tiempo estimado de diagnóstico:
   - Si la causa raíz toma más de 20 minutos en aislarse -> **Rollback mandatorio**.
   - Si la causa es un parche menor evidente -> **Hotfix supervisado por Tech Lead y QA**.
4. **Post-Mortem Técnico:** En un plazo no superior a 24 horas tras el restablecimiento del servicio, el Tech Lead y el DevOps deben documentar la causa raíz, acciones correctivas adoptadas y medidas preventivas en `context.md`.
