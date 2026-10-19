# 📋 Políticas de Calidad y Ciclo de Vida del Software (SDLC)
## Célula TI — Viña Gran Hidalgo SGI

> **Documento:** `politicas_calidad_sdlc.md`  
> **Área:** Aseguramiento de Calidad, Gobernanza del Ciclo de Vida & Ciberseguridad  
> **Versión:** 2.1.0  
> **Fecha:** Octubre 2026  
> **Estándares:** SSDLC, OWASP Top 10, PSR-12, SemVer, PHPUnit  

---

## 1. Manifiesto de Calidad del Software

La Célula TI de **Viña Gran Hidalgo SGI** concibe la calidad no como una etapa posterior de pruebas, sino como una disciplina transversal inherente a cada fase del Ciclo de Vida del Desarrollo de Software (SDLC). Todo componente técnico debe nacer con tipado estricto, persistencia atómica, defensividad ante datos inesperados y documentación viva.

---

## 2. Fases del Ciclo de Vida del Software Seguro (SSDLC)

```mermaid
flowchart LR
    A[1. Requerimientos & DoR] --> B[2. Arquitectura & Modelado]
    B --> C[3. Implementación & PSR-12]
    C --> D[4. QA & Auditoría OWASP]
    D --> E[5. PHPUnit & Cero Logs]
    E --> F[6. Documentación & DoD]
```

### Fase 1: Requerimientos, Análisis Agronómico y Definition of Ready (DoR)
- Especificación clara del módulo de negocio (Personal, Labores, Sectores, Insumos, Usuarios o Dashboard).
- Identificación de las entidades de datos relacionales, tipos en PostgreSQL e integridad referencial requerida.
- Evaluación de impacto en seguridad: controles RBAC aplicables, exposición de datos sensibles y necesidades de auditoría.

#### Definition of Ready (DoR) — Criterios de Entrada:
Una tarea solo puede iniciar su desarrollo cuando cumple:
- [ ] Historia de usuario o especificación técnica redactada con criterios de aceptación unívocos.
- [ ] Modelo de datos validado contra el esquema de PostgreSQL (`database_schema.sql`).
- [ ] Contrato de endpoints (GET/POST/PUT/DELETE, parámetros y estructura JSON) acordado entre Tech Lead, Backend y Frontend.
- [ ] Identificación de vectores de seguridad (tokens CSRF, validación de permisos por rol).

### Fase 2: Diseño de Solución y Arquitectura
- Modelado formal de tablas o modificaciones de esquema con migraciones reversibles.
- Definición de reglas de validación Unicode permisivas para caracteres del español.
- Maquetación visual bajo metodología CSS3 BEM y Reset 62.5% (`1rem = 10px`).

### Fase 3: Construcción e Ingeniería Defensiva
- Cumplimiento de **PSR-12** y modo estricto en PHP 8.4 (`declare(strict_types=1);`).
- Prohibición de funciones obsoletas (`strftime`) y tipado nulo implícito (`?float $var = null`).
- Parametrización estricta de consultas SQL para erradicar cualquier vector de SQL Injection.
- Manejo transaccional atómico en operaciones de negocio dependientes (Kardex de insumos vs. cuaderno de campo).
- Escape contextual de variables en vistas (`esc()` y `window.vghEscape()`).

### Fase 4: Aseguramiento de Calidad (QA) y Ciberseguridad
- Auditoría contra el catálogo de vulnerabilidades **OWASP Top 10**.
- Verificación de inmunidad al desbordamiento horizontal (`scrollWidth <= clientWidth`).
- Pruebas de casos límite: acentos, ñ, números en cadenas, valores nulos, sueldos cero y concurrencia.

### Fase 5: Pruebas Automatizadas y Verificación de Logs
- Ejecución limpia de la suite de pruebas automatizadas:
  ```powershell
  .\vendor\bin\phpunit --no-coverage
  ```
- **Política de Cero Logs:** El archivo `writable/logs/log-YYYY-MM-DD.log` debe permanecer 100% libre de advertencias (`WARNING`), errores (`ERROR`) o fallos críticos (`CRITICAL`).

### Fase 6: Documentación y Despliegue
- Sincronización inmediata de `README.md` y `context.md`.
- Verificación de enlaces y referencias técnicas en `docs/celula_ti/`.
- Registro de versión semántica (SemVer) y generación de tag Git.

---

## 3. Matriz de Revisión de Código por Pares (Code Review Guidelines)

Todo Pull Request o entrega de código debe ser revisado según la siguiente matriz de roles:

