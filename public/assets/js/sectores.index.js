// JS for sectores index (moved from inline view)
let paginaActual = 1;
const sectoresPorPagina = 10;

// Cargar datos al inicializar la página
document.addEventListener('DOMContentLoaded', function() {
    cargarSectores();
    cargarEstadisticas();
    
    // Event listeners para filtros
    const buscar = document.getElementById('buscarSector');
    if (buscar) buscar.addEventListener('input', debounce(cargarSectores, 300));
    const filtroTipo = document.getElementById('filtroTipo');
    if (filtroTipo) filtroTipo.addEventListener('change', cargarSectores);
    const filtroEstado = document.getElementById('filtroEstado');
    if (filtroEstado) filtroEstado.addEventListener('change', cargarSectores);

    // Delegación de eventos para botones de eliminar
    const tablaSectores = document.getElementById('tablaSectores');
    if (tablaSectores) {
        tablaSectores.addEventListener('click', function(e) {
            // Buscar si el click fue en un botón de eliminar o su icono hijo
            const botonEliminar = e.target.closest('.btn-eliminar-sector');
            if (botonEliminar) {
                e.preventDefault();
                const id = botonEliminar.getAttribute('data-id');
                const nombre = botonEliminar.getAttribute('data-nombre');
                console.log('Click delegado en eliminar sector:', id, nombre);
                confirmarEliminacion(id, nombre);
            }
        });
    }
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

// ... rest of functions copied from the view

function cargarSectores(pagina = 1) {
    paginaActual = pagina;
    const filtros = {
        buscar: (document.getElementById('buscarSector') || {}).value || '',
        tipo: (document.getElementById('filtroTipo') || {}).value || '',
        estado: (document.getElementById('filtroEstado') || {}).value || '',
        pagina: pagina,
        limite: sectoresPorPagina
    };
    const params = new URLSearchParams();
    Object.keys(filtros).forEach(key => {
        if (filtros[key]) params.append(key, filtros[key]);
    });
    fetch(`${window.BASE_URL || ''}/sectores/api/listar?${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                mostrarSectores(data.sectores);
                mostrarPaginacion(data.total, data.pagina, data.totalPaginas);
            } else {
                mostrarError('Error al cargar sectores: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarError('Error de conexión al cargar sectores');
        });
}

function mostrarSectores(sectores) {
    const tbody = document.getElementById('tablaSectores');
    const sinDatos = document.getElementById('sinDatos');
    if (!tbody) return;
    if (Array.isArray(sectores) && sectores.length === 0) {
        tbody.innerHTML = '';
        if (sinDatos) sinDatos.style.display = 'block';
        return;
    }
    if (sinDatos) sinDatos.style.display = 'none';

    tbody.innerHTML = sectores.map(sector => `
        <tr>
            <td>
                <strong>${sector.nombre_sector}</strong>
                ${sector.descripcion ? `<br><small class="text-muted">${sanitizeHTML(sector.descripcion)}</small>` : ''}
            </td>
            <td>
                ${(() => {
                    const tipo = (sector.tipo_sector === null || sector.tipo_sector === undefined) ? '' : sector.tipo_sector;
                    const label = tipo ? getTipoLabel(tipo) : 'No especificado';
                    const color = getTipoBadgeColor(tipo);
                    return `<span class="badge bg-${color}">${label}</span>`;
                })()}
            </td>
            <td>
                ${sector.ubicacion ? sanitizeHTML(sector.ubicacion) : '<span class="text-muted">No especificada</span>'}
            </td>
            <td>
                ${(() => {
                    const raw = sector.area_hectareas;
                    if (raw === null || raw === undefined || raw === '') {
                        return '<span class="fw-bold">—</span>' + ' ha';
                    }
                    const num = parseFloat(raw);
                    if (isNaN(num)) return '<span class="fw-bold">—</span>' + ' ha';
                    return `<span class="fw-bold">${num.toFixed(2)}</span> ha`;
                })()}
            </td>
            <td>
                ${(() => {
                    const active = sector.is_active === 1 || sector.is_active === '1' || sector.is_active === true;
                    return active ? '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Activo</span>' : '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Inactivo</span>';
                })()}
            </td>
            <td>
                    ${sector.ultima_labor ? 
                    `<small>${formatearFecha(sector.ultima_labor)}</small>` : 
                    '<span class="text-muted">Sin labores</span>'
                }
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <a href="${window.BASE_URL || ''}/sectores/ver/${sector.id_sector}" 
                       class="btn btn-outline-info" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="${window.BASE_URL || ''}/sectores/editar/${sector.id_sector}" 
                       class="btn btn-outline-warning" title="Editar">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-eliminar-sector" 
                            data-id="${sector.id_sector}"
                            data-nombre="${sanitizeHTML(sector.nombre_sector)}"
                            title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function cargarEstadisticas() {
    fetch(`${window.BASE_URL || ''}/sectores/api/estadisticas`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const e = data.estadisticas || {};
                const total = document.getElementById('totalSectores');
                const activos = document.getElementById('sectoresActivos');
                const area = document.getElementById('areaTotal');
                const labores = document.getElementById('laboresRecientes');
                if (total) total.textContent = e.total_sectores || 0;
                if (activos) activos.textContent = e.sectores_activos || 0;
                if (area) area.textContent = (parseFloat(e.area_total) || 0).toFixed(1);
                if (labores) labores.textContent = e.labores_mes || 0;
            }
        })
        .catch(error => console.error('Error al cargar estadísticas:', error));
}

function mostrarPaginacion(total, paginaActualVal, totalPaginas) {
    const paginacion = document.getElementById('paginacion');
    if (!paginacion) return;
    if (totalPaginas <= 1) {
        paginacion.innerHTML = '';
        return;
    }
    let html = '';
    if (paginaActualVal > 1) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarSectores(${paginaActualVal - 1}); return false;">` +
                `<i class="fas fa-chevron-left"></i></a></li>`;
    }
    const inicio = Math.max(1, paginaActualVal - 2);
    const fin = Math.min(totalPaginas, paginaActualVal + 2);
    for (let i = inicio; i <= fin; i++) {
        html += `<li class="page-item ${i === paginaActualVal ? 'active' : ''}"><a class="page-link" href="#" onclick="cargarSectores(${i}); return false;">${i}</a></li>`;
    }
    if (paginaActualVal < totalPaginas) {
        html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarSectores(${paginaActualVal + 1}); return false;">` +
                `<i class="fas fa-chevron-right"></i></a></li>`;
    }
    paginacion.innerHTML = html;
}

function getTipoBadgeColor(tipo) {
    const colores = {
        'cultivo': 'success',
        'pastoreo': 'info',
        'forestal': 'warning',
        'infraestructura': 'secondary',
        'otro': 'dark'
    };
    return colores[tipo] || 'secondary';
}

function getTipoLabel(tipo) {
    const labels = {
        'cultivo': 'Cultivo',
        'pastoreo': 'Pastoreo',
        'forestal': 'Forestal',
        'infraestructura': 'Infraestructura',
        'otro': 'Otro'
    };
    return labels[tipo] || tipo;
}

function formatearFecha(fecha) {
    try {
        return new Date(fecha).toLocaleDateString('es-CL');
    } catch (e) {
        return fecha;
    }
}

function sanitizeHTML(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function limpiarFiltros() {
    const b = document.getElementById('buscarSector'); if (b) b.value = '';
    const t = document.getElementById('filtroTipo'); if (t) t.value = '';
    const e = document.getElementById('filtroEstado'); if (e) e.value = '';
    cargarSectores(1);
}

function confirmarEliminacion(id, nombre) {
    console.log('confirmarEliminacion llamada con:', id, nombre);
    if (confirm(`¿Está seguro de que desea eliminar el sector "${nombre}"?\n\nEsta acción no se puede deshacer y también eliminará todas las labores asociadas a este sector.`)) {
        console.log('Usuario confirmó eliminación');
        eliminarSector(id);
    } else {
        console.log('Usuario canceló eliminación');
    }
}

function eliminarSector(id) {
    const url = `${window.BASE_URL || ''}/sectores/eliminar/${id}`;
    const meta = document.querySelector('meta[name="csrf-token"]');
    const token = meta ? meta.getAttribute('content') : null;
    const headers = {
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    };
    if (token) headers['X-CSRF-TOKEN'] = token;

    fetch(url, {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: headers
    })
    .then(response => {
        if (!response.ok && (response.status === 403 || response.status === 405)) {
            return fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: headers,
                body: JSON.stringify({ _method: 'DELETE' })
            }).then(r => r.json());
        }
        return response.json();
    })
    .then(data => {
        if (data && data.success) {
            mostrarAlerta('Sector eliminado exitosamente', 'success');
            cargarSectores(paginaActual);
            cargarEstadisticas();
        } else {
            const msg = data && data.message ? data.message : 'Error desconocido';
            mostrarAlerta('Error al eliminar sector: ' + msg, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al eliminar sector', 'error');
    });
}

function mostrarAlerta(mensaje, tipo) {
    const alertaDiv = document.createElement('div');
    alertaDiv.className = `alert alert-${tipo === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertaDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    const container = document.querySelector('.card-body') || document.querySelector('.container-fluid');
    if (container) container.insertBefore(alertaDiv, container.firstChild);
    setTimeout(() => { if (alertaDiv.parentNode) alertaDiv.remove(); }, 5000);
}

function mostrarError(mensaje) { mostrarAlerta(mensaje, 'error'); }
