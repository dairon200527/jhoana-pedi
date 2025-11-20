<?php

require_once "conexion.php";

try {
    $db = Database::connect();
    $email = "nicolas500@gmail.com";

    // Verificar si el usuario ya existe
    $consul = $db->prepare("SELECT * FROM usuarios WHERE Email = :email");
    $consul->execute([":email" => $email]);

    if (!$consul->fetch()) {
        $pass = password_hash("admin1070", PASSWORD_BCRYPT);

        // Insertar nuevo usuario con todos los valores como parámetros
        $sql = "INSERT INTO usuarios (Nombre, Email, Telefono, Rol, contrasena) VALUES (
            :nombre, :email, :telefono, :rol, :clave)";
        $consult = $db->prepare($sql);
        $consult->execute([
            ":nombre" => "Admin",
            ":email" => $email,
            ":telefono" => 3105678456,
            ":rol" => "Admin",
            ":clave" => $pass
        ]);

        echo "Usuario Administrador Creado";
    } else {
        echo "El Administrador ya existe";
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
