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
  <link rel="stylesheet" href="../../estilos/estilos.css">
</head>
<body class="pagina_fondo">

  <!-- HEADER (opcional, si quieres mantenerlo igual que en formularios) -->
  <header class="d-flex justify-content-between align-items-center flex-wrap contenedor_index px-3">
      <a href="../../../index.html">
          <img src="../../estilos/imagenes/Game-logo.png" alt="GAME" style="max-width:80px;">
      </a>
      <h6 class="m-0 text-white">Resultado operación</h6>
  </header>

  <!-- Contenedor central -->
  <div class="contenedor_login">
    <h1 class="titulo_principal">RESULTADO</h1>
    <p class="texto_descriptivo">Estado de la operación sobre plataformas</p>

    <div class="formulario_login text-center">
      <?php
      if ($resultado === true) {
          echo '<h5 class="text-success">✅ Plataforma registrada correctamente.</h5>';
      } elseif ($resultado === "duplicado") {
          echo '<h5 class="text-warning">⚠️ Ya existe una plataforma con ese nombre.</h5>';
      } else {
          echo '<h5 class="text-danger">❌ Error al registrar la plataforma.</h5>';
      }
      ?>
      <div class="mt-4 d-flex justify-content-center gap-3">
        <a href="../../../formularioGestionDatos.php" class="btn btn-primary">Volver a gestión de datos</a>
        <a href="../../../index.html" class="btn btn-secondary">Ir a inicio</a>
      </div>
    </div>
  </div>

</body>
</html>
