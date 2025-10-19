<?php

if (!function_exists('verificar_rol')) {
    /**
     * Verifica si el usuario tiene uno de los roles especificados
     * @param array|string $roles Rol o array de roles permitidos
     * @return bool
     */
    function verificar_rol($roles): bool
    {
        $rolUsuario = session()->get('nombre_rol');
        
        if (!$rolUsuario) {
            return false;
        }
        
        if (is_array($roles)) {
            return in_array($rolUsuario, $roles);
        }
        
        return $rolUsuario === $roles;
    }
}

if (!function_exists('es_administrador')) {
    /**
     * Verifica si el usuario es administrador
     * @return bool
     */
    function es_administrador(): bool
    {
        return verificar_rol('Administrador');
    }
}

if (!function_exists('es_supervisor')) {
    /**
     * Verifica si el usuario es supervisor
     * @return bool
     */
    function es_supervisor(): bool
    {
        return verificar_rol('Supervisor');
    }
}

if (!function_exists('es_operario')) {
    /**
     * Verifica si el usuario es operario
     * @return bool
     */
    function es_operario(): bool
    {
        return verificar_rol('Operario');
    }
}

if (!function_exists('es_encargado_inventario')) {
    /**
     * Verifica si el usuario es encargado de inventario
     * @return bool
     */
    function es_encargado_inventario(): bool
    {
        return verificar_rol('Encargado de Inventario');
    }
}

if (!function_exists('puede_acceder')) {
    /**
     * Verifica si el usuario puede acceder a una sección específica
     * @param string $seccion Nombre de la sección
     * @return bool
     */
    function puede_acceder(string $seccion): bool
    {
        $rol = session()->get('nombre_rol');
        
        // Normalizar el rol (eliminar espacios y capitalizar correctamente)
        $rol = trim($rol);
        
        // DEBUG: Log temporal para ver qué está pasando
        log_message('debug', "puede_acceder() llamada: seccion='{$seccion}', rol='{$rol}'");
        
        // Permisos por rol y sección
        $permisos = [
            'Administrador' => ['dashboard', 'personal', 'labores', 'sectores', 'insumos', 'usuarios', 'reportes'],
            'Supervisor' => ['dashboard', 'personal', 'labores', 'sectores', 'insumos', 'reportes'],
            'Operario' => ['dashboard', 'personal', 'labores'],  // Dashboard, Trabajadores (solo ver), Labores
            'Encargado de Inventario' => ['dashboard', 'personal', 'insumos']  // Dashboard, Trabajadores (solo ver), Insumos (completo)
        ];
        
        // Si el rol no existe en la matriz de permisos, denegar acceso
        if (!isset($permisos[$rol])) {
            // Log para debug
            log_message('warning', "Rol no reconocido: '{$rol}' intentando acceder a '{$seccion}'");
            return false;
        }
        
        $resultado = in_array($seccion, $permisos[$rol]);
        log_message('debug', "puede_acceder() resultado: " . ($resultado ? 'TRUE' : 'FALSE'));
        
        return $resultado;
    }
}

if (!function_exists('puede_editar')) {
    /**
     * Verifica si el usuario puede editar en una sección
     * @param string $seccion Nombre de la sección
     * @return bool
     */
    function puede_editar(string $seccion): bool
    {
        $rol = session()->get('nombre_rol');
        
        // Administrador puede editar todo
        if ($rol === 'Administrador') {
            return true;
        }
        
        // Supervisor puede editar todo excepto usuarios
        if ($rol === 'Supervisor' && $seccion !== 'usuarios') {
            return true;
        }
        
        // Operario puede editar en labores (cuaderno de campo)
        if ($rol === 'Operario' && $seccion === 'labores') {
            return true;
        }
        
        // Encargado de Inventario puede editar insumos
        if ($rol === 'Encargado de Inventario' && $seccion === 'insumos') {
            return true;
        }
        
        return false;
    }
}

if (!function_exists('puede_eliminar')) {
    /**
     * Verifica si el usuario puede eliminar en una sección
     * @param string $seccion Nombre de la sección
     * @return bool
     */
    function puede_eliminar(string $seccion): bool
    {
        $rol = session()->get('nombre_rol');
        
        // Administrador puede eliminar todo
        if ($rol === 'Administrador') {
            return true;
        }
        
        // Supervisor puede eliminar todo excepto usuarios
        if ($rol === 'Supervisor' && $seccion !== 'usuarios') {
            return true;
        }
        
        // Encargado de Inventario puede eliminar insumos
        if ($rol === 'Encargado de Inventario' && $seccion === 'insumos') {
            return true;
        }
        
        // Operario NO puede eliminar nada
        return false;
    }
}

if (!function_exists('puede_crear')) {
    /**
     * Verifica si el usuario puede crear en una sección
     * @param string $seccion Nombre de la sección
     * @return bool
     */
    function puede_crear(string $seccion): bool
    {
        $rol = session()->get('nombre_rol');
        
        // Administrador puede crear todo
        if ($rol === 'Administrador') {
            return true;
        }
        
        // Supervisor puede crear todo excepto usuarios
        if ($rol === 'Supervisor' && $seccion !== 'usuarios') {
            return true;
        }
        
        // Operario puede crear labores
        if ($rol === 'Operario' && $seccion === 'labores') {
            return true;
        }
        
        // Encargado de Inventario puede crear insumos
        if ($rol === 'Encargado de Inventario' && $seccion === 'insumos') {
            return true;
        }
        
        return false;
    }
}

if (!function_exists('obtener_rol_usuario')) {
    /**
     * Obtiene el rol del usuario actual
     * @return string|null
     */
    function obtener_rol_usuario(): ?string
    {
        return session()->get('nombre_rol');
    }
}

if (!function_exists('requiere_acceso')) {
    /**
     * Verifica acceso y redirige si no tiene permisos
     * @param string $seccion Nombre de la sección
     * @return void
     */
    function requiere_acceso(string $seccion): void
    {
        if (!puede_acceder($seccion)) {
            session()->setFlashdata('error', 'No tiene permisos para acceder a esta sección');
            header('Location: ' . base_url('menu'));
            exit;
        }
    }
}

if (!function_exists('registrar_auditoria')) {
    /**
     * Registra una acción en la auditoría
     * @param string $accion Tipo de acción (crear, editar, eliminar, ver)
     * @param string $tabla Tabla afectada
     * @param int|null $idRegistro ID del registro afectado
     * @param string $descripcion Descripción de la acción
     * @param array|null $datosAnteriores Datos antes del cambio (para ediciones)
     * @param array|null $datosNuevos Datos después del cambio
     * @return bool
     */
    function registrar_auditoria(
        string $accion,
        string $tabla,
        ?int $idRegistro = null,
        string $descripcion = '',
        ?array $datosAnteriores = null,
        ?array $datosNuevos = null
    ): bool
    {
        try {
            $auditoriaModel = new \App\Models\AuditoriaModel();
            
            $datos = [
                'accion' => $accion,
                'tabla_afectada' => $tabla,
                'id_registro' => $idRegistro,
                'descripcion' => $descripcion,
                'datos_anteriores' => $datosAnteriores,
                'datos_nuevos' => $datosNuevos
            ];
            
            return (bool) $auditoriaModel->registrarAccion($datos);
        } catch (\Exception $e) {
            log_message('error', 'Error al registrar auditoría: ' . $e->getMessage());
            return false;
        }
    }
}
