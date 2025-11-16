<?php
include_once __DIR__ . "/conexionBD.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $dni = trim($_POST['dni']);
    $estado = trim($_POST['estado']);

    // Validar estado
    if ($estado !== "activo" && $estado !== "inactivo") {
        echo "<script>alert('Estado no válido.'); history.back();</script>";
        exit();
    }

    // Normalizar DNI
    $dni = strtoupper(str_replace(" ", "", $dni));

    if (strlen($dni) !== 9) {
        echo "<script>alert('El DNI debe tener 9 caracteres.'); history.back();</script>";
        exit();
    }

    $conexion = conexionBD();

    // 1. Verificar que el DNI existe
    $sqlCheck = "SELECT COUNT(*) FROM trabajador WHERE dni = ?";
    $stmtCheck = $conexion->prepare($sqlCheck);

    if (!$stmtCheck) {
        die("Error al preparar la verificación de DNI: " . $conexion->error);
    }

    $stmtCheck->bind_param("s", $dni);
    $stmtCheck->execute();
    $stmtCheck->bind_result($existe);
    $stmtCheck->fetch();
    $stmtCheck->close();

    if ($existe == 0) {
        echo "<script>alert('No existe ningún trabajador con ese DNI.'); history.back();</script>";
        exit();
    }

    // 2. Actualizar estado
    $sqlUpdate = "UPDATE trabajador SET estado = ? WHERE dni = ?";
    $stmtUpdate = $conexion->prepare($sqlUpdate);

    if (!$stmtUpdate) {
        die("Error al preparar el UPDATE: " . $conexion->error);
    }

    $stmtUpdate->bind_param("ss", $estado, $dni);
    $stmtUpdate->execute();

    if ($stmtUpdate->affected_rows > 0) {
        echo "<script>alert('Estado actualizado correctamente.'); window.location.href='../../../index.php';</script>";
    } else {
        echo "<script>alert('No se pudo actualizar el estado.'); history.back();</script>";
    }

    $stmtUpdate->close();
    $conexion->close();

} else {
    echo "Acceso no permitido.";
}
?>
