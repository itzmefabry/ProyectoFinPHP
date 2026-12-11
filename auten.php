<?php
require_once 'funcions.php';

function loguearse()
{
    if( !usuario() ) 
        mandar('login.php');
}

function poner_rol($rol)
{
    loguearse();
    if( usuario()['rol'] !== $rol ) 
        mandar('panelinicio.php');
}
?>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>