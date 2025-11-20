<?php
require_once __DIR__ . "/../Config/conexion.php";


class MesasModelo {

    public static function registrarMesa($numero, $capacid_mesaad, $ubicacion) {
        $db = Database::connect();
        $sql = "INSERT INTO mesas (numero_mesa, capacid_mesaad, ubicacion, estado) VALUES (?, ?, ?, 'disponible')";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$numero, $capacid_mesaad, $ubicacion]);
    }

    public static function listarMesas() {
        $db = Database::connect();
        $sql = "SELECT * FROM mesas";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function actualizarEstado($id_mesa, $estado) {
        $db = Database::connect();
        $sql = "UPDATE mesas SET estado=? WHERE id_mesa=?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$estado, $id_mesa]);
    }

    public static function eliminarMesa($id_mesa) {
        $db = Database::connect();
        $sql = "DELETE FROM mesas WHERE id_mesa=?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$id_mesa]);
    }
}
