<?php
require_once __DIR__ . "/../Modelo/Reservas.php";


class ReservasControlador {

    public function registrarReserva($id_mesa, $id_usuario, $fecha, $hora) {
        return ReservasModelo::registrarReserva($id_mesa, $id_usuario, $fecha, $hora);
    }

    public function consultarReservas() {
        return ReservasModelo::consultarReservas();
    }

    public function actualizarEstadoReserva($id, $estado) {
        return ReservasModelo::actualizarEstadoReserva($id, $estado);
    }
}
