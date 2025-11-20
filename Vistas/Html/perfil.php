<?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario'];

require_once __DIR__ . '/../../Config/conexion.php';
$pdo = Database::connect();

$usuariosRegistrados = [];
$error = '';

// Solo carga usuarios y permite eliminar si es Admin
if ($usuario['Rol'] === 'Admin') {

    // Eliminar usuario si viene por GET
    if (isset($_GET['eliminar'])) {
        $idEliminar = (int)$_GET['eliminar'];
        if ($idEliminar !== $usuario['id_usuario']) {
            $stmtDel = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            $stmtDel->execute([$idEliminar]);
            header("Location: perfil.php");
            exit;
        } else {
            $error = "No puedes eliminar tu propio usuario.";
        }
    }

    // Obtener usuarios
    $stmt = $pdo->query("SELECT id_usuario, Nombre, Email, Telefono, Rol FROM usuarios");
    $usuariosRegistrados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil Usuario</title>
    <link rel="stylesheet" href="../css/perfil.css">
</head>
<body>
    <div class="container">
        <h2 class="title">Bienvenido, <?= htmlspecialchars($usuario['Nombre']) ?></h2>
        <p class="subtitle">(<?= htmlspecialchars($usuario['Rol']) ?>)</p>

        <?php if ($usuario['Rol'] === 'Admin'): ?>
            <h3 class="subtitle">Opciones de Administrador</h3>

            <!-- 🔥 RUTAS AJUSTADAS A TUS ARCHIVOS REALES -->
            <ul class="options-list">
                <li><a href="RegistrarUsuarios.php">Registrar Usuario</a></li>
                <li><a href="reservas.php">Reservas</a></li>
                <li><a href="Platos.php">Registrar platos</a></li>
                <li><a href="Vista_Platos.php">Ver platos</a></li>
                <li><a href="Mesas.php">Mesas</a></li>

                <!-- 🔥 Pedidos (archivo real: Pedidos.php) -->
                <li><a href="Pedidos.php">Pedidos</a></li>

                <!-- 🔥 Domicilios (archivo real: Domicilios.php) -->
                <li><a href="Domicilios.php">Domicilios</a></li>
            </ul>

            <?php if ($error): ?>
                <p style="color:red;"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <h3 class="subtitle">Lista de usuarios registrados</h3>

            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuariosRegistrados as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id_usuario']) ?></td>
                            <td><?= htmlspecialchars($u['Nombre']) ?></td>
                            <td><?= htmlspecialchars($u['Email']) ?></td>
                            <td><?= htmlspecialchars($u['Telefono']) ?></td>
                            <td><?= htmlspecialchars($u['Rol']) ?></td>
                            <td>
                                <a href="editar_usuario.php?id_usuario=<?= $u['id_usuario'] ?>" style="color:blue; text-decoration:none;">
                                    Editar
                                </a>
                            </td>
                            <td>
                                <form action="../../Controlador/usuarioControlador.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">

                                    <button type="submit"
                                            onclick="return confirmarEliminar()"
                                            style="color:red; background:none; border:none; cursor:pointer;">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <script>
                function confirmarEliminar() {
                    return confirm("¿Estás seguro de eliminar este usuario?");
                }
            </script>

        <?php endif; ?>

        <a class="logout-btn" href="login.php">Cerrar Sesión</a>
    </div>
</body>
</html>
