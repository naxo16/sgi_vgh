<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card-header">
        <h2 class="vgh-card-title">
            <i class="fas fa-boxes"></i>
            Control de Insumos y Bodega
        </h2>
        <a href="<?= base_url('/insumos/crear') ?>" class="vgh-btn vgh-btn-primary">
            <i class="fas fa-plus"></i>
            Agregar Insumo
        </a>
    </div>

    <div class="vgh-card-body">
        <!-- Filtros de Búsqueda -->
        <div class="vgh-filter-bar">
            <div class="vgh-input-group">
                <i class="fas fa-search"></i>
                <input type="text" class="vgh-input" id="filtro_nombre" placeholder="Buscar por nombre o código...">
            </div>
            <div>
                <select class="vgh-select" id="filtro_categoria">
                    <option value="">Todas las categorías</option>
                    <option value="fertilizante">Fertilizantes</option>
                    <option value="pesticida">Pesticidas</option>
                    <option value="herbicida">Herbicidas</option>
                    <option value="semilla">Semillas y Portainjertos</option>
                    <option value="combustible">Combustibles</option>
                    <option value="herramienta">Herramientas y Bodega</option>
                    <option value="otro">Otros Insumos</option>
                </select>
            </div>
            <div>
                <select class="vgh-select" id="filtro_stock">
                    <option value="">Cualquier nivel de stock</option>
                    <option value="disponible">Disponible</option>
                    <option value="bajo">Stock Crítico</option>
                    <option value="agotado">Agotado</option>
                </select>
            </div>
            <div>
                <select class="vgh-select" id="filtro_estado">
                    <option value="">Todos los estados</option>
                    <option value="1">Activos</option>
                    <option value="0">Inactivos</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="vgh-btn vgh-btn-secondary flex-grow-1" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser"></i>
                    Limpiar
                </button>
                <button type="button" class="vgh-btn vgh-btn-success" onclick="exportarDatos()">
                    <i class="fas fa-file-excel"></i>
                    Excel
                </button>
            </div>
        </div>

        <!-- Tarjetas de Estadísticas (VGH Stat Cards) -->
        <div class="vgh-stat-grid" id="estadisticas-cards">
            <div class="vgh-stat-card wine">
                <div class="vgh-stat-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="total-insumos">0</span>
                    <span class="vgh-stat-lbl">Total Insumos</span>
                </div>
            </div>

            <div class="vgh-stat-card green">
                <div class="vgh-stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="insumos-disponibles">0</span>
                    <span class="vgh-stat-lbl">Disponibles</span>
                </div>
            </div>

            <div class="vgh-stat-card gold">
                <div class="vgh-stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="stock-bajo">0</span>
                    <span class="vgh-stat-lbl">Stock Crítico</span>
                </div>
            </div>

            <div class="vgh-stat-card slate">
                <div class="vgh-stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="valor-inventario">$0</span>
                    <span class="vgh-stat-lbl">Valoración Bodega</span>
                </div>
            </div>
        </div>

        <!-- Tabla de Insumos -->
        <div class="vgh-table-container">
            <table class="vgh-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-barcode"></i> Código</th>
                        <th><i class="fas fa-box"></i> Nombre</th>
                        <th><i class="fas fa-tags"></i> Categoría</th>
                        <th><i class="fas fa-cubes"></i> Stock Actual</th>
                        <th><i class="fas fa-balance-scale"></i> Unidad</th>
                        <th><i class="fas fa-tag"></i> Precio Unitario</th>
                        <th><i class="fas fa-calculator"></i> Valor Total</th>
                        <th><i class="fas fa-shield-alt"></i> Estado</th>
                        <th class="text-center"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-insumos">
                    <!-- Los datos se cargan dinámicamente con AJAX (50 por página) -->
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada (50 registros por página) -->
        <div class="vgh-pagination-bar">
            <div class="vgh-pagination-info" id="info-paginacion">
                Cargando insumos...
            </div>
            <nav aria-label="Paginación de insumos">
                <ul class="vgh-pagination" id="paginacion"></ul>
            </nav>
        </div>
    </div>
</div>

