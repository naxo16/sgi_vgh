# Original User Request

## Initial Request — 2026-10-18T06:33:16Z

un equipo de una celula de trabajo completa que documente y sean buenos seniors por su capacidad autonoma de desarrollar e ingenierizar software con buenas practicas y cumpliendo con cada sdlc seguro

Auditoría integral, refactorización, estabilización y aseguramiento de calidad del Sistema de Gestión Integral Vitivinícola (VGH SGI) en CodeIgniter 4, PHP 8.4 y PostgreSQL, garantizando 100% de operatividad en todos los módulos (Personal, Labores, Insumos, Sectores, Usuarios, Dashboard), cumplimiento de OWASP Top 10, suite de pruebas automatizadas y gobernanza documental del ciclo de vida (SDLC).

Working directory: C:\Apache64\Apache24\htdocs\vgh_sgi
Integrity mode: development

## Requirements

### R1. Estabilización y Corrección Funcional Backend (PHP 8.4 + CI4 + PostgreSQL)
Auditar y corregir todos los errores en tiempo de ejecución, discrepancias de esquema de base de datos (claves inexistentes como personal_id/id_personal, sector_id/id_sector, area_hectareas, stock_actual), funciones obsoletas (strftime), paso de nulos a number_format, y validaciones que rechazan caracteres válidos (acentos y números en nombres de sectores, insumos y trabajadores).

### R2. Aseguramiento de Calidad y Pruebas Automatizadas (QA & Verification)
Implementar y ejecutar una suite exhaustiva de pruebas unitarias y de integración con PHPUnit para todos los controladores, modelos y flujos críticos de negocio (creación, edición, listado, eliminación y cálculo de KPIs), asegurando cero errores y cero advertencias en writable/logs/.

### R3. Hardening de Seguridad OWASP Top 10 y Defensividad
Unificar y robustecer la validación de tokens anti-CSRF en todos los formularios y peticiones asíncronas AJAX, mantener cabeceras de seguridad estrictas (secureheaders), prevención estricta de XSS mediante escape nativo contextual (esc(), vghEscape()) y atomicidad transaccional con PostgreSQL en operaciones compuestas (Kardex de insumos en labores).

### R4. Gobernanza del SDLC, Arquitectura y Documentación Técnica
Formalizar la base de conocimientos viva de la Célula TI en docs/celula_ti/, detallando perfiles de roles seniors (Tech Lead, Backend Dev, Frontend Dev, QA Security, DevOps Doc), estándares de ingeniería, políticas de calidad y manuales de operación del sistema actualizados en context.md y README.md.

## Acceptance Criteria

### Integridad Operativa y Compatibilidad PHP 8.4
- [ ] Todas las rutas web y API (/menu, /personal, /labores, /sectores, /insumos, /usuarios) responden con código HTTP exitoso (200 OK) sin excepciones.
- [ ] No existen llamadas a funciones obsoletas ni avisos de deprecación en PHP 8.4 (eliminación total de strftime(), number_format(null) y tipos nulos implícitos).
- [ ] Los formularios de edición y creación permiten caracteres con tildes, ñ y combinaciones alfanuméricas comunes sin falsos rechazos de validación.
- [ ] Las operaciones compuestas de labores con descuento de insumos se ejecutan en transacciones atómicas de PostgreSQL con rollback ante fallos.

### Testing y Calidad
- [ ] La suite de pruebas de PHPUnit (.\vendor\bin\phpunit) se ejecuta y finaliza con 100% de éxito (0 failures, 0 errors).
- [ ] El archivo de log diario en writable/logs/ permanece libre de registros CRITICAL, ERROR y WARNING tras navegar y operar todos los módulos.

### Seguridad y Frontend Responsivo
- [ ] Todos los formularios POST/PUT/DELETE validan tokens CSRF correctamente sin rechazar peticiones legítimas.
- [ ] El sistema de diseño CSS BEM con Reset 62.5% mantiene responsividad perfecta en resoluciones móviles, tablet y desktop sin desbordamiento horizontal (scrollWidth <= clientWidth).
