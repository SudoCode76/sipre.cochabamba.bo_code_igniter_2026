<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Servicio extends CI_Controller {


	public function __construct() {
		parent::__construct();
		$this->load->helper('path');
		
	}


	public function getProyecto_mapa()
	{

		$id = $this->input->get('id_proy');
		$select = 'proyecto.*';		
		$datos=$this->main->getSelect('proyecto', $select ,array('id_proyecto'=>$id));
		echo json_encode($datos);
	//}

    $consulta_busqueda = "SELECT
            proyecto.id_proyecto,
            proyecto.nombre_proyecto,
            proyecto.zona,
            proyecto.distrito,
            proyecto.otb,
            proyecto.x,
            proyecto.y,
            proyecto.observaciones,
            proyecto.estado,           
            FROM proyecto
            WHERE proyecto.id_proyecto=$id, proyecto.estado='AC'";
    
    $consulta_busqueda = $_GET['consulta_busqueda']; 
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
   
   
    echo json_encode($consultaModificada);
  }

}
