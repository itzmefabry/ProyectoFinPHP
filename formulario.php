<?php
require_once 'auten.php';
poner_rol('admin');
$id = (int)($_GET['id'] ?? 0);
$neim = '';
$categoria = 'productiva';
$descripcion = '';
$activo = 1;

if( $id > 0 ) {
    $stmt = db()->prepare('SELECT * FROM apps WHERE id = ?');
    $stmt->execute([$id]);
    $app = $stmt->fetch();
    if( !$app ) { 
        echo 'La aplicación no existe.'; 
        exit; 
    }
    $neim = $app['nombre'];
    $categoria = $app['categoria'];
    $descripcion = $app['descripcion'] ?? '';
    $activo = (int)$app['activo'];
}

if( metodraro() ) {
    $neim = trim($_POST['nombre'] ?? '');
    $categoria = $_POST['categoria'] ?? 'productiva';
    $descripcion = trim($_POST['descripcion'] ?? '');
    $activo = isset($_POST['activo']) ? 1 : 0;
    if( $neim === '' || !in_array($categoria, ['productiva', 'no_productiva'], true) ) {
        $error = 'Escribe un nombre y selecciona una clasificación válida.';
    } 
    else {
        if( $id > 0 ) {
            $stmt = db()->prepare('UPDATE apps SET nombre = ?, categoria = ?, descripcion = ?, activo = ? WHERE id = ?');
            $stmt->execute([$neim, $categoria, $descripcion ?: null, $activo, $id]);
        } 
        else {
            $stmt = db()->prepare('INSERT INTO apps (nombre, categoria, descripcion, activo) VALUES (?, ?, ?, ?)');
            $stmt->execute([$neim, $categoria, $descripcion ?: null, $activo]);
        }
        mandar('apps.php');
    }
}
?>

<link rel="stylesheet" href="estilos.css">
<p><a href="apps.php">Volver</a></p>

<?php
echo "<h1>".($id > 0 ? 'Editar aplicación' : 'Nueva aplicación')."</h1>";

if( !empty($error) ) {
    echo "<p>" . htmlspecialchars($error) . "</p>";
}

echo "<form method='post'>";
echo "<p>Nombre: <input type='text' name='nombre' value='".htmlspecialchars($neim)."' required></p>";

echo "<p>Clasificación:</p>";
echo "<select name='categoria'>";
echo "<option value='productiva' ".($categoria === 'productiva' ? 'selected' : '').">Productiva</option>";
echo "<option value='no_productiva' ".($categoria === 'no_productiva' ? 'selected' : '').">No productiva</option>";
echo "</select>";

echo "<p>Descripción: <textarea name='descripcion' rows='3'>".htmlspecialchars($descripcion)."</textarea></p>";
echo "<p><input type='checkbox' name='activo' value='1' ".($activo ? 'checked' : '')."> Aplicación activa</p>";
echo "<p><button type='submit'>Guardar aplicación</button> <a href='apps.php'>Cancelar</a></p>";
echo "</form>";
?>
