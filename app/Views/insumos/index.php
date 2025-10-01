<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-boxes me-2"></i>
                    Gestión de Insumos
                </h5>
                <a href="<?= base_url('/insumos/crear') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Agregar Insumo
                </a>
            </div>
            <div class="card-body">
                <!-- Filtros de Búsqueda -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filtro_nombre" class="form-label">Buscar por Nombre/Código:</label>
                            <input type="text" class="form-control" id="filtro_nombre" 
                                   placeholder="Nombre o código del insumo...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filtro_categoria" class="form-label">Categoría:</label>
                            <select class="form-select" id="filtro_categoria">
                                <option value="">Todas las categorías</option>
                                <option value="fertilizante">Fertilizantes</option>
                                <option value="pesticida">Pesticidas</option>
                                <option value="herbicida">Herbicidas</option>
                                <option value="semilla">Semillas</option>
                                <option value="combustible">Combustibles</option>
                                <option value="herramienta">Herramientas</option>
                                <option value="otro">Otros</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filtro_stock" class="form-label">Stock:</label>
                            <select class="form-select" id="filtro_stock">
                                <option value="">Todos</option>
                                <option value="disponible">Disponible</option>
                                <option value="bajo">Stock Bajo</option>
                                <option value="agotado">Agotado</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filtro_estado" class="form-label">Estado:</label>
                            <select class="form-select" id="filtro_estado">
                                <option value="">Todos</option>
                                <option value="1">Activos</option>
                                <option value="0">Inactivos</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary" onclick="limpiarFiltros()">
                                    <i class="fas fa-eraser me-1"></i>
                                    Limpiar
                                </button>
                                <button type="button" class="btn btn-outline-success" onclick="exportarDatos()">
                                    <i class="fas fa-file-excel me-1"></i>
                                    Exportar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjetas de Estadísticas -->
                <div class="row mb-4" id="estadisticas-cards">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0" id="total-insumos">0</h4>
                                        <p class="mb-0">Total Insumos</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-boxes fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0" id="insumos-disponibles">0</h4>
                                        <p class="mb-0">Disponibles</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-check-circle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0" id="stock-bajo">0</h4>
                                        <p class="mb-0">Stock Bajo</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="mb-0" id="valor-inventario">$0</h4>
                                        <p class="mb-0">Valor Inventario</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-dollar-sign fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Insumos -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Stock Actual</th>
                                <th>Unidad</th>
                                <th>Precio Unitario</th>
                                <th>Valor Total</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tabla-insumos">
                            <!-- Los datos se cargarán dinámicamente -->
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <span class="text-muted" id="info-paginacion">Mostrando 0 de 0 registros</span>
                    </div>
                    <nav aria-label="Paginación de insumos">
                        <ul class="pagination mb-0" id="paginacion">
                            <!-- La paginación se generará dinámicamente -->
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Movimiento de Stock -->
<div class="modal fade" id="modalMovimientoStock" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Movimiento de Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-movimiento-stock">
                    <input type="hidden" id="insumo_id" name="insumo_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Insumo:</label>
                        <p class="form-control-plaintext fw-bold" id="nombre-insumo-modal"></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Stock Actual:</label>
                        <p class="form-control-plaintext" id="stock-actual-modal"></p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_movimiento" class="form-label">Tipo de Movimiento:</label>
                        <select class="form-select" id="tipo_movimiento" name="tipo_movimiento" required>
                            <option value="">Seleccionar...</option>
                            <option value="entrada">Entrada (Compra/Recepción)</option>
                            <option value="salida">Salida (Uso/Consumo)</option>
                            <option value="ajuste">Ajuste de Inventario</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad:</label>
                        <input type="number" class="form-control" id="cantidad" name="cantidad" 
                               step="0.01" min="0.01" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivo" class="form-label">Motivo/Observaciones:</label>
                        <textarea class="form-control" id="motivo" name="motivo" rows="3" 
                                  placeholder="Describe el motivo del movimiento..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarMovimientoStock()">
                    Registrar Movimiento
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let paginaActual = 1;
let totalPaginas = 1;
const registrosPorPagina = 15;

// Cargar datos al inicializar la página
document.addEventListener('DOMContentLoaded', function() {
    cargarInsumos();
    cargarEstadisticas();
    
    // Event listeners para filtros
    document.getElementById('filtro_nombre').addEventListener('input', debounce(cargarInsumos, 300));
    document.getElementById('filtro_categoria').addEventListener('change', cargarInsumos);
    document.getElementById('filtro_stock').addEventListener('change', cargarInsumos);
    document.getElementById('filtro_estado').addEventListener('change', cargarInsumos);
});

