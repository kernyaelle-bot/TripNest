
<?php
ini_set('display_errors', 0);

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

$nombre = trim($_POST['nombre'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (
    $nombre === '' ||
    strlen($nombre) > 100 ||
    strlen($email) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8 ||
    strlen($password) > 72
) {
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

    $usuario = new Usuario($conexion);

    if ($usuario->existeEmail($email)) {
        http_response_code(409);

        echo json_encode([
            'success' => false,
            'mensaje' => 'El correo ya esta registrado.'
        ]);
        exit;
    }

    $usuario->registrar($nombre, $email, $password);

    http_response_code(201);

    echo json_encode([
        'success' => true,
        'mensaje' => 'Cuenta creada correctamente.'
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'mensaje' => 'No se ha podido crear la cuenta.'
    ]);
}
