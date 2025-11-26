<?php
if (!isset($_SESSION)){
    session_start();
}
?>
<style>
    .logo {
        height: 75px;
        width: 75px;
        border-radius: 15px;
    }
</style>

<div class="text-center py-5">

    <!-- Título principal -->
    <h1 class="fw-bold mb-3" style="color:#ff6f00;">
        Bienvenido a Rappi Pachuca
    </h1>

        <!-- Imagen de portada -->
    <img src="imagenes/logo.png" 
         alt="Rappi Pachuca" 
         class="logo img-fluid mb-4 rounded shadow"
         style="max-width: 450px;">

    <!-- Subtítulo -->
    <p class="lead mb-4">
        Tu plataforma local de pedidos y entregas rápidas.<br>
        ¡Porque en Pachuca también se puede pedir con estilo! <br>

        Pachuca pide, ¡nosotros llegamos!
    </p>

    <!-- Botones principales -->
    <div class="d-flex justify-content-center gap-3 mt-4">

    <!-- Botón Ver Productos -->
    <a href="inicio.php?op=rptproductos" class="btn btn-lg" 
       style="background-color:#ff6f00; color:white;">
        <i class="bi bi-bag-fill"></i> Ver Productos
    </a>

    <!-- Botón Iniciar o Cerrar sesión -->
    <?php if (isset($_SESSION['cveUsuario'])): ?>
        
        <a href="paginas/logout.php" class="btn btn-lg btn-outline-dark">
            <i class="bi bi-person-circle"></i> Cerrar Sesión
        </a>

    <?php else: ?>

        <a href="inicio.php?op=acceso" class="btn btn-lg btn-outline-dark">
            <i class="bi bi-person-circle"></i> Iniciar Sesión
        </a>

    <?php endif; ?>

</div>


</div>
