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
<script>window.BASE_URL = '<?= rtrim(base_url(), "/") ?>';</script>
<script src="<?= base_url('assets/js/sectores.index.js') ?>"></script>
<?= $this->endSection() ?>