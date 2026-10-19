# 📐 Estándares de Ingeniería y Guía de Arquitectura de Software
## Célula TI — Viña Gran Hidalgo SGI

> **Documento:** `estandares_ingenieria.md`  
> **Área:** Gobernanza de Software, Estándares de Código y Buenas Prácticas  
> **Versión:** 2.1.0  
> **Fecha:** Octubre 2026  
> **Público Objetivo:** Desarrolladores Backend, Frontend, QA, DevOps y Agentes de Software  

---

## 1. Propósito y Alcance

Este documento constituye el **manual normativo de ingeniería de software** para el desarrollo, evolución y mantenimiento del Sistema de Gestión Integral (**VGH SGI**). Define de manera taxativa las convenciones de codificación, los patrones arquitectónicos en CodeIgniter 4, las restricciones de tipado en PHP 8.4+, las directrices de frontend CSS3 BEM y Vanilla JS, el flujo de ramificación Git Flow, la convención de commits y las defensas de ciberseguridad aplicadas al dominio vitivinícola.

---

## 2. Estándares Backend: PHP 8.4+ y PSR-12

Todo código backend debe adherirse rigurosamente a las recomendaciones **PSR-12** (Extended Coding Style) y a los requisitos de ejecución de **PHP 8.4+**.

### 2.1. Declaración de Tipos Estrictos
En todos los archivos de servicios, controladores, modelos y librerías auxiliares se debe declarar la directiva de tipado estricto al inicio:
```php
<?php

declare(strict_types=1);

namespace App\Controllers;
```

### 2.2. Tipado Explícito en Argumentos y Retornos
- Todos los métodos y funciones deben declarar el tipo de datos de cada parámetro y su tipo de retorno.
- Si un método puede retornar múltiples tipos o instancias de redirección, se deben utilizar tipos de unión explícitos:
```php
// Correcto: Tipado explícito y unión de retornos
public function menu(): \CodeIgniter\HTTP\RedirectResponse|string
{
    if (!session()->get('usuario_logueado')) {
        return redirect()->to('/');
    }

    $data = $this->cargarMetricasDashboard();
    return view('menu', $data);
}
```

### 2.3. Erradicación de Parámetros Implícitamente Anulables (PHP 8.4)
En PHP 8.4, marcar un parámetro con valor por defecto `null` sin declararlo explícitamente nullable arroja una advertencia `E_DEPRECATED`:
```php
// ❌ PROHIBIDO (Deprecado en PHP 8.4):
public function registrarInsumo(float $cantidad = null)

// ✅ CORRECTO:
public function registrarInsumo(?float $cantidad = null): bool
```

### 2.4. Cast Defensivo para Formateo Numérico
Bajo PHP 8.4, pasar `null` a `number_format()` genera una advertencia `[DEPRECATED] Passing null to parameter #1 ($num) of type float is deprecated`.
- **Regla Estándar de la Célula:** Todo valor monetario, de superficie o de existencia debe someterse a coalescencia defensiva y cast `(float)` previo al formateo:
```php
// ✅ CORRECTO en vistas y controladores:
$sueldoFormateado = '$ ' . number_format((float)($persona['sueldo'] ?? 0), 0, ',', '.');
$precioFormateado = '$ ' . number_format((float)($insumo['precio_unitario'] ?? 0), 2, ',', '.');
$stockFormateado  = number_format((float)($insumo['stock'] ?? 0), 2, ',', '.');
```

### 2.5. Erradicación de Funciones Obsoletas (`strftime`)
La función nativa `strftime()` se encuentra discontinuada en PHP 8.1+ y genera alertas críticas de deprecación.
- **Solución Estándar:** Usar `date()`, `IntlDateFormatter` o un array de mapeo en español:
```php
// ✅ Formateo de días y meses en español:
$diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
$diaTexto = $diasSemana[(int)date('w', strtotime($labor['fecha_labor']))];
```

### 2.6. Acceso Seguro a Índices de Arrays
Prohibido acceder directamente a claves asociativas sin verificar su existencia previa:
```php
// ❌ PROHIBIDO:
$sectorId = $labor['sector_id']; // Provoca ErrorException si no existe

// ✅ CORRECTO:
$sectorId = (int)($labor['id_sector'] ?? $labor['sector_id'] ?? 0);
```

---

## 3. Patrones de Diseño y Buenas Prácticas en CodeIgniter 4

### 3.1. Arquitectura de Capas y Controladores Delgados (Thin Controllers)
1. **Controladores (`app/Controllers/`):**
   - Su única responsabilidad es recibir la solicitud HTTP, validar la entrada del usuario, invocar el modelo/servicio correspondiente y retornar una respuesta (Vista o JSON).
   - Prohibido escribir sentencias SQL directas o cálculos matemáticos complejos de negocio dentro de los controladores.
