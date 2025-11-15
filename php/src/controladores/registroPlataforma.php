<?php
include_once __DIR__ . "/../basedatos/PlataformaBD.php";
include_once __DIR__ . "/../modelos/Plataforma.php";

$nombre = $_POST['nombre'] ?? null;

$resultado = false;

if ($nombre) {
    $plataforma = new Plataforma(null, $nombre);
    $resultado = PlataformaBD::insertarPlataforma($plataforma);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Plataforma</title>
  <link rel="stylesheet" href="../../estilos/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
  <div class="card text-center">
    <div class="card-body">
      <?php
      if ($resultado === true) {
          echo '<h5 class="card-title text-success">✅ Plataforma registrada correctamente.</h5>';
      } elseif ($resultado === "duplicado") {
          echo '<h5 class="card-title text-warning">⚠️ Ya existe una plataforma con ese nombre.</h5>';
      } else {
          echo '<h5 class="card-title text-danger">❌ Error al registrar la plataforma.</h5>';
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
