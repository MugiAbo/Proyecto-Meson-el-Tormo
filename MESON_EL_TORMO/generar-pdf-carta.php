<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 'admin') {
    $_SESSION['mensaje'] = 'Solo el administrador puede generar el PDF de la carta.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('login.php');
}

$categorias_carta = obtenerCartaCompleta($conexion);
$ruta_pdf = 'documentos/carta-generada.pdf';

generarPdfCarta($ruta_pdf, $datos_web['nombre_restaurante'], $categorias_carta);

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="carta-meson-el-tormo.pdf"');
readfile($ruta_pdf);
exit();
