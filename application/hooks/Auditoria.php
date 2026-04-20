<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/
 
	class Auditoria
	{  
		private $ci;

		public function __construct() 
		{

				$this->ci =& get_instance();

				$this->ci->load->library('session'); 
		}

		public function audit()  
	    {  
	       
	      if($this->ci->session->userdata('usuario'))
	      {
	      	$datos['nombre_completo'] 		= 	$this->ci->session->userdata('usuario')->nombre_completo;
	       	$datos['fecha_hora']			=	date('Y-m-d H:i:s');
	       	$datos['function'] 				= 	$this->ci->router->fetch_method();
 		   	$datos['class'] 				= 	$this->ci->router->fetch_class();
 		   	$datos['ip']					=	$this->ci->input->ip_address();
	      }

 		   $this->ci->main->insert('auditoria', $datos);
	    }  
	}  
?>  
