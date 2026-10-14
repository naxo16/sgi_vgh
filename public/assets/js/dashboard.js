/**
 * ==============================================================================
 * CONTROLADOR FRONTEND UNIFICADO - VIÑA GRAN HIDALGO (VGH SGI)
 * Arquitectura ES6+: Sidebar Responsive, Gráficos Chart.js y Motor de Paginación
 * ==============================================================================
 */

class VGHTablePaginator {
  /**
   * Crea un paginador de tablas dinámico y de alto rendimiento (ES6+)
   * @param {Object} options Configuración del paginador
   */
  constructor(options = {}) {
    this.tableSelector = options.tableSelector;
    this.paginationContainerId = options.paginationContainerId;
    this.infoContainerId = options.infoContainerId;
    this.pageSize = options.pageSize || 50;
    this.searchInputId = options.searchInputId || null;
    this.filterSelects = options.filterSelects || []; // [{ id: 'filtroRol', columnIdx: 2 }]
    this.entityName = options.entityName || 'registros';
    
    this.currentPage = 1;
    this.filteredRows = [];
    this.allRows = [];

    this.init();
  }

  init() {
    const table = document.querySelector(this.tableSelector);
    if (!table) return;

    const tbody = table.querySelector('tbody');
    if (!tbody) return;

    // Obtener todas las filas de datos (ignorando filas vacías/mensaje)
    this.allRows = Array.from(tbody.querySelectorAll('tr')).filter(tr => !tr.classList.contains('no-data-row'));
    this.filteredRows = [...this.allRows];

    // Configurar listeners para filtros
    this.setupFilterListeners();

    // Renderizar página inicial (50 registros)
    this.render();
  }

  setupFilterListeners() {
    // Filtro de texto libre
    if (this.searchInputId) {
      const searchInput = document.getElementById(this.searchInputId);
      if (searchInput) {
        searchInput.addEventListener('input', () => {
          this.applyFilters();
        });
      }
    }

    // Filtros de selección
    if (Array.isArray(this.filterSelects)) {
      this.filterSelects.forEach(filter => {
        const select = document.getElementById(filter.id);
        if (select) {
          select.addEventListener('change', () => {
            this.applyFilters();
          });
        }
      });
    }
  }

  applyFilters() {
    const searchInput = this.searchInputId ? document.getElementById(this.searchInputId) : null;
    const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';

    this.filteredRows = this.allRows.filter(row => {
      // 1. Verificar búsqueda general
      const rowText = row.textContent.toLowerCase();
      const matchesSearch = !searchTerm || rowText.includes(searchTerm);
      if (!matchesSearch) return false;

      // 2. Verificar selects específicos por columna
      for (const filter of this.filterSelects) {
        const select = document.getElementById(filter.id);
        if (select && select.value) {
          const expectedVal = select.value.toLowerCase().trim();
          const cells = row.querySelectorAll('td');
          if (cells[filter.columnIdx]) {
            const cellText = cells[filter.columnIdx].textContent.toLowerCase().trim();
            if (filter.exact) {
              if (cellText !== expectedVal) return false;
            } else {
              if (!cellText.includes(expectedVal)) return false;
            }
          }
        }
      }

      return true;
    });

    this.currentPage = 1;
    this.render();
  }

  render() {
    const totalRecords = this.filteredRows.length;
    const totalPages = Math.ceil(totalRecords / this.pageSize) || 1;

    if (this.currentPage > totalPages) {
      this.currentPage = totalPages;
    }

    const startIndex = (this.currentPage - 1) * this.pageSize;
    const endIndex = Math.min(startIndex + this.pageSize, totalRecords);

    // Ocultar todas las filas primero
    this.allRows.forEach(row => {
      row.style.display = 'none';
    });

    // Mostrar solo las filas de la página actual
    for (let i = startIndex; i < endIndex; i++) {
      if (this.filteredRows[i]) {
        this.filteredRows[i].style.display = '';
      }
    }

    // Gestionar mensaje de "sin resultados"
    const table = document.querySelector(this.tableSelector);
    let emptyRow = table.querySelector('.no-data-row');
    if (totalRecords === 0) {
      if (!emptyRow) {
        emptyRow = document.createElement('tr');
        emptyRow.className = 'no-data-row';
        const colCount = table.querySelectorAll('thead th').length || 7;
        emptyRow.innerHTML = `<td colspan="${colCount}" class="text-center py-4 text-muted"><i class="fas fa-search me-2"></i>No se encontraron ${this.entityName} que coincidan con la búsqueda.</td>`;
        table.querySelector('tbody').appendChild(emptyRow);
      }
      emptyRow.style.display = '';
    } else if (emptyRow) {
      emptyRow.style.display = 'none';
    }

    // Actualizar Texto Informativo
    const infoContainer = document.getElementById(this.infoContainerId);
    if (infoContainer) {
      if (totalRecords === 0) {
        infoContainer.innerHTML = `Mostrando <strong>0</strong> ${this.entityName}`;
      } else {
        infoContainer.innerHTML = `Mostrando <strong>${startIndex + 1}</strong> a <strong>${endIndex}</strong> de <strong>${totalRecords}</strong> ${this.entityName}`;
      }
    }

    // Renderizar Botones de Paginación
    this.renderPaginationButtons(totalPages);
  }

