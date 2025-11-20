<?php
require_once __DIR__ . '/../Modelo/Pedido.php';

class PedidoControlador {
    public $pedido;

    public function __construct() {
        $this->pedido = new Pedido();

        // Procesar acciones POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
            $accion = $_POST['accion'];
            switch($accion) {
                case 'registrar':
                    $this->registrar($_POST);
                    break;
                case 'cambiarEstado':
                    $this->cambiarEstado($_POST['idPedido'], $_POST['estado']);
                    break;
            }
        }
    }

    public function registrar($data) {
        $this->pedido->registrarPedido($data['idMesa'], $data['idUsuario'], $data['total']);
        header("Location: ../Vistas/Html/Pedidos.php");
        exit;
    }

    public function cambiarEstado($idPedido, $estado) {
        $this->pedido->cambiarEstado($idPedido, $estado);
        header("Location: ../Vistas/Html/Pedidos.php");
        exit;
    }
}

// Inicializar controlador
new PedidoControlador();
