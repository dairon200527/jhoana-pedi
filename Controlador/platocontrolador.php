<?php
require_once __DIR__ . '/../Modelo/platos.php';

class PlatoControlador {

    private $modelo;

    public function __construct() {
        // Usa el modelo correcto (clase Plato del archivo platos.php)
        $this->modelo = new Plato();
    }

    // ========== REGISTRAR ==========
    public function registrar() {

        $Nombre = $_POST['Nombre'];
        $Precio = $_POST['Precio'];
        $Costo = $_POST['Costo'];
        $Descripcion = $_POST['descripcion'];

        // IMAGEN
        $imagen = "";
        if (!empty($_FILES['imagen']['name'])) {
            $imagen = time() . "_" . $_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], "../Vistas/Img/" . $imagen);
        }

        // Llamada correcta al modelo
        $this->modelo->Registroplatos($Nombre, $Precio, $Costo, $imagen, $Descripcion);

        header("Location: ../Vistas/Html/Vista_Platos.php");
        exit;
    }

    // ========== LISTAR ==========
    public function listarPlatos() {
        // Ya tienes cargado el modelo en el constructor, así que solo se llama:
        return $this->modelo->listarPlatos();
    }

    // ========== EDITAR ==========
    public function editar() {

        $id = $_POST['id'];
        $Nombre = $_POST['Nombre'];
        $Precio = $_POST['Precio'];
        $Costo = $_POST['Costo'];
        $Descripcion = $_POST['descripcion'];
    
        if (!empty($_FILES['imagen']['name'])) {
            $imagen = time() . "_" . $_FILES['imagen']['name'];
            move_uploaded_file($_FILES['imagen']['tmp_name'], "../Vistas/Img/" . $imagen);
        } else {
            $imagen = $_POST['imagen_actual'];
        }
    
        $this->modelo->ActualizarPlato($id, $Nombre, $Precio, $Costo, $imagen, $Descripcion);
    
        // *** RUTA CORRECTA ***
        header("Location: ../Vistas/Html/Vista_Platos.php");
        exit;
    }
    

    // ========== ELIMINAR ==========
    public function eliminar() {
        $id = $_POST['id'];
        $this->modelo->EliminarPlato($id);

        header("Location: ../Vistas/Html/Vista_Platos.php");
        exit;
    }

    // ========== MANEJAR ACCIONES ==========
    public function manejarAcciones() {

        if (!isset($_POST['accion'])) {
            die("No se recibió ninguna acción.");
        }

        switch ($_POST['accion']) {

            case "registrar":
                $this->registrar();
                break;

            case "editar":
                $this->editar();
                break;

            case "eliminar":
                $this->eliminar();
                break;

            default:
                die("Acción no válida");
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador = new PlatoControlador();
    $controlador->manejarAcciones();
}

?>
