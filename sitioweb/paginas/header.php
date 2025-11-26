<?php
if (!isset($_SESSION)) {
    session_start();
}
?>

<style>
.logo-header{
    height: 50px;
    width: 50px;
    border-radius: 50px !important;
    padding-left: 15px;
}
.nav-rappi {
    background: #ff6f00;
    padding: 10px 0;
}

.nav-rappi .navbar-brand {
    font-weight: 700;
    font-size: 1.4rem;
    color: white !important;
}

.nav-rappi .nav-link {
    color: #ffeaea !important;
    font-weight: 500;
    margin-right: 15px;
    transition: .2s;
}

.nav-rappi .nav-link:hover {
    color: #ffffff !important;
}

.btn-rappi-login {
    background: white;
    color: #ff4f5a;
    font-weight: 600;
    border-radius: 8px;
    padding: 5px 16px;
    transition: .2s;
}

.btn-rappi-login:hover {
    background: #ffe6e6;
}

.btn-rappi-logout {
    background: #ffffff;
    color: #ff4f5a;
    font-weight: 600;
    border-radius: 30px;
    padding: 5px 18px;
    transition: .2s;
}

.btn-rappi-logout:hover {
    background: #ffe6e6;
}

.user-name {
    color: white;
    font-weight: 600;
    margin-right: 10px;
}

.user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
    margin-right: 8px;
}
</style>


<nav class="navbar navbar-expand-lg nav-rappi shadow-sm">
  <div class="container">
    <!-- Logo img -->
    <img src="imagenes/logo.png" 
         alt="Rappi Pachuca" 
         class="logo-header img-fluid mb-4 rounded shadow"
         style="max-width: 450px;">

    <!-- Logo -->
    <a class="navbar-brand" href="inicio.php?op=bienvenida">
      Rappi Pachuca
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="menu">

      <!-- Izquierda -->
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="inicio.php?op=rptproductos">Productos</a>
            <?php if (isset($_SESSION['cveUsuario'])) { ?>
            <li class="nav-item">
             <a class="nav-link" href="inicio.php?op=adminproductos">Administrar productos</a>
            </li>
            <?php } ?>
          
        </li>
      </ul>

      <!-- Derecha -->
      <ul class="navbar-nav ms-auto">

        <?php if (isset($_SESSION['cveUsuario'])) { ?>

            <!-- AVATAR + NOMBRE -->
            <li class="nav-item d-flex align-items-center">

                <?php if (!empty($_SESSION['foto'])) { ?>
                    <img src="<?php echo $_SESSION['foto']; ?>" class="user-avatar">
                <?php } ?>

                <span class="user-name">
                    <?php echo "¡Hola! " , $_SESSION['nombre']; ?>
                </span>

                <a class="btn btn-rappi-logout" href="paginas/logout.php">Cerrar sesión</a>
            </li>

        <?php } else { ?>

            <li class="nav-item">
                <a class="btn btn-rappi-login" href="inicio.php?op=acceso">
                    Acceso
                </a>
            </li>

        <?php } ?>

      </ul>

    </div>
  </div>
</nav>
