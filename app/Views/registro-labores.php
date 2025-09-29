<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registro de Labores - Viña Gran Hidalgo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/registro-labores.css') ?>">

</head>
<body>
  <!-- Hojas flotantes -->
  <div class="floating-leaves">
    <i class="fas fa-leaf leaf" style="left: 10%; animation-delay: 0s;"></i>
    <i class="fas fa-leaf leaf" style="left: 20%; animation-delay: 2s;"></i>
    <i class="fas fa-leaf leaf" style="left: 30%; animation-delay: 4s;"></i>
    <i class="fas fa-leaf leaf" style="left: 40%; animation-delay: 6s;"></i>
    <i class="fas fa-leaf leaf" style="left: 50%; animation-delay: 8s;"></i>
    <i class="fas fa-leaf leaf" style="left: 60%; animation-delay: 10s;"></i>
    <i class="fas fa-leaf leaf" style="left: 70%; animation-delay: 12s;"></i>
    <i class="fas fa-leaf leaf" style="left: 80%; animation-delay: 14s;"></i>
    <i class="fas fa-leaf leaf" style="left: 90%; animation-delay: 16s;"></i>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="main-card fade-in">
          <!-- Header -->
          <div class="card-header">
            <a href="#" class="back-btn">
              <i class="fas fa-arrow-left me-2"></i>Volver
            </a>
            <div class="logo-container">
              <i class="fas fa-wine-glass-alt logo-icon"></i>
              <div>
                <h1 class="company-title">Viña Gran Hidalgo</h1>
                <p class="subtitle">Excellence in Winemaking</p>
              </div>
            </div>
          </div>

          <!-- Formulario -->
          <div class="form-section">
            <h2 class="section-title">
              <i class="fas fa-seedling me-2"></i>
              Registro de Labores Agrícolas
            </h2>

            <div class="success-alert" id="successAlert">
              <i class="fas fa-check-circle"></i>
              <span>¡Labor registrada exitosamente en el cuaderno de campo!</span>
            </div>

            <form id="laborForm">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="fechaLabor" class="form-label">
                      <i class="fas fa-calendar-alt"></i>
                      Fecha de la Labor
                    </label>
                    <input type="date" class="form-control" id="fechaLabor" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="actividad" class="form-label">
                      <i class="fas fa-tasks"></i>
                      Tipo de Actividad
                    </label>
                    <select class="form-select" id="actividad" required>
                      <option value="" disabled selected>Seleccione una actividad</option>
                      <option value="poda">🌿 Poda</option>
                      <option value="riego">💧 Riego</option>
                      <option value="fertilizacion">🌱 Fertilización</option>
                      <option value="cosecha">🍇 Cosecha</option>
                      <option value="fumigacion">🌿 Fumigación/Tratamiento</option>
                      <option value="deshoje">🍃 Deshoje</option>
                      <option value="arado">🚜 Arado/Laboreo</option>
                      <option value="otro">📋 Otra actividad</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="sector" class="form-label">
                      <i class="fas fa-map-marked-alt"></i>
                      Sector o Parcela
                    </label>
                    <input type="text" class="form-control" id="sector" 
                           placeholder="Ej: Sector Norte, Parcela A-3, Terraza Superior">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="trabajador" class="form-label">
                      <i class="fas fa-user-tie"></i>
                      Trabajador Responsable
                    </label>
                    <input type="text" class="form-control" id="trabajador" 
                           placeholder="Nombre completo del responsable">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="comentarios" class="form-label">
                  <i class="fas fa-sticky-note"></i>
                  Observaciones y Comentarios
                </label>
                <textarea class="form-control" id="comentarios" rows="4" 
                          placeholder="Describa detalles de la labor realizada, condiciones climáticas, resultados observados, etc."></textarea>
              </div>

              <div class="btn-container">
                <button type="button" class="btn btn-custom btn-cancel" onclick="limpiarFormulario()">
                  <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <button type="submit" class="btn btn-custom btn-save">
                  <i class="fas fa-save me-2"></i>Guardar Registro
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="footer">
          <p>© 2025 Sistema de Registros Agrícolas - Viña Gran Hidalgo | Todos los derechos reservados</p>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/registro-labores.js') ?>"></script>
</body>
</html>