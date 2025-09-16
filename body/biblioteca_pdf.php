<?php
require('../tfpdf/tfpdf.php');

// Conexión a la BD
$conexion = mysqli_connect('localhost', 'root', '', 'intranet');
mysqli_set_charset($conexion, "utf8");

// Consulta
$condiciones = array();

if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $buscar = mysqli_real_escape_string($conexion, $_GET['buscar']);
    $condiciones[] = "(biblioteca LIKE '%$buscar%' OR zona LIKE '%$buscar%' OR jefe_biblioteca LIKE '%$buscar%')";
}

if (isset($_GET['fecha']) && !empty($_GET['fecha'])) {
    $fecha = mysqli_real_escape_string($conexion, $_GET['fecha']);
    $condiciones[] = "DATE(fecha) = '$fecha'";
}

$condicionBusqueda = "";
if (count($condiciones) > 0) {
    $condicionBusqueda = " WHERE " . implode(" AND ", $condiciones);
}

$sql = "SELECT fecha,biblioteca,zona,jefe_biblioteca,cargo,correo_electronico_jefe,coordinador_subred,correo_electronico_coordinador,subred FROM biblioteca" . $condicionBusqueda . " ORDER BY id DESC";
$resultado = mysqli_query($conexion, $sql);

// Crear PDF en horizontal
$pdf = new tFPDF();
$pdf->AddPage('L'); // 'L' para landscape (horizontal)
$pdf->SetFont('Arial','B',12);

// Título
$pdf->Cell(0,10,'Listado de Bibliotecas',0,1,'C');
$pdf->Ln(4);

    // encabezado_logo
    $background = __DIR__ . '/../imagenes/logobiblioteca.gif';
    if (file_exists($background)) {
        $pdf->Image($background, 0, 10, 200, 47, '', '', '', false, 30, '', false, false, 0);
    }

// Encabezados de tabla con colores
$pdf->SetFillColor(30, 84, 140);    // Azul
$pdf->SetTextColor(255,255,255);    // Blanco
$pdf->SetFont('Arial','B',9);

$pdf->Cell(25,8,'Fecha',1,0,'C',true);
$pdf->Cell(47,8,'Biblioteca',1,0,'C',true);
$pdf->Cell(25,8,'Zona',1,0,'C',true);
$pdf->Cell(35,8,'Jefe',1,0,'C',true);
$pdf->Cell(28,8,'Cargo',1,0,'C',true);
$pdf->Cell(55,8,'Correo Jefe',1,0,'C',true);
$pdf->Cell(45,8,'Coord. Subred',1,0,'C',true);
$pdf->Ln();

// Restaurar color de texto y alternar filas
$pdf->SetFont('Arial','',8);
$pdf->SetTextColor(0,0,0);

$fill = false;
while($fila = mysqli_fetch_assoc($resultado)){
    $pdf->SetFillColor($fill ? 240 : 255, $fill ? 245 : 255, 255); // Azul clarito / blanco

    $pdf->Cell(25,8, $fila['fecha'],1,0,'', $fill);
    $pdf->Cell(47,8, utf8_decode($fila['biblioteca']),1,0,'', $fill);
    $pdf->Cell(25,8, utf8_decode($fila['zona']),1,0,'', $fill);
    $pdf->Cell(35,8, utf8_decode($fila['jefe_biblioteca']),1,0,'', $fill);
    $pdf->Cell(28,8, utf8_decode($fila['cargo']),1,0,'', $fill);
    $pdf->Cell(55,8, utf8_decode($fila['correo_electronico_jefe']),1,0,'', $fill);
    $pdf->Cell(45,8, utf8_decode($fila['coordinador_subred']),1,0,'', $fill);
    $pdf->Ln();
    $fill = !$fill;
}

$pdf->Output('I', 'Bibliotecas.pdf');
?>