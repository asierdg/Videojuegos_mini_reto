<?php
class Trabajador {
    private $dni;
    private $idTiendaFk;
    private $nombre;
    private $apellidos;
    private $fechaNacimiento;
    private $email;
    private $usuario;
    private $contrasena;
    private $estado;
    private $registros = []; // relación 1:N con RegistroMovimiento


    public function __construct($dni, $idTiendaFk, $nombre, $apellidos, $fechaNacimiento, $email, $usuario, $contrasena, $estado) {
        $this->dni = $dni;
        $this->idTiendaFk = $idTiendaFk;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->email = $email;
        $this->usuario = $usuario;
        $this->contrasena = $contrasena;
        $this->estado = $estado;
    }

    public function getDni() {
        return $this->dni;
    }

    public function setDni($dni) {
        $this->dni = $dni;
    }

    public function getIdTiendaFk() {
        return $this->idTiendaFk;
    }

    public function setIdTiendaFk($idTiendaFk) {
        $this->idTiendaFk = $idTiendaFk;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getApellidos() {
        return $this->apellidos;
    }

    public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;
    }

    public function getFechaNacimiento() {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento($fechaNacimiento) {
        $this->fechaNacimiento = $fechaNacimiento;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getUsuario() {
        return $this->usuario;
    }

    public function setUsuario($usuario) {
        $this->usuario = $usuario;
    }

    public function getContrasena() {
        return $this->contrasena;
    }

    public function setContrasena($contrasena) {
        $this->contrasena = $contrasena;
    }

    public function getEstado() {
        return $this->estado;
    }

    public function setEstado($estado) {
        $this->estado = $estado;
    }

    // relación 1:N con RegistroMovimiento
    public function getRegistros(){
        return $this->registros;
    }

    //para rellenar el array getRegistros
    public function addRegistros($registroNuevo){
        $this->registros[]=$registroNuevo;
    }

}
?>
