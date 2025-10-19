<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">
            <i class="fas fa-tasks me-2"></i>
            Cuaderno de Campo - Registro de Labores
        </h5>
        <?php if ($puede_crear ?? false): ?>
        <a href="<?= base_url('/labores/crear') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Registrar Nueva Labor
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <!-- Filtros de búsqueda -->
        <div class="row mb-4">
            <div class="col-md-3">
                <label for="filtro_fecha_desde" class="form-label">Desde:</label>
                <input type="date" class="form-control" id="filtro_fecha_desde" name="filtro_fecha_desde">
            </div>
            <div class="col-md-3">
                <label for="filtro_fecha_hasta" class="form-label">Hasta:</label>
                <input type="date" class="form-control" id="filtro_fecha_hasta" name="filtro_fecha_hasta">
            </div>
            <div class="col-md-3">
                <label for="filtro_personal" class="form-label">Personal:</label>
                <select class="form-select" id="filtro_personal" name="filtro_personal">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filtro_sector" class="form-label">Sector:</label>
                <select class="form-select" id="filtro_sector" name="filtro_sector">
                    <option value="">Todos</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" id="buscar_labor" 
                           placeholder="Buscar por descripción de labor...">
                </div>
            </div>
            <div class="col-md-6 text-end">
                <button type="button" class="btn btn-outline-secondary" onclick="limpiarFiltros()">
                    <i class="fas fa-eraser me-1"></i>
                    Limpiar Filtros
                </button>
                <button type="button" class="btn btn-success" onclick="exportarLabores()">
                    <i class="fas fa-file-excel me-1"></i>
                    Exportar
                </button>
            </div>
        </div>

        <!-- Resumen estadístico -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title" id="total_labores">0</h5>
                        <p class="card-text">Total Labores</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title" id="total_horas">0</h5>
                        <p class="card-text">Horas Trabajadas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title" id="sectores_activos">0</h5>
                        <p class="card-text">Sectores Activos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h5 class="card-title" id="personal_activo">0</h5>
                        <p class="card-text">Personal Activo</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de labores -->
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tabla_labores">
                <thead class="table-dark">
                    <tr>
                        <th>Fecha</th>
                        <th>Personal</th>
                        <th>Sector</th>
                        <th>Descripción</th>
                        <th>Horas</th>
                        <th>Insumos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody_labores">
                    <!-- Los datos se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <nav aria-label="Paginación de labores">
            <ul class="pagination justify-content-center" id="paginacion">
                <!-- La paginación se generará dinámicamente -->
            </ul>
        </nav>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let paginaActual = 1;
let filtrosActivos = {};

// Permisos del usuario actual
const puedeEditar = <?= json_encode($puede_editar ?? false) ?>;
const puedeEliminar = <?= json_encode($puede_eliminar ?? false) ?>;
const puedeCrear = <?= json_encode($puede_crear ?? false) ?>;

$(document).ready(function() {
    // NO establecer fechas por defecto - mostrar todas las labores al inicio
    // Los filtros de fecha quedan vacíos y el usuario puede aplicarlos si lo desea
    
    // Cargar datos iniciales
    cargarPersonal();
    cargarSectores();
    cargarLabores();

    // Event listeners para filtros
    $('#filtro_fecha_desde, #filtro_fecha_hasta, #filtro_personal, #filtro_sector').on('change', function() {
        paginaActual = 1;
        cargarLabores();
    });

    // Búsqueda en tiempo real
    let timeoutBusqueda;
    $('#buscar_labor').on('input', function() {
        clearTimeout(timeoutBusqueda);
        timeoutBusqueda = setTimeout(function() {
            paginaActual = 1;
            cargarLabores();
        }, 500);
    });
});

function cargarPersonal() {
    $.get('<?= base_url('/personal/listar') ?>', function(data) {
        const select = $('#filtro_personal');
        select.empty().append('<option value="">Todos</option>');
        
        if (data.success && data.data) {
            data.data.forEach(function(personal) {
                select.append(`<option value="${personal.id_personal}">${personal.nombre_completo}</option>`);
            });
        }
    }).fail(function() {
        console.error('Error al cargar personal');
    });
}

function cargarSectores() {
    $.get('<?= base_url('/sectores/listar') ?>', function(data) {
        const select = $('#filtro_sector');
        select.empty().append('<option value="">Todos</option>');
        
        if (data.success && data.data) {
            data.data.forEach(function(sector) {
                select.append(`<option value="${sector.id_sector}">${sector.nombre_sector}</option>`);
            });
        }
    }).fail(function() {
        console.error('Error al cargar sectores');
    });
}

function cargarLabores() {
    // Mostrar loading
    $('#tbody_labores').html('<tr><td colspan="8" class="text-center"><i class="fas fa-spinner fa-spin"></i> Cargando...</td></tr>');
    
    // Preparar filtros
    const filtros = {
        fecha_desde: $('#filtro_fecha_desde').val(),
        fecha_hasta: $('#filtro_fecha_hasta').val(),
        personal_id: $('#filtro_personal').val(),
        sector_id: $('#filtro_sector').val(),
        busqueda: $('#buscar_labor').val(),
        pagina: paginaActual
    };

    $.get('<?= base_url('/labores/listar') ?>', filtros, function(data) {
        if (data.success) {
            mostrarLabores(data.data);
            mostrarEstadisticas(data.estadisticas);
            mostrarPaginacion(data.paginacion);
        } else {
            $('#tbody_labores').html('<tr><td colspan="8" class="text-center text-danger">Error al cargar labores</td></tr>');
        }
    }).fail(function() {
        $('#tbody_labores').html('<tr><td colspan="8" class="text-center text-danger">Error de conexión</td></tr>');
    });
}