// Función debounce para optimizar búsquedas
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Cargar insumos con filtros y paginación
function cargarInsumos(pagina = 1) {
    paginaActual = pagina;
    
    const filtros = {
        nombre: document.getElementById('filtro_nombre').value,
        categoria: document.getElementById('filtro_categoria').value,
        stock: document.getElementById('filtro_stock').value,
        estado: document.getElementById('filtro_estado').value,
        pagina: paginaActual,
        limite: registrosPorPagina
    };
    
    // Mostrar loading
    document.getElementById('tabla-insumos').innerHTML = `
        <tr>
            <td colspan="9" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </td>
        </tr>
    `;
    
    fetch('<?= base_url('/api/insumos') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(filtros)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarInsumos(data.insumos);
            actualizarPaginacion(data.total, data.pagina_actual);
            actualizarInfoPaginacion(data.total, data.pagina_actual);
        } else {
            mostrarError('Error al cargar los insumos: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarError('Error de conexión al cargar los insumos');
    });
}

// Mostrar insumos en la tabla
function mostrarInsumos(insumos) {
    const tbody = document.getElementById('tabla-insumos');
    
    if (insumos.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-muted">
                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                    No se encontraron insumos con los filtros aplicados
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = insumos.map(insumo => `
        <tr>
            <td>
                <span class="badge bg-secondary">${insumo.codigo_insumo}</span>
            </td>
            <td>
                <div>
                    <strong>${insumo.nombre_insumo}</strong>
                    ${insumo.descripcion ? `<br><small class="text-muted">${insumo.descripcion.substring(0, 50)}${insumo.descripcion.length > 50 ? '...' : ''}</small>` : ''}
                </div>
            </td>
            <td>
                <span class="badge bg-${getCategoriaColor(insumo.categoria)}">
                    ${getCategoriaLabel(insumo.categoria)}
                </span>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <span class="me-2 ${getStockClass(insumo.stock_actual, insumo.stock_minimo)}">
                        ${parseFloat(insumo.stock_actual).toLocaleString('es-CL')}
                    </span>
                    ${getStockIcon(insumo.stock_actual, insumo.stock_minimo)}
                </div>
                ${insumo.stock_minimo ? `<small class="text-muted">Mín: ${parseFloat(insumo.stock_minimo).toLocaleString('es-CL')}</small>` : ''}
            </td>
            <td>${insumo.unidad_medida}</td>
            <td>$${parseFloat(insumo.precio_unitario).toLocaleString('es-CL')}</td>
            <td>
                <strong>$${(parseFloat(insumo.stock_actual) * parseFloat(insumo.precio_unitario)).toLocaleString('es-CL')}</strong>
            </td>
            <td>
                ${insumo.is_active ? 
                    '<span class="badge bg-success">Activo</span>' : 
                    '<span class="badge bg-danger">Inactivo</span>'
                }
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <a href="<?= base_url('/insumos/ver/') ?>${insumo.id_insumo}" 
                       class="btn btn-outline-info" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/insumos/editar/') ?>${insumo.id_insumo}" 
                       class="btn btn-outline-warning" title="Editar">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-primary" 
                            onclick="abrirModalMovimiento(${insumo.id_insumo}, '${insumo.nombre_insumo}', ${insumo.stock_actual}, '${insumo.unidad_medida}')" 
                            title="Movimiento de stock">
                        <i class="fas fa-exchange-alt"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="confirmarEliminacion(${insumo.id_insumo}, '${insumo.nombre_insumo}')" 
                            title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Cargar estadísticas
function cargarEstadisticas() {
    fetch('<?= base_url('/api/insumos/estadisticas') ?>', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('total-insumos').textContent = data.estadisticas.total_insumos;
            document.getElementById('insumos-disponibles').textContent = data.estadisticas.insumos_disponibles;
            document.getElementById('stock-bajo').textContent = data.estadisticas.stock_bajo;
            document.getElementById('valor-inventario').textContent = '$' + parseFloat(data.estadisticas.valor_inventario).toLocaleString('es-CL');
        }
    })
    .catch(error => {
        console.error('Error al cargar estadísticas:', error);
    });
}

// Funciones auxiliares para colores y etiquetas
function getCategoriaColor(categoria) {
    const colores = {
        'fertilizante': 'success',
        'pesticida': 'danger',
        'herbicida': 'warning',
        'semilla': 'info',
        'combustible': 'dark',
        'herramienta': 'secondary',
        'otro': 'light'
    };
    return colores[categoria] || 'secondary';
}

function getCategoriaLabel(categoria) {
    const labels = {
        'fertilizante': 'Fertilizante',
        'pesticida': 'Pesticida',
        'herbicida': 'Herbicida',
        'semilla': 'Semilla',
        'combustible': 'Combustible',
        'herramienta': 'Herramienta',
        'otro': 'Otro'
    };
    return labels[categoria] || categoria;
}

function getStockClass(stockActual, stockMinimo) {
    if (!stockMinimo) return '';
    if (parseFloat(stockActual) <= 0) return 'text-danger fw-bold';
    if (parseFloat(stockActual) <= parseFloat(stockMinimo)) return 'text-warning fw-bold';
    return 'text-success';
}

function getStockIcon(stockActual, stockMinimo) {
    if (parseFloat(stockActual) <= 0) return '<i class="fas fa-times-circle text-danger" title="Agotado"></i>';
    if (stockMinimo && parseFloat(stockActual) <= parseFloat(stockMinimo)) return '<i class="fas fa-exclamation-triangle text-warning" title="Stock bajo"></i>';
    return '<i class="fas fa-check-circle text-success" title="Stock disponible"></i>';
}

// Actualizar información de paginación
function actualizarInfoPaginacion(total, paginaActual) {
    const inicio = ((paginaActual - 1) * registrosPorPagina) + 1;
    const fin = Math.min(paginaActual * registrosPorPagina, total);
    document.getElementById('info-paginacion').textContent = 
        `Mostrando ${inicio} a ${fin} de ${total} registros`;
}

// Actualizar paginación
function actualizarPaginacion(total, paginaActual) {
    totalPaginas = Math.ceil(total / registrosPorPagina);
    const paginacion = document.getElementById('paginacion');
    
    if (totalPaginas <= 1) {
        paginacion.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Botón anterior
    html += `
        <li class="page-item ${paginaActual <= 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="cargarInsumos(${paginaActual - 1}); return false;">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
    `;
    
    // Páginas
    const inicio = Math.max(1, paginaActual - 2);
    const fin = Math.min(totalPaginas, paginaActual + 2);
    
    if (inicio > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarInsumos(1); return false;">1</a></li>`;
        if (inicio > 2) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
    
    for (let i = inicio; i <= fin; i++) {
        html += `
            <li class="page-item ${i === paginaActual ? 'active' : ''}">
                <a class="page-link" href="#" onclick="cargarInsumos(${i}); return false;">${i}</a>
            </li>
        `;
    }
    
    if (fin < totalPaginas) {
        if (fin < totalPaginas - 1) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarInsumos(${totalPaginas}); return false;">${totalPaginas}</a></li>`;
    }
    
    // Botón siguiente
    html += `
        <li class="page-item ${paginaActual >= totalPaginas ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="cargarInsumos(${paginaActual + 1}); return false;">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    `;
    
    paginacion.innerHTML = html;
}

// Limpiar filtros
function limpiarFiltros() {
    document.getElementById('filtro_nombre').value = '';
    document.getElementById('filtro_categoria').value = '';
    document.getElementById('filtro_stock').value = '';
    document.getElementById('filtro_estado').value = '';
    cargarInsumos(1);
}

// Exportar datos
function exportarDatos() {
    const filtros = {
        nombre: document.getElementById('filtro_nombre').value,
        categoria: document.getElementById('filtro_categoria').value,
        stock: document.getElementById('filtro_stock').value,
        estado: document.getElementById('filtro_estado').value
    };
    
    const params = new URLSearchParams(filtros);
    window.open(`<?= base_url('/insumos/exportar') ?>?${params.toString()}`, '_blank');
}

// Abrir modal de movimiento de stock
function abrirModalMovimiento(id, nombre, stockActual, unidad) {
    document.getElementById('insumo_id').value = id;
    document.getElementById('nombre-insumo-modal').textContent = nombre;
    document.getElementById('stock-actual-modal').textContent = `${parseFloat(stockActual).toLocaleString('es-CL')} ${unidad}`;
    
    // Limpiar formulario
    document.getElementById('form-movimiento-stock').reset();
    document.getElementById('insumo_id').value = id;
    
    const modal = new bootstrap.Modal(document.getElementById('modalMovimientoStock'));
    modal.show();
}

// Guardar movimiento de stock
function guardarMovimientoStock() {
    const form = document.getElementById('form-movimiento-stock');
    const formData = new FormData(form);
    
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    
    fetch('<?= base_url('/api/insumos/movimiento-stock') ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta('Movimiento de stock registrado correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalMovimientoStock')).hide();
            cargarInsumos(paginaActual);
            cargarEstadisticas();
        } else {
            mostrarAlerta('Error al registrar el movimiento: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al registrar el movimiento', 'error');
    });
}

// Confirmar eliminación
function confirmarEliminacion(id, nombre) {
    if (confirm(`¿Está seguro de que desea eliminar el insumo "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
        eliminarInsumo(id);
    }
}

// Eliminar insumo
function eliminarInsumo(id) {
    fetch(`<?= base_url('/api/insumos/') ?>${id}`, {
        method: 'DELETE',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarAlerta('Insumo eliminado correctamente', 'success');
            cargarInsumos(paginaActual);
            cargarEstadisticas();
        } else {
            mostrarAlerta('Error al eliminar el insumo: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al eliminar el insumo', 'error');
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
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        const alerta = container.querySelector('.alert');
        if (alerta) {
            alerta.remove();
        }
    }, 5000);
}

// Mostrar errores
function mostrarError(mensaje) {
    document.getElementById('tabla-insumos').innerHTML = `
        <tr>
            <td colspan="9" class="text-center text-danger">
                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                ${mensaje}
            </td>
        </tr>
    `;
}
</script>
<?= $this->endSection() ?>