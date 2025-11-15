<?php
// Controlador para procesar el formulario de gestión de stock

include_once __DIR__ . "/../basedatos/StockTiendaBD.php";
include_once __DIR__ . "/../modelos/StockTienda.php";

session_start();

// Recoger datos del formulario
$idTienda = $_POST['id_tienda_fk'] ?? null;
$idVideojuego = $_POST['id_videojuego_fk'] ?? null;
$idPlataforma = $_POST['id_plataforma_fk'] ?? null;
$precioNuevo = $_POST['precio_nuevo'] ?? 0;
$precioSeminuevo = $_POST['precio_seminuevo'] ?? 0;
$precioCompraGame = $_POST['precio_compra_game'] ?? 0;
$unidades = $_POST['unidades'] ?? 0;
$tipoMovimiento = $_POST['tipo_movimiento'] ?? null;

// El trabajador lo sacamos de la sesión (login)
$dniTrabajador = $_SESSION['dni_trabajador'] ?? "12345678A"; //se ha puesto uno por defecto ver si funciona

// Crear objeto StockTienda
$stock = new StockTienda(
    null, 
    $idTienda,
    $idVideojuego,
    $idPlataforma,
    $precioNuevo,
    $precioSeminuevo,
    $precioCompraGame,
    $unidades
);

// Decidir si insertar o actualizar
if (StockTiendaBD::existeStock($idTienda, $idVideojuego, $idPlataforma)) {
    $resultado = StockTiendaBD::actualizarStock(
        $idTienda,
        $idVideojuego,
        $idPlataforma,
        $unidades,
        $tipoMovimiento,
        $dniTrabajador,
        $precioNuevo,
        $precioSeminuevo,
        $precioCompraGame
    );
} else {
    $resultado = StockTiendaBD::insertarStock($stock, $dniTrabajador, $tipoMovimiento);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado de gestión de stock</title>
  <link rel="stylesheet" href="../../estilos/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../estilos/estilos.css">
</head>
<body class="pagina_fondo">

  <!-- Contenedor central -->
  <div class="contenedor_login">
    <h1 class="titulo_principal">RESULTADO</h1>
    <p class="texto_descriptivo">Estado de la operación sobre el stock</p>

    <div class="formulario_login text-center">
      <?php
      if ($resultado === true) {
          echo '<h5 class="text-success">✅ Stock registrado/actualizado correctamente.</h5>';
      } elseif ($resultado === "duplicado") {
          echo '<h5 class="text-warning">⚠️ Ya existe este stock en la tienda.</h5>';
      } elseif ($resultado === "no_encontrado") {
          echo '<h5 class="text-danger">❌ No se encontró el stock para actualizar.</h5>';
      } else {
          echo '<h5 class="text-danger">❌ Error al procesar el stock.</h5>';
      }
      ?>
      <div class="mt-4 d-flex justify-content-center gap-3">
        <a href="../../../formularioGestionStock.php" class="btn btn-primary">Seguir gestionando stock</a>
        <a href="../../../index.html" class="btn btn-secondary">Ir a inicio</a>
      </div>
    </div>
  </div>

</body>
</html>
