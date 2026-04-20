<?php 
class MYPDF extends TCPDF {

    //Page header
    public function Header() {
        // Logo
         date_default_timezone_set ('America/La_Paz');
        setlocale(LC_TIME,"es_RB");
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
       //  $titulo= 'Desglose de insumos general:'.$tipo;
        // $this->Cell(180, 8, $titulo, 0, 1, 'C', 0, '', 3);

       // $html.='<div style="font-size:14px;"> <span><b>GOBIERNO AUTONOMO MUNICIPAL DE COCHABAMBA</b> </span><br>
           /* <span style="font-size:10px;">SECRETARIA DE PLANIFICACION </span><br>
            <span style="font-size:10px;">DIRECCION DE PROYECTOS   </span><br>
            <span style="font-size:10px;">COCHABAMBA-BOLIVIA  </span></div>
            <h3 align="center">Análisis de Precios Unitarios</h3>';*/
        $this->top_margin = $this->GetY() + 100; // padding for second page 
        $this->writeHTML($html, true, false, true, false, '');
        //$this->SetY(10);

        
       
               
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
$this->pdf->SetAutoPageBreak(true, 10);
$pdf->SetFont('dejavusans', 0, 7, '', true);
$pdf->ln();





  if((!isset($datos_item))||(empty($datos_item))){
    $html5='';
    $html5.='
         <div><h1 style="color:red" align="center">El item esta inactivo.....!</h1> </div>';
    $pdf->writeHTML($html5, true, false, true, false, '');
    $pdf->SetFont('dejavusans', '', 10, '', true);
}else
{

if(empty($item_insumo)){

    $html4='';
    $html4.='
         <div><h1>El item esta incompleto por favor  revisar la existencia insumos.</h1> </div>';
    $pdf->writeHTML($html4, true, false, true, false, '');
    $pdf->SetFont('dejavusans', '', 10, '', true);
}
else{
  
if($tipo==1){$titulo= 'Desglose de insumos general: Material';}
elseif($tipo==2){$titulo= 'Desglose de insumos general: Mano de Obra';}
elseif($tipo==3){$titulo= 'Desglose de insumos general: Maquinaria y Herramientas';}
$html1="";
$html1.='<h1 align="center">'.$titulo.'</h1>';
$pdf->writeHTML($html1, true, false, true, false, '');
$pdf->SetFont('dejavusans', '', 10, '', true);
//$unidad_item = $this->main->getField('unidad_medida','descripcion', array('id_unidad_medida'=> $unidad_item));
$n=count($item_insumo);

$style = array('width' => 0.5, 'color' => array(0, 0, 0), 'cap' => 'butt');

$pdf->ln();

$pdf->SetFont('dejavusans', '', 8, '', true);

$html = '';

$numero=1;
$id_item=$datos_item[0]->id_item;
$item=strtoupper($datos_item[0]->item); 
$unidad_item=$datos_item[0]->descripcion;


    $html = '';
    $html.='
  <style>
   .seccion{
     background-color: #0D9C8A;
      font-size:12px;
      font-style:bold;
 
   }
   .subseccion{
     background-color: #C8EFE6;
      font-size:10px;
      font-style:bold;     
     }
 
   
   .head{
     font-style:bold;
     color:black;
     font-size:12px;
   }
  </style>
  <!-- -----------tabla cabecera ------- -->
 
  <table>
  <tr class="head">
   <th width="35" height="40">ITEM:</th>
   <th colspan="3"> '.htmlentities($item).'</th>
   
   <th align="right">UNIDAD:</th>
   <th > '.$unidad_item.' </th>
  </tr>
  </table>
 
   <!-- -----------fin tabla cabecera ------- -->

   
 <table  cellpadding="6px">
 <thead>    
     <tr bgcolor="#55827e"> 
        <th width="40"><font color="#fcfdfd">Nº P</font>    </th>
        <th width="280"><font color="#fcfdfd">Insumo/Parametro</font>    </th>
        <th width="60"><font color="#fcfdfd">Unid.</font>    </th>
        <th width="60" align="right"><font color="#fcfdfd">Cant.</font>    </th>
        <th width="110" align="right"><font color="#fcfdfd">Unit.(Bs)</font>    </th>
        <th width="110" align="right"><font color="#fcfdfd">Parcial(Bs)</font>    </th>
     </tr>

     
   </thead>
   <tbody>';
   $acum=0;
   $A=0;
   $i=0;
   

foreach ($item_insumo as $item_insumo){
        
        $ar[$i][0]=$item_insumo->id_item_insumo;
        $ar[$i][1]=$item_insumo->id_insumo;
        $ar[$i][2]=$item_insumo->id_item;
        $ar[$i][3]=$item_insumo->estado;
        $ar[$i][4]=$item_insumo->cantidad;
        $ar[$i][5]=$item_insumo->fecha;
        $ar[$i][6]=$item_insumo->id_grupo;
        $ar[$i][7]=htmlentities($item_insumo->nombre_grupo);
        $ar[$i][8]=$item_insumo->id_subgrupo;
        $ar[$i][9]=htmlentities($item_insumo->subgrupo);
        $ar[$i][10]=$item_insumo->id_unidad_medida;
        $ar[$i][11]=$item_insumo->medida;
        $ar[$i][12]=$item_insumo->item;
        $ar[$i][13]=$item_insumo->unidad_item;
        $ar[$i][14]=$item_insumo->tipo_insumo;
        $ar[$i][15]=$item_insumo->precio_insumo;
        $ar[$i][16]=htmlentities($item_insumo->descripcion);
        $ar[$i][17]=$item_insumo->id_log;

        $i++;
      }
      $cont=0;
      $ban=0;
      $log="";
      $id_insumo_ant="";
   // ver como recuperar el array
//die();
 for($j=0; $j<$i; $j++){ 
    $cont=0;
            for($k=$j;$k<$i; $k++){
                if(($ar[$k][1]==$ar[$j][1]) && ($ban==0) ) 
                {
                  $id_log=$ar[$k][17]; 
                  $cant= $ar[$k][4];
                  $precio=$ar[$k][15];
                  $desc=$ar[$k][16];
                  $medida=$ar[$k][11];
                  $log=$ar[$k][1];
                  $ban=1;                  
                }else if($ar[$k][1]==$ar[$j][1]) {$cont++;}
                else if($ar[$k][1]!=$ar[$j][1]) {$ban=0; break; }
                               
          } 
          $j=$k-1; 

        //  print_r("****".$id_log.'****');
          
      

  $parcial=$cant *  $precio;
 
  $acum=$acum+$parcial;
  $A=number_format(floatval($acum) , 2, ',', '.');  
  $parcial= number_format(floatval($parcial),2, ',', '.');  
  $cant=number_format( floatval($cant) , 4, ',', '.');  
  $precio=number_format(floatval($precio), 2, ',', '.');  
$html.='
      <tr>
        <td width="40">'.$numero.'</td>
        <td width="280">'.$desc.'</td>
        <td width="60">'.$medida.'</td>
        <td width="60" align="right">'.$cant.'</td>
        <td width="110" align="right">'.$precio.'</td>
        <td width="110" align="right">'.$parcial.'</td>
      </tr>';

   $A=number_format(floatval($acum) , 2, ',', '.');  
      $numero++;
    }

      // total herramientas
      $lit=convertir($acum);
      $txt='SON: BOLIVIANOS  '.$lit.' ';

     $html.=' 
  <tr class="subseccion">
    <td  colspan="5"><b>TOTAL</b></td>
    <td><b>'.$A.'</b></td>
  </tr>
  <tr>      
  <td width="100%"><b>'.$txt.'</b></td>
  </tr>
  ';


    $html.=' </tbody>
    </table>';
    // output the HTML content
    $pdf->writeHTML($html, true, false, true, false, '');

    $pdf->SetFont('dejavusans', '', 10, '', true);
  }
    
}

// ---------------------------------------------------------

// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/

$pdf->Output('desgloce_recalculado.pdf', 'I');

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
  $num = str_replace(".",",",$numero); 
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