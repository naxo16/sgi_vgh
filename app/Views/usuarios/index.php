<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-shield me-2"></i>
                    Gestión de Usuarios
                </h5>
                <a href="<?= base_url('/usuarios/crear') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Crear Usuario
                </a>
            </div>
            <div class="card-body">
                <!-- Filtros de búsqueda -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="buscarUsuario" placeholder="Buscar por nombre de usuario o nombre completo...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filtroRol">
                            <option value="">Todos los roles</option>
                            <!-- Se llenarán dinámicamente -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos los estados</option>
                            <option value="1">Activos</option>
                            <option value="0">Inactivos</option>
                        </select>
                    </div>
                </div>

                <!-- Tabla de usuarios -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Usuario</th>
                                <th>Nombre Completo</th>
                                <th>Rol</th>
                                <th>Email</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($usuarios)): ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td>
                                            <strong><?= sanitize_output($usuario['username']) ?></strong>
                                        </td>
                                        <td><?= sanitize_output($usuario['nombre_completo']) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= sanitize_output($usuario['nombre_rol']) ?>
                                            </span>
                                        </td>
                                        <td><?= sanitize_output($usuario['email']) ?></td>
                                        <td>
                                            <?php if ($usuario['is_active']): ?>
                                                <span class="badge bg-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            // Use a default date if created_at doesn't exist
                                            $fecha = isset($usuario['created_at']) ? $usuario['created_at'] : date('Y-m-d');
                                            echo date('d/m/Y', strtotime($fecha)); 
                                            ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="<?= base_url('/usuarios/ver/' . $usuario['id_usuario']) ?>" 
                                                   class="btn btn-sm btn-outline-info" title="Ver detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('/usuarios/editar/' . $usuario['id_usuario']) ?>" 
                                                   class="btn btn-sm btn-outline-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-warning"
                                                        onclick="cambiarEstado(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>', <?= $usuario['is_active'] ?>)"
                                                        title="<?= $usuario['is_active'] ? 'Desactivar' : 'Activar' ?>">
                                                    <i class="fas fa-<?= $usuario['is_active'] ? 'ban' : 'check' ?>"></i>
                                                </button>
                                                <?php if ($usuario['id_usuario'] != session()->get('usuario_id')): ?>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="confirmarEliminacion(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>')"
                                                            title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        <i class="fas fa-users fa-2x mb-2"></i><br>
                                        No hay usuarios registrados
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts específicos -->
<script>
$(document).ready(function() {
    // Búsqueda en tiempo real
    $('#buscarUsuario').on('keyup', function() {
        const valor = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(valor) > -1);
        });
    });

    // Filtro por rol
    $('#filtroRol').on('change', function() {
        const rol = $(this).val();
        if (rol === '') {
            $('tbody tr').show();
        } else {
            $('tbody tr').each(function() {
                const rolUsuario = $(this).find('td:nth-child(3)').text().trim();
                $(this).toggle(rolUsuario.includes(rol));
            });
        }
    });

    // Filtro por estado
    $('#filtroEstado').on('change', function() {
        const estado = $(this).val();
        if (estado === '') {
            $('tbody tr').show();
        } else {
            $('tbody tr').each(function() {
                const estadoUsuario = $(this).find('td:nth-child(5) .badge').hasClass('bg-success') ? '1' : '0';
                $(this).toggle(estadoUsuario === estado);
            });
        }
    });

    // Cargar roles para el filtro
    $.get('<?= base_url('/personal/getRoles') ?>', function(data) {
        const select = $('#filtroRol');
        data.forEach(function(rol) {
            select.append(`<option value="${rol.nombre_rol}">${rol.nombre_rol}</option>`);
        });
    }).fail(function() {
        console.log('Error al cargar roles');
    });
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
                    location.reload();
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
        // Crear formulario para enviar DELETE
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= base_url('/usuarios/eliminar/') ?>${id}`;
        
        // Agregar token CSRF dinámicamente desde meta tags
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const csrfName = document.querySelector('meta[name="csrf-token-name"]').getAttribute('content');
        
        const csrfField = document.createElement('input');
        csrfField.type = 'hidden';
        csrfField.name = csrfName;
        csrfField.value = csrfToken;
        form.appendChild(csrfField);
        
        // Agregar método DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}

function showAlert(message, type) {
    // Implementar sistema de alertas similar al de otras vistas
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('.card-body').prepend(alertHtml);
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        $('.alert').fadeOut();
    }, 5000);
}
</script>

<?= $this->endSection() ?>