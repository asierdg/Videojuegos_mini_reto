<?php


include_once __DIR__ . "/../basedatos/TiendaBD.php";
include_once __DIR__ . "/../modelos/Tienda.php";

$direccion = isset($_POST['direccion']) ? trim($_POST['direccion']) : null;
$pais      = isset($_POST['pais']) ? trim($_POST['pais']) : null;

// Validación básica
$errores = [];

if (!$direccion) {
    $errores[] = "La dirección es obligatoria.";
}

$permitidos = ["España", "Portugal"];
if (!$pais || !in_array($pais, $permitidos, true)) {
    $errores[] = "El país debe ser España o Portugal.";
}

$resultado = false;

if (empty($errores)) {
    // id_tienda es autoincremental → pasamos null
    $tienda = new Tienda(null, $direccion, $pais);

    // Se espera que insertarTienda devuelva:
    // true → insertado, "duplicado" → ya existe (si tu BD lo contempla), false → error
    $resultado = TiendaBD::insertarTienda($tienda);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado - Tienda</title>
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
              echo '<h5 class="card-title text-success">✅ Tienda registrada correctamente.</h5>';
          } elseif ($resultado === "duplicado") {
              echo '<h5 class="card-title text-warning">⚠️ Ya existe una tienda con esos datos.</h5>';
          } else {
              echo '<h5 class="card-title text-danger">❌ Error al registrar la tienda.</h5>';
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
