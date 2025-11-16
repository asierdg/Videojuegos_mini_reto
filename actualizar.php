<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar - Game</title>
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
    <div class="overlay"></div>

    <div class="contenedor_login">
        <h1 class="titulo_principal">ACTUALIZAR ESTADO DEL TRABAJADOR</h1>
        <p class="texto_descriptivo">Actualiza el estado de tu trabajador para seguir con la aventura</p>

        <!-- Mantenemos el mismo formulario, solo cambiamos la extensión del action -->
        <form class="formulario_login" action="php/src/basedatos/actualizarBD.php" method="post">
            <div class="campo_input">
                <input type="text" name="dni" placeholder="DNI" required>
            </div>

             <div class="campo_input">
                <select name="estado" required>
                    <option value="" disabled selected>Estado</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
            <button type="submit" class="boton_accion">Actualizar</button>
        </form>
    </div> 

</body>
</html>
