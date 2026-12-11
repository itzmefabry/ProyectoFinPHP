<?php
function db()
{
    $localh = 'localhost';
    $based = 'encuesta_moviles';
    $usuario = 'root';
    $pass = '';

    return new PDO(
        "mysql:host=$localh;dbname=$based;charset=utf8mb4",
        $usuario,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
}
?>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>