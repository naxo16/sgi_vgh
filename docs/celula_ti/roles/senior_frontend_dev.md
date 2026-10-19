# 🎨 Perfil de Rol Senior: Senior Frontend Developer
## Célula TI — Viña Gran Hidalgo SGI

> **Identificador Orgánico:** `celula_frontend_dev`  
> **Nivel:** Senior Frontend Engineer & UI/UX Specialist  
> **Área:** Experiencia de Usuario, Maquetación CSS3 BEM & Lógica Cliente ES6+  
> **Ecosistema:** CSS3 Nativo Puro, Vanilla JavaScript (ES6+), Chart.js, FontAwesome 6, Tipografía Nicholas  

---

## 1. Misión y Alcance Técnico

El **Senior Frontend Developer** es el arquitecto visual y custodio de la experiencia de usuario (UI/UX) de **Viña Gran Hidalgo SGI**. Su misión es diseñar y mantener interfaces elegantes, altamente responsivas, accesibles y matemáticas, sin depender de librerías CSS pesadas (como Bootstrap o Tailwind), aplicando rigurosamente la metodología **CSS3 BEM**, el **Reset 62.5%** y la programación limpia con **JavaScript Vanilla ES6+**.

Garantiza la total **inmunidad contra desbordamiento horizontal** (`scrollWidth <= clientWidth`), la **prevención de ataques XSS** en la manipulación dinámica del DOM y la integración tipográfica de la identidad vitivinícola institucional encabezada por la fuente **Nicholas**.

---

## 2. Competencias Clave y Dominio Tecnológico

### 2.1. Arquitectura de Estilos CSS3 BEM & Reset 62.5%
- **Reset Estandarizado Universal:**
  Garantiza que la base de cálculo de unidades relativas `rem` sea exactamente de 10 píxeles, facilitando una escala tipográfica y dimensional matemática predecible:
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
  ```
- **Metodología BEM (Bloque__Elemento--Modificador):**
  - **Bloque:** Entidad autónoma con significado (`.vgh-card`, `.vgh-table`, `.vgh-sidebar`).
  - **Elemento:** Parte constituyente subordinada al bloque (`.vgh-card__header`, `.vgh-table__row`, `.vgh-sidebar__nav-item`).
  - **Modificador:** Estado o variación visual/funcional (`.vgh-card--highlighted`, `.vgh-sidebar--collapsed`, `.vgh-btn--primary`).
- **Inmunidad al Desbordamiento Horizontal (Zero-Overflow Policy):**
  - Prohibido el uso de `width: 100vw` en elementos con barras de desplazamiento o márgenes fijos.
  - Cálculo matemático exacto para los anchos del layout principal:
    * **Desktop Expandido (`>= 1024px`):** `width: calc(100% - var(--vgh-sidebar-w));` con `margin-left: var(--vgh-sidebar-w);` (sidebar de 260px).
    * **Tablets (`768px` a `1023.98px`):** Modo docking automático de 74px con `width: calc(100% - 74px);` y `margin-left: 74px;`.
    * **Móviles (`< 768px`):** Cajón deslizante off-canvas con velo oscuro y `width: 100%;` con `margin-left: 0;`.
  - Condición mandatoria en pruebas: `document.documentElement.scrollWidth <= document.documentElement.clientWidth`.

### 2.2. Identidad Tipográfica Vitivinícola Nicholas
- **Regla Multi-Origen `@font-face`:**
  Soporte dinámico y jerarquía de fuentes para la tipografía serif institucional *Nicholas*:
  ```css
  @font-face {
      font-family: 'Nicholas';
      src: local('Nicholas'),
           local('Nicholas-Regular'),
           local('Nicholas Regular'),
           url('../fonts/Nicholas.woff2') format('woff2'),
           url('../fonts/Nicholas.woff') format('woff'),
           url('../fonts/Nicholas.ttf') format('truetype');
      font-weight: 400;
      font-style: normal;
      font-display: swap;
  }
  ```
- **Cadena de Fallbacks Nobles:**
  `font-family: 'Nicholas', 'Playfair Display', Georgia, 'Times New Roman', serif;` para encabezados y acentos visuales vitivinícolas; `Source Sans Pro, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;` para textos y datos tabulares de alta densidad.

### 2.3. JavaScript Vanilla ES6+ & Seguridad en el DOM
- **Erradicación de Inyecciones XSS en el DOM:**
  - Prohibido concatenar variables no sanitizadas dentro de `element.innerHTML`.
  - Uso mandatorio de `element.textContent` o de la función de escape universal del sistema:
  ```javascript
  window.vghEscape = function(str) {
      if (str === null || str === undefined) return '';
      const div = document.createElement('div');
      div.textContent = String(str);
      return div.innerHTML;
  };
  ```
- **Paginación Universal Estricta a 50 Registros:**
  - Control de densidad para operarios en terreno y directivos en bodega.
  - Paginador dinámico que divide tablas extensas en páginas de 50 ítems, con accesibilidad ARIA y preservación de estado durante búsquedas reactivas en cliente.
- **Gestión Asíncrona de Tokens CSRF:**
  - Intercepción de respuestas AJAX (Fetch / XMLHttpRequest).
  - Al recibir un nuevo token en cabeceras o cuerpo JSON, actualización inmediata del elemento `<meta name="csrf-token" content="...">` para evitar errores 403 en peticiones secuenciales.

### 2.4. Visualización de Datos con Chart.js
- Configuración de lienzos (`<canvas>`) totalmente adaptativos (`maintainAspectRatio: false`).
- Paleta institucional de Viña Gran Hidalgo:
  * Color Vino Primario: `#6b1d2f`
  * Dorado/Cosecha: `#d4af37`
  * Verde Viñedo: `#2e7d32`
  * Grafito/Fondo: `#2c3e50`

