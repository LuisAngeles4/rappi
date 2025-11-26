<?php
// Crear cliente SOAP
$cliente = new SoapClient(null, [
    'uri'      => 'http://localhost/',
    'location' => 'http://3.234.189.156/progweb/rappi/servicioweb/servicioweb.php'
]);

// Obtener lista de productos desde la vista
$listaProductos = $cliente->VW_RPT_PRODUCTOS();

$productosPorPagina = 8;        // 2 filas × 4 columnas
$totalProductos = count($listaProductos);
$totalPaginas = ceil($totalProductos / $productosPorPagina);

// Página actual
$paginaActual = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($paginaActual < 1) $paginaActual = 1;
if ($paginaActual > $totalPaginas) $paginaActual = $totalPaginas;

// Calcular límite de productos
$inicio = ($paginaActual - 1) * $productosPorPagina;

// Cortar arreglo sólo para esta página
$productosPagina = array_slice($listaProductos, $inicio, $productosPorPagina);

?>

<!-- ESTILOS SOLO PARA ESTA PÁGINA -->
<style>
        .pagination .page-link {
        color: #ff6f00;
        border: 1px solid #ff6f00;
        font-weight: bold;
    }

    .pagination .page-link:hover {
        background-color: #ff6f00;
        color: white;
    }

    .pagination .page-item.active .page-link {
        background-color: #ff6f00;
        border-color: #ff6f00;
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        color: #ffb366;
        border-color: #ffc799;
    }
        .columna-ofertas {
            background: #ffe6d6;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

    .columna-ofertas h5 {
        color: #ff6f00;
    }

    @media (max-width: 992px) {
        .columna-ofertas {
            display: none;
        }
    }

    .producto-card {
    transition: all .25s ease-in-out;
    border-radius: 12px;
    }
    .producto-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 6px 18px rgba(0,0,0,.18);
    }

    .btn-pagination {
        background-color: #ff6f00;
    }
</style>

<div class="py-5">

    <h2 class="fw-bold text-center mb-3" style="color:#ff6f00;">
        Productos Disponibles
    </h2>

    <p class="text-center text-muted mb-4">
        Aquí podrás ver todos los productos registrados en el sistema.
    </p>

    <div class="row gx-5 px-4">

        <!-- COLUMNA IZQUIERDA -->
        <div class="col-lg-2">
            <div class="columna-ofertas">
                <h5 class="fw-bold text-center mb-3">Ofertas</h5>
                <p class="small fw-semibold">🔥 Burrito $25</p><hr>
                <p class="small fw-semibold">🌮 Tacos $12</p><hr>
                <p class="small fw-semibold">🍟 Papas $10</p><hr>
                <p class="small fw-semibold">🍽️ Chilaquiles $15</p><hr>
                <p class="small fw-semibold">🥤 Refrescos $11</p>
            </div>
        </div>

       <!-- CONTENIDO CENTRAL -->
        <div class="col-lg-8">
            <div class="row g-4">

                <?php if (!empty($productosPagina)) { ?>

                    <?php foreach ($productosPagina as $prod) { ?>
                        <div class="col-md-3">
                            <a href="inicio.php?op=verproducto&id=<?php echo $prod['PRO_ID']; ?>" 
                            style="text-decoration:none; color:inherit;">
                                <div class="card producto-card shadow-sm border-0 text-center p-0">
                                    <img src="<?php echo $prod['PRO_FOTO']; ?>" 
                                        class="img-fluid rounded-top"
                                        style="height:170px; object-fit:cover;">
                                    <div class="p-3">
                                        <h6 class="fw-bold text-dark mb-1">
                                            <?php echo $prod['PRO_NOMBRE']; ?>
                                        </h6>
                                        <p class="text-muted mb-2">$<?php echo $prod['PRO_PRECIO']; ?></p>
                                        <span class="badge bg-warning text-dark px-3 py-2 shadow-sm">
                                            Ver detalles
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php } ?>

                <?php } else { ?>

                    <p class="text-center text-muted">No hay productos registrados.</p>

                <?php } ?>

            </div>

            <!-- PAGINACIÓN -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center">

                    <!-- Botón anterior -->
                    <li class="page-item <?php echo ($paginaActual == 1) ? 'disabled' : ''; ?>">
                        <a class="page-link" 
                        href="inicio.php?op=rptproductos&page=<?php echo $paginaActual - 1; ?>">«</a>
                    </li>

                    <!-- Números de página -->
                    <?php for ($i = 1; $i <= $totalPaginas; $i++) { ?>
                        <li class="page-item <?php echo ($i == $paginaActual) ? 'active' : ''; ?>">
                            <a class="page-link" 
                            href="inicio.php?op=rptproductos&page=<?php echo $i; ?>">
                            <?php echo $i; ?>
                            </a>
                        </li>
                    <?php } ?>

                    <!-- Botón siguiente -->
                    <li class="page-item <?php echo ($paginaActual == $totalPaginas) ? 'disabled' : ''; ?>">
                        <a class="page-link" 
                        href="inicio.php?op=rptproductos&page=<?php echo $paginaActual + 1; ?>">»</a>
                    </li>

                </ul>
            </nav>

        </div>


        <!-- COLUMNA DERECHA -->
        <div class="col-lg-2">
            <div class="columna-ofertas">
                <h5 class="fw-bold text-center mb-3">Ofertas</h5>
                <p class="small fw-semibold">🚚 Envío GRATIS primer pedido</p><hr>
                <p class="small fw-semibold">🍕 Pizza chica 2x1</p><hr>
                <p class="small fw-semibold">🥤 2 refrescos por $15</p><hr>
                <p class="small fw-semibold">🍰 20% en postres</p><hr>
                <p class="small fw-semibold">💥 Combo del día $39</p>
            </div>
        </div>
                
        <div class="text-center mt-5">
            <a href="reportes/reporteproductos.php" 
            class="btn btn-danger px-4 py-2">
            📄 Descargar reporte PDF
            </a>
        </div>

    </div>

</div>
