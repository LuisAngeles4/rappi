<?php
if (!isset($_SESSION)) {
    session_start();
}

// Destruir todo
session_unset();
session_destroy();

// Evitar volver con botón atrás
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

echo "<script>
alert('Sesión cerrada correctamente');
window.location.href='../inicio.php?op=acceso';
</script>";
exit;
?>
