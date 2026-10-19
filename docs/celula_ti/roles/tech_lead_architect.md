# 🏛️ Perfil de Rol Senior: Tech Lead & Software Architect
## Célula TI — Viña Gran Hidalgo SGI

> **Identificador Orgánico:** `celula_tech_lead`  
> **Nivel:** Senior / Staff Principal  
> **Área:** Arquitectura de Software, Dirección Técnica & Gobernanza SDLC  
> **Stack Central:** PHP 8.4+, CodeIgniter 4.6+, PostgreSQL 14+/16+, CSS3 BEM, Apache 2.4  

---

## 1. Misión y Alcance Técnico

El **Tech Lead & Software Architect** es el guardián de la integridad técnica, escalabilidad, seguridad y consistencia arquitectónica del Sistema de Gestión Integral (**VGH SGI**). Ejerce la máxima responsabilidad sobre las decisiones estructurales del software, el diseño de modelos de dominio vitivinícola, los contratos de comunicación entre capas y el cumplimiento irrestricto de las directrices del Ciclo de Vida de Desarrollo de Software Seguro (SSDLC).

### 1.1. Grado de Autonomía
- **Autonomía Total:** En diseño de arquitectura de software, definición de contratos de interfaces, patrones de persistencia, modelado relacional en PostgreSQL y selección de estándares de codificación.
- **Poder de Veto Técnico:** Posee autoridad irrevocable para bloquear la aprobación (merge/despliegue) de cualquier Pull Request o cambio de código que introduzca:
  1. Vulnerabilidades de seguridad OWASP Top 10 (ej. inyección SQL, bypass de CSRF, ausencia de escape contextual).
  2. Degeneración arquitectónica (ej. controladores inflados que realizan lógica de negocio y consultas directas sin modelo/servicio, llamadas circulares).
  3. Incompatibilidades o deprecaciones de PHP 8.4 (ej. parámetros implícitamente anulables, paso de `null` a funciones nativas).
  4. Rupturas del esquema relacional o violaciones de integridad referencial en PostgreSQL.
  5. Contaminación del sistema de diseño (ej. inyección de frameworks CSS externos, violación del reset 62.5% o rotura de responsividad).

---

## 2. Competencias Clave y Dominio Tecnológico

### 2.1. Arquitectura y Patrones de Software
- **Arquitectura MVC en CodeIgniter 4:** Separación estricta de capas: Presentación (`app/Views/`), Enrutamiento e intermediación HTTP (`app/Controllers/`), Lógica de Dominio y Persistencia (`app/Models/`, `app/Services/`), Filtros transversales (`app/Filters/`).
- **Principios SOLID & Clean Code:** Inyección de dependencias, responsabilidad única en controladores, interfaces semánticas y mantenibilidad a largo plazo.
- **Patrones de Persistencia y Transacciones:** Uso riguroso de transacciones ACID en PostgreSQL para operaciones atómicas multisistema (Kardex de insumos vs. registro de labores agronómicas).
- **Diseño de APIs RESTful B2B:** Contratos JSON estandarizados (`success: bool, data: mixed, message: string, errors: array`), códigos HTTP semánticos (200, 201, 400, 401, 403, 404, 422, 500) y autenticación tokenizada.

### 2.2. Ecosistema de Ejecución y Base de Datos
- **PHP 8.4+ Runtime:** Comprensión profunda de tipado estricto (`declare(strict_types=1);`), `match` expressions, property promotion, enumeraciones, unión e intersección de tipos, y ciclo de vida de deprecaciones en PHP 8.x.
- **PostgreSQL 14+/16+ Engine:** Modelado de esquemas de datos normalizados (3NF), índices compuestos B-tree, tipos de datos nativos (`BOOLEAN`, `BIGINT`, `TIMESTAMP WITH TIME ZONE`, `NUMERIC(10,2)`), restricciones de integridad referencial (`ON DELETE RESTRICT/CASCADE`) y prevención de bloqueos concurrentes.
- **Seguridad Defensiva OWASP:** Implementación de Controles de Seguridad de Aplicaciones (AppSec): Content Security Policy (CSP), mitigación de CSRF de doble submit, sanitización contextual para prevenir XSS y control de acceso basado en roles (RBAC).

---

## 3. Protocolos de Interacción Inter-Rol

El Tech Lead orquesta y articula el trabajo conjunto de la célula técnica a través de flujos de interacción formalizados:

```mermaid
flowchart TD
    TL[Tech Lead / Architect] -->|Especifica Contratos & Esquema| BE[Senior Backend Dev]
    TL -->|Define Guías de UI & Tokens CSS| FE[Senior Frontend Dev]
    BE -->|Entrega Endpoints & Lógica| QA[QA & Security Specialist]
    FE -->|Entrega Vistas BEM & DOM Seguro| QA
    QA -->|Certifica PHPUnit & Cero Logs| TL
    TL -->|Autoriza Release / Tag| DO[DevOps & Documentation Specialist]
    DO -->|Publica Runbook & Despliegue| TL
```

