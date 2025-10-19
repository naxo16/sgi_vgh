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
        <div class="kpi-icon" style="background: linear-gradient(135deg, var(--warning-orange), #F39C12); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white;">
            <i class="fas fa-boxes" style="font-size: 1.5rem;"></i>
        </div>
        <h4><?= number_format($totalInsumos) ?></h4>
        <p>Total Insumos</p>
    </div>
    <div class="stat-card">
        <div class="kpi-icon" style="background: linear-gradient(135deg, var(--success-green), #2ECC71); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white;">
            <i class="fas fa-dollar-sign" style="font-size: 1.5rem;"></i>
        </div>
        <h4>$<?= number_format($valorTotalInventario, 0, ',', '.') ?></h4>
        <p>Valor Total</p>
    </div>
    <div class="stat-card">
        <div class="kpi-icon" style="background: linear-gradient(135deg, var(--danger-red), #C0392B); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white;">
            <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem;"></i>
        </div>
        <h4><?= number_format($cantidadStockBajo) ?></h4>
        <p>Stock Bajo</p>
    </div>
</div>

<!-- Tabla de Insumos -->
<div class="content-card fade-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>
            Inventario de Insumos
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
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Unidad</th>
                        <th>Precio Unit.</th>
                        <th>Valor Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($insumos)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No hay insumos registrados
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($insumos as $insumo): ?>
                            <tr>
                                <td><strong><?= $insumo['codigo_insumo'] ?? $insumo['id_insumo'] ?></strong></td>
                                <td><?= esc($insumo['nombre_insumo']) ?></td>
                                <td><span class="badge bg-info"><?= ucfirst($insumo['categoria'] ?? $insumo['unidad'] ?? 'General') ?></span></td>
                                <td class="<?= ($insumo['stock_actual'] ?? $insumo['stock'] ?? 0) <= 10 ? 'text-danger fw-bold' : '' ?>">
                                    <?= number_format($insumo['stock_actual'] ?? $insumo['stock'] ?? 0, 2) ?>
                                    <?php if (($insumo['stock_actual'] ?? $insumo['stock'] ?? 0) <= 10): ?>
                                        <i class="fas fa-exclamation-circle text-danger ms-1"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($insumo['unidad_medida'] ?? $insumo['unidad'] ?? 'Unidad') ?></td>
                                <td><strong>$<?= number_format($insumo['precio_unitario'], 0, ',', '.') ?></strong></td>
                                <td class="text-success fw-bold">
                                    $<?= number_format(($insumo['valor_total'] ?? (($insumo['stock_actual'] ?? $insumo['stock'] ?? 0) * $insumo['precio_unitario'])), 0, ',', '.') ?>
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
