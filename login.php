<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Game</title>
    <link rel="stylesheet" href="php/estilos/estilos.css">
    <link rel="icon" href="php/estilos/imagenes/Game-logo.png">
</head>
<body class="pagina_fondo">

    <div class="overlay"></div>

    <div class="contenedor_login">
        <h1 class="titulo_principal">LOGIN - GAME</h1>
        <p class="texto_descriptivo">Introduce tus credenciales para comenzar la aventura</p>

        <!-- Mantenemos el mismo formulario, solo cambiamos la extensión del action -->
        <form class="formulario_login" action="php/src/basedatos/loginBD.php" method="post">
            <div class="campo_input">
                <input type="text" name="usuario" placeholder="Usuario" required>
            </div>
            <div class="campo_input">
                <input type="password" name="contrasena" placeholder="Contraseña" required>
            </div>
            <button type="submit" class="boton_accion">Entrar</button>
        </form>
    </div> 

</body>
</html>
