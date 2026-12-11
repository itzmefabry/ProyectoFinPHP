<?php
require_once 'funcions.php';

$_SESSION = [];
//Destruyelasesion
session_destroy();
mandar('login.php');

?>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>