<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Error404 extends CI_Controller 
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

		$this->load->view('error404/index', $data, FALSE);
	}
}