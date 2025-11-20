<?php
require_once __DIR__ . '/../Config/conexion.php';


class Usuario{

    private $db;

    public function __construct(){
        $this->db=Database::connect();
    }

    public function obtenerUsuario($email){
        $sql ="SELECT * FROM usuarios WHERE Email= :Email LIMIT 1";
        $consul = $this->db->prepare($sql);
        $consul->execute([":Email"=>$email]);

        return $consul->fetch ();
    }

    // Obtener usuario por id
    public function obtener_usuario_id($id_usuario) {
        $sql = "SELECT * FROM usuarios WHERE id_usuario = :id_usuario";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_usuario'=>$id_usuario]);
        // Retorna todos los usuarios como un array asociativo
        $resu = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $resu;
    }

    public function login($email,$pass){
        $usuario=$this->obtenerUsuario($email);
        if ($usuario && password_verify($pass,$usuario['Contraseña'])){
            return $usuario;
        }
        return FALSE;
    }

    public function listarUsuarios(){
        $stmt = $this->db->query("SELECT * FROM usuario");
    return  $stmt->fetchAll();

    }
    
    public function crearUsuario($Nombre, $Email, $Telefono, $Rol, $pass) {
        // Hashear contraseña
        $passHash = password_hash($pass, PASSWORD_BCRYPT);

        // SQL con placeholders
        $sql = "INSERT INTO usuarios (Nombre, Email, Telefono, Rol, Contraseña) VALUES (:Nombre, :Email, :Telefono, :Rol, :pass)";

        // Preparar consulta
        $consul = $this->db->prepare($sql);

        // Ejecutar consulta con los parámetros correctos
        return $consul->execute([
            ':Nombre' => $Nombre,
            ':Email' => $Email,
            ':Telefono' => $Telefono,
            ':Rol' => $Rol,
            ':pass' => $passHash
        ]);
    }

    // Editar un usuario
    public function editar_usuario($id_usuario, $nombre, $rol, $email, $telefono, $contrasena){
        $sql = "UPDATE usuarios SET Nombre = :nombre, Email = :email, Telefono = :telefono, Rol = :rol, Contraseña = :contrasena WHERE id_usuario = :id_usuario";
        $consul = $this->db->prepare($sql);
        $consul->execute([':nombre'=>$nombre, ':email'=>$email, ':telefono'=>$telefono, ':rol'=>$rol, ':contrasena'=>$contrasena, ':id_usuario'=>$id_usuario]);

        return true;
    }

    // Eliminar un usuario
    public function eliminar_usuario($id_usuario){
        $sql = "DELETE FROM usuarios WHERE id_usuario = :id_usuario";
        $consul = $this->db->prepare($sql);
        $consul->execute([':id_usuario'=>$id_usuario]);

        return true;
    }


}
?>