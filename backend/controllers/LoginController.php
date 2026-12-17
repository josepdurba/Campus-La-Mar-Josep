<?php

require_once __DIR__ . '/../repositories/UsuarioRepository.php';
require_once __DIR__ . '/../config/Session.php';

class LoginController
{
    public function iniciarSesion($email, $password)
    {
        if (!$this->conexionSegura()) {
            return [
                'http_code' => 426,
                'status' => 'error',
                'message' => 'Por seguridad, el inicio de sesión requiere una conexión HTTPS.'
            ];
        }

        if (!is_string($email) || !is_string($password)) {
            return [
                'http_code' => 400,
                'status' => 'error',
                'message' => 'Introduce un correo electrónico y una contraseña válidos.'
            ];
        }

        $email = trim($email);

        if (
            $email === '' ||
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === '' ||
            strlen($password) > 4096
        ) {
            return [
                'http_code' => 400,
                'status' => 'error',
                'message' => 'Introduce un correo electrónico y una contraseña válidos.'
            ];
        }

        try {
            $usuarioRepository = new UsuarioRepository();
            $usuario = $usuarioRepository->buscarPorEmail($email);

            if (
                !$usuario ||
                !password_verify($password, $usuario['password_hash']) ||
                $usuario['estado'] !== 'activo'
            ) {
                return [
                    'http_code' => 401,
                    'status' => 'error',
                    'message' => 'No se ha podido iniciar sesión. Comprueba tus credenciales o contacta con Secretaría.'
                ];
            }

            $roles = $usuarioRepository->obtenerRoles($usuario['id']);

            Session::start();
            session_regenerate_id(true);

            $_SESSION['usuario'] = [
                'id' => (int) $usuario['id'],
                'nombre' => $usuario['nombre'],
                'apellidos' => $usuario['apellidos'],
                'email' => $usuario['email'],
                'roles' => $roles
            ];

            return [
                'http_code' => 200,
                'status' => 'success',
                'message' => 'Inicio de sesión correcto.',
                'data' => [
                    'nombre' => $usuario['nombre'],
                    'apellidos' => $usuario['apellidos'],
                    'roles' => $roles
                ]
            ];
        } catch (Throwable $error) {
            error_log($error->getMessage());

            return [
                'http_code' => 500,
                'status' => 'error',
                'message' => 'No se ha podido iniciar sesión.'
            ];
        }
    }

    private function conexionSegura()
    {
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $ipLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

        return $https || $ipLocal;
    }
}
