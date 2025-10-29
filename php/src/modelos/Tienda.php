<?php
class Tienda {
    private $idTienda;
    private $direccion;
    private $pais;
    private $trabajadores = []; // relación 1:N con Trabajador, creo que es con array
    private $stock = []; // relación 1:N con StockTienda


    public function __construct($idTienda, $direccion,$pais) {
        $this->idTienda = $idTienda;
        $this->direccion = $direccion;
        $this->pais= $pais;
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

    public function getPais() {
        return $this->pais;
    }

    public function setPais($pais) {
        $this->pais = $pais;
    }

    // relacion 1:N con trabajadores
    public function getTrabajadores() {
        return $this->trabajadores;
    }

    //para rellenar el array trabajadores
    public function addTrabajador($trabajadorNuevo) {
        $this->trabajadores[]=$trabajadorNuevo;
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
