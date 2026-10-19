<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-tasks me-2"></i>
                    Detalles de la Labor
                </h5>
                <div class="btn-group">
                    <a href="<?= base_url('/labores/editar/' . $labor['id_labor']) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>
                        Editar
                    </a>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminacion(<?= $labor['id_labor'] ?>)">
                        <i class="fas fa-trash me-1"></i>
                        Eliminar
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Información Básica -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Información Básica
                        </h6>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Labor:</label>
                            <p class="form-control-plaintext">
                                <?= !empty($labor['fecha_labor']) ? date('d/m/Y', strtotime($labor['fecha_labor'])) : '-' ?>
                                <?php if (!empty($labor['fecha_labor'])): ?>
                                    <?php 
                                    $diasSemana = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                                    $diaNombre = $diasSemana[date('w', strtotime($labor['fecha_labor']))] ?? '';
                                    ?>
                                    <small class="text-muted">
                                        (<?= $diaNombre ?>)
                                    </small>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Personal Asignado:</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info">
                                    <?= sanitize_output($labor['nombre_personal'] ?? $labor['nombre_completo'] ?? 'No asignado') ?>
                                </span>
                                <br>
                                <small class="text-muted">
                                    Rol: <?= sanitize_output($labor['nombre_rol'] ?? 'Operario') ?>
                                </small>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Sector:</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-secondary">
                                    <?= sanitize_output($labor['nombre_sector'] ?? 'Sector General') ?>
                                </span>
                                <?php if (!empty($labor['ubicacion_sector'])): ?>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?= sanitize_output($labor['ubicacion_sector']) ?>
                                    </small>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Horas Trabajadas:</label>
                            <p class="form-control-plaintext">
                                <span class="fw-bold text-success">
                                    <?= $labor['horas_trabajadas'] ?> horas
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Estado:</label>
                            <p class="form-control-plaintext">
                                <?php if ($labor['is_active']): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Activa
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>
                                        Inactiva
                                    </span>
                                <?php endif; ?>
                            </p>
                        </div>

                        <?php if ($labor['clima_adverso']): ?>
                        <div class="mb-3">
                            <div class="alert alert-warning">
                                <i class="fas fa-cloud-rain me-2"></i>
                                <strong>Condiciones climáticas adversas</strong>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Descripción y Observaciones -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-clipboard-list me-1"></i>
                            Descripción de la Labor
                        </h6>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción Detallada:</label>
                            <div class="border rounded p-3 bg-light">
                                <?= nl2br(sanitize_output($labor['descripcion_labor'] ?? $labor['comentarios'] ?? $labor['tipo_labor'] ?? 'Sin descripción adicional')) ?>
                            </div>
                        </div>

                        <?php if (!empty($labor['observaciones']) || !empty($labor['comentarios'])): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Observaciones:</label>
                            <div class="border rounded p-3 bg-light">
                                <?= nl2br(sanitize_output($labor['observaciones'] ?? $labor['comentarios'] ?? '')) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Insumos Utilizados -->
                <?php $insumosList = !empty($insumos_labor) ? $insumos_labor : (!empty($insumos) ? $insumos : []); ?>
                <?php if (!empty($insumosList)): ?>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-boxes me-1"></i>
                            Insumos Utilizados
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Insumo</th>
                                        <th>Cantidad Utilizada</th>
                                        <th>Unidad</th>
                                        <th>Costo Unitario</th>
                                        <th>Costo Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $costoTotalInsumosCalculado = 0;
                                    foreach ($insumosList as $insumo): 
                                        $cant = (float)($insumo['cantidad_utilizada'] ?? $insumo['cantidad'] ?? 0);
                                        $pu = (float)($insumo['precio_unitario'] ?? 0);
                                        $costoTotal = $cant * $pu;
                                        $costoTotalInsumosCalculado += $costoTotal;
                                    ?>
                                    <tr>
                                        <td><?= sanitize_output($insumo['nombre_insumo'] ?? 'Insumo') ?></td>
                                        <td><?= $cant ?></td>
                                        <td><?= sanitize_output($insumo['unidad_medida'] ?? $insumo['unidad'] ?? 'unidad') ?></td>
                                        <td>$<?= number_format($pu, 0, ',', '.') ?></td>
                                        <td class="fw-bold">$<?= number_format($costoTotal, 0, ',', '.') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="table-info">
                                        <th colspan="4">Total Costo Insumos:</th>
                                        <th>$<?= number_format($costoTotalInsumosCalculado, 0, ',', '.') ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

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
                                        <?= !empty($labor['created_at']) ? date('d/m/Y H:i:s', strtotime($labor['created_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Última Actualización:</label>
                                    <p class="form-control-plaintext">
                                        <?= !empty($labor['updated_at']) ? date('d/m/Y H:i:s', strtotime($labor['updated_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resumen de Costos -->
                <div class="row">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-primary">
                                    <i class="fas fa-calculator me-1"></i>
                                    Resumen de Costos
                                </h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h5 class="text-info">$<?= number_format($costoTotalInsumos ?? 0, 0, ',', '.') ?></h5>
                                            <small class="text-muted">Costo Insumos</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h5 class="text-warning"><?= $labor['horas_trabajadas'] ?>h</h5>
                                            <small class="text-muted">Horas Trabajadas</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-center">
                                            <h5 class="text-success">
                                                $<?= number_format(($costoTotalInsumos ?? 0) + ($labor['horas_trabajadas'] * 5000), 0, ',', '.') ?>
                                            </h5>
                                            <small class="text-muted">Costo Total Estimado</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('/labores') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Volver a la Lista
                    </a>
                    <div>
                        <button type="button" class="btn btn-outline-primary" onclick="imprimirLabor()">
                            <i class="fas fa-print me-1"></i>
                            Imprimir
                        </button>
                        <a href="<?= base_url('/labores/editar/' . $labor['id_labor']) ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Editar Labor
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
    if (confirm('¿Está seguro de que desea eliminar esta labor?\n\nEsta acción no se puede deshacer y también eliminará todos los registros de insumos asociados.')) {
        $.ajax({
            url: '<?= base_url('/labores/eliminar/') ?>' + id,
            type: 'DELETE',
            dataType: 'json',
            success: function(response) {
                if (response && response.success) {
                    showAlert(response.message || 'Labor eliminada exitosamente', 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('/labores') ?>';
                    }, 1200);
                } else {
                    showAlert((response && response.message) ? response.message : 'Error al eliminar labor', 'error');
                }
            },
            error: function(xhr) {
                showAlert('Error al procesar la solicitud en el servidor', 'error');
            }
        });
    }
}

function imprimirLabor() {
    // Crear una nueva ventana para imprimir
    const ventanaImpresion = window.open('', '_blank');
    
    const contenidoImpresion = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Labor - <?= date('d/m/Y', strtotime($labor['fecha_labor'])) ?></title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
                .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
                .info-label { font-weight: bold; }
                .section { margin-bottom: 20px; }
                .section-title { background-color: #f8f9fa; padding: 8px; border-left: 4px solid #007bff; margin-bottom: 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f8f9fa; }
                .text-center { text-align: center; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>REGISTRO DE LABOR AGRÍCOLA</h2>
                <p>VGH - Sistema de Gestión Integral</p>
            </div>
            
            <div class="section">
                <div class="section-title">Información Básica</div>
                <div class="info-row">
                    <span><span class="info-label">Fecha:</span> <?= date('d/m/Y', strtotime($labor['fecha_labor'])) ?></span>
                    <span><span class="info-label">Personal:</span> <?= sanitize_output($labor['nombre_personal']) ?></span>
                </div>
                <div class="info-row">
                    <span><span class="info-label">Sector:</span> <?= sanitize_output($labor['nombre_sector']) ?></span>
                    <span><span class="info-label">Horas:</span> <?= $labor['horas_trabajadas'] ?>h</span>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Descripción de la Labor</div>
                <p><?= nl2br(sanitize_output($labor['descripcion_labor'])) ?></p>
                <?php if (!empty($labor['observaciones'])): ?>
                <p><strong>Observaciones:</strong><br><?= nl2br(sanitize_output($labor['observaciones'])) ?></p>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($insumos_labor)): ?>
            <div class="section">
                <div class="section-title">Insumos Utilizados</div>
                <table>
                    <thead>
                        <tr>
                            <th>Insumo</th>
                            <th>Cantidad</th>
                            <th>Unidad</th>
                            <th>Costo Unit.</th>
                            <th>Costo Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($insumos_labor as $insumo): ?>
                        <tr>
                            <td><?= sanitize_output($insumo['nombre_insumo']) ?></td>
                            <td class="text-center"><?= $insumo['cantidad_utilizada'] ?></td>
                            <td class="text-center"><?= sanitize_output($insumo['unidad_medida']) ?></td>
                            <td class="text-center">$<?= number_format($insumo['precio_unitario'], 0, ',', '.') ?></td>
                            <td class="text-center">$<?= number_format($insumo['cantidad_utilizada'] * $insumo['precio_unitario'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
            <div class="footer">
                <p>Documento generado el <?= date('d/m/Y H:i:s') ?></p>
            </div>
        </body>
        </html>
    `;
    
    ventanaImpresion.document.write(contenidoImpresion);
    ventanaImpresion.document.close();
    
    // Esperar a que se cargue el contenido y luego imprimir
    setTimeout(() => {
        ventanaImpresion.print();
        ventanaImpresion.close();
    }, 500);
}
</script>
<?= $this->endSection() ?>