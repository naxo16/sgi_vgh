<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Reporte de Insumos' ?> - SGI VGH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>"><i class="fas fa-leaf"></i> SGI VGH</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/reportes') ?>"><i class="fas fa-arrow-left"></i> Volver</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4"><i class="fas fa-boxes text-primary"></i> <?= $titulo ?></h1>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Insumos</h5>
                        <h2><?= number_format($totalInsumos) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Valor Total</h5>
                        <h2>$<?= number_format($valorTotalInventario, 0, ',', '.') ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>Stock Bajo</h5>
                        <h2><?= number_format($cantidadStockBajo) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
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
                            <?php foreach ($insumos as $insumo): ?>
                                <tr>
                                    <td><?= $insumo['codigo_insumo'] ?></td>
                                    <td><?= esc($insumo['nombre_insumo']) ?></td>
                                    <td><span class="badge bg-secondary"><?= ucfirst($insumo['categoria']) ?></span></td>
                                    <td class="<?= $insumo['stock_actual'] <= 10 ? 'text-danger fw-bold' : '' ?>">
                                        <?= number_format($insumo['stock_actual'], 2) ?>
                                    </td>
                                    <td><?= esc($insumo['unidad_medida']) ?></td>
                                    <td>$<?= number_format($insumo['precio_unitario'], 0, ',', '.') ?></td>
                                    <td>$<?= number_format($insumo['valor_total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
