<?php
require_once 'auten.php';
poner_rol('admin');
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = db()->prepare('UPDATE apps SET activo = 0 WHERE id = ?');
    $stmt->execute([$id]);
}
mandar('apps.php');
?>



<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
