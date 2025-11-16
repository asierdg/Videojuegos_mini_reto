<?php
include_once __DIR__ . "/php/src/basedatos/conexionBD.php";
$conexion = conexionBD();

// Videojuegos
$sqlVideojuegos = "
    SELECT id_videojuego, titulo, ano_publicacion, estudio_desarrollo
    FROM videojuego
";
$videojuegos = $conexion->query($sqlVideojuegos);

// Trabajadores
$sqlTrabajadores = "
    SELECT dni, id_tienda_fk, nombre, apellidos, fecha_nacimiento, email, usuario, estado
    FROM trabajador
";
$trabajadores = $conexion->query($sqlTrabajadores);
?>

<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <title>Listas - GAME</title>
    <link rel="stylesheet" href="php/estilos/css/bootstrap.min.css">
    <link rel='stylesheet' href='php/estilos/estilos.css'>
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

<div class="contenedor_index">

    <h1 class="titulo_principal">Listado de Videojuegos</h1>

    <table class="tabla_listado">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Año</th>
            <th>Estudio</th>
        </tr>

        <?php
        if ($videojuegos && $videojuegos->num_rows > 0) {
            while ($v = $videojuegos->fetch_assoc()) {
                echo "
                    <tr>
                        <td>{$v['id_videojuego']}</td>
                        <td>{$v['titulo']}</td>
                        <td>{$v['ano_publicacion']}</td>
                        <td>{$v['estudio_desarrollo']}</td>
                    </tr>
                ";
            }
        } else {
            echo "<tr><td colspan='4'>No hay videojuegos registrados.</td></tr>";
        }
        ?>
    </table>

    <br><hr><br>

    <h1 class="titulo_principal">Listado de Trabajadores</h1>

    <table class="tabla_listado">
        <tr>
            <th>DNI</th>
            <th>ID Tienda</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Fecha Nacimiento</th>
            <th>Email</th>
            <th>Usuario</th>
            <th>Estado</th>
        </tr>

        <?php
        if ($trabajadores && $trabajadores->num_rows > 0) {
            while ($t = $trabajadores->fetch_assoc()) {
                echo "
                    <tr>
                        <td>{$t['dni']}</td>
                        <td>{$t['id_tienda_fk']}</td>
                        <td>{$t['nombre']}</td>
                        <td>{$t['apellidos']}</td>
                        <td>{$t['fecha_nacimiento']}</td>
                        <td>{$t['email']}</td>
                        <td>{$t['usuario']}</td>
                        <td>{$t['estado']}</td>
                    </tr>
                ";
            }
        } else {
            echo "<tr><td colspan='8'>No hay empleados registrados.</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>