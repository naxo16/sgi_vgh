<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card-header">
        <h2 class="vgh-card-title">
            <i class="fas fa-users"></i>
            Gestión de Trabajadores
        </h2>
        <a href="<?= base_url('/personal/crear') ?>" class="vgh-btn vgh-btn-primary">
            <i class="fas fa-plus"></i>
            Agregar Personal
        </a>
    </div>

    <div class="vgh-card-body">
        <!-- Filtros de Búsqueda -->
        <div class="vgh-filter-bar">
            <div class="vgh-input-group">
                <i class="fas fa-search"></i>
                <input type="text" class="vgh-input" id="buscarPersonal" placeholder="Buscar por nombre, RUT o cargo...">
            </div>
            <div>
                <select class="vgh-select" id="filtroRol">
                    <option value="">Todos los roles</option>
                    <!-- Se llenan dinámicamente -->
                </select>
            </div>
            <div>
                <select class="vgh-select" id="filtroContrato">
                    <option value="">Todos los contratos</option>
                    <option value="Indefinido">Indefinido</option>
                    <option value="Plazo Fijo">Plazo Fijo</option>
                    <option value="Por Obra">Por Obra</option>
                    <option value="Temporal">Temporal</option>
                </select>
            </div>
        </div>

        <!-- Tabla de Personal -->
        <div class="vgh-table-container">
            <table class="vgh-table" id="tablaPersonal">
                <thead>
                    <tr>
                        <th><i class="fas fa-id-card"></i> RUT</th>
                        <th><i class="fas fa-user"></i> Nombre Completo</th>
                        <th><i class="fas fa-briefcase"></i> Rol</th>
                        <th><i class="fas fa-file-contract"></i> Tipo Contrato</th>
                        <th><i class="fas fa-money-bill-wave"></i> Sueldo</th>
                        <th><i class="fas fa-phone"></i> Teléfono</th>
                        <th><i class="fas fa-calendar-alt"></i> Fecha Ingreso</th>
                        <th class="text-center"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($personal)): ?>
                        <?php foreach ($personal as $persona): ?>
                        <tr>
                            <td><strong><?= sanitize_output($persona['rut']) ?></strong></td>
                            <td><?= sanitize_output($persona['nombre_completo']) ?></td>
                            <td>
                                <span class="vgh-badge vgh-badge-wine">
                                    <?= sanitize_output($persona['nombre_rol'] ?? 'Sin rol') ?>
                                </span>
                            </td>
                            <td>
                                <span class="vgh-badge vgh-badge-gold">
                                    <?= sanitize_output($persona['tipo_contrato']) ?>
                                </span>
                            </td>
                            <td><strong>$<?= number_format($persona['sueldo'], 0, ',', '.') ?></strong></td>
                            <td><?= sanitize_output($persona['telefono'] ?? 'Sin teléfono') ?></td>
                            <td><?= date('d/m/Y', strtotime($persona['fecha_ingreso'])) ?></td>
                            <td class="text-center">
                                <div class="vgh-action-group">
                                    <a href="<?= base_url('/personal/ver/' . $persona['id_personal']) ?>" 
                                       class="vgh-action-btn view" title="Ver ficha completa">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('/personal/editar/' . $persona['id_personal']) ?>" 
                                       class="vgh-action-btn edit" title="Editar trabajador">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="vgh-action-btn delete" 
                                            onclick="confirmDelete('<?= base_url('/personal/eliminar/' . $persona['id_personal']) ?>', '¿Está seguro de eliminar a <?= sanitize_output($persona['nombre_completo']) ?>?')" 
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="no-data-row">
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-users fa-3x mb-3 d-block text-muted"></i>
                                No hay trabajadores registrados en la base de datos.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada (50 por página) -->
        <div class="vgh-pagination-bar">
            <div class="vgh-pagination-info" id="infoPersonal">
                Mostrando 0 trabajadores
            </div>
            <nav aria-label="Navegación de trabajadores">
                <ul class="vgh-pagination" id="paginacionPersonal"></ul>
            </nav>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Inicializar Paginador ES6+ a 50 registros por página
    const paginador = new VGHTablePaginator({
        tableSelector: '#tablaPersonal',
        paginationContainerId: 'paginacionPersonal',
        infoContainerId: 'infoPersonal',
        pageSize: 50,
        searchInputId: 'buscarPersonal',
        filterSelects: [
            { id: 'filtroRol', columnIdx: 2 },
            { id: 'filtroContrato', columnIdx: 3 }
        ],
        entityName: 'trabajadores'
    });

    // 2. Cargar Roles para el Selector
    fetch('<?= base_url('/personal/getRoles') ?>')
        .then(response => response.json())
        .then(roles => {
            const selectRol = document.getElementById('filtroRol');
            if (selectRol && Array.isArray(roles)) {
                roles.forEach(rol => {
                    const opt = document.createElement('option');
                    opt.value = rol.nombre_rol;
                    opt.textContent = rol.nombre_rol;
                    selectRol.appendChild(opt);
                });
            }
        })
        .catch(err => console.error('Error cargando roles:', err));
});
</script>
<?= $this->endSection() ?>