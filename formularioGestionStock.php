<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Stock - Game</title>

    <link rel="stylesheet" href="php/estilos/css/bootstrap.min.css">
    <link rel="stylesheet" href="php/estilos/estilos.css">
    <link rel="icon" href="php/estilos/imagenes/Game-logo.png">
</head>

<body class="pagina_fondo">
    <!-- HEADER -->
    <header class="d-flex justify-content-between align-items-center flex-wrap contenedor_index px-3">
        <!-- Logo -->
        <a href="index.php">
            <img src="php/estilos/imagenes/Game-logo.png" alt="GAME" style="max-width:80px;">
        </a>

        <!-- Gestionar videojuegos -->
        <div class="text-center mx-3">
            <h6 class="m-0">Gestionar videojuegos</h6>
            <div class="d-flex align-items-center justify-content-center gap-2 mt-1">
                <img src="php/estilos/imagenes/mandoVideoconsola.png" alt="Videojuegos" style="width:40px; height:auto;">
                <a href="formularioGestionStock.php" class="btn btn-success btn-sm px-2 py-1">Stock</a>
                <a href="formularioGestionDatos.php" class="btn btn-primary btn-sm px-2 py-1">Datos</a>
            </div>
        </div>

        <!-- Gestionar trabajadores -->
        <div class="text-center mx-3">
            <h6 class="m-0">Gestionar trabajadores</h6>
            <a href="formularioTrabajador.php">
                <img src="php/estilos/imagenes/trabajador.png" alt="Trabajadores" style="width:40px;" class="mt-1">
            </a>
        </div>

        <!-- Búsquedas -->
        <div class="text-center mx-3">
            <h6 class="m-0">Búsquedas</h6>
            <a href="listas.php">
                <img src="php/estilos/imagenes/lupa.png" alt="Búsquedas" style="width:40px;" class="mt-1">
            </a>
        </div>

        <!-- Imagen derecha -->
        <img src="php/estilos/imagenes/inteligentes.png" alt="INTELigentes" style="max-width:100px;">
    </header>   


    <div class="contenedor_login">
        <h1 class="titulo_principal">GESTIÓN DE STOCK</h1>
        <p class="texto_descriptivo">Selecciona tienda, videojuego y plataforma para gestionar el stock</p>

        <form class="formulario_login" action="php/src/controladores/registroStock.php" method="post">

            <!-- Selección de tienda -->
            <div class="campo_input">
                <select name="id_tienda_fk" required title="Selecciona una tienda registrada. Si no aparece, ve a 'Datos' para añadirla.">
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
                <select name="id_videojuego_fk" required title="Selecciona un videojuego registrado. Si falta, añádelo en 'Datos'.">
                    <option value="" disabled selected>Selecciona videojuego</option>
                    <?php
                    include_once "php/src/basedatos/VideojuegoBD.php";
                    $videojuegos = VideojuegoBD::obtenerTodos();
                    foreach ($videojuegos as $v) {
                        echo "<option value='{$v->getIdVideojuego()}'>{$v->getTitulo()} ({$v->getAnoPublicacion()})</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Selección de plataforma -->
            <div class="campo_input">
                <select name="id_plataforma_fk" required title="Selecciona la plataforma (consola o sistema). Se gestiona en 'Datos'.">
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
                <input type="number" step="0.01" min="0" max="1000" name="precio_nuevo" placeholder="Precio nuevo (€)" required title="Precio de venta del juego nuevo en euros. Obligatorio.">
            </div>
            <div class="campo_input">
                <input type="number" step="0.01" min="0" max="1000" name="precio_seminuevo" placeholder="Precio seminuevo (€)" title="Precio de venta del juego seminuevo en euros. Opcional.">
            </div>
            <div class="campo_input">
                <input type="number" step="0.01" min="0" max="1000" name="precio_compra_game" placeholder="Precio compra GAME (€)" required title="Precio al que GAME compra el juego. Obligatorio.">
            </div>
            <div class="campo_input">
                <input type="number" name="unidades" min="0" max="10000" placeholder="Unidades" required title="Número de copias de la operacion para corrección Stock. Obligatorio.">
            </div>

            <!-- Movimiento -->
            <div class="campo_input">
                <select name="tipo_movimiento" required title="Selecciona el tipo de movimiento: IN para entrada de stock, OUT para salida.">
                    <option value="" disabled selected>Tipo de movimiento</option>
                    <option value="IN">Entrada (IN)</option>
                    <option value="OUT">Salida (OUT)</option>
                </select>
            </div>

            <!-- Botones -->
            <button type="submit" class="boton_accion" title="Registrar stock: envía los datos del formulario a la base de datos.">Registrar stock</button>
            <button type="reset" class="btn btn-warning" title="Limpiar formulario: borra todos los campos del formulario.">Limpiar Formulario</button>

        </form>
    </div>

</body>

</html>
