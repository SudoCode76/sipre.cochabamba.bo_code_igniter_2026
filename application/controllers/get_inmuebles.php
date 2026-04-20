<?php
    require('ClaseBaseDatos.php');
    
    $mibd = new BaseDatos('localhost', 'geoserver', 'geoserverVivaBolivia77', 'sirebim_dev');
    //$mibd = new BaseDatos('localhost', 'postgres', 'bdpostgres2018', 'bienes_inmuebles');

    $consulta_busqueda = "SELECT
            inmueble.cod_inmueble,
            tipos_inmueble.nombre AS tipo_inmueble,
            tipos_inmueble.nombre_fisico,
            formas.nombre AS nombre_forma,
            inmueble.cod_ti,
            inmueble.num_sec_usu_ofi,
            inmueble.codigo_catastral,
            inmueble.zona,
            inmueble.distrito,
            inmueble.subdistrito,
            inmueble.manzano,
            inmueble.via,
            inmueble.x,
            inmueble.y,
            inmueble.observaciones,
            inmueble.estado,           
            inmueble.cod_forma,
            inmueble.agua_potable,
            inmueble.alcantarillado,
            inmueble.energia_electrica,
            inmueble.cerramiento_vertical,
            inmueble.cerramiento_horizontal,
            inmueble.superficie,
            inmueble.topografia,
            inmueble.colindante_norte,
            inmueble.colindante_sud,
            inmueble.colindante_este,
            inmueble.colindante_oeste,
            inmueble.urb_frac,
            inmueble.otorgado_por,
            inmueble.por,
         
            inmueble.fojas,
         
         
            inmueble.rm,
            inmueble.rbm,
            inmueble.rta,
            inmueble.om,
            inmueble.fecha_baja,
            inmueble.inmueble_nombre
            FROM inmueble
            INNER JOIN tipos_inmueble ON tipos_inmueble.cod_ti = inmueble.cod_ti
            INNER JOIN formas ON inmueble.cod_forma = formas.cod_forma
            WHERE inmueble.estado=1";
    
    $consulta_busqueda = $_GET['consulta_busqueda']; // SELECT+*+FROM+"inmueble"+WHERE+("cod_ti"='22')+AND+("estado"=1)
    $posicion = strpos($consulta_busqueda, 'WHERE');
    $consultaModificada = ($posicion != FALSE)? substr($consulta_busqueda, $posicion + 18): ""; 
   
    /*$json_string = $mibd->DevuelveInmuebles($consulta_busqueda); // devuelve todos los marcadores de una capa
    echo ($json_string);
    echo "<br> 02";
    echo "<pre>";
    var_dump(($mibd->inmueblesRegistrados()));
    echo "</pre>";
      echo "sql modificada =>  ".$consultaModificada;
    echo " ------------------------------- ";
     */
   
   
    echo json_encode($mibd->inmueblesRegistrados($consultaModificada));
    
 
