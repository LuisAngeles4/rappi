<?php
if (!isset($_SESSION)) {
    session_start();
}

// Si ya está loggeado, redirigir
if (isset($_SESSION['cveUsuario'])) {
    echo "<script>window.location.href='inicio.php?op=bienvenida';</script>";
    exit;
}

// PROCESAR LOGIN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = $_POST['usuario'];
    $pwd     = $_POST['password'];

    // Crear cliente SOAP
    try {
        $cliente = new SoapClient(null, [
            'uri'      => 'http://localhost/',
            'location' => 'http://3.234.189.156/progweb/rappi/servicioweb/servicioweb.php'
        ]);

        // Llamar procedimiento
        $respuesta = $cliente->SP_ACCESO($usuario, $pwd);

    } catch (Exception $e) {
        echo "<script>alert('Error SOAP: " . $e->getMessage() . "');</script>";
        exit;
    }

    // Validar respuesta
    if (!empty($respuesta)) {

        $fila = $respuesta[0]; // Primer registro

        // Crear variables de sesión
        $_SESSION['cveUsuario']  = $fila['USU_CVE'];
        $_SESSION['usuario']     = $fila['USU_USUARIO'];
        $_SESSION['nombre']      = $fila['USU_NOMBRE'];
        $_SESSION['apellido']    = $fila['USU_APEP'];
        $_SESSION['rol']         = $fila['ROL_DESCRIPCION'];
        $_SESSION['foto']        = $fila['USU_FOTO'];

        // Redirigir a bienvenida o donde gustes
        echo "<script>alert('Bienvenido: " . $fila['USU_NOMBRE'] . "');</script>";
        echo "<script>window.location.href='inicio.php?op=bienvenida';</script>";
        exit;

    } else {
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
    }
}
?>

<style>
.login-card {
    max-width: 420px;
    margin: auto;
    background: #fff8f4;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 8px 20px rgba(255, 111, 97, .25);
    border-left: 5px solid #ff6f61;
}
.btn-rappi {
    background: #ff6f00;
    border: none;
}
.btn-rappi:hover {
    background: #e95a00;
}
</style>

<div class="container py-5">

    <div class="login-card">

        <h3 class="fw-bold mb-3 text-center" style="color:#ff6f00;">
            Acceso al Sistema
        </h3>

        <p class="text-center text-muted mb-4">Ingresa tus credenciales</p>

        <form method="POST">

            <!-- Usuario -->
            <div class="mb-3">
                <label class="form-label fw-bold">Usuario</label>
                <input type="text" name="usuario" class="form-control" required>
            </div>

            <!-- Contraseña -->
            <div class="mb-3">
                <label class="form-label fw-bold">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <!-- Botón -->
            <div class="d-grid">
                <button type="submit" class="btn btn-rappi text-white py-2">
                    Ingresar
                </button>
            </div>

        </form>

    </div>

</div>
