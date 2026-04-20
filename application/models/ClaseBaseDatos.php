<?php

class BaseDatos
 {
    var $servidor;
    var $usuario ;
    var $password;
    var $db;
    function __construct($serv,$usu,$pass,$bd)
    {
          $this->servidor=$serv;
          $this->usuario=$usu;
          $this->password=$pass;
	        $this->db=pg_connect("host=$serv dbname=$bd user=$usu password=$pass");
          if (!$this->db) 
          {  
            die('No es posible conectarse a la base de datos');
          }
    }
 
   function __destruct()
   {
   }
   function EntregaConexion()
   {
	   return $this->db;
   }
   
   function DevuelveIconos()
   {
         $consulta="select * 
		            from tipos_inmueble order by cod_ti asc";

         $res= pg_query($this->db,$consulta); 
         $json = array();
         $ivar="/iconos/";
         $path=$_SERVER['REQUEST_URI'].$ivar;
         $path=str_replace("geticons.php/", "", $path);
         $limit=pg_numrows($res);   
         for($rownum=0;$rownum<$limit;$rownum++)   
         {   
              $row=pg_fetch_array($res, $rownum);   
              $bus  = array(
                            
                              'text'=>'',
                              'value'=>$row['cod_marcador'],
                              'selected'=> false,
                              'description'=> "",
                              'imageSrc'=>$path."24_".$row['nombre_fisico']
                            );
              array_push($json, $bus);
         }
         return $jsonstring = json_encode($json);
    }

    function DevuelveInmuebles($consulta)   {
        
        $json = array(); 
        
        $res= pg_query($this->db,$consulta);               
        $limit=pg_numrows($res);
        
        for($rownum=0;$rownum<$limit;$rownum++){
            
             $row=pg_fetch_array($res, $rownum);
             $bus  = array(   'cod_inmueble'=>$row['cod_inmueble'],
                              'tipo_inmueble'=> $row['tipo_inmueble'],
                              'nombre_fisico'=> $row['nombre_fisico'],
                              'num_sec_usu_ofi'=>$row['num_sec_usu_ofi'],
                              'codigo_catastral'=>$row['codigo_catastral'],
                              'zona'=> $row['zona'],
                              'distrito'=>$row['distrito'],
                              'subdistrito'=>$row['subdistrito'],
                              'manzano'=>$row['manzano'],
                              'via'=>$row['via'],
                              'x'=>$row['x'],
                              'y'=> $row['y'],
                              'observaciones'=> $row['observaciones'],
                              'fecha_hora_creacion'=> $row['fecha_hora_creacion'],
                              'nombre_forma'=> $row['nombre_forma'],
                              'agua_potable'=>$row['agua_potable'],
                              'alcantarillado'=>$row['alcantarillado'],
                              'energia_electrica'=>$row['energia_electrica'],
                              'cerramiento_vertical'=>$row['cerramiento_vertical'],
                              'cerramiento_horizontal'=>$row['cerramiento_horizontal'],
                              'superficie'=>$row['superficie'],
                              'topografia'=>$row['topografia'],
                              'colindante_norte'=>$row['colindante_norte'],
                              'colindante_sud'=>$row['colindante_sud'],
                              'colindante_este'=>$row['colindante_este'],
                              'colindante_oeste'=>$row['colindante_oeste'],
                              'urb_frac'=>$row['urb_frac'],
                              'otorgado_por'=>$row['otorgado_por'],
                              'por'=>$row['por'],
                              'testimonio'=>$row['testimonio'],
                              'fecha_testimonio'=>$row['fecha_testimonio'],
                              'fojas'=>$row['fojas'],
                              'partida'=>$row['partida'],
                              'matricula'=>$row['matricula'],
                              'rm'=>$row['rm'],
                              'rbm'=>$row['rbm'],
                              'rta'=>$row['rta'],
                              'om'=>$row['om'],
                              'inmueble_nombre' => ['inmueble_nombre'],
                            );
          array_push($json, $bus);          
         }
         
         return $jsonstring = json_encode($json);
    }
    
    
    // INMUEBLES REGISTRADOS PARA EL MAPA
    public function inmueblesRegistrados($sqlWhere){
        $sql = "SELECT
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
            inmueble.fecha_hora_creacion,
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
            inmueble.testimonio,
            inmueble.fecha_testimonio,
            inmueble.fojas,
            inmueble.partida,
            inmueble.matricula,
            inmueble.rm,
            inmueble.rbm,
            inmueble.rta,
            inmueble.om,           
            inmueble.inmueble_nombre
            FROM inmueble
            INNER JOIN tipos_inmueble ON tipos_inmueble.cod_ti = inmueble.cod_ti
            INNER JOIN formas ON inmueble.cod_forma = formas.cod_forma
            WHERE inmueble.estado=1 ".$sqlWhere;
        
         $resQuery= pg_query($this->db,$sql);
         $lista = pg_fetch_all($resQuery);
         return $lista;
    }

}
?>
