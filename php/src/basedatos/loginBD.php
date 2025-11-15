<?php
include_once("conexionBD.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']); // contraseña escrita por el usuario

    $conexion = conexionBD();

    // Buscar solo por usuario (la contraseña no se compara aquí porque está hasheada)
    $sql = "SELECT usuario, contrasena FROM trabajador WHERE usuario = ? AND estado = 'activo'";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 1) {

        // Obtener la contraseña hasheada de la base de datos
        mysqli_stmt_bind_result($stmt, $usuarioBD, $hashGuardado);
        mysqli_stmt_fetch($stmt);

        // Verificar la contraseña escrita contra el hash almacenado
        if (password_verify($contrasena, $hashGuardado)) {

            // Coincide → iniciar sesión
            session_start();
            $_SESSION['usuario'] = $usuarioBD;

            header("Location: ../../../index.html");
            exit();
        } else {
            // Existe el usuario, pero la contraseña no coincide
            echo "<script>
                    alert('Usuario o contraseña incorrectos.');
                    window.location.href = '../../../login.html';
                  </script>";
        }

    } else {
        // No existe el usuario
        echo "<script>
                alert('Usuario o contraseña incorrectos.');
                window.location.href = '../../../login.html';
              </script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    echo "Acceso no permitido.";
}
?>
