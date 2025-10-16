<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Reporte de Personal' ?> - SGI VGH</title>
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
        <h1 class="mb-4"><i class="fas fa-users text-primary"></i> <?= $titulo ?></h1>

        <div class="card mb-4 bg-info text-white">
            <div class="card-body">
                <h5>Total Personal</h5>
                <h2><?= number_format($totalPersonal) ?></h2>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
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
                            <?php foreach ($personal as $p): ?>
                                <tr>
                                    <td><?= $p['id_personal'] ?></td>
                                    <td><?= esc($p['nombre_completo']) ?></td>
                                    <td><span class="badge bg-primary"><?= esc($p['nombre_rol'] ?? 'Sin Rol') ?></span></td>
                                    <td><?= number_format($p['total_labores']) ?></td>
                                    <td><?= number_format($p['total_horas'], 2) ?> hrs</td>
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
