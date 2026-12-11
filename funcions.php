<?php
require_once 'base.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function mandar($zz)
{
    header('Location: ' . $zz);
    exit;
}

function usuario()
{
    return $_SESSION['user'] ?? null;
}

function metodraro()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function horaserror($hours)
{
    return number_format((float)$hours, 2) . ' h';
}
?>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
