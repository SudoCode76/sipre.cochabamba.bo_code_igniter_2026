<?php 
class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
       $this->SetY(8);
         $html = '';

         $this->SetFont('helvetica', 'B', 8, '', true);
         $this->SetTextColor(0, 0, 0);
        // $this->SetFillColor(40, 137, 134);
        $this->Cell(120, 4, 'GOBIERNO AUTONOMO MUNICIPAL DE COCHABAMBA', 0, 0, 'L', 0, '', 3);
        $this->Cell(30, 4, 'FECHA IMPRESION:', 0, 0, 'L', 0, '', 3);
        $this->Cell(30, 4, date("m/d/Y H:i:s"), 0, 1, 'C', 0, '', 0, false, 'T', 'M');
        $this->Cell(180, 4, 'SECRETARIA DE PLANIFICACION', 0, 1, 'L', 0, '', 3);
        $this->Cell(180, 4, 'DIRECCION DE PROYECTOS', 0, 1, 'L', 0, '', 3);
        $this->Cell(180, 4, 'COCHABAMBA-BOLIVIA', 0, 1, 'L', 0, '', 3);
        
    
            $this->top_margin = $this->GetY() + 10; // padding for second page 
        $this->writeHTML($html, true, false, true, false, '');
        //$this->SetY(10);
               
        }
    
        public function Footer() {
        
        $this->SetY(-20);
        $this->SetFont('helvetica', 'N', 6);
        
        $this->Cell(0, 10, 'Pagina '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
       
    }
    


}


//




// create new PDF document
$pdf = new MYPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
//$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);


// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,10,25), array(0,10,128));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
$pdf->setFooterData(array(0,64,0), array(0,64,128));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(PDF_MARGIN_LEFT, 25, PDF_MARGIN_RIGHT);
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