  renderPaginationButtons(totalPages) {
    const container = document.getElementById(this.paginationContainerId);
    if (!container) return;

    if (totalPages <= 1) {
      container.innerHTML = '';
      return;
    }

    let html = '';

    // Botón Anterior
    const prevDisabled = this.currentPage === 1 ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${prevDisabled}" data-page="${this.currentPage - 1}" aria-label="Página anterior"><i class="fas fa-chevron-left"></i></button></li>`;

    // Lógica de páginas visibles con elipsis
    const maxVisiblePages = 5;
    let startPage = Math.max(1, this.currentPage - 2);
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

    if (endPage - startPage < maxVisiblePages - 1) {
      startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }

    if (startPage > 1) {
      html += `<li><button type="button" class="vgh-page-btn" data-page="1">1</button></li>`;
      if (startPage > 2) {
        html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
      }
    }

    for (let p = startPage; p <= endPage; p++) {
      const activeClass = p === this.currentPage ? 'active' : '';
      html += `<li><button type="button" class="vgh-page-btn ${activeClass}" data-page="${p}">${p}</button></li>`;
    }

    if (endPage < totalPages) {
      if (endPage < totalPages - 1) {
        html += `<li><span class="vgh-page-ellipsis">&hellip;</span></li>`;
      }
      html += `<li><button type="button" class="vgh-page-btn" data-page="${totalPages}">${totalPages}</button></li>`;
    }

    // Botón Siguiente
    const nextDisabled = this.currentPage === totalPages ? 'disabled' : '';
    html += `<li><button type="button" class="vgh-page-btn ${nextDisabled}" data-page="${this.currentPage + 1}" aria-label="Página siguiente"><i class="fas fa-chevron-right"></i></button></li>`;

    container.innerHTML = html;

    // Conectar eventos de clic en botones de paginación
    container.querySelectorAll('.vgh-page-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const page = parseInt(btn.getAttribute('data-page'), 10);
        if (page && page >= 1 && page <= totalPages && page !== this.currentPage) {
          this.currentPage = page;
          this.render();
          const tableElem = document.querySelector(this.tableSelector);
          if (tableElem) {
            tableElem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        }
      });
    });
  }
}

// Exponer clase globalmente para uso en vistas
window.VGHTablePaginator = VGHTablePaginator;

// Auto-inicialización al cargar el DOM
document.addEventListener('DOMContentLoaded', () => {
  initSidebar();
  initCharts();
});

/**
 * Inicializa la barra lateral con soporte fluido para Escritorio y Móvil
 */
