<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    Detalles del Sector: <?= sanitize_output($sector['nombre_sector']) ?>
                </h5>
                <div class="btn-group">
                    <a href="<?= base_url('/sectores/editar/' . $sector['id_sector']) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>
                        Editar
                    </a>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminacion()">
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
                            <label class="form-label fw-bold">Nombre del Sector:</label>
                            <p class="form-control-plaintext">
                                <?= sanitize_output($sector['nombre_sector']) ?>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de Sector:</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-<?= getTipoBadgeColor($sector['tipo_sector']) ?> fs-6">
                                    <?= getTipoLabel($sector['tipo_sector']) ?>
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Área:</label>
                            <p class="form-control-plaintext">
                                <span class="fw-bold text-success fs-5">
                                    <?= number_format($sector['area_hectareas'], 2, ',', '.') ?> hectáreas
                                </span>
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Estado:</label>
                            <p class="form-control-plaintext">
                                <?php if ($sector['is_active']): ?>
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

                        <?php if (!empty($sector['ubicacion'])): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Ubicación:</label>
                            <div class="border rounded p-3 bg-light">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                <?= nl2br(sanitize_output($sector['ubicacion'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Descripción y Detalles -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-clipboard-list me-1"></i>
                            Descripción y Detalles
                        </h6>

                        <?php if (!empty($sector['descripcion'])): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción:</label>
                            <div class="border rounded p-3 bg-light">
                                <?= nl2br(sanitize_output($sector['descripcion'])) ?>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="mb-3">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No se ha proporcionado una descripción para este sector.
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Estadísticas del Sector -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-primary">
                                    <i class="fas fa-chart-bar me-1"></i>
                                    Estadísticas del Sector
                                </h6>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <h4 class="text-primary"><?= $estadisticas['total_labores'] ?? 0 ?></h4>
                                        <small class="text-muted">Labores Registradas</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success"><?= $estadisticas['horas_trabajadas'] ?? 0 ?>h</h4>
                                        <small class="text-muted">Horas Trabajadas</small>
                                    </div>
                                </div>
                                <hr class="my-2">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <h5 class="text-info">$<?= number_format($estadisticas['costo_insumos'] ?? 0, 0, ',', '.') ?></h5>
                                        <small class="text-muted">Costo Insumos</small>
                                    </div>
                                    <div class="col-6">
                                        <h5 class="text-warning"><?= $estadisticas['personal_activo'] ?? 0 ?></h5>
                                        <small class="text-muted">Personal Activo</small>
                                    </div>
                                </div>
                                <?php if (!empty($estadisticas['ultima_labor'])): ?>
                                <hr class="my-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Última labor: <?= date('d/m/Y', strtotime($estadisticas['ultima_labor'])) ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Labores Recientes -->
                <?php if (!empty($labores_recientes)): ?>
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-tasks me-1"></i>
                            Labores Recientes (Últimas 10)
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Personal</th>
                                        <th>Descripción</th>
                                        <th>Horas</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($labores_recientes as $labor): ?>
                                    <?php
                                        // Defensive extraction: algunos registros pueden no tener todas las claves
                                        $fecha = isset($labor['fecha_labor']) && $labor['fecha_labor'] ? date('d/m/Y', strtotime($labor['fecha_labor'])) : '-';
                                        $personal = sanitize_output($labor['nombre_personal'] ?? '');
                                        $desc = $labor['descripcion_labor'] ?? '';
                                        $descShort = strlen($desc) > 50 ? substr(sanitize_output($desc), 0, 50) . '...' : sanitize_output($desc);
                                        $horas = isset($labor['horas_trabajadas']) ? $labor['horas_trabajadas'] : 0;
                                        $activo = !empty($labor['is_active']);
                                        $id_labor = $labor['id_labor'] ?? null;
                                    ?>
                                    <tr>
                                        <td><?= $fecha ?></td>
                                        <td>
                                            <small><?= $personal ?></small>
                                        </td>
                                        <td>
                                            <small><?= $descShort ?></small>
                                        </td>
                                        <td><?= $horas ?>h</td>
                                        <td>
                                            <?php if ($activo): ?>
                                                <span class="badge bg-success">Activa</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactiva</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($id_labor): ?>
                                            <a href="<?= base_url('/labores/ver/') ?><?= $id_labor ?>" 
                                               class="btn btn-outline-info btn-sm" title="Ver labor">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php else: ?>
                                                <span class="text-muted">N/D</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end">
                            <a href="<?= base_url('/labores?sector=' . $sector['id_sector']) ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-list me-1"></i>
                                Ver Todas las Labores
                            </a>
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
                                        <?= isset($sector['created_at']) && $sector['created_at'] ? date('d/m/Y H:i:s', strtotime($sector['created_at'])) : 'No disponible' ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Última Actualización:</label>
                                        <p class="form-control-plaintext">
                                        <?= isset($sector['updated_at']) && $sector['updated_at'] ? date('d/m/Y H:i:s', strtotime($sector['updated_at'])) : 'No disponible' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resumen de Productividad -->
                <div class="row">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-primary">
                                    <i class="fas fa-calculator me-1"></i>
                                    Resumen de Productividad
                                </h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-info">
                                                <?= $estadisticas['total_labores'] > 0 ? 
                                                    number_format(($estadisticas['horas_trabajadas'] ?? 0) / $estadisticas['total_labores'], 1) : 0 ?>h
                                            </h5>
                                            <small class="text-muted">Promedio Horas/Labor</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-warning">
                                                <?= number_format(($estadisticas['horas_trabajadas'] ?? 0) / $sector['area_hectareas'], 1) ?>h/ha
                                            </h5>
                                            <small class="text-muted">Horas por Hectárea</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-success">
                                                $<?= number_format(($estadisticas['costo_insumos'] ?? 0) / $sector['area_hectareas'], 0, ',', '.') ?>
                                            </h5>
                                            <small class="text-muted">Costo Insumos/ha</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <h5 class="text-primary">
                                                <?= $sector['area_hectareas'] > 0 ? 
                                                    number_format($estadisticas['total_labores'] / $sector['area_hectareas'], 1) : 0 ?>
                                            </h5>
                                            <small class="text-muted">Labores/ha</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('/sectores') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Volver a la Lista
                    </a>
                    <div>
                        <button type="button" class="btn btn-outline-primary" onclick="imprimirSector()">
                            <i class="fas fa-print me-1"></i>
                            Imprimir
                        </button>
                        <a href="<?= base_url('/labores/crear?sector=' . $sector['id_sector']) ?>" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>
                            Nueva Labor
                        </a>
                        <a href="<?= base_url('/sectores/editar/' . $sector['id_sector']) ?>" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            Editar Sector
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
// Funciones auxiliares para badges y labels
function getTipoBadgeColor(tipo) {
    const colores = {
        'cultivo': 'success',
        'pastoreo': 'info',
        'forestal': 'warning',
        'infraestructura': 'secondary',
        'otro': 'dark'
    };
    return colores[tipo] || 'secondary';
}

function getTipoLabel(tipo) {
    const labels = {
        'cultivo': 'Cultivo',
        'pastoreo': 'Pastoreo',
        'forestal': 'Forestal',
        'infraestructura': 'Infraestructura',
        'otro': 'Otro'
    };
    return labels[tipo] || tipo;
}

// Confirmar eliminación del sector
function confirmarEliminacion() {
    const nombreSector = '<?= addslashes($sector['nombre_sector']) ?>';
    const totalLabores = <?= $estadisticas['total_labores'] ?? 0 ?>;
    
    let mensaje = `¿Está seguro de que desea eliminar el sector "${nombreSector}"?\n\n`;
    
    if (totalLabores > 0) {
        mensaje += `ADVERTENCIA: Este sector tiene ${totalLabores} labor(es) registrada(s). `;
        mensaje += `Al eliminar el sector también se eliminarán todas las labores asociadas.\n\n`;
    }
    
    mensaje += 'Esta acción no se puede deshacer.';
    
    if (confirm(mensaje)) {
        // Crear formulario para enviar DELETE
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('/sectores/eliminar/' . $sector['id_sector']) ?>';
        
        // Agregar token CSRF
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '<?= csrf_token() ?>';
        csrfToken.value = '<?= csrf_hash() ?>';
        form.appendChild(csrfToken);
        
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

// Función para imprimir sector
function imprimirSector() {
    const ventanaImpresion = window.open('', '_blank');
    
    const contenidoImpresion = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Sector - <?= sanitize_output($sector['nombre_sector']) ?></title>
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
                .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin: 15px 0; }
                .stat-item { text-align: center; padding: 10px; border: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>INFORMACIÓN DEL SECTOR</h2>
                <p>VGH - Sistema de Gestión Integral</p>
            </div>
            
            <div class="section">
                <div class="section-title">Información Básica</div>
                <div class="info-row">
                    <span><span class="info-label">Nombre:</span> <?= sanitize_output($sector['nombre_sector']) ?></span>
                    <span><span class="info-label">Tipo:</span> <?= getTipoLabel($sector['tipo_sector']) ?></span>
                </div>
                <div class="info-row">
                    <span><span class="info-label">Área:</span> <?= number_format($sector['area_hectareas'], 2, ',', '.') ?> ha</span>
                    <span><span class="info-label">Estado:</span> <?= $sector['is_active'] ? 'Activo' : 'Inactivo' ?></span>
                </div>
                <?php if (!empty($sector['ubicacion'])): ?>
                <div class="info-row">
                    <span><span class="info-label">Ubicación:</span> <?= sanitize_output($sector['ubicacion']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($sector['descripcion'])): ?>
            <div class="section">
                <div class="section-title">Descripción</div>
                <p><?= nl2br(sanitize_output($sector['descripcion'])) ?></p>
            </div>
            <?php endif; ?>
            
            <div class="section">
                <div class="section-title">Estadísticas</div>
                <div class="stats-grid">
                    <div class="stat-item">
                        <h3><?= $estadisticas['total_labores'] ?? 0 ?></h3>
                        <p>Labores Registradas</p>
                    </div>
                    <div class="stat-item">
                        <h3><?= $estadisticas['horas_trabajadas'] ?? 0 ?>h</h3>
                        <p>Horas Trabajadas</p>
                    </div>
                    <div class="stat-item">
                        <h3>$<?= number_format($estadisticas['costo_insumos'] ?? 0, 0, ',', '.') ?></h3>
                        <p>Costo Insumos</p>
                    </div>
                    <div class="stat-item">
                        <h3><?= number_format(($estadisticas['horas_trabajadas'] ?? 0) / $sector['area_hectareas'], 1) ?>h/ha</h3>
                        <p>Horas por Hectárea</p>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($labores_recientes)): ?>
            <div class="section">
                <div class="section-title">Labores Recientes</div>
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Personal</th>
                            <th>Descripción</th>
                            <th>Horas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($labores_recientes as $labor): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($labor['fecha_labor'])) ?></td>
                            <td><?= sanitize_output($labor['nombre_personal']) ?></td>
                            <td><?= strlen($labor['descripcion_labor']) > 50 ? 
                                substr(sanitize_output($labor['descripcion_labor']), 0, 50) . '...' : 
                                sanitize_output($labor['descripcion_labor']) ?></td>
                            <td><?= $labor['horas_trabajadas'] ?>h</td>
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

<?php
// Funciones PHP para usar en el template
function getTipoBadgeColor($tipo) {
    $colores = [
        'cultivo' => 'success',
        'pastoreo' => 'info',
        'forestal' => 'warning',
        'infraestructura' => 'secondary',
        'otro' => 'dark'
    ];
    return $colores[$tipo] ?? 'secondary';
}

function getTipoLabel($tipo) {
    $labels = [
        'cultivo' => 'Cultivo',
        'pastoreo' => 'Pastoreo',
        'forestal' => 'Forestal',
        'infraestructura' => 'Infraestructura',
        'otro' => 'Otro'
    ];
    return $labels[$tipo] ?? $tipo;
}
?>
<?= $this->endSection() ?>