<?php

// Validar ID
if (!isset($_GET['id'])) {
    echo "<script>alert('No se recibió el ID del producto');</script>";
    echo "<script>window.location.href='inicio.php?op=rptproductos';</script>";
    exit;
}

$id = $_GET['id'];

// SOAP CLIENTE
try {
    $cliente = new SoapClient(null, [
        'uri'      => 'http://localhost/',
        'location' => 'http://3.234.189.156/progweb/rappi/servicioweb/servicioweb.php'
    ]);

    $lista = $cliente->VW_RPT_PRODUCTOS();

} catch (Exception $e) {
    echo "ERROR SOAP: " . $e->getMessage();
    exit;
}

// Buscar producto
$producto = null;
foreach ($lista as $p) {
    if ($p['PRO_ID'] == $id) {
        $producto = $p;
        break;
    }
}

if (!$producto) {
    echo "<script>alert('Producto no encontrado');</script>";
    echo "<script>window.location.href='inicio.php?op=rptproductos';</script>";
    exit;
}

// $telefono = preg_replace('/\D/', '', $producto['TELEFONO']); // sólo números
$telefono = "+527721111772" ; // prefijo para México
$mensaje = urlencode("Hola, estoy interesado en tu producto: " . $producto['PRO_NOMBRE']);
$linkWhats = "https://wa.me/{$telefono}?text={$mensaje}";

?>

<style>
.detalle-card {
    max-width: 450px;
    margin: auto;
    background: #fffaf7;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 8px 18px rgba(255, 110, 80, .35);
    border-left: 6px solid #ff6f61;
}
.btn-whatsapp {
    background: #25D366;
    padding: 10px 20px;
    border-radius: 40px;
    color: white;
    font-weight: bold;
    text-decoration:none;
}
.btn-whatsapp:hover {
    background: #1ea851;
    color: white;
}
</style>


<div class="container py-5">
    <h2 class="fw-bold text-center mb-3" style="color:#ff6f00;">
        ¡Continua con tu compra!
    </h2>
    <div class="detalle-card">

        <img src="<?php echo $producto['PRO_FOTO']; ?>" 
             class="img-fluid rounded mb-3"
             style="height:230px; object-fit:cover; width:100%;">

        <h3 class="fw-bold text-danger"><?php echo $producto['PRO_NOMBRE']; ?></h3>

        <p class="text-muted fs-5">$<?php echo $producto['PRO_PRECIO']; ?></p>

        <p><strong>Descripción:</strong> <?php echo $producto['PRO_DESCRIPCION']; ?></p>

        <div class="text-center my-3">
            <a href="<?php echo $linkWhats; ?>" 
                target="_blank"
                class="btn-whatsapp">
                📲 Enviar mensaje al vendedor
            </a>
        </div>

        <hr>

        <h6 class="fw-bold">Detalles del vendedor</h6>
        <p><strong>Nickname:</strong> "<?php echo $producto['ALIAS']; ?>"</p>
 

        <div class="text-center mt-4">
            <a href="inicio.php?op=rptproductos" class="btn btn-outline-danger px-4">
                ← Seleccionar otro producto
            </a>
        </div>

    </div>

</div>
