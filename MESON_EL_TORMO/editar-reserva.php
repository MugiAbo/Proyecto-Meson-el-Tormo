<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['mensaje'] = 'Debes iniciar sesión para modificar una reserva.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('login.php');
}

if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin') {
    redirigir('admin.php');
}

$id_usuario = (int) $_SESSION['usuario_id'];
$id_reserva = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$error = '';
$aforo_maximo = obtenerAforoMaximo($conexion);

if ($id_reserva <= 0) {
    $_SESSION['mensaje'] = 'La reserva indicada no es válida.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('reservas.php');
}

$sql = "SELECT * FROM reservas WHERE id_reserva = ? AND id_usuario = ? LIMIT 1";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('ii', $id_reserva, $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$reserva = $resultado->fetch_assoc();
$stmt->close();

if (!$reserva) {
    $_SESSION['mensaje'] = 'La reserva no existe o no pertenece a este usuario.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('reservas.php');
}

$fecha = $reserva['fecha_reserva'];
$hora = substr($reserva['hora_reserva'], 0, 5);
$personas = $reserva['num_personas'];
$telefono = $reserva['telefono'];
$comentarios = $reserva['observaciones'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = isset($_POST['fecha']) ? limpiarDato($_POST['fecha']) : '';
    $hora = isset($_POST['hora']) ? limpiarDato($_POST['hora']) : '';
    $personas = isset($_POST['personas']) ? (int) $_POST['personas'] : 0;
    $telefono = isset($_POST['telefono']) ? limpiarDato($_POST['telefono']) : '';
    $comentarios = isset($_POST['comentarios']) ? limpiarDato($_POST['comentarios']) : '';

    if ($fecha == '' || $hora == '' || $personas <= 0 || $telefono == '') {
        $error = 'Debes rellenar todos los campos obligatorios.';
    } else {
        if (usuarioTieneReservaActiva($conexion, $id_usuario, $id_reserva)) {
            $error = 'No puedes dejar dos reservas activas al mismo tiempo.';
        } else {
            $error = obtenerMensajeErrorReserva($conexion, $fecha, $hora);
        }

        if ($error == '') {
            $personas_ocupadas = obtenerPersonasTurno($conexion, $fecha, $hora, $id_reserva);
            if (($personas_ocupadas + $personas) > $aforo_maximo) {
                $error = 'No se puede guardar el cambio porque se supera el aforo del restaurante en ese turno.';
            }
        }

        if ($error == '') {
            $sql_update = "UPDATE reservas
                           SET fecha_reserva = ?, hora_reserva = ?, num_personas = ?, telefono = ?, observaciones = ?
                           WHERE id_reserva = ? AND id_usuario = ?";
            $stmt_update = $conexion->prepare($sql_update);
            $stmt_update->bind_param('ssissii', $fecha, $hora, $personas, $telefono, $comentarios, $id_reserva, $id_usuario);

            if ($stmt_update->execute()) {
                $stmt_update->close();
                $_SESSION['mensaje'] = 'La reserva se ha modificado correctamente.';
                $_SESSION['tipo_mensaje'] = 'ok';
                redirigir('reservas.php');
            } else {
                $error = 'No se ha podido modificar la reserva.';
                $stmt_update->close();
            }
        }
    }
}

$pagina_actual = 'reservas';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modificar reserva · <?php echo $datos_web['nombre_restaurante']; ?></title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/contacto.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/cliente.css">
</head>
<body>
  <?php include 'cabecera.php'; ?>

  <main id="contenido">
    <section class="contacto">
      <div class="contenedor contenedor-reserva-formulario">
        <h1 class="titulo-pagina">MODIFICAR RESERVA</h1>

        <div class="bloque anim-contacto bloque-reserva-formulario">
          <p class="login-intro">Aquí cargo la reserva del cliente y dejo cambiar sus datos si sigue siendo válida.</p>

          <?php if ($error != '') { ?>
            <div class="mensaje-formulario mensaje-formulario--error">
              <?php echo $error; ?>
            </div>
          <?php } ?>

          <form id="form-reserva" class="formulario-contacto" action="editar-reserva.php?id=<?php echo $id_reserva; ?>" method="post">
            <div class="campo-doble">
              <div>
                <label for="fecha-reserva">Fecha</label>
                <input id="fecha-reserva" name="fecha" type="date" value="<?php echo $fecha; ?>" required>
              </div>
              <div>
                <label for="hora-reserva">Hora</label>
                <input id="hora-reserva" name="hora" type="time" value="<?php echo $hora; ?>" required>
              </div>
            </div>

            <div class="campo-doble">
              <div>
                <label for="personas-reserva">Número de personas</label>
                <select id="personas-reserva" name="personas" required>
                  <option value="">Selecciona</option>
                  <?php for ($i = 1; $i <= 8; $i++) { ?>
                    <option value="<?php echo $i; ?>" <?php if ($personas == $i) { echo 'selected'; } ?>><?php echo $i; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div>
                <label for="telefono-reserva">Teléfono</label>
                <input id="telefono-reserva" name="telefono" type="text" value="<?php echo $telefono; ?>" required>
                <p id="estado-telefono-reserva" class="ayuda-campo"></p>
              </div>
            </div>

            <div class="campo">
              <label for="comentarios-reserva">Observaciones</label>
              <textarea id="comentarios-reserva" name="comentarios" rows="4"><?php echo $comentarios; ?></textarea>
              <p id="contador-comentarios" class="ayuda-campo"></p>
            </div>

            <div class="acciones-reserva">
              <button class="boton" type="submit">Guardar cambios</button>
              <a class="boton boton--secundario" href="reservas.php">Volver</a>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
