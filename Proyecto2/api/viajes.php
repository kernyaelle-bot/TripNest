
<?php

ini_set('display_errors', 0);

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Viaje.php';

function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

function fechaValida($fecha) {

    $d = DateTime::createFromFormat('!Y-m-d', $fecha);

    return $d && $d->format('Y-m-d') === $fecha
        && $d->format('Y') >= 1000;
}

if (!isset($_SESSION['id_usuario'])) {

    responder(401, [
        'success' => false,
        'mensaje' => 'Debes iniciar sesión.'
    ]);
}

$id_usuario = $_SESSION['id_usuario'];

try {

    $database = new Database();
    $conexion = $database->connect();
    $viaje = new Viaje($conexion);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        responder(200, [
            'success' => true,
            'viajes' => $viaje->listar($id_usuario)
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        responder(405, [
            'success' => false,
            'mensaje' => 'Método no permitido.'
        ]);
    }

    $token = $_POST['csrf'] ?? '';

    if (!is_string($token)
        || empty($_SESSION['csrf'])
        || !hash_equals($_SESSION['csrf'], $token)) {

        responder(403, [
            'success' => false,
            'mensaje' => 'Solicitud no autorizada.'
        ]);
    }

    $accion = $_POST['accion'] ?? 'crear';

    if (!in_array($accion, ['crear', 'editar', 'eliminar'], true)) {

        responder(400, [
            'success' => false,
            'mensaje' => 'Acción incorrecta.'
        ]);
    }

    $id_viaje = filter_var(
        $_POST['id_viaje'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($accion !== 'crear' && (!$id_viaje || $id_viaje < 1)) {

        responder(400, [
            'success' => false,
            'mensaje' => 'Identificador incorrecto.'
        ]);
    }

    if ($accion === 'eliminar') {

        if (!$viaje->eliminar($id_viaje, $id_usuario)) {

            responder(404, [
                'success' => false,
                'mensaje' => 'Viaje no encontrado.'
            ]);
        }

        responder(200, [
            'success' => true,
            'mensaje' => 'Viaje eliminado correctamente.'
        ]);
    }

    $campos = ['titulo', 'ciudad', 'pais', 'inicio', 'fin'];

    foreach ($campos as $campo) {

        if (!isset($_POST[$campo])
            || !is_string($_POST[$campo])) {

            responder(400, [
                'success' => false,
                'mensaje' => 'Datos incorrectos.'
            ]);
        }
    }

    $titulo = trim($_POST['titulo']);
    $ciudad = trim($_POST['ciudad']);
    $pais = trim($_POST['pais']);
    $inicio = $_POST['inicio'];
    $fin = $_POST['fin'];

    if ($titulo === '' || strlen($titulo) > 150
        || $ciudad === '' || strlen($ciudad) > 100
        || $pais === '' || strlen($pais) > 100
        || !fechaValida($inicio)
        || !fechaValida($fin)) {

        responder(400, [
            'success' => false,
            'mensaje' => 'Revisa todos los campos.'
        ]);
    }

    if ($fin < $inicio) {

        responder(400, [
            'success' => false,
            'mensaje' => 'La fecha de fin no puede ser anterior a la de inicio.'
        ]);
    }

    if ($accion === 'editar') {

        $resultado = $viaje->editar(
            $id_viaje,
            $id_usuario,
            $titulo,
            $ciudad,
            $pais,
            $inicio,
            $fin
        );

        if (!$resultado) {

            responder(404, [
                'success' => false,
                'mensaje' => 'Viaje no encontrado.'
            ]);
        }

        responder(200, [
            'success' => true,
            'mensaje' => 'Viaje actualizado correctamente.'
        ]);
    }

    $viaje->crear(
        $id_usuario,
        $titulo,
        $ciudad,
        $pais,
        $inicio,
        $fin
    );

    responder(201, [
        'success' => true,
        'mensaje' => 'Viaje creado correctamente.'
    ]);

} catch (DomainException $e) {

    responder(400, [
        'success' => false,
        'mensaje' => $e->getMessage()
    ]);

} catch (Throwable $e) {

    responder(500, [
        'success' => false,
        'mensaje' => 'No se ha podido realizar la operación.'
    ]);
}