/*  echo "<pre>";
 print_r($item_material[0]['nombre_proyecto']);
 echo "</pre>";
 die(); */

  if((!isset($item_material))||(empty($item_material))){
    $html5='';
    $html5.='
         <div><h1 style="color:red" align="center">No existen registros!</h1> </div>';
    $pdf->writeHTML($html5, true, false, true, false, '');
    $pdf->SetFont('dejavusans', '', 10, '', true);
}else
{
$nombre_proyecto=$item_material[0]['nombre_proyecto'];
//$id_proyecto=$item_material[0]['id_proyecto']; 

//$unidad_item = $this->main->getField('unidad_medida','descripcion', array('id_unidad_medida'=> $unidad_item));
$n=count($item_material);

$style = array('width' => 0.5, 'color' => array(0, 0, 0), 'cap' => 'butt');


$pdf->SetFont('dejavusans', '', 7, '', true);

$html = '';

$numero=1;


   $html = '';
   $html.='
 <style>
  .seccion{
    background-color: #0D9C8A;
     font-size:11px;
     font-style:bold;
     color:#ffffff;

  }
  .subseccion{
    background-color: #C8EFE6;
     font-size:10px;
     font-style:bold;     
    }

  
  .head{
    font-style:bold;
    color:black;
    font-size:10px;
  }
  .grupo{
    background-color: #ccc;
    font-size:10px;
    font-style:bold;
  }
  .subgrupo{
    background-color:  #ccc;
    font-size:10px;
    font-style:italic;
  }

  .tab{
    background-color: #fff;
    
  }
 </style>
 <!-- -----------tabla cabecera ------- -->

 <table cellpadding="5px">
 <tr>
 <th colspan="4"><h1 align="center">Presupuesto General Del Proyecto </h1></th>
 </tr>

 <tr class="head">
   <th width="100" height="20"><b>PROYECTO:</b></th>
   <th colspan="3"> <b>'.htmlentities($nombre_proyecto).'</b></th>
 </tr>

 
 </table>

  <!-- -----------fin tabla cabecera ------- -->
   <table cellpadding="4px" border="1" >
   <thead >    
       <tr  bgcolor="#55827e" > 
          <th width="40"> <b><font color="#fcfdfd">Nº</font> </b></th>
          <th width="280"><b><font color="#fcfdfd">Descripción</font> </b></th>
          <th width="50"><b><font color="#fcfdfd">Unid.</font> </b></th>  
          <th width="80"><b><font color="#fcfdfd">Cantidad</font> </b></th>                 
          <th width="150"><b><font color="#fcfdfd">Unitario</font> </b></th>
          <th width="80"><b><font color="#fcfdfd">Parcial (Bs)</font> </b></th>
         
       </tr>
  </thead>
  <tbody>';
 
  
   $A=0;
   $acum_A=0;
   $nomb_grupo="";
   $nomb_subgrupo="";

      // echo "<pre>";
      //   print_r($item_material);
      //   echo "</pre>";
      //   die();
 
foreach ($item_material as $key=>$value){
    $grupo=htmlentities($item_material[$key]['nombre_grupo']);
    $subgrupo=htmlentities($item_material[$key]['nombre_subgrupo']);
  
    if($nomb_grupo != $grupo)
        {
                $html.='
               
                <tr  nobr="true" bgcolor="#99a3a2" width="100%"><td width="680" colspan="6"><h4><font color="#fcfdfd">'.$grupo.'</font></h4></td></tr> ';
                $nomb_grupo=$grupo;

          }
          if($nomb_subgrupo != $subgrupo)
        {
                $html.='

                <tr nobr="true" bgcolor="#55827e"><td width="680" colspan="6"><h4><font color="#fcfdfd">'.$subgrupo.'</font></h4></td></tr>';
               /*  <tr class="subgrupo" nobr="true">   */             
                /* <th  width="680" align="left" colspan="6">'.$subgrupo.'</th>
               </tr>
                '; */
                $nomb_subgrupo=$subgrupo;

          }
            $nombre_item=htmlentities($item_material[$key]['nombre_item']);
            $id_item=$item_material[$key]['ii_id_item'];
            $prioridad=$item_material[$key]['prioridad']; 
            $unidad_medida=$item_material[$key]['u_unidad_medida']; 
           $precio= $item_material[$key]['precio']; 
           $precio=round($precio, 2);
            $cantidad_item=$item_material[$key]['cantidad_item']; 
            $cantidad_item=round($cantidad_item, 4);
            
            $cantidad_itemF=number_format(floatval($cantidad_item), 4, ',', '.'); 
            $subtotal=$cantidad_item * $precio;
            $subtotalF=number_format(floatval($subtotal), 2, ',', '.'); 
             $acum_A=$acum_A+$subtotal;
            $precioF=number_format(floatval($precio), 2, ',', '.'); 
           
            $html.='<tr nobr="true">
                        <td  width="40">'.$numero.' </td>
                        <td  width="280">'.$nombre_item.' </td>
                        <td  width="50">'.$unidad_medida.' </td>
                        <td  width="80" align="right">'.$cantidad_itemF.' </td> 
                        <td  width="150" align="right">'. $precioF.' </td>
                         <td  width="80" align="right">'. $subtotalF.' </td>
                       
                    </tr>';
          //<td  width="80">'.$prioridad.' </td>
          $numero++;
}
       $acum_A=redondear_dos_decimal($acum_A);
      $acum_AF= number_format(floatval($acum_A), 2, ',', '.');  

      $lit=convertir($acum_AF);
      $txt='SON: BOLIVIANOS  '.$lit.' ';
      $html.=' 
      <tr class="subseccion" nobr="true">
        <td  colspan="4"><b>TOTAL</b></td>
        <td colspan="2" align="right"><b>'.$acum_AF.'</b></td>
      </tr>
      <tr nobr="true">      
      <td  colspan="6">'.$txt.'</td>
      </tr>
      ';
  

      $html.=' </tbody>
      </table>';
      // output the HTML content
      $pdf->writeHTML($html, true, false, true, false, '');

      $pdf->SetFont('dejavusans', '', 10, '', true);
   // }

  }   
  
   
// ---------------------------------------------------------

// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/

$pdf->Output('presupuesto_general.pdf', 'I');


//============================================================+
// END OF FILE
//============================================================+

 ?>
 
 <?php 

function unidad($numuero){ 
switch ($numuero) 
{ 
case 9: 
{ 
$numu = "NUEVE"; 
break; 
} 
case 8: 
{ 
$numu = "OCHO"; 
break; 
} 
case 7: 
{ 
$numu = "SIETE"; 
break; 
} 
case 6: 
{ 
$numu = "SEIS"; 
break; 
} 
case 5: 
{ 
$numu = "CINCO"; 
break; 
} 
case 4: 
{ 
$numu = "CUATRO"; 
break; 
} 
case 3: 
{ 
$numu = "TRES"; 
break; 
} 
case 2: 
{ 
$numu = "DOS"; 
break; 
} 
case 1: 
{ 
$numu = "UNO"; 
break; 
} 
case 0: 
{ 
$numu = "CERO"; 
break; 
} 
} 
return $numu; 
} 

