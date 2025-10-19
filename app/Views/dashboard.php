<?php helper('auth'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title>Dashboard - Viña Gran Hidalgo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css?v=' . time()) ?>">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
      </button>
      <div class="logo-container">
        <i class="fas fa-wine-glass-alt logo-icon"></i>
        <div>
          <h1 class="company-title">Viña Gran Hidalgo</h1>
          <p class="company-subtitle">Sistema de Gestión Integral</p>
        </div>
      </div>
    </div>
    
    <nav class="sidebar-nav" data-rol="<?= session()->get('nombre_rol') ?? 'guest' ?>">
      <?php if (puede_acceder('dashboard')): ?>
      <div class="nav-item">
        <a href="<?= base_url('menu') ?>" class="nav-link active">
          <i class="fas fa-tachometer-alt nav-icon"></i>
          <span class="nav-text">Dashboard</span>
        </a>
      </div>
      <?php endif; ?>
      
      <?php if (puede_acceder('personal')): ?>
      <div class="nav-item">
        <a href="<?= base_url('personal') ?>" class="nav-link">
          <i class="fas fa-users nav-icon"></i>
          <span class="nav-text">Trabajadores</span>
        </a>
      </div>
      <?php endif; ?>
      
      <?php if (puede_acceder('labores')): ?>
      <div class="nav-item">
        <a href="<?= base_url('labores') ?>" class="nav-link">
          <i class="fas fa-seedling nav-icon"></i>
          <span class="nav-text">Cuaderno de Campo</span>
        </a>
      </div>
      <?php endif; ?>
      
      <?php if (puede_acceder('usuarios')): ?>
      <div class="nav-item">
        <a href="<?= base_url('usuarios') ?>" class="nav-link">
          <i class="fas fa-user-shield nav-icon"></i>
          <span class="nav-text">Roles y Usuarios</span>
        </a>
      </div>
      <?php endif; ?>
      
      <?php if (puede_acceder('sectores')): ?>
      <div class="nav-item">
        <a href="<?= base_url('sectores') ?>" class="nav-link">
          <i class="fas fa-map-marked-alt nav-icon"></i>
          <span class="nav-text">Sectores</span>
        </a>
      </div>
      <?php endif; ?>
      
      <?php if (puede_acceder('insumos')): ?>
      <div class="nav-item">
        <a href="<?= base_url('insumos') ?>" class="nav-link">
          <i class="fas fa-boxes nav-icon"></i>
          <span class="nav-text">Insumos</span>
        </a>
      </div>
      <?php endif; ?>
      
      <?php if (puede_acceder('reportes')): ?>
      <div class="nav-item">
        <a href="<?= base_url('reportes') ?>" class="nav-link">
          <i class="fas fa-chart-bar nav-icon"></i>
          <span class="nav-text">Reportes</span>
        </a>
      </div>
      <?php endif; ?>
    </nav>
  </div>

  <!-- Main Content -->
  <div class="main-content" id="mainContent">
    <!-- Top Bar -->
    <div class="top-bar">
      <h1 class="page-title" id="pageTitle">Dashboard Principal</h1>
      <div class="user-info">
        <div class="user-avatar">
          <i class="fas fa-user"></i>
        </div>
        <div class="user-details">
          <span class="user-name"><?= session()->get('nombre_usuario') ?? 'Usuario' ?></span>
          <small class="user-role"><?= session()->get('nombre_rol') ?? 'Usuario' ?></small>
        </div>
        <a href="<?= base_url('logout') ?>" class="logout-btn">
          <i class="fas fa-sign-out-alt me-1"></i>
          Salir
        </a>
      </div>
    </div>

    <!-- Dashboard Section -->
    <div id="dashboardSection" class="dashboard-content">
      <!-- KPI Cards -->
      <div class="kpi-grid fade-in">
        <div class="kpi-card workers">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-users"></i>
            </div>
          </div>
          <div class="kpi-value"><?= $estadisticas['trabajadores_activos'] ?></div>
          <div class="kpi-label">Trabajadores Activos</div>
          <div class="kpi-change <?= $estadisticas['cambio_trabajadores'] >= 0 ? 'positive' : 'negative' ?>">
            <i class="fas fa-arrow-<?= $estadisticas['cambio_trabajadores'] >= 0 ? 'up' : 'down' ?>"></i>
            <?= $estadisticas['cambio_trabajadores'] >= 0 ? '+' : '' ?><?= $estadisticas['cambio_trabajadores'] ?> este mes
          </div>
        </div>

        <div class="kpi-card labors">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-seedling"></i>
            </div>
          </div>
          <div class="kpi-value"><?= $estadisticas['labores_registradas'] ?></div>
          <div class="kpi-label">Labores Registradas</div>
          <div class="kpi-change <?= $estadisticas['cambio_labores'] >= 0 ? 'positive' : 'negative' ?>">
            <i class="fas fa-arrow-<?= $estadisticas['cambio_labores'] >= 0 ? 'up' : 'down' ?>"></i>
            <?= $estadisticas['cambio_labores'] >= 0 ? '+' : '' ?><?= number_format($estadisticas['cambio_labores'], 1) ?>% esta semana
          </div>
        </div>

        <div class="kpi-card supplies">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-boxes"></i>
            </div>
          </div>
          <div class="kpi-value">
            <?php 
            $valor = $estadisticas['insumos_consumidos'];
            if ($valor >= 1000000) {
                echo '$' . number_format($valor / 1000000, 1) . 'M';
            } elseif ($valor >= 1000) {
                echo '$' . number_format($valor / 1000, 1) . 'K';
            } else {
                echo '$' . number_format($valor, 0);
            }
            ?>
          </div>
          <div class="kpi-label">Insumos Consumidos</div>
          <div class="kpi-change <?= $estadisticas['cambio_insumos'] >= 0 ? 'negative' : 'positive' ?>">
            <i class="fas fa-arrow-<?= $estadisticas['cambio_insumos'] >= 0 ? 'up' : 'down' ?>"></i>
            <?= $estadisticas['cambio_insumos'] >= 0 ? '+' : '' ?><?= number_format($estadisticas['cambio_insumos'], 1) ?>% vs mes anterior
          </div>
        </div>

        <div class="kpi-card sectors">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-map-marked-alt"></i>
            </div>
          </div>
          <div class="kpi-value"><?= $estadisticas['sectores_activos'] ?></div>
          <div class="kpi-label">Sectores Activos</div>
          <div class="kpi-change positive">
            <i class="fas fa-arrow-up"></i>
            <?= $estadisticas['porcentaje_sectores'] ?>% operativos
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="charts-grid fade-in">
        <div class="chart-card">
          <h3 class="chart-title">
            <i class="fas fa-chart-line"></i>
            Labores por Sector (Últimos 30 días)
          </h3>
          <div class="chart-container">
            <canvas id="laborsChart"></canvas>
          </div>
        </div>

        <div class="chart-card">
          <h3 class="chart-title">
            <i class="fas fa-chart-pie"></i>
            Distribución de Personal
          </h3>
          <div class="chart-container">
            <canvas id="workersChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="activity-section fade-in">
        <h3 class="chart-title">
          <i class="fas fa-clock"></i>
          Actividad Reciente
        </h3>
        
        <?php if (!empty($actividadReciente)): ?>
          <?php foreach ($actividadReciente as $actividad): ?>
            <div class="activity-item">
              <div class="activity-icon <?= $actividad['tipo'] ?>">
                <i class="fas <?= $actividad['icono'] ?>"></i>
              </div>
              <div class="activity-content">
                <div class="activity-title"><?= esc($actividad['titulo']) ?></div>
                <div class="activity-time">
                  <?= esc($actividad['tiempo']) ?>
                  <?php if (!empty($actividad['responsable'])): ?>
                    - <?= esc($actividad['responsable']) ?>
                  <?php else: ?>
                    - <?= esc($actividad['subtitulo']) ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="activity-item">
            <div class="activity-icon labor">
              <i class="fas fa-info-circle"></i>
            </div>
            <div class="activity-content">
              <div class="activity-title">No hay actividad reciente</div>
              <div class="activity-time">Comienza registrando labores, personal o insumos</div>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Module Cards -->
      <div class="modules-grid fade-in">
        <?php if (puede_acceder('personal')): ?>
        <a href="<?= base_url('personal') ?>" class="module-card workers">
          <div class="module-header">
            <div class="module-icon">
              <i class="fas fa-users"></i>
            </div>
            <h3 class="module-title">Gestión de Trabajadores</h3>
          </div>
          <p class="module-description">
            Administra el personal de la viña con herramientas completas de gestión.
          </p>
          <ul class="module-features">
            <li>Registrar nuevos trabajadores</li>
            <li>Editar datos y contratos</li>
            <li>Ver historial laboral</li>
            <li>Control de asistencia</li>
          </ul>
        </a>
        <?php endif; ?>

        <?php if (puede_acceder('labores')): ?>
        <a href="<?= base_url('labores') ?>" class="module-card labors">
          <div class="module-header">
            <div class="module-icon">
              <i class="fas fa-seedling"></i>
            </div>
            <h3 class="module-title">Cuaderno de Campo</h3>
          </div>
          <p class="module-description">
            Registra y gestiona todas las labores agrícolas de manera eficiente.
          </p>
          <ul class="module-features">
            <li>Registrar labores diarias</li>
            <li>Asignar trabajadores y sectores</li>
            <li>Relacionar insumos utilizados</li>
            <li>Comentarios detallados</li>
          </ul>
        </a>
        <?php endif; ?>

        <?php if (puede_acceder('usuarios')): ?>
        <a href="<?= base_url('usuarios') ?>" class="module-card users">
          <div class="module-header">
            <div class="module-icon">
              <i class="fas fa-user-shield"></i>
            </div>
            <h3 class="module-title">Roles y Usuarios</h3>
          </div>
          <p class="module-description">
            Gestiona usuarios del sistema y sus permisos de acceso.
          </p>
          <ul class="module-features">
            <li>Crear usuarios del sistema</li>
            <li>Asignar roles y permisos</li>
            <li>Activar/desactivar usuarios</li>
            <li>Control de acceso</li>
          </ul>
        </a>
        <?php endif; ?>

        <?php if (puede_acceder('insumos')): ?>
        <a href="<?= base_url('insumos') ?>" class="module-card supplies">
          <div class="module-header">
            <div class="module-icon">
              <i class="fas fa-boxes"></i>
            </div>
            <h3 class="module-title">Insumos y Sectores</h3>
          </div>
          <p class="module-description">
            Administra inventario de insumos y gestiona sectores de trabajo.
          </p>
          <ul class="module-features">
            <li>Registrar insumos y materiales</li>
            <li>Gestionar sectores de la viña</li>
            <li>Control de inventario</li>
            <li>Seguimiento de consumos</li>
          </ul>
        </a>
        <?php endif; ?>

        <?php if (puede_acceder('reportes')): ?>
        <a href="<?= base_url('reportes') ?>" class="module-card reports">
          <div class="module-header">
            <div class="module-icon">
              <i class="fas fa-chart-bar"></i>
            </div>
            <h3 class="module-title">Reportes</h3>
          </div>
          <p class="module-description">
            Genera reportes detallados para análisis y toma de decisiones.
          </p>
          <ul class="module-features">
            <li>Reportes de labores por período</li>
            <li>Consumo de insumos</li>
            <li>Personal activo/inactivo</li>
            <li>Análisis de productividad</li>
          </ul>
        </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script>
    // Bootstrap base URL for front-end scripts
    window.BASE_URL = '<?= base_url('/') ?>'.replace(/\/+$/,'');
    
    // Datos dinámicos del dashboard
    window.dashboardData = {
      laboresPorSector: <?= json_encode($laboresPorSector) ?>,
      distribucionPersonal: <?= json_encode($distribucionPersonal) ?>
    };
  </script>
  <script src="<?= base_url('assets/js/dashboard.js') ?>"></script>
  <script>
    // Fallback: asegurar que las tarjetas del dashboard naveguen a su href
    // Usamos fase de captura y stopImmediatePropagation para priorizar esta navegación
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.module-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
          var href = card.getAttribute('href');
          if (href && href !== '#') {
            // Interrumpir cualquier manejador posterior y navegar inmediatamente
            try { e.stopImmediatePropagation(); } catch (err) { /* fallbacks si no disponible */ }
            e.preventDefault();
            window.location.href = href;
          }
        }, true); // useCapture = true
      });
    });
  </script>
</body>
</html>