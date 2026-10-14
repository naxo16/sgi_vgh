<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card-header">
        <h2 class="vgh-card-title">
            <i class="fas fa-map-marked-alt"></i>
            Gestión de Sectores y Cuarteles
        </h2>
        <a href="<?= base_url('/sectores/crear') ?>" class="vgh-btn vgh-btn-primary">
            <i class="fas fa-plus"></i>
            Agregar Sector
        </a>
    </div>

    <div class="vgh-card-body">
        <!-- Filtros de búsqueda -->
        <div class="vgh-filter-bar">
            <div class="vgh-input-group">
                <i class="fas fa-search"></i>
                <input type="text" class="vgh-input" id="buscarSector" placeholder="Buscar por nombre, cepa o ubicación...">
            </div>
            <div>
                <select class="vgh-select" id="filtroTipo">
                    <option value="">Todos los tipos</option>
                    <option value="cultivo">Cultivo Vitícola</option>
                    <option value="pastoreo">Pastoreo</option>
                    <option value="forestal">Forestal</option>
                    <option value="infraestructura">Bodega e Instalaciones</option>
                    <option value="otro">Otros Sectores</option>
                </select>
            </div>
            <div>
                <select class="vgh-select" id="filtroEstado">
                    <option value="">Todos los estados</option>
                    <option value="1">Activos</option>
                    <option value="0">Inactivos</option>
                </select>
            </div>
            <div>
                <button type="button" class="vgh-btn vgh-btn-secondary w-100" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser"></i>
                    Limpiar
                </button>
            </div>
        </div>

        <!-- Estadísticas del Módulo (VGH Stat Cards) -->
        <div class="vgh-stat-grid" id="estadisticas">
            <div class="vgh-stat-card wine">
                <div class="vgh-stat-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="totalSectores">0</span>
                    <span class="vgh-stat-lbl">Total Sectores</span>
                </div>
            </div>

            <div class="vgh-stat-card green">
                <div class="vgh-stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="sectoresActivos">0</span>
                    <span class="vgh-stat-lbl">Sectores Activos</span>
                </div>
            </div>

            <div class="vgh-stat-card gold">
                <div class="vgh-stat-icon">
                    <i class="fas fa-ruler-combined"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="areaTotal">0</span>
                    <span class="vgh-stat-lbl">Superficie Total (ha)</span>
                </div>
            </div>

            <div class="vgh-stat-card slate">
                <div class="vgh-stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="vgh-stat-info">
                    <span class="vgh-stat-val" id="laboresRecientes">0</span>
                    <span class="vgh-stat-lbl">Labores Este Mes</span>
                </div>
            </div>
        </div>

        <!-- Tabla de Sectores -->
        <div class="vgh-table-container">
            <table class="vgh-table" id="tablaSectoresContainer">
                <thead>
                    <tr>
                        <th><i class="fas fa-tag"></i> Nombre Sector</th>
                        <th><i class="fas fa-layer-group"></i> Tipo</th>
                        <th><i class="fas fa-map-pin"></i> Ubicación</th>
                        <th><i class="fas fa-vector-square"></i> Área</th>
                        <th><i class="fas fa-toggle-on"></i> Estado</th>
                        <th><i class="fas fa-history"></i> Última Labor</th>
                        <th class="text-center"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaSectores">
                    <!-- Los datos se cargan dinámicamente con AJAX (50 por página) -->
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada (50 registros por página) -->
        <div class="vgh-pagination-bar">
            <div class="vgh-pagination-info" id="infoSectores">
                Cargando sectores...
            </div>
            <nav aria-label="Paginación de sectores">
                <ul class="vgh-pagination" id="paginacion"></ul>
            </nav>
        </div>

        <!-- Mensaje cuando no hay datos -->
        <div id="sinDatos" class="text-center py-5" style="display: none;">
            <i class="fas fa-map-marked-alt fa-3x text-muted mb-3 d-block"></i>
            <h5 class="text-muted">No se encontraron sectores</h5>
            <p class="text-muted">Prueba cambiando los criterios de filtro o crea uno nuevo.</p>
            <a href="<?= base_url('/sectores/crear') ?>" class="vgh-btn vgh-btn-primary mt-2">
                <i class="fas fa-plus"></i>
                Crear Sector
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let paginaActual = 1;
const sectoresPorPagina = 50;

