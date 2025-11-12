<?php
include_once("conexionBD.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);

    $conexion = conexionBD();

    $sql = "SELECT * FROM trabajador WHERE usuario = ? AND contrasena = ? AND estado = 'activo'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $usuario, $contrasena);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    // Verificar si existe el usuario con esa contraseña
    if (mysqli_stmt_num_rows($stmt) > 0) {
        session_start();
        $_SESSION['usuario'] = $usuario;

        header("Location: ../../../index.html");
        exit();
    } else {
        echo "<script>
                alert('Usuario o contraseña incorrectos. Inténtalo de nuevo.');
                window.location.href = '../../../login.html';
              </script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);
} else {
    echo "Acceso no permitido.";
}
?>
