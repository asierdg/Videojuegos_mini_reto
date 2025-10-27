<?php
class RegistroMovimiento {
    private $idRegistro;
    private $dniTrabajadorFk;
    private $idStockFk;
    private $fechaHora;
    private $tipoMovimiento;

    public function __construct($idRegistro, $dniTrabajadorFk, $idStockFk, $fechaHora, $tipoMovimiento) {
        $this->idRegistro = $idRegistro;
        $this->dniTrabajadorFk = $dniTrabajadorFk;
        $this->idStockFk = $idStockFk;
        $this->fechaHora = $fechaHora;
        $this->tipoMovimiento = $tipoMovimiento;
    }

    public function getIdRegistro() {
        return $this->idRegistro;
    }

    public function setIdRegistro($idRegistro) {
        $this->idRegistro = $idRegistro;
    }

    public function getDniTrabajadorFk() {
        return $this->dniTrabajadorFk;
    }

    public function setDniTrabajadorFk($dniTrabajadorFk) {
        $this->dniTrabajadorFk = $dniTrabajadorFk;
    }

    public function getIdStockFk() {
        return $this->idStockFk;
    }

    public function setIdStockFk($idStockFk) {
        $this->idStockFk = $idStockFk;
    }

    public function getFechaHora() {
        return $this->fechaHora;
    }

    public function setFechaHora($fechaHora) {
        $this->fechaHora = $fechaHora;
    }

    public function getTipoMovimiento() {
        return $this->tipoMovimiento;
    }

    public function setTipoMovimiento($tipoMovimiento) {
        $this->tipoMovimiento = $tipoMovimiento;
    }
}
?>
