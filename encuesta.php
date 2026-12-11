<?php
require_once 'auten.php';

poner_rol('usuario');
$usu = usuario();

$conexion = db();
$consulta = $conexion->query('SELECT id, nombre, categoria FROM apps WHERE activo = 1 ORDER BY nombre');
$apps = $consulta->fetchAll();

$error = '';

if (metodraro()) {

    if (isset($_POST['edad'])) {
        $edad = (int)$_POST['edad'];
    } else {
        $edad = 0;
    }

    if (isset($_POST['horas'])) {
        $horas = $_POST['horas'];
    } else {
        $horas = array();
    }

    if ($edad < 1 || $edad > 120) {
        $error = 'Ingresa una edad válida.';
    } else {
        $correcto = true;

        foreach ($apps as $app) {
            $idApp = (int)$app['id'];

            if (isset($horas[$idApp])) {
                $valor = (float)$horas[$idApp];
            } else {
                $valor = 0;
            }

            if ($valor < 0 || $valor > 24) {
                $correcto = false;
            }
        }

        if ($correcto) {
            $pdo = db();

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);


            if (!$pdo->beginTransaction()) {
                $correcto = false;
            }

            if ($correcto) {
                $stmt = $pdo->prepare('INSERT INTO encuesta (idUsuario, edad) VALUES (?, ?)');

                if (!$stmt || !$stmt->execute(array($usu['id'], $edad))) {
                    $correcto = false;
                }
            }

            if ($correcto) {
                $idEncuesta = $pdo->lastInsertId();
                $respuesta = $pdo->prepare('INSERT INTO respuesta (idEncuesta, idApp, horasDia) VALUES (?, ?, ?)');

                if (!$respuesta) {
                    $correcto = false;
                }
            }

            if ($correcto) {
                foreach ($apps as $app) {
                    $idApp = (int)$app['id'];

                    if (isset($horas[$idApp])) {
                        $valor = (float)$horas[$idApp];
                    } else {
                        $valor = 0;
                    }

                    if ($valor > 0) {
                        if (!$respuesta->execute(array($idEncuesta, $idApp, $valor))) {
                            $correcto = false;
                            break;
                        }
                    }
                }
            }

            if ($correcto) {
                $correcto = $pdo->commit();
            }

            if (!$correcto && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
        if ($correcto) {
            mandar('panelinicio.php');
        } else {
            $error = 'No se pudo guardar la encuesta. Verifica los datos e inténtalo de nuevo.';
        }
    }
}
?>
<link rel="stylesheet" href="estilos.css">

<p><a href="panelinicio.php">Volver al inicio</a></p>

<h1>Encuesta de hábitos digitales</h1>
<p>Responde con aproximaciones de un día habitual.</p>

<?php

if ($error != '') {
    echo '<p>' . ($error) . '</p>';
}
?>

<form method="post">
    <h2>1. Sobre ti</h2>
    <p>¿Cuántos años tienes? <input name="edad" type="number" min="1" max="120" required> años</p>

    <h2>2. Tiempo de uso por aplicación</h2>
    <p>Escribe las horas aproximadas por día (deja en 0 las que no uses).</p>

    <?php
    foreach ($apps as $app) {
        $nombre = ($app['nombre']);
        $idApp = (int)$app['id'];

        if ($app['categoria'] === 'productiva') {
            $tipo = 'Productiva';
        } else {
            $tipo = 'No productiva';
        }

        echo '<p>' . $nombre . ' (' . $tipo . '): ';
        echo '<input type="number" step="0.5" min="0" max="24" name="horas[' . $idApp . ']" value="0"> horas</p>';
    }
    ?>

    <p><button type="submit">Enviar encuesta</button></p>
</form>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
