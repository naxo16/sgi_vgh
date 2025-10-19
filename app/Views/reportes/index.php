<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .report-card {
        transition: transform 0.3s, box-shadow 0.3s;
        cursor: pointer;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        text-decoration: none;
        display: block;
        height: 100%;
    }
    .report-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        text-decoration: none;
    }
    .report-card .card-body {
        padding: 2rem;
    }
    .report-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
    }
    .report-card.labores { 
        background: linear-gradient(135deg, var(--success-green), #2ECC71); 
        color: white; 
    }
    .report-card.insumos { 
        background: linear-gradient(135deg, var(--warning-orange), #F39C12); 
        color: white; 
    }
    .report-card.personal { 
        background: linear-gradient(135deg, var(--info-blue), #2980B9); 
        color: white; 
    }
    .report-card.productividad { 
        background: linear-gradient(135deg, var(--wine-primary), var(--wine-secondary)); 
        color: white; 
    }
    .report-card h4 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    .report-card p {
        opacity: 0.95;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }
    .report-card .arrow-icon {
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }
    .report-card:hover .arrow-icon {
        transform: translateX(10px);
    }
    .intro-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
    }
    .intro-section h2 {
        font-family: 'Playfair Display', serif;
        color: var(--wine-primary);
        margin-bottom: 1rem;
    }
    .intro-section p {
        color: #7f8c8d;
        font-size: 1.1rem;
    }
</style>

<div class="intro-section fade-in">
    <h2>
        <i class="fas fa-chart-line me-2"></i>
        Reportes y Estadísticas
    </h2>
    <p class="lead">Selecciona el tipo de reporte que deseas generar para obtener información detallada</p>
</div>

<div class="row g-4 fade-in">
                <!-- Reporte de Labores -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/labores') ?>" class="report-card labores">
                        <div class="card-body text-center">
                            <div class="report-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <h4 class="card-title">Reporte de Labores</h4>
                            <p class="card-text">
                                Visualiza y analiza todas las labores realizadas por período, sector y tipo.
                            </p>
                            <div class="arrow-icon">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reporte de Insumos -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/insumos') ?>" class="report-card insumos">
                        <div class="card-body text-center">
                            <div class="report-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <h4 class="card-title">Reporte de Insumos</h4>
                            <p class="card-text">
                                Consulta el inventario, stock disponible y valor total de insumos.
                            </p>
                            <div class="arrow-icon">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reporte de Personal -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/personal') ?>" class="report-card personal">
                        <div class="card-body text-center">
                            <div class="report-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4 class="card-title">Reporte de Personal</h4>
                            <p class="card-text">
                                Revisa estadísticas de personal y sus labores asignadas.
                            </p>
                            <div class="arrow-icon">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Reporte de Productividad -->
                <div class="col-md-6 col-lg-3">
                    <a href="<?= base_url('/reportes/productividad') ?>" class="report-card productividad">
                        <div class="card-body text-center">
                            <div class="report-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h4 class="card-title">Productividad</h4>
                            <p class="card-text">
                                Analiza la productividad por sector, tipo de labor y período.
                            </p>
                            <div class="arrow-icon">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

<?= $this->endSection() ?>
