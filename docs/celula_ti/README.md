# 🍇 Célula TI de Desarrollo — Viña Gran Hidalgo SGI
## Manifiesto, Roles Seniors, Estándares de Ingeniería y Base de Conocimiento Operativo

Este repositorio documental constituye la **base de conocimientos viva (Living SDLC Knowledge Base)** de la **Célula TI de Desarrollo** para el Sistema de Gestión Integral (**VGH SGI**). Define de manera formal la estructura organizativa, los perfiles de roles senior, los estándares de ingeniería, los manuales de operación y mantenimiento, los planes de contingencia y las políticas de calidad para el ecosistema tecnológico vitivinícola.

---

## 1. Misión de la Célula TI

Garantizar la disponibilidad continua, la seguridad de la información, la escalabilidad y la excelencia operativa de la plataforma tecnológica de **Viña Gran Hidalgo**. 

La célula opera bajo una disciplina de desarrollo autónoma, aplicando buenas prácticas de ingeniería de software, riguroso apego al Ciclo de Vida de Desarrollo de Software Seguro (SSDLC), cumplimiento de los estándares **OWASP Top 10**, tipado estricto en **PHP 8.4+**, persistencia relacional transaccional en **PostgreSQL 14+/16+**, y maquetación matemática fluida bajo **CSS3 BEM** con Reset 62.5%.

---

## 2. Mapa Integral de la Base de Conocimiento (`docs/celula_ti/`)

```text
docs/celula_ti/
├── README.md                                    # Manifiesto general y mapa de navegación (este archivo)
├── estandares_ingenieria.md                     # Estándares de código PSR-12, CI4, Git Flow, Commits y OWASP
├── manual_operaciones_mantenimiento.md          # Configuración Apache/Spark, PostgreSQL, crons y afinamiento
├── plan_recuperacion_desastres_rollback.md      # Plan DRP, escenarios de falla, rollbacks y matriz de SLA
├── politicas_calidad_sdlc.md                    # Fases SSDLC, Definition of Ready (DoR) y Definition of Done (DoD)
├── perfil_tech_lead.md                          # Ficha de resumen y enlace a rol Tech Lead
├── perfil_backend_dev.md                        # Ficha de resumen y enlace a rol Backend Developer
├── perfil_frontend_dev.md                       # Ficha de resumen y enlace a rol Frontend Developer
├── perfil_qa_security.md                        # Ficha de resumen y enlace a rol QA & Security
├── perfil_devops_doc.md                         # Ficha de resumen y enlace a rol DevOps & Docs
├── roles/                                       # Directorio de perfiles senior exhaustivos
│   ├── tech_lead_architect.md                   # Perfil Senior: Tech Lead & Software Architect
│   ├── senior_backend_dev.md                    # Perfil Senior: Backend Developer (PHP 8.4, CI4, PostgreSQL)
│   ├── senior_frontend_dev.md                   # Perfil Senior: Frontend Developer (CSS3 BEM 62.5%, Vanilla ES6+)
│   ├── qa_security_specialist.md                # Perfil Senior: QA & Security Specialist (OWASP, PHPUnit)
│   └── devops_documentation_specialist.md       # Perfil Senior: DevOps & Documentation Specialist (CI/CD, Runbooks)
└── scripts/
    └── sync_sequences.sql                       # Script SQL de reseteo de secuencias PostgreSQL post-restauración
```

---

## 3. Perfiles de Roles Seniors de la Célula

Cada miembro de la célula cuenta con un perfil de rol senior exhaustivo que detalla su misión, alcance técnico, herramientas, protocolos de interacción inter-rol, poderes de veto y checklists de autoevaluación:

| Rol Senior | Identificador | Responsabilidad Principal | Especificación Completa |
| :--- | :--- | :--- | :--- |
| **Tech Lead & Software Architect** | `celula_tech_lead` | Dirección técnica, arquitectura MVC, patrones de persistencia, gobernanza de calidad y poder de veto arquitectónico. | [Ver Perfil Completo](./roles/tech_lead_architect.md) |
| **Senior Backend Developer** | `celula_backend_dev` | Lógica de negocio, compatibilidad estricta con PHP 8.4+, Query Builder parametrizado y transaccionalidad ACID en Kardex. | [Ver Perfil Completo](./roles/senior_backend_dev.md) |
| **Senior Frontend Developer** | `celula_frontend_dev` | UI/UX vitivinícola, maquetación CSS3 BEM pura, Reset 62.5%, inmunidad a desbordamiento (`scrollWidth <= clientWidth`) y DOM seguro. | [Ver Perfil Completo](./roles/senior_frontend_dev.md) |
| **QA & Security Specialist** | `celula_qa_security` | Testing automatizado (PHPUnit), auditoría OWASP Top 10, monitoreo forense de logs (cero warnings) y veto de seguridad. | [Ver Perfil Completo](./roles/qa_security_specialist.md) |
| **DevOps & Documentation Specialist** | `celula_devops_doc` | Configuración Apache/Spark, administración de PostgreSQL (`pg_dump`/`pg_restore`), runbooks de despliegue y documentación viva. | [Ver Perfil Completo](./roles/devops_documentation_specialist.md) |

