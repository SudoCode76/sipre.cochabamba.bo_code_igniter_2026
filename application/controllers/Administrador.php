<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Administrador extends CI_Controller {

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

		$select_usr = "usuario.*, unidad.descripcion as nombre_unidad ";
		$unidad_usuarios = $this->main->getListSelect('usuario', $select_usr, null, null, null, null, array('usuario'=>'id_unidad'), 'unidad.descripcion');

				
		audit("SE HA LISTADO USUARIOS DEL ADMINISTRADOR");
		$this->load->view('administrador/index', $data);
	}


	/**
	 * Listado de usuarios del sistema
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function usuarios()
	{
		$select_usr = 'usuario.*,  unidad.descripcion as nombre_unidad , rol.nombre_rol';
		$this->db->join('unidad', 'unidad.id_unidad = usuario.id_unidad');	
		$this->db->join('rol', 'rol.id_rol = usuario.rol');
		$data['usuarios'] = $this->main->getListSelect('usuario', $select_usr, array('id_unidad'=>'DESC'));



		$unidad = $this->main->getListSelect('unidad','id_unidad, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_unidad'] = $this->main->dropdown($unidad, 'SELECCIONAR');

		$roles = $this->main->getListSelect('rol','id_rol, nombre_rol',array('nombre_rol'=>'ASC'), array('estado'=>'AC'));
		$data['dropdown_roles'] = $this->main->dropdown($roles);

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS USUARIOS");

		$this->load->view('administrador/usuarios', $data);
	}


	/**
	 * Listado de funciones del sistema
	 *
	 * @author 		Patricia Pinto
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function funciones()
	{
		$data['funciones']=	$this->main->getListOrder('funcion', array('clase'=>'ASC', 'nombre_funcion'=>'DESC'));

		$data['roles']	  = $this->main->getListOrder('rol', array('nombre_rol'=>'ASC'));

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		$roles = $this->main->getListSelect('rol','id_rol, nombre_rol',array('nombre_rol'=>'ASC'), array('estado'=>'AC'));
		$data['dropdown_roles'] = $this->main->dropdown($roles);

		$unidad = $this->main->getListSelect('unidad','id_unidad, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));
		$data['dropdown_unidad'] = $this->main->dropdown($unidad);

		audit('SE HA LISTADO LAS FUNCIONES');

		$this->load->view('administrador/funciones', $data);
	}

	/**
	 * Listado de roles del sistema
	 *
	 * @author 		Patricia Pinto
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function roles()
	{
		$data['roles']	  = $this->main->getListOrder('rol', array('nombre_rol'=>'DESC'));

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		$cond=! '';

		$funciones = $this->main->getListSelect('funcion','id_funcion, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC' ));

		$data['dropdown_funciones'] = $this->main->dropdown($funciones, 'Seleccionar');

		audit('SE HA LISTADO LOS ROLES');

		$this->load->view('administrador/roles', $data);
	}

	/**
	 * Listado de oficinas del sistema
	 *
	 * @author 		Patricia Pinto
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function unidad()
	{
		$data['unidad'] = $this->main->getListOrder('unidad', array('descripcion'=>'DESC'));

		$data['estados']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		$roles = $this->main->getListSelect('rol','id_rol, nombre_rol',array('nombre_rol'=>'ASC'), array('estado'=>'AC'));
		$data['dropdown_roles'] = $this->main->dropdown($roles);

		//$gestiones = $this->main->getListSelect('gestion','id_gestion, codigo_gestion',array('id_gestion'=>'DESC'), array('estado'=>'AC'));
		//$data['dropdown_gestiones'] = $this->main->dropdown($gestiones);

		audit('SE HA LISTADO LAS UNIDADES');

		$this->load->view('administrador/unidades', $data);
	}




	



	/**
	 *  Registra una Oficina
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function registrarunidad()
	{
		$unidad = array_map('strtoupper', $this->input->post('unidad'));
		
		$this->form_validation->set_rules('unidad[descripcion]', lang('unidad'), 'trim|required');
		$this->form_validation->set_rules('unidad[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{


			
			$existe_unidad = $this->main->total('unidad', array('descripcion'=>$unidad['descripcion']));
			if($existe_unidad){
				$this->session->set_flashdata('success', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO LA UNIDAD ".$unidad['descripcion']);
      			redirect('administracion/departamentos');
			}
			else{
				$this->main->insert('unidad', $unidad);

      			$this->session->set_flashdata('success', lang('registro.unidad'));

      			audit("SE HA REGISTRADO LA UNIDAD ".$unidad['descripcion']);

      			redirect('administracion/departamentos');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('administracion/departamentos');
		}
	}

	/**
	 *  Edita y Actualiza una Oficina
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editarunidad()
	{
		$unidad = array_map('strtoupper', $this->input->post('unidad'));
		
		$this->form_validation->set_rules('unidad[estado]', lang('estado'), 'trim|required');

		if($unidad['descripcion']!=$this->input->post('descripcion_ant')){
			$this->form_validation->set_rules('unidad[descripcion]', lang('unidad'), 'trim|required|is_unique[unidad.descripcion]');
		}
		
		if ($this->form_validation->run())
		{
							// verificar si la unidad tiene usuarios activos 
					if($unidad['estado']=="DC"){
							$usuarios = $this->main->total('usuario', array('id_unidad'=>$this->input->post('id_unidad')));
							if($usuarios){
								$this->session->set_flashdata('success', lang('uso.registro'));
      								audit("NO SE HA PODIDO QUITAR LA ".$unidad['descripcion']);
      								redirect('administracion/departamentos');
							}else{
								$this->main->update('unidad', $unidad, array('id_unidad'=>$this->input->post('id_unidad')));

				      		$this->session->set_flashdata('info', lang('actualizado.unidad'));

				      		audit("SE HA EDITADO LA UNIDAD ".$unidad['descripcion']);

				      		redirect('administracion/departamentos');
							}

						}
						else{
			
							$this->main->update('unidad', $unidad, array('id_unidad'=>$this->input->post('id_unidad')));

				      		$this->session->set_flashdata('info', lang('actualizado.unidad'));

				      		audit("SE HA EDITADO LA UNIDAD ".$unidad['descripcion']);

				      		redirect('administracion/departamentos');
      					}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('administracion/departamentos');
		}
	}


	

	/**
	 *  Registra una gestion
	 *
	 *  @author 	John Evert Aleman Orellana
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function registrargestion()
	{

		$this->form_validation->set_rules('gestion[codigo_gestion]', lang('gestion'), 'trim|required');
		$this->form_validation->set_rules('gestion[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{

			$gestion = array_map('strtoupper', $this->input->post('gestion'));

			$this->main->insert('gestion', $gestion);

      		$this->session->set_flashdata('success', lang('registro.gestion'));

      		audit("SE HA REGISTRADO LA GESTION ".$gestion['codigo_gestion']);

      		redirect('administrador/gestiones');
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('administrador/gestiones');
		}
	}

	/**
	 *  Edita una gestion
	 *
	 *  @author 	John Evert Aleman Orellana
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editargestion()
	{

		$this->form_validation->set_rules('gestion[codigo_gestion]', lang('gestion'), 'trim|required');
		$this->form_validation->set_rules('gestion[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{

			$id_gestion = $this->input->post('id_gestion');

			$gestion = array_map('strtoupper', $this->input->post('gestion'));

			$this->main->update('gestion', $gestion, array('id_gestion'=>$id_gestion));

      		$this->session->set_flashdata('success', lang('actualizado.gestion'));

      		audit("SE HA EDITADO LA GESTION ".$gestion['codigo_gestion']);

      		redirect('administrador/gestiones');
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('administrador/gestiones');
		}
	}


	/**
	 *  Registra un rol
	 *
	 *  @author 	John Evert Aleman Orellana
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function registrarrol()
	{

		$this->form_validation->set_rules('rol[nombre_rol]', lang('rol'), 'trim|required');
		$this->form_validation->set_rules('rol[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{

			$rol = array_map('strtoupper', $this->input->post('rol'));

			$r = $this->main->getField('rol', 'id_rol', array('nombre_rol'=>$rol['nombre_rol'], 'estado'=>'AC'));

				if($r){

					$this->session->set_flashdata('success', lang('registro.duplicado'));
      				audit("SE HA REGISTRADO EL ROL ".$rol['descripcion']);
      				redirect('administrador/roles');
				}

			$this->main->insert('rol', $rol);

      		$this->session->set_flashdata('success', lang('registro.rol'));

      		audit("SE HA REGISTRADO EL ROL ".$rol['nombre_rol']);

      		redirect('administrador/roles');
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());

			redirect('administrador/roles');
		}
	}

	public function editarrol()
	{

		$this->form_validation->set_rules('rol[nombre_rol]', lang('rol'), 'trim|required');
		$this->form_validation->set_rules('rol[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{

			$rol = array_map('strtoupper', $this->input->post('rol'));

			$this->main->update('rol', $rol, array('id_rol'=>$this->input->post('id_rol')));

      		$this->session->set_flashdata('info', lang('actualizado.rol'));

      		audit("SE HA EDITADO EL ROL ".$rol['nombre_rol']);

      		redirect('administrador/roles');
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());

			redirect('administrador/roles');
		}
	}

	/**
	 *  Registra un usuario
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function registrarusuario()
	{
		$usuario = array_map('strtoupper', $this->input->post('usuario'));
			
		$this->form_validation->set_rules('usuario[rol]', lang('rol'), 'trim|required');
		$this->form_validation->set_rules('usuario[username]', lang('usuario'), 'trim|required|is_unique[usuario.username]');
		$this->form_validation->set_rules('usuario[clave]', lang('contrasenia'), 'trim|required');
		$this->form_validation->set_rules('usuario[funcionario]', lang('nombres'), 'trim|required');
		$this->form_validation->set_rules('usuario[ci]', lang('documento.identidad'), 'trim|required|is_unique[usuario.ci]');
		$this->form_validation->set_rules('usuario[estado]', lang('estado'), 'trim|required');


		if ($this->form_validation->run())
		{


			$unidad = array_map('strtoupper', $this->input->post('unidad'));
			$id_unidad = $this->main->getField('unidad', 'id_unidad', array('descripcion'=>$unidad['descripcion']));
			$usuario['id_unidad']=$id_unidad;			
			$usuario['clave'] = md5($usuario['clave']);
			//echo "<pre>". print_r($unidad)."</pre>"; die();
			if($usuario['item']==""){$usuario['item']=null;}
			if(!$id_unidad){
				$unidad['estado']="AC";
				//$unidad['gestion'] = $this->main->getField('gestion', 'id_gestion', array('estado'=>"AC"));
				$usuario['id_unidad']=$this->main->insert('unidad', $unidad);
			}
			else{$usuario['id_unidad']=$id_unidad;}
			$this->main->insert('usuario', $usuario);
      		$this->session->set_flashdata('success', lang('registro.usuario'));
      		audit("SE HA REGISTRADO EL USUARIO ".$usuario['username']." PARA ".$usuario['funcionario']);

      		redirect('administrador/usuarios');
		}

		else
		{

			$this->session->set_flashdata('alert', validation_errors());

			redirect('administrador/usuarios');
		}
	}



	/**
	 *  Edita un usuario
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editarusuario()
	{
		$usuario = array_map('strtoupper', $this->input->post('usuario'));
		$unidad = array_map('strtoupper', $this->input->post('unidad'));
		$this->form_validation->set_rules('usuario[rol]', lang('rol'), 'trim|required');
		$this->form_validation->set_rules('usuario[ci]', lang('documento.identidad'), 'trim|required');
		$this->form_validation->set_rules('usuario[estado]', lang('estado'), 'trim|required');
		$id_unidad = $this->main->getField('unidad', 'id_unidad', array('descripcion'=>$unidad['descripcion']));

		if ($this->form_validation->run())
		{

			if(!$id_unidad){
				$unidad['estado']="AC";
				//$unidad['gestion'] = $this->main->getField('gestion', 'id_gestion', array('estado'=>"AC"));
				$usuario['id_unidad']=$this->main->insert('unidad', $unidad);
			}
			else{ $usuario['id_unidad']=$id_unidad;}
			
			if($usuario['item']==""){$usuario['item']=null;}
			$this->main->update('usuario', $usuario, array('id_usuario'=>$this->input->post('id_usuario')));
      		$this->session->set_flashdata('info', lang('actualizado.usuario'));
      		audit("SE HA EDITADO DATOS DEL USUARIO ".$usuario['funcionario']);

      		redirect('administrador/usuarios');
		}

		else
		{

			$this->session->set_flashdata('alert', validation_errors());

			redirect('administrador/usuarios');
		}
	}

	/**
	 *  Registra una funcion
	 *
	 *  @author 	John Evert Aleman Orellana
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function registrarfuncion()
	{
		$funcion = array_map('strtoupper', $this->input->post('funcion'));
		$this->form_validation->set_rules('funcion[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('funcion[clase]', lang('controlador'), 'trim|required');
		$this->form_validation->set_rules('funcion[nombre_funcion]', lang('nombre.funcion'), 'trim');
		$this->form_validation->set_rules('funcion[estado]', lang('estado'), 'trim|required');

		$existe_funcion = $this->main->total('funcion', array('clase'=>$funcion['clase'], 'nombre_funcion'=>$funcion['nombre_funcion']));


		if ($this->form_validation->run())
		{

			if($existe_funcion)
			{
				$this->session->set_flashdata('success', lang('registro.duplicado'));
				redirect('administracion/permisos-de-usuario');
			}else
			{
			$funcion = array_map('strtoupper', $this->input->post('funcion'));

			$this->main->insert('funcion', $funcion);

      		$this->session->set_flashdata('success', lang('registro.funcion'));

      		audit("SE HA REGISTRADO LA FUNCION ".$funcion['descripcion']);

      		redirect('administracion/permisos-de-usuario');
      			}
		}

		else
		{

			$this->session->set_flashdata('alert', validation_errors());

			redirect('administracion/permisos-de-usuario');
		}
	}

	/**
	 *  Registra una funcion
	 *
	 *  @author 	John Evert Aleman Orellana
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editarfuncion()
	{

		$this->form_validation->set_rules('funcion[descripcion]', lang('descripcion'), 'trim|required');
		$this->form_validation->set_rules('funcion[clase]', lang('controlador'), 'trim|required');
		$this->form_validation->set_rules('funcion[nombre_funcion]', lang('nombre.funcion'), 'trim');
		$this->form_validation->set_rules('funcion[estado]', lang('estado'), 'trim|required');
		$existe_funcion = $this->main->total('funcion', array('clase'=>$funcion['clase'], 'nombre_funcion'=>$funcion['nombre_funcion']));


		if ($this->form_validation->run())
		{
			if($existe_funcion)
			{
				$this->session->set_flashdata('success', lang('registro.duplicado'));
				redirect('administracion/permisos-de-usuario');
			}else
			{
			$funcion = array_map('strtoupper', $this->input->post('funcion'));

			$this->main->update('funcion', $funcion, array('id_funcion'=>$this->input->post('id_funcion')));

      		$this->session->set_flashdata('info', lang('actualizado.funcion'));

      		audit("SE HA EDITADO LA FUNCION ".$funcion['descripcion']);

      		redirect('administracion/permisos-de-usuario');
      		}
		}

		else
		{

			$this->session->set_flashdata('alert', validation_errors());

			redirect('administracion/permisos-de-usuario');
		}
	}

	/**
	 *  Registra una funcion
	 *
	 *  @author 	John Evert Aleman Orellana
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	/*public function asignarfuncion()
	{

		$this->form_validation->set_rules('asignacion_id_funcion', lang('roles'), 'trim|required');
		$this->form_validation->set_rules('asignar_unidad', lang('departamento'), 'trim|required');
		$this->form_validation->set_rules('asignar_rol', lang('roles'), 'trim|required');

		if ($this->form_validation->run())
		{
			$rol = $this->input->post('asignar_rol');
			$funcion = $this->input->post('asignacion_id_funcion');
			$departamento = $this->input->post('asignar_unidad');


			$existe_asignacion = $this->main->total('permiso', array('id_rol'=>$rol, 'id_funcion'=>$funcion, 'id_unidad'=>$departamento));

			if(!$existe_asignacion)
			{
				$permiso['id_funcion'] = $funcion;
				$permiso['id_rol']	   = $rol;
				$permiso['descripcion'] = $this->main->getField('funcion', 'descripcion', array('id_funcion'=>$funcion));
				$permiso['nombre_rol'] = $this->main->getField('rol', 'nombre_rol', array('id_rol'=>$rol));
				$permiso['id_unidad'] = $departamento;
				//$permiso['nombre_unidad'] = $this->main->getField('unidad', 'descripcion', array('id_unidad'=>$departamento));

				$this->main->insert('permiso', $permiso);

				audit("SE HA ASIGNADO LA FUNCION ".$permiso['descripcion']." AL ROL ".$permiso['nombre_rol']);
			}

      		$this->session->set_flashdata('success', lang('asignado.funcion'));

      		redirect('administracion/permisos-de-usuario');
		}

		else
		{

			$this->session->set_flashdata('alert', validation_errors());

			redirect('administracion/permisos-de-usuario');
		}
	}
*/


	public function asignarfuncion()
	{
		$func =  array_map('strtoupper', $this->input->post('func'));
		$funciones = array_map('strtoupper',$this->input->post('funciones'));	
		$descripcion_funcion = array_map('strtoupper', $this->input->post('descripcion'));	
		$eliminados=$this->input->post('cant_eliminados');
		$desc=$this->input->post('descripcion');
		$cantidad=$this->input->post('cantidad');
			// revisar si hay elementos a eliminar
					if($eliminados>0){
							for($k=0; $k<$eliminados; $k++){
								$perm['estado']="DC";
								$this->main->update('permiso', $perm, array('id_rol'=>$func['id_rol'],'id_funcion'=>$this->input->post('del_func['.$k.']')));
								}							
					}
	
		if($cantidad>0)
		{
			for($i=0; $i< $this->input->post('cantidad'); $i++ ){
		
				$existe_asignacion = $this->main->total('permiso', array('id_rol'=>$func['id_rol'], 'id_funcion'=>$this->input->post('funciones['.$i.']'),'estado'=>'AC'));
				
			// echo "<pre>";			
			// print_r("--".$existe_asignacion);
			// echo "</pre>";			
			//die();
			
				if(!$existe_asignacion)
					{
						$permiso['id_funcion'] = $this->input->post('funciones['.$i.']');
						$permiso['id_rol']	   = $func['id_rol'];
						$permiso['descripcion'] = $this->input->post('descripcion['.$i.']');
						$permiso['nombre_rol'] = $func['nombre_rol'];
						$permiso['estado'] = "AC";									
						$this->main->insert('permiso', $permiso);
						audit("SE HA ASIGNADO LA FUNCION ".$permiso['descripcion']." AL ROL ".$permiso['nombre_rol']);
					}
					else{
						$perm['estado']="AC";
						$this->main->update('permiso', $perm, array('id_rol'=>$func['id_rol'],'id_funcion'=>$this->input->post('funciones['.$i.']')));
					}					
			}
			$this->session->set_flashdata('success', lang('asignado.funcion'));
      		redirect('administracion/rol-de-usuario');      		
		}
		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('administracion/rol-de-usuario');
		}
	}

	/*public function cancelarasignacion()
	{

		$this->form_validation->set_rules('cancelar_id_funcion', lang('roles'), 'trim|required');
		$this->form_validation->set_rules('cancelar_unidad', lang('departamento'), 'trim|required');
		$this->form_validation->set_rules('cancelar_id_rol', lang('roles'), 'trim|required');

		if($this->form_validation->run())
		{
			$rol = $this->input->post('cancelar_id_rol');
			$funcion = $this->input->post('cancelar_id_funcion');
			$unidad = $this->input->post('cancelar_unidad');

			$existe_asignacion = $this->main->total('permiso', array('id_rol'=>$rol, 'id_funcion'=>$funcion, 'id_unidad'=>$unidad));

			if($existe_asignacion)
			{
				$permiso['id_funcion'] = $funcion;
				$permiso['id_rol']	   = $rol;
				$permiso['id_unidad'] = $unidad;

				$this->main->delete('permiso', $permiso);

				$this->session->set_flashdata('default', lang('quito.rol'));

				audit("SE HA DESASIGNADO LA FUNCION ".$permiso['descripcion']." AL ROL ".$permiso['nombre_rol']);

      			redirect('administracion/permisos-de-usuario');
			}

			else
			{
				$this->session->set_flashdata('alert', validation_errors());

				redirect('administracion/permisos-de-usuario');
			}
		}
	}
*/


	/**
	 * Listado de solicitud de autorizaciones
	 *
	 * @author 		Patricia Pinto
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function autorizacion()
	{
		
		$select = 'autorizaciones.*,  usuario.id_usuario, usuario.funcionario';
		$this->db->join('usuario', 'usuario.id_usuario = autorizaciones.solicitante');	
		
		$data['autorizacion'] = $this->main->getListSelect('autorizaciones',$select, array('fecha'=>'DESC'));

		$data['estados']  =	array(''=>'SELECCIONAR', 'AP'=>'AUTORIZADO', 'NP'=>'NO PROCEDE');		

		audit('SE HA LISTADO LAS SOLICITUDES DE ELIMINACION');

		$this->load->view('administrador/autorizaciones', $data);
	}

	/**
	 * asignacion de oficinas autorizacions
	 *
	 * @author 		Patricia Pinto
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function asignar_aut()
	{
		 $auth= $this->input->post('auth');
		
			// echo "<pre>";			
			// print_r($auth);
			// echo "</pre>";			
			// die();		
			$dato['usuario_adm'] = $this->session->userdata('usuario')->id_usuario;
			$dato['fecha_aut'] = date("Y-m-d H:i:s");
			
			$id = $auth['num_sec'];
			 

			if($auth['estados_aut']=='AP'){
				$dato['nro_autorizacion'] = $auth['nro_autorizacion'];
				$dato['estado'] = "AP";
				
			}
			else{
				$dato['nro_autorizacion']=0;
				$dato['estado'] = "NP";
			}

			$this->main->update('autorizaciones', $dato, array('num_sec'=>$id));

    		audit("SE HA PRCESADO LA SOLICITUD DE ELIMINACION ".$id);

     		redirect('administracion/autorizacion');
      		
		
	}


}
