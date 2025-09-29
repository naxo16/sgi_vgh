// Establecer fecha actual por defecto
document.addEventListener('DOMContentLoaded', function() {
  const fechaInput = document.getElementById('fechaLabor');
  if (fechaInput) {
    fechaInput.valueAsDate = new Date();
  }
});

// Manejo del formulario de registro de labores
document.getElementById('laborForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = {
    fecha: document.getElementById('fechaLabor').value,
    actividad: document.getElementById('actividad').value,
    sector: document.getElementById('sector').value,
    trabajador: document.getElementById('trabajador').value,
    comentarios: document.getElementById('comentarios').value,
    timestamp: new Date().toISOString()
  };

  // Simular guardado de datos
  console.log('Registro de Labor:', formData);
  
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
  document.getElementById('fechaLabor').valueAsDate = new Date();
});

// Animación de entrada para los elementos del formulario
document.addEventListener('DOMContentLoaded', function() {
  const formGroups = document.querySelectorAll('.form-group');
  formGroups.forEach((group, index) => {
    group.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s both`;
  });
});

// Efecto de focus mejorado
document.querySelectorAll('.form-control, .form-select').forEach(input => {
  input.addEventListener('focus', function() {
    this.parentElement.style.transform = 'scale(1.02)';
    this.parentElement.style.transition = 'transform 0.2s ease';
  });
  
  input.addEventListener('blur', function() {
    this.parentElement.style.transform = 'scale(1)';
  });
});