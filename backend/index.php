<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/controllers/EstadoController.php';

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'estado':
        $controlador = new EstadoController();

        http_response_code(200);

        echo json_encode($controlador->obtenerEstado());
        break;

    default:
        http_response_code(404);

        echo json_encode([
            'status' => 'error',
            'message' => 'Accion no encontrada'
        ]);
        break;
}
