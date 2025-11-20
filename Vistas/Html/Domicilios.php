<?php
session_start();
require_once __DIR__ . '/../../Controlador/DomicilioControlador.php';
$control = new DomicilioControlador();

// Traer todos los domicilios registrados
$doms = $control->dom->obtenerTodos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Domicilios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
@import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg">
  <div class="container-fluid d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
      <a class="navbar-brand" href="#"><img src="../Img/Logo_Restaurante_Circular_Blanco_y_Negro-removebg-preview.png" alt="Logo" style="width:70px;" class="rounded-pill"></a>
      <span class="fw-bold fs-3 text-white" style="font-family: 'Bebas Neue', sans-serif;">Delicia Urbana</span>
    </div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="menuNav">
      <ul class="navbar-nav gap-3">
        <li class="nav-item"><a class="nav-link active" href="./Inicio.html">Inicio</a></li>
        <li class="nav-item"><a class="nav-link active" href="./Menu.html">Menú</a></li>
        <li class="nav-item"><a class="nav-link active" href="./Nosotros.html">Nosotros</a></li>
        <li class="nav-item"><a class="nav-link active" href="./Contacto.html">Contacto</a></li>
        <li class="nav-item"><a class="nav-link active" href="./reserva.html">Reserva</a></li>
        <li class="nav-item"><a class="nav-link active" href="./Domicilios.php">Domicilios</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">

  <h2 class="mb-4">Registrar Nuevo Domicilio</h2>

  <!-- Formulario POST al controlador -->
  <form action="../../Controlador/DomicilioControlador.php" method="POST">
    <input type="hidden" name="accion" value="registrar">

    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre completo</label>
      <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>

    <div class="mb-3">
      <label for="direccion" class="form-label">Dirección</label>
      <input type="text" class="form-control" id="direccion" name="direccion" required>
    </div>

    <button type="submit" class="btn btn-primary">Guardar domicilio</button>
  </form>

  <hr class="my-5">

  <h2 class="mb-4">Domicilios Registrados</h2>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID Pedido</th>
        <th>Nombre</th>
        <th>Dirección</th>
        <th>Estado</th>
        <th>Actualizar</th>
        <th>Confirmar Entrega</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($doms as $d): ?>
      <tr>
        <td><?= $d['id_pedido'] ?></td>
        <td><?= htmlspecialchars($d['contacto']) ?></td>
        <td><?= htmlspecialchars($d['direccion']) ?></td>
        <td><?= $d['estadoEntrega'] ?></td>

        <!-- Formulario para actualizar dirección/contacto -->
        <td>
          <form method="POST" action="../../Controlador/DomicilioControlador.php">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id_pedido" value="<?= $d['id_pedido'] ?>">
            <input type="text" name="direccion" value="<?= htmlspecialchars($d['direccion']) ?>" required>
            <button type="submit" class="btn btn-sm btn-warning mt-1">Guardar</button>
          </form>
        </td>

        <!-- Formulario para actualizar estado de entrega -->
        <td>
          <?php if($d['estadoEntrega'] != 'Entregado'): ?>
          <form method="POST" action="../../Controlador/DomicilioControlador.php">
            <input type="hidden" name="accion" value="confirmar">
            <input type="hidden" name="id_pedido" value="<?= $d['id_pedido'] ?>">

            <select name="estadoEntrega" class="form-select form-select-sm mb-1">
              <option value="pendiente" <?= $d['estadoEntrega'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
              <option value="en camino" <?= $d['estadoEntrega'] == 'en camino' ? 'selected' : '' ?>>En camino</option>
              <option value="entregado">Entregado</option>
            </select>

            <button type="submit" class="btn btn-sm btn-success">Actualizar</button>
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
