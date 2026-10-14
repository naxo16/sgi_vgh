<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card-header">
        <h2 class="vgh-card-title">
            <i class="fas fa-seedling"></i>
            Cuaderno de Campo &mdash; Registro de Labores
        </h2>
        <a href="<?= base_url('/labores/crear') ?>" class="vgh-btn vgh-btn-primary">
            <i class="fas fa-plus"></i>
            Registrar Labor
        </a>
    </div>

    <div class="vgh-card-body">
        <!-- Filtros de búsqueda -->
        <div class="vgh-filter-bar mb-3">
            <div>
                <label class="form-label text-muted small fw-bold">Fecha Desde:</label>
                <input type="date" class="vgh-input no-icon" id="filtro_fecha_desde" name="filtro_fecha_desde">
            </div>
            <div>
                <label class="form-label text-muted small fw-bold">Fecha Hasta:</label>
                <input type="date" class="vgh-input no-icon" id="filtro_fecha_hasta" name="filtro_fecha_hasta">
            </div>
            <div>
                <label class="form-label text-muted small fw-bold">Trabajador Asignado:</label>
                <select class="vgh-select" id="filtro_personal" name="filtro_personal">
                    <option value="">Todos los trabajadores</option>
                </select>
            </div>
            <div>
                <label class="form-label text-muted small fw-bold">Cuartel o Sector:</label>
                <select class="vgh-select" id="filtro_sector" name="filtro_sector">
                    <option value="">Todos los sectores</option>
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="vgh-input-group" style="max-width: 450px;">
                <i class="fas fa-search"></i>
                <input type="text" class="vgh-input" id="buscar_labor" 
                       placeholder="Buscar por labor, cuartel, operario o notas...">
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="vgh-btn vgh-btn-secondary" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser"></i>
                    Limpiar Filtros
                </button>
                <button type="button" class="vgh-btn vgh-btn-success" onclick="exportarLabores()">
                    <i class="fas fa-file-excel"></i>
                    Exportar
                </button>
            </div>
        </div>

        <!-- Estadísticas del Cuaderno de Campo (VGH Stat Cards) -->
        <div class="vgh-stat-grid" id="estadisticas_labores">
            <div class="vgh-stat-card wine">
                <div class="vgh-stat-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="total_labores">0</span>
                    <span class="vgh-stat-lbl">Total Labores</span>
                </div>
            </div>

            <div class="vgh-stat-card green">
                <div class="vgh-stat-icon">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="total_horas">0h</span>
                    <span class="vgh-stat-lbl">Horas en Terreno</span>
                </div>
            </div>

            <div class="vgh-stat-card gold">
                <div class="vgh-stat-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="sectores_activos">0</span>
                    <span class="vgh-stat-lbl">Sectores Atendidos</span>
                </div>
            </div>

            <div class="vgh-stat-card blue">
                <div class="vgh-stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="personal_activo">0</span>
                    <span class="vgh-stat-lbl">Personal en Faena</span>
                </div>
            </div>
        </div>

        <!-- Tabla de Labores -->
        <div class="vgh-table-container">
            <table class="vgh-table" id="tabla_labores">
                <thead>
                    <tr>
                        <th><i class="fas fa-calendar-alt"></i> Fecha</th>
                        <th><i class="fas fa-user"></i> Personal</th>
                        <th><i class="fas fa-map-marker-alt"></i> Sector</th>
                        <th><i class="fas fa-clipboard-list"></i> Labor Agrícola</th>
                        <th><i class="fas fa-clock"></i> Horas</th>
                        <th><i class="fas fa-boxes"></i> Insumos</th>
                        <th><i class="fas fa-info-circle"></i> Estado</th>
                        <th class="text-center"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody_labores">
                    <!-- Los datos se cargan dinámicamente con AJAX (50 por página) -->
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada (50 registros por página) -->
        <div class="vgh-pagination-bar">
            <div class="vgh-pagination-info" id="info_labores">
                Cargando registros del cuaderno...
            </div>
            <nav aria-label="Paginación de labores">
                <ul class="vgh-pagination" id="paginacion"></ul>
            </nav>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let paginaActual = 1;
const laboresPorPagina = 50;

