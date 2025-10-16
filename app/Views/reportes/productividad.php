<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Reporte de Productividad' ?> - SGI VGH</title>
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
        <h1 class="mb-4"><i class="fas fa-chart-bar text-primary"></i> <?= $titulo ?></h1>

        <p class="text-muted">Período: <?= date('d/m/Y', strtotime($fechaInicio)) ?> - <?= date('d/m/Y', strtotime($fechaFin)) ?></p>

        <!-- Productividad por Sector -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Productividad por Sector</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Sector</th>
                                <th>Total Labores</th>
                                <th>Total Horas</th>
                                <th>Promedio Horas/Labor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productividadSector as $sector): ?>
                                <tr>
                                    <td><?= esc($sector['nombre_sector'] ?? 'Sin Sector') ?></td>
                                    <td><?= number_format($sector['total_labores']) ?></td>
                                    <td><?= number_format($sector['total_horas'], 2) ?> hrs</td>
                                    <td><?= number_format($sector['total_horas'] / max($sector['total_labores'], 1), 2) ?> hrs</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Productividad por Tipo -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Productividad por Tipo de Labor</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tipo de Labor</th>
                                <th>Total Labores</th>
                                <th>Total Horas</th>
                                <th>Promedio Horas/Labor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productividadTipo as $tipo): ?>
                                <tr>
                                    <td><span class="badge bg-info"><?= ucfirst($tipo['tipo_labor']) ?></span></td>
                                    <td><?= number_format($tipo['total_labores']) ?></td>
                                    <td><?= number_format($tipo['total_horas'], 2) ?> hrs</td>
                                    <td><?= number_format($tipo['total_horas'] / max($tipo['total_labores'], 1), 2) ?> hrs</td>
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
