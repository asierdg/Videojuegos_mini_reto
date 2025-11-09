<?php
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/Trabajador.php";

$conexion = conexionBD();//creo que hay que quitarlo

class TrabajadorBD
{

    public static function insertarTrabajador(Trabajador $trabajador)
    {
        $conexion = conexionBD();

        // 1. Verificar si el DNI ya existe
        $dni = $trabajador->getDni();
        $consulta = $conexion->prepare("SELECT dni FROM trabajador WHERE dni = ?");
        if (!$consulta) {
            die("Error al preparar la verificación de duplicado: " . $conexion->error);
        }

        $consulta->bind_param("s", $dni); //leer comentario bind_param() más abajo
        $consulta->execute();
        $resultado = $consulta->get_result(); // obtiene el resultado como objeto mysqli_result

        if ($resultado->fetch_assoc()) {
            // Si fetch_assoc devuelve una fila, el DNI ya existe
            return "duplicado";
        }

        $consulta->close(); // cerrar consulta de verificación

        // Verificar si el usuario ya existe
        $usuario = $trabajador->getUsuario();
        $consultaUsuario = $conexion->prepare("SELECT usuario FROM trabajador WHERE usuario = ?");
        if (!$consultaUsuario) {
            die("Error al preparar la verificación de usuario: " . $conexion->error);
        }
        $consultaUsuario->bind_param("s", $usuario);
        $consultaUsuario->execute();
        $resultadoUsuario = $consultaUsuario->get_result();
        if ($resultadoUsuario->fetch_assoc()) {
            return "duplicado_usuario";
        }
        $consultaUsuario->close();

        // 2. Cifrar la contraseña
        $contrasenaCifrada = password_hash($trabajador->getContrasena(), PASSWORD_DEFAULT);

        // 3. Preparar la inserción
        $sql = "INSERT INTO trabajador (dni, id_tienda_fk, nombre, apellidos, fecha_nacimiento, email, usuario, contrasena, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación del insert: " . $conexion->error);
        }

        //bind_param() es un método de mysqli_stmt que vincula variables PHP a los parámetros de una consulta preparada (prepare) esto ayuda a evitar inyecciones sql, separar la lógica de los datos y asegurar que los datos se tratan con el tipo correcto, el primer parámetro es una cadena de tipos, tiene que coincidir exactamente con el orden de los ? en la consulta. La función bind_param requiere que todos los valores que le pasemos sean variables, no el resultado directo de una funcion como $trabajador->getNombre(), por lo que ante de usar ha que pasar el dato a una variable
        $dni = $trabajador->getDni();
        $idTiendaFk = $trabajador->getIdTiendaFk();
        $nombre = $trabajador->getNombre();
        $apellidos = $trabajador->getApellidos();
        $fechaNacimiento = $trabajador->getFechaNacimiento();
        $email = $trabajador->getEmail();
        $usuario = $trabajador->getUsuario();
        $estado = $trabajador->getEstado();


        $stmt->bind_param(
            "sisssssss",
            $dni,              // s: string
            $idTiendaFk,       // i: integer
            $nombre,           // s: string
            $apellidos,        // s: string
            $fechaNacimiento,  // s: string (formato 'YYYY-MM-DD')
            $email,            // s: string
            $usuario,          // s: string
            $contrasenaCifrada, // s: string
            $estado            // s: string
        );
        $resultado = $stmt->execute();

        $stmt->close();     // cerrar statement de inserción
        $conexion->close();

        return $resultado ? true : false;
    }

    public static function obtenerPorTienda($idTienda) {
        $conexion = conexionBD();

        $consulta = $conexion->prepare("SELECT dni, id_tienda_fk, nombre, apellidos, fecha_nacimiento, email, usuario, contrasena, estado FROM trabajador WHERE id_tienda_fk = ?");

        if (!$consulta) {
            die("Error al preparar la consulta de trabajadores: " . $conexion->error);
        }

        $consulta->bind_param("i", $idTienda);
        $consulta->execute();
        $resultado = $consulta->get_result();

        $trabajadores = [];
        while ($fila = $resultado->fetch_assoc()) {
            $trabajadores[] = new Trabajador(
                $fila['dni'],
                $fila['id_tienda_fk'],
                $fila['nombre'],
                $fila['apellidos'],
                $fila['fecha_nacimiento'],
                $fila['email'],
                $fila['usuario'],
                $fila['contrasena'],
                $fila['estado']
            );

        }

        $consulta->close();
        $conexion->close();

        return $trabajadores;
    }

}


?>
<!-- if ($resultado === "duplicado_dni") {
    echo "⚠️ El DNI ya está registrado.";//emoji advertencia
} elseif ($resultado === "duplicado_usuario") {
    echo "⚠️ El nombre de usuario ya está en uso.";
} elseif ($resultado === true) {
    echo "✅ Trabajador insertado correctamente.";//emoji marca o verificacion
} else {
    echo "❌ Error al insertar trabajador.";//emoji error
} -->