function initSidebar() {
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('mainContent');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarToggleInside = document.getElementById('sidebarToggleInside');
  const backdrop = document.getElementById('sidebarBackdrop');

  if (!sidebar) return;

  // Restaurar estado previo guardado en Escritorio (> 992px)
  const isCollapsedSaved = localStorage.getItem('vgh_sidebar_collapsed') === 'true';
  if (window.innerWidth > 992 && isCollapsedSaved) {
    sidebar.classList.add('collapsed');
    if (mainContent) mainContent.classList.add('expanded');
  }

  const toggleHandler = (e) => {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }

    if (window.innerWidth <= 992) {
      // Móvil: alternar drawer deslizante
      const isOpen = sidebar.classList.toggle('mobile-open');
      if (backdrop) backdrop.classList.toggle('active', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    } else {
      // Escritorio: alternar entre colapsado y expandido
      const isCollapsed = sidebar.classList.toggle('collapsed');
      if (mainContent) mainContent.classList.toggle('expanded', isCollapsed);
      localStorage.setItem('vgh_sidebar_collapsed', isCollapsed ? 'true' : 'false');
    }
  };

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', toggleHandler);
  }

  if (sidebarToggleInside) {
    sidebarToggleInside.addEventListener('click', toggleHandler);
  }

  // Clic en el logo del sidebar cuando está colapsado para re-expandir
  const logoIcon = sidebar.querySelector('.logo-icon');
  if (logoIcon) {
    logoIcon.addEventListener('click', () => {
      if (sidebar.classList.contains('collapsed')) {
        toggleHandler();
      }
    });
  }

  // Clic en backdrop para cerrar drawer móvil
  if (backdrop) {
    backdrop.addEventListener('click', () => {
      closeMobileSidebar();
    });
  }

  // Cerrar al pulsar Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && sidebar.classList.contains('mobile-open')) {
      closeMobileSidebar();
    }
  });

  // Ajustar layout al redimensionar ventana
  window.addEventListener('resize', () => {
    if (window.innerWidth > 992) {
      if (sidebar.classList.contains('mobile-open')) {
        closeMobileSidebar();
      }
      const isCollapsed = localStorage.getItem('vgh_sidebar_collapsed') === 'true';
      sidebar.classList.toggle('collapsed', isCollapsed);
      if (mainContent) mainContent.classList.toggle('expanded', isCollapsed);
    } else {
      sidebar.classList.remove('collapsed');
      if (mainContent) mainContent.classList.remove('expanded');
    }
  });

  function closeMobileSidebar() {
    sidebar.classList.remove('mobile-open');
    if (backdrop) backdrop.classList.remove('active');
    document.body.style.overflow = '';
  }
}

/**
 * Inicializa los gráficos de Chart.js si los canvas existen en la página
 */
function initCharts() {
  const dData = window.dashboardData || {};

  // Gráfico 1: Labores por Período (Line Chart)
  const ctx1 = document.getElementById('laboresChart');
  if (ctx1 && typeof Chart !== 'undefined') {
    const labels1 = (dData.laboresLabels && dData.laboresLabels.length > 0)
      ? dData.laboresLabels
      : ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'];
    const data1 = (dData.laboresData && dData.laboresData.length > 0)
      ? dData.laboresData
      : [12, 19, 15, 25, 22, 30];

    new Chart(ctx1, {
      type: 'line',
      data: {
        labels: labels1,
        datasets: [{
          label: 'Labores Realizadas',
          data: data1,
          borderColor: '#722F37',
          backgroundColor: 'rgba(114, 47, 55, 0.12)',
          borderWidth: 3,
          fill: true,
          tension: 0.35,
          pointBackgroundColor: '#722F37',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#2D1B2E',
            titleFont: { family: "'Playfair Display', serif", size: 13 },
            bodyFont: { family: "'Source Sans Pro', sans-serif", size: 12 },
            padding: 10,
            cornerRadius: 8
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(0, 0, 0, 0.05)' },
            ticks: { font: { family: "'Source Sans Pro', sans-serif" } }
          },
          x: {
            grid: { display: false },
            ticks: { font: { family: "'Source Sans Pro', sans-serif" } }
          }
        }
      }
    });
  }

  // Gráfico 2: Distribución de Personal (Doughnut Chart)
  const ctx2 = document.getElementById('workersChart');
  if (ctx2 && typeof Chart !== 'undefined') {
    const labels2 = (dData.workersLabels && dData.workersLabels.length > 0)
      ? dData.workersLabels
      : ['Indefinido', 'Plazo Fijo', 'Temporada', 'Honorarios'];
    const data2 = (dData.workersData && dData.workersData.length > 0)
      ? dData.workersData
      : [45, 25, 20, 10];

    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: labels2,
        datasets: [{
          data: data2,
          backgroundColor: [
            '#27AE60',
            '#2980B9',
            '#E67E22',
            '#8E44AD',
            '#C0392B'
          ],
          borderWidth: 3,
          borderColor: '#ffffff',
          hoverOffset: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              padding: 14,
              usePointStyle: true,
              pointStyle: 'circle',
              font: { family: "'Source Sans Pro', sans-serif", size: 12 }
            }
          },
          tooltip: {
            backgroundColor: '#2D1B2E',
            padding: 10,
            cornerRadius: 8
          }
        },
        cutout: '68%'
      }
    });
  }
}