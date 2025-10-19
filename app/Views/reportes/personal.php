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

<!-- Estadísticas -->
<div class="stats-grid fade-in">
    <div class="stat-card">
        <div class="kpi-icon" style="background: linear-gradient(135deg, var(--info-blue), #2980B9); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white;">
            <i class="fas fa-users" style="font-size: 1.5rem;"></i>
        </div>
        <h4><?= number_format($totalPersonal) ?></h4>
        <p>Total Personal</p>
    </div>
</div>

<!-- Tabla de Personal -->
<div class="content-card fade-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>
            Detalle de Personal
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
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Total Labores</th>
                        <th>Total Horas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($personal)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No hay personal registrado
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($personal as $p): ?>
                            <tr>
                                <td><strong><?= $p['id_personal'] ?></strong></td>
                                <td><?= esc($p['nombre_completo']) ?></td>
                                <td><span class="badge bg-primary"><?= esc($p['nombre_rol'] ?? 'Sin Rol') ?></span></td>
                                <td><strong><?= number_format($p['total_labores'] ?? 0) ?></strong></td>
                                <td><strong><?= number_format($p['total_horas'] ?? 0, 2) ?></strong> hrs</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
