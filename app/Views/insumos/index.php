<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card__header">
        <h2 class="vgh-card__title">
            <i class="fas fa-boxes"></i>
            Control de Insumos y Bodega
        </h2>
        <a href="<?= base_url('/insumos/crear') ?>" class="vgh-btn vgh-btn--primary">
            <i class="fas fa-plus"></i>
            Agregar Insumo
        </a>
    </div>

    <div class="vgh-card__body">
        <!-- Filtros de Búsqueda (BEM) -->
        <div class="vgh-filters">
            <div class="vgh-filters__row">
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtro_nombre">Buscar Insumo</label>
                    <div class="vgh-filters__wrap">
                        <i class="fas fa-search vgh-filters__icon"></i>
                        <input type="text" class="vgh-filters__input" id="filtro_nombre" placeholder="Buscar por nombre o código...">
                    </div>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtro_categoria">Categoría</label>
                    <select class="vgh-filters__select" id="filtro_categoria">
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
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtro_stock">Nivel de Stock</label>
                    <select class="vgh-filters__select" id="filtro_stock">
                        <option value="">Cualquier nivel de stock</option>
                        <option value="disponible">Disponible</option>
                        <option value="bajo">Stock Crítico</option>
                        <option value="agotado">Agotado</option>
                    </select>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtro_estado">Estado</label>
                    <select class="vgh-filters__select" id="filtro_estado">
                        <option value="">Todos los estados</option>
                        <option value="1">Activos</option>
                        <option value="0">Inactivos</option>
                    </select>
                </div>
                <div class="vgh-filters__field" style="justify-content: flex-end; flex-direction: row; gap: 0.5rem; align-items: flex-end;">
                    <button type="button" class="vgh-btn vgh-btn--secondary" onclick="limpiarFiltros()" style="flex: 1;">
                        <i class="fas fa-eraser"></i>
                        Limpiar
                    </button>
                    <button type="button" class="vgh-btn vgh-btn--success" onclick="exportarDatos()">
                        <i class="fas fa-file-excel"></i>
                        Excel
                    </button>
                </div>
            </div>
        </div>

        <!-- Tarjetas de Estadísticas (VGH Stat Cards BEM) -->
        <div class="vgh-stats" id="estadisticas-cards">
            <div class="vgh-stat vgh-stat--wine">
                <div class="vgh-stat__icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="total-insumos">0</span>
                    <span class="vgh-stat__label">Total Insumos</span>
                </div>
            </div>

            <div class="vgh-stat vgh-stat--green">
                <div class="vgh-stat__icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="insumos-disponibles">0</span>
                    <span class="vgh-stat__label">Disponibles</span>
                </div>
            </div>

            <div class="vgh-stat vgh-stat--gold">
                <div class="vgh-stat__icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="stock-bajo">0</span>
                    <span class="vgh-stat__label">Stock Crítico</span>
                </div>
            </div>

            <div class="vgh-stat vgh-stat--slate">
                <div class="vgh-stat__icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="valor-inventario">$0</span>
                    <span class="vgh-stat__label">Valoración Bodega</span>
                </div>
            </div>
        </div>

        <!-- Tabla Vitivinícola de Insumos -->
        <div class="vgh-table-wrapper">
            <table class="vgh-table">
                <thead>
                    <tr>
                        <th class="vgh-table__th"><i class="fas fa-barcode"></i> Código</th>
                        <th class="vgh-table__th"><i class="fas fa-box"></i> Nombre</th>
                        <th class="vgh-table__th"><i class="fas fa-tags"></i> Categoría</th>
                        <th class="vgh-table__th"><i class="fas fa-cubes"></i> Stock Actual</th>
                        <th class="vgh-table__th"><i class="fas fa-balance-scale"></i> Unidad</th>
                        <th class="vgh-table__th"><i class="fas fa-tag"></i> Precio Unitario</th>
                        <th class="vgh-table__th"><i class="fas fa-calculator"></i> Valor Total</th>
                        <th class="vgh-table__th"><i class="fas fa-shield-alt"></i> Estado</th>
                        <th class="vgh-table__th" style="text-align: center;"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-insumos">
                    <!-- Los datos se cargan dinámicamente con AJAX (50 por página) -->
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada BEM (Exactamente 50 registros por página) -->
        <div class="vgh-pagination">
            <div class="vgh-pagination__info" id="info-paginacion">
                Cargando insumos...
            </div>
            <nav aria-label="Paginación de insumos">
                <ul class="vgh-pagination__list" id="paginacion"></ul>
            </nav>
        </div>
    </div>
</div>

