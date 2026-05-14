<?php
require_once 'conexion.php';
require_once 'funciones.php';

// Este archivo devuelve un pequeño resumen para el panel de administración.
header('Content-Type: application/json; charset=utf-8');

$respuesta = array(
    'ok' => false,
    'mensaje' => 'Acceso no permitido.'
);

if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin') {
    $total_usuarios = 0;
    $total_reservas = 0;
    $reservas_hoy = 0;
    $fecha_hoy = date('Y-m-d');

    $consulta_usuarios = $conexion->query("SELECT COUNT(*) AS total FROM usuarios");
    if ($consulta_usuarios) {
        $fila = $consulta_usuarios->fetch_assoc();
        $total_usuarios = (int) $fila['total'];
    }

    $consulta_reservas = $conexion->query("SELECT COUNT(*) AS total FROM reservas");
    if ($consulta_reservas) {
        $fila = $consulta_reservas->fetch_assoc();
        $total_reservas = (int) $fila['total'];
    }

    $sql_hoy = "SELECT COUNT(*) AS total FROM reservas WHERE fecha_reserva = ?";
    $stmt = $conexion->prepare($sql_hoy);
    $stmt->bind_param('s', $fecha_hoy);
    $stmt->execute();
    $resultado_hoy = $stmt->get_result();
    if ($resultado_hoy) {
        $fila = $resultado_hoy->fetch_assoc();
        $reservas_hoy = (int) $fila['total'];
    }
    $stmt->close();

    $respuesta = array(
        'ok' => true,
        'total_usuarios' => $total_usuarios,
        'total_reservas' => $total_reservas,
        'reservas_hoy' => $reservas_hoy,
        'fecha_hoy' => $fecha_hoy
    );
}

echo json_encode($respuesta);
