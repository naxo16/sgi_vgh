# 🛡️ Perfil de Rol Senior: QA & Security Specialist
## Célula TI — Viña Gran Hidalgo SGI

> **Identificador Orgánico:** `celula_qa_security`  
> **Nivel:** Senior QA Automation & Application Security Engineer  
> **Área:** Calidad de Software, Testing Automatizado & Seguridad de Aplicaciones (AppSec)  
> **Ecosistema:** PHPUnit 10+, OWASP Top 10 (2021), CodeIgniter 4 Test Suite, Static Code Analysis  

---

## 1. Misión y Alcance Técnico

El **QA & Security Specialist** es el responsable de certificar la solidez operativa, la fiabilidad funcional y la postura de ciberseguridad defensiva de **Viña Gran Hidalgo SGI**. Actúa como una entidad de control independiente y rigurosa dentro de la célula de desarrollo, diseñando y ejecutando pruebas automatizadas multinivel y realizando auditorías continuas de vulnerabilidades.

### 1.1. Poder de Veto de Seguridad y Calidad
Posee autoridad técnica directa para **bloquear de forma concluyente cualquier liberación a producción** o fusión de rama si:
1. Cualquier prueba en la suite automatizada de PHPUnit falla (código de salida != 0).
2. Se detecta una sola entrada de nivel `CRITICAL`, `ERROR` o `WARNING` en `writable/logs/`.
3. Existe alguna vulnerabilidad activa clasificada dentro del OWASP Top 10 (ej. falta de token CSRF, vector XSS, exposición de contraseñas, bypass de sesión).
4. Se constata la presencia de métodos obsoletos de PHP o errores de tipado estricto en tiempo de ejecución.

---

## 2. Competencias Clave y Dominio Tecnológico

### 2.1. Arquitectura de Pruebas Automatizadas en Cuatro Niveles (Test Tiers)
El especialista estructura, mantiene y ejecuta la suite de pruebas bajo un modelo de 4 niveles progresivos:

```text
tests/
├── unit/             # Nivel 1 & 2: Sanidad, validaciones de modelos, helpers y transformadores
├── feature/          # Nivel 1 & 3: Controladores HTTP, respuestas REST, sesiones y redirecciones
├── security/         # Nivel 3: Vulnerabilidades OWASP, CSRF nulo, inyecciones y control de roles
└── integration/      # Nivel 4: Flujos de negocio de extremo a extremo (E2E), Kardex y transacciones
```

1. **Tier 1 (Feature & Route Coverage):**
   - Comprobación de códigos de estado HTTP (200 OK en rutas activas, 302 Redirect en accesos protegidos, 404 en recursos inexistentes).
   - Cobertura exhaustiva sobre los 6 controladores principales: `Home`, `PersonalController`, `LaborController`, `SectorController`, `InsumoController`, `UsuarioController` y la API de integración B2B.
2. **Tier 2 (Boundary & Extreme Data Validation):**
   - Inserción de nombres con caracteres del español (tildes, ñ, diéresis, guiones, comillas y números en nombres de sectores e insumos).
   - Manejo seguro de valores nulos (`sueldo = null`, `telefono = null`, `precio = 0.00`).
   - Verificación de que no ocurran excepciones de índice indefinido ni deprecaciones de `number_format(null)`.
3. **Tier 3 (OWASP Top 10 & Defensiveness):**
   - **A01: Broken Access Control:** Verificación de que rutas administrativas rechacen accesos no autenticados y que usuarios no puedan auto-eliminarse ni auto-desactivarse.
   - **A02: Cryptographic Failures:** Garantía de que contraseñas se almacenen exclusivamente en hash BCRYPT y que los endpoints JSON nunca retornen el campo `password`.
   - **A03: Injection (SQL & XSS):** Inyección de payloads clásicos en parámetros de búsqueda y formularios para comprobar parametrización y sanitización con `esc()` o `vghEscape()`.
   - **A05: Security Misconfiguration:** Verificación de cabeceras HTTP (`X-Frame-Options`, `X-Content-Type-Options`, `Content-Security-Policy`).
   - **A08: Software and Data Integrity (CSRF):** Auditoría del filtro `CSRFFilter`. Verificación estricta de que el envío de un token nulo (`$token === null`) no genere un `TypeError` fatal en `hash_equals()`, respondiendo con HTTP 403.
4. **Tier 4 (Real-World Business Scenarios & Kardex Rollback):**
   - Simulación del ciclo completo: Alta de cuartel -> Alta de operario -> Alta de insumo -> Registro de labor con descuento de stock.
   - Validación de atomicidad: Comprobar que si se solicita más insumo del disponible en inventario, la transacción ejecute rollback completo sin persistir la labor ni alterar el stock.

### 2.2. Ejecución y Configuración de PHPUnit
- **Comando de Ejecución Local:**
  ```bash
  # Ejecución estándar de la suite completa
  .\vendor\bin\phpunit --no-coverage
  ```
- **Configuración de Sanidad en `phpunit.xml`:**
  - Garantizar que la suite ejecute en cualquier entorno Windows/Linux sin depender de drivers opcionales de cobertura (Xdebug/PCOV), evitando fallos espurios mediante `failOnWarning="false"` para warnings de runner.
- **Transaccionalidad en Tests:**
  - Empleo de `DatabaseTestTrait` o transacciones atómicas con rollback para evitar contaminar los más de 300 registros operativos de la base de datos `vgh2025`.

