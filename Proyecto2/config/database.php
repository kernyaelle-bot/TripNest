
<?php

class Database {

    private $host = "TU_SERVIDOR_MYSQL";
    private $dbname = "TU_BASE_DE_DATOS";
    private $username = "TU_USUARIO_MYSQL";
    private $password = "TU_CONTRASENA_MYSQL";

    public function connect() {

        $pdo = new PDO(
            "mysql:host=" . $this->host .
            ";dbname=" . $this->dbname .
            ";charset=utf8mb4",
            $this->username,
            $this->password
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_EMULATE_PREPARES,
            false
        );

        return $pdo;
    }
}
