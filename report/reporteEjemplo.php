<?php
require('tfpdf/tfpdf.php');

class PDF_HistoriaClinica extends tFPDF {
    
    // Pie de página
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('DejaVu', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 10, 'Página ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// 1. Inicializar tFPDF
$pdf = new PDF_HistoriaClinica('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetMargins(12, 10, 12);

// 2. Cargar fuentes TrueType UTF-8 (incluidas por defecto en el paquete tFPDF)
$pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
$pdf->AddFont('DejaVu', 'B', 'DejaVuSansCondensed-Bold.ttf', true);
$pdf->AddFont('DejaVu', 'I', 'DejaVuSans-Oblique.ttf', true);

$pdf->AddPage();

// ---------------------------------------------------------
// 1. ENCABEZADO
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 14);
$pdf->Cell(110, 6, 'CONSULTORIO VETERINARIO', 0, 0, 'L');

$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell(30, 6, 'FECHA', 1, 0, 'C');
$pdf->Cell(46, 6, 'N° Historia Clínica', 1, 1, 'C');

$pdf->SetFont('DejaVu', 'B', 16);
$pdf->Cell(110, 8, 'MasKotas', 0, 0, 'L');

$pdf->SetFont('DejaVu', '', 9);
$pdf->Cell(30, 8, '23/02/2023', 1, 0, 'C');
$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell(46, 8, 'BH23020102', 1, 1, 'C');

$pdf->SetFont('DejaVu', '', 8);
$pdf->Cell(110, 4, 'Av. 7 entre calles 9 y 10', 0, 1, 'L');
$pdf->Cell(110, 4, 'Barrio Andrés Eloy Blanco', 0, 1, 'L');
$pdf->Cell(110, 4, '0426-150.25.77', 0, 1, 'L');

$pdf->Ln(3);

// ---------------------------------------------------------
// 2. DATOS DEL PROPIETARIO Y FINCA
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', '', 9);

// Fila 1: Finca y Propietario
$pdf->Cell(18, 6, 'Finca:', 1, 0, 'L');
$pdf->Cell(72, 6, 'Felicidad', 1, 0, 'L');
$pdf->Cell(22, 6, 'Propietario:', 1, 0, 'L');
$pdf->Cell(74, 6, 'Jusen El Ninmer', 1, 1, 'L');

// Fila 2: Teléfono, Dirección y Remite
$pdf->Cell(18, 6, 'Teléfono:', 1, 0, 'L');
$pdf->Cell(72, 6, '0414-558.44.52', 1, 0, 'L');
$pdf->Cell(22, 6, 'Dirección:', 1, 0, 'L');
$pdf->Cell(74, 6, 'Santa Rosalía', 1, 1, 'L');

// Fila 3: Remite
$pdf->Cell(18, 6, 'Remite:', 1, 0, 'L');
$pdf->Cell(168, 6, 'M.V. Domingo Escobar', 1, 1, 'L');

$pdf->Ln(3);

// ---------------------------------------------------------
// 3. TABLA DE PACIENTES / PACIENTES EVALUADOS
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->SetFillColor(240, 240, 240);

// Encabezados
$pdf->Cell(10, 6, 'Tubo', 1, 0, 'C', true);
$pdf->Cell(35, 6, 'Identificación', 1, 0, 'C', true);
$pdf->Cell(12, 6, 'Sexo', 1, 0, 'C', true);
$pdf->Cell(18, 6, 'Edad', 1, 0, 'C', true);
$pdf->Cell(25, 6, 'Especie', 1, 0, 'C', true);
$pdf->Cell(86, 6, 'Observaciones', 1, 1, 'C', true);

$pdf->SetFont('DejaVu', '', 8);

$pacientes = [
    ['1', 'Verónica', 'H', '4 años', 'Bufalino', 'Pérdida de apetito y pérdida de peso'],
    ['2', 'Javielito', 'M', '6 meses', 'Bufalino', ''],
    ['3', 'Carpeta', 'H', '-', 'Bovino', ''],
    ['4', 'Cachua', 'H', '-', 'Bovino', ''],
    ['5', 'Toñeca', 'H', '7 años', 'Bufalino', ''],
    ['6', 'Beatriz', 'H', '4 años', 'Bufalino', ''],
];

foreach ($pacientes as $p) {
    $pdf->Cell(10, 5, $p[0], 1, 0, 'C');
    $pdf->Cell(35, 5, $p[1], 1, 0, 'L');
    $pdf->Cell(12, 5, $p[2], 1, 0, 'C');
    $pdf->Cell(18, 5, $p[3], 1, 0, 'C');
    $pdf->Cell(25, 5, $p[4], 1, 0, 'C');
    $pdf->Cell(86, 5, $p[5], 1, 1, 'L');
}

$pdf->Ln(2);

// Exámenes Solicitados
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(35, 5, 'Exámenes Solicitados:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 8);
$pdf->Cell(75, 5, 'Hemograma (Hematocrito, Hemoglobina)', 0, 0, 'L');
$pdf->Cell(76, 5, 'Descarte de Hemoparásitos', 0, 1, 'L');

$pdf->Ln(3);

// ---------------------------------------------------------
// 4. SECCIÓN DE RESULTADOS
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 10);
$pdf->SetFillColor(220, 220, 220);
$pdf->Cell(186, 6, 'RESULTADOS - HEMATOLOGIA', 1, 1, 'C', true);

// Sub-encabezado Hematocrito y Hemoglobina
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(16, 6, 'Tubo', 1, 0, 'C');
$pdf->Cell(42, 6, 'HEMATOCRITO (%)', 1, 0, 'C');
$pdf->Cell(43, 6, 'Valor referencial', 1, 0, 'C');
$pdf->Cell(42, 6, 'HEMOGLOBINA (g/dL)', 1, 0, 'C');
$pdf->Cell(43, 6, 'Valor referencial', 1, 1, 'C');

$pdf->SetFont('DejaVu', '', 8);
$resultados1 = [
    ['1', '27.27', '27-37', '9.09', '9-13'],
    ['2', '38.09', '27-37', '12.69', '9-13'],
    ['3', '29.09', '24-48', '9.69', '8-14'],
    ['4', '33.33', '24-48', '11.11', '8-14'],
    ['5', '40.00', '27-37', '13.33', '9-13'],
    ['6', '27.27', '27-37', '9.09', '9-13'],
];

foreach ($resultados1 as $r) {
    $pdf->Cell(16, 5, $r[0], 1, 0, 'C');
    $pdf->Cell(42, 5, $r[1], 1, 0, 'C');
    $pdf->Cell(43, 5, $r[2], 1, 0, 'C');
    $pdf->Cell(42, 5, $r[3], 1, 0, 'C');
    $pdf->Cell(43, 5, $r[4], 1, 1, 'C');
}

$pdf->Ln(3);

// ---------------------------------------------------------
// 5. HEMOGRAMA DIFERENCIAL
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell(186, 5, 'HEMOGRAMA', 1, 1, 'C', true);

$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(12, 6, 'Tubo', 1, 0, 'C');
$pdf->Cell(18, 6, 'Neu.', 1, 0, 'C');
$pdf->Cell(18, 6, 'Linf.', 1, 0, 'C');
$pdf->Cell(18, 6, 'Mono', 1, 0, 'C');
$pdf->Cell(18, 6, 'Eos.', 1, 0, 'C');
$pdf->Cell(18, 6, 'Bas.', 1, 0, 'C');
$pdf->Cell(22, 6, 'En Banda', 1, 0, 'C');
$pdf->Cell(62, 6, 'Descarte de hemotrópicos', 1, 1, 'C');

$pdf->SetFont('DejaVu', '', 8);
$hemograma = [
    ['1', '74', '20', '3', '3', '0', '0', 'No se observaron'],
    ['2', '64*', '36', '0', '0', '0', '0', 'No se observaron'],
    ['3', '77', '23', '2', '1', '0', '0', 'No se observaron'],
    ['4', '34', '63', '2', '1', '0', '0', 'No se observaron'],
    ['5', '77', '17', '4', '2', '0', '0', 'No se observaron'],
    ['6', '64', '30', '4', '0', '0', '2', 'No se observaron'],
];

foreach ($hemograma as $h) {
    $pdf->Cell(12, 5, $h[0], 1, 0, 'C');
    $pdf->Cell(18, 5, $h[1], 1, 0, 'C');
    $pdf->Cell(18, 5, $h[2], 1, 0, 'C');
    $pdf->Cell(18, 5, $h[3], 1, 0, 'C');
    $pdf->Cell(18, 5, $h[4], 1, 0, 'C');
    $pdf->Cell(18, 5, $h[5], 1, 0, 'C');
    $pdf->Cell(22, 5, $h[6], 1, 0, 'C');
    $pdf->Cell(62, 5, $h[7], 1, 1, 'C');
}

// Valores referenciales
$pdf->SetFont('DejaVu', 'B', 7);
$pdf->Cell(12, 5, 'Ref.', 1, 0, 'C');
$pdf->Cell(18, 5, '15-45', 1, 0, 'C');
$pdf->Cell(18, 5, '45-75', 1, 0, 'C');
$pdf->Cell(18, 5, '2-7', 1, 0, 'C');
$pdf->Cell(18, 5, '2-20', 1, 0, 'C');
$pdf->Cell(18, 5, '0', 1, 0, 'C');
$pdf->Cell(22, 5, '0', 1, 0, 'C');
$pdf->Cell(62, 5, '-', 1, 1, 'C');

$pdf->Ln(3);

// ---------------------------------------------------------
// 6. DESCRIPCIÓN Y OBSERVACIONES
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(186, 5, 'Descripción / Observaciones:', 'LTR', 1, 'L');

$pdf->SetFont('DejaVu', '', 8);
$observacionesText = "Tubo 1: Hipocromía moderada, microcitosis, trombocitosis, presencia de polimorfonuclear (cuerpo de Dohle)\n" .
                    "Tubo 3: Presencia de abundantes polimorfonuclear (cuerpo de Dohle)\n" .
                    "Tubo 6: Hipocromía moderada, microcitosis. Presencia de neutrófilo con núcleo en anillo";

$pdf->MultiCell(186, 4.5, $observacionesText, 'LBR', 'L');

$pdf->Ln(10);

// ---------------------------------------------------------
// 7. FIRMA
// ---------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 9);
$pdf->Cell(0, 4, 'Dra. Aura Rivero', 0, 1, 'C');
$pdf->SetFont('DejaVu', '', 8);
$pdf->Cell(0, 4, 'Médico Veterinario', 0, 1, 'C');

// Salida del PDF
$pdf->Output('I', 'Historia_Clinica_BH23020102.pdf');
?>