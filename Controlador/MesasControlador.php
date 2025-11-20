<?php
require_once __DIR__ . '/../Modelo/Mesas.php';

class MesasControlador {

    public function registrarMesa($numero, $capacidad, $ubicacion) {
        return MesasModelo::registrarMesa($numero, $capacidad, $ubicacion);
    }

    public function listarMesas() {
        return MesasModelo::listarMesas();
    }

    public function actualizarEstado($id, $estado) {
        return MesasModelo::actualizarEstado($id, $estado);
    }

    public function eliminarMesa($id) {
        return MesasModelo::eliminarMesa($id);
    }
}
