<?php
require_once 'funciones.php';
require_once 'datos-web.php';

$pagina_actual = 'nosotros';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nosotros · <?php echo $datos_web['nombre_restaurante']; ?></title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/nosotros.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/cliente.css">
</head>
<body>
  <?php include 'cabecera.php'; ?>

  <main id="contenido">
    <section class="nosotros">
      <div class="contenedor caja-suave anim-entrada">
        <h1 class="titulo-pagina">NOSOTROS</h1>

        <div class="nosotros-grid">
          <div>
            <h2 class="nosotros__titulo"><?php echo $datos_web['nombre_restaurante']; ?></h2>
            <p class="nosotros__texto">
              <?php echo $datos_web['texto_historia']; ?>
            </p>

            <div class="horario-cuadro">
              <h2>HORARIO</h2>

              <?php foreach ($horarios_restaurante as $indice => $horario) { ?>
                <div class="horario-fila <?php if ($indice == count($horarios_restaurante) - 1) { echo 'horario-fila--sin-borde'; } ?>">
                  <span class="dia"><?php echo $horario['nombre_dia']; ?></span>
                  <span class="hora"><?php echo obtenerTextoHorarioFila($horario); ?></span>
                </div>
              <?php } ?>
            </div>
          </div>

          <div>
            <div class="galeria">
              <img src="Imagenes/Comedor.jpg" alt="Comedor del restaurante">
              <img src="Imagenes/Barra.jpg" alt="Barra del restaurante">
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
