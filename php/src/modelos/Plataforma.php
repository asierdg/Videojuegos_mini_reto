<?php
class Plataforma {
    private $idPlataforma;
    private $nombre;
    private $stock = []; // relación 1:N con StockTienda


    public function __construct($idPlataforma, $nombre) {
        $this->idPlataforma = $idPlataforma;
        $this->nombre = $nombre;
    }

    public function getIdPlataforma() {
        return $this->idPlataforma;
    }

    public function setIdPlataforma($idPlataforma) {
        $this->idPlataforma = $idPlataforma;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    // relación 1:N con StockTienda
    public function getStock(){
        return $this->stock;
    }

    // para rellenar el array stock
    public function addStock($stockNuevo){
        $this->stock[]=$stockNuevo;
    }
}
?>
