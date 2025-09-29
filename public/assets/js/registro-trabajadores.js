// Datos de ejemplo para la demostración
const workersData = [
  {
    nombre: "Carlos Mendoza Ruiz",
    documento: "12.345.678-9",
    fechaIngreso: "2024-01-15",
    area: "viticultura",
    telefono: "+56 9 8765 4321",
    email: "carlos.mendoza@email.com",
    comentarios: "Especialista en poda con 10 años de experiencia"
  },
  {
    nombre: "María González Silva",
    documento: "23.456.789-0",
    fechaIngreso: "2024-02-20",
    area: "vinificacion",
    telefono: "+56 9 7654 3210",
    email: "maria.gonzalez@email.com",
    comentarios: "Enóloga certificada"
  },
  {
    nombre: "Juan Pérez López",
    documento: "34.567.890-1",
    fechaIngreso: "2024-03-10",
    area: "administrativo",
    telefono: "+56 9 6543 2109",
    email: "juan.perez@email.com",
    comentarios: "Contador con experiencia en sector agrícola"
  }
];

// Establecer fecha actual por defecto
document.getElementById('fechaIngreso').valueAsDate = new Date();

function limpiarFormulario() {
  document.getElementById('workerForm').reset();
  document.getElementById('fechaIngreso').valueAsDate = new Date();
}

function loadWorkersTable(workers = workersData) {
  const tbody = document.getElementById('workersTable');
  const emptyState = document.getElementById('emptyState');
  
  if (workers.length === 0) {
    tbody.innerHTML = '';
    emptyState.style.display = 'block';
    return;
  }
  
  emptyState.style.display = 'none';
  tbody.innerHTML = workers.map(worker => `
    <tr>
      <td>
        <div class="fw-bold">${worker.nombre}</div>
        <small class="text-muted">${worker.email}</small>
      </td>
      <td>${worker.documento}</td>
      <td>${new Date(worker.fechaIngreso).toLocaleDateString('es-CL')}</td>
      <td>
        <span class="filter-badge">${getAreaName(worker.area)}</span>
      </td>
      <td>${worker.telefono}</td>
    </tr>
  `).join('');
}

function getAreaName(area) {
  const areas = {
    'viticultura': '🍇 Viticultura',
    'poda': '✂️ Poda',
    'riego': '💧 Riego',
    'cosecha': '🧺 Cosecha',
    'vinificacion': '🍷 Vinificación',
    'bodega': '🏭 Bodega',
    'mantenimiento': '🔧 Mantenimiento',
    'administrativo': '📋 Administrativo',
    'turismo': '🗺️ Turismo',
    'seguridad': '🛡️ Seguridad'
  };
  return areas[area] || area;
}

function filterWorkers() {
  const searchName = document.getElementById('searchName').value.toLowerCase();
  const filterArea = document.getElementById('filterArea').value;
  const filterDate = document.getElementById('filterDate').value;

  let filtered = workersData.filter(worker => {
    const matchesName = worker.nombre.toLowerCase().includes(searchName);
    const matchesArea = !filterArea || worker.area === filterArea;
    const matchesDate = !filterDate || new Date(worker.fechaIngreso) >= new Date(filterDate);
    
    return matchesName && matchesArea && matchesDate;
  });

  loadWorkersTable(filtered);
}

// Event listeners
document.getElementById('workerForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = {
    nombre: document.getElementById('nombreTrabajador').value,
    documento: document.getElementById('documento').value,
    fechaIngreso: document.getElementById('fechaIngreso').value,
    area: document.getElementById('tarea').value,
    telefono: document.getElementById('telefono').value,
    email: document.getElementById('email').value,
    comentarios: document.getElementById('comentarios').value,
    timestamp: new Date().toISOString()
  };

  // Simular guardado de datos
  console.log('Registro de Trabajador:', formData);
  
  // Agregar a la lista de ejemplo
  workersData.push(formData);
  
  // Mostrar alerta de éxito
  const alert = document.getElementById('successAlert');
  alert.style.display = 'flex';
  
  // Scroll hacia arriba para ver la alerta
  alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
  
  // Ocultar alerta después de 4 segundos
  setTimeout(() => {
    alert.style.display = 'none';
  }, 4000);
  
  // Limpiar formulario
  this.reset();
  document.getElementById('fechaIngreso').valueAsDate = new Date();
});

// Búsqueda en tiempo real
document.getElementById('searchName').addEventListener('input', filterWorkers);
document.getElementById('filterArea').addEventListener('change', filterWorkers);
document.getElementById('filterDate').addEventListener('change', filterWorkers);

// Limpiar filtros
document.getElementById('clearFilters').addEventListener('click', function() {
  document.getElementById('searchName').value = '';
  document.getElementById('filterArea').value = '';
  document.getElementById('filterDate').value = '';
  loadWorkersTable();
});

// Cargar tabla inicial cuando se abre el modal
document.getElementById('searchModal').addEventListener('shown.bs.modal', function() {
  loadWorkersTable();
});

// Animación de entrada para los elementos del formulario
document.addEventListener('DOMContentLoaded', function() {
  const formGroups = document.querySelectorAll('.form-group');
  formGroups.forEach((group, index) => {
    group.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s both`;
  });
});

// Efectos de focus mejorados
document.querySelectorAll('.form-control, .form-select').forEach(input => {
  input.addEventListener('focus', function() {
    this.parentElement.style.transform = 'scale(1.02)';
    this.parentElement.style.transition = 'transform 0.2s ease';
  });
  
  input.addEventListener('blur', function() {
    this.parentElement.style.transform = 'scale(1)';
  });
});

// Validación en tiempo real del documento
document.getElementById('documento').addEventListener('input', function(e) {
  let value = e.target.value.replace(/[^0-9kK]/g, '');
  if (value.length > 8) {
    value = value.slice(0, 8) + '-' + value.slice(8, 9);
  }
  e.target.value = value;
});

// Validación del teléfono
document.getElementById('telefono').addEventListener('input', function(e) {
  let value = e.target.value.replace(/[^0-9+\s]/g, '');
  e.target.value = value;
});

// Efecto de partículas en movimiento
function createFloatingParticle() {
  const particles = document.querySelector('.floating-elements');
  const icons = ['fas fa-hard-hat', 'fas fa-tools', 'fas fa-user-tie', 'fas fa-clipboard-list'];
  const particle = document.createElement('i');
  particle.className = `${icons[Math.floor(Math.random() * icons.length)]} floating-element`;
  particle.style.left = Math.random() * 100 + '%';
  particle.style.animationDelay = '0s';
  particle.style.animationDuration = (15 + Math.random() * 10) + 's';
  particles.appendChild(particle);
  
  setTimeout(() => {
    particle.remove();
  }, 25000);
}

// Crear partículas periódicamente
setInterval(createFloatingParticle, 3000);