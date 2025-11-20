<?php
require_once __DIR__ . '/../Modelo/Domicilio.php';

class DomicilioControlador {
    public $dom;

    public function __construct() {
        $this->dom = new Domicilio();
    }

    public function registrar($data) {
        $this->dom->crear($data);
        header('Location: ../Vistas/Html/Domicilios.php');
        exit;
    }

    public function actualizar($id, $data) {
        $this->dom->actualizar($id, $data);
        header('Location: ../Vistas/Html/Domicilios.php');
        exit;
    }

    public function confirmar($id) {
        $this->dom->confirmar($id);
        header('Location: ../Vistas/Html/Domicilios.php');
        exit;
    }
}

// Capturar la acción del POST
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $control = new DomicilioControlador();
    $accion = $_POST['accion'] ?? '';

    if($accion === 'registrar') {
        $control->registrar($_POST);
    } elseif($accion === 'actualizar') {
        $control->actualizar($_POST['id_pedido'], $_POST);
    } elseif($accion === 'confirmar') {
        $control->confirmar($_POST['id_pedido']);
    }
}
