<?php 
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/Tienda.php";

class TiendaBD{
    
    public static function insertarTienda(Tienda $tienda){

        $conexion=conexionBD();

        //verificar si la tienda ya existe con la misma direccion
        $direccion=$tienda->getDireccion();
        $consulta=$conexion->prepare("SELECT direccion FROM Tienda WHERE direccion=?");

        if (!$consulta) {
            die("Error al preparar la verificación de duplicado: " . $conexion->error);
        }

        $consulta->bind_param("s", $direccion); //leer comentario bind_param() más abajo
        $consulta->execute();
        $resultado = $consulta->get_result(); // obtiene el resultado como objeto mysqli_result

        if ($resultado->fetch_assoc()) {
            // Si fetch_assoc devuelve una fila, la tienda ya existe
            return "duplicado";
        }

        $consulta->close(); // cerrar consulta de verificación

        //preparamos la inserción
        $sql = "INSERT INTO tienda (direccion, pais)
                VALUES (?, ?)";

        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación del insert: " . $conexion->error);
        }

        //bind_param() es un método de mysqli_stmt que vincula variables PHP a los parámetros de una consulta preparada (prepare) esto ayuda a evitar inyecciones sql, separar la lógica de los datos y asegurar que los datos se tratan con el tipo correcto, el primer parámetro es una cadena de tipos, tiene que coincidir exactamente con el orden de los ? en la consulta. La función bind_param requiere que todos los valores que le pasemos sean variables, no el resultado directo de una funcion como $trabajador->getNombre(), por lo que ante de usar ha que pasar el dato a una variable
        $direccion = $tienda->getDireccion();
        $pais = $tienda->getPais();

        $stmt->bind_param(
            "ss",
            $direccion,              // s: string
            $pais,             // s: string
        );
        $resultado = $stmt->execute();

        $stmt->close();     // cerrar statement de inserción
        $conexion->close();

        return $resultado ? true : false;

    }

    public static function obtenerTodas() {
        $conexion = conexionBD();

        $consulta = $conexion->prepare("SELECT id_tienda, direccion, pais FROM tienda");
        if (!$consulta) {
            die("Error al preparar la consulta de tiendas: " . $conexion->error);
        }

        $consulta->execute();
        $resultado = $consulta->get_result();

        $tiendas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $tiendas[] = new Tienda($fila['id_tienda'], $fila['direccion'], $fila['pais']);
        }

        $consulta->close();
        $conexion->close();

        return $tiendas;
    }




    
}

?>
<!-- 
if ($resultado === "duplicado") {
    echo "⚠️ La tienda ya está registrada."; // emoji advertencia
} elseif ($resultado === true) {
    echo "✅ Tienda insertada correctamente."; // emoji verificación
} else {
    echo "❌ Error al insertar tienda."; // emoji error
}
-->
