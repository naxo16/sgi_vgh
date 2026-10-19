<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-edit me-2"></i>
                    Editar Personal
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/personal/actualizar/' . $personal['id_personal'], ['class' => 'needs-validation', 'novalidate' => true]) ?>
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <!-- Información Personal -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user me-1"></i>
                                Información Personal
                            </h6>
                            
                            <div class="mb-3">
                                <label for="nombre_completo" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                                       value="<?= old('nombre_completo', $personal['nombre_completo']) ?>" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese el nombre completo.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="rut" class="form-label">RUT *</label>
                                <input type="text" class="form-control" id="rut" name="rut" 
                                       value="<?= old('rut', $personal['rut']) ?>" placeholder="12.345.678-9" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese un RUT válido.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" 
                                       value="<?= old('telefono', $personal['telefono']) ?>" placeholder="+56912345678">
                            </div>

                            <div class="mb-3">
                                <label for="fecha_ingreso" class="form-label">Fecha de Ingreso *</label>
                                <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" 
                                       value="<?= old('fecha_ingreso', $personal['fecha_ingreso']) ?>" required>
                                <div class="invalid-feedback">
                                    Por favor seleccione la fecha de ingreso.
                                </div>
                            </div>
                        </div>

                        <!-- Información Laboral -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-briefcase me-1"></i>
                                Información Laboral
                            </h6>

                            <div class="mb-3">
                                <label for="rol_id" class="form-label">Rol *</label>
                                <select class="form-select" id="rol_id" name="rol_id" required>
                                    <option value="">Seleccione un rol</option>
                                    <?php if (!empty($roles)): ?>
                                        <?php foreach ($roles as $rol): ?>
                                            <option value="<?= $rol['id_rol'] ?>" 
                                                    <?= (old('rol_id', $personal['rol_id']) == $rol['id_rol']) ? 'selected' : '' ?>>
                                                <?= sanitize_output($rol['nombre_rol']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Por favor seleccione un rol.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="tipo_contrato" class="form-label">Tipo de Contrato *</label>
                                <select class="form-select" id="tipo_contrato" name="tipo_contrato" required>
                                    <option value="">Seleccione tipo de contrato</option>
                                    <option value="Indefinido" <?= old('tipo_contrato', $personal['tipo_contrato']) == 'Indefinido' ? 'selected' : '' ?>>Indefinido</option>
                                    <option value="Plazo Fijo" <?= old('tipo_contrato', $personal['tipo_contrato']) == 'Plazo Fijo' ? 'selected' : '' ?>>Plazo Fijo</option>
                                    <option value="Por Obra" <?= old('tipo_contrato', $personal['tipo_contrato']) == 'Por Obra' ? 'selected' : '' ?>>Por Obra</option>
                                    <option value="Temporal" <?= old('tipo_contrato', $personal['tipo_contrato']) == 'Temporal' ? 'selected' : '' ?>>Temporal</option>
                                </select>
                                <div class="invalid-feedback">
                                    Por favor seleccione el tipo de contrato.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="sueldo" class="form-label">Sueldo *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="sueldo" name="sueldo" 
                                           value="<?= old('sueldo', $personal['sueldo']) ?>" min="0" step="1000" required>
                                </div>
                                <div class="invalid-feedback">
                                    Por favor ingrese el sueldo.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="is_active" class="form-label">Estado</label>
                                <select class="form-select" id="is_active" name="is_active">
                                    <option value="1" <?= old('is_active', $personal['is_active'] ?? '1') == '1' ? 'selected' : '' ?>>Activo</option>
                                    <option value="0" <?= old('is_active', $personal['is_active'] ?? '1') == '0' ? 'selected' : '' ?>>Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('/personal') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Volver
                        </a>
                        <div>
                            <a href="<?= base_url('/personal/ver/' . $personal['id_personal']) ?>" class="btn btn-info me-2">
                                <i class="fas fa-eye me-1"></i>
                                Ver Detalles
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Actualizar Personal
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
$(document).ready(function() {
    // Validación del formulario
    const form = document.querySelector('.needs-validation');
    
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        // Validar RUT
        const rutInput = document.getElementById('rut');
        const rut = rutInput.value.replace(/[^0-9kK]/g, '');
        
        if (!validarRut(rut)) {
            rutInput.setCustomValidity('RUT inválido');
            event.preventDefault();
            event.stopPropagation();
        } else {
            rutInput.setCustomValidity('');
        }
        
        form.classList.add('was-validated');
    });

    // Formatear RUT mientras se escribe
    $('#rut').on('input', function() {
        let rut = $(this).val().replace(/[^0-9kK]/g, '');
        if (rut.length > 1) {
            rut = rut.slice(0, -1).replace(/\B(?=(\d{3})+(?!\d))/g, '.') + '-' + rut.slice(-1);
        }
        $(this).val(rut);
    });

    // Formatear sueldo
    $('#sueldo').on('input', function() {
        let valor = $(this).val().replace(/[^\d]/g, '');
        $(this).val(valor);
    });

    // Validar teléfono
    $('#telefono').on('input', function() {
        let telefono = $(this).val().replace(/[^\d+]/g, '');
        $(this).val(telefono);
    });
});

// Función para validar RUT chileno
function validarRut(rut) {
    if (rut.length < 8 || rut.length > 9) return false;
    
    const dv = rut.slice(-1).toUpperCase();
    const numero = rut.slice(0, -1);
    
    let suma = 0;
    let multiplicador = 2;
    
    for (let i = numero.length - 1; i >= 0; i--) {
        suma += parseInt(numero[i]) * multiplicador;
        multiplicador = multiplicador === 7 ? 2 : multiplicador + 1;
    }
    
    const resto = suma % 11;
    let dvCalculado = 11 - resto;
    
    if (dvCalculado === 11) dvCalculado = '0';
    else if (dvCalculado === 10) dvCalculado = 'K';
    else dvCalculado = dvCalculado.toString();
    
    return dv === dvCalculado;
}
</script>
<?= $this->endSection() ?>