function mostrarLabores(labores) {
    const tbody = $('#tbody_labores');
    tbody.empty();

    if (labores.length === 0) {
        tbody.html('<tr><td colspan="8" class="text-center text-muted">No se encontraron labores</td></tr>');
        return;
    }

    labores.forEach(function(labor) {
        const fecha = new Date(labor.fecha_labor).toLocaleDateString('es-CL');
        const insumos = labor.insumos_count > 0 ? 
            `<span class="badge bg-info">${labor.insumos_count} insumo${labor.insumos_count > 1 ? 's' : ''}</span>` : 
            '<span class="text-muted">Sin insumos</span>';
        
        const estado = labor.is_active ? 
            '<span class="badge bg-success">Activa</span>' : 
            '<span class="badge bg-secondary">Inactiva</span>';

        // Generar botones según permisos
        let botones = `
            <a href="<?= base_url('/labores/ver/') ?>${labor.id_labor}" class="btn btn-outline-info" title="Ver detalles">
                <i class="fas fa-eye"></i>
            </a>`;
        
        if (puedeEditar) {
            botones += `
            <a href="<?= base_url('/labores/editar/') ?>${labor.id_labor}" class="btn btn-outline-warning" title="Editar">
                <i class="fas fa-edit"></i>
            </a>`;
        }
        
        if (puedeEliminar) {
            botones += `
            <button type="button" class="btn btn-outline-danger" title="Eliminar" 
                    onclick="confirmarEliminacion(${labor.id_labor})">
                <i class="fas fa-trash"></i>
            </button>`;
        }

        const fila = `
            <tr>
                <td>${fecha}</td>
                <td>${labor.nombre_personal}</td>
                <td>${labor.nombre_sector}</td>
                <td>
                    <div class="text-truncate" style="max-width: 200px;" title="${labor.descripcion_labor}">
                        ${labor.descripcion_labor}
                    </div>
                </td>
                <td>${labor.horas_trabajadas}h</td>
                <td>${insumos}</td>
                <td>${estado}</td>
                <td>
                    <div class="btn-group btn-group-sm">
                        ${botones}
                    </div>
                </td>
            </tr>
        `;
        tbody.append(fila);
    });
}

function mostrarEstadisticas(stats) {
    $('#total_labores').text(stats.total_labores || 0);
    $('#total_horas').text((stats.total_horas || 0) + 'h');
    $('#sectores_activos').text(stats.sectores_activos || 0);
    $('#personal_activo').text(stats.personal_activo || 0);
}

function mostrarPaginacion(paginacion) {
    const nav = $('#paginacion');
    nav.empty();

    if (paginacion.total_paginas <= 1) return;

    // Botón anterior
    if (paginacion.pagina_actual > 1) {
        nav.append(`
            <li class="page-item">
                <a class="page-link" href="#" onclick="cambiarPagina(${paginacion.pagina_actual - 1})">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
        `);
    }

    // Páginas
    for (let i = 1; i <= paginacion.total_paginas; i++) {
        const activa = i === paginacion.pagina_actual ? 'active' : '';
        nav.append(`
            <li class="page-item ${activa}">
                <a class="page-link" href="#" onclick="cambiarPagina(${i})">${i}</a>
            </li>
        `);
    }

    // Botón siguiente
    if (paginacion.pagina_actual < paginacion.total_paginas) {
        nav.append(`
            <li class="page-item">
                <a class="page-link" href="#" onclick="cambiarPagina(${paginacion.pagina_actual + 1})">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        `);
    }
}

function cambiarPagina(pagina) {
    paginaActual = pagina;
    cargarLabores();
}

function limpiarFiltros() {
    $('#filtro_fecha_desde, #filtro_fecha_hasta').val('');
    $('#filtro_personal, #filtro_sector').val('');
    $('#buscar_labor').val('');
    paginaActual = 1;
    cargarLabores();
}

function exportarLabores() {
    const filtros = {
        fecha_desde: $('#filtro_fecha_desde').val(),
        fecha_hasta: $('#filtro_fecha_hasta').val(),
        personal_id: $('#filtro_personal').val(),
        sector_id: $('#filtro_sector').val(),
        busqueda: $('#buscar_labor').val()
    };

    const params = new URLSearchParams(filtros).toString();
    window.open(`<?= base_url('/labores/exportar') ?>?${params}`, '_blank');
}

function confirmarEliminacion(id) {
    if (confirm('¿Está seguro de que desea eliminar esta labor?\n\nEsta acción no se puede deshacer.')) {
        $.ajax({
            url: `<?= base_url('/labores/eliminar/') ?>${id}`,
            type: 'POST',
            data: getCsrf ? getCsrf() : {},
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    showAlert('Labor eliminada correctamente', 'success');
                    cargarLabores();
                } else {
                    showAlert('Error al eliminar la labor: ' + response.message, 'error');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON || {};
                showAlert('Error al eliminar la labor: ' + (response.message || 'Error de conexión'), 'error');
            }
        });
    }
}
</script>
<?= $this->endSection() ?>