<?php
require_once 'auten.php';
poner_rol('admin');
$id = (int)($_GET['id'] ?? 0);
$neim = '';
$cate = 'productiva';
$descrip = '';
$activo = 1;

if( $id > 0 ) {
    $stmt = db()->prepare('SELECT * FROM apps WHERE id = ?');
    $stmt->execute([$id]);
    $ap_act = $stmt->fetch();
    if( !$ap_act ) { 
        echo 'La aplicación no existe.'; 
        exit; 
    }
    $neim = $ap_act['nombre'];
    $cate = $ap_act['categoria'];
    $descrip = $ap_act['descripcion'] ?? '';
    $activo = (int)$ap_act['activo'];
}

if( metodraro() ) {
    $neim = trim($_POST['nombre'] ?? '');
    $cate = $_POST['categoria'] ?? 'productiva';
    $descrip = trim($_POST['descripcion'] ?? '');
    $activo = isset($_POST['activo']) ? 1 : 0;
    if( $neim === '' || !in_array($cate, ['productiva', 'no_productiva'], true) ) {
        $error = 'Escribe un nombre y selecciona una clasificación válida.';
    } 
    else {
        if( $id > 0 ) {
            $stmt = db()->prepare('UPDATE apps SET nombre = ?, categoria = ?, descripcion = ?, activo = ? WHERE id = ?');
            $stmt->execute([$neim, $cate, $descrip ?: null, $activo, $id]);
        } 
        else {
            $stmt = db()->prepare('INSERT INTO apps (nombre, categoria, descripcion, activo) VALUES (?, ?, ?, ?)');
            $stmt->execute([$neim, $cate, $descrip ?: null, $activo]);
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
    echo "<p>".htmlspecialchars($error)."</p>";
}

echo "<form method='post'>";
echo "<p>Nombre: <input type='text' name='nombre' value='".htmlspecialchars($neim)."' required></p>";

echo "<p>Clasificación:</p>";
echo "<select name='categoria'>";
echo "<option value='productiva' ".($cate === 'productiva' ? 'selected' : '').">Productiva</option>";
echo "<option value='no_productiva' ".($cate === 'no_productiva' ? 'selected' : '').">No productiva</option>";
echo "</select>";

echo "<p>Descripción: <textarea name='descripcion' rows='3'>".htmlspecialchars($descrip)."</textarea></p>";
echo "<p><input type='checkbox' name='activo' value='1' ".($activo ? 'checked' : '')."> Aplicación activa</p>";
echo "<p><button type='submit'>Guardar aplicación</button> <a href='apps.php'>Cancelar</a></p>";
echo "</form>";
?>


<button onclick="abrir()">☰</button>

<div id="menu" data-rol="<?= usuario()['rol'] ?>">
  <a href="panelinicio.php">Inicio</a>
  <a href="cerrarsesion.php">Salir</a>
</div>

<script src="menu.js"></script>
