<?php
function db()
{
    $localh = 'localhost';
    $based = 'encuesta_moviles';
    $usuario = 'root';
    $pass = '';

    return new PDO(
        "mysql:host=$localh;dbname=$based;charset=utf8mb4",
        $usuario,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
}
?>
