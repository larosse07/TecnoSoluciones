<?php
require_once 'app/libs/fpdf/fpdf.php';
require_once 'app/config/database.php';
require_once 'app/models/Proyecto.php';

class ReporteController {
    public function generarReporteProyectos() {
        $database = new Database();
        $db = $database->getConnection();
        $proyecto = new Proyecto($db);
        $stmt = $proyecto->leerTodos();

        // Instanciar FPDF
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        
        // Título
        $pdf->Cell(190, 10, 'Reporte de Proyectos - TecnoSoluciones S.A.', 0, 1, 'C');
        $pdf->Ln(10);

        // Cabeceras de la tabla
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(10, 10, 'ID', 1);
        $pdf->Cell(80, 10, 'Nombre del Proyecto', 1);
        $pdf->Cell(50, 10, 'Cliente', 1);
        $pdf->Cell(40, 10, 'Estado', 1);
        $pdf->Ln();

        // Datos de la base de datos
        $pdf->SetFont('Arial', '', 12);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $pdf->Cell(10, 10, $row['id'], 1);
            $pdf->Cell(80, 10, utf8_decode($row['nombre']), 1);
            $pdf->Cell(50, 10, utf8_decode($row['cliente']), 1);
            $pdf->Cell(40, 10, utf8_decode($row['estado']), 1);
            $pdf->Ln();
        }

        // Salida del PDF (D = Descargar, I = Mostrar en navegador)
        $pdf->Output('I', 'Reporte_Proyectos.pdf');
    }

    public function generarReporteClientes() {
        require_once 'app/models/Cliente.php';
        $database = new Database();
        $db = $database->getConnection();
        $cliente = new Cliente($db);
        $stmt = $cliente->leerTodos();

        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(190, 10, 'Reporte de Clientes - TecnoSoluciones S.A.', 0, 1, 'C');
        $pdf->Ln(10);

        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(15, 10, 'ID', 1);
        $pdf->Cell(70, 10, 'Razon Social', 1);
        $pdf->Cell(35, 10, 'RUC', 1);
        $pdf->Cell(70, 10, 'Contacto', 1);
        $pdf->Ln();

        $pdf->SetFont('Arial', '', 12);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $pdf->Cell(15, 10, $row['id'], 1);
            $pdf->Cell(70, 10, utf8_decode($row['razon_social']), 1);
            $pdf->Cell(35, 10, $row['ruc'], 1);
            $pdf->Cell(70, 10, utf8_decode($row['contacto']), 1);
            $pdf->Ln();
        }
        $pdf->Output('I', 'Reporte_Clientes.pdf');
    }
}
?>