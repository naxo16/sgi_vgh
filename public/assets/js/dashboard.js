// Dashboard functionality
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('expanded');
}

// Navigation functionality
function showSection(section) {
    // Update page title
    const titles = {
        'dashboard': 'Dashboard Principal',
        'workers': 'Gestión de Trabajadores',
        'labors': 'Bitácora de Campo',
        'users': 'Roles y Usuarios',
        'supplies': 'Insumos y Sectores',
        'reports': 'Reportes'
    };
    
    document.querySelector('.page-title').textContent = titles[section] || 'Dashboard';
    
    // Update active nav item
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    
    const activeLink = document.querySelector(`[onclick="showSection('${section}')"]`);
    if (activeLink) {
        activeLink.classList.add('active');
    }
    
    // Handle navigation based on section
    // Resolve base URL (injected by server). Fallback to root if missing.
    const base = (typeof window !== 'undefined' && window.BASE_URL) ? window.BASE_URL : '';
    switch(section) {
        case 'workers':
            window.location.href = base + '/personal';
            break;
        case 'labors':
            window.location.href = base + '/labores';
            break;
        case 'users':
            window.location.href = base + '/usuarios';
            break;
        case 'supplies':
            window.location.href = base + '/insumos';
            break;
        case 'reports':
            window.location.href = base + '/reportes';
            break;
        case 'dashboard':
        default:
            // Stay on current page for dashboard
            break;
    }
}

// Initialize charts when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Charts
    initializeCharts();
    
    // Animate elements on load
    animateElements();
    
    // Handle mobile responsiveness
    handleMobileResponsiveness();
});

function initializeCharts() {
    // Chart 1: Labores por Sector (Últimos 30 días)
    const ctx1 = document.getElementById('laborsChart');
    if (ctx1) {
        const laboresData = window.dashboardData?.laboresPorSector || [];
        
        // Preparar datos para el gráfico
        const labels = laboresData.map(item => item.nombre_sector || 'Sin nombre');
        const data = laboresData.map(item => parseInt(item.total_labores) || 0);
        const horas = laboresData.map(item => parseFloat(item.total_horas) || 0);

        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: labels.length > 0 ? labels : ['Sin datos'],
                datasets: [{
                    label: 'Labores Realizadas',
                    data: data.length > 0 ? data : [0],
                    backgroundColor: 'rgba(114, 47, 55, 0.8)',
                    borderColor: '#722F37',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            afterLabel: function(context) {
                                const index = context.dataIndex;
                                if (horas[index]) {
                                    return `Horas: ${horas[index].toFixed(1)}`;
                                }
                                return '';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Chart 2: Distribución de Personal (Doughnut Chart)
    const ctx2 = document.getElementById('workersChart');
    if (ctx2) {
        const personalData = window.dashboardData?.distribucionPersonal || [];
        
        // Preparar datos para el gráfico
        const labels = personalData.map(item => item.nombre_rol || 'Sin rol');
        const data = personalData.map(item => parseInt(item.total) || 0);
        const colors = personalData.map(item => item.color || '#17a2b8');

        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: labels.length > 0 ? labels : ['Sin datos'],
                datasets: [{
                    data: data.length > 0 ? data : [1],
                    backgroundColor: colors.length > 0 ? colors : ['#cccccc'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
}

function animateElements() {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.kpi-card, .chart-card, .module-card');
    cards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in');
        }, index * 100);
    });
    
    // Add slide-in animation to sidebar items
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach((item, index) => {
        setTimeout(() => {
            item.classList.add('slide-in');
        }, index * 50);
    });
}

function handleMobileResponsiveness() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    // Handle mobile menu toggle
    if (window.innerWidth <= 768) {
        sidebar.classList.add('collapsed');
        mainContent.classList.add('expanded');
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth <= 768) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
        } else {
            sidebar.classList.remove('mobile-open');
        }
    });
    
    // Mobile sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
            } else {
                toggleSidebar();
            }
        });
    }
}