2. **Modelos (`app/Models/`):**
   - Representan tablas de la base de datos PostgreSQL.
   - Deben definir `$table`, `$primaryKey`, `$allowedFields`, `$useTimestamps` y `$validationRules`.
3. **Servicios de Dominio (`app/Services/` o Métodos Transaccionales de Modelo):**
   - Encapsulan la lógica de negocio multi-entidad (como el cálculo de nómina o el Kardex agrícola).

### 3.2. Reglas de Validación Unicode Permisivas
Las reglas predeterminadas `alpha_space` de CodeIgniter 4 rechazan indebidamente nombres válidos en español con tildes, la letra ñ, apóstrofes y números (ej. "Cuartel N° 4 - Añada 2024", "Fertilizante NPK 20-20-20", "María José O'Higgins").
- **Estándar de Validación:** Utilizar expresiones regulares Unicode UTF-8 (`/u` flag) y clases de caracteres `\p{L}` (cualquier letra de cualquier idioma) y `\p{N}` (números):
```php
protected $validationRules = [
    'nombre_completo' => 'required|min_length[3]|max_length[150]|regex_match[/^[\p{L}\s\.\'\-]+$/u]',
    'nombre_sector'   => 'required|min_length[3]|max_length[100]|regex_match[/^[\p{L}\p{N}\s\.\'\-\/\%\#]+$/u]',
    'nombre_insumo'   => 'required|min_length[2]|max_length[100]|regex_match[/^[\p{L}\p{N}\s\.\'\-\/\%\#]+$/u]',
];
```

### 3.3. Parametrización Absoluta y Cero SQL Injection
Queda estrictamente prohibida la concatenación manual de variables en sentencias SQL.
```php
// ❌ VULNERABLE A SQL INJECTION:
$db->query("SELECT * FROM personal WHERE rut = '" . $rut . "'");

// ✅ CORRECTO (Query Builder o Bindings):
$personal = $personalModel->where('rut', $rut)->first();
// o con bind seguro:
$db->query("SELECT * FROM personal WHERE rut = ?", [$rut]);
```

### 3.4. Transacciones Atómicas ACID en PostgreSQL
Toda operación que involucre más de una inserción, actualización o eliminación debe estar protegida por transacciones de base de datos con rollback obligatorio ante cualquier fallo:
```php
$db = \Config\Database::connect();
$db->transBegin();

try {
    // 1. Guardar labor
    $laborModel->insert($datosLabor);
    
    // 2. Descontar inventario
    $insumoModel->descontarStock($idInsumo, $cantidad);
    
    if ($db->transStatus() === false) {
        $db->transRollback();
        return false;
    }
    
    $db->transCommit();
    return true;
} catch (\Throwable $e) {
    $db->transRollback();
    log_message('error', '[Kardex] Error en transacción: ' . $e->getMessage());
    return false;
}
```

---

## 4. Estándares Frontend: CSS3 BEM y Vanilla JavaScript ES6+

### 4.1. Metodología CSS BEM (Block, Element, Modifier)
Todo estilo debe modularizarse según las convenciones BEM:
- **Bloque:** `.vgh-kpi-card`
- **Elemento:** `.vgh-kpi-card__title`, `.vgh-kpi-card__value`, `.vgh-kpi-card__icon`
- **Modificador:** `.vgh-kpi-card--warning`, `.vgh-kpi-card--active`

### 4.2. Reset CSS 62.5% Universal (1rem = 10px)
El cálculo dimensional de todo el frontend se basa en:
```css
html {
    box-sizing: border-box;
    font-size: 62.5%; /* 1rem = 10px */
    scroll-behavior: smooth;
}
*, *:before, *:after {
    box-sizing: inherit;
    margin: 0;
    padding: 0;
}
body {
    font-size: 1.52rem; /* 15.2px */
    line-height: 1.5;
}
```

### 4.3. Inmunidad Estricta al Desbordamiento Horizontal
- Toda maquetación debe cumplir:
  ```javascript
  document.documentElement.scrollWidth <= document.documentElement.clientWidth
  ```
- En tablets y desktop, el layout se calcula restando el sidebar:
  * Desktop (`>= 1024px`): `width: calc(100% - 260px); margin-left: 260px;`
  * Tablet (`768px` a `1023px`): `width: calc(100% - 74px); margin-left: 74px;`
  * Móvil (`< 768px`): `width: 100%; margin-left: 0;` (sidebar en modal/drawer).

