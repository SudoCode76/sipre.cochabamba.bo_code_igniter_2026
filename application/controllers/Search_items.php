<?php 
defined('BASEPATH') OR exit('No direct script access allowed');


class Search_items extends CI_Controller {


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
			// $cad=$this->input->get('q');
			
			$this->db->like('upper(item)',  $cad);
			$query = $this->db->select('id_item as id, item as text')
					 ->where(array('estado'=>'AC', 'precio!='=> null))
			  		 // ->limit(10)
			  		 ->order_by('item')
					 ->get("item");
			$json = $query->result();
		}
		
		echo json_encode($json);
	}
}
?>
