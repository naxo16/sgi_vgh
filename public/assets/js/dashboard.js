/**
 * ==============================================================================
 * CONTROLADOR FRONTEND NATIVO (ES6+) - VIÑA GRAN HIDALGO (VGH SGI)
 * Arquitectura JavaScript Vanilla: Sidebar, Paginador BEM a 50 Registros y Gráficos
 * ==============================================================================
 */

// Protección contra Clickjacking (OWASP Top 10 A01/A05)
if (window.top !== window.self) {
  try {
    window.top.location = window.self.location;
  } catch (e) {
    // Protección en marcos de origen cruzado
  }
}

// Sanitizador seguro para inserciones dinámicas en DOM (OWASP Top 10 A03 - XSS)
window.vghEscape = function (str) {
  if (str === null || str === undefined) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
};

// Utilidad universal para ejecutar código de forma inmediata o cuando el DOM esté listo
window.vghReady = function (fn) {
  if (document.readyState !== 'loading') {
    fn();
  } else {
    document.addEventListener('DOMContentLoaded', fn);
  }
};

/**
 * Paginador Universal de Tablas HTML en JavaScript ES6+ Nativo
 */
class VGHTablePaginator {
  constructor(options = {}) {
    this.tableSelector = options.tableSelector;
    this.paginationId = options.paginationId || options.paginationContainerId;
    this.infoId = options.infoId || options.infoContainerId;
    this.pageSize = options.pageSize || 50;
    this.searchInputId = options.searchInputId || null;
    this.filterSelects = (options.filterSelects || []).map(f => ({
      id: f.id,
      colIdx: f.colIdx !== undefined ? f.colIdx : f.columnIdx,
      exact: f.exact
    }));
    this.entityName = options.entityName || 'registros';

    this.currentPage = 1;
    this.allRows = [];
    this.filteredRows = [];

    this.init();
  }

  init() {
    const table = document.querySelector(this.tableSelector);
    if (!table) return;

    const tbody = table.querySelector('tbody');
    if (!tbody) return;

    // Obtener todas las filas de datos reales
    this.allRows = Array.from(tbody.querySelectorAll('tr')).filter(tr => !tr.classList.contains('no-data-row'));
    this.filteredRows = [...this.allRows];

    // Ocultar preventivamente filas más allá de los primeros 50 registros
    this.applyPageSlice();

    // Conectar filtros de búsqueda y selección
    this.bindFilters();

    // Renderizar controles y estado inicial
    this.render();
  }

  bindFilters() {
    // Filtro de texto libre
    if (this.searchInputId) {
      const searchInput = document.getElementById(this.searchInputId);
      if (searchInput) {
        searchInput.addEventListener('input', () => {
          this.executeFilter();
        });
      }
    }

    // Filtros de select (roles, contratos, estados, etc.)
    if (Array.isArray(this.filterSelects)) {
      this.filterSelects.forEach(filter => {
        const select = document.getElementById(filter.id);
        if (select) {
          select.addEventListener('change', () => {
            this.executeFilter();
          });
        }
      });
    }
  }

  executeFilter() {
    const searchInput = this.searchInputId ? document.getElementById(this.searchInputId) : null;
    const term = searchInput ? searchInput.value.toLowerCase().trim() : '';

    this.filteredRows = this.allRows.filter(row => {
      // 1. Coincidencia en texto general de la fila
      const rowText = row.textContent.toLowerCase();
      if (term && !rowText.includes(term)) {
        return false;
      }

      // 2. Coincidencia en selectores de columna
      for (const filter of this.filterSelects) {
        const select = document.getElementById(filter.id);
        if (select && select.value !== '') {
          const expected = select.value.toLowerCase().trim();
          const cells = row.querySelectorAll('td');
          if (cells[filter.colIdx]) {
            const cellText = cells[filter.colIdx].textContent.toLowerCase().trim();
            if (filter.exact) {
              if (cellText !== expected) return false;
            } else {
              if (!cellText.includes(expected)) return false;
            }
          }
        }
      }

      return true;
    });

    this.currentPage = 1;
    this.render();
  }

