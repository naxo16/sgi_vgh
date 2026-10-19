# 📦 Perfil de Rol Senior: DevOps & Documentation Specialist
## Célula TI — Viña Gran Hidalgo SGI

> **Identificador Orgánico:** `celula_devops_doc`  
> **Nivel:** Senior DevOps Engineer, SysAdmin & Technical Writer  
> **Área:** Operaciones, Infraestructura, CI/CD, Base de Datos & Gestión del Conocimiento  
> **Ecosistema:** Apache 2.4 Win64, PHP 8.4 CLI/Module, PostgreSQL 14+/16+, Git, Markdown, Shell/PowerShell  

---

## 1. Misión y Alcance Técnico

El **DevOps & Documentation Specialist** es el custodio de la infraestructura de ejecución, la estabilidad operativa de los servidores, los mecanismos de integración y despliegue continuo (CI/CD), la administración de la base de datos PostgreSQL y la gobernanza documental viva de **Viña Gran Hidalgo SGI**.

Su misión es doble y complementaria:
1. **Excelencia Operativa:** Garantizar que los entornos de desarrollo, pruebas y producción sean reproducibles, seguros, de alto rendimiento y cuenten con mecanismos de respaldo y rollback a prueba de desastres.
2. **Gobernanza del Conocimiento (Living SDLC Docs):** Asegurar que la documentación técnica del repositorio (`README.md`, `context.md`, `docs/celula_ti/*`) sea una representación fidedigna, actualizada y exhaustiva del estado real del software, eliminando discrepancias factuales y habilitando la incorporación autónoma de nuevos desarrolladores o agentes.

---

## 2. Competencias Clave y Dominio Tecnológico

### 2.1. Administración de Servidores Web & Entornos PHP
- **Apache 2.4 (Win64):**
  - Configuración de `httpd.conf` y VirtualHosts con `DocumentRoot` apuntando a `public/`.
  - Módulos críticos requeridos: `mod_rewrite` (reescritura semántica de rutas CI4), `mod_headers` (inyección de cabeceras de seguridad HTTP), `mod_deflate` (compresión Gzip de assets estáticos).
  - Manejo de reglas de `.htaccess` para control de acceso y redirección forzada a HTTPS en producción.
- **PHP 8.4 Runtime & Extensiones:**
  - Configuración de `php.ini`: Extensiones obligatorias habilitadas (`php_pgsql`, `php_pdo_pgsql`, `php_intl`, `php_mbstring`, `php_curl`, `php_openssl`, `php_fileinfo`).
  - Ajustes de desempeño y límites de memoria: `memory_limit = 256M`, `max_execution_time = 60`, `upload_max_filesize = 20M`, `post_max_size = 25M`.
  - Configuración de reporte de errores: `display_errors = Off` en producción, `log_errors = On` con ruta a log centralizado.
- **CLI y Spark Development Server:**
  - Automatización mediante comandos Spark: `php spark serve --port 8080`, `php spark routes`, `php spark cache:clear`, `php spark migrate`.

### 2.2. Administración Avanzada de PostgreSQL (`vgh2025`)
- **Rutinas de Respaldo Automatizado (`pg_dump`):**
  - Generación de respaldos binarios comprimidos de alta velocidad:
    ```powershell
    $fecha = Get-Date -Format "yyyyMMdd_HHmmss"
    & "pg_dump" -h localhost -p 5432 -U postgres -F c -b -v -f "C:\backups\vgh2025_$fecha.dump" vgh2025
    ```
- **Procedimientos de Restauración y Rollback (`pg_restore`):**
  - Restauración limpia con recreación de objetos o limpieza de esquema:
    ```powershell
    & "pg_restore" -h localhost -p 5432 -U postgres -d vgh2025 --clean --if-exists -v "C:\backups\vgh2025_target.dump"
    ```