function decena($numdero){ 

if ($numdero >= 90 && $numdero <= 99) 
{ 
$numd = "NOVENTA "; 
if ($numdero > 90) 
$numd = $numd."Y ".(unidad($numdero - 90)); 
} 
else if ($numdero >= 80 && $numdero <= 89) 
{ 
$numd = "OCHENTA "; 
if ($numdero > 80) 
$numd = $numd."Y ".(unidad($numdero - 80)); 
} 
else if ($numdero >= 70 && $numdero <= 79) 
{ 
$numd = "SETENTA "; 
if ($numdero > 70) 
$numd = $numd."Y ".(unidad($numdero - 70)); 
} 
else if ($numdero >= 60 && $numdero <= 69) 
{ 
$numd = "SESENTA "; 
if ($numdero > 60) 
$numd = $numd."Y ".(unidad($numdero - 60)); 
} 
else if ($numdero >= 50 && $numdero <= 59) 
{ 
$numd = "CINCUENTA "; 
if ($numdero > 50) 
$numd = $numd."Y ".(unidad($numdero - 50)); 
} 
else if ($numdero >= 40 && $numdero <= 49) 
{ 
$numd = "CUARENTA "; 
if ($numdero > 40) 
$numd = $numd."Y ".(unidad($numdero - 40)); 
} 
else if ($numdero >= 30 && $numdero <= 39) 
{ 
$numd = "TREINTA "; 
if ($numdero > 30) 
$numd = $numd."Y ".(unidad($numdero - 30)); 
} 
else if ($numdero >= 20 && $numdero <= 29) 
{ 
if ($numdero == 20) 
$numd = "VEINTE "; 
else 
$numd = "VEINTI".(unidad($numdero - 20)); 
} 
else if ($numdero >= 10 && $numdero <= 19) 
{ 
switch ($numdero){ 
case 10: 
{ 
$numd = "DIEZ "; 
break; 
} 
case 11: 
{ 
$numd = "ONCE "; 
break; 
} 
case 12: 
{ 
$numd = "DOCE "; 
break; 
} 
case 13: 
{ 
$numd = "TRECE "; 
break; 
} 
case 14: 
{ 
$numd = "CATORCE "; 
break; 
} 
case 15: 
{ 
$numd = "QUINCE "; 
break; 
} 
case 16: 
{ 
$numd = "DIECISEIS "; 
break; 
} 
case 17: 
{ 
$numd = "DIECISIETE "; 
break; 
} 
case 18: 
{ 
$numd = "DIECIOCHO "; 
break; 
} 
case 19: 
{ 
$numd = "DIECINUEVE "; 
break; 
} 
} 
} 
else 
$numd = unidad($numdero); 
return $numd; 
} 

function centena($numc){ 
if ($numc >= 100) 
{ 
if ($numc >= 900 && $numc <= 999) 
{ 
$numce = "NOVECIENTOS "; 
if ($numc > 900) 
$numce = $numce.(decena($numc - 900)); 
} 
else if ($numc >= 800 && $numc <= 899) 
{ 
$numce = "OCHOCIENTOS "; 
if ($numc > 800) 
$numce = $numce.(decena($numc - 800)); 
} 
else if ($numc >= 700 && $numc <= 799) 
{ 
$numce = "SETECIENTOS "; 
if ($numc > 700) 
$numce = $numce.(decena($numc - 700)); 
} 
else if ($numc >= 600 && $numc <= 699) 
{ 
$numce = "SEISCIENTOS "; 
if ($numc > 600) 
$numce = $numce.(decena($numc - 600)); 
} 
else if ($numc >= 500 && $numc <= 599) 
{ 
$numce = "QUINIENTOS "; 
if ($numc > 500) 
$numce = $numce.(decena($numc - 500)); 
} 
else if ($numc >= 400 && $numc <= 499) 
{ 
$numce = "CUATROCIENTOS "; 
if ($numc > 400) 
$numce = $numce.(decena($numc - 400)); 
} 
else if ($numc >= 300 && $numc <= 399) 
{ 
$numce = "TRESCIENTOS "; 
if ($numc > 300) 
$numce = $numce.(decena($numc - 300)); 
} 
else if ($numc >= 200 && $numc <= 299) 
{ 
$numce = "DOSCIENTOS "; 
if ($numc > 200) 
$numce = $numce.(decena($numc - 200)); 
} 
else if ($numc >= 100 && $numc <= 199) 
{ 
if ($numc == 100) 
$numce = "CIEN "; 
else 
$numce = "CIENTO ".(decena($numc - 100)); 
} 
} 
else 
$numce = decena($numc); 

return $numce;  
} 

