<?php
require_once __DIR__ . '/../config/config.php';

class Usuario {

    private $db;
    private $tableName = 'usuarios_sistema';

    public function __construct() {
        $this->db = getDBConnection();
    }

    public function login(string $email, string $password): array|bool {
        try {
            
            $sql = "SELECT * FROM " . $this->tableName . " WHERE correo = :correo";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':correo', $email);
            $stmt->execute();

            $usuario = $stmt->fetch();

            if ($usuario) {


                if (md5($password) === $usuario['password']) {
                    unset($usuario['password']);
                    return $usuario;
                }

            }

            return false;

        } catch (\PDOException $e) {
            error_log("Error en el login: " . $e->getMessage());
            return false;
        }
    }
}