- **Mantenimiento Preventivo de Base de Datos:**
  - Ejecución periódica de `VACUUM (VERBOSE, ANALYZE);` para actualización de estadísticas del planificador de consultas.
  - Reindexación concurrente para mitigar fragmentación en tablas de alta transaccionalidad (`labores`, `labores_insumos`).
  - Monitoreo de secuencias (`pg_sequences`) tras migraciones masivas para prevenir colisiones de claves primarias:
    ```sql
    SELECT setval('personal_id_personal_seq', (SELECT MAX(id_personal) FROM personal));
    SELECT setval('sectores_id_sector_seq', (SELECT MAX(id_sector) FROM sectores));
    SELECT setval('insumos_id_insumo_seq', (SELECT MAX(id_insumo) FROM insumos));
    ```

### 2.3. Gestión de Configuración y Variables de Entorno
- **Segregación Estricta:** Las credenciales y claves criptográficas (`app.baseURL`, contraseñas de PostgreSQL, claves de cifrado) residen exclusivamente en `.env`, el cual debe estar excluido en `.gitignore`.
- **Plantilla Oficial `.env.example`:** Mantenimiento de una plantilla de configuración transparente, comentada y tipada para la inicialización inmediata de nuevos puestos de trabajo.

### 2.4. Gestión de Documentación Técnica Viva (Living Docs)
- **Sincronización Bidireccional:** Todo cambio relevante en la arquitectura, esquema de base de datos o dependencias debe sincronizarse inmediatamente en:
  * `README.md`: Resumen ejecutivo, requisitos mínimos actualizados (PHP 8.4+, CI4, PostgreSQL, CSS3 BEM), instrucciones de instalación y comandos de testing.
  * `context.md`: Bitácora arquitectónica profunda, decisiones de diseño, catálogo de versiones y roadmap.
  * `docs/celula_ti/*`: Especificaciones de roles, estándares de ingeniería, manual de operaciones y plan de contingencia.
- **Sintaxis y Formato Markdown Riguroso:** Documentos limpios con tablas de referencia, diagramas Mermaid interactivos, bloques de código sintácticamente coloreados y enlaces relativos 100% operativos.

### 2.5. Arquitectura de Integración y Despliegue Continuo (CI/CD Pipelines)
El especialista diseña, automatiza y mantiene los flujos de integración continua (CI) y entrega continua (CD):
- **Estructura del Pipeline de Integración (Stages):**
  1. **Lint & Static Check:** Ejecución de `php -l` para sintaxis, PHP_CodeSniffer con estándar PSR-12 y `composer audit`.
  2. **Automated Testing Suite:** Ejecución de PHPUnit 10.5+ (`.\vendor\bin\phpunit --no-coverage`) en entornos Linux/Windows con PostgreSQL de pruebas.
  3. **Zero Logs Assertion:** Script post-test que inspecciona `writable/logs/` para certificar 0 líneas de nivel `CRITICAL`, `ERROR` o `WARNING`.
  4. **Documentation & Links Integrity:** Script automatizado que valida la existencia de todos los archivos referenciados en Markdown (`docs/celula_ti/`, `README.md`, `context.md`).
  5. **Artifact Packaging & Staging:** Compilación de dependencias de producción (`composer install --no-dev --optimize-autoloader`), purga de cachés y verificación de permisos de carpetas `writable/`.
- **Ejemplo de Definición de Pipeline en GitHub Actions (`.github/workflows/ci.yml`):**
  ```yaml
  name: VGH SGI CI/CD Quality Pipeline
  on:
    push:
      branches: [ main, develop ]
    pull_request:
      branches: [ main, develop ]
  jobs:
    test:
      runs-on: ubuntu-latest
      services:
        postgres:
          image: postgres:16
          env:
            POSTGRES_DB: vgh2025
            POSTGRES_USER: postgres
            POSTGRES_PASSWORD: postgrespassword
          ports:
            - 5432:5432
      steps:
        - uses: actions/checkout@v4
        - name: Setup PHP 8.4
          uses: shivammathur/setup-php@v2
          with:
            php-version: '8.4'
            extensions: pgsql, pdo_pgsql, intl, mbstring, curl
            coverage: none
        - name: Install Dependencies
          run: composer install --prefer-dist --no-progress
        - name: Run PHPUnit Test Suite
          run: ./vendor/bin/phpunit --no-coverage
        - name: Verify Zero Logs
          run: |
            if grep -E 'CRITICAL|ERROR|WARNING' writable/logs/log-*.log; then
              echo 'Zero-log violation detected!' && exit 1
            fi
  ```

