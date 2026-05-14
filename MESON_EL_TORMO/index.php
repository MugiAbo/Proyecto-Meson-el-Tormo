<?php
require_once 'funciones.php';
require_once 'datos-web.php';
$pagina_actual = 'inicio';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $datos_web['nombre_restaurante']; ?></title>

  <!-- Estilos globales + responsive -->
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/responsive.css" />
  <link rel="stylesheet" href="css/cliente.css" />
</head>

<body>
  <a class="skip-link" href="#contenido">Saltar al contenido</a>

  <?php include 'cabecera.php'; ?>

  <main id="contenido">
    <!-- Portada -->
    <section class="portada">
      <div class="portada__capa"></div>
      <div class="portada__contenido">
        <h1 id="titulo-portada"><?php echo $datos_web['titulo_portada']; ?></h1>
        <a class="boton" href="reservas.php">Reservar mesa</a>
      </div>
    </section>

    <!-- Carta (tarjetas) -->
    <section class="seccion seccion--carta">
      <div class="contenedor">
        <h2 id="titulo-carta" class="seccion__titulo">CARTA</h2>
        <p class="seccion__subtitulo"><?php echo $datos_web['texto_inicio']; ?></p>

        <div class="tarjetas">
          <a class="tarjeta" href="carta.php#raciones">
            <img src="Platos/Carne/oreja-a-la-plancha-crujiente.jpg" alt="Raciones y platos para compartir" />
            <span>Raciones</span>
          </a>
          <a class="tarjeta" href="carta.php#carta-comedor">
            <img src="Platos/Pescados/5351820402_d8fd3f3dd4.jpg" alt="Carta comedor con carnes, pescados y postres" />
            <span>Carta comedor</span>
          </a>
          <a class="tarjeta" href="carta.php#menu-del-dia">
            <img src="Platos/Postres/tiramisu-postre-italiano.jpg" alt="Menú del día del restaurante" />
            <span>Menú del día</span>
          </a>
        </div>
      </div>
    </section>

    <!-- Nosotros -->
    <section class="seccion seccion--nosotros">
      <div class="contenedor caja-suave">
        <h2 id="titulo-nosotros" class="seccion__titulo">NOSOTROS</h2>
        <p class="seccion__subtitulo">Tradición, brasa y cocina de siempre.</p>

        <div class="acerca">
          <div class="acerca__texto">
            <p>
              En <strong><?php echo $datos_web['nombre_restaurante']; ?></strong> llevamos más de cuatro décadas cuidando el producto,
              el fuego y la receta de toda la vida. Queremos que disfrutes de una cocina honesta,
              en un ambiente familiar y acogedor.
            </p>
            <p>
              Descubre nuestra historia, nuestro comedor y la esencia de la brasa.
            </p>
            <a class="boton" href="nosotros.php">Conócenos</a>
          </div>

          <div class="acerca__media">
            <img src="Imagenes/Comedor.jpg" alt="Comedor del restaurante <?php echo $datos_web['nombre_restaurante']; ?>" />
          </div>
        </div>
      </div>
    </section>

    <!-- Reservas -->
    <section class="seccion seccion--contacto">
      <div class="contenedor caja-suave">
        <h2 id="titulo-contacto" class="seccion__titulo">RESERVAS</h2>
        <p class="seccion__subtitulo">Para solicitar una reserva online necesitas una cuenta de cliente.</p>

        <div class="contacto-disposicion">
          <div class="contacto-caja">
            <h3>Reserva online</h3>

            <!-- Aquí explico de forma sencilla los pasos para que el cliente pueda reservar. -->
            <p class="contacto-linea contacto-linea--reserva">
              <span class="icono-reserva-texto" aria-hidden="true">&gt;</span>
              <span>Regístrate como cliente o inicia sesión para poder reservar mesa desde la web.</span>
            </p>

            <p class="contacto-linea contacto-linea--reserva">
              <span class="icono-reserva-texto" aria-hidden="true">&gt;</span>
              <span>Una vez registrado y con tu contraseña creada, podrás iniciar sesión y acceder al formulario de reserva online.</span>
            </p>

            <div class="acciones-reserva">
              <a class="boton" href="login.php">Iniciar sesión</a>
              <a class="boton boton--secundario" href="registro.php">Registrarse</a>
            </div>
          </div>

          <div class="contacto-caja">
            <h3><?php echo $datos_web['nombre_restaurante']; ?></h3>
            <p class="contacto-linea">
              <img src="ICONOS/ubicaciones.png" alt="">
              <span><?php echo $datos_web['direccion']; ?> · <?php echo $datos_web['ciudad']; ?></span>
            </p>
            <img class="mapa-img" src="Imagenes/Ubicacion.png" alt="Mapa de ubicación del restaurante" />
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
