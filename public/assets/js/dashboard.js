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
    // Chart 1: Labores Realizadas (Line Chart)
    const ctx1 = document.getElementById('laboresChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Labores Completadas',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#722F37',
                    backgroundColor: 'rgba(114, 47, 55, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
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

    // Chart 2: Workers Distribution (Doughnut Chart)
    const ctx2 = document.getElementById('workersChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Activos', 'Inactivos', 'Temporales'],
                datasets: [{
                    data: [45, 8, 12],
                    backgroundColor: [
                        '#27AE60',
                        '#E74C3C',
                        '#F39C12'
                    ],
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
                            usePointStyle: true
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