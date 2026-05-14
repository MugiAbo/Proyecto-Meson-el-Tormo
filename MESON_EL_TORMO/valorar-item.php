<?php
require_once 'conexion.php';
require_once 'funciones.php';

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 'cliente') {
    $_SESSION['mensaje'] = 'Debes iniciar sesión como cliente para poder votar un item de la carta.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_item']) && isset($_POST['puntuacion'])) {
    $id_item = (int) $_POST['id_item'];
    $puntuacion = (int) $_POST['puntuacion'];
    $id_usuario = (int) $_SESSION['usuario_id'];

    if ($id_item <= 0 || $puntuacion < 1 || $puntuacion > 5) {
        $_SESSION['mensaje'] = 'No se ha podido guardar la valoración.';
        $_SESSION['tipo_mensaje'] = 'error';
        redirigir('carta.php');
    }

    $sql_item = "SELECT c.slug
                 FROM items_carta i
                 INNER JOIN subcategorias_carta s ON i.id_subcategoria = s.id_subcategoria
                 INNER JOIN categorias_carta c ON s.id_categoria = c.id_categoria
                 WHERE i.id_item = ? LIMIT 1";
    $stmt_item = $conexion->prepare($sql_item);
    $stmt_item->bind_param('i', $id_item);
    $stmt_item->execute();
    $resultado_item = $stmt_item->get_result();
    $fila_item = $resultado_item->fetch_assoc();
    $stmt_item->close();

    if (!$fila_item) {
        $_SESSION['mensaje'] = 'El item seleccionado no existe.';
        $_SESSION['tipo_mensaje'] = 'error';
        redirigir('carta.php');
    }

    $sql_valoracion = "SELECT id_valoracion FROM valoraciones_item WHERE id_item = ? AND id_usuario = ? LIMIT 1";
    $stmt_valoracion = $conexion->prepare($sql_valoracion);
    $stmt_valoracion->bind_param('ii', $id_item, $id_usuario);
    $stmt_valoracion->execute();
    $resultado_valoracion = $stmt_valoracion->get_result();

    if ($resultado_valoracion->num_rows > 0) {
        $fila_valoracion = $resultado_valoracion->fetch_assoc();
        $id_valoracion = (int) $fila_valoracion['id_valoracion'];
        $stmt_valoracion->close();

        $sql_update = "UPDATE valoraciones_item SET puntuacion = ?, fecha_valoracion = NOW() WHERE id_valoracion = ?";
        $stmt_update = $conexion->prepare($sql_update);
        $stmt_update->bind_param('ii', $puntuacion, $id_valoracion);
        $stmt_update->execute();
        $stmt_update->close();
        $_SESSION['mensaje'] = 'Has actualizado tu valoración correctamente.';
        $_SESSION['tipo_mensaje'] = 'ok';
    } else {
        $stmt_valoracion->close();
        $sql_insert = "INSERT INTO valoraciones_item (id_item, id_usuario, puntuacion) VALUES (?, ?, ?)";
        $stmt_insert = $conexion->prepare($sql_insert);
        $stmt_insert->bind_param('iii', $id_item, $id_usuario, $puntuacion);
        $stmt_insert->execute();
        $stmt_insert->close();
        $_SESSION['mensaje'] = 'Tu valoración se ha guardado correctamente.';
        $_SESSION['tipo_mensaje'] = 'ok';
    }

    redirigir('carta.php#' . $fila_item['slug']);
}

redirigir('carta.php');
