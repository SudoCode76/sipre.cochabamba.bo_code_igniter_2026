<?php 
ob_start() ;
/* ob_clean();
flush(); */
class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
       $this->SetY(10);
         $html = '';

         $this->SetFont('helvetica', 'B', 9, '', true);
         $this->SetTextColor(0, 0, 0);
        // $this->SetFillColor(40, 137, 134);
         $this->Cell(180, 4, 'GOBIERNO AUTONOMO MUNICIPAL DE COCHABAMBA', 0, 1, 'L', 0, '', 3);
         $this->Cell(180, 4, 'SECRETARIA DE PLANIFICACION', 0, 1, 'L', 0, '', 3);
         $this->Cell(180, 4, 'DIRECCION DE PROYECTOS', 0, 1, 'L', 0, '', 3);
         $this->Cell(180, 4, 'COCHABAMBA-BOLIVIA', 0, 1, 'L', 0, '', 3);
         $this->SetFont('helvetica', 'B', 11, '', true);
         $this->Cell(180, 8, 'Presupuesto por rubros', 0, 1, 'C', 0, '', 3);

       
        $this->top_margin = $this->GetY() + 100; // padding for second page 
        $this->writeHTML($html, true, false, true, false, '');
        //$this->SetY(10);
        
        }
    
        public function Footer() {
        
        $this->SetY(-15);
        $this->SetFont('helvetica', 'N', 6);
        
        $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(0, 5, date("m/d/Y H\hi:s"), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
    


}


//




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
$this->pdf->SetDisplayMode('real');
$this->pdf->SetAutoPageBreak(true, 10);
$pdf->SetFont('dejavusans', 0, 7, '', true);
$pdf->ln();

  $Tgrupo="";
  $Tsubgrupo="";

  // echo "<pre>";
  // 	print_r($miArray);
  // 	echo "</pre>";
  // 	die();
 
 if(empty($miArray)){
  
      $html4='';
      $html4.='
          <div><h1>El proyecto  tiene algun item que aun no fue creado por completo, por favor revise la existencia del item</h1> </div>';
      $pdf->writeHTML($html4, true, false, true, false, '');
      $pdf->SetFont('dejavusans', '', 10, '', true);


}
else{

 if(empty($items_proyecto)){

  $html3='';
  $html3.='
      <div><h1>El proyecto no tiene item registrados aun, por favor agregue item</h1> </div>';
  $pdf->writeHTML($html3, true, false, true, false, '');
  $pdf->SetFont('dejavusans', '', 10, '', true);

 }else{
$id_item=$items_proyecto[0]->id_proyecto;
$proyecto=strtoupper($items_proyecto[0]->nombre_proyecto); 

$numero=1;
$html = '';
$html.= '
<style>
.seccion{
  background-color: #0D9C8A;
   font-size:12px;
   font-style:bold;
    color:#ffffff;
}
.subseccion{
  background-color: #C8EFE6;
   font-size:10px;
   font-style:italic;     
  }


.head{
  font-style:bold;
  color:black;
  font-size:12px;
}
.grupo{
  background-color: #ccc;
  font-size:12px;
  font-style:bold;
}
.subgrupo{
  background-color: #ccc00;
  font-size:10px;
  font-style:italic;
}

.tab{
  background-color: #fff;
  
}
</style>
<!-- -----------tabla cabecera ------- -->

  <table cellpadding="6px">
  <tr ><td><h3>Proyecto:</h3></td><td colspan="5"><h3>'.htmlentities($proyecto).'</h3></td></tr>
  </table>
  <table cellpadding="6px" border="1">
  <tr  bgcolor="#55827e" > 
    <th width="30"><b><font size="10px" color="#ffffff">Nº</font></b></th>
    <th width="250"><b><font size="10px" color="#ffffff">Descripcion Item</font></b></th>
    <th><b><font size="10px" color="#ffffff">Materiales</font></b></th>
    <th><b><font size="10px" color="#ffffff">Mano de Obra</font></b></th>
    <th><b><font size="10px" color="#ffffff">Maquinaria y Herram.</font></b></th>   
  </tr>
';

 
  $pdf->ln();
  $total_mat=0;
  $total_mano=0;
  $total_hrm=0;
  
        foreach ($miArray as $miArray){

          $id_proyecto=$miArray->id_proyecto;
          $id_item=$miArray->id_item;
          $descripcion=$miArray->descripcion;
          $materiales=$miArray->materiales;
          $mano_obra=$miArray->mano_obra;
          $herramientas=$miArray->herramientas;
          $total_mat=$total_mat+$materiales;         
          $total_mano=$total_mano+$mano_obra;
          $total_hrm=$total_hrm+$herramientas;
          $id_grupo=$miArray->id_grupo;
          $id_subgrupo=$miArray->id_subgrupo;
          if($id_grupo!=$Tgrupo){
            $html.='
            <tr bgcolor="#99a3a2"><td  colspan="6"><h4><font color="#fcfdfd">'.htmlentities($miArray->grupo).'</font></h4></td></tr>';
            $Tgrupo=$id_grupo;
          }
          if($id_subgrupo!=$Tsubgrupo){
            $html.='
            <tr  bgcolor="#55827e"><td  colspan="6"><h4><font color="#fcfdfd">'.htmlentities($miArray->subgrupo).'</font></h4></td></tr>';
            $Tsubgrupo=$id_subgrupo;
          }
          $materiales_F=number_format(floatval($materiales), 4, ',', '.'); 
          $mano_obra_F=number_format(floatval($mano_obra), 4, ',', '.');   
          $herramientas_F=number_format(floatval($herramientas), 4, ',', '.');  

          $html.= '
            <tr  nobr="true">
              <td width="30">'.$numero.'</td>
              <td  width="250">'.htmlentities($descripcion).'</td>
              <td align="right">'.$materiales_F.'</td>
              <td align="right">'.$mano_obra_F.'</td>
              <td align="right">'.$herramientas_F.'</td>
            </tr>
          ';
 
      $numero++;
    
}
$total_mat_F=number_format(floatval($total_mat), 4, ',', '.'); 
$total_mano_F=number_format(floatval($total_mano), 4, ',', '.');   
$total_hrm_F=number_format(floatval($total_hrm), 4, ',', '.');  

$html.=' 
  <tr class="subseccion" >
    <td colspan="2"><b>Totales por rubro (Bs):</b></td>
    <td  align="right"><b>'. $total_mat_F .'</b></td>
    <td  align="right"><b>'. $total_mano_F.'</b></td>
    <td  align="right"><b>'.$total_hrm_F.'</b></td>
  </tr>
</tbody>
</table>';
// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

$pdf->SetFont('dejavusans', '', 10, '', true);
 
   }
 }
// ---------------------------------------------------------

// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/

$pdf->Output('presupuesto_por_rubros.pdf', 'I');
ob_end_flush();
//============================================================+
// END OF FILE
//============================================================+

 ?>
 


 
 
 