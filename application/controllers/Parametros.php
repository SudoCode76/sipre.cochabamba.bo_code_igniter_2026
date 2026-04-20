<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parametros extends CI_Controller {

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
		// print_r($rol);
		// die();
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


		$select_usr = "usuario.*, unidad. descripcion as nombre_unidad ";

		$unidad_usuarios = $this->main->getListSelect('usuario', $select_usr, null, null, null, null, array('usuario'=>'unidad'), 'unidad.nombre_unidad');

				
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		$this->load->view('administrador/index', $data);
	}


	/**
	 * Listado de tipo insumo del sistema
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function tipoinsumo()
	{
		$select_usr = 'tipo_insumo.*';
		$data['tipoinsumo'] = $this->main->getListSelect('tipo_insumo', $select_usr, array('id_tipo'=>'DESC', ), null, null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS TIPOD DE INSUMO");

		$this->load->view('insumos/tipo_insumo', $data);
	}
	
	/**
	 * Listado de unidad de medida del sistema
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function unidad_medida()
	{
		$select_unid = 'unidad_medida.*';
		$data['unidad_medida'] = $this->main->getListSelect('unidad_medida', $select_unid, array('id_unidad_medida'=>'DESC', ),  array('estado'.'!='=>'DP'), null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		//$data['estados'] = $this->main->dropdown($estados);

		audit("SE HA LISTADO LOS TIPO  DE INSUMO");

		$this->load->view('parametros/unidad_medida', $data);
	}

	public function grupos()
	{
		$select_gr = 'grupo.*';
		$data['grupo'] = $this->main->getListSelect('grupo', $select_gr, array('id_grupo'=>'ASC', ), array('estado'.'!='=>'DP'), null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS GRUPOS");

		$this->load->view('parametros/grupos', $data);
	}


/**
	 * Listado de sub
 
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function subgrupos()
	{
		$select = 'sub_grupo.*, grupo.id_grupo, grupo.nombre_grupo';
		$this->db->join('grupo', 'grupo.id_grupo = sub_grupo.id_grupo');
		$data['subgrupo'] = $this->main->getListSelect('sub_grupo', $select, array('id_subgrupo'=>'ASC', ), array('sub_grupo.estado'.'!='=>'DP'), null, null);

		$grupos = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupos'] = $this->main->dropdown($grupos, 'SELECCIONAR');


		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS GRUPOS");

		$this->load->view('parametros/subgrupos', $data);
	}








/**
	 * Listado % de calculo
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function porcentaje_calculo()
	{
		$select = 'porcentaje_calculo.*';
		$data['porcentaje'] = $this->main->getListSelect('porcentaje_calculo', $select, array('id_porcentaje'=>'DESC', ), null, null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS PORCENTAJES DE CALCULO");

		$this->load->view('parametros/porcentaje_calculo', $data);
	}
	//upre
	public function porcentaje_calculo_upre()
	{
		$select = 'porcentaje_calculo_upre.*';
		$data['porcentaje'] = $this->main->getListSelect('porcentaje_calculo_upre', $select, array('id_porcentaje'=>'DESC', ), null, null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS PORCENTAJES DE CALCULO");

		$this->load->view('parametros/porcentaje_calculo_upre', $data);
	}

		//fps
	public function porcentaje_calculo_fps()
	{
		$select = 'porcentaje_calculo_fps.*';
		$data['porcentaje'] = $this->main->getListSelect('porcentaje_calculo_fps', $select, array('id_porcentaje'=>'DESC', ), null, null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS PORCENTAJES DE CALCULO");

		$this->load->view('parametros/porcentaje_calculo_fps', $data);
	}

	//fndr
	public function porcentaje_calculo_fndr()
	{
		$select = 'porcentaje_calculo_fndr.*';
		$data['porcentaje'] = $this->main->getListSelect('porcentaje_calculo_fndr', $select, array('id_porcentaje'=>'DESC', ), null, null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS PORCENTAJES DE CALCULO");

		$this->load->view('parametros/porcentaje_calculo_fndr', $data);
	}


// obras
// 
	public function porcentaje_calculo_obras()
		{
			$select = 'porcentaje_calculo_obras.*';
			$data['porcentaje'] = $this->main->getListSelect('porcentaje_calculo_obras', $select, array('id_porcentaje'=>'DESC', ), null, null, null);

			$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

			audit("SE HA LISTADO LOS PORCENTAJES DE CALCULO");

			$this->load->view('parametros/porcentaje_calculo_obras', $data);
		}

		// proman
// 
	public function porcentaje_calculo_proman()
	{
		$select = 'porcentaje_calculo_proman.*';
		$data['porcentaje'] = $this->main->getListSelect('porcentaje_calculo_proman', $select, array('id_porcentaje'=>'DESC', ), null, null, null);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS PORCENTAJES DE CALCULO");

		$this->load->view('parametros/porcentaje_calculo_proman', $data);
	}

	public function registro_tipoinsumo()
	{
		$tipoinsumo = $this->input->post('tipoinsumo');
		$tipoinsumo['descripcion']=trim($tipoinsumo['descripcion']);
		
		$this->form_validation->set_rules('tipoinsumo[descripcion]', lang('nombre.tipoinsumo'), 'trim|required');
		
		$this->form_validation->set_rules('tipoinsumo[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{
			$existe_tipo = $this->main->total('tipo_insumo', array('descripcion'=>$tipoinsumo['descripcion']));
			if($existe_tipo){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL TIPO DE INSUMO ".$tipoinsumo['descripcion']);
      			redirect('tipo-insumo');
			}
			else{
				$this->main->insert('tipo_insumo', $tipoinsumo);

      			$this->session->set_flashdata('success', lang('registro.tipoinsumo'));

      			audit("SE HA REGISTRADO EL TIPO DE INSUMO ".$tipoinsumo['descripcion']);

      			redirect('tipo-insumo');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('tipo-insumo');
		}
	}

	/**
	 *  Edita y Actualiza un tipo de insumo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_tipoinsumo()
	{ 
			$tipoinsumo =  $this->input->post('tipoinsumo');
			$descripcion_ant = $this->input->post('descripcion_ant');	
			$this->form_validation->set_rules('tipoinsumo[descripcion]', lang('nombre.tipoinsumo'), 'trim|required');
			$this->form_validation->set_rules('tipoinsumo[estado]', lang('estado'), 'trim|required');

   			// echo "entra".$descripcion_ant;
				$tipoinsumo['descripcion']=trim($tipoinsumo['descripcion']);
				//print_r($tipoinsumo);
				//die();
		if ($this->form_validation->run())
		{	
			
			if(	$descripcion_ant!=$tipoinsumo['descripcion']){
				$existe_tipo = $this->main->total('tipo_insumo', array('descripcion'=>$tipoinsumo['descripcion']));
				echo "----".$existe_tipo;
				if($existe_tipo){
					$this->session->set_flashdata('warning', lang('registro.duplicado'));
					  audit("SE HA REGISTRADO EL TIPO DE INSUMO ".$tipoinsumo['descripcion']);
					  redirect('tipo-insumo');
					
					}else{
						$this->main->update('tipo_insumo', $tipoinsumo, array('id_tipo'=>$this->input->post('id_tipo')));

			      		$this->session->set_flashdata('info', lang('actualizado.tipoinsumo'));

			      		audit("SE HA EDITADO EL TIPO DE INSUMO".$tipoinsumo['descripcion']);

			      		redirect('tipo-insumo');
			      		}
				}
				else
				{	
					$this->main->update('tipo_insumo', $tipoinsumo, array('id_tipo'=>$this->input->post('id_tipo')));

			      	$this->session->set_flashdata('info', lang('actualizado.tipoinsumo'));

			      		audit("SE HA EDITADO EL TIPO DE INSUMO".$tipoinsumo['descripcion']);
					$this->session->set_flashdata('alert', validation_errors());

					redirect('tipo-insumo');
				}
			}
		else
		{
			$this->session->set_flashdata('alert', validation_errors());

			redirect('tipo-insumo');
		}
	}

	/**
	 *  Registra y Actualiza un unidad de medida
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function registrar_unidad_medida()
	{
		$unidad_medida = $this->input->post('unidad_medida');
		$unidad_med = $this->input->post('unidad_med');
		$abr=$this->input->post('abr');
		$this->form_validation->set_rules('unidad_med', lang('nombre.unidadmedida'), 'trim|required');
		$this->form_validation->set_rules('abr', lang('nombre.unidadmedida'), 'trim|required');
		$this->form_validation->set_rules('unidad_medida[estado]', lang('estado'), 'trim|required');
		$unidad_medida['estado']=strtoupper($unidad_medida['estado']);
		$unidad_medida['descripcion']=$unidad_med;
		$unidad_medida['abreviatura']=$abr;
		
		$a=0;
		$b=0;
		if ($this->form_validation->run())
		{
					
			$existe_unidadm = $this->main->total('unidad_medida', array('descripcion'=>$unidad_med, 'estado'.'!='=>'DP'));
						
				if($existe_unidadm){ $a=1;	}
						
			$existe_abr = $this->main->total('unidad_medida', array('abreviatura'=>$abr,  'estado'.'!='=>'DP'));
				if($existe_abr){ $b=1; }			
						

				if($a==0 && $b==0){
			
					$this->main->insert('unidad_medida', $unidad_medida);

	      			$this->session->set_flashdata('success', lang('registro.unidadmedida'));

	      			audit("SE HA REGISTRADO LA UNIDAD DE MEDIDA ".$unidad_med);

	      			redirect('unidad-de-medida');
      			}
      			else{
						$this->session->set_flashdata('warning', lang('registro.duplicado'));
						redirect('unidad-de-medida');
						
			      		}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('unidad-de-medida');
		}
	}

	/**
	 *  Edita y Actualiza un tipo de insumo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_unidad_medida()
	{
	
		$unidad_medida = $this->input->post('unidad_medida');
		$unidad_med = $this->input->post('unidad_med');
		$unidad_med_ant = $this->input->post('unidad_med_ant');
		$abr = $this->input->post('abr');
		$abr_ant = $this->input->post('abr_ant');
		
		$this->form_validation->set_rules('unidad_med', lang('nombre.unidadmedida'), 'trim|required');
		
		$this->form_validation->set_rules('unidad_medida[estado]', lang('estado'), 'trim|required');

		$unidad_medida['estado']=strtoupper($unidad_medida['estado']);
		$unidad_medida['descripcion']=$unidad_med;
		$unidad_medida['abreviatura']=$abr;

		$a=0;
		$b=0;
		if ($this->form_validation->run())
		{
					if($unidad_med !=$unidad_med_ant){
						$existe_unidadm = $this->main->total('unidad_medida', array('descripcion'=>$unidad_med, 'estado'.'!='=>'DP'));
						
							if($existe_unidadm){
								$a=1;
								
								}
						}
						if($abr !=$abr_ant){
						$existe_abr = $this->main->total('unidad_medida', array('abreviatura'=>$abr, 'estado'.'!='=>'DP'));
							if($existe_abr){
								$b=1;
							
							 }			
						}

						if($a==0 && $b==0){
							$this->main->update('unidad_medida', $unidad_medida, array('id_unidad_medida'=>$this->input->post('id_unidad_medida')));

			      		$this->session->set_flashdata('info', lang('actualizado.unidad_medida'));

			      		audit("SE HA EDITADO UNA UNIDAD DE MEDIDA".$unidad_med);

			      		redirect('unidad-de-medida');


						}
						
					else{
							$this->session->set_flashdata('warning', lang('registro.duplicado'));
							    redirect('unidad-de-medida');
						
			      		}
		}

		

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('unidad-de-medida');
		}
	}

		public function eliminar_unidad_medida()
		{		
			$unidad_medida = $this->input->post('id_unidad_medida');
			$nombre_unidad_medida = $this->input->post('nombre_unidad_medida');
			
			$unidad_med['estado']='DP';
			$cod_auth=$this->input->post('autorizacion');

			$existe_autorizacion = $this->main->total('autorizaciones', array('id_elemento'=>$unidad_medida, 'nro_autorizacion'=>$cod_auth, 'tabla'=>'unidad_medida','estado'=>'AP'));		
		
			$existe_unidadm = $this->main->total('insumo', array('unidad_medida'=>$unidad_medida, 'estado'=>'AC'));
			$existe_unidadm_item = $this->main->total('item', array('id_unidad'=>$unidad_medida, 'estado'=>'AC'));
						
				
					if(((!$existe_unidadm)||(!$existe_unidadm_item)) && ($existe_autorizacion))
					{
					
					  $this->main->update('unidad_medida', $unidad_med, array('id_unidad_medida'=>$this->input->post('id_unidad_medida')));

					  $this->session->set_flashdata('info', lang('eliminado'));

					  audit("SE HA ELIMINADO LA UNIDAD DE MEDIDA".$nombre_unidad_medida." USUARIO ACTIVO ".$this->session->userdata('usuario')->funcionario);
			      	redirect('unidad-de-medida');
						      			
						 }     		
					else{		
							$this->session->set_flashdata('alert', lang('noeliminado'));
							redirect('unidad-de-medida');
						}
							

				}


	public function registrar_grupo()
	{
		$grupo = $this->input->post('grupo');

		$this->form_validation->set_rules('grupo[codigo_grupo]', lang('id_grupo'), 'trim|required');		
		$this->form_validation->set_rules('grupo[nombre_grupo]', lang('descripcion'), 'trim|required');		
		$this->form_validation->set_rules('grupo[estado]', lang('estado'), 'trim|required');

		$existe_grupo = $this->main->total('grupo', array('codigo_grupo'=>$grupo['codigo_grupo'], 'estado'.'!='=>'DP'));
		
		$existe_ngrupo = $this->main->total('grupo', array('nombre_grupo'=>$grupo['nombre_grupo'], 'estado'.'!='=>'DP'));
			
			
		
		if ($this->form_validation->run())
		{
			
			if(($existe_grupo)||($existe_ngrupo)){ 
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL GRUPO ".$grupo['id_grupo']);
      			redirect('grupo');
			}
			else{  
				$this->main->insert('grupo', $grupo);

      			$this->session->set_flashdata('success', lang('registro.grupo'));

      			audit("SE HA REGISTRADO EL GRUPO ".$grupo['id_grupo']." USUARIO ".$this->session->userdata('usuario')->id_usuario);

      			redirect('grupo');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('grupo');
		}
	}

	/**
	 *  Edita y Actualiza un grupos
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_grupo()
	{		
		$grupo = array_map('strtoupper', $this->input->post('grupo'));
		$id_grupo_tbl=$this->input->post('id_grupo_tbl');
		$nombre_grupo_ant=$this->input->post('nombre_grupo_ant');
		$this->form_validation->set_rules('grupo[nombre_grupo]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('grupo[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo_grupo');
		$cod_a=$this->input->post('codigo_ant');


		
		   if(($this->input->post('nombre_grupo_ant'))!==($grupo['nombre_grupo'])){			 
				$existe_ngrupo = $this->main->total('grupo', array('nombre_grupo'=>$grupo['nombre_grupo'], 'estado'.'!='=>'DP'));			
				}

		 if($cod_a!==$cod_n){
			$existe_codigogrupo = $this->main->total('grupo', array('codigo_grupo'=>$cod_n, 'estado'.'!='=>'DP'));
		}



					


				if ($this->form_validation->run())
				{
						if($existe_grupo || $existe_codigogrupo){  
							$this->session->set_flashdata('warning', lang('registro.duplicado'));
				      			audit("SE HA REGISTRADO EL GRUPO ".$grupo['id_grupo']);
				      			redirect('grupo');
							}
							else{ 
							$grupo['codigo_grupo']=$cod_n;
							$this->main->update('grupo', $grupo, array('id_grupo'=>$this->input->post('id_grupo')));

			      				$this->session->set_flashdata('info', lang('actualizado.grupo'));

			      				audit("SE HA EDITADO EL GRUPO  :".$grupo['nombre_grupo']." USUARIO ".$this->session->userdata('usuario')->id_usuario);

			      				redirect('grupo');
			      			}
			      		
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('grupo');
				}
		}


			public function eliminar_grupo()
				{		
					$grupo = $this->input->post('grupo');
					$id_grupo=$this->input->post('id_grupo');
					$cod_auth=$grupo['autorizacion'];

					$gr['estado']="DP";
					// verificar si el grupo ya fue registrado en alguna tabla
					
					$existe_en_item = $this->main->total('item', array('grupo'=>$id_grupo, 'estado'=>'AC'));

					// verificar si esta autorizado
					
						$existe_autorizacion = $this->main->total('autorizaciones', array('id_elemento'=>$id_grupo, 'nro_autorizacion'=>$cod_auth, 'tabla'=>'grupo', 'estado'=>'AP'));
					
						
							if((!$existe_en_item) &&($existe_autorizacion))
							{
								$this->main->update('grupo', $gr, array('id_grupo'=>$this->input->post('id_grupo')));

						      	$this->session->set_flashdata('info', lang('eliminado'));

						      	audit("SE HA ELIMINADO EL GRUPO".$grupo['nombre_grupo']." USUARIO ACTIVO ".$this->session->userdata('usuario')->id_usuario);

						      	redirect('grupo');
						      			
						      		
							}
							else
							{
								$this->session->set_flashdata('alert', lang('noeliminado'));
								redirect('grupo');
							}
				}




		public function registrar_subgrupo()
	{
		$subgrupo = $this->input->post('sb');

		$this->form_validation->set_rules('sb[codigo]', lang('codigo'), 'trim|required');	
		$this->form_validation->set_rules('sb[id_grupo]', lang('grupo'), 'trim|required');			
		$this->form_validation->set_rules('sb[descripcion]', lang('descripcion'), 'trim|required');		
		$this->form_validation->set_rules('sb[estado]', lang('estado'), 'trim|required');

		$existe = $this->main->total('sub_grupo', array('codigo'=>$subgrupo['codigo'], 'estado'.'!='=>'DP'));
		$nexiste = $this->main->total('sub_grupo', array('descripcion'=>$subgrupo['descripcion'], 'estado'.'!='=>'DP'));
		
		if ($this->form_validation->run())
		{
			
			if(($existe)||($nexiste)){ 
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL SUBGRUPO ".$subgrupo['codigo']);
      			redirect('grupo');
			}
			else{ 
				$this->main->insert('sub_grupo', $subgrupo);

      			$this->session->set_flashdata('success', lang('registro.grupo'));

      			audit("SE HA REGISTRADO EL SUBGRUPO ".$subgrupo['codigo']);

      			redirect('subgrupo');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('subgrupo');
		}
	}

	/**
	 *  Edita y Actualiza un subgrupos
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_subgrupo()
	{		
		$sb = $this->input->post('sb');
		$this->form_validation->set_rules('sb[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('sb[id_grupo]', lang('grupo'), 'trim|required');
		$this->form_validation->set_rules('sb[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		


			if(($this->input->post('codigo_ant'))!==($this->input->post('codigo'))){
				$existe = $this->main->total('sub_grupo', array('codigo'=>$cod_n, 'estado'.'!='=>'DP'));
				if(!$existe){
					$sb['codigo']=$this->input->post('codigo');
				}			

			}

				if(($this->input->post('descripcion_ant'))!==($this->input->post('descripcion'))){
				$nexiste = $this->main->total('sub_grupo', array('descripcion'=>$sb['descripcion'], 'estado'.'!='=>'DP'));				
				}

				if(($nexiste)||($existe)){
											
					$this->session->set_flashdata('warning', lang('registro.duplicado'));
					redirect('subgrupo');
					}
				elseif ($this->form_validation->run())
				{
					
					
						$this->main->update('sub_grupo', $sb, array('id_subgrupo'=>$this->input->post('id_subgrupo')));

			      		$this->session->set_flashdata('info', lang('actualizado.subgrupo'));

			      		audit("SE HA EDITADO EL SUB GRUPO".$sb['codigo']);

			      		redirect('subgrupo');
			      		
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('subgrupo');
				}
	}



					public function eliminar_subgrupo()
					{		
						$sgrupo = $this->input->post('sgrupo');				
						$id_subgrupo=$this->input->post('id_subgrupo');

						$sgr['estado']="DP";
						// verificar si el subgrupo ya fue registrado en alguna tabla
							

							
						$cod_auth=$sgrupo['autorizacion'];

						$existe_autorizacion = $this->main->total('autorizaciones', array('id_elemento'=>$id_subgrupo, 'nro_autorizacion'=>$cod_auth, 'tabla'=>'sub_grupo','estado'=>'AP'));		
							

						$existe_en_item = $this->main->total('item', array('subgrupo'=>$id_subgrupo, 'estado'=>'AC'));

						if((!$existe_en_item) &&($existe_autorizacion))
							{
							
									$this->main->update('sub_grupo', $sgr, array('id_subgrupo'=>$this->input->post('id_subgrupo')));
							      	$this->session->set_flashdata('info', lang('eliminado'));
							      	audit("SE HA ELIMINADO EL SUBGRUPO".$sgrupo['nombre_grupo']." USUARIO ACTIVO ".$this->session->userdata('usuario')->funcionario);
							      	redirect('subgrupo');
											      			
								}
								else
								{
									$this->session->set_flashdata('alert', lang('noeliminado'));
									redirect('subgrupo');
								}
					}

	public function registrar_porcentaje()
	{
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[codigo]', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[porcentaje]', lang('porcentaje'), 'trim|required');

		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{
			$existe = $this->main->total('porcentaje_calculo', array('codigo'=>$pc['codigo']));
			if($existe){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);
      			redirect('porcentaje-calculo');
			}
			else{
				$this->main->insert('porcentaje_calculo', $pc);

      			$this->session->set_flashdata('success', lang('registro.pc'));

      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);

      			redirect('porcentaje-calculo');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('porcentaje-calculo');
		}
	}


	/**
	 *  Edita y Actualiza registros del porcentaje de calculo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_porcentaje()
	{		
		$pc =  $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		$descripcion_ant=trim($this->input->post('descripcion_ant'));


			if($cod_n!==$cod_a){
				$pc['codigo']=$this->input->post('codigo');

				$this->form_validation->set_rules('codigo', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
				}


				if ($this->form_validation->run())
				{
					if($descripcion_ant!=$pc['descripcion'])
						{
							$existe = $this->main->total('porcentaje_calculo', array('descripcion'=>$pc['descripcion']));
								if($existe){
									$this->session->set_flashdata('warning', lang('registro.duplicado'));
					      			audit("DATO DUPLICADO-- ".$this->input->post('id_porcentaje'));
					      			redirect('porcentaje-calculo');
								}
								else{

									$this->main->update('porcentaje_calculo', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      					$this->session->set_flashdata('info', lang('actualizado.registro'));

			      					audit("SE HA EDITADO EL PORCENTAJE".$pc['id_porcentaje']);

			      					redirect('porcentaje-calculo');
			      		
									}
						}
						else{
						
						$this->main->update('porcentaje_calculo', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      		$this->session->set_flashdata('info', lang('actualizado.registro'));

			      		audit("SE HA EDITADO EL PORCENTAJE".$pc['id_porcentaje']);

			      		redirect('porcentaje-calculo');
			      	}
			      		
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('porcentaje-calculo');
				}
	}

	// upre
	public function registrar_porcentaje_upre()
	{
		$pc =  $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[codigo]', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[porcentaje]', lang('porcentaje'), 'trim|required');

		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');

		$pc['descripcion']=trim($pc['descripcion']);

		if ($this->form_validation->run())
		{
			$existe = $this->main->total('porcentaje_calculo_upre', array('codigo'=>$pc['codigo']));
			if($existe){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO UPRE ".$pc['codigo']);
      			redirect('porcentaje-calculo-upre');
			}
			else{
				$this->main->insert('porcentaje_calculo_upre', $pc);

      			$this->session->set_flashdata('success', lang('registro.pc'));

      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);

      			redirect('porcentaje-calculo-upre');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('porcentaje-calculo-upre');
		}
	}


	/**
	 *  Edita y Actualiza registros del porcentaje de calculo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_porcentaje_upre()
	{		
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		$descripcion_ant=trim($this->input->post('descripcion_ant'));
		$pc['descripcion']=trim($pc['descripcion']);


			if($cod_n!==$cod_a){
				$pc['codigo']=$this->input->post('codigo');

				$this->form_validation->set_rules('codigo', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
				}


				if ($this->form_validation->run())
				{		
					if($descripcion_ant!=$pc['descripcion'])
						{
							$existe = $this->main->total('porcentaje_calculo_upre', array('descripcion'=>$pc['descripcion']));
								if($existe){
									$this->session->set_flashdata('warning', lang('registro.duplicado'));
					      			audit("DATO DUPLICADO-- ".$this->input->post('id_porcentaje'));
					      			redirect('porcentaje-calculo-upre');
								}
								else{

								 		$this->main->update('porcentaje_calculo_upre', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      						$this->session->set_flashdata('info', lang('actualizado.registro'));

			      						audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      						redirect('porcentaje-calculo-upre');
			      						die();
			      		
									}
						}
						else{
					
						$this->main->update('porcentaje_calculo_upre', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      		$this->session->set_flashdata('info', lang('actualizado.registro'));

			      		audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      		redirect('porcentaje-calculo-upre');
			      		}
			      		
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('porcentaje-calculo-upre');
				}
	}


	// fps
	// 
	public function registrar_porcentaje_fps()
	{
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[codigo]', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[porcentaje]', lang('porcentaje'), 'trim|required');

		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$pc['descripcion']=trim($pc['descripcion']);

		if ($this->form_validation->run())
		{
			$existe = $this->main->total('porcentaje_calculo_fps', array('codigo'=>$pc['codigo']));
			if($existe){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO UPRE ".$pc['codigo']);
      			redirect('porcentaje-calculo-fps');
			}
			else{
				$this->main->insert('porcentaje_calculo_fps', $pc);

      			$this->session->set_flashdata('success', lang('registro.pc'));

      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);

      			redirect('porcentaje-calculo-fps');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('porcentaje-calculo-fps');
		}
	}


	/**
	 *  Edita y Actualiza registros del porcentaje de calculo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_porcentaje_fps()
	{		
		$pc =  $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		$descripcion_ant=trim($this->input->post('descripcion_ant'));
		
		$pc['descripcion']=trim($pc['descripcion']);
			


			if($cod_n!==$cod_a){
				$pc['codigo']=$this->input->post('codigo');

				$this->form_validation->set_rules('codigo', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
				}


				if ($this->form_validation->run())
				{
						if($descripcion_ant!=$pc['descripcion'])
						{
							$existe = $this->main->total('porcentaje_calculo_fps', array('descripcion'=>$pc['descripcion']));
								if($existe){
									$this->session->set_flashdata('warning', lang('registro.duplicado'));
					      			audit("DATO DUPLICADO-- ".$this->input->post('id_porcentaje'));
					      			redirect('porcentaje-calculo-fps');
								}
								else{

									$this->main->update('porcentaje_calculo_fps', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      					$this->session->set_flashdata('info', lang('actualizado.registro'));

			      					audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      					redirect('porcentaje-calculo-fps');
								}
						 }
						 else{	
							
								$this->main->update('porcentaje_calculo_fps', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

					      		$this->session->set_flashdata('info', lang('actualizado.registro'));

					      		audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

					      		redirect('porcentaje-calculo-fps');
					      		
						}
			}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('porcentaje-calculo-fps');
				}
	}
	// fndr
	
	public function registrar_porcentaje_fndr()
	{
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[codigo]', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[porcentaje]', lang('porcentaje'), 'trim|required');

		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{
			$existe = $this->main->total('porcentaje_calculo_fndr', array('codigo'=>$pc['codigo']));
			if($existe){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO UPRE ".$pc['codigo']);
      			redirect('porcentaje-calculo-fps');
			}
			else{
				$this->main->insert('porcentaje_calculo_fndr', $pc);

      			$this->session->set_flashdata('success', lang('registro.pc'));

      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);

      			redirect('porcentaje-calculo-fndr');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('porcentaje-calculo-fndr');
		}
	}


	/**
	 *  Edita y Actualiza registros del porcentaje de calculo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_porcentaje_fndr()
	{		
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		$descripcion_ant=trim($this->input->post('descripcion_ant'));
		$pc['descripcion']=trim($pc['descripcion']);

			if($cod_n!==$cod_a){
				$pc['codigo']=$this->input->post('codigo');

				$this->form_validation->set_rules('codigo', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
				}


				if ($this->form_validation->run())
				{
					if($descripcion_ant!=$pc['descripcion'])
						{
							$existe = $this->main->total('porcentaje_calculo_fndr', array('descripcion'=>$pc['descripcion']));
								if($existe){
									$this->session->set_flashdata('warning', lang('registro.duplicado'));
					      			audit("DATO DUPLICADO-- ".$this->input->post('id_porcentaje'));
					      			redirect('porcentaje-calculo-fndr');
								}
								else{
									$this->main->update('porcentaje_calculo_fndr', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      					$this->session->set_flashdata('info', lang('actualizado.registro'));
			      					audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);
			      					redirect('porcentaje-calculo-fndr');

								}
						}
					else{
								
						$this->main->update('porcentaje_calculo_fndr', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      		$this->session->set_flashdata('info', lang('actualizado.registro'));

			      		audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      		redirect('porcentaje-calculo-fndr');
			      		
						}
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('porcentaje-calculo-fndr');
				}
	}



	// upre
	public function registrar_porcentaje_obras()
	{
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[codigo]', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[porcentaje]', lang('porcentaje'), 'trim|required');

		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');

		$pc['descripcion']=trim($pc['descripcion']);

		if ($this->form_validation->run())
		{
			$existe = $this->main->total('porcentaje_calculo_obras', array('codigo'=>$pc['codigo']));
			if($existe){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO OBRAS ".$pc['codigo']);
      			redirect('porcentaje-calculo-obras');
			}
			else{
				$this->main->insert('porcentaje_calculo_obras', $pc);

      			$this->session->set_flashdata('success', lang('registro.pc'));

      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);

      			redirect('porcentaje-calculo-obras');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('porcentaje-calculo-obras');
		}
	}


	/**
	 *  Edita y Actualiza registros del porcentaje de calculo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_porcentaje_obras()
	{		
		$pc =  $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		$descripcion_ant=trim($this->input->post('descripcion_ant'));
		$pc['descripcion']=trim($pc['descripcion']);


			if($cod_n!==$cod_a){
				$pc['codigo']=$this->input->post('codigo');

				$this->form_validation->set_rules('codigo', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
				}


				if ($this->form_validation->run())
				{		
					if($descripcion_ant!=$pc['descripcion'])
						{
							$existe = $this->main->total('porcentaje_calculo_obras', array('descripcion'=>$pc['descripcion']));
								if($existe){
									$this->session->set_flashdata('warning', lang('registro.duplicado'));
					      			audit("DATO DUPLICADO-- ".$this->input->post('id_porcentaje'));
					      			redirect('porcentaje-calculo-obras');
								}
								else{

								 		$this->main->update('porcentaje_calculo_obras', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      						$this->session->set_flashdata('info', lang('actualizado.registro'));

			      						audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      						redirect('porcentaje-calculo-obras');
			      						
			      		
									}
						}
						else{
					
						$this->main->update('porcentaje_calculo_obras', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      		$this->session->set_flashdata('info', lang('actualizado.registro'));

			      		audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      		redirect('porcentaje-calculo-obras');
			      		}
			      		
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('porcentaje-calculo-obras');
				}
	}


	public function registrar_porcentaje_proman()
	{
		$pc = $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[codigo]', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[porcentaje]', lang('porcentaje'), 'trim|required');

		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');

		$pc['descripcion']=trim($pc['descripcion']);

		if ($this->form_validation->run())
		{
			$existe = $this->main->total('porcentaje_calculo_proman', array('codigo'=>$pc['codigo']));
			if($existe){
				$this->session->set_flashdata('warning', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO PROMAN ".$pc['codigo']);
      			redirect('porcentaje-calculo-proman');
			}
			else{
				$this->main->insert('porcentaje_calculo_proman', $pc);

      			$this->session->set_flashdata('success', lang('registro.pc'));

      			audit("SE HA REGISTRADO EL PORCENTAJE DE CALCULO ".$pc['codigo']);

      			redirect('porcentaje-calculo-proman');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('porcentaje-calculo-proman');
		}
	}


	/**
	 *  Edita y Actualiza registros del porcentaje de calculo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_porcentaje_proman()
	{		
		$pc =  $this->input->post('porcentaje');
		
		$this->form_validation->set_rules('porcentaje[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('porcentaje[estado]', lang('estado'), 'trim|required');
		$cod_n=$this->input->post('codigo');
		$cod_a=$this->input->post('codigo_ant');
		$descripcion_ant=trim($this->input->post('descripcion_ant'));
		$pc['descripcion']=trim($pc['descripcion']);


			if($cod_n!==$cod_a){
				$pc['codigo']=$this->input->post('codigo');

				$this->form_validation->set_rules('codigo', lang('codigo'), 'trim|required|is_unique[porcentaje_calculo.codigo]');
				}


				if ($this->form_validation->run())
				{		
					if($descripcion_ant!=$pc['descripcion'])
						{
							$existe = $this->main->total('porcentaje_calculo_proman', array('descripcion'=>$pc['descripcion']));
								if($existe){
									$this->session->set_flashdata('warning', lang('registro.duplicado'));
					      			audit("DATO DUPLICADO-- ".$this->input->post('id_porcentaje'));
					      			redirect('porcentaje-calculo-proman');
								}
								else{

								 		$this->main->update('porcentaje_calculo_proman', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      						$this->session->set_flashdata('info', lang('actualizado.registro'));

			      						audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      						redirect('porcentaje-calculo-proman');
			      						
			      		
									}
						}
						else{
					
						$this->main->update('porcentaje_calculo_proman', $pc, array('id_porcentaje'=>$this->input->post('id_porcentaje')));

			      		$this->session->set_flashdata('info', lang('actualizado.registro'));

			      		audit("SE HA EDITADO EL PORCENTAJE ".$pc['id_porcentaje']);

			      		redirect('porcentaje-calculo-proman');
			      		}
			      		
				}
				else
				{
					$this->session->set_flashdata('alert', validation_errors());
					redirect('porcentaje-calculo-proman');
				}
	}

	
}
