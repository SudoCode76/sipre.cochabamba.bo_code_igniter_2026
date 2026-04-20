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
         // $this->Cell(180, 8, 'Análisis de Precios Unitarios', 0, 1, 'C', 0, '', 3);

     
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
// echo "<pre>";
// echo "datos item pdf";
// print_r($item_material);
//  echo "material pdf";
// print_r($porcentaje[0]->criterio);
// echo "<pre>";
// echo "mano de obra pdf";
// print_r(count($datos_item));
// echo "<pre>";
//  die();        

for($d=0;$d<count($datos_item) ;$d++){

$id_item =$datos_item[$d][0]->id_item;
$item=strtoupper($datos_item[$d][0]->item); 
$unidad_item=$datos_item[$d][0]->descripcion;


    

//recorremos por los insumos del item

 $n=count($item_material);

$style = array('width' => 0.5, 'color' => array(0, 0, 0), 'cap' => 'butt');

$pdf->ln();

$pdf->SetFont('dejavusans', '', 8, '', true);



$numero=1;


  if(empty($item_material)){
    //$A=0;
    $acum_A=0;
  }

  if(empty($item_mano_obra)){
    //$E=0;
    $acum_B=0;
  }

  if(empty($item_herramienta)){
  $acum_C=0;
  }

 $html = '';
 $html.='
 <style>
  .seccion{
    background-color: #0D9C8A;
     font-size:13px;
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
    font-size:12px;
  }
 </style>
 <!-- -----------tabla cabecera ------- -->

 <table>
  <nobr>
 <h1 align="center" >Análisis de Precios Unitarios</h1>
 <tr class="head">

  <th width="35" height="40">ITEM:</th>
  <th colspan="3"> '.htmlentities($item).'</th>
  
  <th align="right">UNIDAD:</th>
  <th > '.$unidad_item.' </th>
 </tr>
 </table>

  <!-- -----------fin tabla cabecera ------- -->


 <table cellpadding="6px">
 <thead >    
     <tr bgcolor="#55827e"> 
        <th width="40"><font size="10px" color="#ffffff">Nº P</font></th>
        <th width="280"><font size="10px" color="#ffffff">Insumo/Parametro</font></th>
        <th width="60"><font size="10px" color="#ffffff">Unid.</font></th>
        <th width="60"><font size="10px" color="#ffffff">Cant.</font></th>
        <th width="110"><font size="10px" color="#ffffff">Unit.(Bs)</font></th>
        <th width="110"><font size="10px" color="#ffffff">Parcial(Bs)</font></th>
     </tr>
</thead>

<tbody>
  <tr> 
    <td colspan="6"></td>
  </tr>
   <tr bgcolor="#ccebe8">
   <th width="35"><b>A</b></th>
   <th colspan="5" width="98%"><b><font size="10px" color="#000">MATERIALES</font></b></th>
    </tr>';
   
 

  $acum_A=0;
   $A=0;
   $B=0;
    // for ($imo=0; $imo<count($item_mano_obra); $imo++){
     // echo "<pre>";
     //  print_r(count($item_material[$d]));
     //  echo "</pre>";
     //  die();

    for($mate=0 ; $mate<count($item_material[$d]); $mate++){
     if(!empty($item_material[$d])){
     $item_mate= $item_material[$d][$mate]->id_item;

     // echo "<pre>";
     //  print_r($item_mate);
     //  echo "</pre>";
     if( $item_mate==$id_item){

   

      $parcial=$item_material[$d][$mate]->cantidad * $item_material[$d][$mate]->precio_insumo;
     
      $acum_A+=(double)$parcial;
     
      $parcial= number_format(floatval($parcial), 2, ',', '.');  
      $cant=number_format(floatval($item_material[$d][$mate]->cantidad) , 4, ',', '.');  
      $precio=number_format(floatval($item_material[$d][$mate]->precio_insumo), 2, ',', '.');  

      $html.='
      <tr>
        <td width="40">'.$numero.'</td>
        <td width="280">'.htmlentities($item_material[$d][$mate]->descripcion).'</td>
        <td width="60">'.$item_material[$d][$mate]->medida.'</td>
        <td width="60" align="right">'.$cant.'</td>
        <td width="110" align="right">'.$precio.'</td>
        <td width="110" align="right">'.$parcial.'</td>
      </tr>';


      $A=number_format(floatval($acum_A) , 2, ',', '.');  
      $numero++;
    }
  }
  else{
    $acum_A=0;
  }

} //end for material
      $html.=' 
      <tr bgcolor="#ccebe8">
      <td width="35"><b>D</b></td>
        <td  colspan="3"><b>TOTAL MATERIALES</b></td>
        <td><b> (A)=</b></td>
        <td align="right"><b>'.$A.'</b></td>
      </tr>
      <tr>
      <td width="35" align="right">B</td>
      <td colspan="5">MANO DE OBRA</td>
       <nobr>
      </tr>
      ';
 
   $numero=1;
   $acum_B=0;
  

   // foreach ($item_mano_obra as $item_mano_obra){
   for($mo=0 ; $mo<count($item_mano_obra[$d]); $mo++){
  if(!empty($item_mano_obra[$d])){
     $item_mo= $item_mano_obra[$d][$mo]->id_item;

     // echo "<pre>";
     //  print_r($item_mate);
     //  echo "</pre>";
     if( $item_mo==$id_item){

   
  $parcial=$item_mano_obra[$d][$mo]->cantidad * $item_mano_obra[$d][$mo]->precio_insumo;
  $acum_B+=(double)$parcial;
  $parcial= number_format(floatval($parcial), 2, ',', '.');  
  $cant=number_format(floatval($item_mano_obra[$d][$mo]->cantidad) , 4, ',', '.');  
  $precio=number_format(floatval($item_mano_obra[$d][$mo]->precio_insumo), 2, ',', '.');  

    $html.='
        <tr>
        <td width="40">'.$numero.'</td>
        <td width="280">'.htmlentities($item_mano_obra[$d][$mo]->descripcion).'</td>
        <td width="60">'.$item_mano_obra[$d][$mo]->medida.'</td>
       <td width="60" align="right">'.$cant.'</td>
        <td width="110" align="right">'.$precio.'</td>
        <td width="110" align="right">'.$parcial.'</td>
        </tr>
     ';

 

  //$acum_B=floatval($acum_B)+floatval($parcial);
 $B=number_format(floatval($acum_B), 2, ',', '.');  
  $numero++;
  }
}
else{
  $acum_B=0;
}
} //end for

   $html.='
    <tr bgcolor="#ccebe8">
        <td width="35"><b>E</b></td>
        <td colspan="3"><b>SUBTOTAL MANO DE OBRA</b></td>
        <td><b> (B)=</b></td>
        <td align="right"><b>'.$B.'</b></td>
    </tr>

   ';

   
   
    
   $numero=1;
   $acum_C=0;
   $monto_cs=0;
   $O=0;

   
  // foreach ($porcentaje as $porcentaje){
  for($p=0; $p<count($porcentaje);$p++)
{
      $descripcion_porcentaje= strtoupper($porcentaje[$p]->criterio);
    
    if (preg_match("/CARGAS SOCIALES/i", $descripcion_porcentaje)) 
      {
          $descripcion_porcentaje_cs=($descripcion_porcentaje);
          $porcentaje_cs=($porcentaje[$p]->porcentaje);
          $monto_cs= ($acum_B* $porcentaje_cs)/100;   
          $monto_csF=number_format(floatval($monto_cs), 2, ',', '.');  
      }

    if(preg_match("/IMPUESTO AL VALOR AGREGADO/i", $descripcion_porcentaje)) 
    {
      $porcentaje_IVA=($porcentaje[$p]->porcentaje);
      $descripcion_IVA=($descripcion_porcentaje);
    }

    if(preg_match("/HERRAMIENTAS MENORES/i", $descripcion_porcentaje)) {
      $porcentaje_hm=($porcentaje[$p]->porcentaje);
      $descripcion_hm=($descripcion_porcentaje);
    }
     if(preg_match("/GASTOS GRALES Y ADMINISTRATIVOS/i", $descripcion_porcentaje)) {
      $porcentaje_ADM=($porcentaje[$p]->porcentaje);
      $descripcion_ADM=($descripcion_porcentaje);
    }

    if(preg_match("/UTILIDAD/i", $descripcion_porcentaje)) {
      $porcentaje_UTIL=($porcentaje[$p]->porcentaje);
      $descripcion_UTIL=($descripcion_porcentaje);
    }

    if(preg_match("/IMPUESTO A LAS TRANSACCIONES/i", $descripcion_porcentaje)) {
      $porcentaje_IT=($porcentaje[$p]->porcentaje);
      $descripcion_IT=($descripcion_porcentaje);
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
        //$format = number_format(floatval(0), 2);
            //$O=number_format ($O , 2 );
       $OF=number_format(floatval($O), 2, ',', '.');  
       $G=$acum_B+$monto_cs+$O;
       $GF=number_format(floatval($G), 2, ',', '.');  

           $html.='
            <tr>
              <td width="35">F</td>
                <td  colspan="2" >'.$descripcion_porcentaje_cs.'</td>
                <td align="right">'.$porcentaje_cs.'%</td>            
                 <td >(E)=</td>
                <td align="right">'. $monto_csF.'</td>
            </tr>
           <tr>
              <td width="35">O</td>
                <td  colspan="2">'.$descripcion_IVA.'</td>
                <td align="right">'.$porcentaje_IVA.'%</td>            
                 <td >(E+F)=</td>
                <td align="right">'. $OF.'</td>
            </tr>
             
            <tr bgcolor="#ccebe8">
                <td width="35"><b>G</b></td>
                <td  colspan="3"><b>TOTAL MANO DE OBRA</b></td>
                <td><b> (E+F+O)=</b></td>
                <td align="right"><b>'.$GF.'</b></td>
             </tr>
             <tr>
              <td width="35" align="right">C</td>
              <td colspan="5">EQUIPO, MAQUINARIA Y HERRAMIENTA</td>
             </tr>
           ';

     
           $numero=1;
           $acum_C=0;   
           // echo "<pre> indice datos_item";
           //  print_r($d);
           // echo "------------------";
           // print_r($item_herramienta);
           // echo "------------------";
          
           // echo "------------------";
           // print_r(count($item_herramienta[$d]));
           // echo "</pre>"; 
         

           // foreach ($item_herramienta as $item_herramienta){
            for($mq=0 ; $mq<count($item_herramienta[$d]); $mq++){

              if(!empty($item_herramienta[$d])){
               $item_mq= $item_herramienta[$d][$mq]->id_item;

                 if( $item_mq==$id_item){

               $parcial=$item_herramienta[$d][$mq]->cantidad * $item_herramienta[$d][$mq]->precio_insumo;
               $acum_C+=(double)$parcial;
                $parcial= number_format(floatval($parcial), 2, ',', '.');  
                $cant=number_format(floatval($item_herramienta[$d][$mq]->cantidad) , 4, ',', '.');  
                $precio=number_format(floatval($item_herramienta[$d][$mq]->precio_insumo), 2, ',', '.');   

                $html.='
                     <tr>
                      <td width="40">'.$numero.'</td>
                      <td width="280">'.htmlentities($item_herramienta[$d][$mq]->descripcion).'</td>
                      <td width="60">'.$item_herramienta[$d][$mq]->medida.'</td>
                      <td width="60" align="right">'.$cant.'</td>
                      <td width="110" align="right">'.$precio.'</td>
                      <td width="110" align="right">'.$parcial.'</td>
                      </tr>
                ';

             

                $C=number_format(floatval($acum_C), 2, ',', '.');  
                $numero++;
               }
              } // end empty
              else{
                 $acum_C=0;
              }
        } // end for maquinaria
       // die(); 
         $H=$G*$porcentaje_hm/100;
         $HF=number_format(floatval($H), 2, ',', '.');  

         $I=$acum_C+$H;
         $IF=number_format(floatval($I), 2, ',', '.');  

         $J=$acum_A+$G+$I;
         $JF=number_format(floatval($J), 2, ',', '.');  
         
         $L=$J*$porcentaje_ADM/100;
         $L_F=number_format(floatval($L),2, ',', '.');  

        //M UTILIDAD
         $M=($J+$L)*$porcentaje_UTIL/100;
         $M_F=number_format(floatval($M),2, ',', '.');  

        // N PARCIAL
         $N=floatval($J)+floatval($L)+floatval($M);
          $N_F=number_format(floatval($N), 2, ',', '.');  

           // IT
        $P=($N)*($porcentaje_IT)/100;
        $P_F=number_format(floatval($P), 2, ',', '.');  

         // Q TOTAL PRECIO UNITARIO
          $Q=floatval($N)+floatval($P);
          $Q_F=number_format(floatval($Q), 2, ',', '.');  

         // PRECIO ADOPTADO
         $PA= $Q;//round($Q, 2);
         $PA=number_format(floatval($PA), 2, ',', '.');  
         $PA_R=round($PA, 2);

         $html.='
              <tr>
              <td width="35">H</td>
                <td  colspan="2">'.$descripcion_hm.'</td>
                <td align="right">'.$porcentaje_hm.'%</td>            
                 <td >(G)=</td>
                <td align="right">'. $HF.'</td>
            </tr>
            <tr bgcolor="#ccebe8">
                <td width="35"><b>I</b></td>
                <td  colspan="3"><b>TOTAL HERRAMIENTAS Y EQUIPO</b></td>
                <td><b> (C+H)=</b></td>
                <td align="right"><b>'.$IF.'</b></td>
           </tr>

           <!-- //SUBTORAL J -->
            <tr bgcolor="#ccebe8">
                <td width="35"><b>J</b></td>
                <td  colspan="3"><b>SUBTOTAL</b></td>
                <td><b> (D+G+I)=</b></td>
                <td align="right"><b>'.$JF.'</b></td>
           </tr>

              <!-- //GASTOS  ADMINISTRATIVOS -->


            <tr>
              <td width="35">L</td>
                <td  colspan="2">'.$descripcion_ADM.'</td>
                <td align="right">'. $porcentaje_ADM.'%</td>            
                 <td >(E)=</td>
                <td align="right">'. $L_F.'</td>
            </tr>
          
              <!-- //M UTILIDAD -->

             <tr>
              <td width="35">M</td>
                <td  colspan="2">'.$descripcion_UTIL.'</td>
                <td align="right">'.$porcentaje_UTIL.'%</td>            
                 <td >(J+L)=</td>
                <td align="right">'. $M_F.'</td>
            </tr>

              <!-- //N PARCIAL -->

            
            <tr bgcolor="#ccebe8">
                <td width="35"><b>N</b></td>
                <td  colspan="3"><b>PARCIAL</b></td>
                <td><b> (J+L+M)=</b></td>
                <td align="right"><b>'.$N_F.'</b></td>
           </tr>

              <!-- //P IT -->
           <tr>
              <td width="35">M</td>
                <td  colspan="2">'.$descripcion_IT.'</td>
                <td align="right">'.$porcentaje_IT.'%</td>            
                 <td >(N)=</td>
                <td align="right">'. $P_F.'</td>
            </tr>
              
               <!--  // Q TOTAL PRECIO UNITARIO-->
            <tr bgcolor="#ccebe8">
                <td width="35"><b>Q</b></td>
                <td  colspan="3"><b>TOTAL PRECIO UNITARIO</b></td>
                <td><b> ((N+P)=</b></td>
                <td align="right"><b>'. $Q_F.'</b></td>
           </tr>

               <!--  // PRECIO ADOPTADO -->
             <tr bgcolor="#ccebe8">
                <td  colspan="5"><b>PRECIO ADOPTADO</b></td>
                <td align="right"><b>'. $PA.'</b></td>
           </tr>';
          
      
        $html.=' </tbody> </table> <br>';
       $lit=convertir($PA);
       $txt='SON: BOLIVIANOS  '.$lit.' ';

          $html.=" <div style='display: float; width:100%'>  <b>".$txt."</b> </div>
           <br pagebreak='true' />"  ;


   

     }
     $pdf->writeHTML($html, true, false, true, false, '');
     $pdf->AddPage();

      $pdf->SetFont('dejavusans', '', 10, '', true);



 }//for
    // output the HTML content
     

    
// ---------------------------------------------------------
 
 

/** fin html**** */
// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/
  // ob_end_clean();
  // header('Content-type: application/pdf');
$pdf->Output('analisis_de_precios_unitarios_print.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
?>
<?php
      //$ns_item=$item_material[$im];

      // echo "<pre>";
      // print_r($item_material[$im]);
      // echo "</pre>";
      // die();  
    
    

     
 
//    $numero=1;
//    $acum_B=0;
  

//    for ($imo=0; $imo<count($item_mano_obra); $imo++){
//   $parcial=$item_mano_obra[$d][$imo]->cantidad * $item_mano_obra[$d][$imo]->precio_insumo;
//   $acum_B+=(double)$parcial;
//   $parcial= number_format(floatval($parcial), 2, '.', ','); 
//   $cant=number_format(floatval($item_mano_obra[$d][$imo]->cantidad) , 4, '.', ','); 
//   $precio=number_format(floatval($item_mano_obra[$d][$imo]->precio_insumo), 3, '.', ','); 

//     $html.='
//         <tr>
//         <td width="40">'.$numero.'</td>
//         <td width="280">'.$item_mano_obra[$d][$imo]->descripcion.'</td>
//         <td width="60">'.$item_mano_obra[$d][$imo]->medida.'</td>
//         <td width="60">'.$cant.'</td>
//         <td width="110">'.$precio.'</td>
//         <td width="110">'.$parcial.'</td>
//         </tr>
//      ';

  
//  $B=number_format(floatval($acum_B), 4, '.', ','); 
//   $numero++;
// }

//    $html.='
//     <tr bgcolor="#ccebe8">
//         <td width="35"><b>E</b></td>
//         <td colspan="3"><b>SUBTOTAL MANO DE OBRA</b></td>
//         <td><b> (B)=</b></td>
//         <td><b>'.$B.'</b></td>
//     </tr>

//    ';

   
    
//    $numero=1;
//    $acum_C=0;
//    $monto_cs=0;
//    $O=0;

   
//   foreach ($porcentaje as $porcentaje){

//       $descripcion_porcentaje= strtoupper($porcentaje->criterio);
    
//     if (preg_match("/CARGAS SOCIALES/i", $descripcion_porcentaje)) 
//       {
//           $descripcion_porcentaje_cs=($descripcion_porcentaje);
//           $porcentaje_cs=($porcentaje->porcentaje);
//           $monto_cs= ($acum_B* $porcentaje_cs)/100;   
//           $monto_csF=number_format(floatval($monto_cs), 2, '.', ','); 
//       }

//     if(preg_match("/IMPUESTO AL VALOR AGREGADO/i", $descripcion_porcentaje)) 
//     {
//       $porcentaje_IVA=($porcentaje->porcentaje);
//       $descripcion_IVA=($descripcion_porcentaje);
//     }

//     if(preg_match("/HERRAMIENTAS MENORES/i", $descripcion_porcentaje)) {
//       $porcentaje_hm=($porcentaje->porcentaje);
//       $descripcion_hm=($descripcion_porcentaje);
//     }
//      if(preg_match("/GASTOS GRALES Y ADMINISTRATIVOS/i", $descripcion_porcentaje)) {
//       $porcentaje_ADM=($porcentaje->porcentaje);
//       $descripcion_ADM=($descripcion_porcentaje);
//     }

//     if(preg_match("/UTILIDAD/i", $descripcion_porcentaje)) {
//       $porcentaje_UTIL=($porcentaje->porcentaje);
//       $descripcion_UTIL=($descripcion_porcentaje);
//     }

//     if(preg_match("/IMPUESTO A LAS TRANSACCIONES/i", $descripcion_porcentaje)) {
//       $porcentaje_IT=($porcentaje->porcentaje);
//       $descripcion_IT=($descripcion_porcentaje);
//     }

// }
//     if(( !isset($descripcion_porcentaje_cs))||(!isset($porcentaje_IVA))||( !isset($porcentaje_hm))||( !isset($porcentaje_ADM))||(!isset($porcentaje_UTIL))||( !isset($porcentaje_IT)))
//     {
//          $html1='';
//          $html1.='
//               <div><h1>La configuracion de parametros de calculo esta incompleta o algun parametro escencial esta inactivo, revise su configuracion.</h1>
//               <h4> Verifique la existencia y estado de los siguientes parametros en su configuracion:</h4>
//               <ul>
//                 <li>CARGAS SOCIALES</li>
//                 <li>IMPUESTO AL VALOR AGREGADO</li>
//                 <li>HERRAMIENTAS MENORES</li>
//                 <li>GASTOS GRALES Y ADMINISTRATIVOS</li>
//                 <li>UTILIDAD</li>
//                 <li>IMPUESTO A LAS TRANSACCIONES</li>
//               </ul>
//               </div>';
//          $pdf->writeHTML($html1, true, false, true, false, '');
//          $pdf->SetFont('dejavusans', '', 10, '', true);

//     }
//     else{
 
//         $suma=$acum_B + $monto_cs;
//         $O= $suma*$porcentaje_IVA/100;
//         //$format = number_format(floatval(0), 2);
//             //$O=number_format ($O , 2 );
//        $OF=number_format(floatval($O), 2, '.', ','); 
//        $G=$acum_B+$monto_cs+$O;
//        $GF=number_format(floatval($G), 4, '.', ','); 

//            $html.='
//             <tr>
//               <td width="35">F</td>
//                 <td  colspan="2">'.$descripcion_porcentaje_cs.'</td>
//                 <td>'.$porcentaje_cs.'%</td>            
//                  <td >(E)=</td>
//                 <td>'. $monto_csF.'</td>
//             </tr>
//            <tr>
//               <td width="35">O</td>
//                 <td  colspan="2">'.$descripcion_IVA.'</td>
//                 <td>'.$porcentaje_IVA.'%</td>            
//                  <td >(E+F)=</td>
//                 <td>'. $OF.'</td>
//             </tr>
             
//             <tr class="subseccion">
//                 <td width="35"><b>G</b></td>
//                 <td  colspan="3"><b>TOTAL MANO DE OBRA</b></td>
//                 <td><b> (E+F+O)=</b></td>
//                 <td><b>'.$GF.'</b></td>
//              </tr>
//              <tr>
//               <td width="35" align="right">C</td>
//               <td colspan="5">EQUIPO, MAQUINARIA Y HERRAMIENTA</td>
//              </tr>
//            ';

     
//            $numero=1;
//            $acum_C=0;     

//            for ($imh=0; $imh<count($item_herramienta);  $imh){
//                $parcial=$item_herramienta[$d][$imh]->cantidad * $item_herramienta[$d][$imh]->precio_insumo;
//                $acum_C+=(double)$parcial;
//                 $parcial= number_format(floatval($parcial), 2, '.', ','); 
//                 $cant=number_format(floatval($item_herramienta[$d][$imh]->cantidad) , 4, '.', ','); 
//                 $precio=number_format(floatval($item_herramienta[$d][$imh]->precio_insumo), 3, '.', ','); 

//                 $html.='
//                      <tr>
//                       <td width="40">'.$numero.'</td>
//                       <td width="280">'.$item_herramienta[$d][$imh]->descripcion.'</td>
//                       <td width="60">'.$item_herramienta[$d][$imh]->medida.'</td>
//                       <td width="60">'.$cant.'</td>
//                       <td width="110">'.$precio.'</td>
//                       <td width="110">'.$parcial.'</td>
//                       </tr>
//                 ';

              

//                 $C=number_format(floatval($acum_C), 4, '.', ','); 
//                 $numero++;
//         }
      
//          $H=$G*$porcentaje_hm/100;
//          $HF=number_format(floatval($H), 4, '.', ','); 

//          $I=$acum_C+$H;
//          $IF=number_format(floatval($I), 4, '.', ','); 

//          $J=$acum_A+$G+$I;
//          $JF=number_format(floatval($J), 4, '.', ','); 
         
//          $L=$J*$porcentaje_ADM/100;
//          $L_F=number_format(floatval($L), 4, '.', ','); 

//         //M UTILIDAD
//          $M=($J+$L)*$porcentaje_UTIL/100;
//          $M_F=number_format(floatval($M), 4, '.', ','); 

//         // N PARCIAL
//          $N=floatval($J)+floatval($L)+floatval($M);
//           $N_F=number_format(floatval($N), 2, '.', ','); 

//            // IT
//         $P=($N)*($porcentaje_IT)/100;
//         $P_F=number_format(floatval($P), 4, '.', ','); 

//          // Q TOTAL PRECIO UNITARIO
//           $Q=floatval($N)+floatval($P);
//           $Q_F=number_format(floatval($Q), 4, '.', ','); 

//          // PRECIO ADOPTADO
//          $PA= $Q;//round($Q, 2);
//          $PA=number_format(floatval($PA), 2, '.', ',');
//          $PA_R=round($PA, 2);

//          $html.='
//               <tr>
//               <td width="35">H</td>
//                 <td  colspan="2">'.$descripcion_hm.'</td>
//                 <td>'.$porcentaje_hm.'%</td>            
//                  <td >(G)=</td>
//                 <td>'. $HF.'</td>
//             </tr>
//             <tr class="subseccion">
//                 <td width="35"><b>I</b></td>
//                 <td  colspan="3"><b>TOTAL HERRAMIENTAS Y EQUIPO</b></td>
//                 <td><b> (C+H)=</b></td>
//                 <td><b>'.$IF.'</b></td>
//            </tr>

//            <!-- //SUBTORAL J -->
//             <tr class="subseccion">
//                 <td width="35"><b>J</b></td>
//                 <td  colspan="3"><b>SUBTOTAL</b></td>
//                 <td><b> (D+G+I)=</b></td>
//                 <td><b>'.$JF.'</b></td>
//            </tr>

//               <!-- //GASTOS  ADMINISTRATIVOS -->


//             <tr>
//               <td width="35">L</td>
//                 <td  colspan="2">'.$descripcion_ADM.'</td>
//                 <td>'. $porcentaje_ADM.'%</td>            
//                  <td >(E)=</td>
//                 <td>'. $L_F.'</td>
//             </tr>
          
//               <!-- //M UTILIDAD -->

//              <tr>
//               <td width="35">M</td>
//                 <td  colspan="2">'.$descripcion_UTIL.'</td>
//                 <td>'.$porcentaje_UTIL.'%</td>            
//                  <td >(J+L)=</td>
//                 <td>'. $M_F.'</td>
//             </tr>

//               <!-- //N PARCIAL -->

            
//             <tr class="subseccion">
//                 <td width="35"><b>N</b></td>
//                 <td  colspan="3"><b>PARCIAL</b></td>
//                 <td><b> (J+L+M)=</b></td>
//                 <td><b>'.$N_F.'</b></td>
//            </tr>

//               <!-- //P IT -->
//            <tr>
//               <td width="35">M</td>
//                 <td  colspan="2">'.$descripcion_IT.'</td>
//                 <td>'.$porcentaje_IT.'%</td>            
//                  <td >(N)=</td>
//                 <td>'. $P_F.'</td>
//             </tr>
              
//                <!--  // Q TOTAL PRECIO UNITARIO-->
//             <tr class="subseccion">
//                 <td width="35"><b>Q</b></td>
//                 <td  colspan="3"><b>TOTAL PRECIO UNITARIO</b></td>
//                 <td><b> ((N+P)=</b></td>
//                 <td><b>'. $Q_F.'</b></td>
//            </tr>

//                <!--  // PRECIO ADOPTADO -->
//              <tr class="subseccion">
//                 <td  colspan="5"><b>PRECIO ADOPTADO</b></td>
//                 <td><b>'. $PA.'</b></td>
//            </tr>';
          
      
//         $html.=' </tbody> </table> <br>';
//        $lit=convertir($PA);
//            $txt='SON: '.$lit.' BOLIVIANOS.';

//           $html.=" <div style='display: float; width:100%'>  <b>".$txt."</b> </div>"  ;


//       // output the HTML content
//       $pdf->writeHTML($html, true, false, true, false, '');

//       $pdf->SetFont('dejavusans', '', 10, '', true);

//    // }

//   }
   // output the HTML content
    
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

  function redondear_dos_decimal($valor) {
    $float_redondeado=round($valor * 100) / 100;
    return $float_redondeado;
 }



  
?> 