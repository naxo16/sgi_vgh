<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-map-marked-alt me-2"></i>
                    Gestión de Sectores
                </h5>
                <a href="<?= base_url('/sectores/crear') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Agregar Sector
                </a>
            </div>
            <div class="card-body">
                <!-- Filtros de búsqueda -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="buscarSector" 
                                   placeholder="Buscar por nombre o ubicación...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filtroTipo">
                            <option value="">Todos los tipos</option>
                            <option value="cultivo">Cultivo</option>
                            <option value="pastoreo">Pastoreo</option>
                            <option value="forestal">Forestal</option>
                            <option value="infraestructura">Infraestructura</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos los estados</option>
                            <option value="1">Activos</option>
                            <option value="0">Inactivos</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-secondary w-100" onclick="limpiarFiltros()">
                            <i class="fas fa-times me-1"></i>
                            Limpiar
                        </button>
                    </div>
                </div>

                <!-- Estadísticas -->
                <div class="row mb-4" id="estadisticas">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h4 class="card-title" id="totalSectores">0</h4>
                                <p class="card-text">Total Sectores</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h4 class="card-title" id="sectoresActivos">0</h4>
                                <p class="card-text">Sectores Activos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h4 class="card-title" id="areaTotal">0</h4>
                                <p class="card-text">Área Total (ha)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h4 class="card-title" id="laboresRecientes">0</h4>
                                <p class="card-text">Labores Este Mes</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de sectores -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Ubicación</th>
                                <th>Área (ha)</th>
                                <th>Estado</th>
                                <th>Última Labor</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaSectores">
                            <!-- Los datos se cargarán dinámicamente -->
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <nav aria-label="Paginación de sectores">
                    <ul class="pagination justify-content-center" id="paginacion">
                        <!-- La paginación se generará dinámicamente -->
                    </ul>
                </nav>

                <!-- Mensaje cuando no hay datos -->
                <div id="sinDatos" class="text-center py-4" style="display: none;">
                    <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No se encontraron sectores</h5>
                    <p class="text-muted">Agregue el primer sector para comenzar</p>
                    <a href="<?= base_url('/sectores/crear') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        Crear Primer Sector
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let paginaActual = 1;
const sectoresPorPagina = 10;

