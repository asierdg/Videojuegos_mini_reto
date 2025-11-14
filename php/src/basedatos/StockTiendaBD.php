<?php
include_once __DIR__ . "/conexionBD.php";
include_once __DIR__ . "/../modelos/StockTienda.php";
include_once __DIR__ . "/../modelos/RegistroMovimiento.php";
include_once __DIR__ . "/RegistroMovimientoBD.php";


class StockTiendaBD
{

    public static function insertarStock(StockTienda $stock, $dniTrabajador, $tipoMovimiento)
    {
        $conexion = conexionBD();

        // Verificar si ya existe ese stock (misma tienda, videojuego y plataforma)
        $idTiendaFk = $stock->getIdTiendaFk();
        $idVideojuegoFk = $stock->getIdVideojuegoFk();
        $idPlataformaFk = $stock->getIdPlataformaFk();

        $consulta = $conexion->prepare("SELECT id_stock FROM stocktienda WHERE id_tienda_fk = ? AND id_videojuego_fk = ? AND id_plataforma_fk = ?");
        if (!$consulta) {
            die("Error al preparar la verificación de duplicado: " . $conexion->error);
        }

        $consulta->bind_param("iii", $idTiendaFk, $idVideojuegoFk, $idPlataformaFk);
        $consulta->execute();
        $resultado = $consulta->get_result();

        if ($resultado->fetch_assoc()) {
            return "duplicado";
        }

        $consulta->close();

        // Insertar nuevo stock
        $sql = "INSERT INTO stocktienda (id_tienda_fk, id_videojuego_fk, id_plataforma_fk, precio_nuevo, precio_seminuevo, precio_compra_game, unidades)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        if (!$stmt) {
            die("Error en la preparación del insert de stock: " . $conexion->error);
        }

        $precioNuevo = $stock->getPrecioNuevo();
        $precioSeminuevo = $stock->getPrecioSeminuevo();
        $precioCompraGame = $stock->getPrecioCompraGame();
        $unidades = $stock->getUnidades();

        $stmt->bind_param("iiidddi", $idTiendaFk, $idVideojuegoFk, $idPlataformaFk, $precioNuevo, $precioSeminuevo, $precioCompraGame, $unidades);
        $resultadoStock = $stmt->execute();

        // Obtener el ID del nuevo stock insertado
        $idStockInsertado = $stmt->insert_id;

        $stmt->close();

        // Registrar movimiento en RegistroMovimiento        
        $resultadoMovimiento = RegistroMovimientoBD::insertarMovimiento($dniTrabajador, $idStockInsertado, $tipoMovimiento);

