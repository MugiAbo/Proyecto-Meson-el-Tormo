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
$modo_edicion = false;
$id_item_editar = 0;

$item_formulario = array(
    'id_subcategoria' => '',
    'nombre' => '',
    'descripcion' => '',
    'precio' => '',
    'imagen' => 'Imagenes/slide1-300x200.jpg',
    'disponible' => 1,
    'orden_item' => 1
);

if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $tipo_mensaje = isset($_SESSION['tipo_mensaje']) ? $_SESSION['tipo_mensaje'] : 'ok';
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}

$subcategorias = array();
$sql_subcategorias = "SELECT s.id_subcategoria, s.nombre AS nombre_subcategoria, c.nombre AS nombre_categoria
                     FROM subcategorias_carta s
                     INNER JOIN categorias_carta c ON s.id_categoria = c.id_categoria
                     WHERE s.activa = 1 AND c.activa = 1
                     ORDER BY c.orden_categoria ASC, s.orden_subcategoria ASC";
$resultado_subcategorias = $conexion->query($sql_subcategorias);
if ($resultado_subcategorias) {
    while ($fila = $resultado_subcategorias->fetch_assoc()) {
        $subcategorias[] = $fila;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] == 'guardar_item') {
        $id_item_editar = isset($_POST['id_item']) ? (int) $_POST['id_item'] : 0;
        $id_subcategoria = (int) $_POST['id_subcategoria'];
        $nombre = limpiarDato($_POST['nombre']);
        $descripcion = limpiarDato($_POST['descripcion']);
        $precio = str_replace(',', '.', limpiarDato($_POST['precio']));
        $imagen = limpiarDato($_POST['imagen']);
        $disponible = isset($_POST['disponible']) ? 1 : 0;
        $orden_item = (int) $_POST['orden_item'];

        if ($id_subcategoria <= 0 || $nombre == '' || $descripcion == '' || $precio == '' || $imagen == '') {
            $error = 'Debes rellenar todos los campos del item.';
            $item_formulario['id_subcategoria'] = $id_subcategoria;
            $item_formulario['nombre'] = $nombre;
            $item_formulario['descripcion'] = $descripcion;
            $item_formulario['precio'] = $precio;
            $item_formulario['imagen'] = $imagen;
            $item_formulario['disponible'] = $disponible;
            $item_formulario['orden_item'] = $orden_item;
            if ($id_item_editar > 0) {
                $modo_edicion = true;
            }
        } else {
            if ($orden_item <= 0) {
                $orden_item = 1;
            }

            if ($id_item_editar > 0) {
                $sql = "UPDATE items_carta
                        SET id_subcategoria = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, disponible = ?, orden_item = ?
                        WHERE id_item = ?";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('issdsiii', $id_subcategoria, $nombre, $descripcion, $precio, $imagen, $disponible, $orden_item, $id_item_editar);
                $stmt->execute();
                $stmt->close();
                $_SESSION['mensaje'] = 'El item se ha actualizado correctamente.';
            } else {
                $sql = "INSERT INTO items_carta (id_subcategoria, nombre, descripcion, precio, imagen, disponible, orden_item)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conexion->prepare($sql);
                $stmt->bind_param('issdsii', $id_subcategoria, $nombre, $descripcion, $precio, $imagen, $disponible, $orden_item);
                $stmt->execute();
                $stmt->close();
                $_SESSION['mensaje'] = 'El item se ha añadido correctamente.';
            }

            $_SESSION['tipo_mensaje'] = 'ok';
            redirigir('admin-carta.php');
        }
    }

    if ($_POST['accion'] == 'eliminar_item' && isset($_POST['id_item'])) {
        $id_item = (int) $_POST['id_item'];
        if ($id_item > 0) {
            $sql = "DELETE FROM items_carta WHERE id_item = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param('i', $id_item);
            $stmt->execute();
            $stmt->close();
            $_SESSION['mensaje'] = 'El item se ha eliminado correctamente.';
            $_SESSION['tipo_mensaje'] = 'ok';
        }
        redirigir('admin-carta.php');
    }
}

if (isset($_GET['editar'])) {
    $id_item_editar = (int) $_GET['editar'];
    if ($id_item_editar > 0) {
        $sql_item = "SELECT * FROM items_carta WHERE id_item = ? LIMIT 1";
        $stmt_item = $conexion->prepare($sql_item);
        $stmt_item->bind_param('i', $id_item_editar);
        $stmt_item->execute();
        $resultado_item = $stmt_item->get_result();
        $fila_item = $resultado_item->fetch_assoc();
        $stmt_item->close();

        if ($fila_item) {
            $modo_edicion = true;
            $item_formulario = $fila_item;
        }
    }
}

$items = array();
$sql_items = "SELECT i.id_item, i.nombre, i.descripcion, i.precio, i.disponible, i.orden_item, s.nombre AS nombre_subcategoria, c.nombre AS nombre_categoria,
                     IFNULL(AVG(v.puntuacion), 0) AS media_valoracion, COUNT(v.id_valoracion) AS total_valoraciones
              FROM items_carta i
              INNER JOIN subcategorias_carta s ON i.id_subcategoria = s.id_subcategoria
              INNER JOIN categorias_carta c ON s.id_categoria = c.id_categoria
              LEFT JOIN valoraciones_item v ON i.id_item = v.id_item
              GROUP BY i.id_item
              ORDER BY c.orden_categoria ASC, s.orden_subcategoria ASC, i.orden_item ASC, i.nombre ASC";
