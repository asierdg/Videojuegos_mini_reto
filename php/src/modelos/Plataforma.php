<?php
class Plataforma {
    private $idPlataforma;
    private $nombre;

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
}
?>
