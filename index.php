<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Videojuegos - GAME</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS propio -->
    <link rel="stylesheet" href="php/estilos/estilos.css">
    <link rel="icon" href="php/estilos/imagenes/Game-logo.png">
</head>
<body class="pagina_fondo">

    <!-- HEADER -->
    <header class="d-flex justify-content-between align-items-center flex-wrap contenedor_index">
        <img src="php/estilos/imagenes/Game-logo.png" alt="GAME" max width="100px">
        <h1 class="titulo_principal text-center m-0">GESTIÓN DE VIDEOJUEGOS</h1>
        <img src="php/estilos/imagenes/inteligentes.png" alt="INTELigentes" max width="120px">
    </header>

    <!-- TITULO BIENVENIDA -->
    <h2 class="titulo_principal text-center my-5">¡Bienvenido a GAME!</h2>

    <!-- SECCIONES -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <!-- Gestionar Videojuegos -->
            <div class="col-md-4">
                <div class="contenedor_index section-card text-center">
                    <img src="php/estilos/imagenes/mandoVideoconsola.png" alt="Videojuegos">
                    <h3 class="titulo_principal">Gestionar videojuegos</h3>
                    <p class="texto_descriptivo">Acceso rápido a stock y datos.</p>

                    <div class="d-flex justify-content-center gap-2 mt-2">
                        <a href="formularioGestionStock.php" class="btn btn-success btn-sm">Stock</a>
                        <a href="formularioGestionDatos.php" class="btn btn-primary btn-sm">Datos</a>
                    </div>
                </div>
            </div>


            <!-- Gestionar Trabajadores -->
            <a href="formularioTrabajador.php" class="col-md-4 text-decoration-none">
                <div class="contenedor_index section-card">
                    <img src="php/estilos/imagenes/trabajador.png" alt="Trabjadores">
                    <h3 class="titulo_principal">Gestionar trabajadores</h3>
                    <p class="texto_descriptivo">Altas y bajas de todos los trabajadores de la tienda.</p>
                </div>
            </a>

            <!-- Listas -->
            <a href="listas.php" class="col-md-4 text-decoration-none">
                <div class="contenedor_index section-card">
                    <img src="php/estilos/imagenes/lupa.png" alt="Búsquedas">
                    <h3 class="titulo_principal">Búsquedas</h3>
                    <p class="texto_descriptivo">Listar los datos de los videojuegos y trabajadores de la tienda.</p>
                </div>
            </a>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="contenedor_index mt-5 text-center">
        <p class="texto_descriptivo">2025 GAME - Página oficial ©</p>
        <p class="texto_descriptivo">
            <a href="https://www.facebook.com/?locale=es_ES">Facebook</a> |
            <a href="https://www.instagram.com/">Instagram</a> |
            <a href="https://x.com/?lang=es">Twitter</a>
        </p>
        <p class="texto_descriptivo">
            <a href="https://www.google.com/maps">📍Ubicación</a> |
            <a href="https://workspace.google.com/intl/es/gmail/">✉️ Contáctanos</a>
        </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