document.addEventListener('DOMContentLoaded', function() {
    cargarSectores(1);
    cargarEstadisticas();
    
    // Event listeners para filtros reactivos
    document.getElementById('buscarSector').addEventListener('input', debounce(() => cargarSectores(1), 300));
    document.getElementById('filtroTipo').addEventListener('change', () => cargarSectores(1));
    document.getElementById('filtroEstado').addEventListener('change', () => cargarSectores(1));
});

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

function cargarSectores(pagina = 1) {
    paginaActual = pagina;
    
    const filtros = {
        nombre: document.getElementById('buscarSector').value,
        tipo: document.getElementById('filtroTipo').value,
        estado: document.getElementById('filtroEstado').value,
        pagina: pagina,
        limite: sectoresPorPagina
    };
    
    const params = new URLSearchParams();
    Object.keys(filtros).forEach(key => {
        if (filtros[key] !== '') params.append(key, filtros[key]);
    });

    const tbody = document.getElementById('tablaSectores');
    tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin me-2"></i>Cargando sectores...</td></tr>`;
    
    fetch(`<?= base_url('/sectores/api/listar') ?>?${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarSectores(data.sectores);
                mostrarPaginacion(data.total, data.pagina, data.totalPaginas);
            } else {
                tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Error al cargar sectores: ${data.message}</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Error de conexión al cargar sectores</td></tr>`;
        });
}

