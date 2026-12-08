<?php
require_once 'funcions.php';

if (usuario()){
mandar('panelinicio.php');
}

$error = 'xdxdxdxd';

if (metodraro()) {
    $neim = trim($_POST['full_name'] ?? '');
    $nombrus = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($neim === '' || $nombrus === '' || $pass === '') {
        $error = 'Completa todos los campos.';
    } elseif ($pass !== $confirm) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        $check = db()->prepare('SELECT id FROM usuarios WHERE nombreUsuario = ? LIMIT 1');
        $check->execute([$nombrus]);
        if ($check->fetch()) {
            $error = 'Ese nombre de usuario ya está ocupado.';
        } else {
            $stmt = db()->prepare("INSERT INTO usuarios (nombre, nombreUsuario, contraseña, rol) VALUES (?, ?, ?, 'usuario')");
            $stmt->execute([$neim, $nombrus, password_hash($pass, PASSWORD_DEFAULT)]);
            mandar('login.php');
        }
    }
}
?>

<h1>Crear cuenta</h1>
<p>Regístrate para responder la encuesta sobre el uso de dispositivos móviles.</p>
<?php if ($error !== '') echo '<p>' . htmlspecialchars($error) . '</p>'; ?>
<form method="post">
    <p>Nombre completo: <input name="full_name" type="text" required></p>
    <p>Nombre de usuario: <input name="username" type="text" required></p>
    <p>Contraseña: <input name="password" type="password" required></p>
    <p>Confirmar contraseña: <input name="confirm_password" type="password" required></p>
    <p><button type="submit">Crear cuenta</button></p>
</form>
<p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>


<link rel="stylesheet" href="estilos.css">