<?php
class Videojuego {
    private $idVideojuego;
    private $titulo;
    private $anoPublicacion;
    private $estudioDesarrollo;
    private $stock = []; // relación 1:N con StockTienda


    public function __construct($idVideojuego, $titulo, $anoPublicacion, $estudioDesarrollo) {
        $this->idVideojuego = $idVideojuego;
        $this->titulo = $titulo;
        $this->anoPublicacion = $anoPublicacion;
        $this->estudioDesarrollo = $estudioDesarrollo;
    }

    public function getIdVideojuego() {
        return $this->idVideojuego;
    }

    public function setIdVideojuego($idVideojuego) {
        $this->idVideojuego = $idVideojuego;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function getAnoPublicacion() {
        return $this->anoPublicacion;
    }

    public function setAnoPublicacion($anoPublicacion) {
        $this->anoPublicacion = $anoPublicacion;
    }

    public function getEstudioDesarrollo() {
        return $this->estudioDesarrollo;
    }

    public function setEstudioDesarrollo($estudioDesarrollo) {
        $this->estudioDesarrollo = $estudioDesarrollo;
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