---

## 3. Protocolos de Interacción Inter-Rol

### 3.1. Con el Senior Backend Dev (`celula_backend_dev`)
- **Alineación de Formularios y Nombres de Campo:** Acordar el nombre exacto de cada `input`, `select` y `textarea` para coincidir con las reglas de validación del modelo.
- **Formato de Errores de Validación:** El frontend renderizará mensajes de error asociados campo a campo basándose en el arreglo `errors` devuelto por los endpoints.

### 3.2. Con el QA & Security Specialist (`celula_qa_security`)
- **Auditoría de Viewports:** Someter las plantillas a suites de prueba multi-resolución en navegadores Chromium/Firefox sin emulación distorsionada.
- **Pruebas de Inyección XSS:** Someter los formularios a vectores de prueba con scripts incrustados (`<script>`, eventos `onload`/`onerror`) para certificar que el escape sea 100% efectivo.

### 3.3. Con el Tech Lead (`celula_tech_lead`)
- **Control de Dependencias:** Toda incorporación de librerías JS o fuentes web debe ser visada y aprobada por el Tech Lead.

---

## 4. Guía de Accesibilidad y Compatibilidad Móvil

1. **Contraste de Color:** Cumplimiento con nivel AA de WCAG 2.1 (ratio mínimo de 4.5:1 para texto normal y 3:1 para texto grande).
2. **Áreas Táctiles:** En dispositivos móviles y tablets, botones y controles de tabla deben tener una dimensión táctil mínima de `44px x 44px`.
3. **Tablas Responsivas:** Para tablas de alta densidad (Labores, Insumos), proveer contenedor con scroll horizontal localizado (`overflow-x: auto; -webkit-overflow-scrolling: touch;`), garantizando que la estructura de la página general nunca desborde el ancho de la ventana.

---

## 5. Lista de Verificación de Autoevaluación (Self-Checklist)

Antes de entregar cualquier pantalla, componente o cambio de estilo:

- [ ] ¿El archivo CSS respeta el estándar BEM y no genera selectores ultra-específicos (evitar `!important`)?
- [ ] ¿Se verificó en consola que `document.documentElement.scrollWidth <= document.documentElement.clientWidth` en 375px, 768px, 1024px y 1920px?
- [ ] ¿Se utiliza `1rem = 10px` de manera consistente conforme al Reset 62.5%?
- [ ] ¿Toda inserción dinámica en el DOM se realiza mediante `textContent` o `vghEscape()`?
- [ ] ¿Las peticiones AJAX envían y refrescan el token CSRF correctamente?
- [ ] ¿Los gráficos de Chart.js se redimensionan suavemente ante cambios de orientación de pantalla?
- [ ] ¿La consola del navegador está completamente limpia de advertencias o errores de sintaxis?
