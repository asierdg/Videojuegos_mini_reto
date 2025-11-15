<?php


include_once __DIR__ . "/../basedatos/VideojuegoBD.php";
include_once __DIR__ . "/../modelos/Videojuego.php";

$titulo            = isset($_POST['titulo']) ? trim($_POST['titulo']) : null;
$ano_publicacion   = isset($_POST['ano_publicacion']) ? intval($_POST['ano_publicacion']) : null;
$estudio_desarrollo = isset($_POST['estudio_desarrollo']) ? trim($_POST['estudio_desarrollo']) : null;

$errores = [];

if (!$titulo) {
    $errores[] = "El título es obligatorio.";
}

if ($ano_publicacion !== null && ($ano_publicacion < 1950 || $ano_publicacion > intval(date("Y")))) {
    $errores[] = "El año de publicación no es válido.";
}

$resultado = false;

if (empty($errores)) {
    // id_videojuego es autoincremental → pasamos null
    $videojuego = new Videojuego(null, $titulo, $ano_publicacion, $estudio_desarrollo);

    // Se espera que insertarVideojuego devuelva:
    // true → insertado, "duplicado" → ya existe, false → error
    $resultado = VideojuegoBD::insertarVideojuego($videojuego);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Videojuego</title>
  <link rel="stylesheet" href="../../estilos/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
  <div class="card text-center">
    <div class="card-body">
      <?php
      if (!empty($errores)) {
          echo '<h5 class="card-title text-danger">❌ Error en el formulario.</h5>';
          echo '<ul class="text-start">';
          foreach ($errores as $e) {
              echo "<li>$e</li>";
          }
          echo '</ul>';
      } else {
          if ($resultado === true) {
              echo '<h5 class="card-title text-success">✅ Videojuego registrado correctamente.</h5>';
          } elseif ($resultado === "duplicado") {
              echo '<h5 class="card-title text-warning">⚠️ Ya existe un videojuego con ese título.</h5>';
          } else {
              echo '<h5 class="card-title text-danger">❌ Error al registrar el videojuego.</h5>';
          }
      }
      ?>
      <div class="mt-4 d-flex justify-content-center gap-3">
        <a href="../../../formularioGestionDatos.php" class="btn btn-primary">Volver a gestión de datos</a>
        <a href="../../../index.html" class="btn btn-secondary">Ir a inicio</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
