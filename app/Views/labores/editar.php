<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Labor
                </h5>
            </div>
            <div class="card-body">
                <?= form_open('/labores/actualizar/' . $labor['id_labor'], ['class' => 'needs-validation', 'novalidate' => true, 'id' => 'form_labor']) ?>
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <!-- Información Básica -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-1"></i>
                                Información Básica
                            </h6>
                            
                            <div class="mb-3">
                                <label for="fecha_labor" class="form-label">Fecha de Labor *</label>
                                <input type="date" class="form-control" id="fecha_labor" name="fecha_labor" 
                                       value="<?= old('fecha_labor', $labor['fecha_labor']) ?>" required>
                                <div class="invalid-feedback">
                                    Por favor seleccione la fecha de la labor.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="personal_id" class="form-label">Personal Asignado *</label>
                                <select class="form-select" id="personal_id" name="personal_id" required>
                                    <option value="">Seleccione personal</option>
                                    <?php if (!empty($personal)): ?>
                                        <?php foreach ($personal as $p): ?>
                                            <option value="<?= $p['id_personal'] ?>" 
                                                    <?= (old('personal_id', $labor['id_personal'] ?? $labor['personal_id'] ?? '') == $p['id_personal']) ? 'selected' : '' ?>>
                                                <?= sanitize_output($p['nombre_completo']) ?> - <?= sanitize_output($p['nombre_rol'] ?? 'Sin rol') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Por favor seleccione el personal.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="sector_id" class="form-label">Sector *</label>
                                <select class="form-select" id="sector_id" name="sector_id" required>
                                    <option value="">Seleccione sector</option>
                                    <?php if (!empty($sectores)): ?>
                                        <?php foreach ($sectores as $sector): ?>
                                            <option value="<?= $sector['id_sector'] ?>" 
                                                    <?= (old('sector_id', $labor['id_sector'] ?? $labor['sector_id'] ?? '') == $sector['id_sector']) ? 'selected' : '' ?>>
                                                <?= sanitize_output($sector['nombre_sector']) ?>
                                                <?php if (!empty($sector['ubicacion'])): ?>
                                                    - <?= sanitize_output($sector['ubicacion']) ?>
                                                <?php endif; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <div class="invalid-feedback">
                                    Por favor seleccione el sector.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="horas_trabajadas" class="form-label">Horas Trabajadas *</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="horas_trabajadas" name="horas_trabajadas" 
                                           value="<?= old('horas_trabajadas', $labor['horas_trabajadas']) ?>" min="0.5" max="12" step="0.5" required>
                                    <span class="input-group-text">horas</span>
                                </div>
                                <div class="invalid-feedback">
                                    Por favor ingrese las horas trabajadas (0.5 - 12 horas).
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="is_active" class="form-label">Estado</label>
                                <select class="form-select" id="is_active" name="is_active">
                                    <option value="1" <?= old('is_active', $labor['is_active']) == '1' ? 'selected' : '' ?>>Activa</option>
                                    <option value="0" <?= old('is_active', $labor['is_active']) == '0' ? 'selected' : '' ?>>Inactiva</option>
                                </select>
                            </div>
                        </div>

                        <!-- Descripción de la Labor -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-clipboard-list me-1"></i>
                                Descripción de la Labor
                            </h6>

                            <div class="mb-3">
                                <label for="descripcion_labor" class="form-label">Descripción Detallada *</label>
                                <textarea class="form-control" id="descripcion_labor" name="descripcion_labor" 
                                          rows="4" required placeholder="Describa detalladamente la labor realizada..."><?= old('descripcion_labor', $labor['descripcion_labor']) ?></textarea>
                                <div class="invalid-feedback">
                                    Por favor describa la labor realizada.
                                </div>
                                <div class="form-text">
                                    <span id="contador_caracteres">0</span>/500 caracteres
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="observaciones" class="form-label">Observaciones</label>
                                <textarea class="form-control" id="observaciones" name="observaciones" 
                                          rows="3" placeholder="Observaciones adicionales, problemas encontrados, etc."><?= old('observaciones', $labor['observaciones']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="clima_adverso" name="clima_adverso" 
                                           value="1" <?= old('clima_adverso', $labor['clima_adverso']) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="clima_adverso">
                                        <i class="fas fa-cloud-rain me-1"></i>
                                        Condiciones climáticas adversas
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Insumos Utilizados -->
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-boxes me-1"></i>
                                Insumos Utilizados
                            </h6>
                            
                            <div class="mb-3">
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="agregarInsumo()">
                                    <i class="fas fa-plus me-1"></i>
                                    Agregar Insumo
                                </button>
                            </div>

                            <div id="contenedor_insumos">
                                <!-- Los insumos existentes se cargarán aquí -->
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('/labores') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Volver
                        </a>
                        <div>
                            <a href="<?= base_url('/labores/ver/' . $labor['id_labor']) ?>" class="btn btn-info me-2">
                                <i class="fas fa-eye me-1"></i>
                                Ver Detalles
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Actualizar Labor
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
let contadorInsumos = 0;
let insumosDisponibles = [];
let insumosExistentes = <?= json_encode($insumos_labor ?? []) ?>;

$(document).ready(function() {
    // Cargar insumos disponibles
    cargarInsumos();
    
    // Cargar insumos existentes
    cargarInsumosExistentes();
    
    // Validación del formulario
    const form = document.querySelector('.needs-validation');
    
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });

    // Contador de caracteres para descripción
    const descripcion = $('#descripcion_labor');
    $('#contador_caracteres').text(descripcion.val().length);
    
    descripcion.on('input', function() {
        const longitud = $(this).val().length;
        $('#contador_caracteres').text(longitud);
        
        if (longitud > 500) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Validar fecha (no puede ser futura)
    $('#fecha_labor').on('change', function() {
        const fechaSeleccionada = new Date($(this).val());
        const hoy = new Date();
        hoy.setHours(23, 59, 59, 999); // Final del día
        
        if (fechaSeleccionada > hoy) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').text('La fecha no puede ser futura.');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
});

function cargarInsumos() {
    $.get('<?= base_url('/insumos/listar') ?>', function(data) {
        if (data.success && data.data) {
            insumosDisponibles = data.data;
        }
    }).fail(function() {
        console.error('Error al cargar insumos');
    });
}

function cargarInsumosExistentes() {
    if (insumosExistentes && insumosExistentes.length > 0) {
        insumosExistentes.forEach(function(insumo) {
            agregarInsumoExistente(insumo);
        });
    }
}

function agregarInsumoExistente(insumo) {
    const insumoHtml = `
        <div class="card mb-3 insumo-item" id="insumo_${contadorInsumos}">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Insumo</label>
                        <select class="form-select" name="insumos[${contadorInsumos}][insumo_id]" required>
                            <option value="${insumo.insumo_id}" selected>
                                ${insumo.nombre_insumo} (Stock: ${insumo.stock_actual} ${insumo.unidad_medida})
                            </option>
                        </select>
                        <input type="hidden" name="insumos[${contadorInsumos}][id_labor_insumo]" value="${insumo.id_labor_insumo || ''}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantidad Utilizada</label>
                        <input type="number" class="form-control" name="insumos[${contadorInsumos}][cantidad_utilizada]" 
                               value="${insumo.cantidad_utilizada}" min="0.01" step="0.01" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Unidad</label>
                        <input type="text" class="form-control unidad-medida" value="${insumo.unidad_medida}" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarInsumo(${contadorInsumos})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    $('#contenedor_insumos').append(insumoHtml);
    contadorInsumos++;
}

function agregarInsumo() {
    if (insumosDisponibles.length === 0) {
        showAlert('No hay insumos disponibles', 'warning');
        return;
    }

    const insumoHtml = `
        <div class="card mb-3 insumo-item" id="insumo_${contadorInsumos}">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Insumo</label>
                        <select class="form-select" name="insumos[${contadorInsumos}][insumo_id]" required>
                            <option value="">Seleccione insumo</option>
                            ${insumosDisponibles.map(insumo => 
                                `<option value="${insumo.id_insumo}" data-unidad="${insumo.unidad_medida}" data-stock="${insumo.stock_actual}">
                                    ${insumo.nombre_insumo} (Stock: ${insumo.stock_actual} ${insumo.unidad_medida})
                                </option>`
                            ).join('')}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantidad Utilizada</label>
                        <input type="number" class="form-control" name="insumos[${contadorInsumos}][cantidad_utilizada]" 
                               min="0.01" step="0.01" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Unidad</label>
                        <input type="text" class="form-control unidad-medida" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarInsumo(${contadorInsumos})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;

    $('#contenedor_insumos').append(insumoHtml);

    // Event listener para actualizar unidad de medida y validar stock
    $(`#insumo_${contadorInsumos} select`).on('change', function() {
        const opcionSeleccionada = $(this).find('option:selected');
        const unidad = opcionSeleccionada.data('unidad');
        const stock = opcionSeleccionada.data('stock');
        
        const contenedor = $(this).closest('.insumo-item');
        contenedor.find('.unidad-medida').val(unidad || '');
        
        const inputCantidad = contenedor.find('input[type="number"]');
        inputCantidad.attr('max', stock);
        inputCantidad.attr('placeholder', `Máx: ${stock}`);
    });

    contadorInsumos++;
}

function eliminarInsumo(id) {
    $(`#insumo_${id}`).remove();
}

// Validación adicional antes del envío
$('#form_labor').on('submit', function(e) {
    let valido = true;
    
    // Validar que las cantidades no excedan el stock
    $('.insumo-item').each(function() {
        const select = $(this).find('select');
        const input = $(this).find('input[type="number"]');
        
        if (select.val() && input.val()) {
            const stock = select.find('option:selected').data('stock');
            const cantidad = parseFloat(input.val());
            
            if (stock && cantidad > stock) {
                input.addClass('is-invalid');
                showAlert(`La cantidad de ${select.find('option:selected').text().split(' (')[0]} excede el stock disponible`, 'error');
                valido = false;
            } else {
                input.removeClass('is-invalid');
            }
        }
    });
    
    if (!valido) {
        e.preventDefault();
    }
});
</script>
<?= $this->endSection() ?>