<?php
require_once 'auten.php';
poner_rol('admin');
$apps = db()->query("SELECT a.nombre, a.categoria, COALESCE(SUM(r.horasDia), 0) AS total, COUNT(r.id) AS respuestas FROM apps a LEFT JOIN respuesta r ON r.idApp = a.id GROUP BY a.id, a.nombre, a.categoria ORDER BY a.nombre")->fetchAll();
$edades = db()->query('SELECT e.id, e.edad, COALESCE(SUM(r.horasDia), 0) AS horas FROM encuesta e LEFT JOIN respuesta r ON r.idEncuesta = e.id GROUP BY e.id, e.edad ORDER BY e.edad')->fetchAll();
$totalProductivas = 0;
$totalNoProductivas = 0;
?>
<link rel="stylesheet" href="estilos.css">
<p><a href="panelinicio.php">Volver al inicio</a></p>
<h1>Reportes estadísticos</h1>
<h2>1. Horas por aplicación</h2>
<table border="1">
<tr><th>Aplicación</th><th>Tipo</th><th>Respuestas</th><th>Horas totales</th></tr>
<?php foreach ($apps as $app):
    if ($app['categoria'] === 'productiva') $totalProductivas += (float)$app['total'];
    else $totalNoProductivas += (float)$app['total'];
?>
<tr>
<td><?= htmlspecialchars($app['nombre']) ?></td>
<td><?= $app['categoria'] === 'productiva' ? 'Productiva' : 'No productiva' ?></td>
<td><?= (int)$app['respuestas'] ?></td>
<td><?= horaserror($app['total']) ?></td>
</tr>
<?php endforeach; ?>
</table>
<h2>2. Resumen por tipo</h2>
<p>Total apps productivas: <?= horaserror($totalProductivas) ?></p>
<p>Total apps no productivas: <?= horaserror($totalNoProductivas) ?></p>
<h2>3. Horas por encuesta y edad</h2>
<table border="1">
<tr><th>Edad</th><th>Horas registradas</th></tr>
<?php foreach ($edades as $e): ?>
<tr><td><?= (int)$e['edad'] ?> años</td><td><?= horaserror($e['horas']) ?></td></tr>
<?php endforeach; ?>
</table>




<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
