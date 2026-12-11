<?php
require_once 'auten.php';
loguearse();
$usu = usuario();
$admin = ($usu['rol'] === 'admin');

if( $admin ) {
    $pdo = db();
    $appsActivas = $pdo->query('SELECT COUNT(*) FROM apps WHERE activo = 1')->fetchColumn();
    $usuariosActivos = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'usuario' AND activo = 1")->fetchColumn();
    $encuestas = $pdo->query('SELECT COUNT(*) FROM encuesta')->fetchColumn();
    $respuestas = $pdo->query('SELECT COUNT(*) FROM respuesta')->fetchColumn();
    $recientes = $pdo->query('SELECT e.id, e.edad, e.encuestafecha, u.nombre FROM encuesta e LEFT JOIN usuarios u ON u.id = e.idUsuario ORDER BY e.encuestafecha DESC LIMIT 5')->fetchAll();
} 
else {
    $stmt = db()->prepare('SELECT COUNT(*) FROM encuesta WHERE idUsuario = ?');
    $stmt->execute([$usu['id']]);
    $encuestas = $stmt->fetchColumn();
    $appsActivas = db()->query('SELECT COUNT(*) FROM apps WHERE activo = 1')->fetchColumn();
}
?>
<link rel="stylesheet" href="estilos.css">
<p><a href="cerrarsesion.php" class="button">Cerrar sesión</a></p>
<?php
if( $admin ) {
    echo "<h1>Resumen general</h1>";
    echo "<p>Administra las aplicaciones y revisa los hábitos reportados.</p>";
    echo "<h2>Estadísticas</h2>";
    echo "<p>Aplicaciones activas: ".(int)$appsActivas."</p>";
    echo "<p>Encuestados: ".(int)$usuariosActivos."</p>";
    echo "<p>Encuestas recibidas: ".(int)$encuestas."</p>";
    echo "<p>Respuestas de uso: ".(int)$respuestas."</p>";
    echo "<h2>Accesos rápidos</h2>";
    echo "<p><a href='apps.php'>Gestionar aplicaciones</a></p>";
    echo "<p><a href='reportes.php'>Ver reportes</a></p>";
    echo "<h2>Encuestas recientes</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Encuestado</th><th>Edad</th><th>Fecha de envío</th></tr>";

    foreach( $recientes as $fila ) {
        echo "<tr>";
        echo "<td>".$fila['nombre'] ?? '(sin nombre)'."</td>";
        echo "<td>".(int)$fila['edad'] . " años</td>";
        echo "<td>".date('d/m/Y H:i', strtotime($fila['encuestafecha']))."</td>";
        echo "<tr>";
    }

    echo "</table>";
} 
else {
    echo "<h1>Hola, ".$usu['nombre'].".</h1>";
    echo "<p>Ayúdanos a conocer cuánto tiempo pasas en tu celular.</p>";
    echo "<p><a href='encuesta.php' class='button button-primary'>Responder encuesta</a></p>";
    echo "<h2>Tu participación</h2>";
    echo "<p>Has enviado ".(int)$encuestas." encuesta(s).</p>";
    echo "<p>Catálogo actual: ".(int)$appsActivas." aplicaciones activas.</p>";
}
?>

<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