<!-- Modal para Movimiento de Stock (Nativo Elegante) -->
<div class="modal fade" id="modalMovimientoStock" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="vgh-card__title" style="font-size: 1.2rem; margin: 0;">
                    <i class="fas fa-exchange-alt"></i> Movimiento de Stock
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form-movimiento-stock">
                    <input type="hidden" id="insumo_id" name="insumo_id">
                    
                    <div style="margin-bottom: 1rem;">
                        <span style="font-size: 0.8rem; text-transform: uppercase; font-weight: 700; color: var(--vgh-text-muted);">Insumo:</span>
                        <p style="font-weight: 700; font-size: 1.15rem; color: var(--vgh-wine-primary); margin-top: 0.2rem;" id="nombre-insumo-modal"></p>
                    </div>
                    
                    <div style="margin-bottom: 1.25rem;">
                        <span style="font-size: 0.8rem; text-transform: uppercase; font-weight: 700; color: var(--vgh-text-muted);">Stock Actual en Bodega:</span>
                        <p style="font-weight: 700; font-size: 1.05rem; color: var(--vgh-text-main); margin-top: 0.2rem;" id="stock-actual-modal"></p>
                    </div>
                    
                    <div style="margin-bottom: 1.25rem;">
                        <label for="tipo_movimiento" class="vgh-filters__label">Tipo de Movimiento:</label>
                        <select class="vgh-filters__select" id="tipo_movimiento" name="tipo_movimiento" required style="margin-top: 0.35rem;">
                            <option value="">Seleccionar operación...</option>
                            <option value="entrada">Entrada (Compra / Recepción de Bodega)</option>
                            <option value="salida">Salida (Consumo en Terreno / Cuaderno)</option>
                            <option value="ajuste">Ajuste de Inventario Físico</option>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 1.25rem;">
                        <label for="cantidad" class="vgh-filters__label">Cantidad:</label>
                        <input type="number" class="vgh-filters__input vgh-filters__input--no-icon" id="cantidad" name="cantidad" 
                               step="0.01" min="0.01" required placeholder="0.00" style="margin-top: 0.35rem;">
                    </div>
                    
                    <div style="margin-bottom: 1.25rem;">
                        <label for="motivo" class="vgh-filters__label">Motivo u Observaciones:</label>
                        <textarea class="vgh-filters__input vgh-filters__input--no-icon" id="motivo" name="motivo" rows="3" 
                                  placeholder="Detalle de la orden de compra, merma o faena..." style="margin-top: 0.35rem; resize: vertical;"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="vgh-btn vgh-btn--secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="vgh-btn vgh-btn--primary" onclick="guardarMovimientoStock()">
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
const registrosPorPagina = 50;

window.vghReady(() => {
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
    tbody.innerHTML = `<tr><td colspan="9" style="text-align: center; padding: 2.5rem 1rem; color: var(--vgh-text-muted);"><i class="fas fa-spinner fa-spin me-2"></i>Cargando insumos...</td></tr>`;
    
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
        } else {
            tbody.innerHTML = `<tr><td colspan="9" style="text-align: center; padding: 2.5rem 1rem; color: var(--vgh-red-primary);"><i class="fas fa-exclamation-circle me-2"></i>Error al cargar insumos: ${data.message}</td></tr>`;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tbody.innerHTML = `<tr><td colspan="9" style="text-align: center; padding: 2.5rem 1rem; color: var(--vgh-red-primary);"><i class="fas fa-exclamation-circle me-2"></i>Error de conexión al cargar insumos</td></tr>`;
    });
}

