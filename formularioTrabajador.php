<?php
include_once __DIR__ . "/php/src/basedatos/obtenerTiendas.php";

// Aquí recibimos un array con los IDs disponibles.
$tiendas = obtenerTiendas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de empleados - Game</title>

    <link rel="stylesheet" href="php/estilos/estilos.css">
    <link rel="icon" href="php/estilos/imagenes/Game-logo.png">
</head>
<body class="pagina_fondo">

    <div class="contenedor_login">
        <h1 class="titulo_principal">REGISTRO DE EMPLEADOS</h1>
        <p class="texto_descriptivo">Introduce los datos del nuevo trabajador</p>

        <form class="formulario_login" action="php/src/basedatos/insertarNuevoEmpleado.php" method="post">

            <div class="campo_input">
                <input type="text" name="dni" placeholder="DNI" required>
            </div>

            <div class="campo_input">
                <select name="id_tienda_fk" required>
                    <option value="" disabled selected>Selecciona una tienda</option>

                    <?php
                    // Si hay tiendas, las mostramos en el desplegable.
                    if (!empty($tiendas)) {
                        foreach ($tiendas as $idTienda) {
                            echo "<option value='$idTienda'>$idTienda</option>";
                        }
                    } else {
                        // Si el array viene vacío, mostramos un mensaje en el select.
                        echo "<option value='' disabled>No hay tiendas disponibles</option>";
                    }
                    ?>

                </select>
            </div>

            <div class="campo_input">
                <input type="text" name="nombre" placeholder="Nombre" required>
            </div>

            <div class="campo_input">
                <input type="text" name="apellidos" placeholder="Apellidos" required>
            </div>

            <div class="campo_input">
                <input type="date" name="fecha_nacimiento" required>
            </div>

            <div class="campo_input">
                <input type="email" name="email" placeholder="Correo electrónico" required>
            </div>

            <div class="campo_input">
                <input type="text" name="usuario" placeholder="Usuario" required>
            </div>

            <div class="campo_input">
                <input type="password" name="contrasena" placeholder="Contraseña" required>
            </div>

            <div class="campo_input">
                <input type="password" name="contrasena_repetida" placeholder="Repite la contraseña" required>
            </div>

            <div class="campo_input">
                <select name="estado" required>
                    <option value="" disabled selected>Estado</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>

            <button type="submit" class="boton_accion">Registrar empleado</button>
        </form>

        <p class="texto_descriptivo" style="margin-top: 15px;">
            ¿Ya existe el empleado? 
            <a href="login.html" style="color:#b00284;">Iniciar sesión</a>
        </p>
    </div>

</body>
</html>
