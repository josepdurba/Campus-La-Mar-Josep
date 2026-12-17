<?php

require_once __DIR__ . '/../repositories/CursoRepository.php';

class CursoController
{
    public function obtenerCursosDisponibles()
    {
        try {
            $cursoRepository = new CursoRepository();

            return [
                'http_code' => 200,
                'status' => 'success',
                'data' => $cursoRepository->obtenerCursosDisponibles()
            ];
        } catch (Throwable $error) {
            error_log($error->getMessage());

            return [
                'http_code' => 500,
                'status' => 'error',
                'message' => 'No se han podido obtener los cursos'
            ];
        }
    }
}