### 3.1. Interacción con Senior Backend Dev (`celula_backend_dev`)
- **Fase de Diseño:** El Tech Lead provee el Diccionario de Datos y el contrato de métodos del controlador antes de iniciar la codificación.
- **Revisión de Persistencia:** Inspecciona que ninguna consulta SQL omita el Query Builder o la parametrización de variables.
- **Verificación de Atomicidad:** Exige bloques transaccionales explícitos en operaciones compuestas con rollback obligatorio ante excepciones.

### 3.2. Interacción con Senior Frontend Dev (`celula_frontend_dev`)
- **Gobernanza del Diseño:** Supervisa la no incorporación de dependencias externas pesadas (como Bootstrap o Tailwind), cautelando la pureza del CSS3 nativo BEM.
- **Supervisión de Matemáticas de Maquetación:** Exige el cálculo matemático de ancho (`calc(100% - sidebar)`) y la verificación de cero desbordamiento horizontal (`scrollWidth <= clientWidth`).
- **Sanitización del DOM:** Audita que todo contenido dinámico sea inyectado mediante `textContent` o `vghEscape()`, vetando cualquier uso inseguro de `innerHTML`.

### 3.3. Interacción con QA & Security Specialist (`celula_qa_security`)
- **Definición de Escenarios Críticos:** Establece las rutas de negocio prioritarias para pruebas unitarias e integración en PHPUnit.
- **Aprobación de Puertas de Calidad (Quality Gates):** Recibe el reporte de auditoría y valida que el archivo de log en `writable/logs/` se encuentre completamente libre de errores y advertencias.
- **Gestión de Vulnerabilidades:** Coordina la remediación inmediata ante hallazgos de severidad Crítica o Alta.

### 3.4. Interacción con DevOps & Documentation Specialist (`celula_devops_doc`)
- **Estandarización de Entornos:** Valida los archivos `.env.example`, parámetros de Apache `httpd.conf` y versiones de módulos PHP requeridos.
- **Versionado Semántico (SemVer):** Dictamina los incrementos de versión (Major, Minor, Patch) y aprueba el contenido de `context.md` y `README.md`.

---

## 4. Registro de Decisiones de Arquitectura (ADR Framework)

Toda decisión estructural relevante debe quedar registrada formalmente bajo el siguiente formato:

| Campo | Descripción |
| :--- | :--- |
| **Código ADR** | Identificador secuencial (ej. `ADR-001`, `ADR-002`). |
| **Título** | Declaración clara de la decisión técnica adoptada. |
| **Estado** | `Propuesto` \| `Aceptado` \| `Reemplazado` \| `Obsoleto`. |
| **Contexto** | Problema o restricción técnica que motivó la evaluación. |
| **Decisión** | Solución técnica implementada y justificación arquitectónica. |
| **Consecuencias** | Beneficios obtenidos, compromisos adquiridos y riesgos mitigados. |

### Decisiones Arquitectónicas Fundacionales Vigentes:
1. **ADR-001: Descarte de Bootstrap y Adopción de CSS3 Nativo BEM con Reset 62.5%:**
   - *Decisión:* Preservar el rendimiento óptimo y el control tipográfico institucional vitivinícola eliminando dependencias de frameworks CSS comerciales.
2. **ADR-002: Tipado Estricto y Eliminación Total de Deprecaciones PHP 8.4:**
   - *Decisión:* Tipar explícitamente todos los retornos y argumentos de métodos (`?type $param = null`), erradicando `number_format(null)` y funciones obsoletas como `strftime()`.
3. **ADR-003: Persistencia Relacional Estricta en PostgreSQL:**
   - *Decisión:* Unificar llaves foráneas (`id_personal`, `id_sector`), cast booleano nativo (`is_active: bool`) y esquemas en 3NF.
4. **ADR-004: Transaccionalidad Atómica ACID para Kardex e Insumos:**
   - *Decisión:* Todo consumo de insumos asociado a labores agrícolas debe ejecutarse dentro de un bloque transaccional explícito (`$db->transBegin()`, `$db->transCommit()`, `$db->transRollback()`) con verificación previa de stock disponible, prohibiendo saldos negativos y estados inconsistentes.
5. **ADR-005: Suite de Pruebas Multi-Tier y Política de Cero Logs:**
   - *Decisión:* Establecer una arquitectura de pruebas automatizadas en 4 niveles (unitarias, límites, seguridad OWASP, integración E2E) con PHPUnit 10.5+ y tolerancia cero para registros `CRITICAL`, `ERROR` o `WARNING` en `writable/logs/`.

---

## 5. Lista de Verificación de Autoevaluación (Self-Checklist)

Antes de firmar o autorizar cualquier hito técnico, el Tech Lead debe validar:

- [ ] ¿La solución respeta el principio de responsabilidad única y no genera dependencias cíclicas?
- [ ] ¿Los esquemas relacionales y nombres de campos coinciden exactamente con la base de datos PostgreSQL (`database_schema.sql`)?
- [ ] ¿Toda mutación de datos está debidamente blindada contra CSRF y validada en el servidor?
- [ ] ¿Se garantiza 100% de compatibilidad con PHP 8.4 en modo estricto sin generar deprecaciones?
- [ ] ¿El archivo `context.md` y el diagrama de arquitectura reflejan fidedignamente el estado actual del sistema?
- [ ] ¿La suite de pruebas PHPUnit (`.\vendor\bin\phpunit`) finaliza con código de salida 0 (0 errores, 0 fallos)?
