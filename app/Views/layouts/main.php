<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Viña Gran Hidalgo - SGI') ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts: Playfair Display (Serif Elegante) & Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400&family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Custom Unified Design System CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    
    <!-- CSRF Token Meta -->
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?php helper('url'); ?>
    <!-- Backdrop oscuro para móvil -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Barra Lateral Persistente Izquierda -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <i class="fas fa-wine-glass-alt logo-icon"></i>
                <div class="logo-text">
                    <h1 class="company-title">Viña Gran Hidalgo</h1>
                    <p class="company-subtitle">Sistema de Gestión Integral</p>
                </div>
            </div>
            <!-- Botón cerrar solo visible en móviles dentro del drawer -->
            <button class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn" aria-label="Cerrar navegación">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="<?= base_url('/menu') ?>" class="nav-link <?= (url_is('menu*') || url_is('')) ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('/personal') ?>" class="nav-link <?= url_is('personal*') ? 'active' : '' ?>">
                    <i class="fas fa-users nav-icon"></i>
                    <span class="nav-text">Trabajadores</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('/labores') ?>" class="nav-link <?= url_is('labores*') ? 'active' : '' ?>">
                    <i class="fas fa-seedling nav-icon"></i>
                    <span class="nav-text">Cuaderno de Campo</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('/sectores') ?>" class="nav-link <?= url_is('sectores*') ? 'active' : '' ?>">
                    <i class="fas fa-map-marked-alt nav-icon"></i>
                    <span class="nav-text">Sectores</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('/insumos') ?>" class="nav-link <?= url_is('insumos*') ? 'active' : '' ?>">
                    <i class="fas fa-boxes nav-icon"></i>
                    <span class="nav-text">Insumos</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('/usuarios') ?>" class="nav-link <?= url_is('usuarios*') ? 'active' : '' ?>">
                    <i class="fas fa-user-shield nav-icon"></i>
                    <span class="nav-text">Roles y Usuarios</span>
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="system-status">
                <span class="status-indicator online"></span>
                <span class="status-text">SGI Conectado</span>
            </div>
        </div>
    </aside>

    <!-- Contenedor Principal -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar Unificada -->
        <header class="top-bar">
            <div class="top-bar-left">
                <!-- Botón hamburguesa institucional siempre visible a la izquierda -->
                <button class="hamburger-btn" id="sidebarToggle" type="button" aria-label="Alternar menú lateral">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-header-info">
                    <h1 class="page-title"><?= esc($titulo ?? 'Dashboard') ?></h1>
                    <?php if (isset($subtitulo) && !empty($subtitulo)): ?>
                        <p class="page-subtitle d-none d-md-block"><?= esc($subtitulo) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="top-bar-right">
                <div class="user-profile">
                    <div class="user-avatar" title="<?= esc(session()->get('nombre_completo') ?? session()->get('username') ?? 'Usuario') ?>">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-details d-none d-sm-block">
                        <span class="user-name"><?= esc(session()->get('nombre_completo') ?? session()->get('username') ?? 'Usuario') ?></span>
                        <span class="user-role"><?= esc(session()->get('nombre_rol') ?? 'Personal') ?></span>
                    </div>
                    <a href="<?= base_url('/logout') ?>" class="logout-btn" title="Cerrar sesión">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="d-none d-md-inline ms-1">Salir</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Área de Contenido -->
        <main class="page-body">
            <!-- Breadcrumbs -->
            <?php if (isset($breadcrumb) && !empty($breadcrumb)): ?>
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb custom-breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('/menu') ?>"><i class="fas fa-home me-1"></i>Inicio</a></li>
                        <?php foreach ($breadcrumb as $item): ?>
                            <?php if (isset($item['url'])): ?>
                                <li class="breadcrumb-item"><a href="<?= $item['url'] ?>"><?= esc($item['title']) ?></a></li>
                            <?php else: ?>
                                <li class="breadcrumb-item active"><?= esc($item['title']) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <!-- Mensajes Flash del Sistema -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show custom-alert" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show custom-alert" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Errores de validación:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Contenido Inyectado por la Vista Hija -->
            <?= $this->renderSection('content') ?>
        </main>

        <!-- Footer Unificado -->
        <footer class="app-footer">
            <div class="container-fluid d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <span>&copy; <?= date('Y') ?> <strong>Viña Gran Hidalgo</strong> &mdash; Sistema de Gestión Integral</span>
                <span class="text-muted mt-2 mt-sm-0"><i class="fas fa-wine-bottle me-1"></i>VGH SGI v1.2</span>
            </div>
        </footer>
    </div>

    <!-- Scripts Esenciales -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/dashboard.js') ?>"></script>

    <!-- Configuración AJAX CSRF -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        function showAlert(message, type = 'success') {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show custom-alert" role="alert">
                    <i class="fas ${icon} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('.page-body').prepend(alertHtml);
        }
        
        function confirmDelete(url, message = '¿Está seguro de que desea eliminar este elemento?') {
            if (confirm(message)) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            showAlert(response.message, 'success');
                            setTimeout(() => location.reload(), 1500);
                        } else {
                            showAlert(response.message, 'error');
                        }
                    },
                    error: function() {
                        showAlert('Error al procesar la solicitud', 'error');
                    }
                });
            }
        }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>