function mostrarInsumos(insumos) {
    const tbody = document.getElementById('tabla-insumos');
    
    if (!insumos || insumos.length === 0) {
        tbody.innerHTML = `
            <tr class="no-data-row">
                <td colspan="9" style="text-align: center; padding: 3rem 1rem; color: var(--vgh-text-muted);">
                    <i class="fas fa-boxes fa-3x" style="display: block; margin-bottom: 1rem; color: var(--vgh-text-light);"></i>
                    No se encontraron insumos con los filtros aplicados.
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = insumos.map(insumo => {
        const codigo = insumo.codigo_insumo || ('INS-' + String(insumo.id_insumo || 0).padStart(4, '0'));
        const stockNum = parseFloat(insumo.stock !== undefined ? insumo.stock : (insumo.stock_actual !== undefined ? insumo.stock_actual : 0)) || 0;
        const stockMin = insumo.stock_minimo !== undefined ? parseFloat(insumo.stock_minimo) : null;
        const unidad = insumo.unidad || insumo.unidad_medida || 'un';
        const precio = parseFloat(insumo.precio_unitario || 0);
        const valorTot = insumo.valor_total ? parseFloat(insumo.valor_total) : (stockNum * precio);
        const estaActivo = insumo.is_active !== undefined ? insumo.is_active : (insumo.estado ? (insumo.estado === 'activo' || insumo.estado == 1) : true);

        return `
        <tr class="vgh-table__row">
            <td class="vgh-table__td">
                <span class="vgh-badge vgh-badge--wine">${codigo}</span>
            </td>
            <td class="vgh-table__td">
                <div>
                    <strong>${insumo.nombre_insumo}</strong>
                    ${insumo.descripcion ? `<br><small style="color: var(--vgh-text-muted);">${insumo.descripcion.substring(0, 50)}${insumo.descripcion.length > 50 ? '...' : ''}</small>` : ''}
                </div>
            </td>
            <td class="vgh-table__td">
                <span class="vgh-badge ${getCategoriaBadgeClass(insumo.categoria)}">
                    ${getCategoriaLabel(insumo.categoria)}
                </span>
            </td>
            <td class="vgh-table__td">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <strong>${stockNum.toLocaleString('es-CL')}</strong>
                    ${getStockIcon(stockNum, stockMin)}
                </div>
                ${stockMin !== null ? `<small style="color: var(--vgh-text-muted);">Mín: ${stockMin.toLocaleString('es-CL')}</small>` : ''}
            </td>
            <td class="vgh-table__td">${unidad}</td>
            <td class="vgh-table__td">$${precio.toLocaleString('es-CL')}</td>
            <td class="vgh-table__td">
                <strong>$${valorTot.toLocaleString('es-CL')}</strong>
            </td>
            <td class="vgh-table__td">
                ${estaActivo ? 
                    '<span class="vgh-badge vgh-badge--green"><i class="fas fa-check-circle"></i> Activo</span>' : 
                    '<span class="vgh-badge vgh-badge--red"><i class="fas fa-times-circle"></i> Inactivo</span>'
                }
            </td>
            <td class="vgh-table__td" style="text-align: center;">
                <div class="vgh-actions">
                    <a href="<?= base_url('/insumos/ver/') ?>${insumo.id_insumo}" 
                       class="vgh-action-btn vgh-action-btn--view" title="Ver ficha técnica">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/insumos/editar/') ?>${insumo.id_insumo}" 
                       class="vgh-action-btn vgh-action-btn--edit" title="Editar insumo">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="vgh-action-btn vgh-action-btn--toggle" 
                            onclick="abrirModalMovimiento(${insumo.id_insumo}, '${insumo.nombre_insumo}', ${stockNum}, '${unidad}')" 
                            title="Registrar movimiento de stock">
                        <i class="fas fa-exchange-alt"></i>
                    </button>
                    <button type="button" class="vgh-action-btn vgh-action-btn--delete" 
                            onclick="confirmarEliminacion(${insumo.id_insumo}, '${insumo.nombre_insumo}')" 
                            title="Eliminar insumo">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `;}).join('');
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
        'fertilizante': 'vgh-badge--green',
        'pesticida': 'vgh-badge--red',
        'herbicida': 'vgh-badge--gold',
        'semilla': 'vgh-badge--blue',
        'combustible': 'vgh-badge--wine',
        'herramienta': 'vgh-badge--gray',
        'otro': 'vgh-badge--gray'
    };
    return clases[cat] || 'vgh-badge--gray';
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
    if (parseFloat(stockActual) <= 0) return '<i class="fas fa-times-circle" style="color: var(--vgh-red-primary);" title="Agotado"></i>';
    if (stockMinimo && parseFloat(stockActual) <= parseFloat(stockMinimo)) return '<i class="fas fa-exclamation-triangle" style="color: var(--vgh-amber-primary);" title="Stock bajo"></i>';
    return '<i class="fas fa-check-circle" style="color: var(--vgh-green-primary);" title="Stock disponible"></i>';
}

function actualizarPaginacion(total, pagina) {
    window.renderVGHPagination({
        containerId: 'paginacion',
        infoId: 'info-paginacion',
        total: total || 0,
        currentPage: pagina || 1,
        pageSize: registrosPorPagina,
        entityName: 'insumos de bodega',
        onPageChange: (p) => cargarInsumos(p)
    });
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
    
    const modalEl = document.getElementById('modalMovimientoStock');
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    } else {
        modalEl.classList.add('show');
    }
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
            const modalEl = document.getElementById('modalMovimientoStock');
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const instance = bootstrap.Modal.getInstance(modalEl);
                if (instance) instance.hide();
            } else {
                modalEl.classList.remove('show');
            }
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