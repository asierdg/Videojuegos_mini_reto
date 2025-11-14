<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Stock - Game</title>

    <link rel="stylesheet" href="php\estilos\css\bootstrap.min.css">
    <link rel="stylesheet" href="php/estilos/estilos.css">
    <link rel="icon" href="/php/estilos/imagenes/Game-logo.png">
</head>
<body class="pagina_fondo">

    <div class="contenedor_login">
        <h1 class="titulo_principal">GESTIÓN DE STOCK</h1>
        <p class="texto_descriptivo">Selecciona tienda, videojuego y plataforma para gestionar el stock</p>

        <form class="formulario_login" action="php/src/controladores/registroSock.php" method="post">

            <!-- Selección de tienda -->
            <div class="campo_input">
                <select name="id_tienda_fk" required>
                    <option value="" disabled selected>Selecciona tienda</option>
                    <?php
                        include_once "php/src/basedatos/TiendaBD.php";
                        $tiendas = TiendaBD::obtenerTodas();
                        foreach ($tiendas as $t) {
                            echo "<option value='{$t->getIdTienda()}'>{$t->getDireccion()} - {$t->getPais()}</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Selección de videojuego -->
            <div class="campo_input">
                <select name="id_videojuego_fk" required>
                    <option value="" disabled selected>Selecciona videojuego</option>
                    <?php
                        include_once "php/src/basedatos/VideojuegoBD.php";
                        // Aquí necesitarías un método obtenerTodos() en VideojuegoBD
                        // similar a obtenerTodas() en TiendaBD
                        $videojuegos = VideojuegoBD::obtenerTodos();
                        foreach ($videojuegos as $v) {
                            echo "<option value='{$v->getIdVideojuego()}'>{$v->getTitulo()} ({$v->getAnoPublicacion()})</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Selección de plataforma -->
            <div class="campo_input">
                <select name="id_plataforma_fk" required>
                    <option value="" disabled selected>Selecciona plataforma</option>
                    <?php
                        include_once "php/src/basedatos/PlataformaBD.php";
                        $plataformas = PlataformaBD::obtenerTodas();
                        foreach ($plataformas as $p) {
                            echo "<option value='{$p->getIdPlataforma()}'>{$p->getNombre()}</option>";
                        }
                    ?>
                </select>
            </div>

            <!-- Precios y unidades -->
            <div class="campo_input">
                <input type="number" step="0.01" name="precio_nuevo" placeholder="Precio nuevo (€)" required>
            </div>
            <div class="campo_input">
                <input type="number" step="0.01" name="precio_seminuevo" placeholder="Precio seminuevo (€)">
            </div>
            <div class="campo_input">
                <input type="number" step="0.01" name="precio_compra_game" placeholder="Precio compra GAME (€)" required>
            </div>
            <div class="campo_input">
                <input type="number" name="unidades" placeholder="Unidades" required>
            </div>

            <!-- Movimiento -->
            <div class="campo_input">
                <select name="tipo_movimiento" required>
                    <option value="" disabled selected>Tipo de movimiento</option>
                    <option value="IN">Entrada (IN)</option>
                    <option value="OUT">Salida (OUT)</option>
                </select>
            </div>

            <button type="submit" class="boton_accion">Registrar stock</button>
            <button type="reset" class="btn btn-warning">Limpiar Formulario</button>



            
        </form>
    </div>

</body>
</html>
