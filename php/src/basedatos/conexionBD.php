<?php
function conexionBD() {
    $host = "localhost";
    $usuario = "root";
    $contrasena = "admin";
    $baseDeDatos = "game_bd";

    $conexion = mysqli_connect($host, $usuario, $contrasena, $baseDeDatos) or die("Problemas con la conexión");
    return $conexion;

}
?>