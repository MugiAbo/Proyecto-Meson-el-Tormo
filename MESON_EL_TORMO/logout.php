<?php
require_once 'funciones.php';

// Borro los datos de la sesión y vuelvo al inicio.
session_unset();
session_destroy();

header('Location: index.php');
exit();
