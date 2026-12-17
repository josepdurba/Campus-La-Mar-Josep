const loginForm = document.getElementById('loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const message = document.getElementById('loginMessage');
        const submitButton = loginForm.querySelector('button[type="submit"]');

        const email = emailInput.value.trim();
        const password = passwordInput.value;

        message.textContent = '';
        message.style.color = 'red';

        if (!emailInput.checkValidity()) {
            message.textContent = 'Introduce un correo electrónico válido.';
            emailInput.focus();
            return;
        }

        if (!password) {
            message.textContent = 'Introduce tu contraseña.';
            passwordInput.focus();
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Comprobando...';

        try {
            const response = await fetch('/api.php?accion=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const data = await response.json();

            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'No se ha podido iniciar sesión.');
            }

            message.style.color = 'green';
            message.textContent = 'Sesión iniciada correctamente. Bienvenido/a, ' + data.data.nombre + '.';
            loginForm.reset();
        } catch (error) {
            message.textContent = error.message;
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Iniciar sesión';
        }
    });
}

const courseGrid = document.getElementById('courseGrid');

if (courseGrid) {
    fetch('/api.php?accion=cursos')
        .then(response => {
            if (!response.ok) {
                throw new Error('Error HTTP: ' + response.status);
            }

            return response.json();
        })
        .then(data => {
            if (data.status !== 'success') {
                throw new Error(data.message || 'No se han podido cargar los cursos');
            }

            courseGrid.innerHTML = '';

            if (data.data.length === 0) {
                courseGrid.textContent = 'Actualmente no hay cursos disponibles.';
                return;
            }

            data.data.forEach(curso => {
                const card = document.createElement('article');
                card.className = 'course-card';

                const title = document.createElement('h3');
                title.textContent = curso.nombre;

                const description = document.createElement('p');
                description.textContent = curso.descripcion || 'Sin descripción disponible.';

                const details = document.createElement('p');
                details.textContent = `${curso.modalidad} · ${curso.duracion_horas} horas`;

                card.appendChild(title);
                card.appendChild(description);
                card.appendChild(details);

                courseGrid.appendChild(card);
            });
        })
        .catch(error => {
            console.error('Error al cargar los cursos:', error);
            courseGrid.textContent = 'No se han podido cargar los cursos.';
        });
}

fetch('/api.php?accion=estado')
    .then(response => {
        if (!response.ok) {
            throw new Error('Error HTTP: ' + response.status);
        }

        return response.json();
    })
    .then(data => {
        console.log('Respuesta del backend:', data);
    })
    .catch(error => {
        console.error('Error al conectar con el backend:', error);
    });
