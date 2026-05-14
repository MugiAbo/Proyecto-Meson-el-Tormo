<?php
require_once 'conexion.php';
require_once 'funciones.php';

header('Content-Type: application/json; charset=utf-8');

$respuesta = array(
    'ok' => false,
    'disponible' => false,
    'personas_ocupadas' => 0,
    'capacidad_maxima' => obtenerAforoMaximo($conexion),
    'mensaje' => 'No se ha podido comprobar la reserva.'
);

if (!isset($_SESSION['usuario_id'])) {
    $respuesta['mensaje'] = 'Debes iniciar sesión para comprobar la reserva.';
    echo json_encode($respuesta);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fecha']) && isset($_POST['hora']) && isset($_POST['personas'])) {
    $fecha = limpiarDato($_POST['fecha']);
    $hora = limpiarDato($_POST['hora']);
    $personas = (int) $_POST['personas'];
    $id_usuario = (int) $_SESSION['usuario_id'];

    if ($fecha == '' || $hora == '' || $personas <= 0) {
        $respuesta['mensaje'] = 'Faltan datos para comprobar la disponibilidad.';
    } else {
        if (usuarioTieneReservaActiva($conexion, $id_usuario, 0)) {
            $respuesta['mensaje'] = 'Ya tienes una reserva pendiente. No puedes hacer otra hasta que finalice la anterior.';
            echo json_encode($respuesta);
            exit();
        }

        $mensaje_error = obtenerMensajeErrorReserva($conexion, $fecha, $hora);

        if ($mensaje_error != '') {
            $respuesta['mensaje'] = $mensaje_error;
        } else {
            $ocupadas = obtenerPersonasTurno($conexion, $fecha, $hora, 0);
            $capacidad = obtenerAforoMaximo($conexion);
            $respuesta['ok'] = true;
            $respuesta['personas_ocupadas'] = $ocupadas;
            $respuesta['capacidad_maxima'] = $capacidad;

            if (($ocupadas + $personas) <= $capacidad) {
                $respuesta['disponible'] = true;
                $respuesta['mensaje'] = 'Hay sitio disponible para esa reserva.';
            } else {
                $respuesta['disponible'] = false;
                $respuesta['mensaje'] = 'No se puede admitir la reserva porque se supera el aforo del restaurante en ese turno.';
            }
        }
    }
}

echo json_encode($respuesta);