  applyPageSlice() {
    const total = this.filteredRows.length;
    const startIndex = (this.currentPage - 1) * this.pageSize;
    const endIndex = startIndex + this.pageSize;

    // Ocultar todas las filas primero con máxima prioridad
    this.allRows.forEach(row => {
      row.style.setProperty('display', 'none', 'important');
    });

    // Mostrar únicamente las 50 filas de la página actual
    for (let i = startIndex; i < endIndex && i < total; i++) {
      if (this.filteredRows[i]) {
        this.filteredRows[i].style.setProperty('display', 'table-row', 'important');
      }
    }
  }

  render() {
    const total = this.filteredRows.length;
    const totalPages = Math.ceil(total / this.pageSize) || 1;

    if (this.currentPage > totalPages) {
      this.currentPage = totalPages;
    }

    // Aplicar visibilidad de las 50 filas
    this.applyPageSlice();

    // Mensaje de sin resultados
    const table = document.querySelector(this.tableSelector);
    let emptyRow = table.querySelector('.no-data-row');
    if (total === 0) {
      if (!emptyRow) {
        emptyRow = document.createElement('tr');
        emptyRow.className = 'no-data-row';
        const colCount = table.querySelectorAll('th').length || 8;
        emptyRow.innerHTML = `<td colspan="${colCount}" class="text-center py-5 text-muted"><i class="fas fa-search me-2"></i>No se encontraron ${this.entityName} que coincidan con la búsqueda.</td>`;
        table.querySelector('tbody').appendChild(emptyRow);
      }
      emptyRow.style.display = '';
    } else if (emptyRow) {
      emptyRow.style.display = 'none';
    }

    // Actualizar Texto de Información de Paginación
    const infoEl = document.getElementById(this.infoId);
    if (infoEl) {
      if (total === 0) {
        infoEl.innerHTML = `Mostrando <strong>0</strong> ${this.entityName}`;
      } else {
        const start = ((this.currentPage - 1) * this.pageSize) + 1;
        const end = Math.min(this.currentPage * this.pageSize, total);
        infoEl.innerHTML = `Mostrando <strong>${start}</strong> a <strong>${end}</strong> de <strong>${total}</strong> ${this.entityName}`;
      }
    }

    // Renderizar Botones de Paginación
    this.renderButtons(totalPages);
  }

  renderButtons(totalPages) {
    const container = document.getElementById(this.paginationId);
    if (!container) return;

    if (totalPages <= 1) {
      container.innerHTML = '';
      return;
    }

    let html = '';

    // Botón Anterior
    const prevDisabled = this.currentPage <= 1 ? 'vgh-pagination__btn--disabled' : '';
    html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn ${prevDisabled}" data-page="${this.currentPage - 1}" aria-label="Página anterior"><i class="fas fa-chevron-left"></i></button></li>`;

    // Ventana deslizante de números
    const maxVisible = 5;
    let startPage = Math.max(1, this.currentPage - 2);
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);

    if (endPage - startPage < maxVisible - 1) {
      startPage = Math.max(1, endPage - maxVisible + 1);
    }

    if (startPage > 1) {
      html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn" data-page="1">1</button></li>`;
      if (startPage > 2) {
        html += `<li class="vgh-pagination__item"><span class="vgh-pagination__ellipsis">&hellip;</span></li>`;
      }
    }

    for (let p = startPage; p <= endPage; p++) {
      const active = p === this.currentPage ? 'vgh-pagination__btn--active' : '';
      html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn ${active}" data-page="${p}">${p}</button></li>`;
    }

    if (endPage < totalPages) {
      if (endPage < totalPages - 1) {
        html += `<li class="vgh-pagination__item"><span class="vgh-pagination__ellipsis">&hellip;</span></li>`;
      }
      html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn" data-page="${totalPages}">${totalPages}</button></li>`;
    }

    // Botón Siguiente
    const nextDisabled = this.currentPage >= totalPages ? 'vgh-pagination__btn--disabled' : '';
    html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn ${nextDisabled}" data-page="${this.currentPage + 1}" aria-label="Página siguiente"><i class="fas fa-chevron-right"></i></button></li>`;

    container.innerHTML = html;

    // Vincular clics de botones
    container.querySelectorAll('.vgh-pagination__btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const page = parseInt(btn.getAttribute('data-page'), 10);
        if (page && page >= 1 && page <= totalPages && page !== this.currentPage) {
          this.currentPage = page;
          this.render();
          const table = document.querySelector(this.tableSelector);
          if (table) {
            table.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        }
      });
    });
  }
}

