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

$pdf->ln();

$pdf->SetFont('dejavusans', '', 8, '', true);

$html = '';

$numero=1;

  $pdf->setXY(14,35);
  $pdf->SetFont('helvetica', 'B', 9, '', true);
  $pdf->SetTextColor(0, 0, 0);
  $pdf->Cell(12, 8, 'Item:', 0, 0, 'L', 0, '', 3);
  $pdf->Cell(150, 8, $item, 0, 0, 'L', 0, '', 3);
  $pdf->setXY(150,35);
  $pdf->Cell(25, 8, 'Unidad:', 0, 0, 'C', 0, '', 3);
  $pdf->Cell(35, 8, $unidad_item, 0, 0, 'L', 0, '', 3);
  
  /*$pdf->setXY(14,40);
  $pdf->Cell(25, 8, 'Proyecto:', 0, 0, 'L', 0, '', 3);
  $pdf->Cell(150, 8, 'proyectoX', 0, 0, 'L', 0, '', 3);
*/


  // $pdf->setXY(14,50);
  // $pdf->SetFont('helvetica', 'B', 8, '', true);
  // $pdf->SetFillColor(40, 137, 134);
  // $pdf->SetTextColor(255, 255, 255);
 
 $html.='
 <table>
 <tr> 
    <th>Nº P</th>
    <th>Insumo/Parametro</th>
    <th>Unid.</th>
    <th>Cant.</th>
    <th>Unit.(Bs)</th>
    <th>Parcial(Bs)</th>
 </tr>
  $pdf->Cell(10, 8, 'Nº P.', 0, 0, 'C', 1, '', 3);
  //$pdf->SetTextColor(0, 0, 0);
  $pdf->SetFont('helvetica', 'B', 8, '', true);
  $pdf->SetFillColor(40, 137, 134);
  $pdf->SetTextColor(255, 255, 255);
  $pdf->Cell(60, 8, 'Insumo/Parametro', 0, 0, 'C', 1, '', 3);
  $pdf->SetTextColor(0, 0, 0);
  $pdf->SetFont('helvetica', 'B', 8, '', true);
  $pdf->SetFillColor(40, 137, 134);
  $pdf->SetTextColor(255, 255, 255);
  $pdf->Cell(20, 8, 'Unid.', 0, 0, 'L', 1, '', 3);
  $pdf->SetTextColor(0, 0, 0);
  $pdf->SetFont('helvetica', 'B', 8, '', true);
  $pdf->SetFillColor(40, 137, 134);
  $pdf->SetTextColor(255, 255, 255);
  $pdf->Cell(30, 8, 'Cant.', 0, 0, 'R', 1, '', 3);
  $pdf->SetTextColor(0, 0, 0);
  $pdf->SetFont('helvetica', 'B', 8, '', true);
  $pdf->SetFillColor(40, 137, 134);
  $pdf->SetTextColor(255, 255, 255);
  $pdf->Cell(30, 8, 'Unit.(Bs)', 0, 0, 'R', 1, '', 3);
  $pdf->SetTextColor(0, 0, 0);
  $pdf->SetFont('helvetica', 'B', 8, '', true);
  $pdf->SetFillColor(40, 137, 134);
  $pdf->SetTextColor(255, 255, 255);
  $pdf->Cell(30, 8, 'Parcial(Bs)', 0, 0, 'R', 1, '', 3);
  

  $pdf->setY(60);
  $pdf->SetTextColor(0, 0, 0);
   $pdf->SetFillColor(213, 240, 239);
   $pdf->Cell(10, 8, 'A', 0, 0, 'L', 1, '', 3);
   $pdf->Cell(170, 8, 'MATERIALES', 0, 0, 'L', 1, '', 3);
   $pdf->setY(65);
   $acum_A=0.0;
   $A=0;
   $B=0;
   if(empty($item_material)){

    }
