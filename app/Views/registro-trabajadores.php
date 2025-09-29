<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registro de Trabajadores - Viña Gran Hidalgo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/registro-trabajadores.css') ?>">
</head>
<body>
  <!-- Elementos flotantes -->
  <div class="floating-elements">
    <i class="fas fa-hard-hat floating-element" style="left: 10%; animation-delay: 0s;"></i>
    <i class="fas fa-tools floating-element" style="left: 20%; animation-delay: 3s;"></i>
    <i class="fas fa-user-tie floating-element" style="left: 30%; animation-delay: 6s;"></i>
    <i class="fas fa-clipboard-list floating-element" style="left: 40%; animation-delay: 9s;"></i>
    <i class="fas fa-id-badge floating-element" style="left: 50%; animation-delay: 12s;"></i>
    <i class="fas fa-handshake floating-element" style="left: 60%; animation-delay: 15s;"></i>
    <i class="fas fa-award floating-element" style="left: 70%; animation-delay: 18s;"></i>
    <i class="fas fa-calendar-check floating-element" style="left: 80%; animation-delay: 21s;"></i>
    <i class="fas fa-user-plus floating-element" style="left: 90%; animation-delay: 24s;"></i>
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
                <p class="subtitle">Gestión de Recursos Humanos</p>
              </div>
            </div>
          </div>

          <!-- Formulario -->
          <div class="form-section">
            <h2 class="section-title">
              <i class="fas fa-user-hard-hat"></i>
              Registro de Trabajadores
            </h2>

            <div class="success-alert" id="successAlert">
              <i class="fas fa-check-circle"></i>
              <span>¡Trabajador registrado exitosamente en el sistema!</span>
            </div>

            <form id="workerForm">
              <div class="form-row">
                <div class="form-group">
                  <label for="nombreTrabajador" class="form-label">
                    <i class="fas fa-user"></i>
                    Nombre Completo
                  </label>
                  <input type="text" class="form-control" id="nombreTrabajador" 
                         placeholder="Ingrese nombre y apellidos completos" required>
                </div>
                <div class="form-group">
                  <label for="documento" class="form-label">
                    <i class="fas fa-id-card"></i>
                    Documento de Identidad
                  </label>
                  <input type="text" class="form-control" id="documento" 
                         placeholder="Ej: 12.345.678-9" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="fechaIngreso" class="form-label">
                    <i class="fas fa-calendar-plus"></i>
                    Fecha de Ingreso
                  </label>
                  <input type="date" class="form-control" id="fechaIngreso" required>
                </div>
                <div class="form-group">
                  <label for="tarea" class="form-label">
                    <i class="fas fa-tasks"></i>
                    Área de Trabajo
                  </label>
                  <select class="form-select" id="tarea" required>
                    <option value="" disabled selected>Seleccione un área</option>
                    <option value="viticultura">🍇 Viticultura</option>
                    <option value="poda">✂️ Poda Especializada</option>
                    <option value="riego">💧 Sistemas de Riego</option>
                    <option value="cosecha">🧺 Cosecha y Recolección</option>
                    <option value="vinificacion">🍷 Vinificación</option>
                    <option value="bodega">🏭 Operaciones de Bodega</option>
                    <option value="mantenimiento">🔧 Mantenimiento</option>
                    <option value="administrativo">📋 Administrativo</option>
                    <option value="turismo">🗺️ Turismo y Ventas</option>
                    <option value="seguridad">🛡️ Seguridad</option>
                    <option value="otro">📌 Otra área</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="telefono" class="form-label">
                    <i class="fas fa-phone"></i>
                    Teléfono de Contacto
                  </label>
                  <input type="tel" class="form-control" id="telefono" 
                         placeholder="+56 9 1234 5678">
                </div>
                <div class="form-group">
                  <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i>
                    Correo Electrónico
                  </label>
                  <input type="email" class="form-control" id="email" 
                         placeholder="trabajador@email.com">
                </div>
              </div>

              <div class="form-group">
                <label for="comentarios" class="form-label">
                  <i class="fas fa-sticky-note"></i>
                  Observaciones y Comentarios
                </label>
                <textarea class="form-control" id="comentarios" rows="4" 
                          placeholder="Experiencia previa, certificaciones, observaciones especiales, etc."></textarea>
              </div>

              <div class="btn-container">
                <button type="button" class="btn btn-custom btn-cancel" onclick="limpiarFormulario()">
                  <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-custom btn-search" data-bs-toggle="modal" data-bs-target="#searchModal">
                  <i class="fas fa-search me-2"></i>Buscar Trabajadores
                </button>
                <button type="submit" class="btn btn-custom btn-save">
                  <i class="fas fa-save me-2"></i>Registrar Trabajador
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="footer">
          <p>© 2025 Sistema de Gestión de Recursos Humanos - Viña Gran Hidalgo | Todos los derechos reservados</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de Búsqueda -->
  <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="searchModalLabel">
            <i class="fas fa-search me-2"></i>Base de Datos de Trabajadores
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Controles de búsqueda -->
          <div class="search-controls">
            <div class="row g-3">
              <div class="col-md-4">
                <label for="searchName" class="form-label">
                  <i class="fas fa-user me-1"></i>Buscar por nombre
                </label>
                <input type="text" class="form-control" id="searchName" 
                       placeholder="Nombre del trabajador...">
              </div>
              <div class="col-md-3">
                <label for="filterArea" class="form-label">
                  <i class="fas fa-filter me-1"></i>Filtrar por área
                </label>
                <select class="form-select" id="filterArea">
                  <option value="">Todas las áreas</option>
                  <option value="viticultura">Viticultura</option>
                  <option value="vinificacion">Vinificación</option>
                  <option value="administrativo">Administrativo</option>
                  <option value="mantenimiento">Mantenimiento</option>
                  <option value="turismo">Turismo</option>
                </select>
              </div>
              <div class="col-md-3">
                <label for="filterDate" class="form-label">
                  <i class="fas fa-calendar me-1"></i>Desde fecha
                </label>
                <input type="date" class="form-control" id="filterDate">
              </div>
              <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid gap-2">
                  <button class="btn btn-outline-secondary btn-sm" id="clearFilters">
                    <i class="fas fa-filter-circle-xmark me-1"></i>Limpiar
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Tabla de resultados -->
          <div class="table-container">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>
                    <i class="fas fa-user me-1"></i>Nombre Completo
                  </th>
                  <th>
                    <i class="fas fa-id-card me-1"></i>Documento
                  </th>
                  <th>
                    <i class="fas fa-calendar me-1"></i>Fecha Ingreso
                  </th>
                  <th>
                    <i class="fas fa-briefcase me-1"></i>Área
                  </th>
                  <th>
                    <i class="fas fa-phone me-1"></i>Contacto
                  </th>
                </tr>
              </thead>
              <tbody id="workersTable">
                <!-- Los datos se cargan dinámicamente -->
              </tbody>
            </table>
          </div>

          <div class="empty-state" id="emptyState" style="display: none;">
            <i class="fas fa-users-slash"></i>
            <h5>No se encontraron trabajadores</h5>
            <p class="text-muted">Intenta ajustar los filtros de búsqueda o registra un nuevo trabajador.</p>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i>Cerrar
          </button>
          <button type="button" class="btn btn-primary">
            <i class="fas fa-download me-1"></i>Exportar Lista
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/registro-trabajadores.js') ?>"></script>
</body>
</html>