// Exponer la clase e inicializador
window.VGHTablePaginator = VGHTablePaginator;
window.initVGHTablePagination = function (options) {
  return new VGHTablePaginator(options);
};

/**
 * Renderizador Universal de Paginación BEM para peticiones AJAX
 */
window.renderVGHPagination = function(options) {
  const containerId = options.containerId || options.paginationId || 'paginacion';
  const infoId = options.infoId || 'info';
  const total = options.total || 0;
  const currentPage = options.currentPage || options.page || 1;
  const pageSize = options.pageSize || 50;
  const entityName = options.entityName || 'registros';
  const onPageChange = options.onPageChange || options.onChange;

  const totalPages = Math.ceil(total / pageSize) || 1;
  const page = Math.min(Math.max(1, currentPage), totalPages);

  // Actualizar texto de información
  const infoEl = document.getElementById(infoId);
  if (infoEl) {
    if (total === 0) {
      infoEl.innerHTML = `Mostrando <strong>0</strong> ${entityName}`;
    } else {
      const start = ((page - 1) * pageSize) + 1;
      const end = Math.min(page * pageSize, total);
      infoEl.innerHTML = `Mostrando <strong>${start}</strong> a <strong>${end}</strong> de <strong>${total}</strong> ${entityName}`;
    }
  }

  // Actualizar lista de botones
  const container = document.getElementById(containerId);
  if (!container) return;

  if (totalPages <= 1) {
    container.innerHTML = '';
    return;
  }

  let html = '';

  // Botón Anterior
  const prevDisabled = page <= 1 ? 'vgh-pagination__btn--disabled' : '';
  html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn ${prevDisabled}" data-page="${page - 1}" aria-label="Anterior"><i class="fas fa-chevron-left"></i></button></li>`;

  // Ventana deslizante de números
  const maxVisible = 5;
  let startPage = Math.max(1, page - 2);
  let endPage = Math.min(totalPages, startPage + maxVisible - 1);
  if (endPage - startPage < maxVisible - 1) {
    startPage = Math.max(1, endPage - maxVisible + 1);
  }

  if (startPage > 1) {
    html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn" data-page="1">1</button></li>`;
    if (startPage > 2) {
      html += `<li class="vgh-pagination__item"><span class="vgh-pagination__ellipsis">&hellip;</span></li>`;
    }
  }

  for (let p = startPage; p <= endPage; p++) {
    const active = p === page ? 'vgh-pagination__btn--active' : '';
    html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn ${active}" data-page="${p}">${p}</button></li>`;
  }

  if (endPage < totalPages) {
    if (endPage < totalPages - 1) {
      html += `<li class="vgh-pagination__item"><span class="vgh-pagination__ellipsis">&hellip;</span></li>`;
    }
    html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn" data-page="${totalPages}">${totalPages}</button></li>`;
  }

  // Botón Siguiente
  const nextDisabled = page >= totalPages ? 'vgh-pagination__btn--disabled' : '';
  html += `<li class="vgh-pagination__item"><button type="button" class="vgh-pagination__btn ${nextDisabled}" data-page="${page + 1}" aria-label="Siguiente"><i class="fas fa-chevron-right"></i></button></li>`;

  container.innerHTML = html;

  container.querySelectorAll('.vgh-pagination__btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const targetPage = parseInt(btn.getAttribute('data-page'), 10);
      if (targetPage && targetPage >= 1 && targetPage <= totalPages && targetPage !== page) {
        if (typeof onPageChange === 'function') {
          onPageChange(targetPage);
        }
      }
    });
  });
};

// Inicialización de Sidebar y Gráficos
window.vghReady(() => {
  initSidebar();
  initCharts();
});

/**
 * Control del Sidebar (Móvil y Escritorio)
 */