else{

    foreach ($item_material as $item_material){
      $parcial=$item_material->cantidad * $item_material->precio_insumo;
     
      $acum_A+=(double)$parcial;
     
      $parcial= number_format(floatval($parcial), 2, ',', '.'); 
      $cant=number_format(floatval($item_material->cantidad) , 4, '.', ','); 
      $precio=number_format(floatval($item_material->precio_insumo), 3, '.', ','); 


      $pdf->writeHTML($html, true, true, true, true, '');
      $pdf->SetTextColor(74, 76, 76);
      $pdf->Cell(10, 8, $numero, 0, 0, 'L', 0, '', 3);

      $pdf->Cell(60, 8,  $item_material->descripcion, 0, 0, 'L', 0, '', 3);

      $pdf->Cell(20, 8, $item_material->medida, 0, 0, 'L', 0, '', 3);

      $pdf->Cell(30, 8,$cant , 0, 0, 'R', 0, '', 3);

      $pdf->Cell(30, 8,$precio , 0, 0, 'R', 0, '', 3);

      $pdf->Cell(30, 8, $parcial, 0, 0, 'R', 0, '', 3);

      
      $A=number_format(floatval($acum_A) , 4, '.', ','); 
      $numero++;
    }
}
  $pdf->ln();
  $pdf->SetTextColor(0, 0, 0);
   $pdf->SetFillColor(213, 240, 239);
   $pdf->Cell(10, 8, 'D', 0, 0, 'C', 1, '', 3);
   $pdf->Cell(110, 8, 'TOTAL MATERIALES', 0, 0, 'L', 1, '', 3);
   $pdf->SetFillColor(213, 240, 239);
   $pdf->Cell(30, 8, '(A)=', 0, 0, 'R', 1, '', 3);
   $pdf->SetFillColor(213, 240, 239);
   $pdf->Cell(30, 8, $A, 0, 0, 'R', 1, '', 3);
    
   $pdf->ln();
   $pdf->SetFillColor(255, 255, 255);
   $pdf->Cell(10, 8, 'B', 0, 0, 'R', 1, '', 3);
   $pdf->Cell(70, 8, 'MANO DE OBRA', 0, 0, 'L', 1, '', 3);
   $numero=1;
   $acum_B=0;
  
 if(empty($item_mano_obra)){

    }
