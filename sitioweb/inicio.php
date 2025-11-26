<?php
if (!isset($_SESSION)) {
    session_start();
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0");
}

// Detectar operación solicitada
$op = isset($_GET['op']) ? $_GET['op'] : 'bienvenida';

// Rutas válidas dentro de /paginas
$paginas = [
    'bienvenida'        => 'paginas/bienvenida.php',
    'acceso'            => 'paginas/acceso.php',
    'rptproductos'      => 'paginas/rptproductos.php',
    'verproducto'       => 'paginas/verproducto.php',
    'adminproductos'    => 'paginas/adminproductos.php'
];

// Validar ruta final
$paginaCargar = isset($paginas[$op]) ? $paginas[$op] : 'paginas/bienvenida.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rappi Pachuca</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS (CDN para asegurar que funcione) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Estilo global -->
    <style>
        body {
            font-family: 'Baloo 2', cursive;
            background-color: #fafafa;
        }

        h1, h2, h3, .fw-bold {
            font-family: 'Baloo 2', cursive;
        }

        p, a, button, .lead {
            font-family: 'Poppins', sans-serif;
        }
    </style>

</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    <!-- Header -->
    <?php include 'paginas/header.php'; ?>


    <!-- CONTENIDO CENTRAL -->
    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <?php include $paginaCargar; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'paginas/footer.php'; ?>

    <!-- Bootstrap JS (bundle, con Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>

</body>
</html>
