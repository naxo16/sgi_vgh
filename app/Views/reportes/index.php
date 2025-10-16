<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Reportes' ?> - SGI VGH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .report-card {
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .report-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .report-card .card-body {
            padding: 2rem;
        }
        .report-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .report-card.labores { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .report-card.insumos { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
        .report-card.personal { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
        .report-card.productividad { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; }
        .container-main {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-top: 2rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">
                <i class="fas fa-leaf"></i> SGI VGH
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/dashboard') ?>">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('/reportes') ?>">
                            <i class="fas fa-chart-line"></i> Reportes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/logout') ?>">
                            <i class="fas fa-sign-out-alt"></i> Salir
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="container-main">
            <div class="text-center mb-5">
                <h1 class="display-4">
                    <i class="fas fa-chart-line text-primary"></i>
                    Reportes y Estadísticas
                </h1>
                <p class="lead text-muted">Selecciona el tipo de reporte que deseas generar</p>
            </div>

            <div class="row g-4">
                <!-- Reporte de Labores -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/labores') ?>" class="text-decoration-none">
                        <div class="card report-card labores h-100">
                            <div class="card-body text-center">
                                <div class="report-icon">
                                    <i class="fas fa-tasks"></i>
                                </div>
                                <h4 class="card-title">Reporte de Labores</h4>
                                <p class="card-text">
                                    Visualiza y analiza todas las labores realizadas por período, sector y tipo.
                                </p>
                                <div class="mt-3">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reporte de Insumos -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/insumos') ?>" class="text-decoration-none">
                        <div class="card report-card insumos h-100">
                            <div class="card-body text-center">
                                <div class="report-icon">
                                    <i class="fas fa-boxes"></i>
                                </div>
                                <h4 class="card-title">Reporte de Insumos</h4>
                                <p class="card-text">
                                    Consulta el inventario, stock disponible y valor total de insumos.
                                </p>
                                <div class="mt-3">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reporte de Personal -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/personal') ?>" class="text-decoration-none">
                        <div class="card report-card personal h-100">
                            <div class="card-body text-center">
                                <div class="report-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h4 class="card-title">Reporte de Personal</h4>
                                <p class="card-text">
                                    Revisa estadísticas de personal y sus labores asignadas.
                                </p>
                                <div class="mt-3">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reporte de Productividad -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/productividad') ?>" class="text-decoration-none">
                        <div class="card report-card productividad h-100">
                            <div class="card-body text-center">
                                <div class="report-icon">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <h4 class="card-title">Productividad</h4>
                                <p class="card-text">
                                    Analiza la productividad por sector, tipo de labor y período.
                                </p>
                                <div class="mt-3">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Botón de regreso -->
            <div class="text-center mt-5">
                <a href="<?= base_url('/dashboard') ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Volver al Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
