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
    switch(section) {
        case 'workers':
            window.location.href = 'registro-trabajadores.php';
            break;
        case 'labors':
            window.location.href = 'registro-labores.php';
            break;
        case 'users':
            window.location.href = '/vgh_sgi/usuarios';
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
    const dData = window.dashboardData || {};
    
    // Chart 1: Labores Realizadas (Line Chart)
    const ctx1 = document.getElementById('laboresChart');
    if (ctx1) {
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
                    backgroundColor: 'rgba(114, 47, 55, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#722F37',
                    pointRadius: 5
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
                            color: 'rgba(0,0,0,0.06)'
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
                        '#F39C12',
                        '#8E44AD',
                        '#E74C3C'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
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