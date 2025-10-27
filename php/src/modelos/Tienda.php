<?php
class Tienda {
    private $idTienda;
    private $direccion;
    private $trabajadores = []; // relación 1:N con Trabajador, creo que es con array, no se si hay listas en php

    public function __construct($idTienda, $direccion) {
        $this->idTienda = $idTienda;
        $this->direccion = $direccion;
    }

    public function getIdTienda() {
        return $this->idTienda;
    }

    public function setIdTienda($idTienda) {
        $this->idTienda = $idTienda;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function getTrabajadores() {
        return $this->trabajadores;
    }

    public function setTrabajadores($trabajadores) {
        $this->trabajadores = $trabajadores;
    }
}
?>
