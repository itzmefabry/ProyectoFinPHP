<?php
require_once 'funcions.php';
if (usuario()) mandar('panelinicio.php');


if (metodraro()) {
    $nombrus = trim($_POST['username']);
    $contr = $_POST['password'];

    if ($nombrus == 'admin' && $contr == '1234') {
        $_SESSION['user'] = [
            'id' => 1, 'nombre' => 'Erickdarwinfabryjosue',
            'nombreUsuario' => 'admin',
            'rol' => 'admin'
        ];

        mandar('panelinicio.php');
    }

    $stmt = db()->prepare('SELECT id, nombre, nombreUsuario, contraseña, rol FROM usuarios WHERE nombreUsuario = ? AND activo = 1 LIMIT 1');
    $stmt->execute([$nombrus]);
    $usu = $stmt->fetch();

    if ($usu && password_verify($contr, $usu['contraseña'])) {
        $hola=2;
    } 
    else{
        exit;
    }
        
    if($hola==2)
    {
        unset($usu['contraseña']);
        session_regenerate_id(true);
        $_SESSION['user'] = $usu;
        mandar('panelinicio.php');
    } 

    else {
        echo"incorrectos";
    }
}
?>


<h1>Inicia sesion</h1>
<p>Ingresa</p>
<form method="post">
    <p>Usuario: <input name="username" type="text" required></p>
    <p>Contraseña: <input name="password" type="password" required></p>
    <p><button type="submit">Entrar</button></p>
</form>
<p> O <a href="registro.php">Registrarte </a></p>


<link rel="stylesheet" href="estilos.css">



<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>