<?php
require_once __DIR__ . "/../Config/conexion.php";


class ReservasModelo {

    public static function registrarReserva($id_mesa, $id_usuario, $fecha, $hora) {
        $db = Database::connect();
        $sql = "INSERT INTO reservas (id_mesa, id_usuario, fecha, hora, estado) VALUES (?, ?, ?, ?, 'pendiente')";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$id_mesa, $id_usuario, $fecha, $hora]);
    }

    public static function consultarReservas() {
        $db = Database::connect();
        $sql = "SELECT r.id_reserva, u.nombre as usuario, m.numero_mesa, r.fecha, r.hora, r.estado
                FROM reservas r
                JOIN usuarios u ON r.id_usuario = u.id_usuario
                JOIN mesas m ON r.id_mesa = m.id_mesa";

        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function actualizarEstadoReserva($id, $estado) {
        $db = Database::connect();
        $sql = "UPDATE reservas SET estado=? WHERE id_reserva=?";
        $stmt = $db->prepare($sql);
        return $stmt->execute([$estado, $id]);
    }
}
