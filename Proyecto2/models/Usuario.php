
<?php

class Usuario {

    private $conexion;

    public function __construct($conexion) {
        $this->conexion = $conexion;
    }

    public function existeEmail($email) {

        $sql = "SELECT id_usuario FROM usuarios
                WHERE email = :email";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch() !== false;
    }

    public function registrar($nombre, $email, $password) {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
                (nombre, email, contrasena_hash)
                VALUES (:nombre, :email, :password)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'password' => $hash
        ]);
    }

    public function login($email, $password) {

        $sql = "SELECT * FROM usuarios
                WHERE email = :email";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute(['email' => $email]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify(
            $password, $usuario['contrasena_hash']
        )) {
            return $usuario;
        }

        return false;
    }
}
