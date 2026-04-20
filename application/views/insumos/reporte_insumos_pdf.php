<?php 
class MYPDF extends TCPDF {
     //Page header
     public function Header() {
      // Logo
      date_default_timezone_set ('America/La_Paz');
      setlocale(LC_TIME,"es_RB");
     $this->SetY(10);
     

       $this->SetFont('helvetica', 'B', 9, '', true);
       $this->SetTextColor(0, 0, 0);
      // $this->SetFillColor(40, 137, 134);
       $this->Cell(120, 4, 'GOBIERNO AUTONOMO MUNICIPAL DE COCHABAMBA', 0, 0, 'L', 0, '', 3);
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
       
       $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
      
   }
   


}





// create new PDF document
$pdf = new MYPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
//$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);


// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,64,25), array(0,64,128));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->setFooterData(array(0,64,0), array(0,64,128));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(PDF_MARGIN_LEFT, 35, PDF_MARGIN_RIGHT);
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

// ---------------------------------------------------------

// set default font subsetting mode
$pdf->setFontSubsetting(true);


// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage('A4');
// $this->pdf->SetDisplayMode('real');
// $this->pdf->SetAutoPageBreak(true, 10);
$pdf->SetFont('dejavusans', 0, 7, '', true);
$pdf->ln();



$style = array('width' => 0.5, 'color' => array(0, 0, 0), 'cap' => 'butt');

$pdf->ln();

$pdf->SetFont('dejavusans', '', 8, '', true);



$nro=1;

$html='';

 $html.='
 <style>
 table tr {
  page-break-inside: auto;
  }
 </style>
 <table>
        </<thead>
          <tr>
            <th>Nro</th>
            <th>Descripcion</th>
            <th>Unidad de Medida</th>
            <th>Abreviatura</th>
            <th>Precio</th>
            <th>Fecha Registro</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody>
      ';



        // recorremos el array de insumos, para crear las filas
      // $insumo=utf8_encode($insumo);
        for ($i=0; $i<3; $i++){

              if($insumo[$i]->estado=="AC"){ $estado="ACTIVO";  }
              elseif($insumo[$i]->estado=="DC"){ $estado="INACTIVO";  }

                        $col1=htmlentities($insumo[$i]->descripcion);
                        $col2=htmlentities($insumo[$i]->nombre_unidad_medida);
                        $col3=htmlentities($insumo[$i]->abreviatura );
                        $col4=htmlentities($insumo[$i]->precio);
                        $col5=htmlentities($insumo[$i]->fecha);
                        $col6=htmlentities($insumo[$i]->estado);

// //                         $col1=$insumo[0]->descripcion;
// //                         $col2=$insumo[0]->nombre_unidad_medida;
// //                         $col3=$insumo[0]->abreviatura ;
// //                         $col4=$insumo[0]->precio;
// //                         $col5=$insumo[0]->fecha;
// //                         $col6=$insumo[0]->estado;
// // $estado="adada";

//                           $html.='<tr nobr="false" ><td>nro</td>
//                                       <td>'.$col1.'</td>
//                                       <td>'.$col2.'</td>
//                                       <td>'.$col3.'</td>
//                                       <td>'.$col4.'</td>
//                                       <td>'.$col5.'</td>
//                                       <td>'.$col6.'</td>
//                                       <td>'.$estado.'</td>
//                                       </tr>';
                          $nro++;
                          $pdf->writeHTML($html, true, false, true, false, '');
                          $pdf->SetFont('dejavusans', '', 10, '', true);
                        }
     $html.='</tbody></table>';
// $html.='dAADASDD';
    // output the HTML content
    $pdf->writeHTML($html, true, false, true, false, '');
   // $pdf->writeHTML($html, $linebreak = true, $fill = false, $reseth = true, $cell = false, $align = '');
    $pdf->SetFont('dejavusans', '', 10, '', true);
    
    // end for



// ---------------------------------------------------------

// Close and output PDF document
// This method has several options, check the source code documentation for more information.
$pdf->Output('reporte_insumos_pdf.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+

 ?>
 
  
