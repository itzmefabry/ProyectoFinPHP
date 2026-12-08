<?php
require_once 'funcions.php';

$_SESSION = [];
//Destruyelasesion
session_destroy();
mandar('login.php');

?>