        $conexion->close();
        return ($resultadoStock && $resultadoMovimiento) ? true : false;
    }

    public static function actualizarStock($idTiendaFk, $idVideojuegoFk, $idPlataformaFk, $cantidad, $tipoMovimiento, $dniTrabajador, $precioNuevo, $precioSeminuevo, $precioCompraGame)
    {
        $conexion = conexionBD();

        // Buscar el stock existente
        $consulta = $conexion->prepare("SELECT id_stock, unidades FROM stocktienda WHERE id_tienda_fk = ? AND id_videojuego_fk = ? AND id_plataforma_fk = ?");
        if (!$consulta) {
            die("Error al preparar la consulta de stock existente: " . $conexion->error);
        }

        $consulta->bind_param("iii", $idTiendaFk, $idVideojuegoFk, $idPlataformaFk);
        $consulta->execute();
        $resultado = $consulta->get_result();

        $stock = $resultado->fetch_assoc();
        if (!$stock) {
            return "no_encontrado";
        }

        $idStock = $stock['id_stock'];
        $unidadesActuales = $stock['unidades'];

        // Calcular nuevas unidades
        if ($tipoMovimiento === 'IN') {
            $nuevasUnidades = $unidadesActuales + $cantidad;
        } elseif ($tipoMovimiento === 'OUT') {
            $nuevasUnidades = max(0, $unidadesActuales - $cantidad); // evitamos negativos
        } else {
            return "tipo_invalido";
        }

        // Actualizar unidades y precios en stock
        $update = $conexion->prepare("UPDATE stocktienda 
            SET unidades = ?, precio_nuevo = ?, precio_seminuevo = ?, precio_compra_game = ? 
            WHERE id_stock = ?");
        if (!$update) {
            die("Error al preparar la actualización de stock: " . $conexion->error);
        }

        $update->bind_param("idddi", $nuevasUnidades, $precioNuevo, $precioSeminuevo, $precioCompraGame, $idStock);
        $resultadoUpdate = $update->execute();
        $update->close();

        // Registrar movimiento
        $resultadoMov = RegistroMovimientoBD::insertarMovimiento($dniTrabajador, $idStock, $tipoMovimiento);

        $conexion->close();
        return ($resultadoUpdate && $resultadoMov) ? true : false;
    }


    public static function obtenerVideojuegosPorPlataforma($idTienda, $plataformaNombre)
    {
        $conexion = conexionBD();

        $sql = "SELECT v.titulo, v.ano_publicacion, v.estudio_desarrollo, s.precio_nuevo, s.precio_seminuevo, s.unidades
                FROM stocktienda s
                JOIN videojuego v ON s.id_videojuego_fk = v.id_videojuego
                JOIN plataforma p ON s.id_plataforma_fk = p.id_plataforma
                WHERE s.id_tienda_fk = ? AND p.nombre = ?";

        $consulta = $conexion->prepare($sql);
        if (!$consulta) {
            die("Error al preparar la consulta de videojuegos por plataforma: " . $conexion->error);
        }

        $consulta->bind_param("is", $idTienda, $plataformaNombre);
        $consulta->execute();
        $resultado = $consulta->get_result();

        $videojuegos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $videojuegos[] = $fila;
        }

        $consulta->close();
        $conexion->close();

        return $videojuegos;
    }

    public static function obtenerPorTienda($idTienda)
    {
        $conexion = conexionBD();

        $sql = "SELECT id_stock, id_tienda_fk, id_videojuego_fk, id_plataforma_fk, precio_nuevo, precio_seminuevo, precio_compra_game, unidades
                FROM stocktienda
                WHERE id_tienda_fk = ?";

        $consulta = $conexion->prepare($sql);
        if (!$consulta) {
            die("Error al preparar la consulta de stock por tienda: " . $conexion->error);
        }

        $consulta->bind_param("i", $idTienda);
        $consulta->execute();
        $resultado = $consulta->get_result();

        $stocks = [];
        while ($fila = $resultado->fetch_assoc()) {
            $stocks[] = new StockTienda(
                $fila['id_stock'],
                $fila['id_tienda_fk'],
                $fila['id_videojuego_fk'],
                $fila['id_plataforma_fk'],
                $fila['precio_nuevo'],
                $fila['precio_seminuevo'],
                $fila['precio_compra_game'],
                $fila['unidades']
            );
        }

        $consulta->close();
        $conexion->close();

        return $stocks;
    }

    public static function existeStock($idTiendaFk, $idVideojuegoFk, $idPlataformaFk) {
        $conexion = conexionBD();
        $consulta = $conexion->prepare("SELECT id_stock FROM stocktienda WHERE id_tienda_fk = ? AND id_videojuego_fk = ? AND id_plataforma_fk = ?");
        if (!$consulta) {
            die("Error al preparar la verificación de stock existente: " . $conexion->error);
        }

        $consulta->bind_param("iii", $idTiendaFk, $idVideojuegoFk, $idPlataformaFk);
        $consulta->execute();
        $resultado = $consulta->get_result();

        $existe = $resultado->fetch_assoc() ? true : false;

        $consulta->close();
        $conexion->close();

        return $existe;
    }

}
