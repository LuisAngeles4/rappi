<?php
// =============================
// VALIDACIÓN DE SESIÓN
// =============================
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['cveUsuario'])) {
    echo "<script>alert('Debe iniciar sesión'); window.location='inicio.php?op=acceso';</script>";
    exit;
}

// =====================================================
// FUNCIÓN PARA LIMPIAR NOMBRE DE ARCHIVO
// =====================================================
function limpiarNombreArchivo($nombre)
{
    // Minúsculas
    $nombre = strtolower($nombre);

    // Quitar acentos y ñ
    $nombre = str_replace(
        ['á','é','í','ó','ú','ñ','ü'],
        ['a','e','i','o','u','n','u'],
        $nombre
    );

    // Reemplazar espacios por _
    $nombre = str_replace(' ', '_', $nombre);

    // Quitar todo lo que no sea letras, números, _, ., -
    $nombre = preg_replace('/[^a-z0-9_\.-]/', '', $nombre);

    return $nombre;
}


// =============================
// CLIENTE SOAP
// =============================
$cliente = new SoapClient(null, [
    'uri'      => 'http://localhost/',
    'location' => 'http://3.234.189.156/progweb/rappi/servicioweb/servicioweb.php'
]);

// ===========================================
// ============= PROCESAR CRUD ===============
// ===========================================

// ----- AGREGAR -----
if (isset($_POST['accion']) && $_POST['accion'] == "agregar") {

    $foto = "";

    if (!empty($_FILES['foto']['name'])) {

        $nombreLimpio = limpiarNombreArchivo($_FILES['foto']['name']);

        $foto = "imagenes/productos/" . $nombreLimpio;

        move_uploaded_file($_FILES['foto']['tmp_name'], "../" . $foto);
    }

    $cliente->INS_PRODUCTO(
        $_SESSION['cveUsuario'],
        $_POST['nombre'],
        $_POST['descripcion'],
        $_POST['precio'],
        $_POST['cantidad'],
        $foto
    );

    echo "<script>window.location='inicio.php?op=adminproductos';</script>";
    exit;
}


// ----- EDITAR -----
if (isset($_POST['accion']) && $_POST['accion'] == "editar") {

    $id = $_POST['id_edit'];
    $producto = $cliente->GET_PRODUCTO($id);
    $foto = $producto['PRO_FOTO'];

    if (!empty($_FILES['foto_edit']['name'])) {

        $nombreLimpio = limpiarNombreArchivo($_FILES['foto_edit']['name']);

        $foto = "imagenes/productos/" . $nombreLimpio;

        move_uploaded_file($_FILES['foto_edit']['tmp_name'], "../" . $foto);
    }

    $cliente->UPD_PRODUCTO(
        $id,
        $_POST['nombre_edit'],
        $_POST['descripcion_edit'],
        $_POST['precio_edit'],
        $_POST['cantidad_edit'],
        $_POST['activo_edit'],
        $foto
    );

    echo "<script>window.location='inicio.php?op=adminproductos';</script>";
    exit;
}


// ----- ELIMINAR -----
if (isset($_POST['accion']) && $_POST['accion'] == "eliminar") {
    $cliente->DEL_PRODUCTO($_POST['id_delete']);
    echo "<script>window.location='inicio.php?op=adminproductos';</script>";
    exit;
}


// =============================
// CONSULTA PRODUCTOS
// =============================
$lista = $cliente->VW_RPT_PRODUCTOS();

// =============================
// FILTROS
// =============================
$nombreFiltro = $_GET['f_nombre'] ?? "";
$estadoFiltro = $_GET['f_estado'] ?? "";
$precioMin    = $_GET['f_min'] ?? "";
$precioMax    = $_GET['f_max'] ?? "";

$listaFiltrada = [];

foreach ($lista as $p) {
    if ($nombreFiltro != "" && stripos($p['PRO_NOMBRE'], $nombreFiltro) === false) continue;
    if ($estadoFiltro !== "" && $p['PRO_ACTIVO'] != $estadoFiltro) continue;
    if ($precioMin !== "" && $p['PRO_PRECIO'] < $precioMin) continue;
    if ($precioMax !== "" && $p['PRO_PRECIO'] > $precioMax) continue;

    $listaFiltrada[] = $p;
}

