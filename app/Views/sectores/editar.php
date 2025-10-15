<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Sector: <?= sanitize_output($sector['nombre_sector']) ?>
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/sectores/actualizar/' . ($sector['id_sector'] ?? ''), ['id' => 'formSector', 'class' => 'needs-validation', 'novalidate' => true]) ?>
                <?= csrf_field() ?>
                
                <div class="row">
                    <!-- Información Básica -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Información Básica
                        </h6>
                        
                        <div class="mb-3">
                            <label for="nombre_sector" class="form-label">
                                Nombre del Sector <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nombre_sector" name="nombre_sector" 
                                   required maxlength="100" value="<?= old('nombre_sector', $sector['nombre_sector'] ?? '') ?>">
                            <div class="invalid-feedback">
                                Por favor ingrese el nombre del sector.
                            </div>
                            <?php if (session('errors.nombre_sector')): ?>
                                <div class="text-danger small"><?= session('errors.nombre_sector') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="tipo_sector" class="form-label">
                                Tipo de Sector <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="tipo_sector" name="tipo_sector" required>
                                <option value="">Seleccione un tipo</option>
                                <option value="cultivo" <?= old('tipo_sector', $sector['tipo_sector'] ?? '') === 'cultivo' ? 'selected' : '' ?>>Cultivo</option>
                                <option value="pastoreo" <?= old('tipo_sector', $sector['tipo_sector'] ?? '') === 'pastoreo' ? 'selected' : '' ?>>Pastoreo</option>
                                <option value="forestal" <?= old('tipo_sector', $sector['tipo_sector'] ?? '') === 'forestal' ? 'selected' : '' ?>>Forestal</option>
                                <option value="infraestructura" <?= old('tipo_sector', $sector['tipo_sector'] ?? '') === 'infraestructura' ? 'selected' : '' ?>>Infraestructura</option>
                                <option value="otro" <?= old('tipo_sector', $sector['tipo_sector'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
                            </select>
                            <div class="invalid-feedback">
                                Por favor seleccione el tipo de sector.
                            </div>
                            <?php if (session('errors.tipo_sector')): ?>
                                <div class="text-danger small"><?= session('errors.tipo_sector') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="area_hectareas" class="form-label">
                                Área (hectáreas) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="area_hectareas" name="area_hectareas" 
                                       required min="0.01" max="10000" step="0.01" 
                                       value="<?= old('area_hectareas', $sector['area_hectareas'] ?? '') ?>">
                                <span class="input-group-text">ha</span>
                            </div>
                            <div class="invalid-feedback">
                                Por favor ingrese un área válida (0.01 - 10,000 ha).
                            </div>
                            <div class="form-text">
                                Ingrese el área en hectáreas (ejemplo: 2.5 para 2.5 hectáreas)
                            </div>
                            <?php if (session('errors.area_hectareas')): ?>
                                <div class="text-danger small"><?= session('errors.area_hectareas') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="ubicacion" class="form-label">
                                Ubicación/Coordenadas
                            </label>
                            <textarea class="form-control" id="ubicacion" name="ubicacion" rows="3" 
                                      maxlength="500" placeholder="Ej: Sector Norte, junto al canal principal. Coordenadas: -33.4569, -70.6483"><?= old('ubicacion', $sector['ubicacion'] ?? '') ?></textarea>
                            <div class="form-text">
                                Describa la ubicación del sector o incluya coordenadas GPS
                            </div>
                            <div class="text-end">
                                <small class="text-muted">
                                    <span id="ubicacionCount">0</span>/500 caracteres
                                </small>
                            </div>
                            <?php if (session('errors.ubicacion')): ?>
                                <div class="text-danger small"><?= session('errors.ubicacion') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Información Adicional -->
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-clipboard-list me-1"></i>
                            Información Adicional
                        </h6>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">
                                Descripción
                            </label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="4" 
                                      maxlength="1000" placeholder="Descripción detallada del sector, características especiales, etc."><?= old('descripcion', $sector['descripcion'] ?? '') ?></textarea>
                            <div class="text-end">
                                <small class="text-muted">
                                    <span id="descripcionCount">0</span>/1000 caracteres
                                </small>
                            </div>
                            <?php if (session('errors.descripcion')): ?>
                                <div class="text-danger small"><?= session('errors.descripcion') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estado del Sector</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" <?= old('is_active', $sector['is_active']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">
                                    <span class="badge bg-success" id="estadoLabel">Activo</span>
                                </label>
                            </div>
                            <div class="form-text">
                                Los sectores activos aparecerán disponibles para asignar labores
                            </div>
                            <?php if (!$sector['is_active']): ?>
                                <div class="alert alert-warning mt-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    <strong>Sector Inactivo:</strong> Este sector no aparecerá en las listas de selección para nuevas labores.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Estadísticas del sector -->
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-chart-bar text-info me-1"></i>
                                    Estadísticas del Sector
                                </h6>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <h6 class="text-primary"><?= $estadisticas['total_labores'] ?? 0 ?></h6>
                                        <small class="text-muted">Labores Registradas</small>
                                    </div>
                                    <div class="col-6">
                                        <h6 class="text-success"><?= $estadisticas['horas_trabajadas'] ?? 0 ?>h</h6>
                                        <small class="text-muted">Horas Trabajadas</small>
                                    </div>
                                </div>
                                <?php if (!empty($estadisticas['ultima_labor'])): ?>
                                <hr class="my-2">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Última labor: <?= date('d/m/Y', strtotime($estadisticas['ultima_labor'])) ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Información de auditoría -->
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-history me-1"></i>
                            Información de Registro
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Fecha de Creación:</label>
                                    <p class="form-control-plaintext">
                                        <?= isset($sector['created_at']) && $sector['created_at'] ? date('d/m/Y H:i:s', strtotime($sector['created_at'])) : 'No disponible' ?>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Última Actualización:</label>
                                        <p class="form-control-plaintext">
                                        <?= isset($sector['updated_at']) && $sector['updated_at'] ? date('d/m/Y H:i:s', strtotime($sector['updated_at'])) : 'No disponible' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <div>
                        <a href="<?= base_url('/sectores') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Volver a la Lista
                        </a>
                        <a href="<?= base_url('/sectores/ver/' . $sector['id_sector']) ?>" class="btn btn-outline-info">
                            <i class="fas fa-eye me-1"></i>
                            Ver Detalles
                        </a>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-danger" onclick="confirmarEliminacion()">
                            <i class="fas fa-trash me-1"></i>
                            Eliminar Sector
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Actualizar Sector
                        </button>
                    </div>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Contador de caracteres para ubicación
    const ubicacionTextarea = document.getElementById('ubicacion');
    const ubicacionCount = document.getElementById('ubicacionCount');
    
    ubicacionTextarea.addEventListener('input', function() {
        ubicacionCount.textContent = this.value.length;
    });
    
    // Contador de caracteres para descripción
    const descripcionTextarea = document.getElementById('descripcion');
    const descripcionCount = document.getElementById('descripcionCount');
    
    descripcionTextarea.addEventListener('input', function() {
        descripcionCount.textContent = this.value.length;
    });
    
    // Actualizar contadores iniciales
    ubicacionCount.textContent = ubicacionTextarea.value.length;
    descripcionCount.textContent = descripcionTextarea.value.length;
    
    // Switch de estado activo/inactivo
    const estadoSwitch = document.getElementById('is_active');
    const estadoLabel = document.getElementById('estadoLabel');
    
    // Establecer estado inicial
    updateEstadoLabel();
    
    estadoSwitch.addEventListener('change', updateEstadoLabel);
    
    function updateEstadoLabel() {
        if (estadoSwitch.checked) {
            estadoLabel.textContent = 'Activo';
            estadoLabel.className = 'badge bg-success';
        } else {
            estadoLabel.textContent = 'Inactivo';
            estadoLabel.className = 'badge bg-danger';
        }
    }
    
    // Validación del formulario
    const form = document.getElementById('formSector');
    
    form.addEventListener('submit', function(event) {
        // Normalize area decimal separator (allow users to input comma)
        const areaInput = document.getElementById('area_hectareas');
        if (areaInput && areaInput.value) {
            areaInput.value = areaInput.value.replace(',', '.');
        }

        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        } else {
            // Validaciones adicionales
            const area = parseFloat(document.getElementById('area_hectareas').value);
            
            if (area <= 0 || area > 10000) {
                event.preventDefault();
                mostrarAlerta('El área debe estar entre 0.01 y 10,000 hectáreas', 'error');
                return;
            }
            
            // Mostrar indicador de carga
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Actualizando...';
            submitBtn.disabled = true;
            
            // Restaurar botón si hay error (el formulario se enviará normalmente si es válido)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        }
        
        form.classList.add('was-validated');
    });
    
    // Validación en tiempo real del área
    const areaInput = document.getElementById('area_hectareas');
    areaInput.addEventListener('input', function() {
        const valor = parseFloat(this.value);
        
        if (valor <= 0) {
            this.setCustomValidity('El área debe ser mayor a 0');
        } else if (valor > 10000) {
            this.setCustomValidity('El área no puede ser mayor a 10,000 hectáreas');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Formatear área con decimales
    areaInput.addEventListener('blur', function() {
        if (this.value && !isNaN(this.value)) {
            this.value = parseFloat(this.value).toFixed(2);
        }
    });
    
    // Validación del nombre (sin caracteres especiales peligrosos)
    const nombreInput = document.getElementById('nombre_sector');
    nombreInput.addEventListener('input', function() {
        // Remover caracteres peligrosos
        this.value = this.value.replace(/[<>\"'&]/g, '');
        
        if (this.value.length < 2) {
            this.setCustomValidity('El nombre debe tener al menos 2 caracteres');
        } else {
            this.setCustomValidity('');
        }
    });
});

// Confirmar eliminación del sector
function confirmarEliminacion() {
    const nombreSector = '<?= addslashes($sector['nombre_sector']) ?>';
    const totalLabores = <?= $estadisticas['total_labores'] ?? 0 ?>;
    
    let mensaje = `¿Está seguro de que desea eliminar el sector "${nombreSector}"?\n\n`;
    
    if (totalLabores > 0) {
        mensaje += `ADVERTENCIA: Este sector tiene ${totalLabores} labor(es) registrada(s). `;
        mensaje += `Al eliminar el sector también se eliminarán todas las labores asociadas.\n\n`;
    }
    
    mensaje += 'Esta acción no se puede deshacer.';
    
    if (confirm(mensaje)) {
        // Crear formulario para enviar DELETE
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('/sectores/eliminar/' . $sector['id_sector']) ?>';
        
        // Agregar token CSRF
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '<?= csrf_token() ?>';
        csrfToken.value = '<?= csrf_hash() ?>';
        form.appendChild(csrfToken);
        
        // Agregar método DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Función para mostrar alertas
function mostrarAlerta(mensaje, tipo) {
    const alertaDiv = document.createElement('div');
    alertaDiv.className = `alert alert-${tipo === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertaDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const cardBody = document.querySelector('.card-body');
    cardBody.insertBefore(alertaDiv, cardBody.firstChild);
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        if (alertaDiv.parentNode) {
            alertaDiv.remove();
        }
    }, 5000);
}
</script>
<?= $this->endSection() ?>