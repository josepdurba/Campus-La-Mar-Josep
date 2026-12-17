<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/controllers/EstadoController.php';
require_once __DIR__ . '/controllers/CursoController.php';
require_once __DIR__ . '/controllers/LoginController.php';

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'estado':
        $controlador = new EstadoController();

        http_response_code(200);

        echo json_encode($controlador->obtenerEstado(), JSON_UNESCAPED_UNICODE);
        break;

    case 'cursos':
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            header('Allow: GET');

            echo json_encode([
                'status' => 'error',
                'message' => 'Metodo no permitido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        $controlador = new CursoController();

        $resultado = $controlador->obtenerCursosDisponibles();

        http_response_code($resultado['http_code']);

        unset($resultado['http_code']);

        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');

            echo json_encode([
                'status' => 'error',
                'message' => 'Metodo no permitido'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            http_response_code(400);

            echo json_encode([
                'status' => 'error',
                'message' => 'La solicitud no contiene datos válidos.'
            ], JSON_UNESCAPED_UNICODE);
            break;
        }

        $controlador = new LoginController();

        $resultado = $controlador->iniciarSesion(
            $datos['email'] ?? null,
            $datos['password'] ?? null
        );

        http_response_code($resultado['http_code']);

        unset($resultado['http_code']);

        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
        break;

    default:
        http_response_code(404);

        echo json_encode([
            'status' => 'error',
            'message' => 'Accion no encontrada'
        ], JSON_UNESCAPED_UNICODE);
        break;
}
