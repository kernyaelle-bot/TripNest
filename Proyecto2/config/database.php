
<?php

class Database {

    private $host = "sql108.infinityfree.com";
    private $dbname = "if0_43033839_tripnest";
    private $username = "if0_43033839";
    private $password = "Ulli1oona";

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