document.addEventListener('DOMContentLoaded', () => {
    cargarPersonal();
    cargarSectores();
    cargarLabores(1);

    // Event listeners para filtros reactivos
    document.getElementById('filtro_fecha_desde').addEventListener('change', () => cargarLabores(1));
    document.getElementById('filtro_fecha_hasta').addEventListener('change', () => cargarLabores(1));
    document.getElementById('filtro_personal').addEventListener('change', () => cargarLabores(1));
    document.getElementById('filtro_sector').addEventListener('change', () => cargarLabores(1));

    let timeoutBusqueda;
    document.getElementById('buscar_labor').addEventListener('input', () => {
        clearTimeout(timeoutBusqueda);
        timeoutBusqueda = setTimeout(() => {
            cargarLabores(1);
        }, 350);
    });
});

function cargarPersonal() {
    fetch('<?= base_url('/personal/listar') ?>')
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById('filtro_personal');
            select.innerHTML = '<option value="">Todos los trabajadores</option>';
            if (data.success && data.data) {
                data.data.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id_personal;
                    opt.textContent = p.nombre_completo;
                    select.appendChild(opt);
                });
            }
        })
        .catch(err => console.error('Error al cargar personal:', err));
}

function cargarSectores() {
    fetch('<?= base_url('/sectores/listar') ?>')
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById('filtro_sector');
            select.innerHTML = '<option value="">Todos los sectores</option>';
            if (data.success && data.data) {
                data.data.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id_sector;
                    opt.textContent = s.nombre_sector;
                    select.appendChild(opt);
                });
            }
        })
        .catch(err => console.error('Error al cargar sectores:', err));
}

