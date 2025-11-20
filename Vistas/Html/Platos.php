<?php
require_once __DIR__ . "/../../Controlador/PlatoControlador.php";

// Instanciamos el controlador
$controlador = new PlatoControlador();

// Procesar registro si se envía POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'registrar') {

    $Nombre = $_POST['Nombre'];
    $Precio = $_POST['Precio'];
    $Costo = $_POST['Costo'];
    $Descripcion = $_POST['Descripcion'];
    $img = null;

    // Si se sube imagen
    if (!empty($_FILES['img']['name'])) {

        $imgNombre = basename($_FILES['img']['name']);
        $carpetaDestino = __DIR__ . "/../Img/platos/";

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        $rutaFinal = $carpetaDestino . $imgNombre;

        move_uploaded_file($_FILES['img']['tmp_name'], $rutaFinal);

        $img = $imgNombre;
    }

    // Registrar plato EN EL CONTROLADOR
    $controlador->registrar($Nombre, $Precio, $Costo, $Descripcion, $img);

    // Redirigir para evitar reenvío del formulario
    header("Location: Vista_Platos.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar Platos</title>
    <link rel="stylesheet" href="../css/formulario_platos.css">
</head>
<body>
    <h2>Ingresar nuevo plato</h2>

    <form action="../../Controlador/PlatoControlador.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="accion" value="registrar">

    <label>Nombre:
        <input type="text" name="Nombre" required>
    </label>

    <label>Precio:
        <input type="text" name="Precio" required>
    </label>

    <label>Costo:
        <input type="text" name="Costo" required>
    </label>

    <label>Descripción:
        <textarea name="descripcion" required></textarea>
    </label>

    <label>Imagen:
        <input type="file" name="imagen" accept="image/*">
    </label>

    <button type="submit">Registrar Plato</button>
</form>

</body>
</html>
