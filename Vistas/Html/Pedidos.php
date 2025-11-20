<?php
session_start();
require_once __DIR__ . '/../../Controlador/PedidoControlador.php';
$control = new PedidoControlador();

// Traer todos los pedidos
$pedidos = $control->pedido->obtenerPedidos();

// Registrar pedido si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'registrar') {
    // Para pruebas usamos valores predeterminados si no se envían
    $idMesa = $_POST['idMesa'] ?? null;
    if ($idMesa == 0) $idMesa = null;
    $idUsuario = $_POST['idUsuario'] ?? 1;
    $total = $_POST['total'] ?? 0;

    // Registrar pedido
    $idPedido = $control->pedido->registrarPedido($idMesa, $idUsuario, $total);

    // Si quieres, aquí podrías agregar detalles (productos/cantidad) dinámicamente
    // Por ejemplo:
    // $control->pedido->agregarDetalle($idPedido, $idProducto, $cantidad, $precio);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pedidos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-5">

  <h2 class="mb-4">Registrar Nuevo Pedido</h2>
  <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
      <input type="hidden" name="accion" value="registrar">

      <div class="mb-3">
        <label for="idMesa" class="form-label">Mesa</label>
        <input type="number" class="form-control" id="idMesa" name="idMesa" value="1" required>
      </div>

      <div class="mb-3">
        <label for="idUsuario" class="form-label">Usuario</label>
        <input type="number" class="form-control" id="idUsuario" name="idUsuario" value="1" required>
      </div>

      <div class="mb-3">
        <label for="total" class="form-label">Total</label>
        <input type="number" step="0.01" class="form-control" id="total" name="total" required>
      </div>

      <div class="mb-3">
        <label for="productos" class="form-label">Productos (nombre - cantidad)</label>
        <textarea class="form-control" id="productos" name="productos" rows="3" placeholder="Ej: Pizza - 2"></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Registrar Pedido</button>
  </form>

  <hr class="my-5">

  <h2 class="mb-4">Pedidos Registrados</h2>
  <table class="table table-bordered">
      <thead>
          <tr>
              <th>ID Pedido</th>
              <th>Mesa</th>
              <th>Usuario</th>
              <th>Total</th>
              <th>Estado</th>
              <th>Fecha</th>
              <th>Acciones</th>
          </tr>
      </thead>
      <tbody>
      <?php foreach($pedidos as $p): ?>
          <tr>
              <td><?= $p['id_pedido'] ?></td>
              <td><?= $p['id_mesa'] ?></td>
              <td><?= $p['id_usuario'] ?></td>
              <td>$<?= number_format($p['total'], 2) ?></td>
              <td><?= $p['estado'] ?></td>
              <td><?= $p['fecha'] ?></td>
              <td>
                  <?php if($p['estado'] != 'Entregado'): ?>
                  <form method="POST" style="display:inline-block;">
                      <input type="hidden" name="accion" value="cambiarEstado">
                      <input type="hidden" name="idPedido" value="<?= $p['id_pedido'] ?>">
                      <input type="hidden" name="estado" value="Entregado">
                      <button type="submit" class="btn btn-sm btn-success">Entregado</button>
                  </form>
                  <?php else: ?>
                    <span class="text-success fw-bold">Entregado</span>
                  <?php endif; ?>
              </td>
          </tr>
      <?php endforeach; ?>
      </tbody>
  </table>

</div>
</body>
</html>
