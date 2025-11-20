<?php
require_once __DIR__ . '/../Config/conexion.php';

class Pedido {

    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    public function registrarPedido($idMesa, $idUsuario, $total) {
    $pdo = Database::connect();

    // Forzar NULL si mesa no existe o es 0
    if (!$idMesa || $idMesa == 0) {
        $idMesa = null;
    }

    $sql = "INSERT INTO pedidos (id_mesa, id_usuario, total, estado, fecha) 
            VALUES (:id_mesa, :id_usuario, :total, 'pendiente', NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_mesa' => $idMesa,
        ':id_usuario' => $idUsuario,
        ':total' => $total
    ]);
    return $pdo->lastInsertId();
}


    public function agregarDetalle($idPedido, $idProducto, $cantidad, $precio) {
        $sql = "INSERT INTO pedido_detalle (id_pedido, id_producto, cantidad, precio)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$idPedido, $idProducto, $cantidad, $precio]);
    }

    public function obtenerPedidos() {
        $sql = "SELECT p.*, m.numero_mesa, u.Nombre AS usuario 
                FROM pedidos p
                LEFT JOIN mesas m ON m.id_mesa = p.id_mesa
                INNER JOIN usuarios u ON u.id_usuario = p.id_usuario
                ORDER BY p.fecha DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerDetalle($idPedido) {
        $sql = "SELECT d.*, pr.Nombre 
                FROM pedido_detalle d
                INNER JOIN producto pr ON pr.id_producto = d.id_producto
                WHERE id_pedido = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$idPedido]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cambiarEstado($idPedido, $estado) {
        $sql = "UPDATE pedidos SET estado = ? WHERE id_pedido = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$estado, $idPedido]);
    }
}
