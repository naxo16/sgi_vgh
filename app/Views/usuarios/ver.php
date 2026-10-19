<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>
                    Detalles del Usuario
                </h5>
                <div>
                    <a href="<?= base_url('/usuarios/editar/' . $usuario['id_usuario']) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>
                        Editar
                    </a>
                    <a href="<?= base_url('/usuarios') ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>
                        Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Información básica -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Información Básica
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-user me-1"></i>
                                        Nombre de Usuario:
                                    </label>
                                    <p class="form-control-plaintext"><?= sanitize_output($usuario['username']) ?></p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-id-card me-1"></i>
                                        Nombre Completo:
                                    </label>
                                    <p class="form-control-plaintext"><?= sanitize_output($usuario['nombre_completo']) ?></p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-envelope me-1"></i>
                                        Email:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <a href="mailto:<?= sanitize_output($usuario['email']) ?>">
                                            <?= sanitize_output($usuario['email']) ?>
                                        </a>
                                    </p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-user-tag me-1"></i>
                                        Rol:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <span class="badge bg-info fs-6">
                                            <?= sanitize_output($usuario['nombre_rol']) ?>
                                        </span>
                                    </p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-toggle-on me-1"></i>
                                        Estado:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <?php if ($usuario['is_active']): ?>
                            <span class="badge bg-success fs-6">
                                <i class="fas fa-check-circle me-1"></i>
                                Activo
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger fs-6">
                                <i class="fas fa-times-circle me-1"></i>
                                Inactivo
                            </span>
                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información de fechas y actividad -->
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-clock me-1"></i>
                                    Información de Actividad
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        Fecha de Creación:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <?= !empty($usuario['created_at']) ? date('d/m/Y H:i:s', strtotime($usuario['created_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                    </p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-calendar-edit me-1"></i>
                                        Última Actualización:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <?= !empty($usuario['updated_at']) ? date('d/m/Y H:i:s', strtotime($usuario['updated_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                    </p>
                                </div>
                                
                                <?php if (isset($usuario['ultimo_acceso']) && $usuario['ultimo_acceso']): ?>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-sign-in-alt me-1"></i>
                                        Último Acceso:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <?= date('d/m/Y H:i:s', strtotime($usuario['ultimo_acceso'])) ?>
                                    </p>
                                </div>
                                <?php endif; ?>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-hashtag me-1"></i>
                                        ID de Usuario:
                                    </label>
                                    <p class="form-control-plaintext">
                                        <code><?= $usuario['id_usuario'] ?></code>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Acciones adicionales -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-secondary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-cogs me-1"></i>
                                    Acciones Disponibles
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="<?= base_url('/usuarios/editar/' . $usuario['id_usuario']) ?>" 
                                       class="btn btn-warning">
                                        <i class="fas fa-edit me-1"></i>
                                        Editar Usuario
                                    </a>
                                    
                                    <button type="button" class="btn btn-<?= $usuario['is_active'] ? 'danger' : 'success' ?>"
                                onclick="cambiarEstado(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>', <?= $usuario['is_active'] ?>)">
                            <i class="fas fa-<?= $usuario['is_active'] ? 'ban' : 'check' ?> me-1"></i>
                            <?= $usuario['is_active'] ? 'Desactivar' : 'Activar' ?> Usuario
                                    </button>
                                    
                                    <?php if ($usuario['id_usuario'] != session()->get('usuario_id')): ?>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="confirmarEliminacion(<?= $usuario['id_usuario'] ?>, '<?= $usuario['username'] ?>')">
                                            <i class="fas fa-trash me-1"></i>
                                            Eliminar Usuario
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="btn btn-info" onclick="resetPassword(<?= $usuario['id_usuario'] ?>)">
                                        <i class="fas fa-key me-1"></i>
                                        Restablecer Contraseña
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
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
                    showAlert('Usuario eliminado correctamente', 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('/usuarios') ?>';
                    }, 1500);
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

function resetPassword(id) {
    if (confirm('¿Está seguro de que desea restablecer la contraseña de este usuario?\n\nSe generará una nueva contraseña temporal.')) {
        $.ajax({
            url: `<?= base_url('/usuarios/resetPassword/') ?>${id}`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    showAlert(`Contraseña restablecida correctamente. Nueva contraseña temporal: ${response.new_password}`, 'success');
                } else {
                    showAlert('Error al restablecer contraseña: ' + response.message, 'error');
                }
            },
            error: function() {
                showAlert('Error de conexión al restablecer contraseña', 'error');
            }
        });
    }
}

function showAlert(message, type) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('.card-body').first().prepend(alertHtml);
    
    setTimeout(() => {
        $('.alert').fadeOut();
    }, 8000);
}
</script>

<?= $this->endSection() ?>