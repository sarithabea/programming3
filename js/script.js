document.addEventListener('DOMContentLoaded', function () {
    
    const form = document.getElementById('formContact');
    if (form) {
        form.addEventListener('submit', function (event) {
            clearErrors();
            
            let valid = true;
            const name = document.getElementById('nombre').value.trim();
            const email = document.getElementById('correo').value.trim();
            const phone = document.getElementById('celular').value.trim();
            const message = document.getElementById('mensaje').value.trim();
            
            if (name === '') {
                showError('nombre', 'El nombre es obligatorio.');
                valid = false;
            }
            
            if (email === '') {
                showError('correo', 'El correo electrónico es obligatorio.');
                valid = false;
            } else if (!validateEmail(email)) {
                showError('correo', 'Formato de correo electrónico inválido.');
                valid = false;
            }
            
            if (phone === '') {
                showError('celular', 'El número de teléfono es obligatorio.');
                valid = false;
            }
            
            if (message === '') {
                showError('mensaje', 'El mensaje no puede estar vacío.');
                valid = false;
            }
            
            if(!valid){
               event.preventDefault(); 
            } 
        });
        
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function showError(fieldId, errorMessage) {
            const field = document.getElementById(fieldId);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.style.color = 'red';
            errorDiv.style.fontSize = '0.9em';
            errorDiv.textContent = errorMessage;
            field.style.borderColor = 'red';
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        }
        
        function clearErrors() {
            const errorMessages = document.querySelectorAll('.error-message');
            errorMessages.forEach(error => error.remove());
            
            const inputs = document.querySelectorAll('input, textarea');
            inputs.forEach(input => input.style.borderColor = '');
        }
    }
    
    // Animación de enlaces en navegación
    const navLinks = document.querySelectorAll('nav ul li a, nav a');
    navLinks.forEach(link => {
        link.addEventListener('mouseover', function () {
            this.style.textDecoration = 'underline';
        });
        link.addEventListener('mouseout', function () {
            this.style.textDecoration = 'none';
        });
    });
    
    // Sistema de cambio de temas
    let contador = 0;
    const contadorElement = document.getElementById('contador');
    const body = document.body;
    
    const temaClaro = document.getElementById('temaClaro');
    const temaOscuro = document.getElementById('temaOscuro');
    const temaColor = document.getElementById('temaColor');
    
    if (temaClaro) {
        temaClaro.addEventListener('click', function() {
            body.className = 'tema-claro';
            contador++;
            contadorElement.textContent = contador;
        });
    }
    
    if (temaOscuro) {
        temaOscuro.addEventListener('click', function() {
            body.className = 'tema-oscuro';
            contador++;
            contadorElement.textContent = contador;
        });
    }
    
    if (temaColor) {
        temaColor.addEventListener('click', function() {
            body.className = 'tema-azul';
            contador++;
            contadorElement.textContent = contador;
        });
    }
});