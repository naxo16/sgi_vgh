<?php 
// CRÍTICO: Cargar helper de autenticación explícitamente
helper('auth');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?= $titulo ?? 'VGH - Sistema de Gestión' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css?v=' . time()) ?>">
    
    <!-- CSRF Token Meta -->
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    
    <!-- Custom Styles Section -->
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <!-- Sidebar -->
    <!-- BUILD: <?= date('Y-m-d H:i:s') ?> - ROL: <?= session()->get('nombre_rol') ?? 'NO_SESSION' ?> -->
    <div class="sidebar" id="sidebar" data-version="<?= time() ?>">
        <div class="sidebar-header">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="logo-container">
                <i class="fas fa-wine-glass-alt logo-icon"></i>
                <div>
                    <h1 class="company-title">Viña Gran Hidalgo</h1>
                    <p class="company-subtitle">Sistema de Gestión Integral</p>
                    <!-- DEBUG ROL: <?= session()->get('nombre_rol') ?> -->
                </div>
            </div>
        </div>
        
        <nav class="sidebar-nav" data-rol="<?= session()->get('nombre_rol') ?? 'guest' ?>" data-build="<?= md5(time()) ?>">
            <!-- DEBUG: Información de sesión (solo visible en el código fuente) -->
            <!-- Rol actual: "<?= session()->get('nombre_rol') ?? 'NO DEFINIDO' ?>" -->
            <!-- User ID: <?= session()->get('user_id') ?? 'NO DEFINIDO' ?> -->
            <!-- Username: <?= session()->get('username') ?? 'NO DEFINIDO' ?> -->
            <!-- Helper auth cargado: <?= function_exists('puede_acceder') ? 'SI' : 'NO' ?> -->
            <!-- puede_acceder('dashboard'): <?= function_exists('puede_acceder') ? (puede_acceder('dashboard') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            <!-- puede_acceder('personal'): <?= function_exists('puede_acceder') ? (puede_acceder('personal') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            <!-- puede_acceder('labores'): <?= function_exists('puede_acceder') ? (puede_acceder('labores') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            <!-- puede_acceder('usuarios'): <?= function_exists('puede_acceder') ? (puede_acceder('usuarios') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            <!-- puede_acceder('sectores'): <?= function_exists('puede_acceder') ? (puede_acceder('sectores') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            <!-- puede_acceder('insumos'): <?= function_exists('puede_acceder') ? (puede_acceder('insumos') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            <!-- puede_acceder('reportes'): <?= function_exists('puede_acceder') ? (puede_acceder('reportes') ? 'SI' : 'NO') : 'FUNCTION NOT EXISTS' ?> -->
            
            <?php if (puede_acceder('dashboard')): ?>
            <div class="nav-item">
                <a href="<?= base_url('menu') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt nav-icon"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (puede_acceder('personal')): ?>
            <div class="nav-item">
                <a href="<?= base_url('personal') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'personal' ? 'active' : '' ?>">
                    <i class="fas fa-users nav-icon"></i>
                    <span class="nav-text">Trabajadores</span>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (puede_acceder('labores')): ?>
            <div class="nav-item">
                <a href="<?= base_url('labores') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'labores' ? 'active' : '' ?>">
                    <i class="fas fa-seedling nav-icon"></i>
                    <span class="nav-text">Cuaderno de Campo</span>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (puede_acceder('usuarios')): ?>
            <div class="nav-item">
                <a href="<?= base_url('usuarios') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'usuarios' ? 'active' : '' ?>">
                    <i class="fas fa-user-shield nav-icon"></i>
                    <span class="nav-text">Roles y Usuarios</span>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (puede_acceder('sectores')): ?>
            <div class="nav-item">
                <a href="<?= base_url('sectores') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'sectores' ? 'active' : '' ?>">
                    <i class="fas fa-map-marked-alt nav-icon"></i>
                    <span class="nav-text">Sectores</span>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (puede_acceder('insumos')): ?>
            <div class="nav-item">
                <a href="<?= base_url('insumos') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'insumos' ? 'active' : '' ?>">
                    <i class="fas fa-boxes nav-icon"></i>
                    <span class="nav-text">Insumos</span>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (puede_acceder('reportes')): ?>
            <div class="nav-item">
                <a href="<?= base_url('reportes') ?>" class="nav-link <?= ($seccion_activa ?? '') == 'reportes' ? 'active' : '' ?>">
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
            <h1 class="page-title" id="pageTitle"><?= $titulo ?? 'Página' ?></h1>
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

        <!-- Content Area -->
        <div class="dashboard-content">
        <!-- Content Area -->
        <div class="dashboard-content">
            <!-- Breadcrumb -->
            <?php if (isset($breadcrumb) && !empty($breadcrumb)): ?>
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url('/menu') ?>">Inicio</a></li>
                    <?php foreach ($breadcrumb as $item): ?>
                        <?php if (isset($item['url'])): ?>
                            <li class="breadcrumb-item"><a href="<?= $item['url'] ?>"><?= $item['title'] ?></a></li>
                        <?php else: ?>
                            <li class="breadcrumb-item active"><?= $item['title'] ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>
            <?php endif; ?>

            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Errores de validación:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Main Content Area -->
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Dashboard JS -->
    <script>
        // Bootstrap base URL
        window.BASE_URL = '<?= base_url('/') ?>'.replace(/\/+$/,'');
        
        // Toggle Sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            // Guardar preferencia
            localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
        }
        
        // Restaurar estado del sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            if (isCollapsed) {
                document.getElementById('sidebar').classList.add('collapsed');
                document.getElementById('mainContent').classList.add('expanded');
            }
            
            // SEGURIDAD: Verificar integridad del menú
            verificarMenuIntegridad();
        });
        
        // Función de seguridad: verificar que el menú corresponde al rol
        function verificarMenuIntegridad() {
            const nav = document.querySelector('.sidebar-nav');
            if (!nav) return;
            
            const rolActual = nav.getAttribute('data-rol');
            const cantidadItems = nav.querySelectorAll('.nav-item').length;
            
            // Log para debugging (remover en producción)
            console.log('🔒 Verificación de seguridad del menú:');
            console.log('   Rol: ' + rolActual);
            console.log('   Items visibles: ' + cantidadItems);
            
            // Validación específica por rol
            if (rolActual === 'Operario' && cantidadItems > 2) {
                console.warn('⚠️ ADVERTENCIA: Operario tiene más items de los permitidos');
                console.warn('   Esperado: 2 (Dashboard + Cuaderno de Campo)');
                console.warn('   Actual: ' + cantidadItems);
                console.warn('   Esto indica un problema de caché del navegador');
            }
            
            if (rolActual === 'Encargado de Inventario' && cantidadItems > 2) {
                console.warn('⚠️ ADVERTENCIA: Encargado de Inventario tiene más items de los permitidos');
                console.warn('   Esperado: 2 (Dashboard + Trabajadores)');
                console.warn('   Actual: ' + cantidadItems);
            }
        }
        
        // CSRF Token Setup
        function getCsrf() {
            return {
                name: $('meta[name="csrf-token-name"]').attr('content') || 'csrf_token',
                value: $('meta[name="csrf-token"]').attr('content') || ''
            };
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': getCsrf().value
            }
        });

        document.addEventListener('submit', function (e) {
            try {
                var form = e.target;
                if (!form || form.tagName !== 'FORM') return;
                var csrf = getCsrf();
                if (!csrf.name || !csrf.value) return;
                if (!form.querySelector('input[name="' + csrf.name + '"]')) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = csrf.name;
                    input.value = csrf.value;
                    form.appendChild(input);
                }
            } catch (err) {
                console.error('Error al inyectar CSRF en formulario:', err);
            }
        }, true);
        
        // Función para mostrar alertas
        function showAlert(message, type = 'success') {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            const alert = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <i class="fas ${icon} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            $('.dashboard-content').prepend(alert);
            
            // Auto-dismiss después de 5 segundos
            setTimeout(() => {
                $('.alert').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 5000);
        }
        
        // Función para confirmar eliminación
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
    
    <!-- Custom Scripts Section -->
    <?= $this->renderSection('scripts') ?>
</body>
</html>