// Cargar datos al inicializar la página
document.addEventListener('DOMContentLoaded', function() {
    cargarSectores();
    cargarEstadisticas();
    
    // Event listeners para filtros
    document.getElementById('buscarSector').addEventListener('input', debounce(cargarSectores, 300));
    document.getElementById('filtroTipo').addEventListener('change', cargarSectores);
    document.getElementById('filtroEstado').addEventListener('change', cargarSectores);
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

// Cargar sectores con filtros y paginación
function cargarSectores(pagina = 1) {
    paginaActual = pagina;
    
    const filtros = {
        buscar: document.getElementById('buscarSector').value,
        tipo: document.getElementById('filtroTipo').value,
        estado: document.getElementById('filtroEstado').value,
        pagina: pagina,
        limite: sectoresPorPagina
    };
    
    const params = new URLSearchParams();
    Object.keys(filtros).forEach(key => {
        if (filtros[key]) params.append(key, filtros[key]);
    });
    
    fetch(`<?= base_url('/sectores/api/listar') ?>?${params}`)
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

// Mostrar sectores en la tabla
function mostrarSectores(sectores) {
    const tbody = document.getElementById('tablaSectores');
    const sinDatos = document.getElementById('sinDatos');
    
    if (sectores.length === 0) {
        tbody.innerHTML = '';
        sinDatos.style.display = 'block';
        return;
    }
    
    sinDatos.style.display = 'none';
    
    tbody.innerHTML = sectores.map(sector => `
        <tr>
            <td>
                <strong>${sector.nombre_sector}</strong>
                ${sector.descripcion ? `<br><small class="text-muted">${sector.descripcion}</small>` : ''}
            </td>
            <td>
                <span class="badge bg-${getTipoBadgeColor(sector.tipo_sector)}">
                    ${getTipoLabel(sector.tipo_sector)}
                </span>
            </td>
            <td>
                ${sector.ubicacion || '<span class="text-muted">No especificada</span>'}
            </td>
            <td>
                <span class="fw-bold">${sector.area_hectareas}</span> ha
            </td>
            <td>
                ${sector.is_active ? 
                    '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Activo</span>' : 
                    '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Inactivo</span>'
                }
            </td>
            <td>
                ${sector.ultima_labor ? 
                    `<small>${formatearFecha(sector.ultima_labor)}</small>` : 
                    '<span class="text-muted">Sin labores</span>'
                }
            </td>
            <td>
                <div class="btn-group btn-group-sm">
                    <a href="<?= base_url('/sectores/ver/') ?>${sector.id_sector}" 
                       class="btn btn-outline-info" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= base_url('/sectores/editar/') ?>${sector.id_sector}" 
                       class="btn btn-outline-warning" title="Editar">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="confirmarEliminacion(${sector.id_sector}, '${sector.nombre_sector}')" 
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
    fetch('<?= base_url('/sectores/api/estadisticas') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalSectores').textContent = data.estadisticas.total_sectores;
                document.getElementById('sectoresActivos').textContent = data.estadisticas.sectores_activos;
                document.getElementById('areaTotal').textContent = parseFloat(data.estadisticas.area_total).toFixed(1);
                document.getElementById('laboresRecientes').textContent = data.estadisticas.labores_mes;
            }
        })
        .catch(error => console.error('Error al cargar estadísticas:', error));
}

// Mostrar paginación
function mostrarPaginacion(total, paginaActual, totalPaginas) {
    const paginacion = document.getElementById('paginacion');
    
    if (totalPaginas <= 1) {
        paginacion.innerHTML = '';
        return;
    }
    
    let html = '';
    
    // Botón anterior
    if (paginaActual > 1) {
        html += `<li class="page-item">
                    <a class="page-link" href="#" onclick="cargarSectores(${paginaActual - 1})">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>`;
    }
    
    // Números de página
    const inicio = Math.max(1, paginaActual - 2);
    const fin = Math.min(totalPaginas, paginaActual + 2);
    
    for (let i = inicio; i <= fin; i++) {
        html += `<li class="page-item ${i === paginaActual ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="cargarSectores(${i})">${i}</a>
                </li>`;
    }
    
    // Botón siguiente
    if (paginaActual < totalPaginas) {
        html += `<li class="page-item">
                    <a class="page-link" href="#" onclick="cargarSectores(${paginaActual + 1})">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>`;
    }
    
    paginacion.innerHTML = html;
}

// Funciones auxiliares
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
    return new Date(fecha).toLocaleDateString('es-CL');
}

// Limpiar filtros
function limpiarFiltros() {
    document.getElementById('buscarSector').value = '';
    document.getElementById('filtroTipo').value = '';
    document.getElementById('filtroEstado').value = '';
    cargarSectores(1);
}

// Confirmar eliminación
function confirmarEliminacion(id, nombre) {
    if (confirm(`¿Está seguro de que desea eliminar el sector "${nombre}"?\n\nEsta acción no se puede deshacer y también eliminará todas las labores asociadas a este sector.`)) {
        eliminarSector(id);
    }
}

// Eliminar sector
function eliminarSector(id) {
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
            mostrarAlerta('Sector eliminado exitosamente', 'success');
            cargarSectores(paginaActual);
            cargarEstadisticas();
        } else {
            mostrarAlerta('Error al eliminar sector: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error de conexión al eliminar sector', 'error');
    });
}

// Mostrar alertas
function mostrarAlerta(mensaje, tipo) {
    const alertaDiv = document.createElement('div');
    alertaDiv.className = `alert alert-${tipo === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertaDiv.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('.card-body').insertBefore(alertaDiv, document.querySelector('.card-body').firstChild);
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        if (alertaDiv.parentNode) {
            alertaDiv.remove();
        }
    }, 5000);
}

function mostrarError(mensaje) {
    mostrarAlerta(mensaje, 'error');
}
</script>
<?= $this->endSection() ?>