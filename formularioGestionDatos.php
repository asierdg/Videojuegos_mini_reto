<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Datos - Game</title>
  <link rel="stylesheet" href="php/estilos/css/bootstrap.min.css">
  <link rel="stylesheet" href="php/estilos/estilos.css">
  <link rel="icon" href="php/estilos/imagenes/Game-logo.png">
</head>
<body class="pagina_fondo">

  <div class="contenedor_login">
    <h1 class="titulo_principal">GESTIÓN DE TIENDA, VIDEOJUEGO Y PLATAFORMA</h1>
    <p class="texto_descriptivo">Mantenimiento Datos del sistema</p>

    <div class="row">

      <!-- Columna Tienda -->
      <div class="col-md-4">
        <form class="formulario_login" action="php/src/controladores/registroTienda.php" method="post">
          <h4 class="text-center mb-3">Tienda</h4>
          <div class="campo_input">
            <input type="text" name="direccion" placeholder="Dirección" required>
          </div>
          <div class="campo_input">
            <input type="text" name="pais" placeholder="País" required>
          </div>
          <button type="submit" class="boton_accion">Registrar Tienda</button>
          <button type="reset" class="btn btn-warning">Resetear</button>
        </form>
      </div>

      <!-- Columna Videojuego -->
      <div class="col-md-4">
        <form class="formulario_login" action="php/src/controladores/registroVideojuego.php" method="post">
          <h4 class="text-center mb-3">Videojuego</h4>
          <div class="campo_input">
            <input type="text" name="titulo" placeholder="Título" required>
          </div>
          <div class="campo_input">
            <input type="number" name="ano_publicacion" placeholder="Año publicación">
          </div>
          <div class="campo_input">
            <input type="text" name="estudio_desarrollo" placeholder="Estudio de desarrollo">
          </div>
          <button type="submit" class="boton_accion">Registrar Videojuego</button>
          <button type="reset" class="btn btn-warning">Resetear</button>
        </form>
      </div>

      <!-- Columna Plataforma -->
      <div class="col-md-4">
        <form class="formulario_login" action="php/src/controladores/registroPlataforma.php" method="post">
          <h4 class="text-center mb-3">Plataforma</h4>
          <div class="campo_input">
            <input type="text" name="nombre" placeholder="Nombre de la plataforma" required>
          </div>
          <button type="submit" class="boton_accion">Registrar Plataforma</button>
          <button type="reset" class="btn btn-warning">Resetear</button>
        </form>
      </div>

    </div>
  </div>

</body>
</html>

