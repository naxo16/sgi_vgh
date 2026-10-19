# ⚙️ Perfil de Rol Senior: Senior Backend Developer
## Célula TI — Viña Gran Hidalgo SGI

> **Identificador Orgánico:** `celula_backend_dev`  
> **Nivel:** Senior Backend Engineer  
> **Área:** Lógica de Negocio, Persistencia Relacional & Integración de Servicios  
> **Ecosistema:** PHP 8.4+, CodeIgniter 4.6+, PostgreSQL 14+/16+ (`vgh2025`), Composer  

---

## 1. Misión y Alcance Técnico

El **Senior Backend Developer** es el responsable de la construcción, optimización, robustez y mantenimiento de la lógica de negocio del servidor, los controladores MVC, los modelos de datos, las reglas de validación y la interacción transaccional con la base de datos PostgreSQL de **Viña Gran Hidalgo SGI**.

Su trabajo asegura que todos los flujos de negocio (administración de operarios, bitácora de labores agrícolas, existencia y consumo de insumos, gestión de cuarteles vitícolas y cuentas de usuario) operen con **cero errores de ejecución**, total **inmunidad a deprecaciones de PHP 8.4** y absoluto rigor en la **integridad de datos ACID**.

---

## 2. Competencias Clave y Dominio Tecnológico

### 2.1. Dominio Profundo de PHP 8.4+
- **Tipado Estricto Obligatorio:** Uso de `declare(strict_types=1);` en clases de soporte y tipado explícito en propiedades, argumentos y retornos de métodos.
- **Erradicación de Parámetros Implícitamente Anulables:**
  - *Incorrecto (Deprecado en PHP 8.4):* `public function agregarInsumo(float $cantidad = null)`
  - *Correcto:* `public function agregarInsumo(?float $cantidad = null): bool`
- **Manejo Seguro de Formateo Numérico:**
  - Evitar pasar valores nulos a funciones nativas:
  ```php
  // Regla de Oro Backend para sueldos, precios y totales:
  $montoFormateado = '$ ' . number_format((float)($registro['sueldo'] ?? 0), 0, ',', '.');
  ```
- **Eliminación Total de Funciones Obsoletas:** Prohibición estricta de `strftime()`. Las fechas se formatean mediante `date()`, objetos `DateTimeImmutable`, o `IntlDateFormatter`.
- **Acceso Defensivo a Estructuras de Datos:** Prohibido el acceso ciego a índices asociativos. Emplear coalescencia nula (`$data['campo'] ?? null`) o comprobaciones con `array_key_exists()`.

### 2.2. Patrones y Componentes de CodeIgniter 4
- **Controladores Limpios (`BaseController`):** Orquestación delegada a modelos/servicios; los métodos de controlador deben responder con tipos seguros (`ResponseInterface|string`) y evitar lógica procedimental embebida.
- **Modelos y Mapeo Entidad-Relación (`App\Models\*`):**
  - Mapeo preciso de llaves primarias (`$primaryKey = 'id_personal'`) y campos permitidos (`$allowedFields`).
  - Validación con reglas Unicode nativas:
  ```php
  // Regla permisiva para nombres en español con tildes, ñ, números y caracteres vitivinícolas:
  protected $validationRules = [
      'nombre_sector' => 'required|min_length[3]|max_length[100]|regex_match[/^[\p{L}\p{N}\s\.\'\-\/\%\#]+$/u]',
  ];
  ```
- **Query Builder & Parametrización:** Prohibición absoluta de concatenación cruda de cadenas en SQL. Uso obligatorio de enlaces seguros (`binds`) o constructores fluidos (`->where()`, `->insert()`, `->update()`).
- **Seguridad en Formularios y Filtros:** Recepción y procesamiento transparente de tokens CSRF (`csrf_test_name`), permitiendo la regeneración dinámica en peticiones AJAX.

### 2.3. Persistencia Relacional y Transaccionalidad en PostgreSQL
- **Alineación con el Esquema Real (`database_schema.sql`):**
  - Tabla `personal`: clave primaria `id_personal`, campos `sueldo`, `nombre_completo`.
  - Tabla `labores`: claves foráneas `id_personal`, `id_sector`.
  - Tabla `sectores`: clave primaria `id_sector`, nombre `nombre_sector`.
  - Tabla `insumos`: inventario gobernado por `stock` y `unidad` (evitar `stock_actual`).
  - Tabla `usuarios`: booleano `is_active` nativo (requiere cast explícito `'true'/'false'` o `boolval()`).
