<?php
require_once __DIR__ . "/../Config/conexion.php";

class Plato {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function listarPlatos() {
        $sql = "SELECT id_producto, Nombre, Precio, Costo, descripcion, imagen FROM producto";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function Registroplatos($Nombre, $Precio, $Costo, $imagen, $descripcion) {
        $sql = "INSERT INTO producto (Nombre, Precio, Costo, imagen, descripcion)
                VALUES (:Nombre, :Precio, :Costo, :imagen, :descripcion)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':Nombre', $Nombre);
        $stmt->bindParam(':Precio', $Precio);
        $stmt->bindParam(':Costo', $Costo);
        $stmt->bindParam(':imagen', $imagen);
        $stmt->bindParam(':descripcion', $descripcion);
        return $stmt->execute();
    }

    public function EliminarPlato($id) {
        $sql = "DELETE FROM producto WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function ActualizarPlato($id, $Nombre, $Precio, $Costo, $imagen, $descripcion) {
        $sql = "UPDATE producto 
                SET Nombre=:Nombre, Precio=:Precio, Costo=:Costo, imagen=:imagen, descripcion=:descripcion
                WHERE id_producto=:id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':Nombre', $Nombre);
        $stmt->bindParam(':Precio', $Precio);
        $stmt->bindParam(':Costo', $Costo);
        $stmt->bindParam(':imagen', $imagen);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