<!-- Modal para Movimiento de Stock -->
<div class="modal fade" id="modalMovimientoStock" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content vgh-card">
            <div class="modal-header vgh-card-header">
                <h5 class="vgh-card-title mb-0"><i class="fas fa-exchange-alt"></i> Movimiento de Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="form-movimiento-stock">
                    <input type="hidden" id="insumo_id" name="insumo_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted">Insumo:</label>
                        <p class="fw-bold fs-5 text-dark" id="nombre-insumo-modal"></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted">Stock Actual en Bodega:</label>
                        <p class="fw-bold" id="stock-actual-modal"></p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipo_movimiento" class="form-label">Tipo de Movimiento:</label>
                        <select class="vgh-select" id="tipo_movimiento" name="tipo_movimiento" required>
                            <option value="">Seleccionar operación...</option>
                            <option value="entrada">Entrada (Compra / Recepción de Bodega)</option>
                            <option value="salida">Salida (Consumo en Terreno / Cuaderno)</option>
                            <option value="ajuste">Ajuste de Inventario Físico</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad:</label>
                        <input type="number" class="vgh-input no-icon" id="cantidad" name="cantidad" 
                               step="0.01" min="0.01" required placeholder="0.00">
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivo" class="form-label">Motivo u Observaciones:</label>
                        <textarea class="vgh-input no-icon" id="motivo" name="motivo" rows="3" 
                                  placeholder="Detalle de la orden de compra, merma o requerimiento..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top p-3 d-flex justify-content-end gap-2">
                <button type="button" class="vgh-btn vgh-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="vgh-btn vgh-btn-primary" onclick="guardarMovimientoStock()">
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
const registrosPorPagina = 50;

document.addEventListener('DOMContentLoaded', function() {
    cargarInsumos(1);
    cargarEstadisticas();
    
    // Event listeners para filtros reactivos
    document.getElementById('filtro_nombre').addEventListener('input', debounce(() => cargarInsumos(1), 300));
    document.getElementById('filtro_categoria').addEventListener('change', () => cargarInsumos(1));
    document.getElementById('filtro_stock').addEventListener('change', () => cargarInsumos(1));
    document.getElementById('filtro_estado').addEventListener('change', () => cargarInsumos(1));
});

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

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
    
    const tbody = document.getElementById('tabla-insumos');
    tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Cargando insumos...</td></tr>`;
    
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
            tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Error al cargar insumos: ${data.message}</td></tr>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Error de conexión al cargar insumos</td></tr>`;
    });
}

