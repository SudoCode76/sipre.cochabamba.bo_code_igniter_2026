<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Insumo extends CI_Controller {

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


	// public function __construct() {
	// 	parent:: __construct();

	// 	if(!$this->session->usuario)
	// 		login();
	// }

	public function __construct() {
        parent::__construct();		
        // Cargar la biblioteca de sesión y el modelo principal
        $this->load->library('session');
        $this->load->model('main_model');
        // Verificar permisos de usuario
        $this->check_permissions();
    }

	private function check_permissions() {
		// Verificar si el usuario ha iniciado sesión
		if (!$this->session->userdata('is_logged_in')) {
			redirect('login');
		}
	
		// Obtener el usuario desde la sesión
		$usuario = $this->session->userdata('usuario');
		$rol = $usuario->rol;
	
		// Si el rol es 'administrador', conceder acceso a todas las páginas
		if ($rol == 1) {
			return;
		}
	
		// Obtener permisos del usuario
		$permissions = $this->main_model->get_permissions($rol);
	
		// Obtener la clase y el método actuales
		$current_class = strtoupper($this->router->fetch_class());
		$current_method = strtoupper($this->router->fetch_method());
	
		$has_permission = false;
	
		// Verificar si el rol tiene permiso para acceder a la clase actual
		foreach ($permissions as $permission) {
			if ($permission->clase === $current_class && $permission->nombre_funcion === $current_method) {
				$has_permission = true;
				break;
			}
		}
	
		// Si no tiene permisos, redirigir a la página de no autorizado
		if (!$has_permission) {
			$this->session->set_flashdata('error', 'No tiene permisos para acceder a esta página.');
			redirect('no_autorizado');
			exit; // Asegúrate de salir del script después de la redirección
		}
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
			
			$this->load->view('insumos/insumo', $data);
			
	}


	public function index_rev(){

		$select_ins = "solicitud_insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, usuario.id_usuario, usuario.funcionario as nombre_completo  ";

			$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = solicitud_insumo.tipo');	
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = solicitud_insumo.unidad_medida');	
			$this->db->join('usuario', 'usuario.id_usuario = solicitud_insumo.usuario_solicitante');	
			$data['solicitud_insumo'] = $this->main->getListSelect('solicitud_insumo', $select_ins, array('descripcion'=>'ASC'));
			

			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$data['tipo'] = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'), array('estado'=>'AC'));
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
			$data['estados_ap']  =	array('AP'=>'APROBADO', 'RC'=>'RECHAZADO');
		$this->load->view('insumos/reversion_solicitud', $data);

		}
	/**
	 * Listado de  insumo del sistema
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function insumo()
	{
		    $select_ins = "insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, unidad_medida.abreviatura ";

			$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = insumo.tipo');	
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');	
			$data['insumo'] = $this->main->getListSelect('insumo', $select_ins, array('tipo'=>'ASC', 'descripcion'=>'ASC'),array('insumo.estado'.'!='=>'DP'));
			$data['insumos_json'] = json_encode($data['insumo']);

			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'), array('estado'=>'AC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');

		
			//$data['tipo'] = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'), array('estado'=>'AC'));

			$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		$this->load->view('insumos/insumo', $data);
	}

	

	
	public function lista_insumo()
	{
		$select_ins = "insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida ";

			$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = insumo.tipo');	
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');	
			$data['insumo'] = $this->main->getListSelect('insumo', $select_ins, array('tipo'=>'ASC', 'descripcion'=>'ASC'), array('insumo.estado'.'!='=>'DP'));
			

			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
			$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		$this->load->view('insumos/lista_insumos', $data);
	}
	
	/**
	 * Registro de insumo
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	
	public function registrar_insumo()
	{
		$insumo =  $this->input->post('insumo');

		$this->form_validation->set_rules('insumo[descripcion]', lang('descripcion'), 'trim|required');		
		$this->form_validation->set_rules('insumo[precio]', lang('precio'), 'trim|required');		
		$this->form_validation->set_rules('insumo[unidad_medida]', lang('insumo.medida'), 'trim|required');
		$this->form_validation->set_rules('insumo[tipo]', lang('insumo.tipo'), 'trim|required');
		$this->form_validation->set_rules('insumo[fecha_cotiz]', lang('fecha.cotiz'), 'trim|required');
		//if()

				
		if ($this->form_validation->run())
		{
			
				$in = $this->main->getField('insumo', 'id_insumo', array('descripcion'=>$insumo['descripcion'], 'estado'.'!='=>'DP'));
							if($in){
								$this->session->set_flashdata('warning', lang('registro.duplicado'));	
      							redirect('insumo');
							}
						else{

									$log['descripcion']=$insumo['descripcion'];
									$log['precio']=$insumo['precio'];
									$log['unidad_medida']=$insumo['unidad_medida'];
									$log['tipo']=$insumo['tipo'];
									$log['fecha']=$insumo['fecha'];
									$log['usuario']=$insumo['usuario'];
									$log['accion']="RG"; //REGISTRADO
									$log['estado']=$insumo['estado']; //REGISTRADO

									$log['id_insumo']=$this->main->insert('insumo', $insumo);
									$id_in=$this->main->insert('log_insumo', $log);

					      			$this->session->set_flashdata('success', lang('registro.insumo'));

					      			audit("SE HA REGISTRADO EL INSUMO ".$id_in);

									//para registrar historico en insumos
									$historico['descripcion']=$insumo['descripcion'];
									$historico['precio']=$insumo['precio'];
									$historico['unidad_medida']=$insumo['unidad_medida'];
									$historico['tipo']=$insumo['tipo'];
									$historico['fecha']=date('Y-m-d H:i:s');
									$historico['usuario']=$insumo['usuario'];
									$historico['accion']="REGISTRADOR"; //REGISTRADO
									$historico['estado']=$insumo['estado']; 
									$historico['ip']=$CI->input->ip_address(); //ip del escritorio donde se hizo el cambio

									$historico['id_insumo']=$log['id_insumo'];
									$historico['nombre_usuario']= $this->session->userdata('usuario')->funcionario; 
									$id_historico=$this->main->insert('historial_insumo', $historico);				      		


					      			redirect('insumo');
					      		}
      			
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('insumo');
		}
	}

	/**
	 *  Edita y Actualiza un insumo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_insumo()
	{	$CI =& get_instance();
		$insumo = $this->input->post('insumo');
		$ins= $this->input->post('ins');
		$descripcion_ant=$this->input->post('descripcion_ant');
		$this->form_validation->set_rules('insumo[descripcion]', lang('descripcion'), 'trim|required');		
		$this->form_validation->set_rules('insumo[precio]', lang('precio'), 'trim|required');		
		
			if(!isset($insumo['unidad_medida'])){$insumo['unidad_medida']=$ins['unidad_medida'];}
			else{
				$this->form_validation->set_rules('insumo[unidad_medida]', lang('insumo.medida'), 'trim|required');
			}


				if ($this->form_validation->run())
				{
					//para registrar historico en insumos
					$historico['descripcion']=$insumo['descripcion'];
					$historico['precio']=$insumo['precio'];
					$historico['unidad_medida']=$insumo['unidad_medida'];
					$historico['tipo']=$insumo['tipo'];
					$historico['fecha']=date('Y-m-d H:i:s');
					$historico['usuario']=$insumo['usuario'];
					$historico['accion']="MODIFICADO"; //REGISTRADO
					$historico['estado']=$insumo['estado']; 
					$historico['id_insumo']=$this->input->post('id_insumo'); 
					$historico['ip']=$CI->input->ip_address(); //ip del escritorio donde se hizo el cambio	
					$historico['nombre_usuario']= $this->session->userdata('usuario')->funcionario;							
					$id_historico=$this->main->insert('historial_insumo', $historico);		
					//actualizar insumo
					$log['descripcion']=$insumo['descripcion'];
					$log['precio']=$insumo['precio'];
					$log['unidad_medida']=$insumo['unidad_medida'];
					$log['tipo']=$insumo['tipo'];
					$log['fecha']=$insumo['fecha'];
					$log['usuario']=$insumo['usuario'];
					$log['accion']="MD"; //Modificado
					$log['id_insumo']=$this->input->post('id_insumo');
					$log['estado']=$insumo['estado']; 
					if($descripcion_ant!=$insumo['descripcion'])
					{
						$existe = $this->main->total('insumo', array('descripcion'=>$insumo['descripcion'],'estado'.'!='=>'DP'));
				
							if($existe){
								$this->session->set_flashdata('warning', lang('registro.duplicado'));
								  audit("SE HA REGISTRADO EL TIPO DE INSUMO ".$tipoinsumo['descripcion']);
								  redirect('insumo');
								
								}else
								{
									$this->main->update('insumo', $insumo, array('id_insumo'=>$this->input->post('id_insumo')));
						      		$this->session->set_flashdata('info', lang('actualizado.insumo'));
									  $this->main->insert('log_insumo', $log);
									  $this->actualizar_precios($log['id_insumo']);
						      		audit("SE HA EDITADO EL INSUMO".$this->input->post('id_insumo'));
						      		redirect('insumo');
								}
						}
						else{
					
								$this->main->update('insumo', $insumo, array('id_insumo'=>$this->input->post('id_insumo')));
					      		$this->session->set_flashdata('info', lang('actualizado.insumo'));
								  $this->main->insert('log_insumo', $log);
								  //$this->actualizar_precios($log['id_insumo']);
					      		audit("SE HA EDITADO EL INSUMO".$this->input->post('id_insumo'));
					      		redirect('insumo');
			      		
							}
								
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('insumo');
				}
	}

	// eliminar insumo
	public function eliminar_insumo()
				{		
					$id_insumo=$this->input->post('id_insumo');
					$cod_auth=$this->input->post('autorizacion');

					$insumo['estado']="DP";
					$ins['id_insumo']=$id_insumo;
					$ins['estado']="DP";
					// verificar si el grupo ya fue registrado en alguna tabla
					
					$existe_en_item = $this->main->total('item_insumo', array('id_insumo'=>$id_insumo, 'estado'=>'AC'));

					$existe_autorizacion = $this->main->total('autorizaciones', array('id_elemento'=>$id_insumo, 'nro_autorizacion'=>$cod_auth, 'tabla'=>'insumo', 'estado'=>'AP'));
					
							if((!$existe_en_item)&&($existe_autorizacion))
							{
								$this->main->update('insumo', $insumo, array('id_insumo'=>$this->input->post('id_insumo')));

								$this->main->insert('log_insumo', $ins);

						      	$this->session->set_flashdata('info', lang('eliminado'));

						      	audit("SE HA ELIMINADO EL INSUMO".$id_insumo." USUARIO ACTIVO ".$this->session->userdata('usuario')->funcionario);

						      	redirect('insumo');
						      			
						      		
							}
							else
							{
								$this->session->set_flashdata('alert', lang('noeliminado'));
								redirect('insumo');
							}
				}



 
	
	// fin eliminar insumo.     

	/**
	 * Listado de solicitudes de ingreso de insumo 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function solicitud()
	{
		$select_ins = "solicitud_insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida,unidad_medida.abreviatura, unidad_medida.descripcion as nombre_unidad_medida, usuario.id_usuario, usuario.funcionario as nombre_completo  ";

			$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = solicitud_insumo.tipo');	
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = solicitud_insumo.unidad_medida');	
			$this->db->join('usuario', 'usuario.id_usuario = solicitud_insumo.usuario_solicitante');	
			$data['solicitud_insumo'] = $this->main->getListSelect('solicitud_insumo', $select_ins, array('descripcion'=>'ASC'));
			
			$data['solicitud_insumo'] = json_encode($data['solicitud_insumo']);
			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
			$data['estados_ap']  =	array('AP'=>'APROBADO', 'RC'=>'RECHAZADO');
			audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
			$this->load->view('insumos/solicitud_insumo', $data);
	}
	


	/**
	 * Listado de solicitudes de ingreso de insumo 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function nueva_solicitud()
	{
		
			

			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
			$data['estados_ap']  =	array('AP'=>'APROBADO', 'RC'=>'RECHAZADO');
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		$this->load->view('insumos/nueva_solicitud_insumo', $data);
	}
	


	/**
	 * Listado de solicitudes de ingreso de insumo 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function edit_solicitud()
	{
		
			$data['id_solicitud']=$this->input->post('id_solicitud');//$id_solicitud;

			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
			$data['estados_ap']  =	array('AP'=>'APROBADO', 'RC'=>'RECHAZADO');
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		$this->load->view('insumos/editar_solicitud_insumo', $data);
	}
	





	/**
	 * Registro de solicitudes de ingreso de insumo 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function registrar_solicitud()
	{
		//$solicitud =  $this->input->post('solicitud');

		$this->form_validation->set_rules('solicitud[descripcion]', lang('descripcion'), 'trim|required');		
		$this->form_validation->set_rules('solicitud[precio]', lang('precio'), 'trim|required');		
		$this->form_validation->set_rules('solicitud[unidad_medida]', lang('insumo.medida'), 'trim|required');
		$solicitud = array_map('strtoupper', $this->input->post('solicitud'));	
		if ($this->form_validation->run())
		{
		  
		/****cotizacion*** */
	
		//	$insumo = array_map('strtoupper', $this->input->post('insumo'));
		//	$cotizacion = array_map('strtoupper', $this->input->post('cotizacion'));
			$valido=  $this->input->post('valido');
			$propuesto_1=  $this->input->post('propuesto_1');
			$propuesto_2=  $this->input->post('propuesto_2');
		
			$cotizacion['estado']="AC";
			$log_insumo=null;
		
			//$nomb='cotizacion_valida_'.$cotizacion['id_log_insumo'];
		/* 	$cot_val=$this->input->post('id_cotizacion_ant_val');
			$cot_prop1=$this->input->post('id_cotizacion_ant_1');
			$cot_prop2=$this->input->post('id_cotizacion_ant_2'); */
		//	$select="cotizaciones.*";
			/*$fila =$this->main->getListSelect('cotizaciones', $select, array('id_cotizacion'=>'ASC'),array('id_log_insumo'=>$log_insumo, 
				'estado'=>'AC'));*/

					
				 if($_FILES['valido']['name']!=null)
					{
						$cot1 ="valido"; 
						$config['upload_path'] = "public/archivos/cotizaciones/";						
            			$config['file_name'] = 'cotizacion_valida_'.$_FILES['valido']['name'];
						//$config['allowed_types'] = 'pdf';
						$config['allowed_types'] = "*";
						$config['max_size'] = "6000";
						$config['max_width'] = "30000";
						$config['max_height'] = "30000";
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
							if (!$this->upload->do_upload($cot1)) {
									//*** ocurrio un error
								$data['uploadError'] = $this->upload->display_errors();
								$this->session->set_flashdata('alert', " No se  adjunto la cotizacion, no tiene formato PDF o el archivo tiene mayor tamaño que el permitido (tamano maximo permitido 4 mb");
								redirect('solicitud-insumo');
								/* echo $this->upload->display_errors();
								return; */
								} 
								else
								{	 
									$cot['archivo-1'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');									
									$data['uploadSuccess'] = $this->upload->data(); 
								}

					}else{
						$cot['archivo-1']=null;
					}


					if($_FILES['propuesto_1']['name']!=null)
					{
						$cot1 ="propuesto_1"; 
						$config['upload_path'] = "public/archivos/cotizaciones/";
						$config['file_name'] = 'cotizacion_propuesto1_'.$_FILES['propuesto_1']['name'];
						$config['allowed_types'] = 'pdf';
						//$config['allowed_types'] = "*";
						$config['max_size'] = "50000";
						$config['max_width'] = "30000";
						$config['max_height'] = "30000";
										   
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
							if (!$this->upload->do_upload($cot1)) {
									//*** ocurrio un error
								$data['uploadError'] = $this->upload->display_errors();
								$this->session->set_flashdata('alert', " No se  adjunto la cotizacion, no tiene formato PDF o el archivo tiene mayor tamaño que el permitido (tamano maximo permitido 4 mb");
								redirect('solicitud-insumo');
								/* echo $this->upload->display_errors();
								
								return; */
								} else
									{	 
										$cot['archivo-2'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');
										$data['uploadSuccess'] = $this->upload->data();
									 }

					}
					else{
						$cot['archivo-2']=null;
					}


					if($_FILES['propuesto_2']['name']!=null)
					{
						$cot1 ="propuesto_2"; 
						$config['upload_path'] = "public/archivos/cotizaciones/";
						$config['file_name'] = 'cotizacion_propuesto2_'.$_FILES['propuesto_2']['name'];
						$config['allowed_types'] = 'pdf';
						//$config['allowed_types'] = "*";
						$config['max_size'] = "50000";
						$config['max_width'] = "30000";
						$config['max_height'] = "30000";
										   
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
							if (!$this->upload->do_upload($cot1)) {
									//*** ocurrio un error
								$data['uploadError'] = $this->upload->display_errors();
								$this->session->set_flashdata('alert', " No se  adjunto la cotizacion, no tiene formato PDF o el archivo tiene mayor tamaño que el permitido (tamano maximo permitido 4 mb");
								redirect('solicitud-insumo');
								/* echo $this->upload->display_errors();
								return; */
								} else
									{	 
										$cot['archivo-3'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');
										$data['uploadSuccess'] = $this->upload->data();
									 }

					}else{
						$cot['archivo-3']=null;
					}
							    $solicitud['archivo']=$cot['archivo-1'];
								$solicitud['archivo1']=$cot['archivo-2'];
								$solicitud['archivo2']=$cot['archivo-3'];

						/* 	if(($cot['archivo-1']!=null))
							{ */

								$cotizacion['condicion']="VALIDO";
								$cotiz['estado']="DC";	
							//	$cotizacion['id_solicitud']=$id_sol;						
								//unlink($valido_ant);
								//$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_val));
								//$this->main->insert('cotizaciones',$cotizacion);
								$cotizacion['id_solicitud'] = $this->main->insert('solicitud_insumo', $solicitud,'solicitud_insumo_id_solicitud_seq');
								

						//	}
						
									/*fin archivos*/				

		/***cotizacion */
		$this->session->set_flashdata('success', lang('registro.solicitud'));
		audit("SE HA REGISTRADO LA SOLICITUD DE INSUMO ".$solicitud['descripcion']);
		redirect('solicitud-insumo');
			}
			else
			{
				$this->session->set_flashdata('alert', validation_errors());
				redirect('solicitud-insumo');
			}

	}

	
	public function editar_solicitud()
	{
		$solicitud =  $this->input->post('solicitud');
		$sol =  $this->input->post('sol');
		$coti =  $this->input->post('coti');
		$this->form_validation->set_rules('solicitud[descripcion]', lang('descripcion'), 'trim|required');		
		$this->form_validation->set_rules('solicitud[precio]', lang('precio'), 'trim|required');	
			
		//$this->form_validation->set_rules('solicitud[unidad_medida]', lang('insumo.medida'), 'trim|required');
		//$this->form_validation->set_rules('solicitud[tipo]', lang('insumo.tipo'), 'trim|required');
				if(!isset($solicitud['unidad_medida'])){$insumo['unidad_medida']=$sol['unidad_medida'];}
					else{
						$this->form_validation->set_rules('solicitud[unidad_medida]', lang('insumo.medida'), 'trim|required');
					}
				
		if ($this->form_validation->run())
		{
				
			/****cotizacion*** */
		/* 	$coti =  $this->input->post('coti');
			$coti['estado']="DC";
			 */
				
		
			if( $this->input->post('adj')=="SI"){


		
		//	$insumo = array_map('strtoupper', $this->input->post('insumo'));
		//	$cotizacion = array_map('strtoupper', $this->input->post('cotizacion'));
		$valido=  $this->input->post('valido');
		$propuesto_1=  $this->input->post('propuesto_1');
		$propuesto_2=  $this->input->post('propuesto_2');
		$log_insumo=null;
	
				
			 if($_FILES['valido']['name']!=null)
				{
					$cot1 ="valido"; 
					$config['upload_path'] = "public/archivos/cotizaciones/";						
					$config['file_name'] = 'cotizacion_valida_'.$_FILES['valido']['name'];
					$config['allowed_types'] = 'pdf';
					//$config['allowed_types'] = "*";
					$config['max_size'] = "50000";
					$config['max_width'] = "30000";
					$config['max_height'] = "30000";
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
						if (!$this->upload->do_upload($cot1)) {
								//*** ocurrio un error
							$data['uploadError'] = $this->upload->display_errors();
							$this->session->set_flashdata('alert', " No se  adjunto la cotizacion, no tiene formato PDF o el archivo tiene mayor tamaño que el permitido (tamano maximo permitido 4 mb");
								redirect('solicitud-insumo');
							/* echo $this->upload->display_errors();
							return; */
							} 
							else
							{	 
								$cot['archivo-1'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');									
								$data['uploadSuccess'] = $this->upload->data(); 
							}

				}else{
					$cot['archivo-1']=null;
				}


				if($_FILES['propuesto_1']['name']!=null)
				{
					$cot1 ="propuesto_1"; 
					$config['upload_path'] = "public/archivos/cotizaciones/";
					$config['file_name'] = 'cotizacion_propuesto1_'.$_FILES['propuesto_1']['name'];
					$config['allowed_types'] = 'pdf';
					//$config['allowed_types'] = "*";
					$config['max_size'] = "50000";
					$config['max_width'] = "30000";
					$config['max_height'] = "30000";
									   
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
						if (!$this->upload->do_upload($cot1)) {
								//*** ocurrio un error
							$data['uploadError'] = $this->upload->display_errors();
							$this->session->set_flashdata('alert', " No se  adjunto la cotizacion, no tiene formato PDF o el archivo tiene mayor tamaño que el permitido (tamano maximo permitido 4 mb");
								redirect('solicitud-insumo');
							/* echo $this->upload->display_errors();
							
							return; */
							} else
								{	 
									$cot['archivo-2'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');
									$data['uploadSuccess'] = $this->upload->data();
								 }

				}
				else{
					$cot['archivo-2']=null;
				}


				if($_FILES['propuesto_2']['name']!=null)
				{
					$cot1 ="propuesto_2"; 
					$config['upload_path'] = "public/archivos/cotizaciones/";
					$config['file_name'] = 'cotizacion_propuesto2_'.$_FILES['propuesto_2']['name'];
					$config['allowed_types'] = 'pdf';
					//$config['allowed_types'] = "*";
					$config['max_size'] = "50000";
					$config['max_width'] = "30000";
					$config['max_height'] = "30000";
									   
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
						if (!$this->upload->do_upload($cot1)) {
								//*** ocurrio un error
							$data['uploadError'] = $this->upload->display_errors();
							$this->session->set_flashdata('alert', " No se  adjunto la cotizacion, no tiene formato PDF o el archivo tiene mayor tamaño que el permitido (tamano maximo permitido 4 mb");
								redirect('solicitud-insumo');
							/* echo $this->upload->display_errors();
							return; */
							} else
								{	 
									$cot['archivo-3'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');
									$data['uploadSuccess'] = $this->upload->data();
								 }

				}else{
					$cot['archivo-3']=null;
				}
							$solicitud['archivo']=$cot['archivo-1'];
							$solicitud['archivo1']=$cot['archivo-2'];
							$solicitud['archivo2']=$cot['archivo-3'];
							$solicitud['fecha']=Date ('d-m-Y h:m');
							$solicitud['ultima_modificacion']= Date ('d-m-Y h:m');
							$cotiz['id_solicitud']=$this->input->post('id_solicitud');
							$cotiz['archivo']=$coti['arch'];
							$cotiz['archivo1']=$coti['arch1'];
							$cotiz['archivo2']=$coti['arch2'];
							$cotiz['fecha']=Date ('d-m-Y h:m');
							$cotiz['estado']="DC";
							if(($cotiz['archivo']!=null )||($cotiz['archivo']!="" )){
								$this->main->insert('cotizaciones',$cotiz);
							}
							
			}
					
	/***cotizacion */
			
			
			
			
		    	$this->main->update('solicitud_insumo', $solicitud, array('id_solicitud'=>$this->input->post('id_solicitud')));
      			$this->session->set_flashdata('success', lang('registro.solicitud'));
      			audit("SE HA REGISTRADO LA SOLICITUD DE INSUMO ".$this->input->post('id_solicitud'));
      			redirect('solicitud-insumo');
      	}
		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('solicitud-insumo');
		}
	}


	/**
	 * Listado de solicitudes de ingreso de insumo pendientes 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function gestionar_solicitud()
	{
		$select_ins = "solicitud_insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, usuario.id_usuario, usuario.funcionario as nombre_completo  ";

			$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = solicitud_insumo.tipo');	
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = solicitud_insumo.unidad_medida');	
			$this->db->join('usuario', 'usuario.id_usuario = solicitud_insumo.usuario_solicitante');	
			$data['solicitud_insumo'] = $this->main->getListSelect('solicitud_insumo', $select_ins, array('estado_aprobacion'=>'ASC'));
			

			$tipo = $this->main->getListSelect('tipo_insumo','id_tipo, descripcion',array('id_tipo'=>'DESC'));
			$data['dropdown_tipo'] = $this->main->dropdown($tipo, 'Seleccionar');
			$medida = $this->main->getListSelect('unidad_medida','id_unidad_medida, descripcion',array('id_unidad_medida'=>'DESC'));
			$data['dropdown_medida'] = $this->main->dropdown($medida, 'Seleccionar');
			$data['estados_ap']  =	array('AP'=>'APROBADO', 'RC'=>'RECHAZADO');
			audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
			$this->load->view('insumos/gestion_solicitud', $data);
	}


	/**
	 * Listado de solicitudes de ingreso de insumo pendientes 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function registrar_condicion_solicitud()
	{
			$sol =  $this->input->post('sol');
			$solicitud = array_map('strtoupper', $this->input->post('solicitud'));
			
				if(!isset($solicitud['unidad_medida'])){$solicitud['unidad_medida']=$sol['unidad_medida'];}
					else{
						$this->form_validation->set_rules('solicitud[unidad_medida]', lang('insumo.medida'), 'trim|required');
					}
				if($sol['estado_aprobacion'] =="AP")
					{	$estado="APROBADO";
						$solicitud['estado']="AC";
						$solicitud['fecha']=$sol['fecha_aprobacion'];
						$solicitud['usuario']=$sol['usuario_aprobacion'];
						$solicitud['solicitud']=$this->input->post('id_solicitud');
						//$solicitud['solicitud']=$this->input->post('id_solicitud');
						
						
						$insumo = $this->main->getField('insumo', 'id_insumo', array('descripcion'=>$solicitud['descripcion'],'estado'=>'AC'));

							if($insumo){
								$this->session->set_flashdata('warning', lang('registro.duplicado'));	
      							redirect('gestion-solicitud');
							}
						else{
							$id_sol=$this->main->insert('insumo', $solicitud);
							audit("SE HA REGISTRADO EL INSUMO CORRESPONDIENTE A LA SOLICITUD DE INSUMO ".$this->input->post('id_solicitud'));
						
								$log['descripcion']=$solicitud['descripcion'];
								$log['id_insumo']=$id_sol;
								$log['precio']=$solicitud['precio'];
								//$log['tipo']=$solicitud['tipo'];
								$log['unidad_medida']=$solicitud['unidad_medida'];
								$log['accion']="RG";
								$log['usuario']=$sol['usuario_aprobacion'];
								$log['fecha']=$sol['fecha_aprobacion'];

								$id_in=$this->main->insert('log_insumo', $log);
		      					

      						}


				 } else{ $estado="RECHAZADO";}

				 print_r($sol['estado_aprobacion']);
				 $this->main->update('solicitud_insumo', $sol, array('id_solicitud'=>$this->input->post('id_solicitud')));
      			$this->session->set_flashdata('success', lang('gestionar.solicitud'));
      			audit("SE HA ". $estado." LA SOLICITUD DE INSUMO ".$this->input->post('id_solicitud'));
      			redirect('gestion-solicitud');
      	
	}


	public function revertir_solicitud()
	{
			
			$solicitud = array_map('strtoupper', $this->input->post('solicitud'));
			$sol = array_map('strtoupper', $this->input->post('sol'));
				if($solicitud['estado_aprobacion'] =="AP")
					{	$estado="APROBADO";
						$insumo['estado']="DC";
						$est_sol['estado_aprobacion']="PD";
						$est_sol['notificacion']="";
						$est_sol['observacion']=$solicitud['observacion'];
						$ins = $this->main->getField('insumo', 'id_insumo', array('solicitud'=>$this->input->post('id_solicitud'), 'estado'=>'AC'));
						if($ins){
							$this->main->update('insumo', $insumo, array('id_insumo'=>$ins));
      						audit("SE HA REVERTIDO EL REGISTRO DEL INSUMO CORRESPONDIENTE A LA APROBACION O RECHAZO DE LA SOLICITUD  DEL INSUMO".$ins);	
							 	$log['descripcion']=$solicitud['descripcion'];
								$log['id_insumo']=$ins;
								$log['precio']=$solicitud['precio'];
								//$log['tipo']=$solicitud['tipo'];
								$log['unidad_medida']=$solicitud['unidad_medida'];
								$log['accion']="RV";
								$log['usuario']=$solicitud['usuario_rev'];
								$log['fecha']=$sol['fecha_rev'];

								$id_in=$this->main->insert('log_insumo', $log);

							}



      					$this->main->update('solicitud_insumo', $est_sol, array('id_solicitud'=>$this->input->post('id_solicitud')));
      					audit("SE HA REVERTIDO LA SOLICITUD  DEL INSUMO".$ins);	


				 } else{ $estado="RECHAZADO";
				 		 $est_sol['estado_aprobacion']="PD";
						 $est_sol['observacion']=$solicitud['observacion'];}
				 $this->main->update('solicitud_insumo', $est_sol, array('id_solicitud'=>$this->input->post('id_solicitud')));
      			$this->session->set_flashdata('success', lang('gestionar.solicitud'));
      			audit("SE HA REVERTIDO LA SOLICITUD DE INSUMO ".$ins);
      			redirect('gestion-solicitud');
      	
	}



public function revertir_solicitud_ind()
	{
			
			$solicitud = array_map('strtoupper', $this->input->post('solicitud'));
			$sol = array_map('strtoupper', $this->input->post('sol'));
				if($solicitud['estado_aprobacion'] =="AP")
					{	$estado="APROBADO";
						$insumo['estado']="DC";
						$est_sol['estado_aprobacion']="PD";
						$est_sol['notificacion']="";
						$est_sol['observacion']=$solicitud['observacion'];
						$ins = $this->main->getField('insumo', 'id_insumo', array('solicitud'=>$this->input->post('id_solicitud'), 'estado'=>'AC'));
						$this->main->update('insumo', $insumo, array('id_insumo'=>$ins));
      					audit("SE HA REVERTIDO LA SOLICITUD  DEL INSUMO".$ins);	

      						 	$log['descripcion']=$solicitud['descripcion'];
								$log['id_insumo']=$ins;
								$log['precio']=$solicitud['precio'];
								//$log['tipo']=$solicitud['tipo'];
								$log['unidad_medida']=$solicitud['unidad_medida'];
								$log['accion']="RV";
								$log['usuario']=$solicitud['usuario_rev'];
								$log['fecha']=$sol['fecha_rev'];

								$id_in=$this->main->insert('log_insumo', $log);




      					$this->main->update('solicitud_insumo', $est_sol, array('id_solicitud'=>$this->input->post('id_solicitud')));
      					audit("SE HA REVERTIDO LA SOLICITUD  DEL INSUMO".$ins);	


				 } else{ $estado="RECHAZADO";
				 		 $est_sol['estado_aprobacion']="PD";
						 $est_sol['observacion']=$solicitud['observacion'];}
				 $this->main->update('solicitud_insumo', $est_sol, array('id_solicitud'=>$this->input->post('id_solicitud')));
      			$this->session->set_flashdata('success', lang('gestionar.solicitud'));
      			audit("SE HA REVERTIDO LA SOLICITUD DE INSUMO ".$ins);
      			redirect('insumo/index_rev');
      	
	}

	// reportes insumos
	public function lista_insumo_pdf(){
			$select_ins = "insumo.*, 
			tipo_insumo.id_tipo,
			tipo_insumo.descripcion as nombre_tipo,
			unidad_medida.id_unidad_medida,
			unidad_medida.abreviatura,
			unidad_medida.descripcion as nombre_unidad_medida ";

			$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = insumo.tipo');	
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');	
			$data['insumo'] = $this->main->getListSelect('insumo', $select_ins, array('tipo'=>'ASC', 'descripcion'=>'ASC'), array( 'insumo.estado'.'!='=>'DP'));
		
			
			$this->load->view('insumos/reporte_insumos_pdf', $data);
	}


	/**
	 *  Cotizaciones
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function cotizaciones()
		{
			$this->form_validation->set_rules('valido', lang('cotizacion'), 'trim|required');	
			$insumo = array_map('strtoupper', $this->input->post('insumo'));
			$cotizacion = array_map('strtoupper', $this->input->post('cotizacion'));
			$valido=  $this->input->post('valido');
			$propuesto_1=  $this->input->post('propuesto_1');
			$propuesto_2=  $this->input->post('propuesto_2');
			$propuesto_ant_1=$this->input->post('propuesto_ant_1');
			$propuesto_ant_2=$this->input->post('propuesto_ant_2');
			$valido_ant=$this->input->post('valido_ant');
			$cotizacion['estado']="AC";
			$log_insumo=null;
			//$nomb='cotizacion_valida_'.$cotizacion['id_log_insumo'];
			$cot_val=$this->input->post('id_cotizacion_ant_val');
			$cot_prop1=$this->input->post('id_cotizacion_ant_1');
			$cot_prop2=$this->input->post('id_cotizacion_ant_2');
			$select="cotizaciones.*";
			/*$fila =$this->main->getListSelect('cotizaciones', $select, array('id_cotizacion'=>'ASC'),array('id_log_insumo'=>$log_insumo, 
				'estado'=>'AC'));*/

					
				 if($_FILES['valido']['name']!=null)
					{
						$cot1 ="valido"; 
						$config['upload_path'] = "public/archivos/cotizaciones/";						
            			$config['file_name'] = 'cotizacion_valida_'.$_FILES['valido']['name'];
						$config['allowed_types'] = "jpg|png|jpeg|pdf|doc|docx|odt";
						//$config['allowed_types'] = "*";
						$config['max_size'] = "50000";
						$config['max_width'] = "30000";
						$config['max_height'] = "30000";

						
						
							

									   
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
							if (!$this->upload->do_upload($cot1)) {
									//*** ocurrio un error
								$data['uploadError'] = $this->upload->display_errors();
								echo $this->upload->display_errors();
								return;
								} 
								else
								{	 
									$cot['archivo-1'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');									
									$data['uploadSuccess'] = $this->upload->data(); 
								}

					}else{
						$cot['archivo-1']=null;
					}


					if($_FILES['propuesto_1']['name']!=null)
					{
						$cot1 ="propuesto_1"; 
						$config['upload_path'] = "public/archivos/cotizaciones/";
						$config['file_name'] = 'cotizacion_propuesto1_'.$_FILES['propuesto_1']['name'];
						$config['allowed_types'] = "jpg|png|jpeg|pdf|doc|docx|odt";
						//$config['allowed_types'] = "*";
						$config['max_size'] = "50000";
						$config['max_width'] = "30000";
						$config['max_height'] = "30000";
										   
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
							if (!$this->upload->do_upload($cot1)) {
									//*** ocurrio un error
								$data['uploadError'] = $this->upload->display_errors();
								echo $this->upload->display_errors();
								
								return;
								} else
									{	 
										$cot['archivo-2'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');
										$data['uploadSuccess'] = $this->upload->data();
									 }

					}
					else{
						$cot['archivo-2']=null;
					}


					if($_FILES['propuesto_2']['name']!=null)
					{
						$cot1 ="propuesto_2"; 
						$config['upload_path'] = "public/archivos/cotizaciones/";
						$config['file_name'] = 'cotizacion_propuesto2_'.$_FILES['propuesto_2']['name'];
						$config['allowed_types'] = "jpg|png|jpeg|pdf|doc|docx|odt";
						//$config['allowed_types'] = "*";
						$config['max_size'] = "50000";
						$config['max_width'] = "30000";
						$config['max_height'] = "30000";
										   
						$this->load->library('upload', $config);
						$this->upload->initialize($config);
							if (!$this->upload->do_upload($cot1)) {
									//*** ocurrio un error
								$data['uploadError'] = $this->upload->display_errors();
								echo $this->upload->display_errors();
								return;
								} else
									{	 
										$cot['archivo-3'] = "public/archivos/cotizaciones/".$this->upload->data('file_name');
										$data['uploadSuccess'] = $this->upload->data();
									 }

					}else{
						$cot['archivo-3']=null;
					}
							    $cotizacion['archivo']=$cot['archivo-1'];
								$cotizacion['archivo1']=$cot['archivo-2'];
								$cotizacion['archivo2']=$cot['archivo-3'];

							if(($cot['archivo-1']!=null)&&($cot_val!=null))
							{

								$cotizacion['condicion']="VALIDO";
								$cotiz['estado']="DC";							
								//unlink($valido_ant);
								$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_val));
								$this->main->insert('cotizaciones',$cotizacion);

							}else if(($cot['archivo-1']!=null)&&($cot_val==null)){
								//	$cotizacion['archivo1']=$cot['archivo-1'];
									$cotizacion['condicion']="VALIDO";
									$cotizacion['estado']="AC";
									$this->main->insert('cotizaciones',$cotizacion);
								}
							/*else if(($cot['archivo-1']==null)&&($cot_val!=null)){	$cotiz['estado']="DC";							
										$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_val));
									}*/

						/*	if(($cot['archivo-2']!=null)&&($cot_prop1!=null))
							{
								$cotizacion['archivo']=$cot['archivo-2'];
								$cotizacion['condicion']="PROPUESTO";
								$cotiz['estado']="DC";	
								$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_prop1));
								$this->main->insert('cotizaciones',$cotizacion);

							}else if(($cot['archivo-2']!=null)&&($cot_prop1==null)){
									$cotizacion['archivo2']=$cot['archivo-2'];
									$cotizacion['condicion']="PROPUESTO";
									$this->main->insert('cotizaciones',$cotizacion);
								}
								else if(($cot['archivo-2']==null)&&($cot_prop1!=null)){	$cotiz['estado']="DC";					///	unlink($propuesto_ant_1);	
										$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_prop1));
									}
							
							if(($cot['archivo-3']!=null)&&($cot_prop2!=null))
							{
								$cotizacion['archivo']=$cot['archivo-3'];
								$cotizacion['condicion']="PROPUESTO";
								$cotiz['estado']="DC";
								$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_prop2));
								$this->main->insert('cotizaciones',$cotizacion);

							}else if(($cot['archivo-3']!=null)&&($cot_prop2==null)){
									$cotizacion['archivo']=$cot['archivo-3'];
									$cotizacion['condicion']="PROPUESTO";
									$this->main->insert('cotizaciones',$cotizacion);
								}
								else if(($cot['archivo-3']==null)&&($cot_prop2!=null)){	$cotiz['estado']="DC";						//unlink($propuesto_ant_2);	
										$this->main->update('cotizaciones',$cotiz, array('id_cotizacion'=>$cot_prop2));
									}
						*/			
							
					
			

		/*fin archivos*/
		
				

      			$this->session->set_flashdata('success', lang('registro.cotizacion'));

      			audit("SE HA REGISTRADO LA COTIZACION ".$cotizacion['id_log_insumo']);

      			redirect('insumo');
		
	}

	public function actualizar_precios($insumo){
		$sql=" item_insumo.id_item,item_insumo.id_insumo,item_insumo.cantidad";
		$item_insumo = $this->main->getListSelect('item_insumo',$sql, array('id_item'=>'ASC'), array( 'item_insumo.estado'.'!='=>'DP', 'id_insumo'=>$insumo),null,null,null, array('id_item', 'id_insumo', 'cantidad'));
	// echo "<pre>";
	// 		print_r($item_insumo);
			
	// 		echo "</pre>";
	// 		die();

		for($i=0; $i<count($item_insumo); $i++){
			$item=$item_insumo[$i]->id_item;
			$acum=0;

			$sql=" item_insumo.id_item,item_insumo.id_insumo,item_insumo.cantidad, insumo.precio";
			$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo' );	
		    $item_insumo_1 = $this->main->getListSelect('item_insumo',$sql, array('id_item'=>'ASC'), array( 'item_insumo.estado'.'!='=>'DP','id_item'=>$item),null,null,null, array('id_item', 'item_insumo.id_insumo', 'cantidad','insumo.precio'));
			for($j=0; $j<count($item_insumo_1); $j++){
				$acum+=($item_insumo_1[$j]->cantidad * $item_insumo_1[$j]->precio);

			}
			$it['precio']= $acum;
			$this->main->update('item', $it, array('id_item'=>$item));


			//calcular el total final del item

			// $select = 'item_insumo.*, insumo.id_insumo, insumo.precio';
			// $this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo' );	
			// $item_insumo = $this->main->getListSelect('item_insumo', $select,null,  array('id_item'=>$item['id_item'],'item_insumo.estado'=>'AC'));
			//  $subtotal_item=0;
			// $monto_total_item=0;
			// foreach($item_insumo as $x){
			// 	$subtotal_item=$x->cantidad *$x->precio;
			// 	$monto_total_item+=$subtotal_item;
			// }
			
		}


	}

	public function ver_historial_insumo(){
		$id_ins=$this->input->post('id_insumo');		
		$select="SELECT  * , tipo_insumo.descripcion as tipo_insumo
		FROM  historial_insumo		
		JOIN tipo_insumo ON tipo_insumo.id_tipo = historial_insumo.tipo
		WHERE historial_insumo.estado = 'AC' and historial_insumo.id_insumo= $id_ins";	
		$historial['historial'] = $this->db->query($select)->result();
		
		// print_r($historial);
		// die();
		
		$this->load->view('insumos/reporte_logs_pdf', $historial);
	}
}
