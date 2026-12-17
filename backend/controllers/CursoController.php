<?php

require_once __DIR__ . '/../repositories/CursoRepository.php';

class CursoController
{
    private $cursoRepository;

    public function __construct()
    {
        $this->cursoRepository = new CursoRepository();
    }

    public function obtenerCursosDisponibles()
    {
        try {
            return [
                'http_code' => 200,
                'status' => 'success',
                'data' => $this->cursoRepository->obtenerCursosDisponibles()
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
