<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Gestión de Datos - Game</title>
  <link rel="stylesheet" href="php/estilos/css/bootstrap.min.css">
  <link rel="stylesheet" href="php/estilos/estilosDatos.css">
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
    <h1 class="titulo_principal">GESTIÓN DE TIENDA, VIDEOJUEGO Y PLATAFORMA</h1>
    <p class="texto_descriptivo">Mantenimiento Datos del sistema</p>

    <div class="row g-4">

      <!-- Columna Tienda -->
      <div class="col-12 col-lg-4">
        <form class="formulario_login" action="php/src/controladores/registroTienda.php" method="post">
          <h4 class="text-center mb-3">Tienda</h4>
          <div class="campo_input">
            <input type="text" name="direccion" placeholder="Dirección" required>
          </div>
          <div class="campo_input">
            <select name="pais" required>
              <option value="" disabled selected>Selecciona país</option>
              <option value="España">España</option>
              <option value="Portugal">Portugal</option>
            </select>
          </div>

          <button type="submit" class="boton_accion">Registrar Tienda</button>
          <button type="reset" class="btn btn-warning">Limpiar Formulario</button>
        </form>
      </div>

      <!-- Columna Videojuego -->
      <div class="col-12 col-lg-4">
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
          <button type="reset" class="btn btn-warning">Limpiar Formulario</button>
        </form>
      </div>

      <!-- Columna Plataforma -->
      <div class="col-12 col-lg-4">
        <form class="formulario_login" action="php/src/controladores/registroPlataforma.php" method="post">
          <h4 class="text-center mb-3">Plataforma</h4>
          <div class="campo_input">
            <input type="text" name="nombre" placeholder="Nombre de la plataforma" required>
          </div>
          <button type="submit" class="boton_accion">Registrar Plataforma</button>
          <button type="reset" class="btn btn-warning">Limpiar Formulario</button>
        </form>
      </div>

    </div>
  </div>

</body>

</html>