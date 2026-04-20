<?php  if ( !defined('BASEPATH')) {exit('No direct script access allowed'); }



if ( ! function_exists('login')){
	function login($template='funcionario')
	{
		$CI =& get_instance();
		if($template === 'funcionario') {
			if($CI->input->post('login')!==FALSE){
				$CI->form_validation->set_rules('login', lang('login'), 'required');
				$CI->form_validation->set_rules('pass', lang('password'), 'required');

				if ($CI->form_validation->run())
				{


					if($usuario = $CI->main->get('usuario', array('username'=>strtoupper(set_value('login')), 'clave'=>md5(strtoupper(set_value('pass'))), 'estado'=>'AC')))
					{

						$CI->session->set_userdata('usuario',$usuario);
						$CI->session->set_userdata('is_logged_in', TRUE);

						

						$CI->session->set_flashdata('default', $CI->session->userdata('usuario')->funcionario);

						$permisos = $CI->main->getListSelect('permiso', 'clase, nombre_funcion ', NULL ,array('id_rol'=>$usuario->rol), NULL, NULL, array('funcion'=>'id_funcion'));
						
						 // Si la autenticación es exitosa:
       
						redirect(current_url());
					}
					else
					{
						$CI->session->set_flashdata('default', 'Usuario y/o Contraseña incorrecto');
						redirect(current_url());
					}
				}

				else
				{
					if($CI->input->post())
					{
						$CI->session->set_flashdata('default', lang('login.vacio'));
						redirect(current_url());
					}
				}

				if(!$CI->session->userdata('usuario'))
				{
					$data['login'] = $CI->session->flashdata('login');
					exit($CI->load->view('seccion/login.php', $data, TRUE));
				}
			}
		}
	}
}

if( ! function_exists('mostrar'))
{
	function mostrar($clase, $nombre_funcion = '')
	{
		$CI =& get_instance();

		//$unidad = $CI->session->userdata('usuario')->id_unidad; 
		$rol = $CI->session->userdata('usuario')->rol; 


		if($nombre_funcion)
			$permiso = $CI->main->total('permiso', array('id_rol'=>$rol, 'clase'=>$clase, 'nombre_funcion'=>$nombre_funcion	,'permiso.estado'=>'AC'), array('funcion'=>'id_funcion'));
		else
			$permiso = $CI->main->total('permiso', array('id_rol'=>$rol, 'clase'=>$clase, 'permiso.estado'=>'AC'), array('funcion'=>'id_funcion'));


		if($permiso)
			return TRUE;

		else
			return FALSE;
	}
}




if(! function_exists('audit')) 
{
	function audit($proceso)
	{
		$CI =& get_instance();

		$datos['nombre_completo'] 		= 	$CI->session->userdata('usuario')->funcionario;//." ".$CI->session->userdata('usuario')->paterno." ".$CI->session->userdata('usuario')->materno;
	    $datos['fecha_hora']			=	date('Y-m-d H:i:s');
	    $datos['proceso'] 				= 	$proceso;
 		$datos['ip']					=	$CI->input->ip_address();

 		//var_dump($datos); die();

		$CI->main->insert('auditoria', $datos);
	}
}

if(! function_exists('edad'))
{
	function edad($fecha_nacimiento)
	{
		if ($fecha_nacimiento) 
		{
			$fecha = new DateTime($fecha_nacimiento);
			$now = new DateTime(date('Y-m-d'));
    		
    		$edad  = $fecha->diff($now);

    		return $edad->format('%y AÑOS CON %m MESES Y %d DÍAS');
		}
	}
}

/**
 * Helper que devuelve una fecha literal
 *
 * @author			Ing. John Evert Aleman Orellana
 * @copyright		Gobierno Autonomo Municipal de Cochabamba
 * @version			1.0
 * @var 				DATE
 * @return 			STRING
 */
if(! function_exists('fecha_view')) {
    function fecha_view($fecha="") {
        $CI =& get_instance();

        if($fecha != null) {
            $formato = explode('-', $fecha);

            switch ($formato[1]) {

                case 1: return $formato[2]." de Enero de ".$formato[0];
                case 2: return $formato[2]." de Febrero de ".$formato[0];
                case 3: return $formato[2]." de Marzo de ".$formato[0];
                case 4: return $formato[2]." de Abril de ".$formato[0];
                case 5: return $formato[2]." de Mayo de ".$formato[0];
                case 6: return $formato[2]." de Junio de ".$formato[0];
                case 7: return $formato[2]." de Julio de ".$formato[0];
                case 8: return $formato[2]." de Agosto de ".$formato[0];
                case 9: return $formato[2]." de Septiembre de ".$formato[0];
                case 10: return $formato[2]." de Octubre de ".$formato[0];
                case 11: return $formato[2]." de Noviembre de ".$formato[0];
                case 12: return $formato[2]." de Diciembre de ".$formato[0];

            }
        }

        else
            return '';
    }
}

if(! function_exists('fecha')) {
    function fecha($fecha="") {
        $CI =& get_instance();

        if($fecha != null) {
            $formato = explode(' ', $fecha);

            $dia = fecha_view($formato[0]);

            $mostrar = $dia.' '.$formato[1];

            return $mostrar;
        }

        else
            return '';
    }
}

