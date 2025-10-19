# Sistema de Control de Acceso por Roles - SGI VGH

## Fecha de implementación: 18 de Octubre, 2025

---

## 📋 Roles y Permisos

### 1. **Administrador**
**Acceso completo a todas las secciones:**
- ✅ Dashboard
- ✅ Trabajadores (Personal)
- ✅ Cuaderno de Campo (Labores)
- ✅ Sectores
- ✅ Insumos
- ✅ Usuarios y Roles
- ✅ Reportes

**Permisos:**
- ✅ Crear
- ✅ Editar
- ✅ Eliminar
- ✅ Ver

---

### 2. **Supervisor**
**Acceso a gestión operativa (sin usuarios):**
- ✅ Dashboard
- ✅ Trabajadores (Personal)
- ✅ Cuaderno de Campo (Labores)
- ✅ Sectores
- ✅ Insumos
- ❌ Usuarios y Roles
- ✅ Reportes

**Permisos:**
- ✅ Crear (excepto usuarios)
- ✅ Editar (excepto usuarios)
- ✅ Eliminar (excepto usuarios)
- ✅ Ver

---

### 3. **Operario**
**Acceso solo a Cuaderno de Campo:**
- ❌ Dashboard
- ❌ Trabajadores (Personal)
- ✅ Cuaderno de Campo (Labores)
- ❌ Sectores
- ❌ Insumos
- ❌ Usuarios y Roles
- ❌ Reportes

**Permisos:**
- ✅ Crear labores
- ✅ Editar labores (TODAS LAS ACCIONES SE REGISTRAN EN AUDITORÍA)
- ❌ Eliminar (NO PUEDE ELIMINAR)
- ✅ Ver labores

**⚠️ IMPORTANTE:** Todas las ediciones realizadas por operarios quedan registradas en el sistema de auditoría por seguridad.

---

### 4. **Encargado de Inventario**
**Acceso solo a visualización:**
- ✅ Dashboard (solo visualización)
- ✅ Trabajadores (Personal) - **SOLO VER, SIN BOTONES**
- ❌ Cuaderno de Campo (Labores)
- ❌ Sectores
- ❌ Insumos
- ❌ Usuarios y Roles
- ❌ Reportes

**Permisos:**
- ❌ Crear
- ❌ Editar
- ❌ Eliminar
- ✅ Ver (limitado)

---

## 🔧 Archivos Implementados

### 1. Helper de Autenticación
**Ubicación:** `app/Helpers/auth_helper.php`

**Funciones disponibles:**
```php
// Verificar roles
verificar_rol($roles)           // Verifica si usuario tiene uno de los roles
es_administrador()              // Verifica si es administrador
es_supervisor()                 // Verifica si es supervisor
es_operario()                   // Verifica si es operario
es_encargado_inventario()       // Verifica si es encargado de inventario

// Verificar permisos
puede_acceder($seccion)         // Verifica si puede acceder a una sección
puede_editar($seccion)          // Verifica si puede editar en una sección
puede_eliminar($seccion)        // Verifica si puede eliminar en una sección
puede_crear($seccion)           // Verifica si puede crear en una sección

// Utilidades
obtener_rol_usuario()           // Obtiene el rol del usuario actual
requiere_acceso($seccion)       // Verifica y redirige si no tiene acceso
```

### 2. Filtro de Autenticación
**Ubicación:** `app/Filters/AuthFilter.php`

Verifica automáticamente:
- Si el usuario está logueado
- Si tiene permisos para acceder a la sección

### 3. Configuración de Autoload
**Ubicación:** `app/Config/Autoload.php`

Carga automáticamente los helpers:
- `security`
- `auth`

### 4. Configuración de Filtros
**Ubicación:** `app/Config/Filters.php`

Registra el filtro `auth` para verificación de acceso.

### 5. Layout Principal
**Ubicación:** `app/Views/layouts/main.php`

**Cambios implementados:**
- Navegación condicional según permisos
- Muestra nombre y rol del usuario
- Oculta secciones sin acceso

### 6. Controladores Actualizados

#### PersonalController
- Verifica acceso a sección 'personal'
- Pasa permisos a la vista (`puede_crear`, `puede_editar`, `puede_eliminar`)
- Implementa `seccion_activa` para navegación

#### LaborController
- Verifica acceso a sección 'labores'
- Permite acceso a operarios
- Maneja respuestas AJAX con permisos

#### Dashboard
- Accesible por: Administrador, Supervisor, Encargado de Inventario
- Muestra datos según rol

### 7. Vistas Actualizadas

#### personal/index.php
- Botón "Agregar" visible solo si `puede_crear`
- Botón "Editar" visible solo si `puede_editar`
- Botón "Eliminar" visible solo si `puede_eliminar`
- Botón "Ver" siempre visible

---

## 📊 Matriz de Permisos