function mostrarInsumos(insumos) {
    const tbody = document.getElementById('tabla-insumos');
    
    if (!insumos || insumos.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center py-5 text-muted">
                    <i class="fas fa-boxes fa-3x mb-3 d-block text-muted"></i>
                    No se encontraron insumos con los filtros aplicados.
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = insumos.map(insumo => `
        <tr>
            <td>
                <span class="vgh-badge vgh-badge-wine">${insumo.codigo_insumo}</span>
            </td>
            <td>
                <div>
                    <strong>${insumo.nombre_insumo}</strong>
                    ${insumo.descripcion ? `<br><small class="text-muted">${insumo.descripcion.substring(0, 50)}${insumo.descripcion.length > 50 ? '...' : ''}</small>` : ''}
                </div>
            </td>
            <td>
                <span class="vgh-badge ${getCategoriaBadgeClass(insumo.categoria)}">
                    ${getCategoriaLabel(insumo.categoria)}
                </span>
            </td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold">${parseFloat(insumo.stock_actual).toLocaleString('es-CL')}</span>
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
                    '<span class="vgh-badge vgh-badge-green"><i class="fas fa-check-circle"></i> Activo</span>' : 
                    '<span class="vgh-badge vgh-badge-red"><i class="fas fa-times-circle"></i> Inactivo</span>'
                }
            </td>
            <td class="text-center">
                <div class="vgh-action-group">
                    <a href="<?= base_url('/insumos/ver/') ?>${insumo.id_insumo}" 
                       class="vgh-action-btn view" title="Ver ficha técnica">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/insumos/editar/') ?>${insumo.id_insumo}" 
                       class="vgh-action-btn edit" title="Editar insumo">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="vgh-action-btn toggle" 
                            onclick="abrirModalMovimiento(${insumo.id_insumo}, '${insumo.nombre_insumo}', ${insumo.stock_actual}, '${insumo.unidad_medida}')" 
                            title="Registrar movimiento de stock">
                        <i class="fas fa-exchange-alt"></i>
                    </button>
                    <button type="button" class="vgh-action-btn delete" 
                            onclick="confirmarEliminacion(${insumo.id_insumo}, '${insumo.nombre_insumo}')" 
                            title="Eliminar insumo">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function cargarEstadisticas() {
    fetch('<?= base_url('/api/insumos/estadisticas') ?>', {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.estadisticas) {
            document.getElementById('total-insumos').textContent = data.estadisticas.total_insumos || 0;
            document.getElementById('insumos-disponibles').textContent = data.estadisticas.insumos_disponibles || 0;
            document.getElementById('stock-bajo').textContent = data.estadisticas.stock_bajo || 0;
            document.getElementById('valor-inventario').textContent = '$' + parseFloat(data.estadisticas.valor_inventario || 0).toLocaleString('es-CL');
        }
    })
    .catch(error => console.error('Error al cargar estadísticas:', error));
}

function getCategoriaBadgeClass(cat) {
    const clases = {
        'fertilizante': 'vgh-badge-green',
        'pesticida': 'vgh-badge-red',
        'herbicida': 'vgh-badge-gold',
        'semilla': 'vgh-badge-blue',
        'combustible': 'vgh-badge-wine',
        'herramienta': 'vgh-badge-gray',
        'otro': 'vgh-badge-gray'
    };
    return clases[cat] || 'vgh-badge-gray';
}

function getCategoriaLabel(cat) {
    const labels = {
        'fertilizante': 'Fertilizante',
        'pesticida': 'Pesticida',
        'herbicida': 'Herbicida',
        'semilla': 'Semilla',
        'combustible': 'Combustible',
        'herramienta': 'Herramienta',
        'otro': 'Otro'
    };
    return labels[cat] || cat;
}

function getStockIcon(stockActual, stockMinimo) {
    if (parseFloat(stockActual) <= 0) return '<i class="fas fa-times-circle text-danger" title="Agotado"></i>';
    if (stockMinimo && parseFloat(stockActual) <= parseFloat(stockMinimo)) return '<i class="fas fa-exclamation-triangle text-warning" title="Stock bajo"></i>';
    return '<i class="fas fa-check-circle text-success" title="Stock disponible"></i>';
}

function actualizarInfoPaginacion(total, paginaActual) {
    const inicio = total > 0 ? ((paginaActual - 1) * registrosPorPagina) + 1 : 0;
    const fin = Math.min(paginaActual * registrosPorPagina, total);
    document.getElementById('info-paginacion').innerHTML = 
        `Mostrando <strong>${inicio}</strong> a <strong>${fin}</strong> de <strong>${total}</strong> insumos`;
}

function actualizarPaginacion(total, paginaActual) {
    totalPaginas = Math.ceil(total / registrosPorPagina);
    const paginacion = document.getElementById('paginacion');
    
    if (totalPaginas <= 1) {
        paginacion.innerHTML = '';
        return;
    }
    
    let html = '';
    const prevDisabled = paginaActual <= 1 ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${prevDisabled}" onclick="cargarInsumos(${paginaActual - 1})" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button></li>`;
    
    const maxPages = 5;
    let startPage = Math.max(1, paginaActual - 2);
    let endPage = Math.min(totalPaginas, startPage + maxPages - 1);
    
    if (endPage - startPage < maxPages - 1) {
        startPage = Math.max(1, endPage - maxPages + 1);
    }
    
    if (startPage > 1) {
        html += `<li><button type="button" class="vgh-page-btn" onclick="cargarInsumos(1)">1</button></li>`;
        if (startPage > 2) html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const active = i === paginaActual ? 'active' : '';
        html += `<li><button type="button" class="vgh-page-btn ${active}" onclick="cargarInsumos(${i})">${i}</button></li>`;
    }
    
    if (endPage < totalPaginas) {
        if (endPage < totalPaginas - 1) html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
        html += `<li><button type="button" class="vgh-page-btn" onclick="cargarInsumos(${totalPaginas})">${totalPaginas}</button></li>`;
    }
    
    const nextDisabled = paginaActual >= totalPaginas ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${nextDisabled}" onclick="cargarInsumos(${paginaActual + 1})" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button></li>`;
    
    paginacion.innerHTML = html;
}

function limpiarFiltros() {
    document.getElementById('filtro_nombre').value = '';
    document.getElementById('filtro_categoria').value = '';
    document.getElementById('filtro_stock').value = '';
    document.getElementById('filtro_estado').value = '';
    cargarInsumos(1);
}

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

function abrirModalMovimiento(id, nombre, stockActual, unidad) {
    document.getElementById('insumo_id').value = id;
    document.getElementById('nombre-insumo-modal').textContent = nombre;
    document.getElementById('stock-actual-modal').textContent = `${parseFloat(stockActual).toLocaleString('es-CL')} ${unidad}`;
    document.getElementById('form-movimiento-stock').reset();
    document.getElementById('insumo_id').value = id;
    
    const modal = new bootstrap.Modal(document.getElementById('modalMovimientoStock'));
    modal.show();
}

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
            showAlert('Movimiento de stock registrado correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalMovimientoStock')).hide();
            cargarInsumos(paginaActual);
            cargarEstadisticas();
        } else {
            showAlert('Error al registrar el movimiento: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('Error de conexión al registrar el movimiento', 'error');
    });
}

function confirmarEliminacion(id, nombre) {
    if (confirm(`¿Está seguro de que desea eliminar el insumo "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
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
                showAlert('Insumo eliminado correctamente', 'success');
                cargarInsumos(paginaActual);
                cargarEstadisticas();
            } else {
                showAlert('Error al eliminar el insumo: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error de conexión al eliminar el insumo', 'error');
        });
    }
}
</script>
<?= $this->endSection() ?>