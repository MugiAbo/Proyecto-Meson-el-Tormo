<footer class="pie-sitio">
  <div class="pie__capa"></div>

  <div class="pie-interior contenedor">
    <div class="pie-col">
      <h3>CARTA</h3>
      <ul>
        <li><a href="carta.php#raciones">Raciones</a></li>
        <li><a href="carta.php#carta-comedor">Carta comedor</a></li>
        <li><a href="carta.php#menu-del-dia">Menú del día</a></li>
        <li><a href="carta.php#vinos">Vinos</a></li>
        <li><a href="reservas.php">Reservas</a></li>
      </ul>
    </div>

    <div class="pie-col pie-col--centro">
      <h3>UBICACIÓN</h3>
      <p><strong><?php echo $datos_web['nombre_restaurante']; ?></strong></p>
      <p><?php echo $datos_web['direccion']; ?><br><?php echo $datos_web['ciudad']; ?></p>
      <p>
        <img class="pie-icono" src="ICONOS/llamada-telefonica.png" alt=""> <?php echo $datos_web['telefono_mostrar']; ?>
      </p>
      <p>
        <img class="pie-icono" src="ICONOS/instagram.png" alt=""> <?php echo $datos_web['instagram']; ?>
      </p>
    </div>

    <div class="pie-col">
      <h3>HISTORIA</h3>
      <p><?php echo $datos_web['texto_historia']; ?></p>
    </div>
  </div>

  <div class="pie-inferior">
    <p>© 2026 <?php echo $datos_web['nombre_restaurante']; ?> · Todos los derechos reservados</p>
  </div>
</footer>

<script src="js/cliente.js"></script>
