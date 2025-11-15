<?php
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/Videojuego.php";

class VideojuegoBD {

    public static function insertarVideojuego(Videojuego $videojuego) {
        $conexion = conexionBD();

        // Verificar si ya existe ese videojuego IMPORTANTE ¡¡¡por los tres campos!!! 
        $titulo = $videojuego->getTitulo();
        $ano = $videojuego->getAnoPublicacion();
        $estudio = $videojuego->getEstudioDesarrollo();

        $consulta = $conexion->prepare("SELECT id_videojuego FROM videojuego WHERE titulo = ? AND ano_publicacion = ? AND estudio_desarrollo = ?");
        if (!$consulta) {
            die("Error al preparar la verificación de duplicado: " . $conexion->error);
        }

        $consulta->bind_param("sis", $titulo, $ano, $estudio);
        $consulta->execute();
        $resultado = $consulta->get_result();

        if ($resultado->fetch_assoc()) {
            return "duplicado";
        }

        $consulta->close();

        // Insertar nuevo videojuego
        $sql = "INSERT INTO videojuego (titulo, ano_publicacion, estudio_desarrollo) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error al preparar el insert de videojuego: " . $conexion->error);
        }

        $stmt->bind_param("sis", $titulo, $ano, $estudio);
        $resultadoInsert = $stmt->execute();

        $stmt->close();
        $conexion->close();

        return $resultadoInsert ? true : false;
    }

    public static function obtenerTodos() {
        $conexion = conexionBD();

        $sql = "SELECT id_videojuego, titulo, ano_publicacion, estudio_desarrollo FROM videojuego";
        $consulta = $conexion->prepare($sql);
        if (!$consulta) {
            die("Error al preparar la consulta de videojuegos: " . $conexion->error);
        }

        $consulta->execute();
        $resultado = $consulta->get_result();

        $videojuegos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $videojuegos[] = new Videojuego(
                $fila['id_videojuego'],
                $fila['titulo'],
                $fila['ano_publicacion'],
                $fila['estudio_desarrollo']
            );
        }

        $consulta->close();
        $conexion->close();

        return $videojuegos;
    }
}
