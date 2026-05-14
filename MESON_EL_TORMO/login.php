<?php
require_once 'conexion.php';
require_once 'funciones.php';
require_once 'datos-web.php';

// Si ya ha iniciado sesión, lo mando a su zona.
if (isset($_SESSION['usuario_id'])) {
    if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin') {
        redirigir('admin.php');
    } else {
        redirigir('reservas.php');
    }
}

$error = '';
$mensaje = '';
$tipo_mensaje = '';
$email = '';

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    if (isset($_SESSION['tipo_mensaje'])) {
        $tipo_mensaje = $_SESSION['tipo_mensaje'];
    }
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

// Si llega el formulario, compruebo el correo y la contraseña.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['usuario']) && isset($_POST['clave'])) {
        $email = limpiarDato($_POST['usuario']);
        $clave = limpiarDato($_POST['clave']);

        if (empty($email) || empty($clave)) {
            $error = 'Debes rellenar el correo y la contraseña.';
        } else {
            // Busco el usuario por correo y contraseña.
            $sql = "SELECT id_usuario, nombre, apellidos, email, password, rol FROM usuarios WHERE email = ? AND password = ? LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('ss', $email, $clave);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado->num_rows > 0) {
                // Si lo encuentro, guardo sus datos en sesión para saber quién ha entrado.
                $usuario = $resultado->fetch_assoc();
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_apellidos'] = $usuario['apellidos'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario_rol'] = $usuario['rol'];
                $stmt->close();

                if ($usuario['rol'] == 'admin') {
                    redirigir('admin.php');
                } else {
                    redirigir('reservas.php');
                }
            } else {
                $error = 'El correo o la contraseña no son correctos.';
                $stmt->close();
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
  <title>Login · Mesón El Tormo</title>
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
        <h1 class="titulo-pagina">LOGIN</h1>

        <div class="bloque anim-contacto bloque-login">
          <p class="login-intro">Acceso para clientes registrados y administrador.</p>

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

          <form id="form-login" class="formulario-contacto" action="login.php" method="post">
            <div class="campo">
              <label for="usuario-login">Correo electrónico</label>
              <input id="usuario-login" name="usuario" type="email" value="<?php echo $email; ?>" required>
              <p id="ayuda-login" class="ayuda-campo"></p>
            </div>

            <div class="campo">
              <label for="clave-login">Contraseña</label>
              <input id="clave-login" name="clave" type="password" required>
            </div>

            <button class="boton" type="submit">Iniciar sesión</button>
            <a class="boton boton--secundario" href="registro.php">Registrarse</a>
            <a class="enlace-volver" href="index.php">Volver al inicio</a>
          </form>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
