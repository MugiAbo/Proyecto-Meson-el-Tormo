<?php
require_once 'conexion.php';
require_once 'funciones.php';

// Este archivo solo se usa para comprobar desde JavaScript si el correo ya existe.
header('Content-Type: application/json; charset=utf-8');

$respuesta = array(
    'ok' => false,
    'disponible' => false,
    'mensaje' => 'No se ha podido comprobar el correo.'
);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = limpiarDato($_POST['email']);

    if ($email == '') {
        $respuesta['mensaje'] = 'Escribe un correo.';
    } else {
        $sql = "SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $respuesta['ok'] = true;

        if ($resultado->num_rows > 0) {
            $respuesta['disponible'] = false;
            $respuesta['mensaje'] = 'Ese correo ya está registrado.';
        } else {
            $respuesta['disponible'] = true;
            $respuesta['mensaje'] = 'Correo disponible.';
        }

        $stmt->close();
    }
}

echo json_encode($respuesta);
