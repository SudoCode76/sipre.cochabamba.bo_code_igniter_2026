<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Error500 extends CI_Controller 
{

	public function __construct() 
	{	
		parent:: __construct();
		
		if(!$this->session->usuario)
			login();
	}


	public function index()
	{

		$data = null;

		exit($this->load->view('error500/index.php', $data, TRUE));

	}
}