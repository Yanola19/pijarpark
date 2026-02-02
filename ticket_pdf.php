<?php
require('../fpdf186/fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Tiket Pijar Park',0,1,'C');
$pdf->Output();
