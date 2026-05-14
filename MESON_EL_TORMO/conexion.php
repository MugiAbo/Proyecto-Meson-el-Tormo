<?php
// Datos de conexión de la base de datos.
// Si en XAMPP cambia algo, solo tengo que tocar este archivo.
$servidor = 'localhost';
$usuario_bd = 'root';
$password_bd = '';
$nombre_bd = 'meson_el_tormo';

$conexion = new mysqli($servidor, $usuario_bd, $password_bd, $nombre_bd);

if ($conexion->connect_error) {
    die('Error de conexión con la base de datos: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');
