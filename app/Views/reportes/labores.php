<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Reporte de Labores' ?> - SGI VGH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">
                <i class="fas fa-leaf"></i> SGI VGH
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/reportes') ?>">
                            <i class="fas fa-arrow-left"></i> Volver a Reportes
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4">
            <i class="fas fa-tasks text-primary"></i> <?= $titulo ?>
        </h1>

        <!-- Filtros -->
        <div class="card mb-4">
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
                                <i class="fas fa-filter"></i> Filtrar
                            </button>
                            <a href="<?= base_url('/reportes/labores') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total de Labores</h5>
                        <h2><?= number_format($totalLabores) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total de Horas</h5>
                        <h2><?= number_format($totalHoras, 2) ?> hrs</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Labores -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detalle de Labores</h5>
            </div>
            <div class="card-body">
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
                                    <td colspan="6" class="text-center text-muted">No se encontraron labores</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($labores as $labor): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($labor['fecha_labor'])) ?></td>
                                        <td><span class="badge bg-info"><?= ucfirst($labor['tipo_labor']) ?></span></td>
                                        <td><?= esc($labor['personal_nombre'] ?? 'N/A') ?></td>
                                        <td><?= esc($labor['nombre_sector'] ?? 'N/A') ?></td>
                                        <td><?= number_format($labor['horas_trabajadas'] ?? 8, 2) ?> hrs</td>
                                        <td><?= esc(substr($labor['comentarios'] ?? '', 0, 50)) ?><?= strlen($labor['comentarios'] ?? '') > 50 ? '...' : '' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
