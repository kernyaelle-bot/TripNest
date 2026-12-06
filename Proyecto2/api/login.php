
<?php

ini_set('display_errors', 0);

session_set_cookie_params([
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Metodo no permitido.'
    ]);

    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($email) || !is_string($password)) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Datos incorrectos.'
    ]);

    exit;
}

$email = strtolower(trim($email));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || $password === ''
    || strlen($password) > 72) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Revisa los datos introducidos.'
    ]);

    exit;
}

try {

    $database = new Database();
    $conexion = $database->connect();

    $modelo = new Usuario($conexion);
    $usuario = $modelo->login($email, $password);

    if ($usuario) {

        session_regenerate_id(true);

        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];

        echo json_encode([
            'success' => true,
            'mensaje' => 'Sesion iniciada correctamente.'
        ]);

    } else {

        http_response_code(401);

        echo json_encode([
            'success' => false,
            'mensaje' => 'Correo o contraseña incorrectos.'
        ]);
    }

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'mensaje' => 'Error al iniciar sesion.'
    ]);
}
