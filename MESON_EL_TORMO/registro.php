<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

if (isset($_SESSION['usuario_id'])) {
    redirigir('index.php');
}

$error = '';
$mensaje = '';
$tipo_mensaje = '';
$nombre = '';
$apellidos = '';
$email = '';

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    if (isset($_SESSION['tipo_mensaje'])) {
        $tipo_mensaje = $_SESSION['tipo_mensaje'];
    }
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

// Si envía el formulario, reviso primero que no falte nada.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['nombre']) && isset($_POST['apellidos']) && isset($_POST['email']) && isset($_POST['clave']) && isset($_POST['repetir_clave'])) {
        $nombre = limpiarDato($_POST['nombre']);
        $apellidos = limpiarDato($_POST['apellidos']);
        $email = limpiarDato($_POST['email']);
        $clave = limpiarDato($_POST['clave']);
        $repetir_clave = limpiarDato($_POST['repetir_clave']);

        if (empty($nombre) || empty($apellidos) || empty($email) || empty($clave) || empty($repetir_clave)) {
            $error = 'Debes rellenar todos los campos.';
        } else if (strlen($clave) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } else if ($clave != $repetir_clave) {
            $error = 'Las contraseñas no coinciden.';
        } else {
            // Primero compruebo si ya existe ese correo.
            $sql = "SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado->num_rows > 0) {
                $error = 'Ya existe una cuenta registrada con ese correo.';
                $stmt->close();
            } else {
                $stmt->close();
                $rol = 'cliente';

                // Si el correo no existe todavía, doy de alta al usuario como cliente.
                $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, rol) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('sssss', $nombre, $apellidos, $email, $clave, $rol);

                if ($stmt->execute()) {
                    $stmt->close();
                    $_SESSION['mensaje'] = 'Cuenta creada correctamente. Ya puedes iniciar sesión.';
                    $_SESSION['tipo_mensaje'] = 'ok';
                    redirigir('login.php');
                } else {
                    $error = 'No se ha podido crear la cuenta.';
                    $stmt->close();
                }
            }
        }
    }
}

$pagina_actual = '';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro · Mesón El Tormo</title>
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
        <h1 class="titulo-pagina">REGISTRO</h1>

        <div class="bloque anim-contacto bloque-login">
          <p class="login-intro">Crea tu cuenta para poder hacer reservas online.</p>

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

          <form id="form-registro" class="formulario-contacto" action="registro.php" method="post">
            <div class="campo-doble">
              <div>
                <label for="nombre-registro">Nombre</label>
                <input id="nombre-registro" name="nombre" type="text" value="<?php echo $nombre; ?>" required>
              </div>
              <div>
                <label for="apellidos-registro">Apellidos</label>
                <input id="apellidos-registro" name="apellidos" type="text" value="<?php echo $apellidos; ?>" required>
              </div>
            </div>

            <div class="campo">
              <label for="email-registro">Correo electrónico</label>
              <input id="email-registro" name="email" type="email" value="<?php echo $email; ?>" required>
              <p id="estado-email" class="ayuda-campo"></p>
            </div>

            <div class="campo-doble">
              <div>
                <label for="clave-registro">Contraseña</label>
                <input id="clave-registro" name="clave" type="password" required>
                <p id="estado-clave" class="ayuda-campo"></p>
              </div>
              <div>
                <label for="repetir-clave-registro">Repetir contraseña</label>
                <input id="repetir-clave-registro" name="repetir_clave" type="password" required>
                <p id="estado-repetir-clave" class="ayuda-campo"></p>
              </div>
            </div>

            <button class="boton" type="submit">Crear cuenta</button>
            <a class="boton boton--secundario" href="login.php">Ya tengo cuenta</a>
          </form>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
