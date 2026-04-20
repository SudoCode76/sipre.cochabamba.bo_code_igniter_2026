<?php 
class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
       $this->SetY(10);
         $html = '';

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
         $this->Cell(180, 4, 'RESUMEN POR INCIDENCIA', 0, 1, 'C', 0, '', 3);
      
       
        $this->top_margin = $this->GetY() + 100; // padding for second page 
        $this->writeHTML($html, true, false, true, false, '');
        $this->SetY(15);

        
       
               
        }
    
        public function Footer() {
        
        $this->SetY(-15);
        $this->SetFont('helvetica', 'N', 6);
        
        $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
       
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
$this->pdf->SetAutoPageBreak(true, 20);
$pdf->SetFont('dejavusans', 0, 7, '', true);


/*echo "<pre>item_proy". $porcentaje ."</pre>";
echo "<pre> mate". $items_proyecto ."</pre>";

echo "<pre> mano". print_r($porcentaje) ."</pre>";*/
//echo "<pre> ". print_r($items_proyecto)."</pre>";
/*echo "<pre>". print_r($items_proyecto[0]->nombre_proy) ."</pre>";*/


//die();

// echo "<pre>";
// print_r($miArray); 
// echo "</pre>";
//  die();
$id_item=$items_proyecto[0]->id_proyecto;
$proyecto=strtoupper($items_proyecto[0]->nombre_proyecto); 

foreach ($porcentaje as $porcentaje){

      $descripcion_porcentaje= strtoupper($porcentaje->criterio);
    
    if (preg_match("/CARGAS SOCIALES/i", $descripcion_porcentaje)) 
      {
          $descripcion_porcentaje_cs=$descripcion_porcentaje;
          $porcentaje_cs=$porcentaje->porcentaje; 
          $cs=number_format(floatval($porcentaje_cs), 2, ',', '.');  
          $cargas_sociales="(F) ".$cs." %";       
      }

    if(preg_match("/IMPUESTO AL VALOR AGREGADO/i", $descripcion_porcentaje)) 
    {
      $porcentaje_IVA=$porcentaje->porcentaje;
      $descripcion_IVA=$descripcion_porcentaje;
      $iva=number_format(floatval($porcentaje_IVA), 2, ',', '.');  
      $iva_p="(O) ".$iva." %";   
    }

    if(preg_match("/HERRAMIENTAS MENORES/i", $descripcion_porcentaje)) {
      $porcentaje_hm=$porcentaje->porcentaje;
      $descripcion_hm=$descripcion_porcentaje;
       $hm=number_format(floatval($porcentaje_hm), 2, ',', '.');  
          $hm_p="(H) ".$hm." %";  
    }
     if(preg_match("/GASTOS GRALES Y ADMINISTRATIVOS/i", $descripcion_porcentaje)) {
      $porcentaje_ADM=$porcentaje->porcentaje;
      $descripcion_ADM=$descripcion_porcentaje;
       $adm=number_format(floatval($porcentaje_ADM), 2, ',', '.');  
          $adm_p="(L) ".$adm." %";  
    }

    if(preg_match("/UTILIDAD/i", $descripcion_porcentaje)) {
      $porcentaje_UTIL=$porcentaje->porcentaje;
      $descripcion_UTIL=$descripcion_porcentaje;
       $util=number_format(floatval($porcentaje_UTIL), 2, ',', '.');  
          $util_p="(M) ".$util." %";  
    }

    if(preg_match("/IMPUESTO A LAS TRANSACCIONES/i", $descripcion_porcentaje)) {
      $porcentaje_IT=$porcentaje->porcentaje;
      $descripcion_IT=$descripcion_porcentaje;
      $it=number_format(floatval($porcentaje_IT), 2, ',', '.');  
          $it_p="(P) ".$it." %";  
    }

}

if(( !isset($descripcion_porcentaje_cs))||(!isset($porcentaje_IVA))||( !isset($porcentaje_hm))||( !isset($porcentaje_ADM))||(!isset($porcentaje_UTIL))||( !isset($porcentaje_IT))){

 /* $pdf->setXY(14,50);
  $pdf->SetFont('helvetica', 'B', 9, '', true);
  $pdf->SetFillColor(255, 0, 0);
  $pdf->SetTextColor(255, 255, 255);
 
  $pdf->Cell(0, 8, 'La configuracion de parametros de calculo esta incompleta o algun parametro escencial esta inactivo, revise su configuracion.', 0, 0, 'C', 1, '', 3);
*/
$html4='';
$html4.='
    <div><h1>La configuración de parametros de calculo esta incompleta o algun parametro escencial esta inactivo, revise su configuracion.</h1> </div>';
$pdf->writeHTML($html4, true, false, true, false, '');
$pdf->SetFont('dejavusans', '', 10, '', true);
}
else{
/*$style = array('width' => 0.5, 'color' => array(0, 0, 0), 'cap' => 'butt');

$pdf->ln();

$pdf->SetFont('dejavusans', '', 8, '', true);*/


$html = '';

$numero=1;

$html = '';
$html.= '
<style>
.seccion{
  background-color: #0D9C8A;
   font-size:10px;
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
  font-size:10px;
  font-style:bold;
}
.subgrupo{
  background-color: #ccc00;
  font-size:9px;
  font-style:italic;
}

.tab{
  background-color: #fff;
  
}
.totales{
  font-size:9px;
  font-style:italic;
}
</style>
<!-- -----------tabla cabecera ------- -->

  <table cellpadding="6px">
  <tr class="head" ><td  width="90">PROYECTO:</td><td>'.$proyecto.'</td></tr>
  </table>
<br>
  <table cellpadding="6px" border="1">
  <tr bgcolor="#55827e">
    <td width="25"><b><font color="#fcfdfd">Nº</font></b></td>
    <td width="180"><b><font color="#fcfdfd">Descripcion Item</font></b></td>
    <td><b><font color="#fcfdfd">'.$cargas_sociales.'</font></b></td>
    <td><b><font color="#fcfdfd">'.$hm_p.'</font></b></td>
    <td><b><font color="#fcfdfd">'.$adm_p.'</font></b></td>
    <td><b><font color="#fcfdfd">'.$util_p.'</font></b></td>
    <td><b><font color="#fcfdfd">'.$iva_p.'</font></b></td>
    <td><b><font color="#fcfdfd">'.$it_p.'</font></b></td>
  </tr>
  ';

     //inicializar acumuladores
       $acum_F=0;
       $acum_H=0;
       $acum_L=0;
       $acum_M=0;
       $acum_O=0;
       $acum_P=0;
       $Tsubgrupo=0;
       $Tgrupo=0;

        foreach ($miArray as $miArray){
          $id_proyecto=$miArray->id_proyecto;
          $id_item=$miArray->id_item;
          $descripcion=$miArray->descripcion;
          $E=$miArray->mano_obra;
          $F=$E*$porcentaje_cs/100;
          $F_F=number_format(floatval($F), 2, ',', '.');  
          $O=($E+$F)*$porcentaje_IVA/100;
          $O_F=number_format(floatval($O), 2, ',', '.');  
          $G=($E+$F+$O);
          $C=$miArray->herramientas;
          $H=$G*$porcentaje_hm/100;
          $H_F=number_format(floatval($H), 2, ',', '.');  
          $I=$C+$H;
          $D=$miArray->materiales;
          $J=$D+$G+$I;
          $L=$J*$porcentaje_ADM/100;
          $L_F=number_format(floatval($L), 2, ',', '.');  
          $M=($J+$L)*$porcentaje_UTIL/100;
          $M_F=number_format(floatval($M), 2, ',', '.');  
          $N=$J+$L+$M;
          $P=$N*$porcentaje_IT/100;
           $P_F=number_format(floatval($P), 2, ',', '.');  
          
           $id_grupo=$miArray->id_grupo;
           $id_subgrupo=$miArray->id_subgrupo;
          if($id_grupo!=$Tgrupo){
            $html.='
            <tr bgcolor="#99a3a2"><td class="grupo" colspan="8"><h4><font color="#fcfdfd">'.htmlentities($miArray->grupo).'</font></h4></td></tr>
            <tr  bgcolor="#55827e"><td class="subgrupo" colspan="7"><h4><font color="#fcfdfd">'.htmlentities($miArray->subgrupo).'</font></h4></td></tr>';


            $Tgrupo=$id_grupo;
            $Tsubgrupo=$id_subgrupo;
          }
          elseif($id_subgrupo!=$Tsubgrupo){
            $html.='
            <tr><td class="tab"></td><td class="subgrupo" colspan="7">'.$miArray->subgrupo.'</td></tr>';
            $Tsubgrupo=$id_subgrupo;
          }

           $html.= '
            <tr>
            <td width="25">'.$numero.'</td>
            <td width="180">'.$descripcion.'</td>
            <td align="right">'.$F_F.'</td>
            <td align="right">'.$H_F.'</td>
            <td align="right">'.$L_F.'</td>
            <td align="right">'.$M_F.'</td>
            <td align="right">'.$O_F.'</td>
            <td align="right">'.$P_F.'</td>
            </tr>
           
           ';

       $acum_F=$acum_F+$F;
       $acum_H=$acum_H+$H;
       $acum_L=$acum_L+$L;
       $acum_M=$acum_M+$M;
       $acum_O=$acum_O+$O;
       $acum_P=$acum_P+$P;
      
      $numero++;
    
  }
       $acum_F1=number_format(floatval($acum_F), 2, ',', '.');  
       $acum_H1=number_format(floatval($acum_H), 2, ',', '.');  
       $acum_L1=number_format(floatval($acum_L), 2, ',', '.');  
       $acum_M1=number_format(floatval($acum_M), 2, ',', '.');  
       $acum_O1=number_format(floatval($acum_O), 2, ',', '.');  
       $acum_P1=number_format(floatval($acum_P), 2, ',', '.');  

       $html.= '
       <tr  class="grupo totales" >
       <td colspan="2">Totales (Bs): </td>
       <td align="right">'.$acum_F1.'</td>
       <td align="right">'.$acum_H1.'</td>
       <td align="right">'.$acum_L1.'</td>
       <td align="right">'.$acum_M1.'</td>
       <td align="right">'.$acum_O1.'</td>
       <td align="right">'.$acum_P1.'</td>
       </tr>
       
      
      ';
     

  $html.=' </tbody>
  </table>';
  $html.='<p  class="subseccion">Las referencias de las letras de cada incidencia se halla en el RESUMEN GENERAL
 </p>';
  // output the HTML content
  $pdf->writeHTML($html, true, false, true, false, '');

  $pdf->SetFont('dejavusans', '', 10, '', true);
 }
 
// ---------------------------------------------------------
// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/

$pdf->Output('resumen_incidencia.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+

 ?>
 


 
 
 