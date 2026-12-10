<?php
    require_once 'auten.php';
    loguearse();
    $usu = usuario();
    $mensaje = '';
    if( metodraro() ) {
        $actual = $_POST['current_password'] ?? '';
        $nueva = $_POST['new_password'] ?? '';
        $confirmar = $_POST['confirm_password'] ?? '';
        $stmt = db()->prepare('SELECT contraseña FROM usuarios WHERE id = ?');
        $stmt->execute([$usu['id']]);
        $hash = $stmt->fetchColumn();
        if( $hash && password_verify($actual, $hash) && $nueva !== '' && $nueva === $confirmar ) {
            $update = db()->prepare('UPDATE usuarios SET contraseña = ? WHERE id = ?');
            $update->execute([password_hash($nueva, PASSWORD_DEFAULT), $usu['id']]);
            $mensaje = 'Tu contraseña fue actualizada correctamente.';
        } 
        else {
            $mensaje = 'La contraseña actual no es correcta o las nuevas no coinciden.';
        }
    }
?>
<link rel="stylesheet" href="estilos.css">
<p><a href="panelinicio.php">Volver al inicio</a></p>
<h1>Tu cuenta</h1>
<p>Actualiza tu contraseña de acceso.</p>
<?php 
    if( $mensaje !== '' ) 
        echo '<p>'.htmlspecialchars($mensaje).'</p>'; 
?>
<h2>Cambiar contraseña</h2>
<form method="post">
    <p>Contraseña actual: <input name="current_password" type="password" required></p>
    <p>Nueva contraseña: <input name="new_password" type="password" required></p>
    <p>Confirmar nueva contraseña: <input name="confirm_password" type="password" required></p>
    <p><button type="submit">Actualizar contraseña</button> <a href="panelinicio.php">Cancelar</a></p>
</form>
