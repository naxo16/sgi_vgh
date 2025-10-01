<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2"></i>
                    Registrar Nuevo Insumo
                </h5>
            </div>
            <div class="card-body">
                <form id="form-crear-insumo" action="<?= base_url('/insumos/guardar') ?>" method="POST">
                    <?= csrf_field() ?>
                    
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
                                       placeholder="Ej: FERT001, PEST002" maxlength="20" required>
                                <div class="form-text">Código único para identificar el insumo</div>
                                <div class="invalid-feedback" id="error-codigo"></div>
                            </div>

                            <div class="mb-3">
                                <label for="nombre_insumo" class="form-label">
                                    Nombre del Insumo <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nombre_insumo" name="nombre_insumo" 
                                       placeholder="Nombre descriptivo del insumo" maxlength="100" required>
                                <div class="invalid-feedback" id="error-nombre"></div>
                            </div>

                            <div class="mb-3">
                                <label for="categoria" class="form-label">
                                    Categoría <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="categoria" name="categoria" required>
                                    <option value="">Seleccionar categoría...</option>
                                    <option value="fertilizante">Fertilizantes</option>
                                    <option value="pesticida">Pesticidas</option>
                                    <option value="herbicida">Herbicidas</option>
                                    <option value="semilla">Semillas</option>
                                    <option value="combustible">Combustibles</option>
                                    <option value="herramienta">Herramientas</option>
                                    <option value="otro">Otros</option>
                                </select>
                                <div class="invalid-feedback" id="error-categoria"></div>
                            </div>

                            <div class="mb-3">
                                <label for="unidad" class="form-label">
                                    Unidad de Medida <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="unidad" name="unidad" required>
                                    <option value="">Seleccionar unidad...</option>
                                    <option value="kg">Kilogramos (kg)</option>
                                    <option value="g">Gramos (g)</option>
                                    <option value="l">Litros (l)</option>
                                    <option value="ml">Mililitros (ml)</option>
                                    <option value="unidad">Unidades</option>
                                    <option value="m">Metros (m)</option>
                                    <option value="m2">Metros cuadrados (m²)</option>
                                    <option value="saco">Sacos</option>
                                    <option value="caja">Cajas</option>
                                    <option value="otro">Otro</option>
                                </select>
                                <div class="invalid-feedback" id="error-unidad"></div>
                            </div>

                            <div class="mb-3" id="div-unidad-personalizada" style="display: none;">
                                <label for="unidad_personalizada" class="form-label">
                                    Especificar Unidad
                                </label>
                                <input type="text" class="form-control" id="unidad_personalizada" 
                                       name="unidad_personalizada" placeholder="Ej: toneladas, hectolitros" maxlength="20">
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
                                    Stock Inicial <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control" id="stock" name="stock" 
                                       step="0.01" min="0" value="0" required>
                                <div class="form-text">Cantidad inicial en inventario</div>
                                <div class="invalid-feedback" id="error-stock"></div>
                            </div>

                            <div class="mb-3">
                                <label for="stock_minimo" class="form-label">
                                    Stock Mínimo
                                </label>
                                <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" 
                                       step="0.01" min="0" value="0">
                                <div class="form-text">Cantidad mínima para alertas de stock bajo</div>
                            </div>

                            <div class="mb-3">
                                <label for="precio_unitario" class="form-label">
                                    Precio Unitario <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="precio_unitario" name="precio_unitario" 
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
                                       placeholder="Nombre del proveedor" maxlength="100">
                            </div>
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
                                          maxlength="500"></textarea>
                                <div class="form-text">
                                    <span id="contador-descripcion">0</span>/500 caracteres
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="observaciones" class="form-label">
                                    Observaciones
                                </label>
                                <textarea class="form-control" id="observaciones" name="observaciones" rows="2" 
                                          placeholder="Observaciones adicionales, precauciones, fecha de vencimiento, etc." 
                                          maxlength="300"></textarea>
                                <div class="form-text">
                                    <span id="contador-observaciones">0</span>/300 caracteres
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
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                                    <label class="form-check-label" for="is_active" id="label-estado">
                                        Insumo Activo
                                    </label>
                                </div>
                                <div class="form-text">Los insumos inactivos no aparecerán en las listas de selección</div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('/insumos') ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Guardar Insumo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configurar contadores de caracteres
    configurarContadorCaracteres('descripcion', 'contador-descripcion');
    configurarContadorCaracteres('observaciones', 'contador-observaciones');
    
    // Configurar cálculo automático del valor total
    document.getElementById('stock_inicial').addEventListener('input', calcularValorTotal);
    document.getElementById('precio_unitario').addEventListener('input', calcularValorTotal);
    
    // Configurar validación de código único
    document.getElementById('codigo_insumo').addEventListener('blur', validarCodigoUnico);
    
    // Configurar unidad personalizada
    document.getElementById('unidad_medida').addEventListener('change', toggleUnidadPersonalizada);
    
    // Configurar etiqueta de estado
    document.getElementById('is_active').addEventListener('change', actualizarEtiquetaEstado);
    
    // Configurar validación del formulario
    document.getElementById('form-crear-insumo').addEventListener('submit', validarFormulario);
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
    const stockInicial = parseFloat(document.getElementById('stock_inicial').value) || 0;
    const precioUnitario = parseFloat(document.getElementById('precio_unitario').value) || 0;
    const valorTotal = stockInicial * precioUnitario;
    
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
    
    fetch('<?= base_url('/api/insumos/validar-codigo') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ codigo: codigo })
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
    
    // Validar stock inicial
    const stockInicial = parseFloat(document.getElementById('stock_inicial').value);
    if (isNaN(stockInicial) || stockInicial < 0) {
        errores.stockInicial = 'El stock inicial debe ser un número mayor o igual a 0';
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
            case 'stockInicial':
                inputId = 'stock_inicial';
                errorId = 'error-stock-inicial';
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