function mostrarSectores(sectores) {
    const tbody = document.getElementById('tablaSectores');
    const sinDatos = document.getElementById('sinDatos');
    const container = document.getElementById('tablaSectoresContainer');
    
    if (!sectores || sectores.length === 0) {
        tbody.innerHTML = '';
        sinDatos.style.display = 'block';
        container.style.display = 'none';
        return;
    }
    
    sinDatos.style.display = 'none';
    container.style.display = '';
    
    tbody.innerHTML = sectores.map(sector => `
        <tr>
            <td>
                <strong>${sector.nombre_sector}</strong>
                ${sector.descripcion ? `<br><small class="text-muted">${sector.descripcion}</small>` : ''}
            </td>
            <td>
                <span class="vgh-badge ${getTipoBadgeClass(sector.tipo_sector)}">
                    ${getTipoLabel(sector.tipo_sector)}
                </span>
            </td>
            <td>
                ${sector.ubicacion || '<span class="text-muted">No especificada</span>'}
            </td>
            <td>
                <strong>${sector.area_hectareas}</strong> ha
            </td>
            <td>
                ${sector.is_active ? 
                    '<span class="vgh-badge vgh-badge-green"><i class="fas fa-check-circle"></i> Activo</span>' : 
                    '<span class="vgh-badge vgh-badge-red"><i class="fas fa-times-circle"></i> Inactivo</span>'
                }
            </td>
            <td>
                ${sector.ultima_labor ? 
                    `<small>${formatearFecha(sector.ultima_labor)}</small>` : 
                    '<span class="text-muted">Sin labores</span>'
                }
            </td>
            <td class="text-center">
                <div class="vgh-action-group">
                    <a href="<?= base_url('/sectores/ver/') ?>${sector.id_sector}" 
                       class="vgh-action-btn view" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/sectores/editar/') ?>${sector.id_sector}" 
                       class="vgh-action-btn edit" title="Editar">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="vgh-action-btn delete" 
                            onclick="confirmarEliminacion(${sector.id_sector}, '${sector.nombre_sector}')" 
                            title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function cargarEstadisticas() {
    fetch('<?= base_url('/sectores/api/estadisticas') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.estadisticas) {
                document.getElementById('totalSectores').textContent = data.estadisticas.total_sectores || 0;
                document.getElementById('sectoresActivos').textContent = data.estadisticas.sectores_activos || 0;
                document.getElementById('areaTotal').textContent = parseFloat(data.estadisticas.area_total || 0).toFixed(1);
                document.getElementById('laboresRecientes').textContent = data.estadisticas.labores_mes || 0;
            }
        })
        .catch(error => console.error('Error al cargar estadísticas:', error));
}

function mostrarPaginacion(total, paginaActual, totalPaginas) {
    const paginacion = document.getElementById('paginacion');
    const info = document.getElementById('infoSectores');
    
    const inicio = total > 0 ? ((paginaActual - 1) * sectoresPorPagina) + 1 : 0;
    const fin = Math.min(paginaActual * sectoresPorPagina, total);
    
    if (info) {
        info.innerHTML = `Mostrando <strong>${inicio}</strong> a <strong>${fin}</strong> de <strong>${total}</strong> sectores`;
    }

    if (totalPaginas <= 1) {
        paginacion.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Botón anterior
    const prevDisabled = paginaActual <= 1 ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${prevDisabled}" onclick="cargarSectores(${paginaActual - 1})" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button></li>`;
    
    // Números de página con ventana deslizante
    const maxPages = 5;
    let startPage = Math.max(1, paginaActual - 2);
    let endPage = Math.min(totalPaginas, startPage + maxPages - 1);
    
    if (endPage - startPage < maxPages - 1) {
        startPage = Math.max(1, endPage - maxPages + 1);
    }
    
    if (startPage > 1) {
        html += `<li><button type="button" class="vgh-page-btn" onclick="cargarSectores(1)">1</button></li>`;
        if (startPage > 2) {
            html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
        }
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const active = i === paginaActual ? 'active' : '';
        html += `<li><button type="button" class="vgh-page-btn ${active}" onclick="cargarSectores(${i})">${i}</button></li>`;
    }
    
    if (endPage < totalPaginas) {
        if (endPage < totalPaginas - 1) {
            html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
        }
        html += `<li><button type="button" class="vgh-page-btn" onclick="cargarSectores(${totalPaginas})">${totalPaginas}</button></li>`;
    }
    
    // Botón siguiente
    const nextDisabled = paginaActual >= totalPaginas ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${nextDisabled}" onclick="cargarSectores(${paginaActual + 1})" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button></li>`;
    
    paginacion.innerHTML = html;
}

function getTipoBadgeClass(tipo) {
    const clases = {
        'cultivo': 'vgh-badge-wine',
        'pastoreo': 'vgh-badge-green',
        'forestal': 'vgh-badge-gold',
        'infraestructura': 'vgh-badge-blue',
        'otro': 'vgh-badge-gray'
    };
    return clases[tipo] || 'vgh-badge-gray';
}

function getTipoLabel(tipo) {
    const labels = {
        'cultivo': 'Cultivo Vitícola',
        'pastoreo': 'Pastoreo',
        'forestal': 'Forestal',
        'infraestructura': 'Infraestructura',
        'otro': 'Otro'
    };
    return labels[tipo] || tipo;
}

function formatearFecha(fecha) {
    return new Date(fecha).toLocaleDateString('es-CL');
}

function limpiarFiltros() {
    document.getElementById('buscarSector').value = '';
    document.getElementById('filtroTipo').value = '';
    document.getElementById('filtroEstado').value = '';
    cargarSectores(1);
}

function confirmarEliminacion(id, nombre) {
    if (confirm(`¿Está seguro de que desea eliminar el sector "${nombre}"?\n\nEsta acción no se puede deshacer.`)) {
        fetch(`<?= base_url('/sectores/eliminar/') ?>${id}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Sector eliminado exitosamente', 'success');
                cargarSectores(paginaActual);
                cargarEstadisticas();
            } else {
                showAlert('Error al eliminar sector: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error de conexión al eliminar sector', 'error');
        });
    }
}
</script>
<?= $this->endSection() ?>