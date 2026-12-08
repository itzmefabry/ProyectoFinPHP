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
