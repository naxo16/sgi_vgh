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
    :root {
      --wine-primary: #722F37;
      --wine-secondary: #8B4A57;
      --wine-accent: #A67B5B;
      --vine-green: #4A6741;
      --vine-light: #7A8471;
      --gold-accent: #D4AF37;
      --cream: #FBF8F3;
      --deep-burgundy: #2D1B2E;
      --success-green: #27AE60;
      --warning-orange: #E67E22;
      --info-blue: #3498DB;
      --danger-red: #E74C3C;
      --sidebar-width: 280px;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Source Sans Pro', sans-serif;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      min-height: 100vh;
      overflow-x: hidden;
    }
    
    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sidebar-width);
      height: 100vh;
      background: linear-gradient(180deg, var(--wine-primary) 0%, var(--deep-burgundy) 100%);
      color: white;
      z-index: 1000;
      transition: all 0.3s ease;
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
    }
    
    .sidebar.collapsed {
      width: 70px;
    }
    
    .sidebar-header {
      padding: 1.5rem;
      text-align: center;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
    }
    
    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
    }
    
    .logo-icon {
      font-size: 2.5rem;
      color: var(--gold-accent);
      margin-right: 1rem;
      transition: all 0.3s ease;
    }
    
    .sidebar.collapsed .logo-icon {
      margin-right: 0;
      font-size: 2rem;
    }
    
    .company-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      font-weight: 700;
      margin: 0;
      transition: all 0.3s ease;
    }
    
    .sidebar.collapsed .company-title,
    .sidebar.collapsed .company-subtitle {
      display: none;
    }
    
    .company-subtitle {
      font-size: 0.8rem;
      opacity: 0.8;
      margin-top: 0.25rem;
    }
    
    .sidebar-toggle {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: rgba(255, 255, 255, 0.1);
      border: none;
      color: white;
      width: 35px;
      height: 35px;
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .sidebar-toggle:hover {
      background: rgba(255, 255, 255, 0.2);
    }
    
    .sidebar-nav {
      padding: 1rem 0;
    }
    
    .nav-item {
      margin-bottom: 0.5rem;
    }
    
    .nav-link {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .nav-link:hover,
    .nav-link.active {
      color: white;
      background: rgba(255, 255, 255, 0.1);
      transform: translateX(5px);
    }
    
    .nav-link::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      width: 4px;
      height: 100%;
      background: var(--gold-accent);
      transform: scaleY(0);
      transition: transform 0.3s ease;
    }
    
    .nav-link.active::before {
      transform: scaleY(1);
    }
    
    .nav-icon {
      font-size: 1.2rem;
      margin-right: 1rem;
      width: 20px;
      text-align: center;
    }
    
    .sidebar.collapsed .nav-link {
      justify-content: center;
      padding: 1rem;
    }
    
    .sidebar.collapsed .nav-text {
      display: none;
    }
    
    .sidebar.collapsed .nav-icon {
      margin-right: 0;
    }
    
    /* Main Content */
    .main-content {
      margin-left: var(--sidebar-width);
      transition: all 0.3s ease;
      min-height: 100vh;
    }
    
    .main-content.expanded {
      margin-left: 70px;
    }
    
    .top-bar {
      background: white;
      padding: 1rem 2rem;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    
    .page-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      color: var(--wine-primary);
      margin: 0;
    }
    
    .user-info {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    
    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--wine-primary), var(--gold-accent));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
    }
    
    .logout-btn {
      background: var(--danger-red);
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 25px;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .logout-btn:hover {
      background: #c0392b;
      color: white;
      transform: translateY(-2px);
    }
    
    /* Dashboard Content */
    .dashboard-content {
      padding: 2rem;
    }
    
    /* KPI Cards */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .kpi-card {
      background: white;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .kpi-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .kpi-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
    }
    
    .kpi-card.workers::before {
      background: linear-gradient(90deg, var(--info-blue), #2980B9);
    }
    
    .kpi-card.labors::before {
      background: linear-gradient(90deg, var(--success-green), #2ECC71);
    }
    
    .kpi-card.supplies::before {
      background: linear-gradient(90deg, var(--warning-orange), #F39C12);
    }
    
    .kpi-card.sectors::before {
      background: linear-gradient(90deg, var(--wine-primary), var(--wine-secondary));
    }
    
    .kpi-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }
    
    .kpi-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
    }
    
    .kpi-card.workers .kpi-icon {
      background: linear-gradient(135deg, var(--info-blue), #2980B9);
    }
    
    .kpi-card.labors .kpi-icon {
      background: linear-gradient(135deg, var(--success-green), #2ECC71);
    }
    
    .kpi-card.supplies .kpi-icon {
      background: linear-gradient(135deg, var(--warning-orange), #F39C12);
    }
    
    .kpi-card.sectors .kpi-icon {
      background: linear-gradient(135deg, var(--wine-primary), var(--wine-secondary));
    }
    
    .kpi-value {
      font-size: 2.5rem;
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 0.25rem;
    }
    
    .kpi-label {
      color: #7f8c8d;
      font-size: 0.9rem;
      margin-bottom: 0.5rem;
    }
    
    .kpi-change {
      font-size: 0.8rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.25rem;
    }
    
    .kpi-change.positive {
      color: var(--success-green);
    }
    
    .kpi-change.negative {
      color: var(--danger-red);
    }
    
    /* Charts Section */
    .charts-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 2rem;
      margin-bottom: 2rem;
    }
    
    .chart-card {
      background: white;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }
    
    .chart-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.3rem;
      color: var(--wine-primary);
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .chart-container {
      position: relative;
      height: 300px;
    }
    
    /* Recent Activity */
    .activity-section {
      background: white;
      border-radius: 15px;
      padding: 1.5rem;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }
    
    .activity-item {
      display: flex;
      align-items: center;
      padding: 1rem 0;
      border-bottom: 1px solid #ecf0f1;
    }
    
    .activity-item:last-child {
      border-bottom: none;
    }
    
    .activity-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 1rem;
      font-size: 1rem;
      color: white;
    }
    
    .activity-icon.labor {
      background: var(--success-green);
    }
    
    .activity-icon.worker {
      background: var(--info-blue);
    }
    
    .activity-icon.supply {
      background: var(--warning-orange);
    }
    
    .activity-content {
      flex: 1;
    }
    
    .activity-title {
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 0.25rem;
    }
    
    .activity-time {
      font-size: 0.8rem;
      color: #7f8c8d;
    }
    
    /* Module Cards */
    .modules-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }
    
    .module-card {
      background: white;
      border-radius: 15px;
      padding: 2rem;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      text-decoration: none;
      color: inherit;
      position: relative;
      overflow: hidden;
    }
    
    .module-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
      text-decoration: none;
      color: inherit;
    }
    
    .module-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
    }
    
    .module-card.workers::before {
      background: linear-gradient(90deg, var(--info-blue), #2980B9);
    }
    
    .module-card.labors::before {
      background: linear-gradient(90deg, var(--success-green), #2ECC71);
    }
    
    .module-card.users::before {
      background: linear-gradient(90deg, var(--wine-primary), var(--wine-secondary));
    }
    
    .module-card.supplies::before {
      background: linear-gradient(90deg, var(--warning-orange), #F39C12);
    }
    
    .module-card.reports::before {
      background: linear-gradient(90deg, var(--deep-burgundy), var(--wine-accent));
    }
    
    .module-header {
      display: flex;
      align-items: center;
      margin-bottom: 1rem;
    }
    
    .module-icon {
      width: 60px;
      height: 60px;
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      color: white;
      margin-right: 1rem;
    }
    
    .module-card.workers .module-icon {
      background: linear-gradient(135deg, var(--info-blue), #2980B9);
    }
    
    .module-card.labors .module-icon {
      background: linear-gradient(135deg, var(--success-green), #2ECC71);
    }
    
    .module-card.users .module-icon {
      background: linear-gradient(135deg, var(--wine-primary), var(--wine-secondary));
    }
    
    .module-card.supplies .module-icon {
      background: linear-gradient(135deg, var(--warning-orange), #F39C12);
    }
    
    .module-card.reports .module-icon {
      background: linear-gradient(135deg, var(--deep-burgundy), var(--wine-accent));
    }
    
    .module-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.4rem;
      font-weight: 700;
      color: #2c3e50;
      margin: 0;
    }
    
    .module-description {
      color: #7f8c8d;
      font-size: 0.95rem;
      line-height: 1.5;
      margin-bottom: 1rem;
    }
    
    .module-features {
      list-style: none;
      padding: 0;
    }
    
    .module-features li {
      color: #95a5a6;
      font-size: 0.85rem;
      margin-bottom: 0.25rem;
      display: flex;
      align-items: center;
    }
    
    .module-features li::before {
      content: "•";
      color: var(--gold-accent);
      margin-right: 0.5rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      
      .sidebar.mobile-open {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .charts-grid {
        grid-template-columns: 1fr;
      }
      
      .kpi-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      }
    }
    
    /* Animations */
    .fade-in {
      animation: fadeInUp 0.6s ease-out;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .slide-in {
      animation: slideInLeft 0.5s ease-out;
    }
    
    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
  </style>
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
        <a href="#" class="nav-link" onclick="showSection('workers')">
          <i class="fas fa-users nav-icon"></i>
          <span class="nav-text">Trabajadores</span>
        </a>
      </div>
      <div class="nav-item">
        <a href="#" class="nav-link" onclick="showSection('labors')">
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
        <a href="#" class="nav-link" onclick="showSection('supplies')">
          <i class="fas fa-boxes nav-icon"></i>
          <span class="nav-text">Insumos y Sectores</span>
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
        <span>Administrador</span>
        <a href="index.html" class="logout-btn">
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
          <div class="kpi-value">47</div>
          <div class="kpi-label">Trabajadores Activos</div>
          <div class="kpi-change positive">
            <i class="fas fa-arrow-up"></i>
            +3 este mes
          </div>
        </div>

        <div class="kpi-card labors">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-seedling"></i>
            </div>
          </div>
          <div class="kpi-value">156</div>
          <div class="kpi-label">Labores Registradas</div>
          <div class="kpi-change positive">
            <i class="fas fa-arrow-up"></i>
            +12 esta semana
          </div>
        </div>

        <div class="kpi-card supplies">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-boxes"></i>
            </div>
          </div>
          <div class="kpi-value">$2.4M</div>
          <div class="kpi-label">Insumos Consumidos</div>
          <div class="kpi-change negative">
            <i class="fas fa-arrow-down"></i>
            -5% vs mes anterior
          </div>
        </div>

        <div class="kpi-card sectors">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-map-marked-alt"></i>
            </div>
          </div>
          <div class="kpi-value">12</div>
          <div class="kpi-label">Sectores Activos</div>
          <div class="kpi-change positive">
            <i class="fas fa-arrow-up"></i>
            100% operativos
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
        
        <div class="activity-item">
          <div class="activity-icon labor">
            <i class="fas fa-seedling"></i>
          </div>
          <div class="activity-content">
            <div class="activity-title">Nueva labor registrada: Poda en Sector Norte</div>
            <div class="activity-time">Hace 2 horas - Juan Pérez</div>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon worker">
            <i class="fas fa-user-plus"></i>
          </div>
          <div class="activity-content">
            <div class="activity-title">Nuevo trabajador registrado: María González</div>
            <div class="activity-time">Hace 4 horas - Recursos Humanos</div>
          </div>
        </div>

        <div class="activity-item">
          <div class="activity-icon supply">
            <i class="fas fa-box"></i>
          </div>
          <div class="activity-content">
            <div class="activity-title">Consumo de insumos: Fertilizante orgánico</div>
            <div class="activity-time">Hace 6 horas - Sector Sur</div>
          </div>
        </div>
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

  <script src="<?= base_url('assets/js/dashboard.js') ?>"></script>
</body>
</html>