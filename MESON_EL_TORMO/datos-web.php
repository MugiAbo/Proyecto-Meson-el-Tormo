<?php
require_once 'conexion.php';

$datos_web = array(
    'nombre_restaurante' => 'Mesón El Tormo',
    'telefono' => '969225206',
    'telefono_mostrar' => '969 225 206',
    'instagram' => '@mesoneltormo',
    'direccion' => 'Avda. Reyes Católicos, 20',
    'ciudad' => '16003 Cuenca',
    'titulo_portada' => '42 años haciendo historia',
    'texto_inicio' => 'Carta, reservas y toda la información del restaurante en un mismo sitio.',
    'texto_historia' => 'Mesón El Tormo es un restaurante de cocina tradicional en Cuenca.',
    'aforo_maximo' => 20
);

$horarios_restaurante = array();

$sql_datos = "SELECT * FROM informacion_web WHERE id_info = 1 LIMIT 1";
$resultado_datos = $conexion->query($sql_datos);

if ($resultado_datos && $resultado_datos->num_rows > 0) {
    $fila_datos = $resultado_datos->fetch_assoc();
    $datos_web['nombre_restaurante'] = $fila_datos['nombre_restaurante'];
    $datos_web['telefono'] = $fila_datos['telefono'];
    $datos_web['telefono_mostrar'] = $fila_datos['telefono_mostrar'];
    $datos_web['instagram'] = $fila_datos['instagram'];
    $datos_web['direccion'] = $fila_datos['direccion'];
    $datos_web['ciudad'] = $fila_datos['ciudad'];
    $datos_web['titulo_portada'] = $fila_datos['titulo_portada'];
    $datos_web['texto_inicio'] = $fila_datos['texto_inicio'];
    $datos_web['texto_historia'] = $fila_datos['texto_historia'];
    $datos_web['aforo_maximo'] = $fila_datos['aforo_maximo'];
}

$horarios_restaurante = obtenerHorariosRestaurante($conexion);
