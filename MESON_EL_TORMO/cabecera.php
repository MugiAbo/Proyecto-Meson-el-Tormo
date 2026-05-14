<?php
if (!isset($pagina_actual)) {
    $pagina_actual = '';
}

$usuario_logueado = false;
if (isset($_SESSION['usuario_id'])) {
    $usuario_logueado = true;
}
?>
<header class="cabecera-sitio">
  <div class="cabecera-interior contenedor">

    <a class="marca" href="index.php">
      <img class="marca__logo" src="Logotipo/cropped-logoblanco.png" alt="Logotipo <?php echo $datos_web['nombre_restaurante']; ?>">
    </a>

    <nav class="menu">
      <a class="menu__enlace <?php if ($pagina_actual == 'inicio') { echo 'activo'; } ?>" href="index.php">INICIO</a>
      <a class="menu__enlace <?php if ($pagina_actual == 'carta') { echo 'activo'; } ?>" href="carta.php">CARTA</a>
      <a class="menu__enlace <?php if ($pagina_actual == 'nosotros') { echo 'activo'; } ?>" href="nosotros.php">NOSOTROS</a>
      <a class="menu__enlace <?php if ($pagina_actual == 'reservas') { echo 'activo'; } ?>" href="reservas.php">RESERVAS</a>
      <?php if (isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'admin') { ?>
        <a class="menu__enlace <?php if ($pagina_actual == 'admin') { echo 'activo'; } ?>" href="admin.php">ADMIN</a>
      <?php } ?>
    </nav>

    <div class="cabecera-acciones">
      <div class="info-cabecera">
        <span class="info-cabecera__elemento">
          <img src="ICONOS/llamada-telefonica.png" alt="">
          <a href="tel:<?php echo $datos_web['telefono']; ?>"><?php echo $datos_web['telefono_mostrar']; ?></a>
        </span>
        <span class="info-cabecera__elemento">
          <img src="ICONOS/instagram.png" alt="">
          <a href="#"><?php echo $datos_web['instagram']; ?></a>
        </span>
      </div>

      <?php if ($usuario_logueado) { ?>
        <!-- Si ya ha entrado, aquí le dejo salir de la sesión. -->
        <a class="boton boton--login" href="logout.php">Salir</a>
      <?php } else { ?>
        <a class="boton boton--login" href="login.php">Login</a>
      <?php } ?>
    </div>

  </div>
</header>