else{
   foreach ($item_mano_obra as $item_mano_obra){
  $parcial=$item_mano_obra->cantidad * $item_mano_obra->precio_insumo;
  $acum_B+=(double)$parcial;
  $parcial= number_format(floatval($parcial), 2, '.', ','); 
  $cant=number_format(floatval($item_mano_obra->cantidad) , 4, '.', ','); 
  $precio=number_format(floatval($item_mano_obra->precio_insumo), 3, '.', ','); 


  $pdf->writeHTML($html, true, true, true, true, '');
  $pdf->SetTextColor(74, 76, 76);
  $pdf->Cell(10, 8, $numero, 0, 0, 'L', 0, '', 3);

  $pdf->Cell(60, 8,  $item_mano_obra->descripcion, 0, 0, 'L', 0, '', 3);

  $pdf->Cell(20, 8, $item_mano_obra->medida, 0, 0, 'L', 0, '', 3);

  $pdf->Cell(30, 8,$cant , 0, 0, 'R', 0, '', 3);

  $pdf->Cell(30, 8,$precio , 0, 0, 'R', 0, '', 3);

  $pdf->Cell(30, 8, $parcial, 0, 0, 'R', 0, '', 3);

  //$acum_B=floatval($acum_B)+floatval($parcial);
 $B=number_format(floatval($acum_B), 4, '.', ','); 
  $numero++;
}

   $pdf->ln();
   $pdf->SetFillColor(213, 240, 239);
   $pdf->SetTextColor(0, 0, 0);
   $pdf->Cell(10, 8, 'E', 0, 0, 'C', 1, '', 3);
   $pdf->Cell(110, 8, 'SUBTOTAL MANO DE OBRA', 0, 0, 'L', 1, '', 3);
   $pdf->SetFillColor(213, 240, 239);
   $pdf->Cell(30, 8, '(B)=', 0, 0, 'R', 1, '', 3);
   $pdf->SetFillColor(213, 240, 239);
   $pdf->Cell(30, 8, $B, 0, 0, 'R', 1, '', 3);
   }
    
   $numero=1;
   $acum_C=0;
   $monto_cs=0;
   $O=0;

  foreach ($porcentaje as $porcentaje){

      $descripcion_porcentaje= strtoupper($porcentaje->criterio);
    
    if (preg_match("/CARGAS SOCIALES/i", $descripcion_porcentaje)) 
      {
          $descripcion_porcentaje_cs=($descripcion_porcentaje);
          $porcentaje_cs=($porcentaje->porcentaje);
          $monto_cs= ($acum_B* $porcentaje_cs)/100;   
          $monto_csF=number_format(floatval($monto_cs), 2, '.', ','); 
      }

    if(preg_match("/IMPUESTO AL VALOR AGREGADO/i", $descripcion_porcentaje)) 
    {
      $porcentaje_IVA=($porcentaje->porcentaje);
      $descripcion_IVA=($descripcion_porcentaje);
    }

    if(preg_match("/HERRAMIENTAS MENORES/i", $descripcion_porcentaje)) {
      $porcentaje_hm=($porcentaje->porcentaje);
      $descripcion_hm=($descripcion_porcentaje);
    }
     if(preg_match("/GASTOS GRALES Y ADMINISTRATIVOS/i", $descripcion_porcentaje)) {
      $porcentaje_ADM=($porcentaje->porcentaje);
      $descripcion_ADM=($descripcion_porcentaje);
    }

    if(preg_match("/UTILIDAD/i", $descripcion_porcentaje)) {
      $porcentaje_UTIL=($porcentaje->porcentaje);
      $descripcion_UTIL=($descripcion_porcentaje);
    }

    if(preg_match("/IMPUESTO A LAS TRANSACCIONES/i", $descripcion_porcentaje)) {
      $porcentaje_IT=($porcentaje->porcentaje);
      $descripcion_IT=($descripcion_porcentaje);
    }

}
    if(( !isset($descripcion_porcentaje_cs))||(!isset($porcentaje_IVA))||( !isset($porcentaje_hm))||( !isset($porcentaje_ADM))||(!isset($porcentaje_UTIL))||( !isset($porcentaje_IT))){

  $pdf->setXY(14,50);
  $pdf->SetFont('helvetica', 'B', 9, '', true);
  $pdf->SetFillColor(255, 0, 0);
  $pdf->SetTextColor(255, 255, 255);
 
  $pdf->Cell(0, 8, 'La configuracion de parametros de calculo esta incompleta o algun parametro escencial esta inactivo, revise su configuracion.', 0, 0, 'C', 1, '', 3);

    }
    else{
 
        $suma=$acum_B + $monto_cs;
        $O= $suma*$porcentaje_IVA/100;
        //$format = number_format(floatval(0), 2);
            //$O=number_format ($O , 2 );
       $OF=number_format(floatval($O), 2, '.', ','); 
        $pdf->writeHTML($html, true, true, true, true, '');
        $pdf->ln();
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(74, 76, 76);
        $pdf->Cell(10, 8, 'F', 0, 0, 'C', 0, '', 3);
        $pdf->Cell(80, 8, $descripcion_porcentaje_cs, 0, 0, 'L', 0, '', 3);
        $pdf->Cell(30, 8, $porcentaje_cs.'%', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, '(E)=', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, $monto_csF, 0, 1, 'R', 0, '', 3);

        
        $pdf->Cell(10, 8, 'O', 0, 0, 'C', 0, '', 3);
        $pdf->Cell(80, 8, $descripcion_IVA, 0, 0, 'L', 0, '', 3);
        $pdf->Cell(30, 8, $porcentaje_IVA.'%', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, '(E+F)=', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, $OF, 0, 1, 'R', 0, '', 3);


         $pdf->SetFillColor(213, 240, 239);
         $pdf->SetTextColor(0, 0, 0);
         $pdf->Cell(10, 8, 'G', 0, 0, 'C', 1, '', 3);
         $pdf->Cell(110, 8, 'TOTAL MANO DE OBRA', 0, 0, 'L', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $pdf->Cell(30, 8, '(E+F+O)=', 0, 0, 'R', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);

         $G=$acum_B+$monto_cs+$O;
         $GF=number_format(floatval($G), 4, '.', ','); 
         $pdf->Cell(30, 8, $GF, 0, 1, 'R', 1, '', 3);

         //maquinaria
         $pdf->SetFillColor(255, 255, 255);
         $pdf->Cell(10, 8, 'C', 0, 0, 'R', 1, '', 3);
         $pdf->Cell(70, 8, 'EQUIPO, MAQUINARIA Y HERRAMIENTA', 0, 0, 'L', 1, '', 3);

           $numero=1;
           $acum_C=0;      

      if(empty($item_mano_obra)){

          }
      else{
           foreach ($item_herramienta as $item_herramienta){
                $parcial=$item_herramienta->cantidad * $item_herramienta->precio_insumo;
               $acum_C+=(double)$parcial;
                $parcial= number_format(floatval($parcial), 2, '.', ','); 
                $cant=number_format(floatval($item_herramienta->cantidad) , 4, '.', ','); 
                $precio=number_format(floatval($item_herramienta->precio_insumo), 3, '.', ','); 


                $pdf->writeHTML($html, true, true, true, true, '');
                $pdf->SetTextColor(74, 76, 76);
                $pdf->Cell(10, 8, $numero, 0, 0, 'L', 0, '', 3);

                $pdf->Cell(60, 8,  $item_herramienta->descripcion, 0, 0, 'L', 0, '', 3);

                $pdf->Cell(20, 8, $item_herramienta->medida, 0, 0, 'L', 0, '', 3);

                $pdf->Cell(30, 8,$cant , 0, 0, 'R', 0, '', 3);

                $pdf->Cell(30, 8,$precio , 0, 0, 'R', 0, '', 3);

                $pdf->Cell(30, 8, $parcial, 0, 0, 'R', 0, '', 3);

                $C=number_format(floatval($acum_C), 4, '.', ','); 
                $numero++;
        }
      }
        $pdf->ln();        
        $pdf->Cell(10, 8, 'H', 0, 0, 'H', 0, '', 3);
        $pdf->Cell(80, 8, $descripcion_hm, 0, 0, 'L', 0, '', 3);
        $pdf->Cell(30, 8, $porcentaje_hm.'%', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, '(G)=', 0, 0, 'R', 0, '', 3);
        $H=$G*$porcentaje_hm/100;
        $HF=number_format(floatval($H), 4, '.', ','); 
        $pdf->Cell(30, 8, $HF, 0, 1, 'R', 0, '', 3);

        // total herramientas
         $pdf->SetFillColor(213, 240, 239);
         $pdf->SetTextColor(0, 0, 0);
         $pdf->Cell(10, 8, 'I', 0, 0, 'C', 1, '', 3);
         $pdf->Cell(110, 8, 'TOTAL HERRAMIENTAS Y EQUIPO', 0, 0, 'L', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $pdf->Cell(30, 8, '(C+H)=', 0, 0, 'R', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
          $I=$acum_C+$H;
          $IF=number_format(floatval($I), 4, '.', ','); 
         $pdf->Cell(30, 8, $IF, 0, 1, 'R', 1, '', 3);

         //SUBTORAL J
         
         $pdf->SetFillColor(213, 240, 239);
         $pdf->SetTextColor(0, 0, 0);
         $pdf->Cell(10, 8, 'J', 0, 0, 'C', 1, '', 3);
         $pdf->Cell(110, 8, 'SUBTOTAL', 0, 0, 'L', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $pdf->Cell(30, 8, '(D+G+I)=', 0, 0, 'R', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
          $J=$acum_A+$G+$I;
          $JF=number_format(floatval($J), 4, '.', ','); 
         $pdf->Cell(30, 8, $JF, 0, 1, 'R', 1, '', 3);

         $pdf->ln();
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(74, 76, 76);
        $pdf->Cell(10, 8, 'L', 0, 0, 'C', 0, '', 3);
        $pdf->Cell(80, 8, $descripcion_ADM, 0, 0, 'L', 0, '', 3);
        $pdf->Cell(30, 8, $porcentaje_ADM.'%', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, '(J)=', 0, 0, 'R', 0, '', 3);
          $L=$J*$porcentaje_ADM/100;
          $L_F=number_format(floatval($L), 4, '.', ','); 
        $pdf->Cell(30, 8, $L_F, 0, 1, 'R', 0, '', 3);


        //M UTILIDAD
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(74, 76, 76);
        $pdf->Cell(10, 8, 'M', 0, 0, 'C', 0, '', 3);
        $pdf->Cell(80, 8, $descripcion_UTIL, 0, 0, 'L', 0, '', 3);
        $pdf->Cell(30, 8, $porcentaje_UTIL.'%', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, '(J+L)=', 0, 0, 'R', 0, '', 3);
          $M=($J+$L)*$porcentaje_UTIL/100;
          $M_F=number_format(floatval($M), 4, '.', ','); 
        $pdf->Cell(30, 8, $M_F, 0, 1, 'R', 0, '', 3);

        // N PARCIAL
         $pdf->SetFillColor(213, 240, 239);
         $pdf->SetTextColor(0, 0, 0);
         $pdf->Cell(10, 8, 'N', 0, 0, 'C', 1, '', 3);
         $pdf->Cell(110, 8, 'PARCIAL', 0, 0, 'L', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $pdf->Cell(30, 8, '(J+L+M)=', 0, 0, 'R', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
          $N=floatval($J)+floatval($L)+floatval($M);
          $N_F=number_format(floatval($N), 2, '.', ','); 
         $pdf->Cell(30, 8, $N_F, 0, 1, 'R', 1, '', 3);

         //P IT
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(74, 76, 76);
        $pdf->Cell(10, 8, 'P', 0, 0, 'C', 0, '', 3);
        $pdf->Cell(80, 8, $descripcion_IT, 0, 0, 'L', 0, '', 3);
        $pdf->Cell(30, 8, $porcentaje_IT.'%', 0, 0, 'R', 0, '', 3);
        $pdf->Cell(30, 8, '(N)=', 0, 0, 'R', 0, '', 3);
          $P=($N)*($porcentaje_IT)/100;
           $P_F=number_format(floatval($P), 4, '.', ','); 
        $pdf->Cell(30, 8, $P_F, 0, 1, 'R', 0, '', 3);


        // Q TOTAL PRECIO UNITARIO
         $pdf->SetFillColor(213, 240, 239);
         $pdf->SetTextColor(0, 0, 0);
         $pdf->Cell(10, 8, 'Q', 0, 0, 'C', 1, '', 3);
         $pdf->Cell(110, 8, 'TOTAL PRECIO UNITARIO', 0, 0, 'L', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $pdf->Cell(30, 8, '(N+P)=', 0, 0, 'R', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
          $Q=floatval($N)+floatval($P);
          $Q_F=number_format(floatval($Q), 4, '.', ','); 
         $pdf->Cell(30, 8, $Q_F, 0, 1, 'R', 1, '', 3);

         // PRECIO ADOPTADO
        
         $pdf->SetFillColor(213, 240, 239);
         $pdf->SetTextColor(0, 0, 0);
        
         $pdf->Cell(110, 8, 'PRECIO ADOPTADO:', 0, 0, 'L', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $pdf->Cell(30, 8, '', 0, 0, 'R', 1, '', 3);
         $pdf->SetFillColor(213, 240, 239);
         $PA= $Q;//round($Q, 2);
         $PA=number_format(floatval($PA), 2, '.', ',');
         $PA_R=round($PA, 2);
         $pdf->Cell(40, 8, $PA, 0, 1, 'R', 1, '', 3);

}
// ---------------------------------------------------------
/*** con html***/

$html = '';
$html.='
<style>
.space{
    border-bottom:0.4px solid black;
    width:100%;
}

.divider{
    background-color: #cac4b0;
    height:15px;
    padding:1px;
    width:100%;
}
.box{
    border:0.5 solid #000;
}
.error{
  color:Red;
  font-size:19px;

}

</style>
<div class="error">'.$est.'</div>
<table cellpadding="0" cellspacing="6" style="font-family: times; font-size:9px;">

 <tr>
    <td colspan="12"  class="divider"  height="2" ></td>
    </tr>
    
 <tr>
      <td width="150"  colspan="6">ESTABLECIMIENTO QUE REFIERE</td>
      <td width="300" colspan="6"  class="space">'.$referencia_estabecimiento.'</td>
      
 </tr>
 
   

 <tr>
  <td width="80"   colspan="2" >RED DE SERVICIOS:</td>
  <td width="50" colspan="2" class="space" align="center">'.$referencia_servicios.'</td>
  <td width="70"   align="right" colspan="2" >FECHA:</td>
  <td width="50" colspan="2" class="space">'.$fecha_ref.'</td>
  <td width="50"  align="right" colspan="2" >HORA:</td>
  <td width="50" colspan="2" class="space">'.$hora_ref.'</td>
  <td width="50"  align="right" colspan="2" >N° BOLETA:</td>
  <td width="50" colspan="2" class="space">'.$boleta.'</td>
 </tr>

   
 <tr>
    <td colspan="12" align="center" class="divider"><b>FICHA DE IDENTIFICACION</b></td>
 </tr>


 <tr>
    <td width="150"  colspan="5">NOMBRES Y APELLIDOS DEL USUARIO:</td>
    <td width="300"  colspan="7" class="space">'.$paciente_nombre_completo.'</td>
 </tr>


 <tr>
    <td width="70"  colspan="2">DOMICILIO:</td>
    <td width="280"  colspan="10" class="space">'.$paciente_domicilio.'</td>
 </tr>

  
 <tr>
  <td width="30" >EDAD</td>
  <td width="20" colspan="2" align="right">Años:</td>
  <td  align="left">'.$paciente_anios.'</td>
  <td width="25"  colspan="3" align="right">Meses:</td>
  <td align="left" width="75">'.$paciente_meses.'</td>
  <td width="40"  colspan="2" align:"right">Sexo:</td>
  <td width="80">M:  (  '.$masculino.'  )</td>
  <td width="80">F:  (  '.$femenino.'  )</td>
</tr>


<tr>
      <td align="left" width="135" colspan="2">DATOS CLÍNICOS SIG. VITALES </td>
      <td align="right" width="20">F.C.:</td>
      <td align="left" width="40">'.$fc.'</td>
      <td align="right" width="20">F.R.:</td>
      <td align="left" width="40">'.$fr.'</td>
      <td align="right" width="20">P.A.:</td>
      <td align="left" width="70">'.$pa.'</td>
      <td align="right" width="30">TEMP.:</td>
      <td align="left" width="40">'.$temp.'</td>
       <td align="right" width="30">PESO:</td>
      <td align="left" width="40">'.$peso.'</td>
    </tr>
    

     <tr  nobr = "true">
         <td colspan="12" class="divider"><b>RESUMEN DE ANAMNESIS Y EXAMEN CLÍNICO</b></td>
    </tr>

  <tr nobr = "true">
    <td width="550"   colspan="12" align="justify">'.$anamnesis.'</td>
  </tr>
  

  <tr>
    <td align="left" class="divider"  nobr = "true" colspan="12"><b>RESULTADOS, EXAMENES COMPLEMENTARIOS DE DIAGNOSTICO</b> </td>
  </tr>
  <tr>
     <td width="550"  colspan="12" nobr = "true" align="justify">'.$resultados_examenes.'</td>
  </tr>
 
<tr>
  <td colspan="12" width="100%">
           <table nobr = "true">
                    <tr nobr = "true">
                        <td align="left" class="divider" colspan="12" nobr = "true" ><b>DIAGNÓSTICOS PRESUNTIVO</b> </td>
                     </tr>
              
                    <tr nobr = "true">
                        <td align="left" width="100%"  colspan="12" class="space"> a) '.$diagnostico_presuntivo1.'</td>
                     </tr>

                     <tr nobr = "true">
                            <td align="left" width="100%" colspan="12" class="space" > b)'.$diagnostico_presuntivo2.'</td>
                     </tr>
         </table>
    </td>
</tr>  

<tr>
    <td colspan="12">
           <table nobr = "true">
                    <tr nobr = "true">
                            <td align="left" class="divider" colspan="12"><b>TRATAMIENTO INICIAL </b></td>
                    </tr>

                     <tr nobr = "true">
                         <td align="justify" width="600" colspan="12"    > <b>'.$tratamiento_inicial.'</b></td>
                     </tr>
            </table>
        </td>
</tr>

<tr>
   <td colspan="12">
     <table nobr = "true">
         <tr nobr = "true">
                <td align="center" class="divider" colspan="12" ><b>CONCENTIMIENTO INFORMADO</b> </td>
         </tr>
        <tr nobr = "true">
            <td width="20">Yo</td>
            <td width="100"><b>'.$nombre_acompañante.',</b></td>
            <td width="400">mayor de edad, habiendome informado sobre el cuadro clínico, autorizo la referencia, teniendo en cuenta  </td>
        </tr>
        <tr nobr = "true">
            <td width="400">que he sido informado claramente sobre los riesgos y beneficios que se pueden presentar.</td>
        </tr>
        <tr nobr = "true">
            <td height="10" colspan="12"></td>
        </tr>
        <tr  nobr = "true">
            <td width="100" ><b>FIRMA USUARIO:</b></td>
            <td width="150" class="space" ></td>
            <td width="120"><b>FIRMA ACOMPAÑANTE:</b></td>
            <td width="150" class="space"></td>
       </tr>
    </table>
 </td>
</tr>
<tr>
   <td colspan="12">
     <table nobr = "true">
         <tr nobr = "true">
                <td align="center" class="divider" colspan="12" ><b>NOMBRE Y CARGO DE QUIEN ENVIA AL USUARIO O RESPONSABLE DEL ESTABLECIMIENTO DE SALUD QUE REFIERE</b> </td>
         </tr>
        <tr nobr = "true">
            <td height="8" colspan="12"></td>
        </tr>
        <tr nobr = "true">
                <td colspan="6" align="center" width="200"><b>'.$nombre_responsable_establecimiento. '</b></td>
                <td colspan="2"  width="100"class="space" ></td>
                <td colspan="2" width="15"></td>
                <td colspan="2"  width="100" class="space" ></td>
        </tr>
        <tr nobr = "true">
                <td colspan="6" align="center" width="200"><b>MEDICO QUE REALIZA LA REFERENCIA </b></td>
                <td colspan="2" width="100" align="center">FIRMA</td>
                <td colspan="2" width="15"></td>
                <td colspan="2" width="100" align="center">SELLO</td>
      </tr>
    </table>
 </td>
</tr>
<tr>
   <td colspan="12">
     <table nobr = "true">
         <tr nobr = "true">
                <td align="center" class="divider" colspan="12" ><b>MOTIVO DE REFERENCIA</b> </td>
         </tr>
         <tr nobr = "true">
                <td align="right"  colspan="2"><b>EMERGENCIA:</b> </td>
                <td align="left" colspan="2" width="30"> <b>'.$emergencia.'</b></td>
                <td align="right"  colspan="2" width="60"><b>URGENCIA:</b> </td>
                <td align="left" colspan="2" width="40"> <b>'.$urgencia.'</b></td>
                <td align="center"  colspan="2"><b>INTERCONSULTA:</b> </td>
                <td align="left" colspan="2" width="30"> <b>'.$interconsulta.'</b></td>
                 <td align="left" colspan="2" width="90">'.$esp.'</td>
                <td width="40"><b>OTROS:</b></td>
                <td colspan="11" width="550" align="left">'.$otros_motivos.'</td>
        
        </tr>
        

     <tr nobr = "true">
        <td width="80">FECHA DE ENVIO:</td>
        <td colspan="11" width="120"><b>'.$fecha_envio.'</b></td>
        <td width="80">HORA DE ENVIO:</td>
        <td colspan="11" width="120"><b>'.$hora_envio.'</b></td>
     </tr>
    </table>
 </td>
</tr>
 
<tr>
   <td colspan="12">
     <table nobr = "true">
         <tr nobr = "true">
                <td align="center" class="divider" colspan="12" ><b>ESTABLECIMIENTO DE SALUD RECEPTOR </b> </td>
         </tr>

         <tr nobr = "true">
                <td width="150" colspan="4">ESTABLECIMIENTO RECEPTOR:</td>
                <td colspan="4" width="200" ><b>'.$establecimiento_receptor.'</b></td>
                <td width="30" >NIVEL:</td>
                <td  width="105"><b>'.$nivel_establecimiento_receptor.'</b></td>
                <td width="75" colspan="2">SUBSECTOR:</td>
                <td colspan="2" width="90" rowspan="3" >
                    <table border="1" cellpadding="2">
                        <tr><td class="box" width="15">'.$sector_publico.'</td><td>PUBLICO</td></tr>
                        <tr><td class="box">'.$sector_seguro.'</td><td>SEGURO</td></tr>
                        <tr><td class="box">'.$otro_subsector.'</td><td>OTRO</td></tr>
                    </table>

                </td>
       
         </tr>
        <tr nobr = "true">
            <td width="180" colspan="6">NOMBRE DE LA PERSONA CONTACTADA:</td>
            <td width="270" colspan="4"><b>'.$persona_contactada.'</b></td>
         </tr>
        <tr nobr = "true">
            <td width="230" colspan="6">NOMBRE Y CARGO DE QUIEN RECIBE AL USUARIO:</td>
            <td width="270" colspan="4"><b>'.$nombre_receptor.'</b></td>
        </tr>
        <tr nobr = "true">
            <td width="100" colspan="2">FECHA RECEPCION:</td>
            <td width="80" colspan="2" align="left"><b>'.$fecha_recepcion.'</b></td>
             <td width="100" colspan="2" align="right">HORA LLEGADA:</td>
            <td width="50" colspan="2" align="left"><b>'.$hora_llegada.'</b></td>
            <td width="90" colspan="2">HORA RECEPCIÓN:</td>
            <td width="50" colspan="2" align="left"><b>'.$hora_recepcion.'</b></td>
        </tr>
        <tr nobr = "true">
            <td width="100" colspan="2">ADECUADO:</td>
            <td width="80" colspan="2" align="left"><b>'.$fecha_llegada_adecuado.'</b></td>
             <td width="100" colspan="2" align="right">JUSTIFICADO:</td>
            <td width="50" colspan="2" align="left"><b>'.$hora_llegada_justificado.'</b></td>
            <td width="90" colspan="2">ADECUADO:</td>
            <td width="50" colspan="2" align="left"><b>'.$hora_recepcion_adecuada.'</b></td>
        </tr>
    </table>
 </td>
</tr>
<tr>
  <td colspan="4" align="right" ><b>MEDICO QUE RECIBE LA REFERENCIA:</b></td>
  <td colspan="8" align="left"><b>'.$dr_recepcion_referencia.'</b></td>
</tr>
</table>';


// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');

$pdf->SetFont('dejavusans', '', 10, '', true);


/** fin html**** */
// Close and output PDF document
// This method has several options, check the source code documentation for more information.*/

$pdf->Output('analisis_de_precios_unitarios.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+

 ?>
 
   
 