<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] != 'admin') {
    $_SESSION['mensaje'] = 'Solo el administrador puede entrar en esta zona.';
    $_SESSION['tipo_mensaje'] = 'error';
    redirigir('login.php');
}

$pagina_actual = 'admin';
$mensaje = '';
$tipo_mensaje = '';
$error = '';
$horarios_restaurante = obtenerHorariosRestaurante($conexion);
$dias_semana = obtenerDiasSemana();

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = isset($_SESSION['tipo_mensaje']) ? $_SESSION['tipo_mensaje'] : 'ok';
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

$nombre_restaurante = $datos_web['nombre_restaurante'];
$telefono = $datos_web['telefono'];
$telefono_mostrar = $datos_web['telefono_mostrar'];
$instagram = $datos_web['instagram'];
$direccion = $datos_web['direccion'];
$ciudad = $datos_web['ciudad'];
$titulo_portada = $datos_web['titulo_portada'];
$texto_inicio = $datos_web['texto_inicio'];
$texto_historia = $datos_web['texto_historia'];
$aforo_maximo = $datos_web['aforo_maximo'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] == 'guardar_datos_web') {
        $nombre_restaurante = limpiarDato($_POST['nombre_restaurante']);
        $telefono = limpiarDato($_POST['telefono']);
        $telefono_mostrar = limpiarDato($_POST['telefono_mostrar']);
        $instagram = limpiarDato($_POST['instagram']);
        $direccion = limpiarDato($_POST['direccion']);
        $ciudad = limpiarDato($_POST['ciudad']);
        $titulo_portada = limpiarDato($_POST['titulo_portada']);
        $texto_inicio = limpiarDato($_POST['texto_inicio']);
        $texto_historia = limpiarDato($_POST['texto_historia']);
        $aforo_maximo = (int) $_POST['aforo_maximo'];

        if ($nombre_restaurante == '' || $telefono == '' || $telefono_mostrar == '' || $instagram == '' || $direccion == '' || $ciudad == '' || $titulo_portada == '' || $texto_inicio == '' || $texto_historia == '' || $aforo_maximo <= 0) {
            $error = 'Debes rellenar todos los campos de la información general.';
        } else {
            $sql = "UPDATE informacion_web
                    SET nombre_restaurante = ?, telefono = ?, telefono_mostrar = ?, instagram = ?, direccion = ?, ciudad = ?, titulo_portada = ?, texto_inicio = ?, texto_historia = ?, aforo_maximo = ?
                    WHERE id_info = 1";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('sssssssssi', $nombre_restaurante, $telefono, $telefono_mostrar, $instagram, $direccion, $ciudad, $titulo_portada, $texto_inicio, $texto_historia, $aforo_maximo);

            if ($stmt->execute()) {
                $_SESSION['mensaje'] = 'Los datos generales se han guardado correctamente.';
                $_SESSION['tipo_mensaje'] = 'ok';
                $stmt->close();
                redirigir('admin.php');
            } else {
                $error = 'No se han podido guardar los datos generales.';
                $stmt->close();
            }
        }
    }

    if ($_POST['accion'] == 'guardar_horarios') {
        $correcto = true;

        foreach ($dias_semana as $dia_numero => $dia_nombre) {
            $abierto = isset($_POST['abierto_' . $dia_numero]) ? 1 : 0;
            $inicio_manana = isset($_POST['hora_inicio_manana_' . $dia_numero]) ? limpiarDato($_POST['hora_inicio_manana_' . $dia_numero]) : '';
            $fin_manana = isset($_POST['hora_fin_manana_' . $dia_numero]) ? limpiarDato($_POST['hora_fin_manana_' . $dia_numero]) : '';
            $inicio_tarde = isset($_POST['hora_inicio_tarde_' . $dia_numero]) ? limpiarDato($_POST['hora_inicio_tarde_' . $dia_numero]) : '';
            $fin_tarde = isset($_POST['hora_fin_tarde_' . $dia_numero]) ? limpiarDato($_POST['hora_fin_tarde_' . $dia_numero]) : '';

            if ($abierto == 0) {
                $inicio_manana = null;
                $fin_manana = null;
                $inicio_tarde = null;
                $fin_tarde = null;
            }

            $sql = "UPDATE horarios_restaurante
                    SET abierto = ?, hora_inicio_manana = ?, hora_fin_manana = ?, hora_inicio_tarde = ?, hora_fin_tarde = ?
                    WHERE dia_semana = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('issssi', $abierto, $inicio_manana, $fin_manana, $inicio_tarde, $fin_tarde, $dia_numero);

            if (!$stmt->execute()) {
                $correcto = false;
            }

            $stmt->close();
        }

        if ($correcto) {
            $_SESSION['mensaje'] = 'Los horarios se han guardado correctamente.';
            $_SESSION['tipo_mensaje'] = 'ok';
            redirigir('admin.php');
        } else {
            $error = 'No se han podido guardar los horarios.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administración · Mesón El Tormo</title>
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
        <h1 class="titulo-pagina">PANEL DE ADMINISTRACIÓN</h1>

        <?php if ($mensaje != '') { ?>
          <div class="mensaje-formulario mensaje-formulario--<?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
          </div>
        <?php } ?>

        <?php if ($error != '') { ?>
          <div class="mensaje-formulario mensaje-formulario--error">
            <?php echo $error; ?>
          </div>
        <?php } ?>

        <div class="bloque anim-contacto bloque-reserva-formulario">
          <h2 class="subtitulo-admin">Datos generales</h2>
          <p class="login-intro">Cambiar datos Generales.</p>

          <form id="form-admin" class="formulario-contacto" action="admin.php" method="post">
            <input type="hidden" name="accion" value="guardar_datos_web">

            <div class="campo">
              <label for="nombre_restaurante">Nombre del restaurante</label>
              <input id="nombre_restaurante" name="nombre_restaurante" type="text" value="<?php echo $nombre_restaurante; ?>" required>
            </div>

            <div class="campo-doble">
              <div>
                <label for="telefono">Teléfono para el enlace</label>
                <input id="telefono" name="telefono" type="text" value="<?php echo $telefono; ?>" required>
              </div>
              <div>
                <label for="telefono_mostrar">Teléfono visible</label>
                <input id="telefono_mostrar" name="telefono_mostrar" type="text" value="<?php echo $telefono_mostrar; ?>" required>
              </div>
            </div>

            <div class="campo-doble">
              <div>
                <label for="instagram">Instagram</label>
                <input id="instagram" name="instagram" type="text" value="<?php echo $instagram; ?>" required>
              </div>
              <div>
                <label for="ciudad">Ciudad</label>
                <input id="ciudad" name="ciudad" type="text" value="<?php echo $ciudad; ?>" required>
              </div>
            </div>

            <div class="campo-doble">
              <div>
                <label for="direccion">Dirección</label>
                <input id="direccion" name="direccion" type="text" value="<?php echo $direccion; ?>" required>
              </div>
              <div>
                <label for="aforo_maximo">Aforo máximo</label>
                <input id="aforo_maximo" name="aforo_maximo" type="number" min="1" value="<?php echo $aforo_maximo; ?>" required>
              </div>
            </div>

            <div class="campo">
              <label for="titulo_portada">Título de la portada</label>
              <input id="titulo_portada" name="titulo_portada" type="text" value="<?php echo $titulo_portada; ?>" required>
            </div>

            <div class="campo">
              <label for="texto_inicio">Texto corto de inicio</label>
              <input id="texto_inicio" name="texto_inicio" type="text" value="<?php echo $texto_inicio; ?>" required>
            </div>

            <div class="campo">
              <label for="texto_historia">Texto de historia</label>
              <textarea id="texto_historia" name="texto_historia" rows="5" required><?php echo $texto_historia; ?></textarea>
              <p id="contador-historia" class="ayuda-campo"></p>
            </div>

            <button class="boton" type="submit">Guardar datos generales</button>
          </form>
        </div>

        <div class="bloque anim-contacto bloque-reserva-formulario admin-separacion">
          <h2 class="subtitulo-admin">Horario del restaurante</h2>
          <p class="login-intro">Cambiar Horario.</p>

          <form class="formulario-contacto" action="admin.php" method="post">
            <input type="hidden" name="accion" value="guardar_horarios">

            <div class="tabla-admin-horarios">
              <div class="tabla-admin-horarios__fila tabla-admin-horarios__fila--cabecera">
                <div>Día</div>
                <div>Abierto</div>
                <div>Mañana</div>
                <div>Tarde</div>
              </div>

              <?php foreach ($horarios_restaurante as $horario) { ?>
                <div class="tabla-admin-horarios__fila">
                  <div><?php echo $horario['nombre_dia']; ?></div>
                  <div>
                    <input type="checkbox" name="abierto_<?php echo $horario['dia_semana']; ?>" <?php if ((int) $horario['abierto'] === 1) { echo 'checked'; } ?>>
                  </div>
                  <div>
                    <input type="time" name="hora_inicio_manana_<?php echo $horario['dia_semana']; ?>" value="<?php echo !empty($horario['hora_inicio_manana']) ? substr($horario['hora_inicio_manana'], 0, 5) : ''; ?>">
                    <input type="time" name="hora_fin_manana_<?php echo $horario['dia_semana']; ?>" value="<?php echo !empty($horario['hora_fin_manana']) ? substr($horario['hora_fin_manana'], 0, 5) : ''; ?>">
                  </div>
                  <div>
                    <input type="time" name="hora_inicio_tarde_<?php echo $horario['dia_semana']; ?>" value="<?php echo !empty($horario['hora_inicio_tarde']) ? substr($horario['hora_inicio_tarde'], 0, 5) : ''; ?>">
                    <input type="time" name="hora_fin_tarde_<?php echo $horario['dia_semana']; ?>" value="<?php echo !empty($horario['hora_fin_tarde']) ? substr($horario['hora_fin_tarde'], 0, 5) : ''; ?>">
                  </div>
                </div>
              <?php } ?>
            </div>

            <button class="boton" type="submit">Guardar horarios</button>
          </form>
        </div>

        <div class="bloque anim-contacto bloque-reserva-formulario admin-separacion">
          <h2 class="subtitulo-admin">Carta y PDF</h2>
          <p class="login-intro">Gestionar Carta.</p>
          <div class="acciones-reserva">
            <a class="boton" href="admin-carta.php">Gestionar carta</a>
            <a class="boton boton--secundario" href="generar-pdf-carta.php" target="_blank">Generar PDF de la carta</a>
            <a class="boton boton--secundario" href="index.php">Volver a la web</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