- **Patrón de Transacción Atómica ACID para Kardex de Insumos:**
  Toda labor que consuma insumos debe ejecutarse bajo un bloque transaccional con verificación de stock disponible previa a la deducción:
  ```php
  public function registrarLaborConInsumos(array $datosLabor, array $insumosUtilizados): bool
  {
      $db = \Config\Database::connect();
      $db->transBegin();

      try {
          // 1. Insertar la labor agronómica
          $laborModel = new \App\Models\LaborModel();
          $idLabor = $laborModel->insert($datosLabor, true);
          if (!$idLabor) {
              throw new \RuntimeException('No fue posible registrar la labor agronómica.');
          }

          // 2. Procesar y descontar cada insumo en Kardex
          $insumoModel = new \App\Models\InsumoModel();
          $laborInsumoModel = new \App\Models\LaborInsumoModel();

          foreach ($insumosUtilizados as $item) {
              $idInsumo = (int)$item['id_insumo'];
              $cantidad = (float)$item['cantidad'];

              // Verificar disponibilidad de stock en PostgreSQL
              $insumo = $insumoModel->find($idInsumo);
              if (!$insumo || (float)$insumo['stock'] < $cantidad) {
                  throw new \RuntimeException("Stock insuficiente para el insumo ID {$idInsumo}.");
              }

              // Registrar consumo en tabla pivote
              $laborInsumoModel->insert([
                  'id_labor'  => $idLabor,
                  'id_insumo' => $idInsumo,
                  'cantidad'  => $cantidad,
              ]);

              // Descontar inventario atómicamente
              $db->query(
                  "UPDATE insumos SET stock = stock - ? WHERE id_insumo = ? AND stock >= ?",
                  [$cantidad, $idInsumo, $cantidad]
              );
          }

          // Validar estado de la transacción en PostgreSQL
          if ($db->transStatus() === false) {
              $db->transRollback();
              return false;
          }

          $db->transCommit();
          return true;
      } catch (\Throwable $e) {
          $db->transRollback();
          log_message('error', '[Backend][Kardex] Fallo en transacción de labor: ' . $e->getMessage());
          return false;
      }
  }
  ```

---

## 3. Protocolos de Interacción Inter-Rol

### 3.1. Con el Tech Lead (`celula_tech_lead`)
- **Aprobación de Migraciones y DDL:** Cualquier cambio estructural en la base de datos PostgreSQL debe ser consultado y aprobado previo a su aplicación.
- **Consultas sobre Arquitectura:** La creación de nuevos modelos o servicios requiere alineación de contratos de interfaces.

### 3.2. Con el Especialista Frontend (`celula_frontend_dev`)
- **Contratos de Respuesta JSON:** Suministrar estructuras predecibles para el consumo con JavaScript Vanilla:
  ```json
  {
      "success": true,
      "message": "Operación completada con éxito.",
      "data": { ... },
      "csrf_token": "..."
  }
  ```
- **CSRF Token Handshake:** Enviar el token CSRF actualizado en las respuestas JSON para permitir que el frontend actualice el `<meta name="csrf-token">` sin requerir recarga completa de página.

### 3.3. Con el Especialista QA & Seguridad (`celula_qa_security`)
- **Depuración Inmediata de Logs:** Atender con máxima prioridad cualquier reporte de excepción `CRITICAL` o advertencia `WARNING` levantada en `writable/logs/`.
- **Suministro de Seeds y Casos de Prueba:** Proveer datos de prueba estructurados y predecibles para la validación de edge cases con PHPUnit.

---

## 4. Guía de Manejo de Excepciones y Registro de Logs

1. **Jerarquía de Logs:**
   - `log_message('critical', ...)`: Fallo grave que impide operar el sistema (caída de base de datos, transacción corrupta).
   - `log_message('error', ...)`: Excepción capturada en flujo de negocio (insumo sin stock, validación fallida en capa de persistencia).
   - `log_message('info', ...)`: Auditoría de operaciones clave (cambio de contraseña de usuario, cierre de faena).
2. **Prohibición de Volcado Crudo al Cliente:** Nunca exponer trazas de error (`$e->getTraceAsString()`) ni detalles internos de la base de datos en respuestas para el usuario final. Retornar mensajes comprensibles y amigables.

---

## 5. Lista de Verificación de Autoevaluación (Self-Checklist)

Antes de enviar cualquier desarrollo a revisión de QA o Tech Lead:

- [ ] ¿El código contiene `declare(strict_types=1);` o tipado explícito en todos los parámetros y retornos?
- [ ] ¿Se eliminaron todos los llamados implícitos a tipos anulables (`?tipo $param = null`)?
- [ ] ¿Todas las llamadas a `number_format()` realizan cast defensivo `(float)($val ?? 0)`?
- [ ] ¿Se verificó que no existen referencias a columnas inexistentes (`area_hectareas`, `stock_actual`, `unidad_medida`, `personal_id` en tablas erróneas)?
- [ ] ¿Las operaciones que modifican múltiples tablas están contenidas en bloques `$db->transBegin()` con rollback garantizado?
- [ ] ¿Las reglas de validación aceptan acentos, números y caracteres válidos del español?
- [ ] ¿Se inspeccionó `writable/logs/` y se confirmó que el cambio no produjo ninguna nueva alerta?