// =============================
// PAGINACIÓN
// =============================
$porPagina = 6;
$total = count($listaFiltrada);
$totalPaginas = max(1, ceil($total / $porPagina));

$paginaActual = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($paginaActual < 1) $paginaActual = 1;
if ($paginaActual > $totalPaginas) $paginaActual = $totalPaginas;

$inicio = ($paginaActual - 1) * $porPagina;
$listaPagina = array_slice($listaFiltrada, $inicio, $porPagina);

?>

<style>
.btn-rappi {
    background: #ff6f00;
    color: white;
    font-weight: bold;
}
.btn-rappi:hover {
    background:#e65e00;
    color:white;
}
.pagination .page-link {
    color: #ff6f00;
    border: 1px solid #ff6f00;
}
.pagination .page-item.active .page-link {
    background-color: #ff6f00;
    color: white;
}
.pagination .page-link:hover {
    background:#ff6f00;
    color:white;
}
</style>

<div class="container py-4">

    <h2 class="fw-bold text-center mb-3" style="color:#ff6f00;">Administración de Productos</h2>

    <!-- BOTÓN AGREGAR -->
    <div class="text-center mb-4">
        <button type="button" class="btn btn-rappi px-4" data-bs-toggle="modal" data-bs-target="#modalAgregar">
            ➕ Agregar Producto
        </button>
    </div>

    <!-- FILTROS -->
    <form class="card p-3 shadow-sm border-0 mb-4" method="GET">
        <h5 class="fw-bold mb-3">Filtros</h5>

        <input type="hidden" name="op" value="adminproductos">

        <div class="row g-3">

            <div class="col-md-4">
                <label class="fw-bold">Nombre</label>
                <input type="text" name="f_nombre" class="form-control" value="<?php echo $nombreFiltro; ?>">
            </div>

            <div class="col-md-2">
                <label class="fw-bold">Estado</label>
                <select name="f_estado" class="form-control">
                    <option value="">Todos</option>
                    <option value="1" <?php if ($estadoFiltro==="1") echo "selected"; ?>>Activo</option>
                    <option value="0" <?php if ($estadoFiltro==="0") echo "selected"; ?>>Inactivo</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="fw-bold">Precio min</label>
                <input type="number" name="f_min" class="form-control" value="<?php echo $precioMin; ?>">
            </div>

            <div class="col-md-2">
                <label class="fw-bold">Precio max</label>
                <input type="number" name="f_max" class="form-control" value="<?php echo $precioMax; ?>">
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-rappi w-100">Filtrar</button>
            </div>

        </div>
    </form>

    <!-- TABLA -->
    <div class="table-responsive card p-3 shadow-sm">
        <table class="table table-hover text-center">

            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($listaPagina as $p) { ?>
                <tr>
                    <td><img src="<?php echo $p['PRO_FOTO']; ?>" style="width:55px;height:55px;object-fit:cover;border-radius:6px;"></td>
                    <td class="fw-bold"><?php echo $p['PRO_NOMBRE']; ?></td>
                    <td>$<?php echo $p['PRO_PRECIO']; ?></td>
                    <td><?php echo $p['PRO_CANTIDAD']; ?></td>
                    <td>
                        <?php echo $p['PRO_ACTIVO']
                        ? '<span class="badge bg-success">Sí</span>'
                        : '<span class="badge bg-danger">No</span>'; ?>
                    </td>

                    <td>
                        <button type="button" class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditar<?php echo $p['PRO_ID']; ?>">✏️</button>

                        <button type="button" class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEliminar<?php echo $p['PRO_ID']; ?>">🗑</button>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>
    </div>

    <!-- PAGINACIÓN -->
    <nav class="mt-3">
        <ul class="pagination justify-content-center">

            <li class="page-item <?php echo ($paginaActual == 1) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?op=adminproductos&page=<?php echo $paginaActual - 1; ?>">«</a>
            </li>

            <?php for ($i=1; $i <= $totalPaginas; $i++) { ?>
                <li class="page-item <?php echo ($i==$paginaActual)?'active':''; ?>">
                    <a class="page-link" href="?op=adminproductos&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>

            <li class="page-item <?php echo ($paginaActual == $totalPaginas) ? 'disabled' : ''; ?>">
                <a class="page-link" href="?op=adminproductos&page=<?php echo $paginaActual + 1; ?>">»</a>
            </li>

        </ul>
    </nav>

</div>

<!-- =======================
      MODAL AGREGAR
======================= -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="accion" value="agregar">

        <div class="modal-header">
            <h5 class="modal-title">Agregar Producto</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <label class="fw-bold">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>

            <label class="fw-bold mt-3">Descripción</label>
            <textarea name="descripcion" class="form-control" required></textarea>

            <div class="row mt-3">
                <div class="col">
                    <label class="fw-bold">Precio</label>
                    <input type="number" name="precio" class="form-control" required>
                </div>

                <div class="col">
                    <label class="fw-bold">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" required>
                </div>
            </div>

            <label class="fw-bold mt-3">Foto</label>
            <input type="file" name="foto" class="form-control">

        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-rappi">Guardar</button>
        </div>

    </form>
  </div>
</div>

<!-- =======================
      MODALES EDITAR / ELIMINAR
======================= -->
<?php foreach ($listaPagina as $p) { ?>

<!-- EDITAR -->
<div class="modal fade" id="modalEditar<?php echo $p['PRO_ID']; ?>" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id_edit" value="<?php echo $p['PRO_ID']; ?>">

        <div class="modal-header">
            <h5 class="modal-title">Editar Producto</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <label class="fw-bold">Nombre</label>
            <input type="text" name="nombre_edit" class="form-control" value="<?php echo $p['PRO_NOMBRE']; ?>">

            <label class="fw-bold mt-3">Descripción</label>
            <textarea name="descripcion_edit" class="form-control"><?php echo $p['PRO_DESCRIPCION']; ?></textarea>

            <div class="row mt-3">
                <div class="col">
                    <label class="fw-bold">Precio</label>
                    <input type="number" name="precio_edit" class="form-control" value="<?php echo $p['PRO_PRECIO']; ?>">
                </div>

                <div class="col">
                    <label class="fw-bold">Cantidad</label>
                    <input type="number" name="cantidad_edit" class="form-control" value="<?php echo $p['PRO_CANTIDAD']; ?>">
                </div>
            </div>

            <label class="fw-bold mt-3">Activo</label>
            <select name="activo_edit" class="form-control">
                <option value="1" <?php if ($p['PRO_ACTIVO']==1) echo "selected"; ?>>Activo</option>
                <option value="0" <?php if ($p['PRO_ACTIVO']==0) echo "selected"; ?>>Inactivo</option>
            </select>

            <label class="fw-bold mt-3">Foto</label>
            <input type="file" name="foto_edit" class="form-control">

            <img src="<?php echo $p['PRO_FOTO']; ?>" style="width:120px;margin-top:10px;">

        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-rappi">Guardar cambios</button>
        </div>

    </form>
  </div>
</div>

<!-- ELIMINAR -->
<div class="modal fade" id="modalEliminar<?php echo $p['PRO_ID']; ?>" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">

        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id_delete" value="<?php echo $p['PRO_ID']; ?>">

        <div class="modal-header">
            <h5 class="modal-title">Eliminar Producto</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body text-center">
            <p>¿Deseas eliminar <b><?php echo $p['PRO_NOMBRE']; ?></b>?</p>
            <img src="<?php echo $p['PRO_FOTO']; ?>" style="width:120px;">
        </div>

        <div class="modal-footer">
            <button type="submit" class="btn btn-danger">Eliminar</button>
        </div>

    </form>
  </div>
</div>

<?php } ?>
