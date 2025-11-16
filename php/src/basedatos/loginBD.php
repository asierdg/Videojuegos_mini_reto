<?php
include_once __DIR__ . "/conexionBD.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']); // contraseña escrita por el usuario

    $conexion = conexionBD();

    // Buscar por usuario (sin comprobar estado todavía)
    $sql = "SELECT dni, usuario, contrasena, estado FROM trabajador WHERE usuario = ?";
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 1) {

        // Obtener los datos reales del usuario
        mysqli_stmt_bind_result($stmt, $dniBD, $usuarioBD, $hashGuardado, $estadoBD);
        mysqli_stmt_fetch($stmt);

        // Comprobar si está activo
        if ($estadoBD !== 'activo') {
            echo "<script>
                    alert('El usuario está inactivo.');
                    window.location.href = '../../../login.php';
                  </script>";
            exit();
        }

        // Verificar la contraseña escrita contra el hash almacenado
        if (password_verify($contrasena, $hashGuardado)) {

            // Coincide =iniciar sesión
            session_start();
            $_SESSION['usuario'] = $usuarioBD;
            $_SESSION['dni_trabajador'] = $dniBD;

            header("Location: ../../../index.php");
            exit();
        } 
        else {
            // Existe el usuario, pero la contraseña no coincide
            echo "<script>
                    alert('Usuario o contraseña incorrectos.');
                    window.location.href = '../../../login.php';
                  </script>";
        }

    } else {
        // No existe el usuario
        echo "<script>
                alert('Usuario o contraseña incorrectos.');
                window.location.href = '../../../login.php';
              </script>";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conexion);

} else {
    echo "Acceso no permitido.";
}
?>
