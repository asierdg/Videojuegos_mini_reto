<?php
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/Trabajador.php";
include_once __DIR__ . "/TrabajadorBD.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $dni              = trim($_POST['dni']);
    $id_tienda_fk     = trim($_POST['id_tienda_fk']);
    $nombre           = trim($_POST['nombre']);
    $apellidos        = trim($_POST['apellidos']);
    $fecha_nacimiento = trim($_POST['fecha_nacimiento']);
    $email            = trim($_POST['email']);
    $usuario          = trim($_POST['usuario']);
    $contrasena       = trim($_POST['contrasena']);
    $contrasena2      = trim($_POST['contrasena_repetida']);
    $estado           = trim($_POST['estado']);

    //contrasena
    if ($contrasena !== $contrasena2) {
        echo "<script>alert('Las contraseñas no coinciden.'); history.back();</script>";
        exit();
    }

    //estado
    if ($estado !== 'activo' && $estado !== 'inactivo') {
        echo "<script>alert('Estado no válido.'); history.back();</script>";
        exit();
    }

    //validar dni
    $dni = strtoupper(str_replace(" ", "", $dni));

    if (strlen($dni) !== 9) {
        echo "<script>alert('El DNI debe tener 9 caracteres.'); history.back();</script>";
        exit();
    }

    $conexion = conexionBD();

    //comprobar dni
    $sqlDni = "SELECT COUNT(*) FROM trabajador WHERE dni = ?";
    $stmtDni = $conexion->prepare($sqlDni);
    $stmtDni->bind_param("s", $dni);
    $stmtDni->execute();
    $stmtDni->bind_result($existeDni);
    $stmtDni->fetch();
    $stmtDni->close();

    if ($existeDni > 0) {
        echo "<script>alert('El DNI ya existe.'); history.back();</script>";
        exit();
    }

    //comprobar usuario
    $sqlUser = "SELECT COUNT(*) FROM trabajador WHERE usuario = ?";
    $stmtUser = $conexion->prepare($sqlUser);
    $stmtUser->bind_param("s", $usuario);
    $stmtUser->execute();
    $stmtUser->bind_result($existeUsuario);
    $stmtUser->fetch();
    $stmtUser->close();

    if ($existeUsuario > 0) {
        echo "<script>alert('El usuario ya existe.'); history.back();</script>";
        exit();
    }

    //crear objeto trabajador
    $trabajador = new Trabajador(
        $dni,
        $id_tienda_fk,
        $nombre,
        $apellidos,
        $fecha_nacimiento,
        $email,
        $usuario,
        $contrasena,
        $estado
    );

    //uso clase trabajador bd para insertarlo
    $resultado = TrabajadorBD::insertarTrabajador($trabajador);

    if ($resultado === true) {
        echo "<script>alert('Empleado registrado correctamente.'); window.location.href='../../../index.html';</script>";
    } else {
        echo "<script>alert('Error al registrar el empleado.'); history.back();</script>";
    }

} else {
    echo "Acceso no permitido.";
}
?>
