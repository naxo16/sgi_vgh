<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Viña Gran Hidalgo - SGI') ?></title>
    
    <!-- OWASP Top 10 A05: Content Security Policy & Security Meta -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' https://code.jquery.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self';">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="SAMEORIGIN">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta http-equiv="Permissions-Policy" content="camera=(), microphone=(), geolocation=(), payment=()">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <!-- Google Fonts: Playfair Display (Serif Elegante) & Source Sans Pro -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400&family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Custom Unified BEM Design System CSS (Nativo CSS3 - Reset 62.5% - Sin Bootstrap CSS) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css?v=' . (file_exists(FCPATH . 'assets/css/dashboard.css') ? filemtime(FCPATH . 'assets/css/dashboard.css') : time())) ?>">
    
    <!-- CSRF Token Meta (OWASP Top 10 A01/A04) -->
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?php helper('url'); ?>
    <!-- Backdrop oscuro para móvil (< 1024px) -->
    <div class="vgh-backdrop" id="sidebarBackdrop"></div>

    <!-- Barra Lateral Persistente Izquierda (BEM) -->
    <aside class="vgh-sidebar" id="sidebar">
        <div class="vgh-sidebar__header">
            <div class="vgh-sidebar__brand">
                <i class="fas fa-wine-glass-alt vgh-sidebar__logo-icon" title="Viña Gran Hidalgo"></i>
                <div class="vgh-sidebar__brand-text">
                    <h1 class="vgh-sidebar__title">Viña Gran Hidalgo</h1>
                    <p class="vgh-sidebar__subtitle">Gestión Integral</p>
                </div>
            </div>
            <button class="vgh-sidebar__toggle" id="sidebarToggleInside" type="button" aria-label="Cerrar menú lateral">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <nav class="vgh-sidebar__nav">
            <a href="<?= base_url('/menu') ?>" class="vgh-sidebar__link <?= (url_is('menu*') || url_is('')) ? 'vgh-sidebar__link--active' : '' ?>">
                <i class="fas fa-tachometer-alt vgh-sidebar__link-icon"></i>
                <span class="vgh-sidebar__text">Dashboard</span>
            </a>
            <a href="<?= base_url('/personal') ?>" class="vgh-sidebar__link <?= url_is('personal*') ? 'vgh-sidebar__link--active' : '' ?>">
                <i class="fas fa-users vgh-sidebar__link-icon"></i>
                <span class="vgh-sidebar__text">Trabajadores</span>
            </a>
            <a href="<?= base_url('/labores') ?>" class="vgh-sidebar__link <?= url_is('labores*') ? 'vgh-sidebar__link--active' : '' ?>">
                <i class="fas fa-seedling vgh-sidebar__link-icon"></i>
                <span class="vgh-sidebar__text">Cuaderno de Campo</span>
            </a>
            <a href="<?= base_url('/sectores') ?>" class="vgh-sidebar__link <?= url_is('sectores*') ? 'vgh-sidebar__link--active' : '' ?>">
                <i class="fas fa-map-marked-alt vgh-sidebar__link-icon"></i>
                <span class="vgh-sidebar__text">Sectores</span>
            </a>
            <a href="<?= base_url('/insumos') ?>" class="vgh-sidebar__link <?= url_is('insumos*') ? 'vgh-sidebar__link--active' : '' ?>">
                <i class="fas fa-boxes vgh-sidebar__link-icon"></i>
                <span class="vgh-sidebar__text">Insumos</span>
            </a>
            <a href="<?= base_url('/usuarios') ?>" class="vgh-sidebar__link <?= url_is('usuarios*') ? 'vgh-sidebar__link--active' : '' ?>">
                <i class="fas fa-user-shield vgh-sidebar__link-icon"></i>
                <span class="vgh-sidebar__text">Roles y Usuarios</span>
            </a>
        </nav>

        <div class="vgh-sidebar__footer">
            <div class="vgh-sidebar__status">
                <span class="vgh-sidebar__status-dot"></span>
                <span>SGI Conectado</span>
            </div>
        </div>
    </aside>

    <!-- Contenedor Principal (BEM) -->
    <div class="vgh-main" id="mainContent">
        <!-- Top Bar Unificada -->
        <header class="vgh-topbar">
            <div class="vgh-topbar__left">
                <!-- Botón hamburguesa institucional siempre visible a la izquierda -->
                <button class="vgh-topbar__toggle" id="sidebarToggle" type="button" aria-label="Alternar menú lateral">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="vgh-topbar__meta">
                    <h1 class="vgh-topbar__title"><?= esc($titulo ?? 'Dashboard') ?></h1>
                    <?php if (isset($subtitulo) && !empty($subtitulo)): ?>
                        <p class="vgh-topbar__subtitle"><?= esc($subtitulo) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="vgh-topbar__right">
                <div class="vgh-topbar__user">
                    <div class="vgh-topbar__avatar" title="<?= esc(session()->get('nombre_completo') ?? session()->get('username') ?? 'Usuario') ?>">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="vgh-topbar__user-info">
                        <span class="vgh-topbar__user-name"><?= esc(session()->get('nombre_completo') ?? session()->get('username') ?? 'Usuario') ?></span>
                        <span class="vgh-topbar__user-role"><?= esc(session()->get('nombre_rol') ?? 'Personal') ?></span>
                    </div>
                    <a href="<?= base_url('/logout') ?>" class="vgh-topbar__logout" title="Cerrar sesión">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="vgh-topbar__logout-text">Salir</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Área de Contenido Principal -->
        <main class="vgh-content">
            <!-- Breadcrumbs -->
            <?php if (isset($breadcrumb) && !empty($breadcrumb)): ?>
                <nav aria-label="breadcrumb">
                    <ol class="vgh-breadcrumb">
                        <li class="vgh-breadcrumb__item"><a href="<?= base_url('/menu') ?>" class="vgh-breadcrumb__link"><i class="fas fa-home me-1"></i>Inicio</a></li>
                        <?php foreach ($breadcrumb as $item): ?>
                            <?php if (isset($item['url'])): ?>
                                <li class="vgh-breadcrumb__item"><a href="<?= $item['url'] ?>" class="vgh-breadcrumb__link"><?= esc($item['title']) ?></a></li>
                            <?php else: ?>
                                <li class="vgh-breadcrumb__item vgh-breadcrumb__item--active"><?= esc($item['title']) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <!-- Mensajes Flash del Sistema -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="vgh-alert vgh-alert--success" role="alert">
                    <div>
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                    <button type="button" class="vgh-alert__close" onclick="this.parentElement.remove()" aria-label="Cerrar">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="vgh-alert vgh-alert--danger" role="alert">
                    <div>
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                    <button type="button" class="vgh-alert__close" onclick="this.parentElement.remove()" aria-label="Cerrar">&times;</button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="vgh-alert vgh-alert--danger" role="alert">
                    <div>
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Errores de validación:</strong>
                        <ul style="margin: 0.5rem 0 0 1.25rem;">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <button type="button" class="vgh-alert__close" onclick="this.parentElement.remove()" aria-label="Cerrar">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Contenido Inyectado por la Vista Hija -->
            <?= $this->renderSection('content') ?>
        </main>

        <!-- Footer Unificado -->
        <footer class="vgh-footer">
            <span>&copy; <?= date('Y') ?> <strong>Viña Gran Hidalgo</strong> &mdash; Sistema de Gestión Integral</span>
            <span><i class="fas fa-wine-bottle me-1"></i>VGH SGI v1.2</span>
        </footer>
    </div>

    <!-- Scripts Esenciales -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets/js/dashboard.js?v=' . (file_exists(FCPATH . 'assets/js/dashboard.js') ? filemtime(FCPATH . 'assets/js/dashboard.js') : time())) ?>"></script>

    <!-- Configuración AJAX CSRF, Manejo de Sesión y Utilidades UI Seguras (OWASP Top 10) -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        // OWASP Top 10 A07: Detección y redirección elegante ante sesiones expiradas
        $(document).ajaxError(function(event, jqXHR) {
            if (jqXHR.status === 401 || jqXHR.status === 403) {
                showAlert('Su sesión ha expirado o no tiene permisos suficientes. Redirigiendo...', 'error');
                setTimeout(() => {
                    window.location.href = '<?= base_url('/') ?>';
                }, 1500);
            }
        });
        
        // OWASP Top 10 A03: Renderizado DOM seguro sin inyección HTML
        function showAlert(message, type = 'success') {
            const alertClass = type === 'success' ? 'vgh-alert--success' : 'vgh-alert--danger';
            const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `vgh-alert ${alertClass} fade-in`;
            alertDiv.setAttribute('role', 'alert');

            const contentDiv = document.createElement('div');
            const icon = document.createElement('i');
            icon.className = `fas ${iconClass} me-2`;
            contentDiv.appendChild(icon);

            const msgSpan = document.createElement('span');
            msgSpan.textContent = String(message || '');
            contentDiv.appendChild(msgSpan);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'vgh-alert__close';
            closeBtn.setAttribute('aria-label', 'Cerrar');
            closeBtn.innerHTML = '&times;';
            closeBtn.onclick = function() { alertDiv.remove(); };

            alertDiv.appendChild(contentDiv);
            alertDiv.appendChild(closeBtn);

            const content = document.querySelector('.vgh-content');
            if (content) {
                content.insertAdjacentElement('afterbegin', alertDiv);
            }
        }
        
        function confirmDelete(url, message = '¿Está seguro de que desea eliminar este elemento?') {
            if (confirm(message)) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success) {
                            showAlert(response.message || 'Elemento eliminado con éxito', 'success');
                            setTimeout(() => location.reload(), 1200);
                        } else {
                            showAlert((response && response.message) ? response.message : 'No se pudo eliminar el registro', 'error');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status !== 401 && xhr.status !== 403) {
                            showAlert('Error al procesar la solicitud en el servidor', 'error');
                        }
                    }
                });
            }
        }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>