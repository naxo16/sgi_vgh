<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>
                    Lista de Personal
                </h5>
                <?php if ($puede_crear ?? false): ?>
                <a href="<?= base_url('/personal/crear') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Agregar Personal
                </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <!-- Filtros de búsqueda -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="buscarPersonal" placeholder="Buscar por nombre o RUT...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filtroRol">
                            <option value="">Todos los roles</option>
                            <!-- Se llenarán dinámicamente -->
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="filtroContrato">
                            <option value="">Todos los contratos</option>
                            <option value="Indefinido">Indefinido</option>
                            <option value="Plazo Fijo">Plazo Fijo</option>
                            <option value="Por Obra">Por Obra</option>
                            <option value="Temporal">Temporal</option>
                        </select>
                    </div>
                </div>

                <!-- Tabla de personal -->
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>RUT</th>
                                <th>Nombre Completo</th>
                                <th>Rol</th>
                                <th>Tipo Contrato</th>
                                <th>Sueldo</th>
                                <th>Teléfono</th>
                                <th>Fecha Ingreso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($personal)): ?>
                                <?php foreach ($personal as $persona): ?>
                                <tr>
                                    <td><?= sanitize_output($persona['rut']) ?></td>
                                    <td><?= sanitize_output($persona['nombre_completo']) ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?= sanitize_output($persona['nombre_rol'] ?? 'Sin rol') ?>
                                        </span>
                                    </td>
                                    <td><?= sanitize_output($persona['tipo_contrato']) ?></td>
                                    <td>$<?= number_format($persona['sueldo'], 0, ',', '.') ?></td>
                                    <td><?= sanitize_output($persona['telefono']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($persona['fecha_ingreso'])) ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= base_url('/personal/ver/' . $persona['id_personal']) ?>" 
                                               class="btn btn-outline-info" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($puede_editar ?? false): ?>
                                            <a href="<?= base_url('/personal/editar/' . $persona['id_personal']) ?>" 
                                               class="btn btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php endif; ?>
                                            <?php if ($puede_eliminar ?? false): ?>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="confirmDelete('<?= base_url('/personal/eliminar/' . $persona['id_personal']) ?>', '¿Está seguro de eliminar a <?= sanitize_output($persona['nombre_completo']) ?>?')" 
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <br>
                                        No hay personal registrado
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Búsqueda en tiempo real
    $('#buscarPersonal').on('keyup', function() {
        const valor = $(this).val().toLowerCase();
        $('tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(valor) > -1);
        });
    });

    // Filtro por rol
    $('#filtroRol').on('change', function() {
        const rol = $(this).val();
        if (rol === '') {
            $('tbody tr').show();
        } else {
            $('tbody tr').each(function() {
                const rolPersona = $(this).find('td:nth-child(3)').text().trim();
                $(this).toggle(rolPersona.includes(rol));
            });
        }
    });

    // Filtro por tipo de contrato
    $('#filtroContrato').on('change', function() {
        const contrato = $(this).val();
        if (contrato === '') {
            $('tbody tr').show();
        } else {
            $('tbody tr').each(function() {
                const contratoPersona = $(this).find('td:nth-child(4)').text().trim();
                $(this).toggle(contratoPersona === contrato);
            });
        }
    });

    // Cargar roles para el filtro
    $.get('<?= base_url('/personal/getRoles') ?>', function(data) {
        const select = $('#filtroRol');
        data.forEach(function(rol) {
            select.append(`<option value="${rol.nombre_rol}">${rol.nombre_rol}</option>`);
        });
    }).fail(function() {
        console.log('Error al cargar roles');
    });
});

// Función para confirmar y eliminar personal
function confirmDelete(url, mensaje) {
    if (confirm(mensaje)) {
        // Crear formulario oculto para enviar DELETE
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        
        // Agregar campo _method para DELETE
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);
        
        // Agregar token CSRF dinámicamente desde meta tags
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const csrfName = document.querySelector('meta[name="csrf-token-name"]').getAttribute('content');
        
        const csrfField = document.createElement('input');
        csrfField.type = 'hidden';
        csrfField.name = csrfName;
        csrfField.value = csrfToken;
        form.appendChild(csrfField);
        
        // Agregar al body y enviar
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
<?= $this->endSection() ?>