function cargarLabores(pagina = 1) {
    paginaActual = pagina;
    const tbody = document.getElementById('tbody_labores');
    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Cargando labores del cuaderno...</td></tr>';
    
    const filtros = {
        fecha_desde: document.getElementById('filtro_fecha_desde').value,
        fecha_hasta: document.getElementById('filtro_fecha_hasta').value,
        personal_id: document.getElementById('filtro_personal').value,
        sector_id: document.getElementById('filtro_sector').value,
        busqueda: document.getElementById('buscar_labor').value,
        pagina: paginaActual
    };

    const params = new URLSearchParams();
    Object.keys(filtros).forEach(key => {
        if (filtros[key] !== '') params.append(key, filtros[key]);
    });

    fetch(`<?= base_url('/labores/listar') ?>?${params}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                mostrarLabores(data.data);
                mostrarEstadisticas(data.estadisticas);
                mostrarPaginacion(data.paginacion);
            } else {
                tbody.innerHTML = `<tr><td colspan="8" class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Error: ${data.message}</td></tr>`;
            }
        })
        .catch(err => {
            console.error('Error:', err);
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Error de conexión al cargar labores</td></tr>';
        });
}

function mostrarLabores(labores) {
    const tbody = document.getElementById('tbody_labores');
    
    if (!labores || labores.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-5 text-muted">
                    <i class="fas fa-seedling fa-3x mb-3 d-block text-muted"></i>
                    No se encontraron labores agrícolas registradas con los filtros seleccionados.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = labores.map(labor => {
        const fecha = new Date(labor.fecha_labor).toLocaleDateString('es-CL');
        const insumosCount = labor.insumos_count || 0;
        const insumosBadge = insumosCount > 0 ? 
            `<span class="vgh-badge vgh-badge-wine"><i class="fas fa-boxes"></i> ${insumosCount} insumo${insumosCount > 1 ? 's' : ''}</span>` : 
            '<span class="text-muted small">Sin insumos</span>';
        
        const desc = labor.tipo_labor || labor.descripcion_labor || 'Labor vitícola';

        return `
            <tr>
                <td><strong>${fecha}</strong></td>
                <td>${labor.nombre_completo || labor.nombre_personal || 'Sin asignar'}</td>
                <td><span class="vgh-badge vgh-badge-gold">${labor.nombre_sector || 'General'}</span></td>
                <td>
                    <div style="max-width: 280px;" title="${labor.comentarios || desc}">
                        <strong>${desc}</strong>
                        ${labor.comentarios ? `<br><small class="text-muted">${labor.comentarios.substring(0, 50)}${labor.comentarios.length > 50 ? '...' : ''}</small>` : ''}
                    </div>
                </td>
                <td><span class="vgh-badge vgh-badge-green">${labor.horas_trabajadas || 8}h</span></td>
                <td>${insumosBadge}</td>
                <td>
                    <span class="vgh-badge vgh-badge-green"><i class="fas fa-check-circle"></i> Ejecutada</span>
                </td>
                <td class="text-center">
                    <div class="vgh-action-group">
                        <a href="<?= base_url('/labores/ver/') ?>${labor.id_labor}" class="vgh-action-btn view" title="Ver detalle de labor">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?= base_url('/labores/editar/') ?>${labor.id_labor}" class="vgh-action-btn edit" title="Editar labor">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="vgh-action-btn delete" title="Eliminar labor" 
                                onclick="confirmarEliminacion(${labor.id_labor})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function mostrarEstadisticas(stats) {
    if (!stats) return;
    document.getElementById('total_labores').textContent = stats.total_labores || 0;
    document.getElementById('total_horas').textContent = (stats.total_horas || 0) + 'h';
    document.getElementById('sectores_activos').textContent = stats.sectores_activos || 0;
    document.getElementById('personal_activo').textContent = stats.personal_activo || 0;
}

function mostrarPaginacion(pag) {
    const nav = document.getElementById('paginacion');
    const info = document.getElementById('info_labores');

    const total = pag ? pag.total_registros : 0;
    const actual = pag ? pag.pagina_actual : 1;
    const totalP = pag ? pag.total_paginas : 1;
    
    const inicio = total > 0 ? ((actual - 1) * laboresPorPagina) + 1 : 0;
    const fin = Math.min(actual * laboresPorPagina, total);

    if (info) {
        info.innerHTML = `Mostrando <strong>${inicio}</strong> a <strong>${fin}</strong> de <strong>${total}</strong> labores registradas`;
    }

    if (totalP <= 1) {
        nav.innerHTML = '';
        return;
    }

    let html = '';

    // Botón anterior
    const prevDisabled = actual <= 1 ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${prevDisabled}" onclick="cargarLabores(${actual - 1})" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button></li>`;

    // Ventana de páginas
    const maxPages = 5;
    let startPage = Math.max(1, actual - 2);
    let endPage = Math.min(totalP, startPage + maxPages - 1);

    if (endPage - startPage < maxPages - 1) {
        startPage = Math.max(1, endPage - maxPages + 1);
    }

    if (startPage > 1) {
        html += `<li><button type="button" class="vgh-page-btn" onclick="cargarLabores(1)">1</button></li>`;
        if (startPage > 2) html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
    }

    for (let i = startPage; i <= endPage; i++) {
        const activeClass = i === actual ? 'active' : '';
        html += `<li><button type="button" class="vgh-page-btn ${activeClass}" onclick="cargarLabores(${i})">${i}</button></li>`;
    }

    if (endPage < totalP) {
        if (endPage < totalP - 1) html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
        html += `<li><button type="button" class="vgh-page-btn" onclick="cargarLabores(${totalP})">${totalP}</button></li>`;
    }

    // Botón siguiente
    const nextDisabled = actual >= totalP ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${nextDisabled}" onclick="cargarLabores(${actual + 1})" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button></li>`;

    nav.innerHTML = html;
}

function limpiarFiltros() {
    document.getElementById('filtro_fecha_desde').value = '';
    document.getElementById('filtro_fecha_hasta').value = '';
    document.getElementById('filtro_personal').value = '';
    document.getElementById('filtro_sector').value = '';
    document.getElementById('buscar_labor').value = '';
    cargarLabores(1);
}

function exportarLabores() {
    const filtros = {
        fecha_desde: document.getElementById('filtro_fecha_desde').value,
        fecha_hasta: document.getElementById('filtro_fecha_hasta').value,
        personal_id: document.getElementById('filtro_personal').value,
        sector_id: document.getElementById('filtro_sector').value,
        busqueda: document.getElementById('buscar_labor').value
    };

    const params = new URLSearchParams(filtros).toString();
    window.open(`<?= base_url('/labores/exportar') ?>?${params}`, '_blank');
}

function confirmarEliminacion(id) {
    if (confirm('¿Está seguro de que desea eliminar esta labor del cuaderno de campo?\n\nEsta acción no se puede deshacer.')) {
        fetch(`<?= base_url('/labores/eliminar/') ?>${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                showAlert('Labor eliminada correctamente', 'success');
                cargarLabores(paginaActual);
            } else {
                showAlert('Error al eliminar labor: ' + response.message, 'error');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            showAlert('Error de conexión al eliminar la labor', 'error');
        });
    }
}
</script>
<?= $this->endSection() ?>