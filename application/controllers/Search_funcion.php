<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search_funcion extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

	public function index() {
		$json = [];
	
		$searchTerm = $this->input->get('q', TRUE);
	
		if (!empty($searchTerm)) {
			$searchTerm = mb_strtoupper($searchTerm, 'UTF-8');
	
			$this->db->like('UPPER(descripcion)', $searchTerm, 'both');
			$this->db->where('estado', 'AC');
			$this->db->order_by('id_funcion');
			$query = $this->db->select('id_funcion as id, descripcion as text')
							  ->get('funcion');
	
			$json = $query->result_array();
		}
	
		header('Content-Type: application/json');
		echo json_encode($json);
	}
	
	
}
