<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

if (!isset($_SESSION['usuario_id'])) {
    $_SESSION['mensaje'] = 'Debes iniciar sesión para hacer una reserva.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('login.php');
}

if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin') {
    redirigir('admin.php');
}

$error = '';
$fecha = '';
$hora = '';
$personas = '';
$telefono = '';
$comentarios = '';
$id_usuario = (int) $_SESSION['usuario_id'];
$aforo_maximo = obtenerAforoMaximo($conexion);

if (usuarioTieneReservaActiva($conexion, $id_usuario, 0)) {
    $_SESSION['mensaje'] = 'Ya tienes una reserva pendiente. No puedes hacer otra hasta que finalice la anterior.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('reservas.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = isset($_POST['fecha']) ? limpiarDato($_POST['fecha']) : '';
    $hora = isset($_POST['hora']) ? limpiarDato($_POST['hora']) : '';
    $personas = isset($_POST['personas']) ? (int) $_POST['personas'] : 0;
    $telefono = isset($_POST['telefono']) ? limpiarDato($_POST['telefono']) : '';
    $comentarios = isset($_POST['comentarios']) ? limpiarDato($_POST['comentarios']) : '';

    if ($fecha == '' || $hora == '' || $personas <= 0 || $telefono == '') {
        $error = 'Debes rellenar todos los campos obligatorios.';
    } else {
        $error = obtenerMensajeErrorReserva($conexion, $fecha, $hora);

        if ($error == '') {
            $personas_ocupadas = obtenerPersonasTurno($conexion, $fecha, $hora, 0);

            if (($personas_ocupadas + $personas) > $aforo_maximo) {
                $error = 'No se puede admitir la reserva porque se supera el aforo del restaurante en ese turno.';
            }
        }

        if ($error == '') {
            $sql = "INSERT INTO reservas (id_usuario, fecha_reserva, hora_reserva, num_personas, telefono, observaciones)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('ississ', $id_usuario, $fecha, $hora, $personas, $telefono, $comentarios);

            if ($stmt->execute()) {
                $stmt->close();
                $_SESSION['mensaje'] = 'Reserva realizada correctamente.';
                $_SESSION['tipo_mensaje'] = 'ok';
                redirigir('reservas.php');
            } else {
                $error = 'No se ha podido guardar la reserva.';
                $stmt->close();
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
  <title>Nueva reserva · <?php echo $datos_web['nombre_restaurante']; ?></title>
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
        <h1 class="titulo-pagina">NUEVA RESERVA</h1>

        <div class="bloque anim-contacto bloque-reserva-formulario">
          <p class="login-intro">Rellenar el formulario</p>

          <?php if ($error != '') { ?>
            <div class="mensaje-formulario mensaje-formulario--error">
              <?php echo $error; ?>
            </div>
          <?php } ?>

          <div id="estado-reserva-ajax" class="estado-ajax"></div>

          <form id="form-reserva" class="formulario-contacto" action="reserva-formulario.php" method="post">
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
              <button class="boton" type="submit">Enviar reserva</button>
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
