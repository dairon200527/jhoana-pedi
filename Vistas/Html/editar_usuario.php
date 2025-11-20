<?php

require_once __DIR__ . '/../../Controlador/usuarioControlador.php';

$usuario_controlador = new UsuarioController();
$id_usuario = $_GET['id_usuario'];
$usuario = $usuario_controlador->obtener_usuario_id($id_usuario);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
     <link rel="stylesheet" href="../css/RegiUsua.css">
</head>
<body>

    <h2>Editar Usuario</h2>

    <form action="../../Controlador/usuarioControlador.php" method="POST">

        <input type="hidden" name="accion" value="editar">

        <input type="hidden" name="id_usuario" value="<?php echo $usuario[0]['id_usuario']; ?>">
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" name="Nombre" required value="<?php echo $usuario[0]['Nombre']; ?>"><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="Email" value="<?php echo $usuario[0]['Email']; ?>" required><br><br>

        <label for="Telefono">Telefono:</label><br>
        <input type="number" name="Telefono" value="<?php echo $usuario[0]['Telefono']; ?>" required><br><br>

        <label for="Rol">Rol:</label><br>
        <select name="Rol" id="Rol" required>
            <option value="" hidden> </option>
            <option value="usuario" <?php if($usuario[0]['Rol'] == 'usuario') echo 'selected'; ?>>Usuario</option>
            <option value="admin" <?php if($usuario[0]['Rol'] == 'admin') echo 'selected'; ?>>Admin</option>
        </select><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" name="Contraseña" value="<?php echo $usuario[0]['Contraseña']; ?>" required><br><br>

        

        <input type="submit" onClick="return confirmar_edicion()" value="Editar">
        <input type="button" onClick="cancelar_edicion()" value="Cancelar">

        <script>
            function cancelar_edicion(){
                var confirmar = confirm('¿Seguro quiere dejar de editar?')
                if(!confirmar) return

                window.location.href = "./perfil.php";
            }

            function confirmar_edicion() {
                return confirm("¿Estás seguro de quieres editar este usuario?");
            }
        </script>
    </form>


</body>
</html>