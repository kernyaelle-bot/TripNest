
<?php

ini_set('display_errors', 0);

session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Actividad.php';

function responder($codigo, $datos) {

    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

if (!isset($_SESSION['id_usuario'])) {

    responder(401, [
        'success' => false,
        'mensaje' => 'Debes iniciar sesión.'
    ]);
}

$id_usuario = $_SESSION['id_usuario'];
$metodo = $_SERVER['REQUEST_METHOD'];

if (!in_array($metodo, ['GET', 'POST'], true)) {

    responder(405, [
        'success' => false,
        'mensaje' => 'Método no permitido.'
    ]);
}

$id_viaje = filter_var(
    $metodo === 'GET'
        ? ($_GET['id_viaje'] ?? '')
        : ($_POST['id_viaje'] ?? ''),
    FILTER_VALIDATE_INT
);

if (!$id_viaje || $id_viaje < 1) {

    responder(400, [
        'success' => false,
        'mensaje' => 'Viaje incorrecto.'
    ]);
}

try {

    $database = new Database();
    $conexion = $database->connect();
    $actividad = new Actividad($conexion);

    $viaje = $actividad->obtenerViaje(
        $id_viaje, $id_usuario
    );

    if (!$viaje) {

        responder(404, [
            'success' => false,
            'mensaje' => 'Viaje no encontrado.'
        ]);
    }

    if ($metodo === 'GET') {

        responder(200, [
            'success' => true,
            'viaje' => $viaje,
            'actividades' => $actividad->listar(
                $id_viaje, $id_usuario
            )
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

    $id_actividad = filter_var(
        $_POST['id_actividad'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($accion !== 'crear'
        && (!$id_actividad || $id_actividad < 1)) {

        responder(400, [
            'success' => false,
            'mensaje' => 'Actividad incorrecta.'
        ]);
    }

    if ($accion === 'eliminar') {

        if (!$actividad->eliminar(
            $id_actividad, $id_viaje, $id_usuario
        )) {

            responder(404, [
                'success' => false,
                'mensaje' => 'Actividad no encontrada.'
            ]);
        }

        responder(200, [
            'success' => true,
            'mensaje' => 'Actividad eliminada correctamente.'
        ]);
    }

    $campos = ['nombre', 'fecha', 'hora', 'lugar', 'notas'];

    foreach ($campos as $campo) {

        if (!isset($_POST[$campo])
            || !is_string($_POST[$campo])) {

            responder(400, [
                'success' => false,
                'mensaje' => 'Datos incorrectos.'
            ]);
        }
    }

    $nombre = trim($_POST['nombre']);
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $lugar = trim($_POST['lugar']);
    $notas = trim($_POST['notas']);

    $fechaComprobada = DateTime::createFromFormat(
        '!Y-m-d', $fecha
    );

    if ($nombre === ''
        || strlen($nombre) > 150
        || strlen($lugar) > 150
        || strlen($notas) > 2000
        || !$fechaComprobada
        || $fechaComprobada->format('Y-m-d') !== $fecha
        || ($hora !== '' && !preg_match(
            '/^([01][0-9]|2[0-3]):[0-5][0-9]$/D', $hora
        ))) {

        responder(400, [
            'success' => false,
            'mensaje' => 'Revisa los datos de la actividad.'
        ]);
    }

    if ($hora === '') {
        $hora = null;
    }

    $actividad->guardar(
        $accion,
        $id_actividad,
        $id_viaje,
        $id_usuario,
        $nombre,
        $fecha,
        $hora,
        $lugar,
        $notas
    );

    responder($accion === 'crear' ? 201 : 200, [
        'success' => true,
        'mensaje' => $accion === 'crear'
            ? 'Actividad creada correctamente.'
            : 'Actividad actualizada correctamente.'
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
