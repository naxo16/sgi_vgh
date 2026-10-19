<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="vgh-card fade-in">
    <div class="vgh-card__header">
        <h2 class="vgh-card__title">
            <i class="fas fa-users"></i>
            Gestión de Trabajadores
        </h2>
        <a href="<?= base_url('/personal/crear') ?>" class="vgh-btn vgh-btn--primary">
            <i class="fas fa-plus"></i>
            Agregar Personal
        </a>
    </div>

    <div class="vgh-card__body">
        <!-- Filtros y Búsqueda Reactiva BEM -->
        <div class="vgh-filters">
            <div class="vgh-filters__row">
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="buscarPersonal">Buscar Trabajador</label>
                    <div class="vgh-filters__wrap">
                        <i class="fas fa-search vgh-filters__icon"></i>
                        <input type="text" class="vgh-filters__input" id="buscarPersonal" placeholder="Buscar por nombre, RUT o cargo...">
                    </div>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtroRol">Filtrar por Rol</label>
                    <select class="vgh-filters__select" id="filtroRol">
                        <option value="">Todos los roles</option>
                    </select>
                </div>
                <div class="vgh-filters__field">
                    <label class="vgh-filters__label" for="filtroContrato">Tipo de Contrato</label>
                    <select class="vgh-filters__select" id="filtroContrato">
                        <option value="">Todos los contratos</option>
                        <option value="Indefinido">Indefinido</option>
                        <option value="Plazo Fijo">Plazo Fijo</option>
                        <option value="Por Obra">Por Obra</option>
                        <option value="Temporal">Temporal</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabla Vitivinícola de Personal (Paginada a 50 registros) -->
        <div class="vgh-table-wrapper">
            <table class="vgh-table" id="tablaPersonal">
                <thead>
                    <tr>
                        <th class="vgh-table__th"><i class="fas fa-id-card"></i> RUT</th>
                        <th class="vgh-table__th"><i class="fas fa-user"></i> Nombre Completo</th>
                        <th class="vgh-table__th"><i class="fas fa-briefcase"></i> Rol</th>
                        <th class="vgh-table__th"><i class="fas fa-file-contract"></i> Tipo Contrato</th>
                        <th class="vgh-table__th"><i class="fas fa-money-bill-wave"></i> Sueldo</th>
                        <th class="vgh-table__th"><i class="fas fa-phone"></i> Teléfono</th>
                        <th class="vgh-table__th"><i class="fas fa-calendar-alt"></i> Fecha Ingreso</th>
                        <th class="vgh-table__th" style="text-align: center;"><i class="fas fa-cog"></i> Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($personal)): ?>
                        <?php foreach ($personal as $persona): ?>
                        <tr class="vgh-table__row">
                            <td class="vgh-table__td"><strong><?= sanitize_output($persona['rut']) ?></strong></td>
                            <td class="vgh-table__td"><?= sanitize_output($persona['nombre_completo']) ?></td>
                            <td class="vgh-table__td">
                                <span class="vgh-badge vgh-badge--wine">
                                    <?= sanitize_output($persona['nombre_rol'] ?? 'Sin rol') ?>
                                </span>
                            </td>
                            <td class="vgh-table__td">
                                <span class="vgh-badge vgh-badge--gold">
                                    <?= sanitize_output($persona['tipo_contrato'] ?? 'Indefinido') ?>
                                </span>
                            </td>
                            <td class="vgh-table__td"><strong>$<?= number_format((float)($persona['sueldo'] ?? 0), 0, ',', '.') ?></strong></td>
                            <td class="vgh-table__td"><?= sanitize_output($persona['telefono'] ?? 'Sin teléfono') ?></td>
                            <td class="vgh-table__td"><?= !empty($persona['fecha_ingreso']) ? date('d/m/Y', strtotime($persona['fecha_ingreso'])) : '-' ?></td>
                            <td class="vgh-table__td" style="text-align: center;">
                                <div class="vgh-actions">
                                    <a href="<?= base_url('/personal/ver/' . $persona['id_personal']) ?>" 
                                       class="vgh-action-btn vgh-action-btn--view" title="Ver ficha completa">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('/personal/editar/' . $persona['id_personal']) ?>" 
                                       class="vgh-action-btn vgh-action-btn--edit" title="Editar trabajador">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="vgh-action-btn vgh-action-btn--delete" 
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
                            <td colspan="8" style="text-align: center; padding: 3rem 1rem; color: var(--vgh-text-muted);">
                                <i class="fas fa-users fa-3x" style="display: block; margin-bottom: 1rem; color: var(--vgh-text-light);"></i>
                                No hay trabajadores registrados en la base de datos.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Barra de Paginación Unificada BEM (Exactamente 50 por página) -->
        <div class="vgh-pagination">
            <div class="vgh-pagination__info" id="infoPersonal">
                Mostrando trabajadores...
            </div>
            <nav aria-label="Navegación de trabajadores">
                <ul class="vgh-pagination__list" id="paginacionPersonal"></ul>
            </nav>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.vghReady(() => {
    // 1. Inicializar Paginador ES6+ a estrictamente 50 registros por página
    const paginador = new VGHTablePaginator({
        tableSelector: '#tablaPersonal',
        paginationId: 'paginacionPersonal',
        infoId: 'infoPersonal',
        pageSize: 50,
        searchInputId: 'buscarPersonal',
        filterSelects: [
            { id: 'filtroRol', colIdx: 2 },
            { id: 'filtroContrato', colIdx: 3 }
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