<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Viña Gran Hidalgo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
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
    
    <nav class="sidebar-nav">
      <div class="nav-item">
        <a href="#" class="nav-link active" onclick="showSection('dashboard')">
          <i class="fas fa-tachometer-alt nav-icon"></i>
          <span class="nav-text">Dashboard</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="<?= base_url('/personal') ?>" class="nav-link" onclick="showSection('workers')">
          <i class="fas fa-users nav-icon"></i>
          <span class="nav-text">Trabajadores</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="<?= base_url('/labores') ?>" class="nav-link" onclick="showSection('labors')">
          <i class="fas fa-seedling nav-icon"></i>
          <span class="nav-text">Cuaderno de Campo</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="#" class="nav-link" onclick="showSection('users')">
          <i class="fas fa-user-shield nav-icon"></i>
          <span class="nav-text">Roles y Usuarios</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="<?= base_url('/sectores') ?>" class="nav-link" onclick="showSection('sectors')">
          <i class="fas fa-map-marked-alt nav-icon"></i>
          <span class="nav-text">Sectores</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="<?= base_url('/insumos') ?>" class="nav-link" onclick="showSection('supplies')">
          <i class="fas fa-boxes nav-icon"></i>
          <span class="nav-text">Insumos</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="#" class="nav-link" onclick="showSection('reports')">
          <i class="fas fa-chart-bar nav-icon"></i>
          <span class="nav-text">Reportes</span>
        </a>
      </div>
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
        <span><?= session()->get('nombre_usuario') ?? 'Usuario' ?></span>
        <a href="<?= base_url('/logout') ?>" class="logout-btn">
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
          <div class="kpi-value"><?= number_format($totalTrabajadores ?? 0) ?></div>
          <div class="kpi-label">Trabajadores Activos</div>
          <div class="kpi-change positive">
            <i class="fas fa-check-circle"></i>
            Dotación en terreno
          </div>
        </div>

        <div class="kpi-card labors">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-seedling"></i>
            </div>
          </div>
          <div class="kpi-value"><?= number_format($totalLabores ?? 0) ?></div>
          <div class="kpi-label">Labores Registradas</div>
          <div class="kpi-change positive">
            <i class="fas fa-arrow-up"></i>
            Trazabilidad histórica
          </div>
        </div>

        <div class="kpi-card supplies">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-boxes"></i>
            </div>
          </div>
          <div class="kpi-value">$<?= number_format(($totalConsumo ?? 0) / 1000000, 1) ?>M</div>
          <div class="kpi-label">Insumos Consumidos</div>
          <div class="kpi-change positive">
            <i class="fas fa-cubes"></i>
            <?= number_format($totalInsumos ?? 0) ?> insumos en stock
          </div>
        </div>

        <div class="kpi-card sectors">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-map-marked-alt"></i>
            </div>
          </div>
          <div class="kpi-value"><?= number_format($totalSectores ?? 0) ?></div>
          <div class="kpi-label">Sectores Activos</div>
          <div class="kpi-change positive">
            <i class="fas fa-check-circle"></i>
            100% operativos
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="charts-grid fade-in">
        <div class="chart-card">
          <h3 class="chart-title">
            <i class="fas fa-chart-line"></i>
            Labores Agrícolas por Período
          </h3>
          <div class="chart-container">
            <canvas id="laboresChart"></canvas>
          </div>
        </div>

        <div class="chart-card">
          <h3 class="chart-title">
            <i class="fas fa-chart-pie"></i>
            Distribución de Personal por Contrato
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
          Actividad Reciente en Terreno
        </h3>
        
        <?php if (!empty($actividadesRecientes)): ?>
          <?php foreach ($actividadesRecientes as $act): ?>
            <div class="activity-item">
              <div class="activity-icon labor">
                <i class="fas fa-seedling"></i>
              </div>
              <div class="activity-content">
                <div class="activity-title"><?= esc($act['tipo_labor']) ?> — <?= esc($act['nombre_sector'] ?? 'Sector General') ?></div>
                <div class="activity-time"><?= date('d/m/Y', strtotime($act['fecha_labor'])) ?> · <?= esc($act['nombre_completo'] ?? 'Personal asignado') ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted p-3">No hay actividades recientes registradas.</p>
        <?php endif; ?>
      </div>

      <!-- Module Cards -->
      <div class="modules-grid fade-in">
        <a href="registro-trabajadores.html" class="module-card workers">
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

        <a href="registro-labores.html" class="module-card labors">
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

        <a href="#" class="module-card users" onclick="showSection('users')">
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

        <a href="#" class="module-card supplies" onclick="showSection('supplies')">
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

        <a href="#" class="module-card reports" onclick="showSection('reports')">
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
      </div>
    </div>

    <!-- Workers Section (placeholder) -->
    <div id="workersSection" class="dashboard-content" style="display: none;">
      <div class="fade-in">
        <h2>Gestión de Trabajadores</h2>
        <p>Módulo en desarrollo. Por ahora, puedes usar el <a href="registro-trabajadores.html">formulario de registro</a>.</p>
      </div>
    </div>

    <!-- Other sections (placeholders) -->
    <div id="laborsSection" class="dashboard-content" style="display: none;">
      <div class="fade-in">
        <h2>Cuaderno de Campo</h2>
        <p>Módulo en desarrollo. Por ahora, puedes usar el <a href="registro-labores.html">formulario de registro</a>.</p>
      </div>
    </div>

    <div id="usersSection" class="dashboard-content" style="display: none;">
      <div class="fade-in">
        <h2>Gestión de Roles y Usuarios</h2>
        <p>Módulo en desarrollo. Próximamente disponible.</p>
      </div>
    </div>

    <div id="suppliesSection" class="dashboard-content" style="display: none;">
      <div class="fade-in">
        <h2>Gestión de Insumos y Sectores</h2>
        <p>Módulo en desarrollo. Próximamente disponible.</p>
      </div>
    </div>

    <div id="reportsSection" class="dashboard-content" style="display: none;">
      <div class="fade-in">
        <h2>Sistema de Reportes</h2>
        <p>Módulo en desarrollo. Próximamente disponible.</p>
      </div>
    </div>
  </div>

  <script>
    window.dashboardData = {
      laboresLabels: <?= json_encode($chartLaboresLabels ?? []) ?>,
      laboresData: <?= json_encode($chartLaboresData ?? []) ?>,
      workersLabels: <?= json_encode($chartWorkersLabels ?? []) ?>,
      workersData: <?= json_encode($chartWorkersData ?? []) ?>
    };
  </script>
  <script src="<?= base_url('assets/js/dashboard.js') ?>"></script>
</body>
</html>