$resultado_items = $conexion->query($sql_items);
if ($resultado_items) {
    while ($fila = $resultado_items->fetch_assoc()) {
        $items[] = $fila;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de carta · Mesón El Tormo</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/contacto.css">
  <link rel="stylesheet" href="css/carta.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/cliente.css">
</head>
<body>
  <?php include 'cabecera.php'; ?>

  <main id="contenido">
    <section class="contacto">
      <div class="contenedor contenedor-reserva-formulario">
        <h1 class="titulo-pagina">GESTIÓN DE LA CARTA</h1>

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
          <h2 class="subtitulo-admin"><?php if ($modo_edicion) { echo 'Editar item'; } else { echo 'Añadir item'; } ?></h2>
          <form class="formulario-contacto" action="admin-carta.php" method="post">
            <input type="hidden" name="accion" value="guardar_item">
            <input type="hidden" name="id_item" value="<?php echo $modo_edicion ? $item_formulario['id_item'] : 0; ?>">

            <div class="campo-doble">
              <div>
                <label for="id_subcategoria">Subcategoría</label>
                <select id="id_subcategoria" name="id_subcategoria" required>
                  <option value="">Selecciona</option>
                  <?php foreach ($subcategorias as $subcategoria) { ?>
                    <option value="<?php echo $subcategoria['id_subcategoria']; ?>" <?php if ($item_formulario['id_subcategoria'] == $subcategoria['id_subcategoria']) { echo 'selected'; } ?>><?php echo $subcategoria['nombre_categoria']; ?> · <?php echo $subcategoria['nombre_subcategoria']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div>
                <label for="orden_item">Orden</label>
                <input id="orden_item" name="orden_item" type="number" min="1" value="<?php echo $item_formulario['orden_item']; ?>" required>
              </div>
            </div>

            <div class="campo">
              <label for="nombre">Nombre del item</label>
              <input id="nombre" name="nombre" type="text" value="<?php echo $item_formulario['nombre']; ?>" required>
            </div>

            <div class="campo">
              <label for="descripcion">Descripción</label>
              <input id="descripcion" name="descripcion" type="text" value="<?php echo $item_formulario['descripcion']; ?>" required>
            </div>

            <div class="campo-doble">
              <div>
                <label for="precio">Precio</label>
                <input id="precio" name="precio" type="text" value="<?php echo $item_formulario['precio']; ?>" required>
              </div>
              <div>
                <label for="imagen">Ruta de la imagen</label>
                <input id="imagen" name="imagen" type="text" value="<?php echo $item_formulario['imagen']; ?>" required>
              </div>
            </div>

            <div class="campo campo-checkbox-admin">
              <label>
                <input type="checkbox" name="disponible" <?php if ((int) $item_formulario['disponible'] === 1) { echo 'checked'; } ?>>
                Item disponible en la carta
              </label>
            </div>

            <div class="acciones-reserva">
              <button class="boton" type="submit"><?php if ($modo_edicion) { echo 'Guardar cambios'; } else { echo 'Añadir item'; } ?></button>
              <a class="boton boton--secundario" href="admin-carta.php">Limpiar formulario</a>
              <a class="boton boton--secundario" href="admin.php">Volver al panel</a>
            </div>
          </form>
        </div>

        <div class="bloque anim-contacto bloque-reserva-formulario admin-separacion">
          <h2 class="subtitulo-admin">Items guardados</h2>

          <?php if (count($items) > 0) { ?>
            <table class="tabla-reservas tabla-admin-items">
              <tr>
                <th>Categoría</th>
                <th>Subcategoría</th>
                <th>Item</th>
                <th>Precio</th>
                <th>Disponible</th>
                <th>Valoración</th>
                <th>Acciones</th>
              </tr>
              <?php foreach ($items as $item) { ?>
                <tr>
                  <td><?php echo $item['nombre_categoria']; ?></td>
                  <td><?php echo $item['nombre_subcategoria']; ?></td>
                  <td><?php echo $item['nombre']; ?></td>
                  <td><?php echo number_format($item['precio'], 2, ',', '.'); ?> €</td>
                  <td><?php if ((int) $item['disponible'] === 1) { echo 'Sí'; } else { echo 'No'; } ?></td>
                  <td>
                    <?php if ((int) $item['total_valoraciones'] > 0) { ?>
                      <?php echo number_format($item['media_valoracion'], 1, ',', '.'); ?> / 5
                    <?php } else { ?>
                      Sin votos
                    <?php } ?>
                  </td>
                  <td>
                    <a class="boton boton-tabla" href="admin-carta.php?editar=<?php echo $item['id_item']; ?>">Editar</a>
                    <form class="form-eliminar-reserva" action="admin-carta.php" method="post" onsubmit="return confirm('¿Seguro que quieres eliminar este item de la carta?');">
                      <input type="hidden" name="accion" value="eliminar_item">
                      <input type="hidden" name="id_item" value="<?php echo $item['id_item']; ?>">
                      <button class="boton boton--secundario boton-tabla" type="submit">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php } ?>
            </table>
          <?php } else { ?>
            <p class="sin-reservas">Todavía no hay items guardados en la carta.</p>
          <?php } ?>
        </div>
      </div>
    </section>
  </main>

  <?php include 'pie.php'; ?>
</body>
</html>
