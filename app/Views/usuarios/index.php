<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card__header">
        <h2 class="vgh-card__title">
            <i class="fas fa-user-shield"></i>
            Gestión de Roles y Usuarios
        </h2>
        <a href="<?= base_url('/usuarios/crear') ?>" class="vgh-btn vgh-btn--primary">
            <i class="fas fa-plus"></i>
            Crear Usuario
        </a>
    </div>

    <div class="vgh-card__body">
        <!-- Filtros y Búsqueda Reactiva BEM -->
        <div class="vgh-filters">
            <div class="vgh-filters__row">
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="buscarUsuario">Buscar Usuario</label>
                    <div class="vgh-filters__wrap">
                        <i class="fas fa-search vgh-filters__icon"></i>
                        <input type="text" class="vgh-filters__input" id="buscarUsuario" placeholder="Buscar por usuario, nombre completo o correo...">
                    </div>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtroRol">Filtrar por Rol</label>
                    <select class="vgh-filters__select" id="filtroRol">
                        <option value="">Todos los roles</option>
                    </select>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtroEstado">Estado de Cuenta</label>
                    <select class="vgh-filters__select" id="filtroEstado">
                        <option value="">Todos los estados</option>
                        <option value="Activo">Activos</option>
                        <option value="Inactivo">Inactivos</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabla Vitivinícola de Usuarios (Paginada a 50 registros) -->
        <div class="vgh-table-wrapper">
            <table class="vgh-table" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th class="vgh-table__th"><i class="fas fa-user-circle"></i> Usuario</th>
                        <th class="vgh-table__th"><i class="fas fa-signature"></i> Nombre Completo</th>
                        <th class="vgh-table__th"><i class="fas fa-shield-alt"></i> Rol</th>
                        <th class="vgh-table__th"><i class="fas fa-envelope"></i> Email</th>
                        <th class="vgh-table__th"><i class="fas fa-check-circle"></i> Estado</th>
                        <th class="vgh-table__th"><i class="fas fa-calendar-alt"></i> Fecha Creación</th>
                        <th class="vgh-table__th" style="text-align: center;"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($usuarios)): ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr class="vgh-table__row">
                                <td class="vgh-table__td"><strong><?= sanitize_output($usuario['username']) ?></strong></td>
                                <td class="vgh-table__td"><?= sanitize_output($usuario['nombre_completo']) ?></td>
                                <td class="vgh-table__td">
                                    <span class="vgh-badge vgh-badge--wine">
                                        <?= sanitize_output($usuario['nombre_rol']) ?>
                                    </span>
                                </td>
                                <td class="vgh-table__td"><?= sanitize_output($usuario['email']) ?></td>
                                <td class="vgh-table__td">
                                    <?php if ($usuario['is_active']): ?>
                                        <span class="vgh-badge vgh-badge--green"><i class="fas fa-check-circle"></i> Activo</span>
                                    <?php else: ?>
                                        <span class="vgh-badge vgh-badge--red"><i class="fas fa-ban"></i> Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="vgh-table__td">
                                    <?php 
                                    $fecha = isset($usuario['created_at']) ? $usuario['created_at'] : date('Y-m-d');
                                    echo date('d/m/Y', strtotime($fecha)); 
                                    ?>
                                </td>
                                <td class="vgh-table__td" style="text-align: center;">
                                    <div class="vgh-actions">
                                        <a href="<?= base_url('/usuarios/ver/' . $usuario['id_usuario']) ?>" 
                                           class="vgh-action-btn vgh-action-btn--view" title="Ver detalles del usuario">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('/usuarios/editar/' . $usuario['id_usuario']) ?>" 
                                           class="vgh-action-btn vgh-action-btn--edit" title="Editar credenciales y rol">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="vgh-action-btn vgh-action-btn--toggle"
                                                onclick="cambiarEstado(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>', <?= $usuario['is_active'] ? 1 : 0 ?>)"
                                                title="<?= $usuario['is_active'] ? 'Desactivar acceso' : 'Activar acceso' ?>">
                                            <i class="fas fa-<?= $usuario['is_active'] ? 'ban' : 'check' ?>"></i>
                                        </button>
                                        <?php if ($usuario['id_usuario'] != session()->get('usuario_id')): ?>
                                            <button type="button" class="vgh-action-btn vgh-action-btn--delete" 
                                                    onclick="confirmarEliminacion(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>')"
                                                    title="Eliminar usuario">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="no-data-row">
                            <td colspan="7" style="text-align: center; padding: 3rem 1rem; color: var(--vgh-text-muted);">
                                <i class="fas fa-user-shield fa-3x" style="display: block; margin-bottom: 1rem; color: var(--vgh-text-light);"></i>
                                No hay usuarios registrados en el sistema.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada BEM (Exactamente 50 registros por página) -->
        <div class="vgh-pagination">
            <div class="vgh-pagination__info" id="infoUsuarios">
                Mostrando usuarios...
            </div>
            <nav aria-label="Navegación de usuarios">
                <ul class="vgh-pagination__list" id="paginacionUsuarios"></ul>
            </nav>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.vghReady(() => {
    // 1. Inicializar Paginador ES6+ a estrictamente 50 registros por página
    const paginador = new VGHTablePaginator({
        tableSelector: '#tablaUsuarios',
        paginationId: 'paginacionUsuarios',
        infoId: 'infoUsuarios',
        pageSize: 50,
        searchInputId: 'buscarUsuario',
        filterSelects: [
            { id: 'filtroRol', colIdx: 2 },
            { id: 'filtroEstado', colIdx: 4 }
        ],
        entityName: 'usuarios'
    });

    // 2. Cargar Roles Dinámicamente para el filtro
    fetch('<?= base_url('/personal/getRoles') ?>')
        .then(response => response.json())
        .then(roles => {
            const selectRol = document.getElementById('filtroRol');
            if (selectRol && Array.isArray(roles)) {
                roles.forEach(rol => {
                    const opt = document.createElement('option');
                    opt.value = rol.nombre_rol;
                    opt.textContent = rol.nombre_rol;
                    selectRol.appendChild(opt);
                });
            }
        })
        .catch(err => console.error('Error cargando roles:', err));
});

function cambiarEstado(id, username, estadoActual) {
    const accion = estadoActual ? 'desactivar' : 'activar';
    const mensaje = `¿Está seguro de que desea ${accion} al usuario "${username}"?`;
    
    if (confirm(mensaje)) {
        $.ajax({
            url: `<?= base_url('/usuarios/cambiarEstado/') ?>${id}`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showAlert(response.message, 'success');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showAlert('Error: ' + response.message, 'error');
                }
            },
            error: function() {
                showAlert('Error de conexión', 'error');
            }
        });
    }
}

function confirmarEliminacion(id, username) {
    if (confirm(`¿Está seguro de que desea eliminar al usuario "${username}"?\n\nEsta acción no se puede deshacer.`)) {
        $.ajax({
            url: `<?= base_url('/usuarios/eliminar/') ?>${id}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showAlert(response.message, 'success');
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showAlert('Error al eliminar usuario: ' + response.message, 'error');
                }
            },
            error: function() {
                showAlert('Error de conexión al eliminar usuario', 'error');
            }
        });
    }
}
</script>
<?= $this->endSection() ?>