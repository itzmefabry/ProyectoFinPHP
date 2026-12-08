<?php
require_once 'auten.php';
loguearse();
$usu = usuario();
$admin = ($usu['rol'] === 'admin');

if ($admin) {
    $pdo = db();
    $appsActivas = $pdo->query('SELECT COUNT(*) FROM apps WHERE activo = 1')->fetchColumn();
    $usuariosActivos = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'usuario' AND activo = 1")->fetchColumn();
    $encuestas = $pdo->query('SELECT COUNT(*) FROM encuesta')->fetchColumn();
    $respuestas = $pdo->query('SELECT COUNT(*) FROM respuesta')->fetchColumn();
    $recientes = $pdo->query('SELECT e.id, e.edad, e.encuestafecha, u.nombre FROM encuesta e LEFT JOIN usuarios u ON u.id = e.idUsuario ORDER BY e.encuestafecha DESC LIMIT 5')->fetchAll();
} else {
    $stmt = db()->prepare('SELECT COUNT(*) FROM encuesta WHERE idUsuario = ?');
    $stmt->execute([$usu['id']]);
    $encuestas = $stmt->fetchColumn();
    $appsActivas = db()->query('SELECT COUNT(*) FROM apps WHERE activo = 1')->fetchColumn();
}
?>
<link rel="stylesheet" href="estilos.css">
<p><a href="cerrarsesion.php" class="button">Cerrar sesión</a></p>
<?php if ($admin): ?>
<h1>Resumen general</h1>
<p>Administra las aplicaciones y revisa los hábitos reportados.</p>
<h2>Estadísticas</h2>
<p>Aplicaciones activas: <?= (int)$appsActivas ?></p>
<p>Encuestados: <?= (int)$usuariosActivos ?></p>
<p>Encuestas recibidas: <?= (int)$encuestas ?></p>
<p>Respuestas de uso: <?= (int)$respuestas ?></p>
<h2>Accesos rápidos</h2>
<p><a href="apps.php">Gestionar aplicaciones</a></p>
<p><a href="reportes.php">Ver reportes</a></p>
<h2>Encuestas recientes</h2>
<table border="1">
<tr><th>Encuestado</th><th>Edad</th><th>Fecha de envío</th></tr>
<?php foreach ($recientes as $row): ?>
<tr>
<td><?= htmlspecialchars($row['nombre'] ?? 'Usuario eliminado') ?> (Folio #<?= (int)$row['id'] ?>)</td>
<td><?= (int)$row['edad'] ?> años</td>
<td><?= date('d/m/Y H:i', strtotime($row['encuestafecha'])) ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php else: ?>
<h1>Hola, <?= htmlspecialchars($usu['nombre']) ?>.</h1>
<p>Ayúdanos a conocer cuánto tiempo pasas en tu celular.</p>
<p><a href="encuesta.php" class="button button-primary">Responder encuesta</a></p>
<h2>Tu participación</h2>
<p>Has enviado <?= (int)$encuestas ?> encuesta(s).</p>
<p>Catálogo actual: <?= (int)$appsActivas ?> aplicaciones activas.</p>
<?php endif; ?>