---

## 4. Manuales de Ingeniería y Operaciones

1. 📐 **[Estándares de Ingeniería (`estandares_ingenieria.md`)](./estandares_ingenieria.md):**
   - Directrices obligatorias de **PHP 8.4+**: erradicación de tipos anulables implícitos (`?tipo $param = null`), cast defensivo para `number_format()`, prohibición de `strftime()`.
   - Patrones MVC de CodeIgniter 4 y validación con expresiones regulares Unicode para caracteres en español (tildes, ñ, números).
   - Estándar CSS3 BEM con Reset 62.5% (`1rem = 10px`) y manipulación segura del DOM con `window.vghEscape()`.
   - Modelo de ramificación **Git Flow** y convención de mensajes **Conventional Commits**.
2. 🛠️ **[Manual de Operaciones y Mantenimiento (`manual_operaciones_mantenimiento.md`)](./manual_operaciones_mantenimiento.md):**
   - Configuración de Apache 2.4 Win64 (`mod_rewrite`, `mod_headers`, `mod_deflate`) y CLI Spark.
   - Rutinas de respaldo diario con `pg_dump` y restauración con `pg_restore`.
   - Automatización de tareas programadas (crons), purga de logs antiguos y vaciado de caché con `php spark cache:clear`.
   - Afinamiento de índices B-tree en PostgreSQL (`REINDEX`, `VACUUM ANALYZE`).
3. 🚨 **[Plan de Recuperación ante Desastres y Rollback (`plan_recuperacion_desastres_rollback.md`)](./plan_recuperacion_desastres_rollback.md):**
   - Escenarios de contingencia: regresión crítica de código, corrupción de base de datos, pérdida de datos y caída de servidor.
   - Procedimiento de rollback de código mediante Git tags y purga de caché.
   - Procedimiento de rollback de base de datos con snapshots binarios y [script de sincronización de secuencias (`scripts/sync_sequences.sql`)](./scripts/sync_sequences.sql).
   - Scripts SQL de validación de consistencia (cero registros huérfanos).
   - Matriz de SLA de incidentes (P1 a P4) y protocolo de comunicación de emergencia.
4. 📋 **[Políticas de Calidad y Ciclo de Vida SDLC (`politicas_calidad_sdlc.md`)](./politicas_calidad_sdlc.md):**
   - Fases del ciclo de vida seguro (SSDLC).
   - Criterios de entrada: **Definition of Ready (DoR)**.
   - Criterios de entrega y aceptación: **Definition of Done (DoD)**.
   - Matriz de revisión de código por pares (Code Review Guidelines).

---

## 5. Reglas de Oro Técnicas de la Célula (Ground Rules)

1. **Cero Advertencias en PHP 8.4:** Todo parámetro nullable debe declararse explícitamente; todo formateo de número debe validar nulos con `(float)($var ?? 0)`; cero uso de `strftime`.
2. **Defensa Rigurosa OWASP Top 10:** Validación de tokens anti-CSRF en todos los formularios y sincronización en peticiones AJAX; cabeceras `secureheaders` activas; escape contextual de variables en frontend (`esc()`, `vghEscape()`).
3. **Integridad Relacional en PostgreSQL:** Respeto estricto a las claves del esquema (`id_personal`, `id_sector`, `stock`, `unidad`, booleano nativo `is_active`); transacciones ACID en Kardex con verificación previa de stock.
4. **Matemática de Pantalla y Reset 62.5%:** Cero scroll horizontal (`scrollWidth <= clientWidth`) en cualquier dispositivo (375px a 1920px+); `1rem = 10px`; indexación de tipografía vitivinícola *Nicholas*.
5. **Testing Automatizado Obligatorio:** Todo cambio debe superar la suite de PHPUnit (`.\vendor\bin\phpunit --no-coverage`) con 100% de éxito y dejar el archivo de log en `writable/logs/` completamente libre de errores y advertencias.
