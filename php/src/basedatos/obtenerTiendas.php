<?php
// Cargamos el archivo de conexión desde la misma carpeta donde está este archivo.
include_once __DIR__ . "/conexionBD.php";

// Esta función conecta con la base de datos y devuelve
// un array con los números de las tiendas que existen.
function obtenerTiendas() {
    $conexion = conexionBD();

    // Aquí pedimos los id_tienda de la tabla tienda.
    $sql = "SELECT id_tienda FROM tienda ORDER BY id_tienda";
    $resultado = mysqli_query($conexion, $sql);

    // Si algo va mal en la consulta, mostramos el error para poder verlo.
    if (!$resultado) {
        die("Error al cargar tiendas: " . mysqli_error($conexion));
    }

    $tiendas = [];

    // Recorremos los resultados y guardamos cada id en el array.
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $tiendas[] = $fila['id_tienda'];
    }

    mysqli_close($conexion);

    return $tiendas;
}
