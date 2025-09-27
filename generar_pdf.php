<?php
require_once "config.php";
require('fpdf/fpdf.php');

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Reporte de Solicitudes de Cambio de Contrasena', 0, 1, 'C');
        $this->Ln(10);
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$sql = "SELECT e.id, e.carne, e.nombre_completo, e.apellidos, f.nombre as facultad_nombre, e.email_personal 
        FROM estudiantes e 
        LEFT JOIN facultades f ON e.facultad_id = f.id";
$result = mysqli_query($link, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage('L', 'A4'); // L para Landscape (horizontal)
$pdf->SetFont('Arial', 'B', 10);

// Encabezados de la tabla
$pdf->Cell(15, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Carne', 1);
$pdf->Cell(70, 10, 'Nombre Completo', 1);
$pdf->Cell(70, 10, 'Facultad', 1);
$pdf->Cell(75, 10, 'Email', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
while ($row = mysqli_fetch_assoc($result)) {
    $pdf->Cell(15, 10, $row['id'], 1);
    $pdf->Cell(40, 10, utf8_decode($row['carne']), 1);
    $pdf->Cell(70, 10, utf8_decode($row['nombre_completo'] . ' ' . $row['apellidos']), 1);
    $pdf->Cell(70, 10, utf8_decode($row['facultad_nombre']), 1);
    $pdf->Cell(75, 10, utf8_decode($row['email_personal']), 1);
    $pdf->Ln();
}

$pdf->Output();
mysqli_close($link);
?>