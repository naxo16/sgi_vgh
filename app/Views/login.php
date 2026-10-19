<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Acceso al Sistema - Viña Gran Hidalgo</title>
  
  <!-- OWASP Top 10 A05: Security Headers & CSP -->
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' data: https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https:; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self';">
  <meta http-equiv="X-Content-Type-Options" content="nosniff">
  <meta http-equiv="X-Frame-Options" content="SAMEORIGIN">
  <meta name="referrer" content="strict-origin-when-cross-origin">
  <meta http-equiv="Permissions-Policy" content="camera=(), microphone=(), geolocation=(), payment=()">

  <!-- CSRF Token Meta (OWASP Top 10 A01/A04) -->
  <meta name="csrf-token" content="<?= csrf_hash() ?>">

  <!-- Frame-busting contra Clickjacking (OWASP A01) -->
  <script>
    if (window.top !== window.self) {
      window.top.location = window.self.location;
    }
  </script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/login.css?v=' . (file_exists(FCPATH . 'assets/css/login.css') ? filemtime(FCPATH . 'assets/css/login.css') : time())) ?>">
</head>
<body>
  <!-- Fondo animado -->
  <div class="vineyard-background"></div>
  
  <!-- Partículas flotantes -->
  <div class="floating-particles">
    <i class="fas fa-wine-glass-alt particle wine-glass" style="left: 5%; animation-delay: 0s;"></i>
    <i class="fas fa-grape-cluster particle grape" style="left: 15%; animation-delay: 3s;"></i>
    <i class="fas fa-leaf particle leaf" style="left: 25%; animation-delay: 6s;"></i>
    <i class="fas fa-wine-bottle particle wine-glass" style="left: 35%; animation-delay: 9s;"></i>
    <i class="fas fa-seedling particle leaf" style="left: 45%; animation-delay: 12s;"></i>
    <i class="fas fa-wine-glass particle wine-glass" style="left: 55%; animation-delay: 15s;"></i>
    <i class="fas fa-grape-cluster particle grape" style="left: 65%; animation-delay: 18s;"></i>
    <i class="fas fa-leaf particle leaf" style="left: 75%; animation-delay: 21s;"></i>
    <i class="fas fa-wine-glass-alt particle wine-glass" style="left: 85%; animation-delay: 24s;"></i>
    <i class="fas fa-vine particle leaf" style="left: 95%; animation-delay: 27s;"></i>
  </div>

  <!-- Contenedor principal -->
  <div class="login-wrapper">
    <div class="login-container">
      <div class="glass-reflection"></div>
      
      <!-- Sección de branding -->
      <div class="brand-section">
        <div class="logo-container">
          <div class="logo-circle">
            <i class="fas fa-wine-glass-alt logo-icon"></i>
          </div>
        </div>
        <h1 class="brand-title">Viña Gran Hidalgo</h1>
        <p class="brand-subtitle">Sistema de Gestión Integral</p>
      </div>

      <!-- Formulario de login -->
      <form class="login-form" id="loginForm">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="usuario" class="form-label">
            <i class="fas fa-user"></i>
            Usuario
          </label>
          <div class="input-wrapper">
            <input type="text" class="form-control" id="usuario" 
                   placeholder="Ingrese su nombre de usuario" required autocomplete="username">
            <i class="fas fa-user input-icon"></i>
          </div>
        </div>

        <div class="form-group">
          <label for="clave" class="form-label">
            <i class="fas fa-lock"></i>
            Contraseña
          </label>
          <div class="input-wrapper">
            <input type="password" class="form-control" id="clave" 
                   placeholder="Ingrese su contraseña" required autocomplete="current-password">
            <i class="fas fa-lock input-icon"></i>
          </div>
        </div>

        <button type="submit" class="login-btn" id="loginBtn">
          <span class="btn-text">
            <i class="fas fa-sign-in-alt me-2"></i>
            Iniciar Sesión
          </span>
          <div class="spinner">
            <i class="fas fa-spinner fa-spin"></i>
          </div>
        </button>

        <!-- Mensaje de error -->
        <div class="error-message" id="errorMessage">
          <i class="fas fa-exclamation-triangle"></i>
          <span>Credenciales incorrectas. Verifique su usuario y contraseña.</span>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>© 2025 Sistema de Gestión Integral - Viña Gran Hidalgo | Todos los derechos reservados</p>
  </div>

  <script src="<?= base_url('assets/js/login.js?v=' . (file_exists(FCPATH . 'assets/js/login.js') ? filemtime(FCPATH . 'assets/js/login.js') : time())) ?>"></script>
</body>
</html>