<?php

require_once __DIR__ . '/../config/Database.php';

class UsuarioRepository
{
    private $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    public function buscarPorEmail($email)
    {
        $sql = "
            SELECT
                id,
                nombre,
                apellidos,
                email,
                password_hash,
                estado
            FROM usuarios
            WHERE email = :email
            LIMIT 1
        ";

        $statement = $this->connection->prepare($sql);
        $statement->execute([
            'email' => $email
        ]);

        return $statement->fetch();
    }

    public function obtenerRoles($usuarioId)
    {
        $sql = "
            SELECT r.nombre
            FROM roles r
            INNER JOIN usuario_rol ur ON ur.rol_id = r.id
            WHERE ur.usuario_id = :usuario_id
            ORDER BY r.nombre ASC
        ";

        $statement = $this->connection->prepare($sql);
        $statement->execute([
            'usuario_id' => $usuarioId
        ]);

        return array_column($statement->fetchAll(), 'nombre');
    }
}
