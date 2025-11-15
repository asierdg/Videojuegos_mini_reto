<?php 
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/RegistroMovimiento.php";

class RegistroMovimientoBD {

    public static function insertarMovimiento($dniTrabajador, $idStock, $tipoMovimiento) {
        $conexion = conexionBD();

        $sql = "INSERT INTO registromovimiento (dni_trabajador_fk, id_stock_fk, tipo_movimiento) 
                VALUES (?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error al preparar el insert de movimiento: " . $conexion->error);
        }

        $stmt->bind_param("sis", $dniTrabajador, $idStock, $tipoMovimiento);
        $resultado = $stmt->execute();

        $stmt->close();
        $conexion->close();

        return $resultado ? true : false;
    }

    // Añadido un método para obtener movimientos por stock para próxima ampliación (por in o out)
    public static function obtenerPorStock($idStock) {
        $conexion = conexionBD();

        $sql = "SELECT id_registro, dni_trabajador_fk, id_stock_fk, fecha_hora, tipo_movimiento 
                FROM registromovimiento WHERE id_stock_fk = ?";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error al preparar la consulta de movimientos: " . $conexion->error);
        }

        $stmt->bind_param("i", $idStock);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $movimientos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $movimientos[] = new RegistroMovimiento(
                $fila['id_registro'],
                $fila['dni_trabajador_fk'],
                $fila['id_stock_fk'],
                $fila['fecha_hora'],
                $fila['tipo_movimiento']
            );
        }

        $stmt->close();
        $conexion->close();

        return $movimientos;
    }
}
?>
