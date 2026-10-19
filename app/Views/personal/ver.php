<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>
                    Detalles del Personal
                </h5>
                <div class="btn-group">
                    <a href="<?= base_url('/personal/editar/' . $personal['id_personal']) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>
                        Editar
                    </a>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminacion(<?= $personal['id_personal'] ?>)">
                        <i class="fas fa-trash me-1"></i>
                        Eliminar
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Información Personal -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-user me-1"></i>
                            Información Personal
                        </h6>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo:</label>
                            <p class="form-control-plaintext"><?= sanitize_output($personal['nombre_completo']) ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">RUT:</label>
                            <p class="form-control-plaintext"><?= sanitize_output($personal['rut']) ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Teléfono:</label>
                            <p class="form-control-plaintext">
                                <?= !empty($personal['telefono']) ? sanitize_output($personal['telefono']) : '<span class="text-muted">No registrado</span>' ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Ingreso:</label>
                            <p class="form-control-plaintext">
                                <?= date('d/m/Y', strtotime($personal['fecha_ingreso'])) ?>
                                <small class="text-muted">
                                    (<?= calcular_antiguedad($personal['fecha_ingreso']) ?>)
                                </small>
                            </p>
                        </div>
                    </div>

                    <!-- Información Laboral -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-briefcase me-1"></i>
                            Información Laboral
                        </h6>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Rol:</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info">
                                    <?= sanitize_output($personal['nombre_rol'] ?? 'Personal') ?>
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de Contrato:</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-secondary">
                                    <?= sanitize_output($personal['tipo_contrato'] ?? 'Indefinido') ?>
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Sueldo:</label>
                            <p class="form-control-plaintext">
                                <span class="fw-bold text-success">
                                    $<?= number_format((float)($personal['sueldo'] ?? 0), 0, ',', '.') ?>
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Estado:</label>
                            <p class="form-control-plaintext">
                                <?php if (!isset($personal['is_active']) || $personal['is_active']): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Activo
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>
                                        Inactivo
                                    </span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Información de Auditoría -->
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-history me-1"></i>
                            Información de Registro
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Fecha de Creación:</label>
                                    <p class="form-control-plaintext">
                                        <?= !empty($personal['created_at']) ? date('d/m/Y H:i:s', strtotime($personal['created_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Última Actualización:</label>
                                    <p class="form-control-plaintext">
                                        <?= !empty($personal['updated_at']) ? date('d/m/Y H:i:s', strtotime($personal['updated_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Historial de Labores (si existe) -->
                <?php if (!empty($labores_recientes)): ?>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-tasks me-1"></i>
                            Labores Recientes
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Sector</th>
                                        <th>Descripción</th>
                                        <th>Horas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($labores_recientes as $labor): ?>
                                    <tr>
                                        <td><?= !empty($labor['fecha_labor']) ? date('d/m/Y', strtotime($labor['fecha_labor'])) : '-' ?></td>
                                        <td><?= sanitize_output($labor['nombre_sector'] ?? 'Sector General') ?></td>
                                        <td><?= sanitize_output($labor['descripcion_labor'] ?? $labor['tipo_labor'] ?? 'Labor Agrícola') ?></td>
                                        <td><?= $labor['horas_trabajadas'] ?? 8 ?>h</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <a href="<?= base_url('/labores?personal_id=' . $personal['id_personal']) ?>" class="btn btn-outline-primary btn-sm">
                                Ver todas las labores
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('/personal') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Volver a la Lista
                    </a>
                    <div>
                        <a href="<?= base_url('/personal/editar/' . $personal['id_personal']) ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Editar Personal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmarEliminacion(id) {
    if (confirm('¿Está seguro de que desea eliminar este personal?\n\nEsta acción no se puede deshacer.')) {
        $.ajax({
            url: '<?= base_url('/personal/eliminar/') ?>' + id,
            type: 'DELETE',
            dataType: 'json',
            success: function(response) {
                if (response && response.success) {
                    showAlert(response.message || 'Personal eliminado exitosamente', 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('/personal') ?>';
                    }, 1200);
                } else {
                    showAlert((response && response.message) ? response.message : 'Error al eliminar personal', 'error');
                }
            },
            error: function(xhr) {
                showAlert('Error al procesar la solicitud en el servidor', 'error');
            }
        });
    }
}

<?php
// Función helper para calcular antigüedad
function calcular_antiguedad($fecha_ingreso) {
    $fecha_inicio = new DateTime($fecha_ingreso);
    $fecha_actual = new DateTime();
    $diferencia = $fecha_inicio->diff($fecha_actual);
    
    $años = $diferencia->y;
    $meses = $diferencia->m;
    $dias = $diferencia->d;
    
    $resultado = [];
    if ($años > 0) $resultado[] = $años . ' año' . ($años > 1 ? 's' : '');
    if ($meses > 0) $resultado[] = $meses . ' mes' . ($meses > 1 ? 'es' : '');
    if ($dias > 0 && $años == 0) $resultado[] = $dias . ' día' . ($dias > 1 ? 's' : '');
    
    return !empty($resultado) ? implode(', ', $resultado) : 'Menos de un día';
}
?>
</script>
<?= $this->endSection() ?>