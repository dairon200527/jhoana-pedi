<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Registro</title>
     <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="../css/RegiUsua.css">
</head>
<body>

    <h2>Formulario de Registro</h2>

    <form action="../../Controlador/usuarioControlador.php" method="POST">

        <input type="hidden" name="accion" value="registro">
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" name="Nombre" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" name="Email" required><br><br>

        <label for="Telefono">Telefono:</label><br>
        <input type="number" name="Telefono" required><br><br>

        <label for="Rol">Rol:</label><br>
        <select name="Rol" id="Rol" required>
            <option value="">              </option>
            <option value="usuario">Usuario</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" name="Contraseña" required><br><br>

        

        <input type="submit" value="Registrarse">
    </form>


</body>
</html>
