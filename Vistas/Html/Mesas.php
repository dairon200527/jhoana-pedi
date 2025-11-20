<?php
require_once __DIR__ . "/../../Controlador/MesasControlador.php";
$control = new MesasControlador();

if (isset($_POST['registrar'])) {
    $numero = $_POST['numero'];
    $capacidad = $_POST['capacidad'];
    $ubicacion = $_POST['ubicacion'];

    $control->registrarMesa($numero, $capacidad, $ubicacion);
}

if (isset($_POST['actualizar_estado'])) {
    $id = $_POST['id_mesa'];
    $estado = $_POST['estado'];
    $control->actualizarEstado($id, $estado);
}

if (isset($_POST['eliminar'])) {
    $id = $_POST['id_mesa'];
    $control->eliminarMesa($id);
}

$mesas = $control->listarMesas();
?>

<h1>Gestión de Mesas</h1>
<link rel="stylesheet" href="../css/mesas.css">

<!-- Registrar Mesa -->
<form method="POST">
    <input type="number" name="numero" placeholder="Número de Mesa" required>
    <input type="number" name="capacidad" placeholder="Capacidad" required>
    <input type="text" name="ubicacion" placeholder="Ubicación" required>
    <button type="submit" name="registrar">Registrar Mesa</button>
</form>

<!-- Tabla de Mesas -->
<table border="1">
    <tr>
        <th>ID</th>
        <th>Número</th>
        <th>Capacidad</th>
        <th>Ubicación</th>
        <th>Estado</th>
        <th>Actualizar Estado</th>
        <th>Eliminar</th>
    </tr>
    <?php foreach ($mesas as $m): ?>
    <tr>
        <td><?= $m['id_mesa'] ?></td>
        <td><?= $m['numero_mesa'] ?></td>
        <td><?= $m['capacidad'] ?></td>
        <td><?= $m['ubicacion'] ?></td>
        <td><?= $m['estado'] ?></td>
        <td>
            <form method="POST">
                <input type="hidden" name="id_mesa" value="<?= $m['id_mesa'] ?>">
                <select name="estado">
                    <option value="disponible">Disponible</option>
                    <option value="ocupada">Ocupada</option>
                    <option value="mantenimiento">Mantenimiento</option>
                </select>
                <button type="submit" name="actualizar_estado">Actualizar</button>
            </form>
        </td>
        <td>
            <form method="POST">
                <input type="hidden" name="id_mesa" value="<?= $m['id_mesa'] ?>">
                <button type="submit" name="eliminar">Eliminar</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
