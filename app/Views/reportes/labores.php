<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Forzar estilos de botones - Override */
    .btn {
        border-radius: 10px !important;
        padding: 0.65rem 1.5rem !important;
        font-weight: 600 !important;
        font-size: 0.95rem !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        text-decoration: none !important;
        transition: all 0.3s ease !important;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #722F37, #8B4A57) !important;
        color: white !important;
        border: none !important;
        box-shadow: 0 4px 15px rgba(114, 47, 55, 0.3) !important;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #8B4A57, #722F37) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(114, 47, 55, 0.5) !important;
        color: white !important;
    }
    
    .btn-outline-secondary {
        border: 2px solid #6c757d !important;
        color: #495057 !important;
        background: white !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
    }
    
    .btn-outline-secondary:hover {
        background: linear-gradient(135deg, #6c757d, #5a6268) !important;
        color: white !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.4) !important;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Filtros -->
<div class="content-card fade-in">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-filter me-2"></i>
            Filtros de Búsqueda
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('/reportes/labores') ?>">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" value="<?= $fechaInicio ?>">
                </div>
                <div class="col-md-3">
                    <label for="fecha_fin" class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" value="<?= $fechaFin ?>">
                </div>
                <div class="col-md-3">
                    <label for="sector_id" class="form-label">Sector</label>
                    <select class="form-select" id="sector_id" name="sector_id">
                        <option value="">Todos los sectores</option>
                        <?php foreach ($sectores as $sector): ?>
                            <option value="<?= $sector['id_sector'] ?>" <?= $sectorSeleccionado == $sector['id_sector'] ? 'selected' : '' ?>>
                                <?= esc($sector['nombre_sector']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tipo_labor" class="form-label">Tipo de Labor</label>
                    <select class="form-select" id="tipo_labor" name="tipo_labor">
                        <option value="">Todos los tipos</option>
                        <option value="riego" <?= $tipoLaborSeleccionado == 'riego' ? 'selected' : '' ?>>Riego</option>
                        <option value="poda" <?= $tipoLaborSeleccionado == 'poda' ? 'selected' : '' ?>>Poda</option>
                        <option value="fertilizacion" <?= $tipoLaborSeleccionado == 'fertilizacion' ? 'selected' : '' ?>>Fertilización</option>
                        <option value="siembra" <?= $tipoLaborSeleccionado == 'siembra' ? 'selected' : '' ?>>Siembra</option>
                        <option value="cosecha" <?= $tipoLaborSeleccionado == 'cosecha' ? 'selected' : '' ?>>Cosecha</option>
                        <option value="mantenimiento" <?= $tipoLaborSeleccionado == 'mantenimiento' ? 'selected' : '' ?>>Mantenimiento</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i> Filtrar
                    </button>
                    <a href="<?= base_url('/reportes/labores') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Limpiar
                    </a>
                    <a href="<?= base_url('/reportes') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Estadísticas -->
<div class="stats-grid fade-in">
    <div class="stat-card">
        <div class="kpi-icon" style="background: linear-gradient(135deg, var(--success-green), #2ECC71); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white;">
            <i class="fas fa-tasks" style="font-size: 1.5rem;"></i>
        </div>
        <h4><?= number_format($totalLabores) ?></h4>
        <p>Total de Labores</p>
    </div>
    <div class="stat-card">
        <div class="kpi-icon" style="background: linear-gradient(135deg, var(--info-blue), #2980B9); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white;">
            <i class="fas fa-clock" style="font-size: 1.5rem;"></i>
        </div>
        <h4><?= number_format($totalHoras, 2) ?></h4>
        <p>Total de Horas</p>
    </div>
</div>

<!-- Tabla de Labores -->
<div class="content-card fade-in">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>
            Detalle de Labores
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Personal</th>
                        <th>Sector</th>
                        <th>Horas</th>
                        <th>Comentarios</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($labores)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No se encontraron labores con los filtros aplicados
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($labores as $labor): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($labor['fecha_labor'])) ?></td>
                                <td><span class="badge bg-success"><?= ucfirst(esc($labor['tipo_labor'])) ?></span></td>
                                <td><?= esc($labor['personal_nombre'] ?? $labor['nombre_completo'] ?? 'N/A') ?></td>
                                <td><?= esc($labor['nombre_sector'] ?? 'N/A') ?></td>
                                <td><strong><?= number_format($labor['horas_trabajadas'] ?? 8, 2) ?></strong> hrs</td>
                                <td>
                                    <?php 
                                    $comentario = $labor['comentarios'] ?? '';
                                    if (strlen($comentario) > 50) {
                                        echo '<span title="' . esc($comentario) . '">' . esc(substr($comentario, 0, 50)) . '...</span>';
                                    } else {
                                        echo esc($comentario) ?: '<span class="text-muted">Sin comentarios</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
