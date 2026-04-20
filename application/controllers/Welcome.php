<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	
	public function __construct() 
	{	
		parent:: __construct();
		
		if(!$this->session->usuario)
			login();
	}
	
	public function index()
	{
		$select_ins = "insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, unidad_medida.abreviatura  ";

		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = insumo.tipo');	
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');	
		$data['insumo'] = $this->main->getListSelect('insumo', $select_ins, array('descripcion'=>'ASC'),array('insumo.estado'.'!='=>'DP'));
		
		$data['insumos_json'] = json_encode($data['insumo']);
		$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
		$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
		$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
		$data['tipo'] = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'), array('estado'=>'AC'));
		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		

		$this->load->view('welcome/index', $data);

	}

	public function no_autorizado() {
		ob_clean(); // Limpiar cualquier salida previa
		$this->load->view('welcome/no_autorizado');
	}
	

	
	}
