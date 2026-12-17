const loginForm = document.getElementById('loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const message = document.getElementById('loginMessage');

        if (!email || !password) {
            message.textContent = 'Todos los campos son obligatorios.';
            message.style.color = 'red';
            return;
        }

        if (password.length < 6) {
            message.textContent = 'La contraseña debe tener al menos 6 caracteres.';
            message.style.color = 'red';
            return;
        }

        message.textContent = 'Validación correcta. La autenticación no está disponible.';
        message.style.color = 'green';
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
