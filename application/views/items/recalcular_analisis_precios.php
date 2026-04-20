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
         $this->Cell(180, 8, 'Análisis de Precios Unitarios', 0, 1, 'C', 0, '', 3);

    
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

 

$id_item=$datos_item[0]->id_item;
$item=strtoupper($datos_item[0]->item); 
$unidad_item=$datos_item[0]->descripcion;


//$unidad_item = $this->main->getField('unidad_medida','descripcion', array('id_unidad_medida'=> $unidad_item));
$n=count($item_material);

$style = array('width' => 0.5, 'color' => array(0, 0, 0), 'cap' => 'butt');



$pdf->SetFont('dejavusans', '', 8, '', true);

$html = '';

$numero=1;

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
  <th width="35" height="20">ITEM:</th>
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
 <tbody>
  
    <tr bgcolor="#ccebe8">
    <th width="35"><b>A</b></th>
    <th colspan="5" width="98%"><b>MATERIALES</b></th>
     </tr>';
  
   $acum_A=0;
   $A=0;
   $i=0;
   $B=0;

foreach ($item_material as $item_material){
        
        $ar[$i][0]=$item_material->id_item_insumo;
        $ar[$i][1]=$item_material->id_insumo;
        $ar[$i][2]=$item_material->id_item;
        $ar[$i][3]=$item_material->estado;
        $ar[$i][4]=$item_material->cantidad;
        $ar[$i][5]=$item_material->fecha;
        $ar[$i][6]=$item_material->id_grupo;
        $ar[$i][7]=htmlentities($item_material->nombre_grupo);
        $ar[$i][8]=$item_material->id_subgrupo;
        $ar[$i][9]=htmlentities($item_material->subgrupo);
        $ar[$i][10]=$item_material->id_unidad_medida;
        $ar[$i][11]=$item_material->medida;
        $ar[$i][12]=$item_material->item;
        $ar[$i][13]=$item_material->unidad_item;
        $ar[$i][14]=$item_material->tipo_insumo;
        $ar[$i][15]=$item_material->precio_insumo;
        $ar[$i][16]=htmlentities($item_material->descripcion);
        $ar[$i][17]=$item_material->id_log;

        $i++;
      }
      $cont=0;
      $ban=0;
      $log="";
      $id_insumo_ant="";
     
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

        

  $parcial=$cant *  $precio;
 
  $acum_A=$acum_A+$parcial;
  $A=number_format(floatval($acum_A) , 2, ',', '.'); 
  $parcial= number_format(floatval($parcial),  2, ',', '.'); 
  $cant=number_format( floatval($cant) , 4, ',', '.'); 
  $precio=number_format(floatval($precio),  2, ',', '.'); 


  $html.='
      <tr>
        <td width="40">'.$numero.'</td>
        <td width="280">'.$desc.'</td>
        <td width="60"  align="right">'.$medida.'</td>
        <td width="60"  align="right">'.$cant.'</td>
        <td width="110"  align="right">'.$precio.'</td>
        <td width="110"  align="right">'.$parcial.'</td>
      </tr>';

   $A=number_format(floatval($acum_A) ,  2, ',', '.'); 
      $numero++;
    }


      $html.=' 
      <tr bgcolor="#ccebe8">
      <td width="35"><b>D</b></td>
        <td  colspan="3"><b>TOTAL MATERIALES</b></td>
        <td><b> (A)=</b></td>
        <td><b>'.$A.'</b></td>
      </tr>
      <tr>
      <td width="35" align="right">B</td>
      <td colspan="5">MANO DE OBRA</td>
      </tr>
      ';
   $numero=1;
   $acum_B=0;
   $B=0;
  

   $i=0;


$BF=0;
    

