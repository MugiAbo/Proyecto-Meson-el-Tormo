<?php
session_start();

// Función simple para limpiar espacios sobrantes de los formularios.
function limpiarDato($dato)
{
    return trim($dato);
}

// Redirección básica para no repetir header() en todos los archivos.
function redirigir($ruta)
{
    header('Location: ' . $ruta);
    exit();
}

function obtenerDiasSemana()
{
    return array(
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    );
}

// Devuelvo todos los horarios guardados en la base de datos, uno por cada día.
function obtenerHorariosRestaurante($conexion)
{
    $horarios = array();
    $sql = "SELECT * FROM horarios_restaurante ORDER BY dia_semana ASC";
    $resultado = $conexion->query($sql);

    if ($resultado) {
        while ($fila = $resultado->fetch_assoc()) {
            $horarios[] = $fila;
        }
    }

    return $horarios;
}

// Esta función me sirve para pintar cada fila del horario de una forma clara.
function obtenerTextoHorarioFila($fila)
{
    if (!isset($fila['abierto']) || (int) $fila['abierto'] === 0) {
        return 'Cerrado';
    }

    $partes = array();

    if (!empty($fila['hora_inicio_manana']) && !empty($fila['hora_fin_manana'])) {
        $partes[] = substr($fila['hora_inicio_manana'], 0, 5) . ' - ' . substr($fila['hora_fin_manana'], 0, 5);
    }

    if (!empty($fila['hora_inicio_tarde']) && !empty($fila['hora_fin_tarde'])) {
        $partes[] = substr($fila['hora_inicio_tarde'], 0, 5) . ' - ' . substr($fila['hora_fin_tarde'], 0, 5);
    }

    if (count($partes) === 0) {
        return 'Cerrado';
    }

    return implode(' / ', $partes);
}

function obtenerHorarioDia($conexion, $fecha)
{
    $dia_semana = (int) date('N', strtotime($fecha));
    $sql = "SELECT * FROM horarios_restaurante WHERE dia_semana = ? LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('i', $dia_semana);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $fila = $resultado->fetch_assoc();
    $stmt->close();

    return $fila;
}

function horaDentroTramo($hora, $hora_inicio, $hora_fin)
{
    if (empty($hora_inicio) || empty($hora_fin)) {
        return false;
    }

    $hora = substr($hora, 0, 5);
    $hora_inicio = substr($hora_inicio, 0, 5);
    $hora_fin = substr($hora_fin, 0, 5);

    return ($hora >= $hora_inicio && $hora <= $hora_fin);
}

// Aquí compruebo si una fecha y hora son válidas según el horario guardado en la base de datos.
function obtenerMensajeErrorReserva($conexion, $fecha, $hora)
{
    $fecha_hoy = date('Y-m-d');
    $hora_hoy = date('H:i');

    if ($fecha == '' || $hora == '') {
        return 'Debes indicar la fecha y la hora de la reserva.';
    }

    if ($fecha < $fecha_hoy) {
        return 'No puedes hacer una reserva para un día que ya ha pasado.';
    }

    if ($fecha == $fecha_hoy && $hora < $hora_hoy) {
        return 'No puedes hacer una reserva para una hora que ya ha pasado.';
    }

    if ($hora > '23:00') {
        return 'No se pueden hacer reservas después de las 23:00.';
    }

    $horario_dia = obtenerHorarioDia($conexion, $fecha);

    if (!$horario_dia) {
        return 'No se ha encontrado el horario de ese día.';
    }

    if ((int) $horario_dia['abierto'] === 0) {
        return 'El restaurante está cerrado ese día.';
    }

    $dentro_manana = horaDentroTramo($hora, $horario_dia['hora_inicio_manana'], $horario_dia['hora_fin_manana']);
    $dentro_tarde = horaDentroTramo($hora, $horario_dia['hora_inicio_tarde'], $horario_dia['hora_fin_tarde']);

    if (!$dentro_manana && !$dentro_tarde) {
        return 'La hora elegida está fuera del horario de atención al público.';
    }

    return '';
}

// Para controlar el aforo, tomo el turno de comida o de cena según la hora elegida.
function obtenerTurnoReserva($horario_dia, $hora)
{
    if (horaDentroTramo($hora, $horario_dia['hora_inicio_manana'], $horario_dia['hora_fin_manana'])) {
        return 'comida';
    }

    if (horaDentroTramo($hora, $horario_dia['hora_inicio_tarde'], $horario_dia['hora_fin_tarde'])) {
        return 'cena';
    }

    return '';
}

