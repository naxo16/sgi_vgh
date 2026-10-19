# Directorio de Fuentes - Viña Gran Hidalgo (VGH SGI)

Este directorio aloja las fuentes locales del sistema, incluyendo la tipografía institucional **Nicholas**.

## Indexación de la Fuente Nicholas
Para que la fuente sea servida localmente además de ser reconocida si está instalada en el sistema operativo del cliente, puedes colocar los archivos con los siguientes nombres:

- `Nicholas.woff2` (Recomendado, formato moderno optimizado)
- `Nicholas.woff`
- `Nicholas.ttf`
- `Nicholas-Bold.woff2` (Para variantes en negrita)
- `Nicholas-Bold.woff`
- `Nicholas-Bold.ttf`

El archivo `dashboard.css` incluye la regla `@font-face` que detecta automáticamente:
1. Instalación local en el dispositivo del usuario (`local('Nicholas')`, `local('Nicholas Regular')`, `local('Nicholas Bold')`).
2. Archivos webfont en esta carpeta (`assets/fonts/`).
3. Fallback vitivinícola de alta calidad (`Playfair Display`, `Georgia`, `serif`).
