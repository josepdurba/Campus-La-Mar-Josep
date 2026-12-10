<?php

header('Content-Type: application/json; charset=utf-8');

$accion = $_GET['accion'] ?? '';

switch ($accion) {
    case 'estado':
        http_response_code(200);

        echo json_encode([
            'status' => 'success',
            'message' => 'API de Campus La Mar funcionando'
        ]);
        break;

    default:
        http_response_code(404);

        echo json_encode([
            'status' => 'error',
            'message' => 'Accion no encontrada'
        ]);
        break;
}