function obtenerAforoMaximo($conexion)
{
    $aforo = 20;
    $resultado = $conexion->query("SELECT aforo_maximo FROM informacion_web WHERE id_info = 1 LIMIT 1");

    if ($resultado && $resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        $aforo = (int) $fila['aforo_maximo'];
    }

    if ($aforo <= 0) {
        $aforo = 20;
    }

    return $aforo;
}

// Sumo las personas reservadas en el mismo turno para no superar el aforo del restaurante.
function obtenerPersonasTurno($conexion, $fecha, $hora, $id_reserva_excluir)
{
    $horario_dia = obtenerHorarioDia($conexion, $fecha);

    if (!$horario_dia) {
        return 0;
    }

    $turno = obtenerTurnoReserva($horario_dia, $hora);

    if ($turno == 'comida') {
        $hora_inicio = $horario_dia['hora_inicio_manana'];
        $hora_fin = $horario_dia['hora_fin_manana'];
    } else if ($turno == 'cena') {
        $hora_inicio = $horario_dia['hora_inicio_tarde'];
        $hora_fin = $horario_dia['hora_fin_tarde'];
    } else {
        return 0;
    }

    $sql = "SELECT IFNULL(SUM(num_personas), 0) AS total
            FROM reservas
            WHERE fecha_reserva = ?
            AND hora_reserva >= ?
            AND hora_reserva <= ?";

    if ($id_reserva_excluir > 0) {
        $sql .= " AND id_reserva <> ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('sssi', $fecha, $hora_inicio, $hora_fin, $id_reserva_excluir);
    } else {
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('sss', $fecha, $hora_inicio, $hora_fin);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();
    $fila = $resultado->fetch_assoc();
    $stmt->close();

    return (int) $fila['total'];
}

function usuarioTieneReservaActiva($conexion, $id_usuario, $id_reserva_excluir)
{
    $sql = "SELECT id_reserva
            FROM reservas
            WHERE id_usuario = ?
            AND (fecha_reserva > CURDATE() OR (fecha_reserva = CURDATE() AND hora_reserva >= CURTIME()))";

    if ($id_reserva_excluir > 0) {
        $sql .= " AND id_reserva <> ?";
        $sql .= " LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('ii', $id_usuario, $id_reserva_excluir);
    } else {
        $sql .= " LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param('i', $id_usuario);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();
    $tiene = ($resultado->num_rows > 0);
    $stmt->close();

    return $tiene;
}

function convertirTextoPdf($texto)
{
    $texto = iconv('UTF-8', 'windows-1252//TRANSLIT', $texto);
    $texto = str_replace('\\', '\\\\', $texto);
    $texto = str_replace('(', '\\(', $texto);
    $texto = str_replace(')', '\\)', $texto);

    return $texto;
}

// Genero un PDF sencillo con la carta actual para que el administrador lo pueda descargar.
function generarPdfCarta($ruta, $titulo, $categorias)
{
    $lineas = array();
    $lineas[] = strtoupper($titulo);
    $lineas[] = 'Carta generada automáticamente desde la base de datos';
    $lineas[] = ' ';

    foreach ($categorias as $categoria) {
        $lineas[] = strtoupper($categoria['nombre']);
        foreach ($categoria['subcategorias'] as $subcategoria) {
            $lineas[] = '  ' . $subcategoria['nombre'];
            foreach ($subcategoria['items'] as $item) {
                $lineas[] = '    - ' . $item['nombre'] . ' .... ' . number_format($item['precio'], 2, ',', '.') . ' €';
            }
            $lineas[] = ' ';
        }
    }

    $paginas = array_chunk($lineas, 45);
    $objetos = array();
    $numero_objeto = 1;

    $catalogo = $numero_objeto++;
    $paginas_obj = $numero_objeto++;
    $fuente_obj = $numero_objeto++;

    $paginas_referencias = array();
    $contenidos_referencias = array();

    foreach ($paginas as $i => $lineas_pagina) {
        $pagina_obj = $numero_objeto++;
        $contenido_obj = $numero_objeto++;
        $paginas_referencias[] = $pagina_obj;
        $contenidos_referencias[] = $contenido_obj;

        $stream = "BT\n/F1 12 Tf\n14 TL\n40 800 Td\n";
        foreach ($lineas_pagina as $indice => $linea) {
            if ($indice === 0 && $i === 0) {
                $stream .= "/F1 16 Tf\n(" . convertirTextoPdf($linea) . ") Tj\n/F1 12 Tf\nT*\n";
            } else if (trim($linea) === '') {
                $stream .= "T*\n";
            } else {
                $stream .= "(" . convertirTextoPdf($linea) . ") Tj\nT*\n";
            }
        }
        $stream .= "ET";

        $objetos[$contenido_obj] = "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
        $objetos[$pagina_obj] = "<< /Type /Page /Parent " . $paginas_obj . " 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 " . $fuente_obj . " 0 R >> >> /Contents " . $contenido_obj . " 0 R >>";
    }

    $kids = '';
    foreach ($paginas_referencias as $pagina_obj) {
        $kids .= $pagina_obj . " 0 R ";
    }

    $objetos[$catalogo] = "<< /Type /Catalog /Pages " . $paginas_obj . " 0 R >>";
    $objetos[$paginas_obj] = "<< /Type /Pages /Count " . count($paginas_referencias) . " /Kids [" . trim($kids) . "] >>";
    $objetos[$fuente_obj] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";

    ksort($objetos);

    $pdf = "%PDF-1.4\n";
    $offsets = array();

    foreach ($objetos as $numero => $contenido) {
        $offsets[$numero] = strlen($pdf);
        $pdf .= $numero . " 0 obj\n" . $contenido . "\nendobj\n";
    }

    $inicio_xref = strlen($pdf);
    $pdf .= "xref\n0 " . ($numero_objeto) . "\n";
    $pdf .= "0000000000 65535 f \n";

    for ($i = 1; $i < $numero_objeto; $i++) {
        $offset = isset($offsets[$i]) ? $offsets[$i] : 0;
        $pdf .= sprintf('%010d 00000 n ', $offset) . "\n";
    }

    $pdf .= "trailer\n<< /Size " . ($numero_objeto) . " /Root " . $catalogo . " 0 R >>\n";
    $pdf .= "startxref\n" . $inicio_xref . "\n%%EOF";

    file_put_contents($ruta, $pdf);
}


// Con esto saco toda la carta agrupada por categorías y subcategorías.
function obtenerCartaCompleta($conexion)
{
    $categorias = array();
    $sql_categorias = "SELECT * FROM categorias_carta WHERE activa = 1 ORDER BY orden_categoria ASC, nombre ASC";
    $resultado_categorias = $conexion->query($sql_categorias);

    if ($resultado_categorias) {
        while ($categoria = $resultado_categorias->fetch_assoc()) {
            $categoria['subcategorias'] = array();

            $sql_subcategorias = "SELECT * FROM subcategorias_carta WHERE id_categoria = ? AND activa = 1 ORDER BY orden_subcategoria ASC, nombre ASC";
            $stmt_subcategorias = $conexion->prepare($sql_subcategorias);
            $stmt_subcategorias->bind_param('i', $categoria['id_categoria']);
            $stmt_subcategorias->execute();
            $resultado_subcategorias = $stmt_subcategorias->get_result();

            while ($subcategoria = $resultado_subcategorias->fetch_assoc()) {
                $subcategoria['items'] = array();

                $sql_items = "SELECT i.*, IFNULL(AVG(v.puntuacion), 0) AS media_valoracion, COUNT(v.id_valoracion) AS total_valoraciones
                              FROM items_carta i
                              LEFT JOIN valoraciones_item v ON i.id_item = v.id_item
                              WHERE i.id_subcategoria = ? AND i.disponible = 1
                              GROUP BY i.id_item
                              ORDER BY i.orden_item ASC, i.nombre ASC";
                $stmt_items = $conexion->prepare($sql_items);
                $stmt_items->bind_param('i', $subcategoria['id_subcategoria']);
                $stmt_items->execute();
                $resultado_items = $stmt_items->get_result();

                while ($item = $resultado_items->fetch_assoc()) {
                    $subcategoria['items'][] = $item;
                }

                $stmt_items->close();
                $categoria['subcategorias'][] = $subcategoria;
            }

            $stmt_subcategorias->close();
            $categorias[] = $categoria;
        }
    }

    return $categorias;
}

function pintarEstrellas($media)
{
    $media = (float) $media;
    $estrellas = '';
    $redondeo = (int) round($media);

    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $redondeo) {
            $estrellas .= '★';
        } else {
            $estrellas .= '☆';
        }
    }

    return $estrellas;
}
