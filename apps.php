<?php
    require_once 'auten.php';
    poner_rol('admin');
    $apps = db()->query('SELECT a.*, (SELECT COUNT(*) FROM respuesta r WHERE r.idApp = a.id) AS respuestas FROM apps a ORDER BY a.activo DESC, a.nombre ASC')->fetchAll();
?>
<link rel="stylesheet" href="estilos.css">
<p><a href="panelinicio.php">Volver al inicio</a></p>
<h1>Aplicaciones registradas</h1>
<p>Administra las apps</p>
<p><a href="formulario.php" class="button button-primary">Nueva aplicación</a></p>
<h2>Catálogo (<?= count($apps) ?> registros)</h2>
<table border="1">
    <tr><th>Aplicación</th><th>Clasificación</th><th>Descripción</th><th>Respuestas</th><th>Estado</th><th>Acciones</th></tr>
    <?php 
    foreach( $apps as $app ) {
        $nombre = htmlspecialchars($app['nombre']);
        $clasificacion = $app['categoria'] === 'productiva' ? 'Productiva' : 'No productiva';
        $descripcion = htmlspecialchars($app['descripcion'] ?? '');
        $respuestas = (int)$app['respuestas'];
        $estado = $app['activo'] ? 'Activa' : 'Inactiva';
        $id = (int)$app['id'];
        echo '<tr>';
        echo '<td>'.$nombre.'</td>';
        echo '<td>'.$clasificacion.'</td>';
        echo '<td>'.$descripcion.'</td>';
        echo '<td>'.$respuestas.'</td>';
        echo '<td>'.$estado.'</td>';
        echo '<td>';
        echo '<a href="formulario.php?id='.$id.'">Editar</a> | ';
        echo '<a href="borrar.php?id='.$id.'">Desactivar</a>';
        echo '</td>';
        echo '</tr>';
    }
    ?>
</table>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
