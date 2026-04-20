<?php
class Auth extends CI_Controller {

public function __construct() {
    parent::__construct();
    // Cargar la biblioteca de sesión
    $this->load->library('session');
    // Cargar el helper de URL
    $this->load->helper('url');
    // Cargar el modelo principal
    $this->load->model('main');
}

public function login() {
    $CI =& get_instance();
    
    // Obtener los valores del formulario
    $username = strtoupper($this->input->post('login'));
    $password = md5(strtoupper($this->input->post('pass')));

    // Verificar las credenciales del usuario
    if ($usuario = $CI->main->get('usuario', array('username' => $username, 'clave' => $password, 'estado' => 'AC'))) {

        // Establecer los datos de sesión
        $CI->session->set_userdata('usuario', $usuario);
        $CI->session->set_userdata('is_logged_in', TRUE);

        // Establecer un mensaje flash
        $CI->session->set_flashdata('default', $CI->session->userdata('usuario')->funcionario);

        // Obtener los permisos del usuario
        $permisos = $CI->main->getListSelect('permiso', 'clase, nombre_funcion', NULL, array('id_rol' => $usuario->rol), NULL, NULL, array('funcion' => 'id_funcion'));

        // Redirigir al usuario a la URL actual (o a otra URL deseada)
        redirect(current_url());
    } else {
        // Manejar el caso en el que las credenciales son incorrectas
        // Redirigir a la página de login con un mensaje de error
        $this->session->set_flashdata('error', 'Credenciales incorrectas.');
        redirect('login');
    }
}

public function logout() {
    // Destruir la sesión
    $this->session->sess_destroy();
    // Redirigir a la página de inicio de sesión
    redirect('login');
}
}
