<?php
require_once 'funciones.php';
require_once 'datos-web.php';

$pagina_actual = 'carta';
$categorias_carta = obtenerCartaCompleta($conexion);
$mensaje = '';
$tipo_mensaje = '';
$es_cliente = false;

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = isset($_SESSION['tipo_mensaje']) ? $_SESSION['tipo_mensaje'] : 'ok';
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

if (isset($_SESSION['usuario_id']) && isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] == 'cliente') {
    $es_cliente = true;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Carta · <?php echo $datos_web['nombre_restaurante']; ?></title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/carta.css" />
  <link rel="stylesheet" href="css/responsive.css" />
  <link rel="stylesheet" href="css/cliente.css" />
</head>
<body>
  <a class="skip-link" href="#contenido">Saltar al contenido</a>

  <?php include 'cabecera.php'; ?>

  <main id="contenido">
    <section class="carta">
      <div class="contenedor">
        <h1 class="titulo-pagina">CARTA</h1>
        <p class="carta__intro">
          Todo tipo de platos tradicionales
        </p>

        <?php if ($mensaje != '') { ?>
          <div class="mensaje-formulario mensaje-formulario--<?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
          </div>
        <?php } ?>

        <nav class="carta-nav" aria-label="Ir a una categoría de la carta">
          <?php foreach ($categorias_carta as $categoria) { ?>
            <a href="#<?php echo $categoria['slug']; ?>"><?php echo $categoria['nombre']; ?></a>
          <?php } ?>
        </nav>

        <?php foreach ($categorias_carta as $categoria) { ?>
          <section id="<?php echo $categoria['slug']; ?>" class="categoria">
            <h2 class="categoria__titulo"><?php echo $categoria['nombre']; ?></h2>

            <?php foreach ($categoria['subcategorias'] as $subcategoria) { ?>
              <div class="subcategoria-carta">
                <h3 class="subcategoria-carta__titulo"><?php echo $subcategoria['nombre']; ?></h3>

                <?php if (count($subcategoria['items']) > 0) { ?>
                  <div class="platos">
                    <?php foreach ($subcategoria['items'] as $item) { ?>
                      <article class="plato">
                        <img class="plato__img" src="<?php echo $item['imagen']; ?>" alt="<?php echo $item['nombre']; ?>">
                        <div class="plato__cuerpo">
                          <h4 class="plato__titulo"><?php echo $item['nombre']; ?></h4>
                          <p class="plato__desc"><?php echo $item['descripcion']; ?></p>

                          <div class="plato__valoracion">
                            <span class="plato__estrellas"><?php echo pintarEstrellas($item['media_valoracion']); ?></span>
                            <span class="plato__media">
                              <?php if ((int) $item['total_valoraciones'] > 0) { ?>
                                <?php echo number_format($item['media_valoracion'], 1, ',', '.'); ?> / 5
                              <?php } else { ?>
                                Sin votos todavía
                              <?php } ?>
                            </span>
                          </div>

                          <div class="plato__meta">
                            <span class="plato__precio"><?php echo number_format($item['precio'], 2, ',', '.'); ?> €</span>
                          </div>

                          <?php if ($es_cliente) { ?>
                            <form class="form-votar-item" action="valorar-item.php" method="post">
                              <input type="hidden" name="id_item" value="<?php echo $item['id_item']; ?>">
                              <label for="voto-<?php echo $item['id_item']; ?>">Tu puntuación</label>
                              <div class="form-votar-item__fila">
                                <select id="voto-<?php echo $item['id_item']; ?>" name="puntuacion">
                                  <option value="1">1</option>
                                  <option value="2">2</option>
                                  <option value="3">3</option>
                                  <option value="4">4</option>
                                  <option value="5">5</option>
                                </select>
                                <button class="boton boton--secundario boton-votar" type="submit">Votar</button>
                              </div>
                            </form>
                          <?php } ?>
                        </div>
                      </article>
                    <?php } ?>
                  </div>
                <?php } else { ?>
                  <p class="sin-items">Todavía no hay productos disponibles en esta parte de la carta.</p>
                <?php } ?>
              </div>
            <?php } ?>
          </section>
        <?php } ?>

        <?php if (!$es_cliente) { ?>
          <p class="aviso-carta">Las valoraciones están disponibles para clientes registrados que hayan iniciado sesión.</p>
        <?php } ?>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
