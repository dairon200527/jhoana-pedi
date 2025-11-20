<?php
require_once __DIR__ . '/../Config/conexion.php';

class Domicilio {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    // Crear un nuevo domicilio
    public function crear($data) {
        $sql = "INSERT INTO domicilios (contacto, direccion, estadoEntrega)
                VALUES (:contacto, :direccion, :estadoEntrega)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':contacto' => $data['nombre'],      // Nombre del cliente
            ':direccion' => $data['direccion'],  // Dirección
            ':estadoEntrega' => 'pendiente'      // Estado inicial
        ]);
    }

    // Actualizar domicilio
    public function actualizar($id, $data) {
        $sql = "UPDATE domicilios SET direccion = :direccion WHERE id_pedido = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':direccion' => $data['direccion'],
            ':id' => $id
        ]);
    }

    // Confirmar entrega
    public function confirmar($id) {
        $sql = "UPDATE domicilios SET estadoEntrega = 'Entregado' WHERE id_pedido = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Obtener todos los domicilios
    public function obtenerTodos() {
        $sql = "SELECT * FROM domicilios ORDER BY id_pedido DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
