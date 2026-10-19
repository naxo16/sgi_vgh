<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-eye me-2"></i>
                    Detalles del Insumo: <?= sanitize_output($insumo['nombre_insumo']) ?>
                </h5>
                <div class="btn-group">
                    <a href="<?= base_url('/insumos/editar/' . $insumo['id_insumo']) ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>
                        Editar
                    </a>
                    <button type="button" class="btn btn-info btn-sm" onclick="imprimirInsumo()">
                        <i class="fas fa-print me-1"></i>
                        Imprimir
                    </button>
                    <button type="button" class="btn btn-success btn-sm" onclick="abrirModalMovimiento()">
                        <i class="fas fa-exchange-alt me-1"></i>
                        Movimiento
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminacion()">
                        <i class="fas fa-trash me-1"></i>
                        Eliminar
                    </button>
                </div>
            </div>
            <div class="card-body" id="contenido-impresion">
                <!-- Información Básica -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Información Básica
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" style="width: 40%;">Código:</td>
                                <td>
                                    <span class="badge bg-secondary fs-6"><?= sanitize_output($insumo['codigo_insumo']) ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Nombre:</td>
                                <td><?= sanitize_output($insumo['nombre_insumo']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Categoría:</td>
                                <td>
                                    <span class="badge <?= obtenerColorCategoria($insumo['categoria']) ?> fs-6">
                                        <?= ucfirst($insumo['categoria']) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Unidad de Medida:</td>
                                <td><?= sanitize_output($insumo['unidad_medida']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Estado:</td>
                                <td>
                                    <span class="badge <?= $insumo['is_active'] ? 'bg-success' : 'bg-danger' ?> fs-6">
                                        <?= $insumo['is_active'] ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-warehouse me-1"></i>
                            Información de Stock
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" style="width: 40%;">Stock Actual:</td>
                                <td>
                                    <span class="badge <?= obtenerColorStock($insumo['stock_actual'], $insumo['stock_minimo']) ?> fs-6">
                                        <?= number_format($insumo['stock_actual'], 2) ?> <?= sanitize_output($insumo['unidad_medida']) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Stock Mínimo:</td>
                                <td><?= number_format($insumo['stock_minimo'], 2) ?> <?= sanitize_output($insumo['unidad_medida']) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Precio Unitario:</td>
                                <td>$<?= number_format($insumo['precio_unitario'], 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Valor Total Stock:</td>
                                <td class="text-success fw-bold">
                                    $<?= number_format($insumo['stock_actual'] * $insumo['precio_unitario'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <?php if (!empty($insumo['proveedor'])): ?>
                            <tr>
                                <td class="fw-bold">Proveedor:</td>
                                <td><?= sanitize_output($insumo['proveedor']) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <!-- Alertas de Stock -->
                <?php 
                $stockActual = floatval($insumo['stock_actual']);
                $stockMinimo = floatval($insumo['stock_minimo']);
                ?>
                <?php if ($stockActual <= 0): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Stock Agotado:</strong> Este insumo no tiene stock disponible.
                </div>
                <?php elseif ($stockMinimo > 0 && $stockActual <= $stockMinimo): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Stock Bajo:</strong> El stock actual (<?= number_format($stockActual, 2) ?>) está por debajo del mínimo establecido (<?= number_format($stockMinimo, 2) ?>).
                </div>
                <?php endif; ?>

                <!-- Descripción y Observaciones -->
                <?php if (!empty($insumo['descripcion']) || !empty($insumo['observaciones'])): ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-clipboard-list me-1"></i>
                            Descripción y Observaciones
                        </h6>
                        <?php if (!empty($insumo['descripcion'])): ?>
                        <div class="mb-3">
                            <label class="fw-bold">Descripción:</label>
                            <p class="mt-1"><?= nl2br(sanitize_output($insumo['descripcion'])) ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($insumo['observaciones'])): ?>
                        <div class="mb-3">
                            <label class="fw-bold">Observaciones:</label>
                            <p class="mt-1"><?= nl2br(sanitize_output($insumo['observaciones'])) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Estadísticas de Uso -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-chart-bar me-1"></i>
                            Estadísticas de Uso
                        </h6>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-primary mb-1"><?= $estadisticas['total_usos'] ?? 0 ?></h5>
                                        <p class="card-text small mb-0">Usos Registrados</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-success mb-1"><?= number_format($estadisticas['cantidad_usada'] ?? 0, 2) ?></h5>
                                        <p class="card-text small mb-0">Cantidad Usada</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-info mb-1">$<?= number_format($estadisticas['costo_total'] ?? 0, 0, ',', '.') ?></h5>
                                        <p class="card-text small mb-0">Costo Total</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-warning mb-1">
                                            <?= !empty($estadisticas['ultimo_uso']) ? date('d/m/Y', strtotime($estadisticas['ultimo_uso'])) : 'N/A' ?>
                                        </h5>
                                        <p class="card-text small mb-0">Último Uso</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Historial de Movimientos Recientes -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-history me-1"></i>
                            Movimientos Recientes
                        </h6>
                        <?php if (!empty($movimientos) && count($movimientos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th>Cantidad</th>
                                        <th>Motivo</th>
                                        <th>Stock Resultante</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($movimientos as $movimiento): ?>
                                    <tr>
                                        <td><?= date('d/m/Y H:i', strtotime($movimiento['fecha_movimiento'])) ?></td>
                                        <td>
                                            <span class="badge <?= $movimiento['tipo_movimiento'] === 'entrada' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= ucfirst($movimiento['tipo_movimiento']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= $movimiento['tipo_movimiento'] === 'entrada' ? '+' : '-' ?><?= number_format($movimiento['cantidad'], 2) ?>
                                        </td>
                                        <td><?= sanitize_output($movimiento['motivo']) ?></td>
                                        <td><?= number_format($movimiento['stock_resultante'], 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No hay movimientos registrados para este insumo.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Información de Auditoría -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-clock me-1"></i>
                            Información de Auditoría
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">Fecha de Creación:</label>
                                    <p class="mt-1"><?= !empty($insumo['created_at']) ? date('d/m/Y H:i:s', strtotime($insumo['created_at'])) : '<span class="text-muted">No registrada</span>' ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="fw-bold">Última Actualización:</label>
                                    <p class="mt-1"><?= !empty($insumo['updated_at']) ? date('d/m/Y H:i:s', strtotime($insumo['updated_at'])) : '<span class="text-muted">No registrada</span>' ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Botones de Acción -->
            <div class="card-footer d-flex justify-content-between">
                <a href="<?= base_url('/insumos') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Volver a la Lista
                </a>
                <div>
                    <a href="<?= base_url('/labores/crear?insumo=' . $insumo['id_insumo']) ?>" class="btn btn-success">
                        <i class="fas fa-plus me-1"></i>
                        Usar en Labor
                    </a>
                    <a href="<?= base_url('/insumos/editar/' . $insumo['id_insumo']) ?>" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>
                        Editar Insumo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Movimiento de Stock -->
<div class="modal fade" id="modalMovimiento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exchange-alt me-2"></i>
                    Movimiento de Stock
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-movimiento">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tipo_movimiento" class="form-label">
                            Tipo de Movimiento <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="tipo_movimiento" name="tipo_movimiento" required>
                            <option value="">Seleccionar tipo...</option>
                            <option value="entrada">Entrada (Agregar Stock)</option>
                            <option value="salida">Salida (Reducir Stock)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cantidad_movimiento" class="form-label">
                            Cantidad <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="cantidad_movimiento" 
                                   name="cantidad" step="0.01" min="0.01" required>
                            <span class="input-group-text"><?= sanitize_output($insumo['unidad_medida']) ?></span>
                        </div>
                        <div class="form-text">Stock actual: <?= number_format($insumo['stock_actual'], 2) ?> <?= sanitize_output($insumo['unidad_medida']) ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="motivo_movimiento" class="form-label">
                            Motivo <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="motivo_movimiento" name="motivo" 
                                  rows="3" placeholder="Descripción del motivo del movimiento" 
                                  maxlength="200" required></textarea>
                        <div class="form-text">
                            <span id="contador-motivo">0</span>/200 caracteres
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Stock resultante:</strong> <span id="stock-resultante">-</span> <?= sanitize_output($insumo['unidad_medida']) ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        Registrar Movimiento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Configurar contador de caracteres para el motivo
    const motivoInput = document.getElementById('motivo_movimiento');
    const contadorMotivo = document.getElementById('contador-motivo');
    
    if (motivoInput && contadorMotivo) {
        motivoInput.addEventListener('input', function() {
            contadorMotivo.textContent = this.value.length;
        });
    }
    
    // Configurar cálculo de stock resultante
    const tipoMovimiento = document.getElementById('tipo_movimiento');
    const cantidadMovimiento = document.getElementById('cantidad_movimiento');
    const stockResultante = document.getElementById('stock-resultante');
    
    function calcularStockResultante() {
        const stockActual = <?= $insumo['stock_actual'] ?>;
        const tipo = tipoMovimiento.value;
        const cantidad = parseFloat(cantidadMovimiento.value) || 0;
        
        let nuevoStock = stockActual;
        
        if (tipo === 'entrada') {
            nuevoStock = stockActual + cantidad;
        } else if (tipo === 'salida') {
            nuevoStock = stockActual - cantidad;
        }
        
        stockResultante.textContent = nuevoStock.toFixed(2);
        
        // Cambiar color según el resultado
        if (nuevoStock < 0) {
            stockResultante.className = 'text-danger fw-bold';
        } else if (nuevoStock <= <?= $insumo['stock_minimo'] ?>) {
            stockResultante.className = 'text-warning fw-bold';
        } else {
            stockResultante.className = 'text-success fw-bold';
        }
    }
    
    tipoMovimiento.addEventListener('change', calcularStockResultante);
    cantidadMovimiento.addEventListener('input', calcularStockResultante);
    
    // Configurar envío del formulario de movimiento
    document.getElementById('form-movimiento').addEventListener('submit', function(e) {
        e.preventDefault();
        guardarMovimiento();
    });
});

// Abrir modal de movimiento
function abrirModalMovimiento() {
    const modal = new bootstrap.Modal(document.getElementById('modalMovimiento'));
    modal.show();
    
    // Limpiar formulario
    document.getElementById('form-movimiento').reset();
    document.getElementById('contador-motivo').textContent = '0';
    document.getElementById('stock-resultante').textContent = '-';
    document.getElementById('stock-resultante').className = '';
}

// Guardar movimiento de stock
function guardarMovimiento() {
    const formData = new FormData(document.getElementById('form-movimiento'));
    const stockActual = <?= $insumo['stock_actual'] ?>;
    const cantidad = parseFloat(formData.get('cantidad'));
    const tipo = formData.get('tipo_movimiento');
    
    // Validar que no se genere stock negativo
    if (tipo === 'salida' && cantidad > stockActual) {
        mostrarAlerta('La cantidad a retirar no puede ser mayor al stock actual', 'error');
        return;
    }
    
    // Enviar datos al servidor
    fetch('<?= base_url('/api/insumos/movimiento/' . $insumo['id_insumo']) ?>', {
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
            mostrarAlerta('Movimiento registrado correctamente', 'success');
            
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalMovimiento'));
            modal.hide();
            
            // Recargar página para mostrar cambios
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            mostrarAlerta(data.message || 'Error al registrar el movimiento', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('Error al procesar la solicitud', 'error');
    });
}

// Confirmar eliminación del insumo
function confirmarEliminacion() {
    const nombreInsumo = '<?= addslashes($insumo['nombre_insumo']) ?>';
    const stockActual = <?= $insumo['stock_actual'] ?>;
    const totalUsos = <?= $estadisticas['total_usos'] ?? 0 ?>;
    
    let mensaje = `¿Está seguro de que desea eliminar el insumo "${nombreInsumo}"?\n\n`;
    
    if (stockActual > 0) {
        mensaje += `ADVERTENCIA: Este insumo tiene stock disponible (${stockActual} unidades). `;
        mensaje += `Al eliminarlo se perderá el registro del inventario.\n\n`;
    }
    
    if (totalUsos > 0) {
        mensaje += `ADVERTENCIA: Este insumo ha sido usado en ${totalUsos} labores registradas. `;
        mensaje += `Al eliminarlo se perderá el historial de uso.\n\n`;
    }
    
    mensaje += 'Esta acción no se puede deshacer.';
    
    if (confirm(mensaje)) {
        $.ajax({
            url: '<?= base_url('/insumos/eliminar/' . $insumo['id_insumo']) ?>',
            type: 'DELETE',
            dataType: 'json',
            success: function(response) {
                if (response && response.success) {
                    mostrarAlerta(response.message || 'Insumo eliminado exitosamente', 'success');
                    setTimeout(() => {
                        window.location.href = '<?= base_url('/insumos') ?>';
                    }, 1200);
                } else {
                    mostrarAlerta((response && response.message) ? response.message : 'Error al eliminar insumo', 'error');
                }
            },
            error: function(xhr) {
                mostrarAlerta('Error al procesar la solicitud en el servidor', 'error');
            }
        });
    }
}

// Imprimir detalles del insumo
function imprimirInsumo() {
    const contenido = document.getElementById('contenido-impresion').innerHTML;
    const nombreInsumo = '<?= addslashes($insumo['nombre_insumo']) ?>';
    
    const ventanaImpresion = window.open('', '_blank');
    ventanaImpresion.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Detalles del Insumo - ${nombreInsumo}</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                @media print {
                    .btn, .btn-group { display: none !important; }
                    .card { border: none !important; box-shadow: none !important; }
                }
                body { font-size: 12px; }
                .table { font-size: 11px; }
                .badge { font-size: 10px !important; }
            </style>
        </head>
        <body>
            <div class="container-fluid">
                <div class="text-center mb-4">
                    <h3>VGH - Sistema de Gestión Integral</h3>
                    <h4>Detalles del Insumo</h4>
                    <p class="text-muted">Generado el ${new Date().toLocaleDateString('es-CL')} a las ${new Date().toLocaleTimeString('es-CL')}</p>
                </div>
                ${contenido}
            </div>
            <script>
                window.onload = function() {
                    window.print();
                    window.onafterprint = function() {
                        window.close();
                    }
                }
            </script>
        </body>
        </html>
    `);
    ventanaImpresion.document.close();
}

// Mostrar alertas
function mostrarAlerta(mensaje, tipo) {
    const alertaHtml = `
        <div class="alert alert-${tipo === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
            <i class="fas fa-${tipo === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.querySelector('.card-body');
    container.insertAdjacentHTML('afterbegin', alertaHtml);
    
    // Scroll hacia arriba para mostrar la alerta
    container.scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        const alerta = container.querySelector('.alert');
        if (alerta) {
            alerta.remove();
        }
    }, 5000);
}
</script>
<?= $this->endSection() ?>

<?php
// Funciones auxiliares para el template
function obtenerColorCategoria($categoria) {
    $colores = [
        'fertilizante' => 'bg-success',
        'pesticida' => 'bg-danger',
        'herbicida' => 'bg-warning',
        'semilla' => 'bg-info',
        'combustible' => 'bg-dark',
        'herramienta' => 'bg-secondary',
        'otro' => 'bg-primary'
    ];
    
    return $colores[$categoria] ?? 'bg-primary';
}

function obtenerColorStock($stockActual, $stockMinimo) {
    if ($stockActual <= 0) {
        return 'bg-danger';
    } elseif ($stockMinimo > 0 && $stockActual <= $stockMinimo) {
        return 'bg-warning';
    } else {
        return 'bg-success';
    }
}
?>