function miles($nummero){ 
if ($nummero >= 1000 && $nummero < 2000){ 
$numm = "MIL ".(centena($nummero%1000)); 
} 
if ($nummero >= 2000 && $nummero <10000){ 
$numm = unidad(Floor($nummero/1000))." MIL ".(centena($nummero%1000)); 
} 
if ($nummero < 1000) 
$numm = centena($nummero); 

return $numm; 
} 

function decmiles($numdmero){ 
if ($numdmero == 10000) 
$numde = "DIEZ MIL"; 
if ($numdmero > 10000 && $numdmero <20000){ 
$numde = decena(Floor($numdmero/1000))."MIL ".(centena($numdmero%1000));  
} 
if ($numdmero >= 20000 && $numdmero <100000){ 
$numde = decena(Floor($numdmero/1000))." MIL ".(miles($numdmero%1000)); 
} 
if ($numdmero < 10000) 
$numde = miles($numdmero); 

return $numde; 
} 

function cienmiles($numcmero){ 
if ($numcmero == 100000) 
$num_letracm = "CIEN MIL"; 
if ($numcmero >= 100000 && $numcmero <1000000){ 
$num_letracm = centena(Floor($numcmero/1000))." MIL ".(centena($numcmero%1000));  
} 
if ($numcmero < 100000) 
$num_letracm = decmiles($numcmero); 
return $num_letracm; 
} 

function millon($nummiero){ 
if ($nummiero >= 1000000 && $nummiero <2000000){ 
$num_letramm = "UN MILLON ".(cienmiles($nummiero%1000000)); 
} 
if ($nummiero >= 2000000 && $nummiero <10000000){ 
$num_letramm = unidad(Floor($nummiero/1000000))." MILLONES ".(cienmiles($nummiero%1000000)); 
} 
if ($nummiero < 1000000) 
$num_letramm = cienmiles($nummiero); 

return $num_letramm; 
} 

function decmillon($numerodm){ 
if ($numerodm == 10000000) 
$num_letradmm = "DIEZ MILLONES"; 
if ($numerodm > 10000000 && $numerodm <20000000){ 
$num_letradmm = decena(Floor($numerodm/1000000))."MILLONES ".(cienmiles($numerodm%1000000));  
} 
if ($numerodm >= 20000000 && $numerodm <100000000){ 
$num_letradmm = decena(Floor($numerodm/1000000))." MILLONES ".(millon($numerodm%1000000));  
} 
if ($numerodm < 10000000) 
$num_letradmm = millon($numerodm); 

return $num_letradmm; 
} 

function cienmillon($numcmeros){ 
if ($numcmeros == 100000000) 
$num_letracms = "CIEN MILLONES"; 
if ($numcmeros >= 100000000 && $numcmeros <1000000000){ 
$num_letracms = centena(Floor($numcmeros/1000000))." MILLONES ".(millon($numcmeros%1000000)); 
} 
if ($numcmeros < 100000000) 
$num_letracms = decmillon($numcmeros); 
return $num_letracms; 
} 

function milmillon($nummierod){ 
if ($nummierod >= 1000000000 && $nummierod <2000000000){ 
$num_letrammd = "MIL ".(cienmillon($nummierod%1000000000)); 
} 
if ($nummierod >= 2000000000 && $nummierod <10000000000){ 
$num_letrammd = unidad(Floor($nummierod/1000000000))." MIL ".(cienmillon($nummierod%1000000000)); 
} 
if ($nummierod < 1000000000) 
$num_letrammd = cienmillon($nummierod); 

return $num_letrammd; 
} 

function convertir($numero){ 
  $num = str_replace(".","",$numero); 
 // $num = number_format($num,  2, ',', ''); 
   
  $cents = substr($num,strlen($num)-2,strlen($num)-1); 
  $num = (int)$num; 
  
  $numf = milmillon($num); 
  
  return " ".$numf." CON ".$cents."/100"; 
  } 
  
  echo convertir($numero); 

  function redondear_dos_decimal($valor) {
    $float_redondeado=round($valor * 100) / 100;
    return $float_redondeado;
 }
?> 
 