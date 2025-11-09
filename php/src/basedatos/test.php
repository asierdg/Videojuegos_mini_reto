<?php 
include_once __DIR__ . "/conexionBD.php"; // está en la misma carpeta
include_once __DIR__ . "/TrabajadorBD.php"; // también en la misma carpeta
include_once __DIR__ . "/../modelos/Trabajador.php"; // sube una carpeta y entra en modelos





// Crear trabajador de prueba
function insertarTrabajador(){
    include_once __DIR__ . "/TiendaBD.php";
    include_once __DIR__ . "/../modelos/Tienda.php";

    $trabajador = new Trabajador(
        "88888888Z",
        1,
        "Prueba2",
        "Test",
        "1990-01-01",
        "prueba@test.com",
        "usuarioTest2",
        "claveSegura1234",
        "activo"
    );

    // Ejecutar inserción
    $resultado = TrabajadorBD::insertarTrabajador($trabajador);

    if ($resultado === "duplicado") {
        echo "⚠️ El DNI ya existe.";
    } elseif ($resultado === true) {
        echo "✅ Trabajador insertado correctamente.";
    } else {
        echo "❌ Error al insertar trabajador.";
    }
}

function insertarTienda() {
    $tienda = new Tienda(
        null, // El ID se autoincrementa en la base de datos
        "Calle Falsa 123, Zaragoza",
        "España"
    );

    $resultado = TiendaBD::insertarTienda($tienda);

    if ($resultado === "duplicado") {
        echo "⚠️ La tienda ya está registrada.";
    } elseif ($resultado === true) {
        echo "✅ Tienda insertada correctamente.";
    } else {
        echo "❌ Error al insertar tienda.";
    }
}

function insertarStockNuevo() {
    include_once __DIR__ . "/StockTiendaBD.php";
    include_once __DIR__ . "/../modelos/StockTienda.php";

    $stock = new StockTienda(
        null,       // idStock (autoincremental)
        2,          // idTiendaFk
        6,          // idVideojuegoFk (Minecraft)
        2,          // idPlataformaFk (Xbox Series X) → combinación nueva
        39.99,      // precioNuevo
        29.99,      // precioSeminuevo
        15.00,      // precioCompraGame
        8           // unidades
    );

    $dniTrabajador = "12345678A"; // trabajador válido
    $tipoMovimiento='IN';

    $resultado = StockTiendaBD::insertarStock($stock, $dniTrabajador,$tipoMovimiento);

    if ($resultado === "duplicado") {
        echo "⚠️ Ese stock ya existe. No se puede insertar duplicado.";
    } elseif ($resultado === true) {
        echo "✅ Stock insertado correctamente y movimiento registrado.";
    } else {
        echo "❌ Error al insertar el stock.";
    }
}

function insertarStockDuplicado() {
    include_once __DIR__ . "/StockTiendaBD.php";
    include_once __DIR__ . "/../modelos/StockTienda.php";

    $stock = new StockTienda(
        null,
        1,  // tienda 1
        1,  // videojuego 1 (The Last of Us Part II)
        1,  // plataforma 1 (PlayStation 5) → combinación ya existente
        69.99,
        49.99,
        30.00,
        5
    );

    $dniTrabajador = "12345678A";
    $tipoMovimiento='IN';


    $resultado = StockTiendaBD::insertarStock($stock, $dniTrabajador,$tipoMovimiento);

    if ($resultado === "duplicado") {
        echo "⚠️ Ya existe ese stock. Se debería actualizar en lugar de insertar.";
    } elseif ($resultado === true) {
        echo "✅ Stock insertado correctamente y movimiento registrado.";
    } else {
        echo "❌ Error al insertar el stock.";
    }
}

function actualizarStockTest() {
    include_once __DIR__ . "/StockTiendaBD.php";

    $resultado = StockTiendaBD::actualizarStock(
        1,              // tienda
        1,              // videojuego
        1,              // plataforma
        3,              // cantidad a modificar
        'IN',          // tipo de movimiento
        '12345678A'     // trabajador
    );

    if ($resultado === "no_encontrado") {
        echo "⚠️ No se encontró ese stock.";
    } elseif ($resultado === "tipo_invalido") {
        echo "⚠️ Tipo de movimiento inválido.";
    } elseif ($resultado === true) {
        echo "✅ Stock actualizado y movimiento registrado.";
    } else {
        echo "❌ Error al actualizar el stock.";
    }
}

function insertarVideojuegoTest() {
    include_once __DIR__ . "/VideojuegoBD.php";
    include_once __DIR__ . "/../modelos/Videojuego.php";

    $videojuego = new Videojuego(
        null,
        "Minecraft RTX",
        2020,
        "Mojang"
    );

    $resultado = VideojuegoBD::insertarVideojuego($videojuego);

    if ($resultado === "duplicado") {
        echo "⚠️ El videojuego ya está registrado.";
    } elseif ($resultado === true) {
        echo "✅ Videojuego insertado correctamente.";
    } else {
        echo "❌ Error al insertar el videojuego.";
    }
}

function insertarPlataformaTest() {
    include_once __DIR__ . "/PlataformaBD.php";
    include_once __DIR__ . "/../modelos/Plataforma.php";

    $plataforma = new Plataforma(
        null,
        "PlayStation 6" // nombre nuevo para probar
    );

    $resultado = PlataformaBD::insertarPlataforma($plataforma);

    if ($resultado === "duplicado") {
        echo "⚠️ La plataforma ya está registrada.";
    } elseif ($resultado === true) {
        echo "✅ Plataforma insertada correctamente.";
    } else {
        echo "❌ Error al insertar la plataforma.";
    }
}

function ejecutarMain() {
    include_once __DIR__ . "/Main.php";

    $main = new Main();

    echo "<h2>Total de trabajadores</h2>";
    $main->cuantosTrabajadores();

    echo "<hr>";

    echo "<h2>Videojuegos para plataforma 'PlayStation 5'</h2>";
    $main->queVideojuegos("PlayStation 5");
}




//insertarTrabajador();
//insertarTienda();
//insertarStockNuevo()
//insertarStockDuplicado()
//actualizarStockTest()
//insertarVideojuegoTest()
//insertarPlataformaTest()
ejecutarMain()

?>