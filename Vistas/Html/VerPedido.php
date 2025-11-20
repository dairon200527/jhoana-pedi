<?php
require_once __DIR__ . '/../../Controlador/PedidoControlador.php';
$control = new PedidoControlador();

$id = $_GET["id"];
$detalle = $control->pedido->obtenerDetalle($id);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Pedido</title>
</head>
<body>

<h1>Detalle del Pedido #<?= $id ?></h1>

<table border="1" cellpadding="8" cellspacing="0" width="70%">
    <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
    </tr>

    <?php foreach ($detalle as $d): ?>
    <tr>
        <td><?= $d["Nombre"] ?></td>
        <td><?= $d["cantidad"] ?></td>
        <td>$<?= number_format($d["precio"], 2) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<a href="Pedidos.php">Volver</a>

</body>
</html>
