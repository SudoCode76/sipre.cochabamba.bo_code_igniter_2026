<?php 
defined('BASEPATH') OR exit('No direct script access allowed');


class Search_insumos_maquinaria extends CI_Controller {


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
	 * map to /index.php/welcome/

	 * @see https://codeigniter.com/user_guide/general/urls.html
	 * 
	 */
	public function __construct() {
		parent::__construct();
		$this->load->helper('path');
	}


	public function index()
	{
		$json = [];


		$this->load->database();

		
		if(!empty($this->input->get("q"))){

			$cad=mb_strtoupper($this->input->get('q'),'UTF-8');
			
			$this->db->like('upper(descripcion)',  $cad);
			$query = $this->db->select('id_insumo as id, descripcion as text')
						->where(array('tipo'=>'3','estado'=> 'AC'))
						->order_by('descripcion')
						//->limit(10)
						->get("insumo");
			$json = $query->result();
		}
		
		echo json_encode($json);
	}
}
?>
