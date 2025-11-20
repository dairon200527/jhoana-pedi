<?php
require_once __DIR__ . '/../Config/conexion.php';
require_once __DIR__ . '/../Modelo/usuario.php';

class UsuarioController {

    private $modelUsuario;

    public function __construct(){
        $this->modelUsuario = new Usuario();
    }

    // LOGIN
    public function validarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password'])) {
            $usuario = $this->modelUsuario->login($_POST['email'], $_POST['password']);

            if ($usuario) {
                session_start();
                $_SESSION['usuario'] = $usuario;

                // Redirigir según el rol
                if ($usuario['Rol'] === 'Admin') {
                    header("Location: ../Vistas/Html/perfil.php");
                } else {
                    header("Location: ../Vistas/Html/perfil_usuario.php");
                }
                exit;
            } else {
                echo "<script>alert('Correo o contraseña incorrectos'); window.location.href='../Vistas/Html/login.php';</script>";
                exit;
            }
        } else {
            header("Location: ../Vistas/Html/login.php");
            exit;
        }
    }

    // REGISTRO desde Admin
    public function registrar(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['Nombre'], $_POST['Email'], $_POST['Telefono'], $_POST['Rol'], $_POST['Contraseña'])) {

            $Nombre = $_POST['Nombre'];
            $Email = $_POST['Email'];
            $Telefono = $_POST['Telefono'];
            $Rol = $_POST['Rol'];
            $contraseña = $_POST['Contraseña'];

            $usuario = new Usuario();
            $usuario->crearUsuario($Nombre, $Email, $Telefono, $Rol, $contraseña);

            header("Location: ../Vistas/Html/perfil.php"); // vuelve al panel de admin
            exit;
        } else {
            echo "<script>alert('Error al registrar el usuario'); window.location.href='../Vistas/Html/perfil.php';</script>";
            exit;
        }
    }

    // CERRAR SESIÓN
    public function cerrarSesion(){
        session_start();
        session_destroy();
        header("Location: ../Vistas/Html/login.php");
        exit;
    }

    // Obtener un usuario por su id
    public function obtener_usuario_id($id_usuario){
        $usuario = new Usuario();
        return $usuario->obtener_usuario_id($id_usuario);
    }

    // Editar usuario
    public function editar_usuario(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_usuario = $_POST['id_usuario'];
            $nombre = $_POST['Nombre'];
            $email = $_POST['Email'];
            $telefono = $_POST['Telefono'];
            $rol = $_POST['Rol'];
            $contrasena = $_POST['Contraseña'];

            $usuario = new Usuario();
            $usuario->editar_usuario($id_usuario, $nombre, $rol, $email, $telefono, $contrasena);

            session_start();
            $_SESSION['success_message'] = true;
            header("Location: ../Vistas/Html/perfil.php");
            exit();
        }
        else{ 
            echo "No se pudo editar ";
        }
    }

    // Eliminar un usuario
    public function eliminar_usuario(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id_usuario = $_POST['id_usuario'];

            $usuario = new Usuario();
            $usuario->eliminar_usuario($id_usuario);

            session_start();
            $_SESSION['success_message'] = true;
            header("Location: " . $_SERVER['HTTP_REFERER']);
            exit();
        }
        else{ 
            echo "No se pudo eliminar el usuario";
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $objeto = new UsuarioController();

    if ($_POST['accion'] === 'login') {
        $objeto->validarUsuario();
    } elseif ($_POST['accion'] === 'registro') {
        $objeto->registrar();
    }
    elseif ($_POST['accion'] === 'eliminar'){
        $objeto->eliminar_usuario();
    }
    elseif ($_POST['accion'] === 'editar'){
        $objeto->editar_usuario();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['accion'])) {
    $objeto = new UsuarioController();

    if ($_GET['accion'] === 'usuario_id') {
        $id_usuario = $_GET['id_usuario'];
        $usuario = $objeto->obtener_usuario_id($id_usuario);

        print_r($usuario);
    }
}
?>