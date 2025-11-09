<?php
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/Plataforma.php";

class PlataformaBD {

    public static function insertarPlataforma(Plataforma $plataforma) {
        $conexion = conexionBD();

        // Verificar si ya existe una plataforma con ese nombre
        $nombre = $plataforma->getNombre();
        $consulta = $conexion->prepare("SELECT id_plataforma FROM plataforma WHERE nombre = ?");
        if (!$consulta) {
            die("Error al preparar la verificación de duplicado: " . $conexion->error);
        }

        $consulta->bind_param("s", $nombre);
        $consulta->execute();
        $resultado = $consulta->get_result();

        if ($resultado->fetch_assoc()) {
            return "duplicado";
        }

        $consulta->close();

        // Insertar nueva plataforma
        $sql = "INSERT INTO plataforma (nombre) VALUES (?)";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error al preparar el insert de plataforma: " . $conexion->error);
        }

        $stmt->bind_param("s", $nombre);
        $resultadoInsert = $stmt->execute();

        $stmt->close();
        $conexion->close();

        return $resultadoInsert ? true : false;
    }
}
