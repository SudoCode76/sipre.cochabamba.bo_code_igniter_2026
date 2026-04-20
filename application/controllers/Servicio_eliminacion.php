<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Servicio_eliminacion extends CI_Controller {


	public function __construct() {
		parent::__construct();
		$this->load->helper('path');
		
	}

	/**
	 * @author Ing. Patricia Pinto
	 * @copyright Gobierno Autonomo Municipal de Cochabamba
	 * @return json Datos de una Unidad
	 */
	public function getAuth(){
	$id = $this->input->get('id');
	$tbl = $this->input->get('tabla');
		$num_autoriz = $this->main->get('autorizaciones', array('id_elemento' => $id, 'tabla'=>$tbl),null);
		if($num_autoriz){
			$num_autorizacion=$num_autoriz->nro_autorizacion;
		}
		else{$num_autorizacion=0;}
		echo json_encode($num_autorizacion);
	}


	
public function solicitar_aut(){
		
$respuesta=$this->input->post['data'];

	
		$datos['elemento'] = $_POST['elemento'];
		$datos['tipo_elemento'] = $_POST['tipo_elemento'];
		$datos['id_elemento'] = $_POST['id_elemento'];
		$datos['estado'] = $_POST['estado'];
		$datos['tabla'] = $_POST['tabla'];
		$datos['solicitante'] = $_POST['solicitante'];
		$datos['fecha']= date("Y-m-d H:i:s");


		$existe = $this->main->total('autorizaciones', array('id_elemento' => $_POST['id_elemento'], 'tabla'=>$_POST['tabla'],'estado'=>'PE'));
		
		if($existe)
			{
				$respuesta=1;
		 	
			}
			else{
				
				$this->main->insert('autorizaciones', $datos);
			}
		 
		return $respuesta;
		
	}




}
