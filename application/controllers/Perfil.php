<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Perfil extends CI_Controller 
{
	public function logout()
	{
		$this->session->sess_destroy();

		redirect('welcome/index');
	}

	public function cambiar()
	{
		
		$this->form_validation->set_rules('passold', lang('contrasenia.anterior'), 'trim|required');
		$this->form_validation->set_rules('login', lang('usuario'), 'trim|required');
		$this->form_validation->set_rules('passnew', lang('contrasenia.nueva'), 'trim|required');

		if($this->form_validation->run())
		{
			$username = $this->input->post('login');
			$passold  = strtoupper($this->input->post('passold'));
			$passnew  = strtoupper($this->input->post('passnew'));
			$id_usuario = $this->session->userdata('usuario')->id_usuario;

			$verificar = $this->main->total('usuario', array('username'=>$username, 'clave'=>md5($passold), 'id_usuario'=>$id_usuario));
			//print_r($verificar);

			if($verificar == 1)
			{
				$this->main->update('usuario', array('clave'=>md5($passnew)), array('id_usuario'=>$id_usuario));
				$this->session->set_flashdata('success', lang('cambio.contrasenia'));

				redirect('welcome/index');
			}else
			{
				$this->load->view('perfil/cambiar');
			}

			

		}

		else
		{
			$this->load->view('perfil/cambiar');
		}
	}



  /**
     * Cambiar contraseña de usuario en el sistema
     *
     * @author 		Maira Quiroz Acevedo
     * @copyright 	Gobierno Autonomo Municipal de Cochabamba
     *
     */
   /* public function cambiar()
    {
        
        $data = '';
        $this->form_validation->set_rules('login', lang('usuario'), 'trim|required');
        $this->form_validation->set_rules('passold', lang('contrasenia.anterior'), 'trim|required');
        $this->form_validation->set_rules('passnew', lang('contrasenia.nueva'), 'trim|required|matches[passconf]');
        $this->form_validation->set_rules('passconf', lang('contrasenia.conf'), 'trim|required');
        $id_usuario = $this->session->userdata('usuario')->id_usuario;
        if ($this->form_validation->run()){
            $usuario = $this->main->get('usuario', array('username'=>strtoupper(($this->input->post('login'))), 'clave'=>md5(strtoupper(($this->input->post('passold')))), 'estado'=>'AC'));

            if($usuario){
                $usuarioAct['clave'] = md5(strtoupper($this->input->post('passnew')));
                $this->main->update('usuario', $usuarioAct, array('id_usuario'=>$id_usuario));
               
                $audit("SE HA CAMBIADO LA CLAVE");
                $this->session->set_flashdata('default', lang('actualizado.usuario'));
                redirect('perfil/cerrar');
            }
            else
            {
                $this->session->set_flashdata('default_error', 'Usuario y/o Contraseña incorrecto');
                $this->session->set_flashdata('default_error', 'Contraseña actual incorrecto');
                redirect(current_url());
            }
        }
        $this->load->view('administrador/cambiar_contrasenia', $data);
    }*/
}