<?php

require_once __DIR__ . '/../config/Database.php';

class CursoRepository
{
    private $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    public function obtenerCursosDisponibles()
    {
        $sql = "
            SELECT
                id,
                codigo,
                nombre,
                descripcion,
                duracion_horas,
                modalidad,
                fecha_inicio,
                fecha_fin,
                plazas_maximas,
                edad_minima,
                asignatura,
                idioma
            FROM cursos
            WHERE estado = :estado
            ORDER BY fecha_inicio ASC, nombre ASC
        ";

        $statement = $this->connection->prepare($sql);
        $statement->execute([
            'estado' => 'abierto'
        ]);

        return $statement->fetchAll();
    }
}
