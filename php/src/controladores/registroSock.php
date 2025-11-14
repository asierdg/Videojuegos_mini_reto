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
//TODO revisar si funciona correctamente
$dniTrabajador = $_SESSION['dni_trabajador'] ?? "12345678A"; //valor por defecto si no hay login, he puesto uno que ya existe para las pruebas a falta de la ssesion(todavía no probado)

// Crear objeto StockTienda
$stock = new StockTienda(
    null, // id_stock autoincremental no hace fala meterlo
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
    // Ya existe → actualizar unidades y precios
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
    // No existe → insertar nuevo stock
    $resultado = StockTiendaBD::insertarStock($stock, $dniTrabajador, $tipoMovimiento);
}



// Mostrar resultado VERSION ANTERIOR, DEJAR POR SI ACASO
// if ($resultado === true) {
//     echo "✅ Stock registrado/actualizado correctamente.";
// } elseif ($resultado === "duplicado") {
//     echo "⚠️ Ya existe este stock en la tienda.";
// } elseif ($resultado === "no_encontrado") {
//     echo "❌ No se encontró el stock para actualizar.";
// } else {
//     echo "❌ Error al procesar el stock.";
// }
?>

<!-- el bloque php se ejecuta primero, luego se genera la pagina html con boostrap, el mensase se muestra dentro de una tarjeta y los botones perminen continuar o volver al menú -->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Resultado de gestión de stock</title>
  <link rel="stylesheet" href="../../estilos/css/bootstrap.min.css">

</head>
<body class="p-4">

<div class="container">
  <div class="card text-center">
    <div class="card-body">
      <?php
      if ($resultado === true) {
          echo '<h5 class="card-title text-success">✅ Stock registrado/actualizado correctamente.</h5>';
      } elseif ($resultado === "duplicado") {
          echo '<h5 class="card-title text-warning">⚠️ Ya existe este stock en la tienda.</h5>';
      } elseif ($resultado === "no_encontrado") {
          echo '<h5 class="card-title text-danger">❌ No se encontró el stock para actualizar.</h5>';
      } else {
          echo '<h5 class="card-title text-danger">❌ Error al procesar el stock.</h5>';
      }
      ?>
      <div class="mt-4 d-flex justify-content-center gap-3">
        <a href="../../../formularioGestionStock.php" class="btn btn-primary">Seguir gestionando stock</a>
        <a href="../../../index.html" class="btn btn-secondary">Ir a inicio</a>

      </div>
    </div>
  </div>
</div>

</body>
</html>