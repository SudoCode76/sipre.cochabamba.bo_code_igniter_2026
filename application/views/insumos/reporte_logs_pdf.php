<?php 
class MYPDF extends TCPDF {
    // Page header
    public function Header() {
      // Logo
      date_default_timezone_set('America/La_Paz');
      setlocale(LC_TIME, "es_RB");
      $this->SetY(10);

      $this->SetFont('helvetica', 'B', 9, '', true);
      $this->SetTextColor(0, 0, 0);
      $this->Cell(180, 4, 'GOBIERNO AUTONOMO MUNICIPAL DE COCHABAMBA', 0, 0, 'L', 0, '', 3);
      $this->Cell(30, 4, 'FECHA IMPRESION:', 0, 0, 'L', 0, '', 3);
      $this->Cell(30, 4, date("m/d/Y H:i:s"), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
      $this->Cell(180, 4, 'SECRETARIA DE PLANIFICACION', 0, 1, 'L', 0, '', 3);
      $this->Cell(180, 4, 'DIRECCION DE PROYECTOS', 0, 1, 'L', 0, '', 3);
      $this->Cell(180, 4, 'COCHABAMBA-BOLIVIA', 0, 1, 'L', 0, '', 3);
      $this->SetFont('helvetica', 'B', 11, '', true);

      $this->top_margin = $this->GetY() + 100; // padding for second page
  }

  public function Footer() {
    $this->SetY(-15);
    $this->SetFont('helvetica', 'N', 6);
    $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().' / '.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
}
}

// create new PDF document
$pdf = new MYPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,64,25), array(0,64,128));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->setFooterData(array(0,64,0), array(0,64,128));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
require_once(dirname(__FILE__).'/lang/eng.php');
$pdf->setLanguageArray($l);
}

// Add a page with landscape orientation
$pdf->AddPage('L', 'A4'); // 'L' for landscape orientation, 'A4' for page size
$pdf->SetFont('dejavusans', '', 8, '', true);

// Adjust margins if necessary (optional)
$pdf->SetMargins(10, 10, 10); // Adjust margins for landscape orientation if needed

$pdf->Ln(15);
// Prepare HTML content
$html = '
<style>
table { width: 100%; border-collapse: collapse; }
table th, table td { border: 1px solid #000; padding: 6px; text-align: left; }
table tr:nth-child(even) { background-color: #f2f2f2; }
</style>
<table>
    <thead>
        <tr>
            <th>Nro</th>
            <th>Descripcion</th>
            <th>Id Insumo</th>
            <th>Precio</th>
            <th>Tipo Insumo</th>
            <th>Fecha Registro</th>
            <th>Actividad</th>
            <th>Usuario</th>
            <th>Ip Origen</th>
            
        </tr>
    </thead>
    <tbody>
';

$nro = 1;
foreach ($historial as $hist) {
    if ($hist->estado == "AC") { 
        $estado = "ACTIVO";  
    } elseif ($hist->estado == "DC") { 
        $estado = "INACTIVO";  
    }

    $col1 = htmlentities($hist->descripcion);
    $col2 = htmlentities($hist->id_insumo);
    $col3 = htmlentities($hist->precio);
    $col4 = htmlentities($hist->tipo_insumo);
    $col5 = htmlentities($hist->fecha);
    $col6 = htmlentities($hist->accion);
    $col7 = htmlentities($hist->nombre_usuario);
    $col8 = htmlentities($hist->ip);

    $html .= '<tr>
                  <td>'.$nro.'</td>
                  <td>'.$col1.'</td>
                  <td>'.$col2.'</td>
                  <td>'.$col3.'</td>
                  <td>'.$col4.'</td>
                  <td>'.$col5.'</td>
                  <td>'.$col6.'</td>
                  <td>'.$col7.'</td>
                  <td>'.$col8.'</td>
              </tr>';
    $nro++;
}

$html .= '</tbody></table>';

// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

// Close and output PDF document
$pdf->Output('reporte_insumos_pdf.pdf', 'I');
?>
