<?php
require_once __DIR__ . "/../../Controlador/PlatoControlador.php";


// Instanciamos el controlador
$controlador = new PlatoControlador();

// Obtenemos todos los platos
$platos = $controlador->listarPlatos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Platos</title>
    <link rel="stylesheet" href="../css/ver_platos.css">
</head>
<body>
    <h2>Lista de Platos</h2>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Costo</th>
                <th>Descripción</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($platos)): ?>
                <?php foreach ($platos as $plato): ?>
                    <tr>
                        <td><?php echo $plato['id_producto']; ?></td>
                        <td><?php echo htmlspecialchars($plato['Nombre']); ?></td>
                        <td><?php echo htmlspecialchars($plato['Precio']); ?></td>
                        <td><?php echo htmlspecialchars($plato['Costo']); ?></td>
                        <td><?php echo htmlspecialchars($plato['descripcion']); ?></td>
                        <td>
                            <?php if ($plato['imagen']): ?>
                                <img src="/restaurante_php/Vistas/Img/platos/<?php echo $plato['imagen']; ?>" alt="Plato" style="width:200px;height:200px;">


                            <?php else: ?>
                                Sin imagen
                            <?php endif; ?>
                        </td>
                       <td>
                        <div class="acciones">
                            <a href="editar_plato.php?id=<?php echo $plato['id_producto']; ?>" class="btn-editar">Editar</a>
                            <form action="../../Controlador/PlatoControlador.php" method="POST" class="inline-form">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?php echo $plato['id_producto']; ?>">
                                <button type="submit" class="btn-eliminar" onclick="return confirm('¿Desea eliminar este plato?')">Eliminar</button>
                            </form>
                        </div>
                    </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No hay platos registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <br>
    <div class="nuevo-plato">
        <a href="Platos.php" class="btn-agregar">Agregar Nuevo Plato</a>
    </div>

    <div class="nuevo-plato">
        <a href="perfil.php" class="btn-agregar">Atras</a>
    </div>


</body>
</html>
