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
   
   function DevuelveMarcadoresAlumbrado($consulta)
   {

         $res= pg_query($this->db,$consulta); 
         $json = array();
         //var="/iconos/";
         //ath=$_SERVER['REQUEST_URI'].$ivar;
         //ath=str_replace("geticons.php/", "", $path);
         $limit=pg_numrows($res);   
         for($rownum=0;$rownum<$limit;$rownum++)   
         {   
              $row=pg_fetch_array($res, $rownum);   
              $bus  = array(
                    
                              'id_reclamo'=>$row['id_reclamo'],
                              'reclamante'=>$row['reclamante'],
                              'subalcaldia'=>$row['subalcaldia'],
                              'distrito'=>$row['distrito'],
                              'otb'=> $row['otb'],
                              'incidente'=>$row['incidente'],
                              'codigo_reclamo'=>$row['codigo_reclamo'],
                              'nombre_categoria'=>$row['nombre_categoria'],
                              'fecha_asignacion'=>$row['fecha_asignacion'],
                              'informe_tecnico'=>$row['informe_tecnico'],
                              'coord_e'=> $row['coord_e'],
                              'coord_s'=> $row['coord_s'],
                            );
          array_push($json, $bus);

         }
         return $jsonstring = json_encode($json);
    }


   function DevuelvePosicionesTecnicos($consulta)
   {

         $res= pg_query($this->db,$consulta); 
         $json = array();
         $limit=pg_numrows($res);   
         for($rownum=0;$rownum<$limit;$rownum++)   
         {   
              $row=pg_fetch_array($res, $rownum);   
              $bus  = array(
                    
                              'coord_e'=> $row['coord_e'],
                              'coord_s'=> $row['coord_s'],
                              'nombre_completo'=> $row['nombre_completo'],
                              'hora_registro'=> $row['hora_registro'],
                            );
          array_push($json, $bus);

         }
         return $jsonstring = json_encode($json);
    }


 }
?>
