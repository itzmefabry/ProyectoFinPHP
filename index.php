
<?php
require_once 'funcions.php';
mandar(usuario() ? 'panelinicio.php' : 'login.php');
?>
<link rel="stylesheet" href="estilos.css">

<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>