### 4.4. JavaScript Vanilla ES6+ Seguro y Paginación
- **Cero Inyecciones XSS:** Todo renderizado dinámico debe usar `node.textContent` o `window.vghEscape(str)`:
```javascript
window.vghEscape = function(str) {
    if (str === null || str === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(str);
    return div.innerHTML;
};
```
- **Paginación Universal:** Todas las tablas de datos (`Personal`, `Labores`, `Sectores`, `Insumos`, `Usuarios`) deben inicializarse con paginación local a **50 registros** por página para optimizar el rendimiento y la usabilidad en terreno.

---

## 5. Estrategia de Ramificación Git Flow

El repositorio se gestiona bajo el modelo **Git Flow adaptado a entregas continuas**:

```text
main (producción estable y auditada)
  ▲
  │ (release tag v2.1.0)
release/v2.1.0
  ▲
  │
develop (rama base de integración)
  ▲
  ├── feature/personal-unicode-validation
  ├── feature/kardex-transaccional
  ├── fix/schema-personal-id
  └── fix/csrf-token-null-safety
```

### 5.1. Definición de Ramas
1. `main`: Representa el estado productivo actual. Cada commit en `main` debe corresponder a un tag de versión oficial (ej. `v2.1.0`) y haber superado el 100% de las pruebas automatizadas.
2. `develop`: Rama principal de integración donde convergen las características terminadas.
3. `feature/<modulo>-<descripcion>`: Ramas secundarias para nuevas funcionalidades desarrolladas por la célula.
4. `fix/<incidencia>`: Ramas de corrección de defectos o inconsistencias técnicas.
5. `release/<version>`: Rama de estabilización final, auditoría de logs y sincronización documental antes del paso a `main`.
6. `hotfix/<incidencia-critica>`: Corrección urgente directamente derivada de `main`.

---

## 6. Convención de Commits (Conventional Commits)

Los mensajes de confirmación deben seguir estrictamente el estándar **Conventional Commits v1.0.0**:

### 6.1. Estructura General
```text
<tipo>(<alcance>): <descripción concisa en modo imperativo>

[cuerpo explicativo opcional del por qué y el impacto del cambio]

[referencia a tickets o tareas resueltas]
```

### 6.2. Tipos Permitidos
- `feat`: Nueva funcionalidad para el usuario final o sistema.
- `fix`: Corrección de un defecto o bug.
- `refactor`: Cambio de código que no altera la funcionalidad ni corrige un bug.
- `test`: Adición o modificación de pruebas unitarias o de integración (PHPUnit).
- `docs`: Modificaciones en documentación (`context.md`, `README.md`, `docs/celula_ti/*`).
- `chore`: Tareas de mantenimiento, dependencias Composer o configuración general.
- `perf`: Mejoras de rendimiento en consultas o renderizado.
- `security`: Parches o endurecimiento de seguridad (OWASP, CSRF, XSS).

### 6.3. Ejemplos Reales de Commits en VGH SGI
```text
feat(labores): implementar deducción atómica de inventario en Kardex agrícola
fix(sectores): resolver colapso por columnas inexistentes area_hectareas y division por cero
security(csrf): proteger CSRFFilter contra TypeErrors cuando el token recibido es nulo
refactor(personal): actualizar validacion de nombres con regex unicode para acentos y ñ
test(controllers): agregar suite PHPUnit multi-tier para controladores y modelos de negocio
docs(sdlc): publicar estandares de ingenieria y perfiles de roles seniors
```

---

## 7. Prácticas de Codificación Segura (OWASP Top 10)

1. **A01: Broken Access Control:**
   - Verificar autenticación de sesión en todo controlador privado (`if (!session()->get('usuario_logueado')) return redirect()->to('/');`).
   - Validar permisos basados en roles (RBAC) antes de ejecutar acciones de eliminación o cambio de privilegios.
2. **A02: Cryptographic Failures:**
   - Emplear siempre `password_hash($clave, PASSWORD_BCRYPT)` con costo estándar.
   - Prohibido retornar hashes de contraseña en endpoints REST o vistas HTML.
3. **A03: Injection:**
   - Cero consultas SQL no parametrizadas.
   - Escape contextual en plantillas con `esc($variable, 'html')`.
4. **A05: Security Misconfiguration:**
   - Filtro `secureheaders` activo en `app/Config/Filters.php`.
   - Inyección de cabeceras `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Content-Security-Policy`.
5. **A08: Software and Data Integrity (CSRF):**
   - Inclusión obligatoria de `<?= csrf_field() ?>` en formularios POST, PUT y DELETE.
   - Manejo defensivo en `CSRFFilter.php` convirtiendo tokens nulos a cadenas vacías antes de invocar `hash_equals()`.