| Sección          | Administrador | Supervisor | Operario | Enc. Inventario |
|------------------|---------------|------------|----------|----------------|
| Dashboard        | ✅ Full       | ✅ Full    | ❌       | ✅ Solo Ver    |
| Trabajadores     | ✅ Full       | ✅ Full    | ❌       | ✅ Solo Ver    |
| Cuaderno Campo   | ✅ Full       | ✅ Full    | ✅ Full  | ❌             |
| Sectores         | ✅ Full       | ✅ Full    | ❌       | ❌             |
| Insumos          | ✅ Full       | ✅ Full    | ❌       | ❌             |
| Usuarios/Roles   | ✅ Full       | ❌         | ❌       | ❌             |
| Reportes         | ✅ Full       | ✅ Full    | ❌       | ❌             |

**Leyenda:**
- ✅ Full: Crear, Editar, Eliminar, Ver
- ✅ Solo Ver: Solo visualizar, sin botones de acción
- ❌: Sin acceso

---

## 🎨 Estilos CSS Agregados

**Ubicación:** `public/assets/css/dashboard.css`

```css
.user-details {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}

.user-name {
  font-weight: 600;
  color: #2c3e50;
  font-size: 0.95rem;
}

.user-role {
  font-size: 0.75rem;
  color: #7f8c8d;
  background: #ecf0f1;
  padding: 0.15rem 0.6rem;
  border-radius: 12px;
  margin-top: 0.2rem;
}
```

---

## 🔐 Cómo Usar el Sistema

### En Controladores:

```php
public function index()
{
    // Verificar autenticación
    if (!session()->get('logged_in')) {
        return redirect()->to('/login');
    }
    
    // Verificar permisos
    if (!puede_acceder('nombre_seccion')) {
        session()->setFlashdata('error', 'No tiene permisos');
        return redirect()->to('/menu');
    }
    
    $data = [
        'titulo' => 'Mi Sección',
        'seccion_activa' => 'nombre_seccion',
        'puede_crear' => puede_crear('nombre_seccion'),
        'puede_editar' => puede_editar('nombre_seccion'),
        'puede_eliminar' => puede_eliminar('nombre_seccion')
    ];
    
    return view('mi_vista', $data);
}
```

### En Vistas:

```php
<?php if ($puede_crear ?? false): ?>
    <button class="btn btn-primary">Crear</button>
<?php endif; ?>

<?php if ($puede_editar ?? false): ?>
    <button class="btn btn-warning">Editar</button>
<?php endif; ?>

<?php if ($puede_eliminar ?? false): ?>
    <button class="btn btn-danger">Eliminar</button>
<?php endif; ?>

<!-- Botón ver siempre visible -->
<button class="btn btn-info">Ver</button>
```

---

## 🚀 Próximos Pasos

### Controladores pendientes de actualizar:
1. ✅ PersonalController
2. ✅ LaborController
3. ⏳ SectorController
4. ⏳ InsumoController
5. ⏳ UsuarioController
6. ⏳ ReporteController

### Vistas pendientes de actualizar:
1. ✅ personal/index.php
2. ⏳ labores/index.php
3. ⏳ sectores/index.php
4. ⏳ insumos/index.php
5. ⏳ usuarios/index.php

---

## 📝 Notas Importantes

1. **El helper `auth_helper.php` se carga automáticamente** en toda la aplicación
2. **Todas las funciones son globales** y se pueden usar sin namespace
3. **Los permisos se verifican en el servidor**, no solo en la vista
4. **El rol se guarda en sesión** al hacer login
5. **Encargado de Inventario NO puede interactuar** con botones en trabajadores

---

## 🧪 Testing

### Probar con diferentes roles:

1. **Login como Administrador**
   - Debe ver todas las secciones
   - Todos los botones visibles

2. **Login como Supervisor**
   - No debe ver "Usuarios y Roles"
   - Resto de botones visibles

3. **Login como Operario**
   - Solo debe ver "Cuaderno de Campo"
   - Puede crear y editar labores

4. **Login como Encargado de Inventario**
   - Ve Dashboard y Trabajadores
   - NO ve botones de acción en trabajadores

---

## 🐛 Troubleshooting

### Problema: No funciona puede_acceder()
**Solución:** Verificar que el helper se carga en `Config/Autoload.php`

### Problema: Todos los botones visibles
**Solución:** Verificar que se pasan las variables desde el controlador

### Problema: No redirige al login
**Solución:** Verificar que la sesión tiene `logged_in` = true

### Problema: No muestra el rol del usuario
**Solución:** Verificar que la sesión tiene `nombre_rol`

---

## 📞 Soporte

Para más información, revisar:
- Helper: `app/Helpers/auth_helper.php`
- Filtro: `app/Filters/AuthFilter.php`
- Ejemplo: `app/Controllers/PersonalController.php`
