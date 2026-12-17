# Funcionamiento del inicio de sesión

## 1. Objetivo

El inicio de sesión permite que una persona con una cuenta activa acceda al sistema mediante su correo electrónico y contraseña. La autenticación se realiza en el servidor PHP; JavaScript solo envía los datos y presenta el resultado.

El navegador nunca decide si una cuenta es válida ni qué permisos tiene. Esa decisión corresponde al backend.

## 2. Archivos que intervienen

- `frontend/login.php`: formulario de acceso.
- `frontend/js/script.js`: valida los campos básicos, envía la petición y muestra el resultado.
- `frontend/api.php`: puente público que deriva la petición al backend privado.
- `backend/index.php`: recibe la acción `login`, comprueba el método HTTP y dirige la petición al controlador.
- `backend/controllers/LoginController.php`: valida los datos, comprueba la cuenta y crea la sesión.
- `backend/repositories/UsuarioRepository.php`: consulta los datos de usuario y sus roles en MySQL.
- `backend/config/Database.php`: proporciona la conexión PDO.
- `backend/config/Session.php`: configura e inicia la sesión PHP.

## 3. Recorrido de una petición

1. La persona abre `login.php` e introduce correo y contraseña.
2. El navegador comprueba que el correo tenga un formato válido y que la contraseña no esté vacía.
3. JavaScript envía una petición `POST` a `/api.php?accion=login`, con los datos en formato JSON.
4. Apache recibe la petición mediante el puente público `frontend/api.php`, que carga el punto de entrada privado del backend.
5. `backend/index.php` comprueba que el método sea POST. Si se utiliza otro método, responde con HTTP 405 y la cabecera `Allow: POST`.
6. El JSON se decodifica y se entrega a `LoginController`.
7. El controlador comprueba que la petición se realice mediante HTTPS. Se permite también el acceso desde loopback (127.0.0.1 o ::1) para pruebas locales desde el propio servidor.
8. Se validan el formato y la longitud del correo, y que la contraseña esté presente.
9. `UsuarioRepository` busca el usuario por correo mediante una consulta preparada PDO.
10. El controlador comprueba la contraseña con `password_verify()` y exige que el estado de la cuenta sea `activo`.
11. Si las credenciales son correctas, se consultan los roles asociados en `roles` y `usuario_rol`.
12. Se inicia la sesión, se regenera el identificador de sesión y se guardan en `$_SESSION` el identificador, nombre, apellidos, correo y roles del usuario.
13. El backend devuelve una respuesta JSON. JavaScript muestra el resultado en el formulario.

## 4. Contraseñas

La base de datos almacena el resultado de una función de hash, no la contraseña original. Para iniciar sesión se utiliza `password_verify($password, $usuario['password_hash'])`.

No se debe comparar la contraseña directamente con el campo `password_hash`, ni guardar contraseñas en texto plano.

Los valores actuales de las cuentas de prueba, como `hash_prueba_1`, son marcadores ficticios y no hashes válidos generados por PHP. Por ello, esas cuentas no pueden superar `password_verify()` hasta que se establezcan contraseñas de prueba reales y se guarden sus hashes mediante un procedimiento controlado.

## 5. Estado de la cuenta

El controlador solo permite iniciar sesión si `usuarios.estado` tiene el valor `activo`.

Las cuentas con estado `pendiente` o `rechazado` no reciben una sesión. El mensaje de error se mantiene genérico para no revelar si un correo concreto existe o cuál es el estado de su cuenta.

## 6. Roles

Después de verificar la cuenta, el repositorio consulta los roles relacionados con el usuario mediante la tabla intermedia `usuario_rol`.

Los roles se guardan en la sesión como una lista de nombres. Esto prepara la información necesaria para implementar autorización por rol en futuras rutas, pero **guardar los roles no significa que ya existan permisos aplicados**. Cada operación privada deberá comprobarlos en el servidor antes de ejecutarse.

## 7. Sesiones y cookies

La clase `Session` configura PHP para:

- Utilizar únicamente cookies para transportar el identificador de sesión.
- Activar el modo estricto de sesiones.
- Marcar la cookie como `HttpOnly`, para impedir su lectura desde JavaScript.
- Utilizar `SameSite=Lax`.
- Marcar la cookie como `Secure` cuando la conexión es HTTPS.
- Regenerar el identificador después de autenticar correctamente al usuario, reduciendo el riesgo de fijación de sesión.

La sesión se almacena en el servidor. El navegador conserva únicamente la cookie que permite identificarla.

## 8. Respuestas HTTP

| Código | Significado |
|---|---|
| 200 | Inicio de sesión correcto y sesión creada. |
| 400 | JSON o datos de entrada no válidos. |
| 401 | No se ha podido autenticar al usuario. |
| 405 | Se ha utilizado un método distinto de POST. |
| 426 | Se requiere HTTPS para iniciar sesión desde una conexión externa. |
| 500 | Error interno del servidor; el detalle se registra en el log de PHP. |

## 9. Seguridad y límites actuales

- Las consultas SQL utilizan parámetros preparados.
- La contraseña se verifica con `password_verify()`.
- No se permite el acceso a cuentas que no estén activas.
- El identificador de sesión se regenera tras autenticar.
- La cookie utiliza `HttpOnly`, `SameSite=Lax` y `Secure` bajo HTTPS.
- El inicio de sesión externo se bloquea por HTTP. La URL pública conocida del proyecto utiliza actualmente HTTP, por lo que será necesario configurar HTTPS antes de utilizar credenciales desde el navegador.
- No se ha implementado todavía limitación de intentos, recuperación de contraseña, cierre de sesión, caducidad por inactividad, página privada ni autorización efectiva por rol.
- No se deben habilitar operaciones de administración de cursos hasta que las rutas comprueben los permisos en el servidor.

## 10. Pruebas pendientes

1. Comprobar la sintaxis PHP de los archivos nuevos y modificados en el servidor WEB.
2. Probar que GET sobre la acción `login` devuelve HTTP 405.
3. Probar desde el propio servidor que un correo inexistente o un hash de prueba inválido devuelve HTTP 401.
4. Probar que una cuenta pendiente no puede crear una sesión.
5. Configurar HTTPS y comprobar que la petición desde el navegador deja de recibir HTTP 426.
6. Establecer un hash real para una cuenta de prueba mediante un procedimiento seguro y verificar un inicio de sesión correcto.
7. Confirmar que la cookie de sesión se crea con los atributos esperados y que la sesión persiste entre peticiones.

**Estado actual:** autenticación básica implementada en el código de GitHub `main` y revisada estáticamente. Todavía no está desplegada ni probada en AWS. No se han modificado datos ni estructura de MySQL.
