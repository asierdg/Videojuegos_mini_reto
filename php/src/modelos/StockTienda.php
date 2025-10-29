<?php
class StockTienda {
    private $idStock;
    private $idTiendaFk;
    private $idVideojuegoFk;
    private $idPlataformaFk;
    private $precioNuevo;
    private $precioSeminuevo;
    private $precioCompraGame;
    private $unidades;
    private $movimientos = []; // relación 1:N con RegistroMovimiento


    public function __construct($idStock, $idTiendaFk, $idVideojuegoFk, $idPlataformaFk, $precioNuevo, $precioSeminuevo, $precioCompraGame, $unidades) {
        $this->idStock = $idStock;
        $this->idTiendaFk = $idTiendaFk;
        $this->idVideojuegoFk = $idVideojuegoFk;
        $this->idPlataformaFk = $idPlataformaFk;
        $this->precioNuevo = $precioNuevo;
        $this->precioSeminuevo = $precioSeminuevo;
        $this->precioCompraGame = $precioCompraGame;
        $this->unidades = $unidades;
    }

    public function getIdStock() {
        return $this->idStock;
    }

    public function setIdStock($idStock) {
        $this->idStock = $idStock;
    }

    public function getIdTiendaFk() {
        return $this->idTiendaFk;
    }

    public function setIdTiendaFk($idTiendaFk) {
        $this->idTiendaFk = $idTiendaFk;
    }

    public function getIdVideojuegoFk() {
        return $this->idVideojuegoFk;
    }

    public function setIdVideojuegoFk($idVideojuegoFk) {
        $this->idVideojuegoFk = $idVideojuegoFk;
    }

    public function getIdPlataformaFk() {
        return $this->idPlataformaFk;
    }

    public function setIdPlataformaFk($idPlataformaFk) {
        $this->idPlataformaFk = $idPlataformaFk;
    }

    public function getPrecioNuevo() {
        return $this->precioNuevo;
    }

    public function setPrecioNuevo($precioNuevo) {
        $this->precioNuevo = $precioNuevo;
    }

    public function getPrecioSeminuevo() {
        return $this->precioSeminuevo;
    }

    public function setPrecioSeminuevo($precioSeminuevo) {
        $this->precioSeminuevo = $precioSeminuevo;
    }

    public function getPrecioCompraGame() {
        return $this->precioCompraGame;
    }

    public function setPrecioCompraGame($precioCompraGame) {
        $this->precioCompraGame = $precioCompraGame;
    }

    public function getUnidades() {
        return $this->unidades;
    }

    public function setUnidades($unidades) {
        $this->unidades = $unidades;
    }

    // relación 1:N con RegistroMovimiento
    public function getMovimientos(){
        return $this->movimientos;
    }

    // para rellenar el array movimientos
    public function addMovimientos($movimientoNuevo){
        $this->movimientos[]=$movimientoNuevo;
    }
}
?>