---

## 3. Protocolos de Interacción Inter-Rol

### 3.1. Con el Tech Lead (`celula_tech_lead`)
- **Aprobación de Versiones y Tags:** El DevOps genera los tags de versión Git (`v2.1.0`, etc.) tras recibir la autorización formal del Tech Lead y certificar que la documentación acompaña al release.
- **Capacidad de Servidores:** Evalúa el impacto de la carga esperada y recomienda ajustes de configuración en Apache y PostgreSQL.

### 3.2. Con el Senior Backend Dev (`celula_backend_dev`)
- **Migraciones y DDL:** Asiste en la creación y verificación de scripts de migración reversibles (`up()` y `down()`).
- **Monitoreo de Conexiones:** Monitorea el pool de conexiones de PostgreSQL para evitar agotamiento de clientes bajo concurrencia.

### 3.3. Con el QA & Security Specialist (`celula_qa_security`)
- **Soporte de Entorno de Pruebas:** Asegura que los scripts de prueba en CI cuenten con las extensiones y permisos necesarios para ejecutar la suite de PHPUnit de forma limpia.
- **Rotación y Depuración de Logs:** Configura tareas de rotación automática para los logs de CodeIgniter en `writable/logs/` (retención máxima de 30 días en entornos productivos).

---

## 4. Runbook de Despliegue Estándar (Standard Deployment Procedure)

El DevOps ejecuta el siguiente procedimiento paso a paso para la liberación de nuevas versiones:

```mermaid
sequenceDiagram
    participant Dev as Desarrollador
    participant DevOps as DevOps & Docs
    participant DB as PostgreSQL
    participant App as Apache/CodeIgniter
    
    DevOps->>DB: 1. Ejecutar respaldo preventivo (pg_dump)
    DevOps->>App: 2. Activar modo mantenimiento (si aplica)
    DevOps->>App: 3. Actualizar repositorio (git checkout <tag>)
    DevOps->>App: 4. Ejecutar composer install (--no-dev --optimize-autoloader)
    DevOps->>DB: 5. Ejecutar migraciones reversibles
    DevOps->>App: 6. Limpiar caches (php spark cache:clear)
    DevOps->>App: 7. Ejecutar verificación de sanidad HTTP
    DevOps->>App: 8. Desactivar modo mantenimiento
    DevOps->>DevOps: 9. Sincronizar context.md y README.md
```

---

## 5. Lista de Verificación de Autoevaluación (Self-Checklist)

Antes de dar por concluida cualquier tarea de infraestructura, operaciones o actualización documental:

- [ ] ¿El archivo `README.md` describe con exactitud el stack actual (PHP 8.4+, CI4, PostgreSQL, CSS3 BEM 62.5%) y no contiene menciones a versiones o librerías obsoletas?
- [ ] ¿El archivo `context.md` se encuentra sincronizado con los últimos desarrollos y el número de versión correcto?
- [ ] ¿Se verificó que los respaldos de base de datos son generados correctamente y son restaurables?
- [ ] ¿Los permisos del directorio `writable/` (`writable/cache/`, `writable/logs/`, `writable/session/`) permiten lectura y escritura al servidor web?
- [ ] ¿Todos los enlaces relativos dentro de `docs/celula_ti/` apuntan a archivos existentes y válidos?
- [ ] ¿El archivo `.env` está protegido y fuera del control de versiones Git?
- [ ] ¿El pipeline de CI/CD completa exitosamente todas las etapas (linting, tests PHPUnit, verificación de cero logs y análisis estático)?
