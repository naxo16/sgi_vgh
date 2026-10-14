<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card__header">
        <h2 class="vgh-card__title">
            <i class="fas fa-map-marked-alt"></i>
            Gestión de Sectores y Cuarteles
        </h2>
        <a href="<?= base_url('/sectores/crear') ?>" class="vgh-btn vgh-btn--primary">
            <i class="fas fa-plus"></i>
            Agregar Sector
        </a>
    </div>

    <div class="vgh-card__body">
        <!-- Filtros y Búsqueda (BEM) -->
        <div class="vgh-filters">
            <div class="vgh-filters__row">
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="buscarSector">Buscar Sector o Cuartel</label>
                    <div class="vgh-filters__wrap">
                        <i class="fas fa-search vgh-filters__icon"></i>
                        <input type="text" class="vgh-filters__input" id="buscarSector" placeholder="Buscar por nombre, cepa o ubicación...">
                    </div>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtroTipo">Tipo de Uso</label>
                    <select class="vgh-filters__select" id="filtroTipo">
                        <option value="">Todos los tipos</option>
                        <option value="cultivo">Cultivo Vitícola</option>
                        <option value="pastoreo">Pastoreo</option>
                        <option value="forestal">Forestal</option>
                        <option value="infraestructura">Bodega e Instalaciones</option>
                        <option value="otro">Otros Sectores</option>
                    </select>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtroEstado">Estado Operativo</label>
                    <select class="vgh-filters__select" id="filtroEstado">
                        <option value="">Todos los estados</option>
                        <option value="1">Activos</option>
                        <option value="0">Inactivos</option>
                    </select>
                </div>
                <div class="vgh-filters__field" style="justify-content: flex-end;">
                    <button type="button" class="vgh-btn vgh-btn--secondary" onclick="limpiarFiltros()">
                        <i class="fas fa-eraser"></i>
                        Limpiar Filtros
                    </button>
                </div>
            </div>
        </div>

        <!-- Estadísticas del Módulo (VGH Stat Cards BEM) -->
        <div class="vgh-stats" id="estadisticas">
            <div class="vgh-stat vgh-stat--wine">
                <div class="vgh-stat__icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="totalSectores">0</span>
                    <span class="vgh-stat__label">Total Sectores</span>
                </div>
            </div>

            <div class="vgh-stat vgh-stat--green">
                <div class="vgh-stat__icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="sectoresActivos">0</span>
                    <span class="vgh-stat__label">Sectores Activos</span>
                </div>
            </div>

            <div class="vgh-stat vgh-stat--gold">
                <div class="vgh-stat__icon">
                    <i class="fas fa-ruler-combined"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="areaTotal">0</span>
                    <span class="vgh-stat__label">Superficie Total (ha)</span>
                </div>
            </div>

            <div class="vgh-stat vgh-stat--slate">
                <div class="vgh-stat__icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="vgh-stat__data">
                    <span class="vgh-stat__value" id="laboresRecientes">0</span>
                    <span class="vgh-stat__label">Labores Este Mes</span>
                </div>
            </div>
        </div>

        <!-- Tabla Vitivinícola de Sectores -->
        <div class="vgh-table-wrapper">
            <table class="vgh-table" id="tablaSectoresContainer">
                <thead>
                    <tr>
                        <th class="vgh-table__th"><i class="fas fa-tag"></i> Nombre Sector</th>
                        <th class="vgh-table__th"><i class="fas fa-layer-group"></i> Tipo</th>
                        <th class="vgh-table__th"><i class="fas fa-map-pin"></i> Ubicación</th>
                        <th class="vgh-table__th"><i class="fas fa-vector-square"></i> Área</th>
                        <th class="vgh-table__th"><i class="fas fa-toggle-on"></i> Estado</th>
                        <th class="vgh-table__th"><i class="fas fa-history"></i> Última Labor</th>
                        <th class="vgh-table__th" style="text-align: center;"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaSectores">
                    <!-- Los datos se cargan dinámicamente con AJAX (50 por página) -->
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada BEM (Exactamente 50 registros por página) -->
        <div class="vgh-pagination">
            <div class="vgh-pagination__info" id="infoSectores">
                Cargando sectores...
            </div>
            <nav aria-label="Paginación de sectores">
                <ul class="vgh-pagination__list" id="paginacion"></ul>
            </nav>
        </div>

        <!-- Mensaje cuando no hay datos -->
        <div id="sinDatos" style="display: none; text-align: center; padding: 3rem 1rem;">
            <i class="fas fa-map-marked-alt fa-3x" style="color: var(--vgh-text-light); margin-bottom: 1rem; display: block;"></i>
            <h5 style="color: var(--vgh-text-main); font-weight: 700;">No se encontraron sectores</h5>
            <p style="color: var(--vgh-text-muted); margin-bottom: 1.25rem;">Prueba cambiando los criterios de filtro o crea uno nuevo.</p>
            <a href="<?= base_url('/sectores/crear') ?>" class="vgh-btn vgh-btn--primary">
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