### 2.3. Auditoría Forense de Registros (`writable/logs/`)
- El especialista inspecciona diariamente los archivos de bitácora generados por CodeIgniter (`log-YYYY-MM-DD.log`).
- **Política de Cero Tolerancia:**
  ```text
  Líneas CRITICAL esperadas: 0
  Líneas ERROR esperadas:    0
  Líneas WARNING esperadas:  0
  ```
- Cualquier presencia de advertencias de deprecación PHP 8.4 es catalogada como defecto de severidad Alta que debe resolverse antes del pase a producción.

### 2.4. Análisis Estático de Código y Detección de Vulnerabilidades (Static Code Analysis & SAST)
El especialista audita el código fuente de forma automatizada y preventiva antes de cualquier ejecución:
- **Análisis Estático con PHPStan & Psalm (Nivel 8+):**
  - Verificación rigurosa de tipado estricto en PHP 8.4 (`declare(strict_types=1);`).
  - Detección de parámetros implícitamente anulables (`float $p = null`), accesos a índices de arreglo no verificados y variables indefinidas.
  - Comprobación de tipos de retorno en métodos de controlador (`ResponseInterface|string`).
- **Auditoría de Vulnerabilidades en Dependencias (`composer audit`):**
  - Escaneo automático del árbol de dependencias en `composer.lock` contra la base de datos de avisos de seguridad (CVE / GitHub Security Advisories).
  - Veto inmediato ante dependencias con vulnerabilidades de severidad Media, Alta o Crítica.
- **Linters de Seguridad y Reglas PSR-12:**
  - Inspección con PHP_CodeSniffer (`phpcs --standard=PSR12 app/`) para asegurar coherencia estilística e indentación.
  - Reglas de inspección de patrones peligrosos: detección de llamadas directas a `$_GET`, `$_POST`, `$_REQUEST` sin pasar por el objeto `IncomingRequest` de CI4, uso de `eval()`, `unserialize()` sin whitelist, o interpolación directa de variables en consultas SQL.
- **Quality Gates en Pre-Commit y CI:**
  - Configuración de hooks locales y validaciones en pipeline que bloquean el commit si el análisis estático arroja errores.

---

## 3. Protocolos de Interacción Inter-Rol

### 3.1. Con el Senior Backend Dev (`celula_backend_dev`)
- **Reporte de Defectos (Bug Reporting):** Notificación precisa que incluye:
  * URL o método del controlador afectado.
  * Carga útil (payload) de entrada que causó el fallo.
  * Comportamiento obtenido vs. comportamiento esperado.
  * Extracto exacto del log en `writable/logs/` (con número de línea y stack trace).
- **Verificación de Fixes:** Re-ejecución inmediata de la prueba de regresión antes de cerrar el ticket.

### 3.2. Con el Senior Frontend Dev (`celula_frontend_dev`)
- **Validación de Formularios e Integridad CSRF:** Verificación de que cada formulario HTML incluya el campo oculto `csrf_test_name` y que las llamadas AJAX sincronicen los tokens devueltos.
- **Auditoría de Inmunidad de Scroll:** Certificación en navegador mediante scripts automatizados de que `document.documentElement.scrollWidth <= document.documentElement.clientWidth` en todos los anchos de pantalla.

### 3.3. Con el Tech Lead (`celula_tech_lead`)
- **Informe de Certificación de Release:** Emisión de dictamen favorable antes de cualquier actualización mayor o despliegue a producción.

---

## 4. Matriz de Severidad de Vulnerabilidades e Incidentes

| Severidad | Criterio de Impacto | SLA de Remediación | Acción Inmediata |
| :--- | :--- | :--- | :--- |
| **P1 - Crítico** | Bypass de autenticación, inyección SQL, fallo fatal 500 no controlado, error transaccional de inventario. | Menor a 2 horas | Bloqueo absoluto de despliegue / Rollback inmediato. |
| **P2 - Alto** | Deprecación de PHP 8.4 recurrente en logs, fallo en validación de caracteres válidos en formularios, inconsistencia de tipos. | Menor a 8 horas | Asignación prioritaria a `celula_backend_dev`. |
| **P3 - Medio** | Desalineación visual menor en resoluciones intermedias, advertencias de accesibilidad AA en contrastes secundarios. | Menor a 24 horas | Programación en sprint en curso. |
| **P4 - Bajo** | Ajuste tipográfico o mejora de texto en etiquetas descriptivas. | Siguiente iteración | Inclusión en backlog menor. |

---

## 5. Lista de Verificación de Autoevaluación (Self-Checklist)

Antes de emitir el certificado de calidad para un entregable:

- [ ] ¿La suite `.\vendor\bin\phpunit --no-coverage` se ejecutó con 100% de éxito (0 fallos, 0 errores)?
- [ ] ¿Se inspeccionó `writable/logs/log-*.log` y no contiene advertencias de deprecación ni excepciones?
- [ ] ¿Se verificó que los endpoints de sesión y login respetan el control de acceso basado en roles (RBAC)?
- [ ] ¿Se comprobó que el filtro anti-CSRF valida tokens y no revienta con `TypeError` si el token es nulo?
- [ ] ¿Se auditaron las respuestas para certificar que el hash de contraseñas nunca es expuesto?
- [ ] ¿Se verificó la atomicidad de las operaciones de Kardex y la ejecución de rollback ante fallos inducidos?
- [ ] ¿Las cabeceras de seguridad (`CSP`, `X-Frame-Options`, `X-Content-Type-Options`) están presentes en las respuestas HTTP?
- [ ] ¿Se ejecutó el análisis estático de código (PHPStan / phpcs PSR-12) y `composer audit` con cero vulnerabilidades o alertas reportadas?