foreach ($item_mano_obra as $item_mano_obra){
         //print_r($item_material->descripcion);
        $ar[$i][0]=$item_mano_obra->id_item_insumo;
        $ar[$i][1]=$item_mano_obra->id_insumo;
        $ar[$i][2]=$item_mano_obra->id_item;
        $ar[$i][3]=$item_mano_obra->estado;
        $ar[$i][4]=$item_mano_obra->cantidad;
        $ar[$i][5]=$item_mano_obra->fecha;
        $ar[$i][6]=$item_mano_obra->id_grupo;
        $ar[$i][7]=htmlentities($item_mano_obra->nombre_grupo);
        $ar[$i][8]=$item_mano_obra->id_subgrupo;
        $ar[$i][9]=htmlentities($item_mano_obra->subgrupo);
        $ar[$i][10]=$item_mano_obra->id_unidad_medida;
        $ar[$i][11]=$item_mano_obra->medida;
        $ar[$i][12]=$item_mano_obra->item;
        $ar[$i][13]=$item_mano_obra->unidad_item;
        $ar[$i][14]=$item_mano_obra->tipo_insumo;
        $ar[$i][15]=$item_mano_obra->precio_insumo;
        $ar[$i][16]=htmlentities($item_mano_obra->descripcion);
        $ar[$i][17]=$item_mano_obra->id_log;

        $i++;
      }
      $cont=0;
      $ban=0;
      $log="";
       $id_insumo_ant="";
  for($j=0; $j<$i; $j++){ 
    $cont=0;
            for($k=$j;$k<$i; $k++){
                if(($ar[$k][1]==$ar[$j][1]) && ($ban==0) ) 
                {//print_r($i."//".$ar[$j][1]."<br>");
                  $id_log=$ar[$k][17]; 
                  $cant= $ar[$k][4];
                  $precio=$ar[$k][15];
                  $desc=$ar[$k][16];
                  $medida=$ar[$k][11];
                  $log=$ar[$k][1];
                  $ban=1;                  
                }else if($ar[$k][1]==$ar[$j][1]) {$cont++;}
                else if($ar[$k][1]!=$ar[$j][1]) {$ban=0; break; }
                               
          } $j=$k-1; //print_r("****".$j);
  $parcial=$cant *  $precio;
  $acum_B=$acum_B+$parcial;
  $BF=number_format(floatval($acum_B),  2, ',', '.');  
  $parcial= number_format($parcial,   2, ',', '.'); 
  $cant=number_format( $cant ,   4, ',', '.');  
  $precio=number_format($precio,   2, ',', '.'); 

   $html.='
        <tr>
        <td width="40">'.$numero.'</td>
        <td width="280">'.$desc.'</td>
        <td width="60"  align="right">'.$medida.'</td>
        <td width="60"  align="right">'.$cant.'</td>
        <td width="110"  align="right">'.$precio.'</td>
        <td width="110"  align="right">'.$parcial.'</td>
        </tr>
     ';

  
  
    $numero++;
  }
     $html.='
      <tr bgcolor="#ccebe8">
        <td width="35"><b>E</b></td>
          <td  colspan="3"><b>SUBTOTAL MANO DE OBRA</b></td>
          <td><b> (B)=</b></td>
          <td><b>'.$BF.'</b></td>
      </tr>

     ';
   
   
    
   $numero=1;
   $acum_C=0;
   $monto_cs=0;
   $O=0;
   $C=0;

  foreach ($porcentaje as $porcentaje){

      $descripcion_porcentaje= strtoupper($porcentaje->criterio);
    
    if (preg_match("/CARGAS SOCIALES/i", $descripcion_porcentaje)) 
      {
          $descripcion_porcentaje_cs=$descripcion_porcentaje;
          $porcentaje_cs=$porcentaje->porcentaje;
          $monto_cs= ($acum_B* $porcentaje_cs)/100;   
          $monto_cs_f=number_format(floatval($monto_cs),   2, ',', '.'); 
      }

    if(preg_match("/IMPUESTO AL VALOR AGREGADO/i", $descripcion_porcentaje)) 
    {
      $porcentaje_IVA=$porcentaje->porcentaje;
      $descripcion_IVA=$descripcion_porcentaje;
    }

    if(preg_match("/HERRAMIENTAS MENORES/i", $descripcion_porcentaje)) {
      $porcentaje_hm=$porcentaje->porcentaje;
      $descripcion_hm=$descripcion_porcentaje;
    }
     if(preg_match("/GASTOS GRALES Y ADMINISTRATIVOS/i", $descripcion_porcentaje)) {
      $porcentaje_ADM=$porcentaje->porcentaje;
      $descripcion_ADM=$descripcion_porcentaje;
    }

    if(preg_match("/UTILIDAD/i", $descripcion_porcentaje)) {
      $porcentaje_UTIL=$porcentaje->porcentaje;
      $descripcion_UTIL=$descripcion_porcentaje;
    }

    if(preg_match("/IMPUESTO A LAS TRANSACCIONES/i", $descripcion_porcentaje)) {
      $porcentaje_IT=$porcentaje->porcentaje;
      $descripcion_IT=$descripcion_porcentaje;
    }

}

  
  if(( !isset($descripcion_porcentaje_cs))||(!isset($porcentaje_IVA))||( !isset($porcentaje_hm))||( !isset($porcentaje_ADM))||(!isset($porcentaje_UTIL))||( !isset($porcentaje_IT)))
  {
       $html1='';
       $html1.='
            <div><h1>La configuracion de parametros de calculo esta incompleta o algun parametro escencial esta inactivo, revise su configuracion.</h1>
            <h4> Verifique la existencia y estado de los siguientes parametros en su configuracion:</h4>
            <ul>
              <li>CARGAS SOCIALES</li>
              <li>IMPUESTO AL VALOR AGREGADO</li>
              <li>HERRAMIENTAS MENORES</li>
              <li>GASTOS GRALES Y ADMINISTRATIVOS</li>
              <li>UTILIDAD</li>
              <li>IMPUESTO A LAS TRANSACCIONES</li>
            </ul>
            </div>';
       $pdf->writeHTML($html1, true, false, true, false, '');
       $pdf->SetFont('dejavusans', '', 10, '', true);

  }
  else{


        $suma=$acum_B + $monto_cs;
        $O= $suma*$porcentaje_IVA/100;
        $OF=number_format(floatval($O),   2, ',', '.'); 
         $G=$acum_B+$monto_cs+$O;
        $GF=number_format(floatval($G),   2, ',', '.'); 


         $html.='
            <tr>
              <td width="35">F</td>
                <td  colspan="2" >'.$descripcion_porcentaje_cs.'</td>
                <td  align="right">'.$porcentaje_cs.'%</td>            
                 <td >(E)=</td>
                <td  align="right">'. $monto_cs_f.'</td>
            </tr>
           <tr>
              <td width="35">O</td>
                <td  colspan="2">'.$descripcion_IVA.'</td>
                <td  align="right">'.$porcentaje_IVA.'%</td>            
                 <td >(E+F)=</td>
                <td  align="right">'. $OF.'</td>
            </tr>
             <tr bgcolor="#ccebe8">
                <td width="35"><b>G</b></td>
                <td  colspan="3"><b>TOTAL MANO DE OBRA</b></td>
                <td><b> (E+F+O)=</b></td>
                <td  align="right"><b>'.$GF.'</b></td>
             </tr>
             <tr>
              <td width="35" align="right">C</td>
              <td colspan="5">EQUIPO, MAQUINARIA Y HERRAMIENTA</td>
             </tr>


           ';

           $numero=1;
           $acum_C=0;      

             $i=0;

 
 
foreach ($item_herramienta as $item_herramienta){
         //print_r($item_material->descripcion);
        $ar[$i][0]=$item_herramienta->id_item_insumo;
        $ar[$i][1]=$item_herramienta->id_insumo;
        $ar[$i][2]=$item_herramienta->id_item;
        $ar[$i][3]=$item_herramienta->estado;
        $ar[$i][4]=$item_herramienta->cantidad;
        $ar[$i][5]=$item_herramienta->fecha;
        $ar[$i][6]=$item_herramienta->id_grupo;
        $ar[$i][7]=htmlentities($item_herramienta->nombre_grupo);
        $ar[$i][8]=$item_herramienta->id_subgrupo;
        $ar[$i][9]=htmlentities($item_herramienta->subgrupo);
        $ar[$i][10]=$item_herramienta->id_unidad_medida;
        $ar[$i][11]=$item_herramienta->medida;
        $ar[$i][12]=$item_herramienta->item;
        $ar[$i][13]=$item_herramienta->unidad_item;
        $ar[$i][14]=$item_herramienta->tipo_insumo;
        $ar[$i][15]=$item_herramienta->precio_insumo;
        $ar[$i][16]=htmlentities($item_herramienta->descripcion);
        $ar[$i][17]=$item_herramienta->id_log;

        $i++;
      }
      $cont=0;
      $ban=0;
      $log="";
       $id_insumo_ant="";
  for($j=0; $j<$i; $j++){ 
    $cont=0;
            for($k=$j;$k<$i; $k++){
                if(($ar[$k][1]==$ar[$j][1]) && ($ban==0) ) 
                {//print_r($i."//".$ar[$j][1]."<br>");
                  $id_log=$ar[$k][17]; 
                  $cant= $ar[$k][4];
                  $precio=$ar[$k][15];
                  $desc=$ar[$k][16];
                  $medida=$ar[$k][11];
                  $log=$ar[$k][1];
                  $ban=1;                  
                }else if($ar[$k][1]==$ar[$j][1]) {$cont++;}
                else if($ar[$k][1]!=$ar[$j][1]) {$ban=0; break; }
                               
          } $j=$k-1; //print_r("****".$j);
               
                $parcial=$cant *  $precio;
                $acum_C=$acum_C+$parcial;
               
                $acum_C_f=number_format(floatval($acum_C),   2, ',', '.');  

                $parcial= number_format(floatval($parcial),   2, ',', '.'); 
                $cant=number_format( floatval($cant) ,   4, ',', '.');  
                $precio=number_format(floatval($precio),   2, ',', '.'); 
                   $html.='
                     <tr>
                      <td width="40">'.$numero.'</td>
                      <td width="280">'.$desc.'</td>
                      <td width="60"  align="right">'.$medida.'</td>
                      <td width="60"  align="right">'.$cant.'</td>
                      <td width="110"  align="right">'.$precio.'</td>
                      <td width="110"  align="right">'.$parcial.'</td>
                      </tr>
                ';

                $numero++;
        }
      
        $H=$G*$porcentaje_hm/100;
        $HF=number_format( floatval($H) ,   2, ',', '.'); 

        $I=$acum_C+$H;
        $IF=number_format( floatval($I) ,   2, ',', '.'); 

         //SUBTORAL J
          $J=$acum_A+$G+$I;
          $JF=number_format( floatval($J) ,  2, ',', '.'); 

          $L=$J*$porcentaje_ADM/100;
          $LF=number_format(floatval($L),   2, ',', '.');  

          $L=$J*$porcentaje_ADM/100;
          $LF=number_format(floatval($L),   2, ',', '.');  

          //M UTILIDAD
          $M=($J+$L)*$porcentaje_UTIL/100;
          $MF=number_format(floatval($M),   2, ',', '.'); 


        // N PARCIAL
          $N=$J+$L+$M;
          $NF=number_format(floatval($N),   2, ',', '.');  

           //P IT
          $P=$N*$porcentaje_IT/100;
          $PF=number_format(floatval($P),   2, ',', '.');  

          // Q TOTAL PRECIO UNITARIO
          $Q=$N+$P;
          $QF=number_format(floatval($Q),   2, ',', '.'); 

           // PRECIO ADOPTADO

         $PA= $Q;//round($Q, 2);
         $PA=number_format(floatval($PA),   2, ',', '.'); 
         $PA_R=round($PA, 2);

           $html.='
              <tr>
              <td width="35">H</td>
                <td  colspan="2"  >'.$descripcion_hm.'</td>
                <td  align="right">'.$porcentaje_hm.'%</td>            
                 <td >(G)=</td>
                <td  align="right">'. $HF.'</td>
            </tr>
            <tr bgcolor="#ccebe8">
                <td width="35"><b>I</b></td>
                <td  colspan="3"><b>TOTAL HERRAMIENTAS Y EQUIPO</b></td>
                <td><b> (C+H)=</b></td>
                <td  align="right"><b>'.$IF.'</b></td>
           </tr>

           <!-- //SUBTORAL J -->
            <tr bgcolor="#ccebe8">
                <td width="35"><b>J</b></td>
                <td  colspan="3"><b>SUBTOTAL</b></td>
                <td><b> (D+G+I)=</b></td>
                <td  align="right"><b>'.$JF.'</b></td>
           </tr>

              <!-- //GASTOS  ADMINISTRATIVOS -->


            <tr>
              <td width="35">L</td>
                <td  colspan="2"  >'.$descripcion_ADM.'</td>
                <td  align="right">'. $porcentaje_ADM.'%</td>            
                 <td >(E)=</td>
                <td  align="right">'. $LF.'</td>
            </tr>
          
              <!-- //M UTILIDAD -->

             <tr>
              <td width="35">M</td>
                <td  colspan="2"  >'.$descripcion_UTIL.'</td>
                <td  align="right">'.$porcentaje_UTIL.'%</td>            
                 <td >(J+L)=</td>
                <td  align="right">'. $MF.'</td>
            </tr>

              <!-- //N PARCIAL -->

            
            <tr bgcolor="#ccebe8">
                <td width="35"><b>N</b></td>
                <td  colspan="3"><b>PARCIAL</b></td>
                <td><b> (J+L+M)=</b></td>
                <td  align="right"><b>'.$NF.'</b></td>
           </tr>

              <!-- //P IT -->
           <tr>
              <td width="35">M</td>
                <td  colspan="2" >'.$descripcion_IT.'</td>
                <td  align="right">'.$porcentaje_IT.'%</td>            
                 <td >(N)=</td>
                <td  align="right">'. $PF.'</td>
            </tr>
              
               <!--  // Q TOTAL PRECIO UNITARIO-->
            <tr bgcolor="#ccebe8">
                <td width="35"><b>Q</b></td>
                <td  colspan="3"><b>TOTAL PRECIO UNITARIO</b></td>
                <td><b> ((N+P)=</b></td>
                <td  align="right"><b>'. $QF.'</b></td>
           </tr>

               <!--  // PRECIO ADOPTADO -->
             <tr bgcolor="#ccebe8">
                <td  colspan="5"><b>PRECIO ADOPTADO</b></td>
                <td  align="right"><b>'. $PA.'</b></td>
           </tr>
        ';


          

       

      $lit=convertir($PA);
      $txt='SON: '.$lit.' BOLIVIANOS.';

     $html.=' <tr><td colspan="5">  <b>'.$txt.'</b> </td></tr>'  ;

     $html.=' </tbody> </table> <br/>';
  
 // output the HTML content
 $pdf->writeHTML($html, true, false, true, false, '');

 $pdf->SetFont('dejavusans', '', 10, '', true);

}

// ---------------------------------------------------------

// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/

$pdf->Output('recalculo_analisis_de_precios_unitarios.pdf', 'I');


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
   
  //$num = number_format($num,2, ',', '.');  
  $cents = substr($num,strlen($num)-2,strlen($num)-1); 
  $num = (int)$num; 
  
  $numf = milmillon($num); 
  
  return " ".$numf." CON ".$cents."/100"; 
  } 
  
  echo convertir($numero); 
  
  ?> 
 
 