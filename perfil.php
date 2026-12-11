<?php
    require_once 'auten.php';
    loguearse();
    $usu = usuario();
    $msj = '';
    if( metodraro() ) {
        $actual = $_POST['contra_act'] ?? '';
        $nueva = $_POST['new_password'] ?? '';
        $confirmar = $_POST['confirmar_cont'] ?? '';
        $stmt = db()->prepare('SELECT contraseña FROM usuarios WHERE id = ?');
        $stmt->execute([$usu['id']]);
        $hash = $stmt->fetchColumn();
        if( $hash && password_verify($actual, $hash) && $nueva !== '' && $nueva === $confirmar ) {
            $upd = db()->prepare('UPDATE usuarios SET contraseña = ? WHERE id = ?');
            $upd->execute([password_hash($nueva, PASSWORD_DEFAULT), $usu['id']]);
            $msj = 'Tu contraseña fue actualizada correctamente';
        } 
        else {
            $msj = 'Contraseña incorrecta';
        }
    }
?>
<link rel="stylesheet" href="estilos.css">
<p><a href="panelinicio.php">Volver al inicio</a></p>
<h1>Tu cuenta</h1>
<p>Actualiza tu contraseña</p>
<?php 
    if( $msj !== '' ) 
        echo '<p>'.htmlspecialchars($msj).'</p>'; 
?>
<h2>Cambiar contraseña</h2>
<form method="post">
    <p>Contraseña actual: <input name="contra_act" type="password" required></p>
    <p>Nueva contraseña: <input name="new_password" type="password" required></p>
    <p>Confirmar nueva contraseña: <input name="confirmar_cont" type="password" required></p>
    <p><button type="submit">Actualizar contraseña</button> <a href="panelinicio.php">Cancelar</a></p>
</form>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
