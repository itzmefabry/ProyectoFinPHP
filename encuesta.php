<?php
require_once 'auten.php';

// Solo pueden entrar los usuarios
poner_rol('usuario');
$usu = usuario();

// Traer las apps activas de la base de datos
$conexion = db();
$consulta = $conexion->query('SELECT id, nombre, categoria FROM apps WHERE activo = 1 ORDER BY nombre');
$apps = $consulta->fetchAll();

$error = '';

// Revisar si se envió el formulario
if (metodraro()) {

    // Obtener la edad
    if (isset($_POST['edad'])) {
        $edad = (int)$_POST['edad'];
    } else {
        $edad = 0;
    }

    // Obtener las horas
    if (isset($_POST['horas'])) {
        $horas = $_POST['horas'];
    } else {
        $horas = array();
    }

    // Validar la edad
    if ($edad < 1 || $edad > 120) {
        $error = 'Ingresa una edad válida.';
    } else {
        $correcto = true;

        // Validar todas las horas antes de guardar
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

            // Hacer que los errores de la base de datos devuelvan false
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);

            // Iniciar la transacción (se guarda todo o nada)
            if (!$pdo->beginTransaction()) {
                $correcto = false;
            }

            // Guardar la encuesta
            if ($correcto) {
                $stmt = $pdo->prepare('INSERT INTO encuesta (idUsuario, edad) VALUES (?, ?)');

                if (!$stmt || !$stmt->execute(array($usu['id'], $edad))) {
                    $correcto = false;
                }
            }

            // Preparar la consulta para las respuestas
            if ($correcto) {
                $idEncuesta = $pdo->lastInsertId();
                $respuesta = $pdo->prepare('INSERT INTO respuesta (idEncuesta, idApp, horasDia) VALUES (?, ?, ?)');

                if (!$respuesta) {
                    $correcto = false;
                }
            }

            // Guardar las respuestas
            if ($correcto) {
                foreach ($apps as $app) {
                    $idApp = (int)$app['id'];

                    if (isset($horas[$idApp])) {
                        $valor = (float)$horas[$idApp];
                    } else {
                        $valor = 0;
                    }

                    // Solo guardar las apps que sí se usan
                    if ($valor > 0) {
                        if (!$respuesta->execute(array($idEncuesta, $idApp, $valor))) {
                            $correcto = false;
                            break;
                        }
                    }
                }
            }

            // Confirmar los cambios
            if ($correcto) {
                $correcto = $pdo->commit();
            }

            // Si algo falló, deshacer los cambios
            if (!$correcto && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
        if ($correcto) {
            // Regresar al inicio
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
// Mostrar el error si existe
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