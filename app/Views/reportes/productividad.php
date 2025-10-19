<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Forzar estilos de botones */
    .btn {
        border-radius: 10px !important;
        padding: 0.65rem 1.5rem !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        transition: all 0.3s ease !important;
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
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Período -->
<div class="alert alert-info fade-in">
    <i class="fas fa-calendar-alt me-2"></i>
    <strong>Período de análisis:</strong> 
    <?= date('d/m/Y', strtotime($fechaInicio)) ?> - <?= date('d/m/Y', strtotime($fechaFin)) ?>
</div>

<!-- Productividad por Sector -->
<div class="content-card fade-in">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-map-marked-alt me-2"></i>
            Productividad por Sector
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Sector</th>
                        <th>Total Labores</th>
                        <th>Total Horas</th>
                        <th>Promedio Horas/Labor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productividadSector)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No hay datos de productividad por sector
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productividadSector as $sector): ?>
                            <tr>
                                <td><strong><?= esc($sector['nombre_sector'] ?? 'Sin Sector') ?></strong></td>
                                <td><span class="badge bg-success"><?= number_format($sector['total_labores']) ?></span></td>
                                <td><strong><?= number_format($sector['total_horas'], 2) ?></strong> hrs</td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= number_format($sector['total_horas'] / max($sector['total_labores'], 1), 2) ?> hrs
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Productividad por Tipo -->
<div class="content-card fade-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-tasks me-2"></i>
            Productividad por Tipo de Labor
        </h5>
        <a href="<?= base_url('/reportes') ?>" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Tipo de Labor</th>
                        <th>Total Labores</th>
                        <th>Total Horas</th>
                        <th>Promedio Horas/Labor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productividadTipo)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No hay datos de productividad por tipo
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productividadTipo as $tipo): ?>
                            <tr>
                                <td><span class="badge bg-primary"><?= ucfirst(esc($tipo['tipo_labor'])) ?></span></td>
                                <td><strong><?= number_format($tipo['total_labores']) ?></strong></td>
                                <td><strong><?= number_format($tipo['total_horas'], 2) ?></strong> hrs</td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?= number_format($tipo['total_horas'] / max($tipo['total_labores'], 1), 2) ?> hrs
                                    </span>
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
