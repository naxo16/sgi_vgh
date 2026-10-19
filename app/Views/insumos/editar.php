<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Editar Insumo: <?= sanitize_output($insumo['nombre_insumo']) ?>
                </h5>
                <div class="btn-group">
                    <a href="<?= base_url('/insumos/ver/' . $insumo['id_insumo']) ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-eye me-1"></i>
                        Ver Detalles
                    </a>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminacion()">
                        <i class="fas fa-trash me-1"></i>
                        Eliminar
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form id="form-editar-insumo" action="<?= base_url('/insumos/actualizar/' . $insumo['id_insumo']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <div class="row">
                        <!-- Información Básica -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-1"></i>
                                Información Básica
                            </h6>
                            
                            <div class="mb-3">
                                <label for="codigo_insumo" class="form-label">
                                    Código del Insumo <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="codigo_insumo" name="codigo_insumo" 
                                       value="<?= sanitize_output($insumo['codigo_insumo']) ?>"
                                       placeholder="Ej: FERT001, PEST002" maxlength="20" required>
                                <div class="form-text">Código único para identificar el insumo</div>
                                <div class="invalid-feedback" id="error-codigo"></div>
                            </div>

                            <div class="mb-3">
                                <label for="nombre_insumo" class="form-label">
                                    Nombre del Insumo <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nombre_insumo" name="nombre_insumo" 
                                       value="<?= sanitize_output($insumo['nombre_insumo']) ?>"
                                       placeholder="Nombre descriptivo del insumo" maxlength="100" required>
                                <div class="invalid-feedback" id="error-nombre"></div>
                            </div>

                            <div class="mb-3">
                                <label for="categoria" class="form-label">
                                    Categoría <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="categoria" name="categoria" required>
                                    <option value="">Seleccionar categoría...</option>
                                    <option value="fertilizante" <?= $insumo['categoria'] === 'fertilizante' ? 'selected' : '' ?>>Fertilizantes</option>
                                    <option value="pesticida" <?= $insumo['categoria'] === 'pesticida' ? 'selected' : '' ?>>Pesticidas</option>
                                    <option value="herbicida" <?= $insumo['categoria'] === 'herbicida' ? 'selected' : '' ?>>Herbicidas</option>
                                    <option value="semilla" <?= $insumo['categoria'] === 'semilla' ? 'selected' : '' ?>>Semillas</option>
                                    <option value="combustible" <?= $insumo['categoria'] === 'combustible' ? 'selected' : '' ?>>Combustibles</option>
                                    <option value="herramienta" <?= $insumo['categoria'] === 'herramienta' ? 'selected' : '' ?>>Herramientas</option>
                                    <option value="otro" <?= $insumo['categoria'] === 'otro' ? 'selected' : '' ?>>Otros</option>
                                </select>
                                <div class="invalid-feedback" id="error-categoria"></div>
                            </div>

                            <div class="mb-3">
                                <label for="unidad" class="form-label">
                                    Unidad de Medida <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="unidad" name="unidad" required>
                                    <option value="">Seleccionar unidad...</option>
                                    <option value="kg" <?= $insumo['unidad'] === 'kg' ? 'selected' : '' ?>>Kilogramos (kg)</option>
                                    <option value="g" <?= $insumo['unidad'] === 'g' ? 'selected' : '' ?>>Gramos (g)</option>
                                    <option value="l" <?= $insumo['unidad'] === 'l' ? 'selected' : '' ?>>Litros (l)</option>
                                    <option value="ml" <?= $insumo['unidad'] === 'ml' ? 'selected' : '' ?>>Mililitros (ml)</option>
                                    <option value="unidad" <?= $insumo['unidad'] === 'unidad' ? 'selected' : '' ?>>Unidades</option>
                                    <option value="m" <?= $insumo['unidad'] === 'm' ? 'selected' : '' ?>>Metros (m)</option>
                                    <option value="m2" <?= $insumo['unidad'] === 'm2' ? 'selected' : '' ?>>Metros cuadrados (m²)</option>
                                    <option value="saco" <?= $insumo['unidad'] === 'saco' ? 'selected' : '' ?>>Sacos</option>
                                    <option value="caja" <?= $insumo['unidad'] === 'caja' ? 'selected' : '' ?>>Cajas</option>
                                    <option value="otro" <?= !in_array($insumo['unidad'], ['kg', 'g', 'l', 'ml', 'unidad', 'm', 'm2', 'saco', 'caja']) ? 'selected' : '' ?>>Otro</option>
                                </select>
                                <div class="invalid-feedback" id="error-unidad"></div>
                            </div>

                            <div class="mb-3" id="div-unidad-personalizada" style="display: <?= !in_array($insumo['unidad'], ['kg', 'g', 'l', 'ml', 'unidad', 'm', 'm2', 'saco', 'caja']) ? 'block' : 'none' ?>;">
                                <label for="unidad_personalizada" class="form-label">
                                    Especificar Unidad
                                </label>
                                <input type="text" class="form-control" id="unidad_personalizada" 
                                       name="unidad_personalizada" 
                                       value="<?= !in_array($insumo['unidad'], ['kg', 'g', 'l', 'ml', 'unidad', 'm', 'm2', 'saco', 'caja']) ? sanitize_output($insumo['unidad']) : '' ?>"
                                       placeholder="Ej: toneladas, hectolitros" maxlength="20">
                            </div>
                        </div>

                        <!-- Información de Stock y Precios -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-warehouse me-1"></i>
                                Stock y Precios
                            </h6>
                            
                            <div class="mb-3">
                                <label for="stock" class="form-label">
                                    Stock Actual <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="stock" name="stock" 
                                       value="<?= $insumo['stock'] ?>"
                                       step="0.01" min="0" required>
                                <div class="form-text">Cantidad actual en inventario</div>
                                <div class="invalid-feedback" id="error-stock"></div>
                            </div>

                            <div class="mb-3">
                                <label for="stock_minimo" class="form-label">
                                    Stock Mínimo
                                </label>
                                <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" 
                                       value="<?= $insumo['stock_minimo'] ?>"
                                       step="0.01" min="0">
                                <div class="form-text">Cantidad mínima para alertas de stock bajo</div>
                            </div>

                            <div class="mb-3">
                                <label for="precio_unitario" class="form-label">
                                    Precio Unitario <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio_unitario" name="precio_unitario" 
                                           value="<?= $insumo['precio_unitario'] ?>"
                                           step="0.01" min="0" required>
                                </div>
                                <div class="form-text">Precio por unidad de medida</div>
                                <div class="invalid-feedback" id="error-precio"></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Valor Total del Stock</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" class="form-control bg-light" id="valor_total" readonly>
                                </div>
                                <div class="form-text">Se calcula automáticamente</div>
                            </div>

                            <div class="mb-3">
                                <label for="proveedor" class="form-label">
                                    Proveedor
                                </label>
                                <input type="text" class="form-control" id="proveedor" name="proveedor" 
                                       value="<?= sanitize_output($insumo['proveedor'] ?? '') ?>"
                                       placeholder="Nombre del proveedor" maxlength="100">
                            </div>

                            <!-- Alerta de Stock -->
                            <?php 
                            $stockActual = floatval($insumo['stock_actual']);
                            $stockMinimo = floatval($insumo['stock_minimo']);
                            ?>
                            <?php if ($stockActual <= 0): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Stock Agotado:</strong> Este insumo no tiene stock disponible.
                            </div>
                            <?php elseif ($stockMinimo > 0 && $stockActual <= $stockMinimo): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Stock Bajo:</strong> El stock actual está por debajo del mínimo establecido.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Descripción y Observaciones -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-clipboard-list me-1"></i>
                                Descripción y Observaciones
                            </h6>
                            
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">
                                    Descripción
                                </label>
                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                                          placeholder="Descripción detallada del insumo, características, uso recomendado, etc." 
                                          maxlength="500"><?= sanitize_output($insumo['descripcion'] ?? '') ?></textarea>
                                <div class="form-text">
                                    <span id="contador-descripcion"><?= strlen($insumo['descripcion'] ?? '') ?></span>/500 caracteres
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="observaciones" class="form-label">
                                    Observaciones
                                </label>
                                <textarea class="form-control" id="observaciones" name="observaciones" rows="2" 
                                          placeholder="Observaciones adicionales, precauciones, fecha de vencimiento, etc." 
                                          maxlength="300"><?= sanitize_output($insumo['observaciones'] ?? '') ?></textarea>
                                <div class="form-text">
                                    <span id="contador-observaciones"><?= strlen($insumo['observaciones'] ?? '') ?></span>/300 caracteres
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Estado -->
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-toggle-on me-1"></i>
                                Estado
                            </h6>
                            
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                           <?= $insumo['is_active'] ? 'checked' : '' ?>>
                                    <label class="form-check-label <?= $insumo['is_active'] ? 'text-success' : 'text-danger' ?>" 
                                           for="is_active" id="label-estado">
                                        <?= $insumo['is_active'] ? 'Insumo Activo' : 'Insumo Inactivo' ?>
                                    </label>
                                </div>
                                <div class="form-text">Los insumos inactivos no aparecerán en las listas de selección</div>
                            </div>
                        </div>
                    </div>

                    <!-- Información de Auditoría -->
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
                                            <?= !empty($insumo['created_at']) ? date('d/m/Y H:i:s', strtotime($insumo['created_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Última Actualización:</label>
                                        <p class="form-control-plaintext">
                                            <?= !empty($insumo['updated_at']) ? date('d/m/Y H:i:s', strtotime($insumo['updated_at'])) : '<span class="text-muted">No registrada</span>' ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('/insumos') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Volver a la Lista
                        </a>
                        <div>
                            <a href="<?= base_url('/insumos/ver/' . $insumo['id_insumo']) ?>" class="btn btn-info">
                                <i class="fas fa-eye me-1"></i>
                                Ver Detalles
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                Actualizar Insumo
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Código original del insumo para validación
const codigoOriginal = '<?= $insumo['codigo_insumo'] ?>';

document.addEventListener('DOMContentLoaded', function() {
    // Configurar contadores de caracteres
    configurarContadorCaracteres('descripcion', 'contador-descripcion');
    configurarContadorCaracteres('observaciones', 'contador-observaciones');
    
    // Configurar cálculo automático del valor total
    document.getElementById('stock_actual').addEventListener('input', calcularValorTotal);
    document.getElementById('precio_unitario').addEventListener('input', calcularValorTotal);
    
    // Calcular valor inicial
    calcularValorTotal();
    
    // Configurar validación de código único
    document.getElementById('codigo_insumo').addEventListener('blur', validarCodigoUnico);
    
    // Configurar unidad personalizada
    document.getElementById('unidad_medida').addEventListener('change', toggleUnidadPersonalizada);
    
    // Configurar etiqueta de estado
    document.getElementById('is_active').addEventListener('change', actualizarEtiquetaEstado);
    
    // Configurar validación del formulario
    document.getElementById('form-editar-insumo').addEventListener('submit', validarFormulario);
});

// Configurar contador de caracteres
function configurarContadorCaracteres(inputId, contadorId) {
    const input = document.getElementById(inputId);
    const contador = document.getElementById(contadorId);
    
    input.addEventListener('input', function() {
        contador.textContent = this.value.length;
        
        // Cambiar color según proximidad al límite
        const maxLength = parseInt(this.getAttribute('maxlength'));
        const porcentaje = (this.value.length / maxLength) * 100;
        
        if (porcentaje >= 90) {
            contador.className = 'text-danger fw-bold';
        } else if (porcentaje >= 75) {
            contador.className = 'text-warning fw-bold';
        } else {
            contador.className = '';
        }
    });
}

// Calcular valor total automáticamente
function calcularValorTotal() {
    const stockActual = parseFloat(document.getElementById('stock_actual').value) || 0;
    const precioUnitario = parseFloat(document.getElementById('precio_unitario').value) || 0;
    const valorTotal = stockActual * precioUnitario;
    
    document.getElementById('valor_total').value = valorTotal.toLocaleString('es-CL', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// Validar código único
function validarCodigoUnico() {
    const codigo = document.getElementById('codigo_insumo').value.trim();
    const errorDiv = document.getElementById('error-codigo');
    const input = document.getElementById('codigo_insumo');
    
    if (!codigo) return;
    
    // Si el código no ha cambiado, no validar
    if (codigo === codigoOriginal) {
        input.classList.remove('is-invalid', 'is-valid');
        errorDiv.textContent = '';
        return;
    }
    
    fetch('<?= base_url('/api/insumos/validar-codigo') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            codigo: codigo,
            excluir_id: <?= $insumo['id_insumo'] ?>
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.existe) {
            input.classList.add('is-invalid');
            errorDiv.textContent = 'Este código ya está en uso por otro insumo';
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            errorDiv.textContent = '';
        }
    })
    .catch(error => {
        console.error('Error al validar código:', error);
    });
}

// Toggle unidad personalizada
function toggleUnidadPersonalizada() {
    const select = document.getElementById('unidad_medida');
    const divPersonalizada = document.getElementById('div-unidad-personalizada');
    const inputPersonalizada = document.getElementById('unidad_personalizada');
    
    if (select.value === 'otro') {
        divPersonalizada.style.display = 'block';
        inputPersonalizada.required = true;
    } else {
        divPersonalizada.style.display = 'none';
        inputPersonalizada.required = false;
        inputPersonalizada.value = '';
    }
}

// Actualizar etiqueta de estado
function actualizarEtiquetaEstado() {
    const checkbox = document.getElementById('is_active');
    const label = document.getElementById('label-estado');
    
    if (checkbox.checked) {
        label.textContent = 'Insumo Activo';
        label.className = 'form-check-label text-success';
    } else {
        label.textContent = 'Insumo Inactivo';
        label.className = 'form-check-label text-danger';
    }
}

// Validar formulario antes del envío
function validarFormulario(event) {
    event.preventDefault();
    
    let esValido = true;
    const errores = {};
    
    // Validar código
    const codigo = document.getElementById('codigo_insumo').value.trim();
    if (!codigo) {
        errores.codigo = 'El código es obligatorio';
        esValido = false;
    } else if (codigo.length < 3) {
        errores.codigo = 'El código debe tener al menos 3 caracteres';
        esValido = false;
    }
    
    // Validar nombre
    const nombre = document.getElementById('nombre_insumo').value.trim();
    if (!nombre) {
        errores.nombre = 'El nombre es obligatorio';
        esValido = false;
    } else if (nombre.length < 3) {
        errores.nombre = 'El nombre debe tener al menos 3 caracteres';
        esValido = false;
    }
    
    // Validar categoría
    const categoria = document.getElementById('categoria').value;
    if (!categoria) {
        errores.categoria = 'Debe seleccionar una categoría';
        esValido = false;
    }
    
    // Validar unidad de medida
    const unidad = document.getElementById('unidad_medida').value;
    if (!unidad) {
        errores.unidad = 'Debe seleccionar una unidad de medida';
        esValido = false;
    } else if (unidad === 'otro') {
        const unidadPersonalizada = document.getElementById('unidad_personalizada').value.trim();
        if (!unidadPersonalizada) {
            errores.unidad = 'Debe especificar la unidad personalizada';
            esValido = false;
        }
    }
    
    // Validar stock actual
    const stockActual = parseFloat(document.getElementById('stock_actual').value);
    if (isNaN(stockActual) || stockActual < 0) {
        errores.stockActual = 'El stock actual debe ser un número mayor o igual a 0';
        esValido = false;
    }
    
    // Validar precio
    const precio = parseFloat(document.getElementById('precio_unitario').value);
    if (isNaN(precio) || precio <= 0) {
        errores.precio = 'El precio debe ser un número mayor a 0';
        esValido = false;
    }
    
    // Mostrar errores
    mostrarErrores(errores);
    
    if (esValido) {
        // Verificar si el código ya existe antes de enviar
        if (document.getElementById('codigo_insumo').classList.contains('is-invalid')) {
            mostrarAlerta('Por favor, corrija el código del insumo antes de continuar', 'error');
            return;
        }
        
        // Enviar formulario
        this.submit();
    } else {
        mostrarAlerta('Por favor, corrija los errores en el formulario', 'error');
    }
}

// Mostrar errores en el formulario
function mostrarErrores(errores) {
    // Limpiar errores anteriores
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
    
    // Mostrar nuevos errores
    Object.keys(errores).forEach(campo => {
        let inputId = '';
        let errorId = '';
        
        switch (campo) {
            case 'codigo':
                inputId = 'codigo_insumo';
                errorId = 'error-codigo';
                break;
            case 'nombre':
                inputId = 'nombre_insumo';
                errorId = 'error-nombre';
                break;
            case 'categoria':
                inputId = 'categoria';
                errorId = 'error-categoria';
                break;
            case 'unidad':
                inputId = 'unidad_medida';
                errorId = 'error-unidad';
                break;
            case 'stockActual':
                inputId = 'stock_actual';
                errorId = 'error-stock-actual';
                break;
            case 'precio':
                inputId = 'precio_unitario';
                errorId = 'error-precio';
                break;
        }
        
        if (inputId && errorId) {
            document.getElementById(inputId).classList.add('is-invalid');
            document.getElementById(errorId).textContent = errores[campo];
        }
    });
}

// Confirmar eliminación del insumo
function confirmarEliminacion() {
    const nombreInsumo = '<?= addslashes($insumo['nombre_insumo']) ?>';
    const stockActual = <?= $insumo['stock_actual'] ?>;
    
    let mensaje = `¿Está seguro de que desea eliminar el insumo "${nombreInsumo}"?\n\n`;
    
    if (stockActual > 0) {
        mensaje += `ADVERTENCIA: Este insumo tiene stock disponible (${stockActual} unidades). `;
        mensaje += `Al eliminarlo se perderá el registro del inventario.\n\n`;
    }
    
    mensaje += 'Esta acción no se puede deshacer.';
    
    if (confirm(mensaje)) {
        $.ajax({
            url: '<?= base_url('/insumos/eliminar/' . $insumo['id_insumo']) ?>',
            type: 'DELETE',
            dataType: 'json',
            success: function(response) {
                if (response && response.success) {
                    mostrarAlerta(response.message || 'Insumo eliminado exitosamente', 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('/insumos') ?>';
                    }, 1200);
                } else {
                    mostrarAlerta((response && response.message) ? response.message : 'Error al eliminar insumo', 'error');
                }
            },
            error: function(xhr) {
                mostrarAlerta('Error al procesar la solicitud en el servidor', 'error');
            }
        });
    }
}

// Mostrar alertas
function mostrarAlerta(mensaje, tipo) {
    const alertaHtml = `
        <div class="alert alert-${tipo === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
            <i class="fas fa-${tipo === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.querySelector('.card-body');
    container.insertAdjacentHTML('afterbegin', alertaHtml);
    
    // Scroll hacia arriba para mostrar la alerta
    container.scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        const alerta = container.querySelector('.alert');
        if (alerta) {
            alerta.remove();
        }
    }, 5000);
}
</script>
<?= $this->endSection() ?>