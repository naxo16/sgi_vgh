<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="fade-in">
  <!-- Grilla de Métricas Vitivinícolas (BEM) -->
  <div class="vgh-stats">
    <div class="vgh-stat vgh-stat--wine workers">
      <div class="vgh-stat__icon">
        <i class="fas fa-users"></i>
      </div>
      <div class="vgh-stat__data">
        <span class="vgh-stat__value"><?= number_format($totalTrabajadores ?? 0) ?></span>
        <span class="vgh-stat__label">Trabajadores Activos</span>
        <span class="vgh-stat__note">
          <i class="fas fa-check-circle"></i> Dotación en terreno
        </span>
      </div>
    </div>

    <div class="vgh-stat vgh-stat--green labors">
      <div class="vgh-stat__icon">
        <i class="fas fa-seedling"></i>
      </div>
      <div class="vgh-stat__data">
        <span class="vgh-stat__value"><?= number_format($totalLabores ?? 0) ?></span>
        <span class="vgh-stat__label">Labores Registradas</span>
        <span class="vgh-stat__note">
          <i class="fas fa-arrow-up"></i> Trazabilidad histórica
        </span>
      </div>
    </div>

    <div class="vgh-stat vgh-stat--gold supplies">
      <div class="vgh-stat__icon">
        <i class="fas fa-boxes"></i>
      </div>
      <div class="vgh-stat__data">
        <span class="vgh-stat__value">$<?= number_format(($totalConsumo ?? 0) / 1000000, 1) ?>M</span>
        <span class="vgh-stat__label">Insumos Consumidos</span>
        <span class="vgh-stat__note">
          <i class="fas fa-cubes"></i> <?= number_format($totalInsumos ?? 0) ?> en stock
        </span>
      </div>
    </div>

    <div class="vgh-stat vgh-stat--blue sectors">
      <div class="vgh-stat__icon">
        <i class="fas fa-map-marked-alt"></i>
      </div>
      <div class="vgh-stat__data">
        <span class="vgh-stat__value"><?= number_format($totalSectores ?? 0) ?></span>
        <span class="vgh-stat__label">Sectores Activos</span>
        <span class="vgh-stat__note">
          <i class="fas fa-check-circle"></i> 100% operativos
        </span>
      </div>
    </div>
  </div>

  <!-- Gráficos del Cuaderno y Dotación (Chart.js + BEM) -->
  <div class="vgh-charts">
    <div class="vgh-chart-card">
      <h3 class="vgh-chart-card__title">
        <i class="fas fa-chart-line"></i>
        Labores Agrícolas por Período
      </h3>
      <div class="vgh-chart-container">
        <canvas id="laboresChart"></canvas>
      </div>
    </div>

    <div class="vgh-chart-card">
      <h3 class="vgh-chart-card__title">
        <i class="fas fa-chart-pie"></i>
        Distribución de Personal por Contrato
      </h3>
      <div class="vgh-chart-container">
        <canvas id="workersChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Actividad Reciente en Terreno -->
  <div class="vgh-activity">
    <h3 class="vgh-activity__title">
      <i class="fas fa-clock"></i>
      Actividad Reciente en Terreno
    </h3>
    
    <div class="vgh-activity__list">
      <?php if (!empty($actividadesRecientes)): ?>
        <?php foreach ($actividadesRecientes as $act): ?>
          <div class="vgh-activity__item">
            <div class="vgh-activity__icon">
              <i class="fas fa-seedling"></i>
            </div>
            <div class="vgh-activity__content">
              <div class="vgh-activity__headline"><?= esc($act['tipo_labor']) ?> &mdash; <?= esc($act['nombre_sector'] ?? 'Sector General') ?></div>
              <div class="vgh-activity__meta"><?= date('d/m/Y', strtotime($act['fecha_labor'])) ?> &middot; <?= esc($act['nombre_completo'] ?? 'Personal asignado') ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="color: var(--vgh-text-muted); padding: 0.5rem 0;">No hay actividades recientes registradas en la base de datos.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Tarjetas de Módulos Operativos -->
  <div class="vgh-modules">
    <a href="<?= base_url('/personal') ?>" class="vgh-module-card workers">
      <div class="vgh-module-card__header">
        <div class="vgh-module-card__icon">
          <i class="fas fa-users"></i>
        </div>
        <h3 class="vgh-module-card__title">Gestión de Trabajadores</h3>
      </div>
      <p class="vgh-module-card__desc">
        Administra el personal de campo y bodega de la viña con fichas y contratos laborales.
      </p>
      <ul class="vgh-module-card__features">
        <li>Registrar nuevos trabajadores</li>
        <li>Control de contratos y sueldos</li>
        <li>Historial laboral y cargos</li>
      </ul>
    </a>

    <a href="<?= base_url('/labores') ?>" class="vgh-module-card labors">
      <div class="vgh-module-card__header">
        <div class="vgh-module-card__icon">
          <i class="fas fa-seedling"></i>
        </div>
        <h3 class="vgh-module-card__title">Cuaderno de Campo</h3>
      </div>
      <p class="vgh-module-card__desc">
        Bitácora agronómica de poda, riego, fitosanitarios, cosecha y labores diarias.
      </p>
      <ul class="vgh-module-card__features">
        <li>Registrar labores por cuartel</li>
        <li>Asignar personal ejecutor</li>
        <li>Relacionar insumos utilizados</li>
      </ul>
    </a>

    <a href="<?= base_url('/sectores') ?>" class="vgh-module-card sectors">
      <div class="vgh-module-card__header">
        <div class="vgh-module-card__icon">
          <i class="fas fa-map-marked-alt"></i>
        </div>
        <h3 class="vgh-module-card__title">Sectores y Cuarteles</h3>
      </div>
      <p class="vgh-module-card__desc">
        Mapeo de cuarteles por cepas (Cabernet, Carmenere, Syrah) y módulos de bodega.
      </p>
      <ul class="vgh-module-card__features">
        <li>Gestión de cuarteles vitícolas</li>
        <li>Zonificación de viñedos</li>
        <li>Módulos de bodega e instalaciones</li>
      </ul>
    </a>

    <a href="<?= base_url('/insumos') ?>" class="vgh-module-card supplies">
      <div class="vgh-module-card__header">
        <div class="vgh-module-card__icon">
          <i class="fas fa-boxes"></i>
        </div>
        <h3 class="vgh-module-card__title">Insumos y Bodega</h3>
      </div>
      <p class="vgh-module-card__desc">
        Control de existencias de fertilizantes, agroquímicos, botellas y barricas.
      </p>
      <ul class="vgh-module-card__features">
        <li>Control de stock por unidad</li>
        <li>Precios unitarios y valorización</li>
        <li>Categorías agrícolas y de empaque</li>
      </ul>
    </a>

    <a href="<?= base_url('/usuarios') ?>" class="vgh-module-card users">
      <div class="vgh-module-card__header">
        <div class="vgh-module-card__icon">
          <i class="fas fa-user-shield"></i>
        </div>
        <h3 class="vgh-module-card__title">Roles y Usuarios</h3>
      </div>
      <p class="vgh-module-card__desc">
        Seguridad, control de perfiles y permisos de acceso para el equipo.
      </p>
      <ul class="vgh-module-card__features">
        <li>Crear usuarios con BCRYPT</li>
        <li>Asignar roles y privilegios</li>
        <li>Auditoría y activación de cuentas</li>
      </ul>
    </a>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Chart.js (preservado sin tocar) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  window.dashboardData = {
    laboresLabels: <?= json_encode($chartLaboresLabels ?? []) ?>,
    laboresData: <?= json_encode($chartLaboresData ?? []) ?>,
    workersLabels: <?= json_encode($chartWorkersLabels ?? []) ?>,
    workersData: <?= json_encode($chartWorkersData ?? []) ?>
  };
</script>
<?= $this->endSection() ?>