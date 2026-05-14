<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

$mensaje = '';
$tipo_mensaje = '';
$usuario_logueado = isset($_SESSION['usuario_id']);
$es_admin = isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin';
$nombre_usuario = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : '';
$mis_reservas = array();
$tiene_reserva_activa = false;

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = isset($_SESSION['tipo_mensaje']) ? $_SESSION['tipo_mensaje'] : 'ok';
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

if ($usuario_logueado && !$es_admin && $_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] == 'eliminar' && isset($_POST['id_reserva'])) {
        $id_reserva = (int) $_POST['id_reserva'];
        $id_usuario = (int) $_SESSION['usuario_id'];

        if ($id_reserva > 0) {
            $sql = "DELETE FROM reservas WHERE id_reserva = ? AND id_usuario = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('ii', $id_reserva, $id_usuario);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION['mensaje'] = 'La reserva se ha eliminado correctamente.';
                $_SESSION['tipo_mensaje'] = 'ok';
            } else {
                $_SESSION['mensaje'] = 'No se ha podido eliminar la reserva.';
                $_SESSION['tipo_mensaje'] = 'error';
            }

            $stmt->close();
            redirigir('reservas.php');
        }
    }
}

if ($usuario_logueado && !$es_admin) {
    $id_usuario = (int) $_SESSION['usuario_id'];
    $tiene_reserva_activa = usuarioTieneReservaActiva($conexion, $id_usuario, 0);

    $sql = "SELECT id_reserva, fecha_reserva, hora_reserva, num_personas, telefono, observaciones
            FROM reservas
            WHERE id_usuario = ?
            ORDER BY fecha_reserva ASC, hora_reserva ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('i', $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    while ($fila = $resultado->fetch_assoc()) {
        $mis_reservas[] = $fila;
    }

    $stmt->close();
}

$pagina_actual = 'reservas';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservas · <?php echo $datos_web['nombre_restaurante']; ?></title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/contacto.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/cliente.css">
</head>
<body>
  <?php include 'cabecera.php'; ?>

  <main id="contenido">
    <section class="contacto">
      <div class="contenedor contenedor-login">
        <h1 class="titulo-pagina">RESERVAS</h1>

        <div class="bloque anim-contacto bloque-login reserva-bloqueada">
          <?php if ($mensaje != '') { ?>
            <div class="mensaje-formulario mensaje-formulario--<?php echo $tipo_mensaje; ?>">
              <?php echo $mensaje; ?>
            </div>
          <?php } ?>

          <?php if ($usuario_logueado && !$es_admin) { ?>
            <p class="login-intro">Hola, <?php echo $nombre_usuario; ?>. Desde aquí puedes ver, modificar o eliminar tu reserva.</p>

            <div class="reserva-aviso">
              <p>Solo se puede tener una reserva activa al mismo tiempo y además el sistema controla el aforo del restaurante antes de admitir una nueva reserva.</p>
            </div>

            <div class="acciones-reserva">
              <?php if ($tiene_reserva_activa) { ?>
                <span class="boton boton--secundario">Ya tienes una reserva pendiente</span>
              <?php } else { ?>
                <a class="boton" href="reserva-formulario.php">Hacer reserva</a>
              <?php } ?>
              <a class="boton boton--secundario" href="logout.php">Cerrar sesión</a>
            </div>

            <div class="mis-reservas">
              <h2>Mis reservas</h2>

              <?php if (count($mis_reservas) > 0) { ?>
                <table class="tabla-reservas">
                  <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Personas</th>
                    <th>Teléfono</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                  </tr>
                  <?php foreach ($mis_reservas as $reserva) { ?>
                    <tr>
                      <td><?php echo date('d/m/Y', strtotime($reserva['fecha_reserva'])); ?></td>
                      <td><?php echo substr($reserva['hora_reserva'], 0, 5); ?></td>
                      <td><?php echo $reserva['num_personas']; ?></td>
                      <td><?php echo $reserva['telefono']; ?></td>
                      <td><?php echo $reserva['observaciones']; ?></td>
                      <td>
                        <a class="boton boton-tabla" href="editar-reserva.php?id=<?php echo $reserva['id_reserva']; ?>">Modificar</a>
                        <form class="form-eliminar-reserva" action="reservas.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar esta reserva?');">
                          <input type="hidden" name="accion" value="eliminar">
                          <input type="hidden" name="id_reserva" value="<?php echo $reserva['id_reserva']; ?>">
                          <button class="boton boton--secundario boton-tabla" type="submit">Eliminar</button>
                        </form>
                      </td>
                    </tr>
                  <?php } ?>
                </table>
              <?php } else { ?>
                <p class="sin-reservas">Todavía no tienes ninguna reserva guardada.</p>
              <?php } ?>
            </div>
          <?php } else if ($es_admin) { ?>
            <p class="login-intro">Has iniciado sesión como administrador.</p>
            <div class="acciones-reserva">
              <a class="boton" href="admin.php">Ir al panel de administración</a>
              <a class="boton boton--secundario" href="logout.php">Cerrar sesión</a>
            </div>
          <?php } else { ?>
            <p class="login-intro">Para hacer una reserva online debes iniciar sesión o registrarte.</p>
            <div class="acciones-reserva">
              <a class="boton" href="login.php">Iniciar sesión</a>
              <a class="boton boton--secundario" href="registro.php">Registrarse</a>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>

    <section class="contacto">
      <div class="contenedor">
        <div class="contacto-grid">
          <div class="bloque datos">
            <h2>Ubicación</h2>
            <p class="contacto-linea">
              <img src="ICONOS/ubicaciones.png" alt="">
              <span><?php echo $datos_web['direccion']; ?> · <?php echo $datos_web['ciudad']; ?></span>
            </p>
            <p class="contacto-linea">
              <img src="ICONOS/llamada-telefonica.png" alt="">
              <span><?php echo $datos_web['telefono_mostrar']; ?></span>
            </p>
            <p class="contacto-linea">
              <img src="ICONOS/instagram.png" alt="">
              <span><?php echo $datos_web['instagram']; ?></span>
            </p>
          </div>

          <div class="bloque anim-contacto">
            <h2 class="titulo-mapa">Mapa</h2>
            <img class="mapa-imagen" src="Imagenes/Ubicacion.png" alt="Ubicación del restaurante">
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
