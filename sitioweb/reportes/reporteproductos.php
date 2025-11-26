<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

require_once("../fpdf/fpdf.php");

// Helper para convertir UTF-8 → ISO-8859-1 (FPDF no soporta UTF-8)
function pdf_text($cadena) {
    return mb_convert_encoding($cadena, 'ISO-8859-1', 'UTF-8');
}

if (!isset($_SESSION)) {
    session_start();
}

// ======================================================
//         OBTENER PRODUCTOS DESDE EL SERVICIO WEB
// ======================================================
try {
    $cliente = new SoapClient(null, [
        'uri'      => 'http://localhost/',
        'location' => 'http://localhost/progweb/rappi/servicioweb/servicioweb.php'
    ]);

    $productos = $cliente->VW_RPT_PRODUCTOS();

} catch (Exception $e) {
    die("ERROR SOAP: " . $e->getMessage());
}


// ======================================================
//         CLASE PDF ESTILO RAPPI PROFESIONAL
// ======================================================
class PDF_Rappi extends FPDF {

    function Header() {

        // Barra naranja superior
        $this->SetFillColor(255, 111, 0);
        $this->Rect(0, 0, 220, 18, 'F');

        // Título centrado
        $this->SetY(5);
        $this->SetFont('Arial', 'B', 15);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0, 10, pdf_text("Reporte de Productos Disponibles"), 0, 1, "C");

        // Fecha de generación
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(70, 70, 70);
        $this->Ln(5);
        $this->Cell(0, 6, pdf_text("Generado el: " . date("d/m/Y h:i A")), 0, 1, "R");

        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 10, pdf_text("Rappi Pachuca — Reporte automático"), 0, 0, "C");
    }
}


// ======================================================
//                   GENERAR PDF
// ======================================================
$pdf = new PDF_Rappi();
$pdf->AddPage();
$pdf->SetFont("Arial", "", 12);

// Encabezado de tabla
$pdf->SetFillColor(255, 111, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont("Arial", "B", 12);

$pdf->Cell(30, 10, pdf_text("Foto"), 1, 0, "C", true);
$pdf->Cell(50, 10, pdf_text("Producto"), 1, 0, "C", true);
$pdf->Cell(30, 10, pdf_text("Precio"), 1, 0, "C", true);
$pdf->Cell(80, 10, pdf_text("Descripción"), 1, 1, "C", true);

// Estilo para filas alternadas
$alternar = false;

$pdf->SetFont("Arial", "", 11);
$pdf->SetTextColor(0, 0, 0);

// Recorrer productos
foreach ($productos as $p) {

    // Alternar color pastel
    if ($alternar) {
        $pdf->SetFillColor(255, 239, 223); // naranja pastel suave
    } else {
        $pdf->SetFillColor(255, 255, 255);
    }
    $alternar = !$alternar;

    // GUARDAR POSICIÓN ACTUAL
    $yInicial = $pdf->GetY();

    // ALTURA DE FILA
    $altura = 20;

    // FOTO DEL PRODUCTO
    $rutaFoto = __DIR__ . "/../" . $p['PRO_FOTO'];

    if (!empty($p['PRO_FOTO']) && file_exists($rutaFoto)) {
        $pdf->Cell(30, $altura, "", 1, 0, "C", true);
        $pdf->Image($rutaFoto, $pdf->GetX() - 30 + 5, $yInicial + 3, 20, 16);
    } else {
        // Sin imagen
        $pdf->Cell(30, $altura, pdf_text("Sin foto"), 1, 0, "C", true);
    }

    // PRODUCTO
    $pdf->Cell(50, $altura, pdf_text($p['PRO_NOMBRE']), 1, 0, "L", true);

    // PRECIO
    $pdf->Cell(30, $altura, pdf_text("$" . $p['PRO_PRECIO']), 1, 0, "C", true);

    // DESCRIPCIÓN
    $pdf->MultiCell(80, 10, pdf_text($p['PRO_DESCRIPCION']), 1, "L", true);

    // Asegurar alineación después de MultiCell
    $pdf->SetXY(10, $yInicial + $altura);
}


// Limpiar buffer antes del output
ob_clean();

$pdf->Output("D", "Reporte_Productos.pdf");
exit;
