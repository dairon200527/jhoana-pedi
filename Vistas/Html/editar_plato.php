<?php
require_once __DIR__ . "/../../Controlador/PlatoControlador.php";

// Instanciamos el controlador
$controlador = new PlatoControlador();

// Verificamos si viene el ID por GET
if (!isset($_GET['id'])) {
    header("Location: Vista_Platos.php");
    exit;
}

$id = $_GET['id'];

// Obtenemos todos los platos
$platos = $controlador->listarPlatos();
$plato = null;

foreach ($platos as $p) {
    if ($p['id_producto'] == $id) {
        $plato = $p;
        break;
    }
}

if (!$plato) {
    echo "Plato no encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Plato</title>
    <link rel="stylesheet" href="../css/formulario_platos.css">
</head>
<body>

<h2>Editar Plato</h2>

<form action="/restaurante_php/Controlador/PlatoControlador.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?php echo $plato['id_producto']; ?>">

    <label>Nombre:
        <input type="text" name="Nombre" value="<?php echo htmlspecialchars($plato['Nombre']); ?>" required>
    </label>
    <br>

    <label>Precio:
        <input type="text" name="Precio" value="<?php echo htmlspecialchars($plato['Precio']); ?>" required>
    </label>
    <br>

    <label>Costo:
        <input type="text" name="Costo" value="<?php echo htmlspecialchars($plato['Costo']); ?>" required>
    </label>
    <br>

    <label>Descripción:
        <input type="text" name="descripcion" value="<?php echo htmlspecialchars($plato['descripcion']); ?>" required>
    </label>
    <br>

    <label>Imagen Actual:<br>
        <?php if (!empty($plato['imagen'])): ?>
            <img src="../Img/<?php echo $plato['imagen']; ?>" width="120">
        <?php else: ?>
            No hay imagen
        <?php endif; ?>
    </label>
    <br><br>

    <label>Cambiar Imagen:
        <input type="file" name="imagen" accept="image/*">
    </label>

    <input type="hidden" name="imagen_actual" value="<?php echo $plato['imagen']; ?>">

    <br><br>
    <button type="submit">Actualizar Plato</button>
</form>

</body>
</html>
