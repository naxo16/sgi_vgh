document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const errorMessage = document.getElementById('errorMessage');
    const usuarioInput = document.getElementById('usuario');
    const claveInput = document.getElementById('clave');

    function showLoading() {
        if (loginBtn) {
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;
        }
    }

    function hideLoading() {
        if (loginBtn) {
            loginBtn.classList.remove('loading');
            loginBtn.disabled = false;
        }
    }

    function showError(message) {
        if (errorMessage) {
            errorMessage.innerHTML = '<i class="fas fa-exclamation-triangle"></i><span>' + message + '</span>';
            errorMessage.style.display = 'flex';
            errorMessage.classList.add('shake');
            setTimeout(function() {
                errorMessage.classList.remove('shake');
            }, 500);
        }
    }

    function hideError() {
        if (errorMessage) {
            errorMessage.style.display = 'none';
        }
    }

    if (usuarioInput && claveInput) {
        usuarioInput.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
            hideError();
        });

        usuarioInput.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });

        claveInput.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
            hideError();
        });

        claveInput.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const usuario = usuarioInput.value.trim();
            const clave = claveInput.value.trim();

            console.log('Intentando login con:', usuario);

            if (!usuario || !clave) {
                showError('Por favor complete todos los campos.');
                return;
            }

            showLoading();
            hideError();

            // Usar la ruta correcta
            const url = window.location.origin + '/sgi_vgh/public/authenticate';
            
            console.log('URL de autenticación:', url);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    usuario: usuario,
                    clave: clave
                })
            })
            .then(function(response) {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    throw new Error('Error del servidor: ' + response.status);
                }
                
                return response.json();
            })
            .then(function(data) {
                console.log('Datos recibidos:', data);
                
                if (data.success) {
                    if (errorMessage) {
                        errorMessage.style.display = 'flex';
                        errorMessage.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                        errorMessage.innerHTML = '<i class="fas fa-check-circle"></i><span>¡Acceso exitoso! Redirigiendo...</span>';
                    }
                    
                    setTimeout(function() {
                        window.location.href = data.redirect || '/sgi_vgh/public/menu';
                    }, 1000);
                } else {
                    hideLoading();
                    showError(data.message || 'Usuario o contraseña incorrectos.');
                    claveInput.value = '';
                    claveInput.focus();
                }
            })
            .catch(function(error) {
                hideLoading();
                console.error('Error completo:', error);
                showError('Error de conexión: ' + error.message);
            });
        });
    }

    setTimeout(function() {
        const container = document.querySelector('.login-container');
        if (container) {
            container.classList.add('loaded');
        }
    }, 100);
});