function initSidebar() {
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('mainContent');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebarToggleInside = document.getElementById('sidebarToggleInside');
  const backdrop = document.getElementById('sidebarBackdrop');

  if (!sidebar) return;

  // Restaurar estado guardado en escritorio (pantallas >= 1024px)
  const isDesktop = window.innerWidth >= 1024;
  const isCollapsedSaved = localStorage.getItem('vgh_sidebar_collapsed') === 'true';

  if (isDesktop && isCollapsedSaved) {
    sidebar.classList.add('vgh-sidebar--collapsed');
    if (mainContent) mainContent.classList.add('vgh-main--expanded');
  }

  const toggleSidebar = (e) => {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }

    const width = window.innerWidth;

    if (width < 768) {
      // Móvil (< 768px): Abrir o cerrar cajón deslizante con velo
      const isOpen = sidebar.classList.toggle('vgh-sidebar--open');
      if (backdrop) backdrop.classList.toggle('vgh-backdrop--active', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    } else if (width < 1024) {
      // Tablet (768px - 1023px): Alternar entre barra compacta (74px) y expandida (260px)
      const isExpanded = sidebar.classList.toggle('vgh-sidebar--open');
      if (mainContent) mainContent.classList.toggle('vgh-main--expanded', isExpanded);
      if (backdrop) backdrop.classList.toggle('vgh-backdrop--active', isExpanded);
    } else {
      // Escritorio (>= 1024px): Alternar modo colapsado (74px) y normal (260px)
      const isCollapsed = sidebar.classList.toggle('vgh-sidebar--collapsed');
      if (mainContent) mainContent.classList.toggle('vgh-main--expanded', isCollapsed);
      localStorage.setItem('vgh_sidebar_collapsed', isCollapsed ? 'true' : 'false');
    }
  };

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', toggleSidebar);
  }

  if (sidebarToggleInside) {
    sidebarToggleInside.addEventListener('click', toggleSidebar);
  }

  // Clic en el icono del logo para re-expandir cuando está colapsado
  const logoIcon = sidebar.querySelector('.vgh-sidebar__logo-icon');
  if (logoIcon) {
    logoIcon.addEventListener('click', () => {
      if (sidebar.classList.contains('vgh-sidebar--collapsed')) {
        toggleSidebar();
      }
    });
  }

  // Clic en el backdrop para cerrar en móvil y tablet
  if (backdrop) {
    backdrop.addEventListener('click', () => {
      closeMobileSidebar();
    });
  }

  // Tecla Escape para cerrar en móvil y tablet
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && sidebar.classList.contains('vgh-sidebar--open')) {
      closeMobileSidebar();
    }
  });

  // Reajuste al redimensionar pantalla
  window.addEventListener('resize', () => {
    const width = window.innerWidth;
    if (width >= 1024) {
      if (sidebar.classList.contains('vgh-sidebar--open')) {
        closeMobileSidebar();
      }
      const isCollapsed = localStorage.getItem('vgh_sidebar_collapsed') === 'true';
      sidebar.classList.toggle('vgh-sidebar--collapsed', isCollapsed);
      if (mainContent) mainContent.classList.toggle('vgh-main--expanded', isCollapsed);
    } else if (width >= 768) {
      sidebar.classList.remove('vgh-sidebar--collapsed');
      if (!sidebar.classList.contains('vgh-sidebar--open')) {
        if (mainContent) mainContent.classList.remove('vgh-main--expanded');
      }
      if (backdrop) backdrop.classList.remove('vgh-backdrop--active');
      document.body.style.overflow = '';
    } else {
      sidebar.classList.remove('vgh-sidebar--collapsed');
      if (mainContent) mainContent.classList.remove('vgh-main--expanded');
      if (!sidebar.classList.contains('vgh-sidebar--open')) {
        document.body.style.overflow = '';
      }
    }
  });

  function closeMobileSidebar() {
    sidebar.classList.remove('vgh-sidebar--open');
    if (backdrop) backdrop.classList.remove('vgh-backdrop--active');
    if (mainContent && window.innerWidth < 1024) {
      mainContent.classList.remove('vgh-main--expanded');
    }
    document.body.style.overflow = '';
  }
}

/**
 * Gráficos del Dashboard (Chart.js)
 */
function initCharts() {
  const dData = window.dashboardData || {};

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
          borderColor: '#5C1D24',
          backgroundColor: 'rgba(92, 29, 36, 0.08)',
          borderWidth: 3,
          fill: true,
          tension: 0.35,
          pointBackgroundColor: '#5C1D24',
          pointBorderColor: '#FFFFFF',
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
            backgroundColor: '#2A0810',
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
            '#2E7D32',
            '#1565C0',
            '#D97706',
            '#5C1D24',
            '#7E2833'
          ],
          borderWidth: 3,
          borderColor: '#FFFFFF',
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
            backgroundColor: '#2A0810',
            padding: 10,
            cornerRadius: 8
          }
        },
        cutout: '68%'
      }
    });
  }
}