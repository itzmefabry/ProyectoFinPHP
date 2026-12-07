<?php
require_once 'funcions.php';

function loguearse()
{
    if( !usuario() ) 
        mandar('login.php');
}

function poner_rol($rol)
{
    loguearse();
    if( usuario()['rol'] !== $rol ) 
        mandar('panelinicio.php');
}
?>