| Componente Modificado | Revisor Primario Obligatorio | Revisor Secundario | Criterio de Bloqueo Inmediato |
| :--- | :--- | :--- | :--- |
| **Controladores y Rutas** | `celula_tech_lead` | `celula_qa_security` | Falta de filtro CSRF, retorno de tipos no controlados, bypass de autenticación. |
| **Modelos y Persistencia** | `celula_backend_dev` | `celula_tech_lead` | Concatenación SQL cruda, transacciones sin rollback, acceso a columnas inexistentes. |
| **Vistas y Estilos CSS** | `celula_frontend_dev` | `celula_qa_security` | Desbordamiento horizontal (`scrollWidth > clientWidth`), inyección de frameworks externos, `innerHTML` no escapado. |
| **Filtros de Seguridad** | `celula_qa_security` | `celula_tech_lead` | Error fatal ante token nulo en `hash_equals()`, omisión de cabeceras de seguridad. |
| **Documentación y Config** | `celula_devops_doc` | `celula_tech_lead` | Discrepancias factuales en `README.md` o exposición de credenciales privadas. |

---

## 4. Definition of Done (DoD) — Criterios de Aceptación Definitiva

Una tarea, módulo o corrección de incidencia solo se considera **COMPLETADA (DONE)** si satisface el 100% de la siguiente lista de verificación:

### 4.1. Calidad de Código y Compatibilidad PHP 8.4
- [ ] No existen llamadas a funciones discontinuadas (`strftime`, etc.).
- [ ] Ningún parámetro nullable omite el modificador explícito `?tipo`.
- [ ] Toda función de formateo numérico (`number_format`) cuenta con cast defensivo `(float)($var ?? 0)`.
- [ ] No existen accesos ciegos a índices de arreglos asociativos sin coalesce (`??`).
- [ ] El código sigue las pautas de estilo PSR-12.

### 4.2. Seguridad OWASP Top 10
- [ ] Todos los formularios mutantes (POST/PUT/DELETE) incluyen `<?= csrf_field() ?>`.
- [ ] Las solicitudes AJAX capturan y refrescan el token CSRF para evitar fallos 403 secuenciales.
- [ ] Las consultas de persistencia emplean Query Builder o parámetros binded (cero SQLi).
- [ ] El renderizado dinámico en frontend utiliza `textContent` o `window.vghEscape()`.
- [ ] El filtro `secureheaders` está activo y despacha cabeceras CSP, X-Frame-Options y X-Content-Type-Options.
- [ ] Los endpoints de autenticación y usuarios jamás retornan contraseñas ni sus hashes BCRYPT.

### 4.3. Base de Datos e Integridad Transaccional
- [ ] Todos los nombres de tablas y columnas coinciden estrictamente con `database_schema.sql` (`id_personal`, `id_sector`, `stock`, `unidad`, `is_active`).
- [ ] Las operaciones complejas (Kardex agrícola) se ejecutan dentro de transacciones ACID (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`).
- [ ] Los campos booleanos de PostgreSQL reciben valores compatibles (`true`/`false`).

### 4.4. Frontend Responsivo y Estilos
- [ ] El Reset CSS 62.5% se respeta en todas las hojas de estilo (`1rem = 10px`).
- [ ] Se verifica que `scrollWidth <= clientWidth` en resoluciones móvil (375px), tablet (768px) y desktop (1024px, 1920px).
- [ ] La tipografía vitivinícola institucional *Nicholas* se encuentra indexada con fallbacks nobles.
- [ ] Todas las tablas de datos cuentan con paginación uniforme a 50 registros por página.

### 4.5. Testing Automatizado y Salud de Bitácoras
- [ ] La suite de pruebas `.\vendor\bin\phpunit --no-coverage` se ejecuta con **código de salida 0 (100% éxito, 0 errores, 0 fallos)**.
- [ ] El archivo de log en `writable/logs/` correspondiente al día de la prueba contiene **cero líneas de nivel CRITICAL, ERROR o WARNING**.

### 4.6. Documentación Viva y Versionado
- [ ] `README.md` refleja el stack tecnológico real (PHP 8.4+, CI4, PostgreSQL, CSS3 BEM) e instrucciones precisas de testing.
- [ ] `context.md` se encuentra actualizado con el número de versión vigente y notas arquitectónicas de los cambios.
- [ ] La base de conocimientos en `docs/celula_ti/` se encuentra cross-referenciada y con enlaces 100% funcionales.