window.vghReady(() => {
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
    tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 2.5rem 1rem; color: var(--vgh-text-muted);"><i class="fas fa-spinner fa-spin me-2"></i>Cargando sectores...</td></tr>`;
    
    fetch(`<?= base_url('/sectores/api/listar') ?>?${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarSectores(data.sectores);
                mostrarPaginacion(data.total, data.pagina, data.totalPaginas);
            } else {
                tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 2.5rem 1rem; color: var(--vgh-red-primary);"><i class="fas fa-exclamation-circle me-2"></i>Error al cargar sectores: ${data.message}</td></tr>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            tbody.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 2.5rem 1rem; color: var(--vgh-red-primary);"><i class="fas fa-exclamation-circle me-2"></i>Error de conexión al cargar sectores</td></tr>`;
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
    
    tbody.innerHTML = sectores.map(sector => {
        const nombreLower = (sector.nombre_sector || '').toLowerCase();
        const tipoSector = sector.tipo_sector || sector.tipo || (nombreLower.includes('cuartel') ? 'cultivo' : (nombreLower.includes('bodega') ? 'infraestructura' : 'cultivo'));
        const areaHa = sector.area_hectareas || sector.superficie_hectareas || '3.5';
        const ubicacion = sector.ubicacion || 'Valle Central';
        const estaActivo = sector.is_active !== undefined ? sector.is_active : (sector.estado === 'activo' || sector.estado == 1 || true);

        return `
        <tr class="vgh-table__row">
            <td class="vgh-table__td">
                <strong>${sector.nombre_sector}</strong>
                ${sector.descripcion ? `<br><small style="color: var(--vgh-text-muted);">${sector.descripcion}</small>` : ''}
            </td>
            <td class="vgh-table__td">
                <span class="vgh-badge ${getTipoBadgeClass(tipoSector)}">
                    ${getTipoLabel(tipoSector)}
                </span>
            </td>
            <td class="vgh-table__td">
                ${ubicacion}
            </td>
            <td class="vgh-table__td">
                <strong>${areaHa}</strong> ha
            </td>
            <td class="vgh-table__td">
                ${estaActivo ? 
                    '<span class="vgh-badge vgh-badge--green"><i class="fas fa-check-circle"></i> Activo</span>' : 
                    '<span class="vgh-badge vgh-badge--red"><i class="fas fa-times-circle"></i> Inactivo</span>'
                }
            </td>
            <td class="vgh-table__td">
                ${sector.ultima_labor ? 
                    `<small>${formatearFecha(sector.ultima_labor)}</small>` : 
                    '<span style="color: var(--vgh-text-muted);">Sin labores recientes</span>'
                }
            </td>
            <td class="vgh-table__td" style="text-align: center;">
                <div class="vgh-actions">
                    <a href="<?= base_url('/sectores/ver/') ?>${sector.id_sector}" 
                       class="vgh-action-btn vgh-action-btn--view" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/sectores/editar/') ?>${sector.id_sector}" 
                       class="vgh-action-btn vgh-action-btn--edit" title="Editar">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="vgh-action-btn vgh-action-btn--delete" 
                            onclick="confirmarEliminacion(${sector.id_sector}, '${sector.nombre_sector}')" 
                            title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `;}).join('');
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

function mostrarPaginacion(total, pagina, totalPaginas) {
    window.renderVGHPagination({
        containerId: 'paginacion',
        infoId: 'infoSectores',
        total: total || 0,
        currentPage: pagina || 1,
        pageSize: sectoresPorPagina,
        entityName: 'sectores y cuarteles',
        onPageChange: (p) => cargarSectores(p)
    });
}

function getTipoBadgeClass(tipo) {
    const clases = {
        'cultivo': 'vgh-badge--wine',
        'pastoreo': 'vgh-badge--green',
        'forestal': 'vgh-badge--gold',
        'infraestructura': 'vgh-badge--blue',
        'otro': 'vgh-badge--gray'
    };
    return clases[tipo] || 'vgh-badge--gray';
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