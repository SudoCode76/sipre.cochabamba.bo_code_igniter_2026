<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Items extends CI_Controller {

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
		
		 	$select = "item.id_item, 
			item.item, item.id_unidad, 
			item.precio, item.estado, 
			item.grupo as grupo, 
			item.subgrupo as subgrupo, 
			grupo.id_grupo, grupo.nombre_grupo, 
			sub_grupo.id_subgrupo, sub_grupo.descripcion , 
			unidad_medida.id_unidad_medida,
			unidad_medida.abreviatura as medida";
				
				$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
				$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
				$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		
				$item = $this->main->getListSelect('item', $select,array('item.item'=>'ASC', 'grupo.nombre_grupo' =>'ASC','sub_grupo.descripcion'=>'ASC'),null, '10');
	

		$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		
		$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


		$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

		
		$grupo1 = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'ASC'),  array('estado'=>'AC'));
	
		$data['dropdown_grupo1']  = $this->main->dropdown($grupo1,'Seleccionar');
		
		$sgrupo1 = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));
	
		$data['dropdown_sgrupo']= $this->main->dropdown($sgrupo1,'TODOS');
	 

		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item', $data);
	}


	//fndr
	public function fndr()
	{

	
		$select = "item.id_item, 
		item.item, item.id_unidad, 
		item.precio, item.estado, 
		item.grupo as grupo, 
		item.subgrupo as subgrupo, 
		grupo.id_grupo, grupo.nombre_grupo, 
		sub_grupo.id_subgrupo, sub_grupo.descripcion , 
		unidad_medida.id_unidad_medida,
		unidad_medida.abreviatura as medida";
			
			$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
			$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	
			$item = $this->main->getListSelect('item', $select,array('item.item'=>'ASC', 'grupo.nombre_grupo' =>'ASC','sub_grupo.descripcion'=>'ASC'),null, '10');
			//$data['items_json'] = json_encode($data['item']); 


	$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
	
	$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


	$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

	
	$grupo1 = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'ASC'),  array('estado'=>'AC'));

	$data['dropdown_grupo1']  = $this->main->dropdown($grupo1,'Seleccionar');
	
	$sgrupo1 = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));

	$data['dropdown_sgrupo']= $this->main->dropdown($sgrupo1,'TODOS');
	
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_fndr', $data);
	}

	// fin fndr
	
	//listado de items para calculo con parametros fps 
	
	public function fps()
	{


		$select = "item.id_item, 
			item.item, item.id_unidad, 
			item.precio, item.estado, 
			item.grupo as grupo, 
			item.subgrupo as subgrupo, 
			grupo.id_grupo, grupo.nombre_grupo, 
			sub_grupo.id_subgrupo, sub_grupo.descripcion , 
			unidad_medida.id_unidad_medida,
			unidad_medida.abreviatura as medida";
				
				$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
				$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
				$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		
				$item = $this->main->getListSelect('item', $select,array('item.item'=>'ASC', 'grupo.nombre_grupo' =>'ASC','sub_grupo.descripcion'=>'ASC'),null, '10');
				//$data['items_json'] = json_encode($data['item']); 
	

		$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		
		$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


		$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

		
		$grupo1 = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'ASC'),  array('estado'=>'AC'));
	
		$data['dropdown_grupo1']  = $this->main->dropdown($grupo1,'Seleccionar');
		
		$sgrupo1 = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));
	
		$data['dropdown_sgrupo']= $this->main->dropdown($sgrupo1,'TODOS');
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_fps', $data);
	}

	// listadon de items para calculo con parametros upre
	
	public function upre()
	{

		$select = "item.id_item, 
		item.item, item.id_unidad, 
		item.precio, item.estado, 
		item.grupo as grupo, 
		item.subgrupo as subgrupo, 
		grupo.id_grupo, grupo.nombre_grupo, 
		sub_grupo.id_subgrupo, sub_grupo.descripcion , 
		unidad_medida.id_unidad_medida,
		unidad_medida.abreviatura as medida";
			
			$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
			$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	
			$item = $this->main->getListSelect('item', $select,array('item.item'=>'ASC', 'grupo.nombre_grupo' =>'ASC','sub_grupo.descripcion'=>'ASC'),null, '10');
			//$data['items_json'] = json_encode($data['item']); 


	$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
	
	$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


	$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

	
	$grupo1 = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'ASC'),  array('estado'=>'AC'));

	$data['dropdown_grupo1']  = $this->main->dropdown($grupo1,'Seleccionar');
	
	$sgrupo1 = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));

	$data['dropdown_sgrupo']= $this->main->dropdown($sgrupo1,'TODOS');
		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_upre', $data);
	}

	//listado de items para calculo con parametros obras públicas
	
	public function obras_publicas()
	{


		$select = "item.id_item, 
		item.item, item.id_unidad, 
		item.precio, item.estado, 
		item.grupo as grupo, 
		item.subgrupo as subgrupo, 
		grupo.id_grupo, grupo.nombre_grupo, 
		sub_grupo.id_subgrupo, sub_grupo.descripcion , 
		unidad_medida.id_unidad_medida,
		unidad_medida.abreviatura as medida";
			
			$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
			$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	
			$item = $this->main->getListSelect('item', $select,array('item.item'=>'ASC', 'grupo.nombre_grupo' =>'ASC','sub_grupo.descripcion'=>'ASC'),null, '10');
			//$data['items_json'] = json_encode($data['item']); 


	$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
	
	$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


	$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

	
	$grupo1 = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'ASC'),  array('estado'=>'AC'));

	$data['dropdown_grupo1']  = $this->main->dropdown($grupo1,'Seleccionar');
	
	$sgrupo1 = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));

	$data['dropdown_sgrupo']= $this->main->dropdown($sgrupo1,'TODOS');

		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_obras_publicas', $data);
	}


	//listado de items para calculo con parametros obras públicas
	
	public function proman()
	{


		$select = "item.id_item, 
		item.item, item.id_unidad, 
		item.precio, item.estado, 
		item.grupo as grupo, 
		item.subgrupo as subgrupo, 
		grupo.id_grupo, grupo.nombre_grupo, 
		sub_grupo.id_subgrupo, sub_grupo.descripcion , 
		unidad_medida.id_unidad_medida,
		unidad_medida.abreviatura as medida";
			
			$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
			$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	
			$item = $this->main->getListSelect('item', $select,array('item.item'=>'ASC', 'grupo.nombre_grupo' =>'ASC','sub_grupo.descripcion'=>'ASC'),null, '10');
			//$data['items_json'] = json_encode($data['item']); 


	$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
	
	$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


	$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
	$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

	
	$grupo1 = $this->main->getListSelect('grupo','id_grupo, nombre_grupo',array('nombre_grupo'=>'ASC'),  array('estado'=>'AC'));

	$data['dropdown_grupo1']  = $this->main->dropdown($grupo1,'Seleccionar');
	
	$sgrupo1 = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',array('descripcion'=>'ASC'), array('estado'=>'AC'));

	$data['dropdown_sgrupo']= $this->main->dropdown($sgrupo1,'TODOS');

		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_proman', $data);
	}

	// fin listado items para calculo con parametros de  obras publicas 

	
	/**
	 *  Registra items
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function registrar_item()
	{
		$item = array_map('strtoupper', $this->input->post('item'));
	//	$esp=  $this->input->post('especificacion');
		$item['fecha_item']=Date ('d-m-Y');		
		
		$this->form_validation->set_rules('item[grupo]', lang('grupo'), 'trim|required');
		$this->form_validation->set_rules('item[subgrupo]', lang('subgrupo'), 'trim|required');
		$this->form_validation->set_rules('item[item]', lang('item.i'), 'trim|required');
		$this->form_validation->set_rules('item[id_unidad]', lang('insumo.medida'), 'trim|required');
		$this->form_validation->set_rules('item[estado]', lang('estado'), 'trim|required');
		
        if ($this->form_validation->run())         {            
        	$existe =	$this->main->total('item', array('item'=>$item['item']));
			if($existe){        
			         $this->session->set_flashdata('warning',lang('registro.duplicado'));   
			          audit("SE HA REGISTRADO EL ITEM".$item['item']);       
			          redirect('item');            
			           }
					else{      
						 $id_item=$this->main->insert('item', $item);
      			$this->session->set_flashdata('success', lang('registro.item'));

      			audit("SE HA REGISTRADO EL ITEM ".$item['item']);

      			redirect('item');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('item');
		}
	}


	// public function registrar_item_archivos()
	// {
		
	// 	if($this->input->post('item')!=''){

		
	// 	$item = array_map('strtoupper', $this->input->post('item'));
	// 	$esp=  $this->input->post('especificacion');
	// 	$ficha=  $this->input->post('ficha');
	// 	$esp_ant=  $this->input->post('especificacion_ant');
	// 	$ficha_ant=  $this->input->post('ficha_ant');
	// 	  /*  echo "<pre>";
	// 		print_r($_FILES['especificacion']['type']);		
	// 		echo"</pre>";
	// 		die();    */



	// 		/************************************* */

	// 			$filename = $_FILES['especificacion']['name']; 
	// 			$name2=explode(".", $filename);
	// 			$newName=  $name2[0]."_c";
	// 			$newName= $newName.".pdf";
			

	// 			$srcfile= $_FILES['especificacion']['tmp_name']; //"/var/www/html/preinversion/public/archivos/especificaciones/".$filename;
	// 			$srcfile_new= "/var/www/html/preinversion/public/archivos/especificaciones/".$newName; 
	// 			/* print_r($srcfile);
	// 			print_r($srcfile_new);// die();
	// 			 */
						
	// 			// path of saved encrypted pdf file by fdpi
	// 		//	$dest_file = 'pdf-encrypted/encrypted-'.$random.'.pdf';
									
	// 			// read pdf file first line because pdf first line contains pdf version information
	// 			$filepdf = fopen($srcfile,"r");
	// 			if($filepdf) {
	// 				$line_first = fgets($filepdf);
	// 				fclose($filepdf);
	// 			}
	// 			else{
	// 				echo "error opening the file.";
	// 			} 
	// 			// extract number such as 1.4,1.5 from first read line of pdf file
	// 		 	preg_match_all('!\d+!', $line_first, $matches);
									
	// 			// save that number in a variable
	// 			$pdfversion = implode('.', $matches[0]);
 
	// 			// compare that number from 1.4(if greater than proceed with ghostscript)
	// 			//
				
	// 			if($pdfversion == "1.7"){ echo "<br>-----------".$pdfversion;
	// 				$this->session->set_flashdata('alert', " No se  adjunto la especificacion técnica, version incompatible, convierta su archivo a una version compatible con el sistema . HERRAMIENTA SUGERIDA :<a href='https://docupub.com/pdfconvert/'>https://docupub.com/pdfconvert/</a>  ,  seleccione Compatibility a 1.4, adjunte el archivo requerido y luego descargue el archivo compatible, para VOLVER a adjuntar.");
	// 				redirect('item'); 
	// 			}

	// 			if($pdfversion == "1.6"){ echo "<br>-----------".$pdfversion;
	// 				$this->session->set_flashdata('alert', " No se  adjunto la especificacion técnica, version incompatible, convierta su archivo a una version compatible con el sistema . HERRAMIENTA SUGERIDA :<a href='https://docupub.com/pdfconvert/'>https://docupub.com/pdfconvert/</a>  ,  seleccione Compatibility a 1.4, adjunte el archivo requerido y luego descargue el archivo compatible, para VOLVER a adjuntar.");
	// 				redirect('item'); 
	// 			}
	// 			if($pdfversion == "1.8"){ echo "<br>-----------".$pdfversion;
	// 				$this->session->set_flashdata('alert', " No se  adjunto la especificacion técnica, version incompatible, convierta su archivo a una version compatible con el sistema . HERRAMIENTA SUGERIDA :<a href='https://docupub.com/pdfconvert/'>https://docupub.com/pdfconvert/</a>  ,  seleccione Compatibility a 1.4, adjunte el archivo requerido y luego descargue el archivo compatible, para VOLVER a adjuntar.");
	// 				redirect('item'); 
	// 			}
	// 				/* echo 'sudo gs -dBATCH -dNOPAUSE -q -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -sOutputFile='.$srcfile_new.'  '.$srcfile.''; //die();
	// 				exec('sudo mv '.$srcfile_new.'  '.$srcfile.'' ); */
	// 		//	}
			
	// 	//	die();

	// 		/************************************ */

	// 			/** verificar si es readble */
	// 			$file=$_FILES['especificacion']['tmp_name'];
	// 			$file_tec=$_FILES['ficha']['tmp_name'];
	// 			if (is_readable($file)) 
	// 			{
	// 					if(file_exists($esp_ant)){ unlink($esp_ant); }				    
	// 							clearstatcache();	

	// 							/** verificar version */


	// 												/*archivos especificaciones tecnicas*/ 
	// 														$mi_imagen = 'especificacion';
	// 														$config['upload_path'] = "public/archivos/especificaciones/";
	// 														$config['file_name'] = "especificacion_".$item['id_item'];
														
	// 													//$config['allowed_types'] = "*";
	// 													$config['overwrite'] = TRUE;
	// 													$config['allowed_types'] = 'pdf';
	// 														$config['max_size'] = "20000";
	// 														// $config['max_width'] = "2000";
	// 														// $config['max_height'] = "2000";
														
	// 														$this->load->library('upload', $config);
	// 														$this->upload->initialize($config);
	// 														if (!$this->upload->do_upload($mi_imagen)) {
	// 																//*** ocurrio un error
	// 															/* $data['uploadError'] = $this->upload->display_errors();
	// 															echo $this->upload->display_errors(); */

	// 															$this->session->set_flashdata('alert', " No se  adjunto la especificacion técnica, no tiene formato PDF");
	// 															redirect('item');
	// 															//return;
	// 														} else
	// 															{	 
											
											
	// 																$archivo['especificacion'] = "public/archivos/especificaciones/".$this->upload->data('file_name');
	// 																$data['uploadSuccess'] = $this->upload->data();
	// 																$fichero="public/archivos/especificaciones/".$config['file_name'];
	// 																chmod ($fichero, 0777);
	// 															}
									
	// 			}						
	// 				else {
	// 							//echo 'El archivo no es legible sadasdas'.$file;
								
	// 								$this->session->set_flashdata('alert', " No se  adjuntaron  los archivos debido a el archivo no es legible");
	// 								redirect('item');
								
	// 					}

														
	// 					if (is_readable($file_tec)) {
	// 												if(file_exists($ficha_ant)){ unlink($ficha_ant);  }
	// 												clearstatcache();

	// 													/* archivos fichas */

	// 														$mi_imagen2 = 'ficha';
	// 														$config['upload_path'] = "public/archivos/fichas_tecnicas/";
	// 														$config['file_name'] = "ficha_".$item['id_item'];
	// 														$config['allowed_types'] = "*";
	// 														$config['overwrite'] = TRUE;
	// 														$config1['max_size'] = "6000";
	// 														// $config['max_width'] = "2000";
	// 														// $config['max_height'] = "2000";
															
	// 														$this->load->library('upload', $config);
	// 														$this->upload->initialize($config); 
	// 														if (!$this->upload->do_upload($mi_imagen2)) {
	// 																//*** ocurrio un error
	// 															 $data['uploadError'] = $this->upload->display_errors();
	// 															echo $this->upload->display_errors(); 

	// 															//$this->session->set_flashdata('alert', " No se  adjuntó  la ficha técnica, debido a el archivo no tiene formato PDF");
	// 															//redirect('item');
	// 															return;
	// 														} else
	// 															{	$fichero="public/archivos/fichas_tecnicas/". $this->upload->data('file_name');
																	
	// 																chmod ($fichero, 0755);
	// 																$archivo['ficha'] ="public/archivos/fichas_tecnicas/". $this->upload->data('file_name');
	// 																$data['uploadSuccess'] = $this->upload->data();
	// 															}

														
	// 			}										
	// 		else {
	// 					//echo 'El archivo no es legible sadasdas'.$file;
						
	// 						$this->session->set_flashdata('alert', " No se  adjuntaron  los archivos debido a el archivo no es legible");
	// 						redirect('item');
						
	// 			} 
	// 				/*fin archivos*/
										
			  			
	// 				$this->main->update('item', $archivo, array('id_item'=>$item['id_item'])); 
    //   			   $this->session->set_flashdata('success', lang('registro.item'));

    //   			   audit("SE HA REGISTRADO EL ITEM ".$item['item']);

				 
	// 			}else{
	// 				$this->session->set_flashdata('alert', " No se  adjuntaron  los archivos debido a el tamaño del archivo,  es demasiado grande");
	// 			}
	// 			redirect('item');
    //   			}
		
	public function registrar_item_archivos()
{
    // Verificar si se ha enviado el formulario
    if ($this->input->post('item') != '') {
        $item = array_map('strtoupper', $this->input->post('item'));
        $esp = $this->input->post('especificacion');
        $ficha = $this->input->post('ficha');
        $esp_ant = $this->input->post('especificacion_ant');
        $ficha_ant = $this->input->post('ficha_ant');

        // Verificar la carga del archivo de especificación
        if (!isset($_FILES['especificacion']) || $_FILES['especificacion']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('alert', "Error uploading the specification file.");
            redirect('item');
        }

        $filename = $_FILES['especificacion']['name'];
        $tmp_name = $_FILES['especificacion']['tmp_name'];
        $file_size = $_FILES['especificacion']['size'];

		
        $newName = pathinfo($filename, PATHINFO_FILENAME) . "_c.pdf";		
        $srcfile_new = "./public/archivos/especificaciones/" . $newName;
		
        // Verifica permisos de escritura en el directorio de destino
        if (!is_writable(dirname($srcfile_new))) {
			
            $this->session->set_flashdata('alert', "The destination directory is not writable.");
            redirect('item');
        }
	
        // Leer la versión del PDF
        if ($file_size > 0) {
            $filepdf = fopen($tmp_name, "r");
		
            if ($filepdf) {
                $line_first = fgets($filepdf);
                fclose($filepdf);

                preg_match_all('!\d+!', $line_first, $matches);
                $pdfversion = implode('.', $matches[0]);
			
                // Manejar la conversión de versión de PDF si es necesario
                if ($pdfversion > "1.4") {
                    // Verifica que Ghostscript esté accesible
                    // if (shell_exec('which gs') === null && shell_exec('where gswin64c') === null) {
                    //     $this->session->set_flashdata('alert', "Ghostscript is not installed or not in PATH.");
                    //     redirect('item');
                    // }

					
                    // ***local windows ***/
                   // $command = shell_exec('"C:\Program Files\gs\gs9.20\bin\gswin64c" -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -sOutputFile="'.$srcfile_new.'" "'.$tmp_name.'"'); // ACTUALIZA EL PDF 1.4
				
                    // *** servidor ****/
					 $command = shell_exec('gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dNOPAUSE -dQUIET -dBATCH -sOutputFile="'.$srcfile_new.'" "'.$tmp_name.'"');

                    // $command = "gs -dBATCH -dNOPAUSE -q -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -sOutputFile=" . escapeshellarg($srcfile_new) . " " . escapeshellarg($tmp_name);
                    // exec($command . " 2>&1", $output, $return_var);

                    // if ($return_var != 0) {
                    //     $this->session->set_flashdata('alert', "Error converting PDF to version 1.4. Error details: " . implode("\n", $output));
                    //     redirect('item');
                    // }

                    $tmp_name = $srcfile_new;
                } elseif (in_array($pdfversion, ["1.6", "1.7", "1.8"])) {
                    $this->session->set_flashdata('alert', "PDF version $pdfversion is incompatible. Please convert to version 1.4 using the suggested tool: <a href='https://docupub.com/pdfconvert/'>https://docupub.com/pdfconvert/</a>.");
                    redirect('item');
                }
            } else {
                $this->session->set_flashdata('alert', "Error opening the file.");
                redirect('item');
            }
        } else {
            $this->session->set_flashdata('alert', "The uploaded file is empty or unreadable.");
            redirect('item');
        }

        // Verificar si el archivo es legible
        if (!is_readable($tmp_name)) {
            $this->session->set_flashdata('alert', "Failed to read the uploaded file. Please check the file size and try again.");
            redirect('item');
        }

        // Configuración para la carga de archivos
        $config['upload_path'] = "./public/archivos/especificaciones/";
        $config['file_name'] = "especificacion_" . $item['id_item'];
        $config['allowed_types'] = 'pdf';
        $config['overwrite'] = TRUE;
        $config['max_size'] = "20000"; // Tamaño en KB

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        // Subir el archivo de especificación
        if (!$this->upload->do_upload('especificacion')) {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('alert', "Failed to upload the specification file. $error");
            redirect('item');
        } else {
            $archivo['especificacion'] = "public/archivos/especificaciones/" . $this->upload->data('file_name');
        }

        // Subir el archivo técnico
        if (isset($_FILES['ficha']) && $_FILES['ficha']['error'] === UPLOAD_ERR_OK) {
            $file_tec = $_FILES['ficha']['tmp_name'];
            if (is_readable($file_tec)) {
                if ($ficha_ant && file_exists($ficha_ant)) { unlink($ficha_ant); }
                clearstatcache();

                $config['upload_path'] = "./public/archivos/fichas_tecnicas/";
                $config['file_name'] = "ficha_" . $item['id_item'];
                $config['allowed_types'] = 'pdf';
                $config['overwrite'] = TRUE;
                $config['max_size'] = "6000"; // Tamaño en KB

                $this->upload->initialize($config);

                if (!$this->upload->do_upload('ficha')) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('alert', "Failed to upload the technical file. $error");
                    redirect('item');
                } else {
                    $archivo['ficha'] = "public/archivos/fichas_tecnicas/" . $this->upload->data('file_name');
                }
            } else {
                $this->session->set_flashdata('alert', "The technical file is not readable.");
                redirect('item');
            }
        } else {
            $this->session->set_flashdata('alert', "The technical file is missing or had an error during upload.");
            redirect('item');
        }


        // Actualizar la base de datos con las nuevas rutas de los archivos
        $this->main->update('item', $archivo, array('id_item' => $item['id_item']));
        $this->session->set_flashdata('success', lang('registro.item'));
        audit("SE HA REGISTRADO EL ITEM " . $item['id_item']);
        redirect('item');
    }
}

	

	
	
	



	/**
	 *  Edita y Actualiza un tipo de insumo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_item()
	{
	
		$item = array_map('strtoupper', $this->input->post('item'));
		$unidad_medida=$this->input->post('id_unidad_medida');
		/*$especificacion=$this->input->post('especificacion');
		$especificacion_ant=$this->input->post('especificacion_ant');
		$ficha=$_FILES['ficha']['name'];
		$ficha_ant=$this->input->post('ficha_ant');*/
		$grupo_ant=$this->input->post('grupo_ant');
		$subgrupo_ant=$this->input->post('subgrupo_ant');


		$this->form_validation->set_rules('item[grupo]', lang('grupo'), 'trim|required');
		$this->form_validation->set_rules('item[subgrupo]', lang('subgrupo'), 'trim|required');
		$this->form_validation->set_rules('item[item]', lang('item.i'), 'trim|required');
		$this->form_validation->set_rules('item[estado]', lang('estado'), 'trim|required');
		
		if(!isset($item['id_unidad'])){$item['id_unidad']=$unidad_medida;}


		if ($this->form_validation->run())
		{		
				$this->main->update('item', $item, array('id_item'=>$this->input->post('id_item')));
	      		$this->session->set_flashdata('info', lang('actualizado.item'));
	      		audit("SE HA EDITADO LA INFORMACION PRELIMINAR DEL ITEM".$this->input->post('id_item'));
	      		redirect('item');	      		
		}
		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('item');
		}
	}

/**
	 *  Registra Materiales por items
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function registrar_material_item()
	{
		$mat = array_map('strtoupper', $this->input->post('mat'));
		$material = array_map('strtoupper', $this->input->post('material'));
		//$id_insumo = array_map('strtoupper', $this->input->post('id_insumo'));
	
		$tipo_material=  $this->input->post('tipo_material');
		
		$it['fecha_item']=Date ('d-m-Y');
		$cantidad=$mat['cant'];
		$eliminados=$mat['cant_eliminados'];
		$item['id_item']=$mat['id_item'];
		$item['fecha']=Date ('d-m-Y');
		// echo "<pre>";
		// print_r( "cantidadaaa");
		// print_r($cantidad);
		// print_r( "Mt-----");
	//	print_r( count($this->input->post('id_insumo')));
	
	
//die();
		
		// echo "<br></pre>";
	//	die();

			//empezar a inabilitar los eliminados 
				if($eliminados>0)
				 {  $ins_eliminado= array_map('strtoupper', $this->input->post('del_id_item'));
					/* print_r( "eliminados");
					print_r($ins_eliminado); */
					for($k=0; $k<$eliminados; $k++)
					{							
							$items['estado']="DC";	
							$this->main->update('item_insumo', $items, array('id_insumo'=>$ins_eliminado[$k], 'id_item'=>$item['id_item']));
					}
				}

	

		if ($cantidad>0)
		{
			$canti = array_map('strtoupper', $this->input->post('canti'));
			$precio = array_map('strtoupper', $this->input->post('precio'));
			$id_insumo = array_map('strtoupper', $this->input->post('id_insumo'));
			$parcial = array_map('strtoupper', $this->input->post('parcial'));
			$id_unidad = array_map('strtoupper', $this->input->post('id_unidad'));
			// print_r( "Mcantt");
			// print_r( $canti);
			// print_r("precio");
			// print_r( $precio);
			// print_r("insumo");
			// print_r( $id_insumo);
			// print_r( count($canti));
			// die();
			
				for($i=0; $i<count($id_insumo); $i++)
				{	
					$item['id_insumo']=$id_insumo[$i];	
					$item['id_item']=$item['id_item'];
					$item['estado']="AC";
					$item['id_usuario']=$mat['usuario'];
					$item['cantidad']=$canti[$i];
					$item_m['cantidad']=$canti[$i];
					$item_m['fecha']=Date ('d-m-Y');
					$item_m['estado']="AC";
					$item_m['tipo']=$tipo_material;
					$b=0;
					$b1=0;
					$subtotal_item=0;
					$monto_total_item=0;
				
			
				// 	/********* verificar que items se van a inactivar y cuales a modificar ******/
				// 	/*** caso: cuando el item eliminado fue nuevamente creado en la grilla****/
					// if($eliminados>0)
					// {
					// 	$elim = array_map('strtoupper', $this->input->post('del_id_item'));
					// 	for($k=0; $k<$eliminados; $k++)
					// 	{	//$items['estado']="DC";	
					// 		if($item['id_insumo']==$elim[$k]){

					// 			$item_m['estado']="AC";
					// 			$this->main->update('item_insumo', $item_m, array('id_insumo'=>$item['id_insumo'], 'id_item'=>$item['id_item']));
		
					// 		$b=1;	$elim[$k]=0;
					// 		}
					// 	}
					// }
				

				// 	// buscamos el elemento en la base de datos
					$existe = $this->main->total('item_insumo', array('id_item'=>$mat['id_item'],'id_insumo'=>$item['id_insumo']));
					if($existe){
						$this->main->update('item_insumo', $item_m, array('id_insumo'=>$item['id_insumo'], 'id_item'=>$item['id_item']));
						audit("SE HA MODIFIDADO EL INSUMO ".$item['id_insumo']." AL ".$item['id_item']);
					}	
					else if(!$existe){
						$this->main->insert('item_insumo', $item);
						audit("SE HA AGREGADO EL INSUMO ".$item['id_insumo']." AL ".$item['id_item']);
					 }
//					
					 $monto_total_item+=$parcial[$i];  
					
					}

			

					//calcular el total final del item

					$select = 'item_insumo.*, insumo.id_insumo, insumo.precio';
					$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo' );	
					$item_insumo = $this->main->getListSelect('item_insumo', $select, null, array('id_item'=>$item['id_item'],'item_insumo.estado'=>'AC'));
					 $subtotal_item=0;
					$monto_total_item=0;
					foreach($item_insumo as $x){
						$subtotal_item=$x->cantidad *$x->precio;
						$monto_total_item+=$subtotal_item;
					}
					$it['precio']= $monto_total_item;
					$this->main->update('item', $it, array('id_item'=>$item['id_item']));
					$this->session->set_flashdata('success', lang('registro.item_insumo'));

		      		audit("SE HA MODIFICADO EL ITEM ".$item['id_item']);

				}   			
		
		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('item');
		}
      	
	redirect('item');
			
	}



		/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function analisis_precio()
		{
			$id_item= $this->input->post('item_id_item');
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC', 'insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC', 'insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo.descripcion as criterio, porcentaje_calculo.porcentaje, porcentaje_calculo.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		
		// echo "<pre>";
		// print_r($data);
		// echo "</pre>";
		// die();
		$this->load->view('items/analisis_precios', $data);
		}

		

		public function recalcular_item(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

			$item=	$recalcular['id_item'];	
		    $to=$recalcular['fecha'];


			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , 
			unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  
			item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                     ->where('item_insumo.id_item = ',$item)
                     ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q = $this->db->get();

        $data['item_material'] = $q->result();
      
        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
                     ->where('item_insumo.id_item = ',$item)
                     ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
                     ->where('item_insumo.id_item = ',$item)
                     ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q2 = $this->db->get();

        $data['item_herramienta'] = $q2->result();

        
		$select3="porcentaje_calculo.descripcion as criterio, porcentaje_calculo.porcentaje, porcentaje_calculo.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo',$select3, null, array('estado'=>'AC'));

		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$item));

		$this->load->view('items/recalcular_analisis_precios', $data);


		}


	// analisis upre
	/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function analisis_precio_upre()
		{
			$id_item= $this->input->post('item_id_item');
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_upre.descripcion as criterio, porcentaje_calculo_upre.porcentaje, porcentaje_calculo_upre.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_upre',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array( 'item.id_item'=>$id_item));
		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_upre(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));
			$item=$recalcular['id_item'];
					
		$to=$recalcular['fecha'];


			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                      ->where('item_insumo.id_item = ',$item)
                      ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q = $this->db->get();

        $data['item_material'] = $q->result();
        //return $array;



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
					 ->where('item_insumo.id_item = ',$item)
					 ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
					 ->where('item_insumo.id_item = ',$item)
					 ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q2 = $this->db->get();

        $data['item_herramienta'] = $q2->result();

        
		$select3="porcentaje_calculo_upre.descripcion as criterio, porcentaje_calculo_upre.porcentaje, porcentaje_calculo_upre.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_upre',$select3, null, array('estado'=>'AC'));
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));
		

		$this->load->view('items/recalcular_analisis_precios', $data);


		}

	// analisis fps
	/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function analisis_precio_fps()
		{
			$id_item= $this->input->post('item_id_item');
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_fps.descripcion as criterio, porcentaje_calculo_fps.porcentaje, porcentaje_calculo_fps.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fps',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));
		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_fps(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

					
		$to=$recalcular['fecha'];
		$item=$recalcular['id_item'];

			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                     ->where('item_insumo.id_item = ',$item)
                     ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q = $this->db->get();

        $data['item_material'] = $q->result();
        //return $array;



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
					 ->where('item_insumo.id_item = ',$item)
					 ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
					 ->where('item_insumo.id_item = ',$item)
					 ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q2 = $this->db->get();

        $data['item_herramienta'] = $q2->result();

        
		$select3="porcentaje_calculo_fps.descripcion as criterio, porcentaje_calculo_fps.porcentaje, porcentaje_calculo_fps.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fps',$select3, null, array('estado'=>'AC'));

		$select4="item.*, unidad_medida.descripcion, unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));
		

		$this->load->view('items/recalcular_analisis_precios', $data);


		}



	// analisis fndr
	/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function analisis_precio_fndr()
		{
			$id_item= $this->input->post('item_id_item');
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_fndr.descripcion as criterio, porcentaje_calculo_fndr.porcentaje, porcentaje_calculo_fndr.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fndr',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_fndr(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

					
		$to=$recalcular['fecha'];
		$item=$recalcular['id_item'];


			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                        ->where('item_insumo.id_item = ',$item)
                        ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q = $this->db->get();

        $data['item_material'] = $q->result();
        //return $array;



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
						->where('item_insumo.id_item = ',$item)
						->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
						->where('item_insumo.id_item = ',$item)
						->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q2 = $this->db->get();

        $data['item_herramienta'] = $q2->result();

        
		$select3="porcentaje_calculo_fndr.descripcion as criterio, porcentaje_calculo_fndr.porcentaje, porcentaje_calculo_fndr.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fndr',$select3, null, array('estado'=>'AC'));

		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));
		

		$this->load->view('items/recalcular_analisis_precios', $data);


		}

// anlaisis de precios obras publicas
// analisis fps
	/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function analisis_precio_obras()
		{
			$id_item= $this->input->post('item_id_item');
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_obras.descripcion as criterio, porcentaje_calculo_obras.porcentaje, porcentaje_calculo_obras.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_obras',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));
		// echo "<pre>";
		// print_r($data);
		// echo "</pre>";
		// die();
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_obras(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

					
		$to=$recalcular['fecha'];
		$item=$recalcular['id_item'];

			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                     ->where('item_insumo.id_item = ',$item)
                     ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q = $this->db->get();

        $data['item_material'] = $q->result();
        //return $array;



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
					 ->where('item_insumo.id_item = ',$item)
					 ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
					 ->where('item_insumo.id_item = ',$item)
					 ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q2 = $this->db->get();

        $data['item_herramienta'] = $q2->result();

        
		$select3="porcentaje_calculo_obras.descripcion as criterio, porcentaje_calculo_obras.porcentaje, porcentaje_calculo_obras.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_obras',$select3, null, array('estado'=>'AC'));

		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));
		

		$this->load->view('items/recalcular_analisis_precios', $data);


		}



		
// anlaisis de precios PRMAN
// analisis PROMAN
	/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function analisis_precio_proman()
	{
		$id_item= $this->input->post('item_id_item');
		$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

	$this->db->join('item', 'item.id_item = item_insumo.id_item');
	//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
	$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
	$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

	$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	$select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

	$this->db->join('item', 'item.id_item = item_insumo.id_item');
	$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
	$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
	$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
	
	$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

	$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

	$this->db->join('item', 'item.id_item = item_insumo.id_item');
	$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
	$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
	$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
	$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

	$select3="porcentaje_calculo_proman.descripcion as criterio, porcentaje_calculo_proman.porcentaje, 
	porcentaje_calculo_proman.codigo";
	$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_proman',$select3, null, array('estado'=>'AC'));
	
	$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));
	// echo "<pre>";
	// print_r($data);
	// echo "</pre>";
	// die();
	audit("SE HA LISTADO LOS ITEMS EXISTENTES");
	$this->load->view('items/analisis_precios', $data);
	}

	public function recalcular_item_proman(){
		$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

				
	$to=$recalcular['fecha'];
	$item=$recalcular['id_item'];

		$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
				->from('item_insumo')
				->where('log_insumo.fecha  <= ',$to)
				 ->where('log_insumo.tipo = ','1')
				 ->where('item_insumo.id_item = ',$item)
				 ->where('item_insumo.estado = ','AC')
				->join('item', 'item.id_item = item_insumo.id_item')
				->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
				->join('grupo', 'grupo.id_grupo = item.grupo')
				->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
				->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
				->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
				->order_by ('id_insumo DESC, id_log DESC');
				

	$q = $this->db->get();

	$data['item_material'] = $q->result();
	//return $array;



	$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
				->from('item_insumo')
				->where('log_insumo.fecha  <= ',$to)
				 ->where('log_insumo.tipo = ','2')
				 ->where('item_insumo.id_item = ',$item)
				 ->where('item_insumo.estado = ','AC')
				->join('item', 'item.id_item = item_insumo.id_item')
				->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
				->join('grupo', 'grupo.id_grupo = item.grupo')
				->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
				->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
				->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
				->order_by ('id_insumo DESC, id_log DESC');
				

	$q1 = $this->db->get();

	$data['item_mano_obra'] = $q1->result();



		  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
				->from('item_insumo')
				->where('log_insumo.fecha  <= ',$to)
				 ->where('log_insumo.tipo = ','3')
				 ->where('item_insumo.id_item = ',$item)
				 ->where('item_insumo.estado = ','AC')
				->join('item', 'item.id_item = item_insumo.id_item')
				->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
				->join('grupo', 'grupo.id_grupo = item.grupo')
				->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
				->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
				->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
				->order_by ('id_insumo DESC, id_log DESC');
				

	$q2 = $this->db->get();

	$data['item_herramienta'] = $q2->result();

	
	$select3="porcentaje_calculo_proman.descripcion as criterio, porcentaje_calculo_proman.porcentaje, porcentaje_calculo_proman.codigo";
	$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_proman',$select3, null, array('estado'=>'AC'));

	$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));
	

	$this->load->view('items/recalcular_analisis_precios', $data);


	}




// 
// fin de analisis de precios obras publicas
		
		

		/**
	 *  desglose_materiales
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function desglose_materiales()
		{
			$id_item=$this->input->post('item_id_item');
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'),null, null, null, array('item.grupo','grupo.id_grupo', 'item.subgrupo','sub_grupo.id_subgrupo','item_insumo.id_item_insumo','item.item','item.id_unidad','unidad_medida.id_unidad_medida','insumo.tipo','insumo.descripcion','insumo.precio'));

		// echo "<pre>";
		// print_r($data);
		// echo"</pre>";
		// die();
	   		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array( 'item.id_item'=>$id_item));
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/desglose_mat', $data);
		}
		

	
		
		/*
	 *  desglose_materiales
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function recalcular_items_desgloses()
	{

		$recalcular_d = array_map('strtoupper', $this->input->post('recalcular_d'));			
		$to=$recalcular_d['fecha'];
		$item=$recalcular_d['id_item'];
		$tipo=$recalcular_d['tipo'];
		$data['tipo']=$tipo;

		// echo "<pre>";
		//  print_r($item);
		//  echo "</pre>";
		//  die();

			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ',$tipo)
                     ->where('item_insumo.id_item = ',$item)
                     ->where('item_insumo.estado = ','AC')
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q = $this->db->get();

		$data['item_insumo'] = $q->result();
		// echo "<pre>";
		// print_r($data);
		// echo "</pre>";
		// die();

		$select4="item.*, unidad_medida.descripcion, unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
	$data['datos_item']=$this->main->getListSelect('item',$select4, null, array( 'item.id_item'=>$item));
	audit("SE HA LISTADO LOS ITEMS EXISTENTES");
	$this->load->view('items/recalcular_desgloses', $data);
	}
	

	/*desglose de mano de obra		
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function desglose_mano_obra()
		{
			$id_item=$this->input->post('item_id_item');
			

	   $select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo,
		sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida, 
		 item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		
		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array( 'item.id_item'=>$id_item));


		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/desglose_mano', $data);
		}


		

		/**
	 *  desglose herramientas
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function desglose_herramientas()
		{

			$id_item=$this->input->post('item_id_item');

	  $select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));


			$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array( 'item.id_item'=>$id_item));
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/desglose_herramienta', $data);
		}


		
		

		
	public function getAcumulados($id_item,$tipo){
		
		$select1 = "item_insumo.*, 
		item.id_item as item_id, 
		item.item as nombre_item, 
		insumo.precio,  
		insumo.id_insumo, 
		insumo.tipo,
		 tipo_insumo.id_tipo";

		
		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');			
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo  = insumo.tipo');
	
		
		
		$item_material =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC'), array('item_insumo.estado'=>'AC','insumo.tipo'=>$tipo, 'item.id_item'=>$id_item));
		//$info=json_encode($item_material);

		return $item_material;

	}

	public function ToObject($Array){ 
      
		// Clreate new stdClass object 
		$object = new stdClass(); 
		  
		// Use loop to convert array into object 
		foreach ($Array as $key => $value) { 
			if (is_array($value))
			 { 
				$value = $this->ToObject($value); 
			 } 
				$object->$key = $value; 
		} 
		return $object; 
	} 

	public function analisis_precio_unitarios_list($id_item, $formato)
		{
			if($formato==="PCA")
			{
				$select3="porcentaje_calculo.descripcion as criterio, porcentaje_calculo.porcentaje, porcentaje_calculo.codigo";
   
			   $porcentaje=$this->main->getListSelect('porcentaje_calculo',$select3, null, array('estado'=>'AC'));
			}
			elseif($formato==="PC_FPS")
			{			  // porcentaje actual del sistema formato FPS
					
						$select3="porcentaje_calculo_fps.descripcion as criterio, porcentaje_calculo_fps.porcentaje, porcentaje_calculo_fps.codigo";
   
						$porcentaje=$this->main->getListSelect('porcentaje_calculo_fps',$select3, null, array('estado'=>'AC'));
						
		   }elseif($formato==="PC_UPRE")
		   {
   
			 // porcentaje actual del sistema formato UPRE
			
				$select3="porcentaje_calculo_upre.descripcion as criterio, porcentaje_calculo_upre.porcentaje, porcentaje_calculo_upre.codigo";
   
				$porcentaje=$this->main->getListSelect('porcentaje_calculo_upre',$select3, null, array('estado'=>'AC'));
			
		   }
		   else if($formato==="PC_FNDR")
		   {
   
   
			 // porcentaje actual del sistema formato FNDR
		   
				$select3="porcentaje_calculo_fndr.descripcion as criterio, porcentaje_calculo_fndr.porcentaje, porcentaje_calculo_fndr.codigo";
   
				$porcentaje=$this->main->getListSelect('porcentaje_calculo_fndr',$select3, null, array('estado'=>'AC'));
			}
			else if($formato==="PC_OBRAS")
		   {
   
   
			 // porcentaje actual del sistema formato FNDR
		   
				$select3="porcentaje_calculo_obras.descripcion as criterio, porcentaje_calculo_obras.porcentaje, porcentaje_calculo_obras.codigo";
   
				$porcentaje=$this->main->getListSelect('porcentaje_calculo_obras',$select3, null, array('estado'=>'AC'));
			}
			else if($formato==="PC_PROMAN")
			{
	
	
			  // porcentaje actual del sistema formato FNDR
			
				 $select3="porcentaje_calculo_proman.descripcion as criterio, porcentaje_calculo_proman.porcentaje, porcentaje_calculo_proman.codigo";
	
				 $porcentaje=$this->main->getListSelect('porcentaje_calculo_proman',$select3, null, array('estado'=>'AC'));
			 }
			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');

		$item_material = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$item_mano_obra =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$item_herramienta = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));
	
		if(empty($item_material)){
			
			$acum_A=0;
		  }
		
		  if(empty($item_mano_obra)){
			
			$acum_B=0;
		  }
		
		  if(empty($item_herramienta)){
		  $acum_C=0;
		  }
		
				
		  $acum_A=0;
		   $A=0;
		   $B=0;
		   
		
			foreach ($item_material as $item_material){
			  $parcial=$item_material->cantidad * $item_material->precio_insumo;
			 
			  $acum_A+=(double)$parcial;
			}
				 
		   $numero=1;
		   $acum_B=0;
		  
		
		   foreach ($item_mano_obra as $item_mano_obra){
		  $parcial=$item_mano_obra->cantidad * $item_mano_obra->precio_insumo;
		  $acum_B+=(double)$parcial;
		
		  $numero++;
		}
		
		 
		
			
		   $numero=1;
		   $acum_C=0;
		   $monto_cs=0;
		   $O=0;
		
		   
		  foreach ($porcentaje as $porcentaje){
		
			  $descripcion_porcentaje= strtoupper($porcentaje->criterio);
			
			if (preg_match("/CARGAS SOCIALES/i", $descripcion_porcentaje)) 
			  {
				  $descripcion_porcentaje_cs=($descripcion_porcentaje);
				  $porcentaje_cs=($porcentaje->porcentaje);
				  $monto_cs= ($acum_B* $porcentaje_cs)/100;   
				  $monto_csF=number_format(floatval($monto_cs), 2, ',', '.');  
			  }
		
			if(preg_match("/IMPUESTO AL VALOR AGREGADO/i", $descripcion_porcentaje)) 
			{
			  $porcentaje_IVA=($porcentaje->porcentaje);
			  $descripcion_IVA=($descripcion_porcentaje);
			}
		
			if(preg_match("/HERRAMIENTAS MENORES/i", $descripcion_porcentaje)) {
			  $porcentaje_hm=($porcentaje->porcentaje);
			  $descripcion_hm=($descripcion_porcentaje);
			}
			 if(preg_match("/GASTOS GRALES Y ADMINISTRATIVOS/i", $descripcion_porcentaje)) {
			  $porcentaje_ADM=($porcentaje->porcentaje);
			  $descripcion_ADM=($descripcion_porcentaje);
			}
		
			if(preg_match("/UTILIDAD/i", $descripcion_porcentaje)) {
			  $porcentaje_UTIL=($porcentaje->porcentaje);
			  $descripcion_UTIL=($descripcion_porcentaje);
			}
		
			if(preg_match("/IMPUESTO A LAS TRANSACCIONES/i", $descripcion_porcentaje)) {
			  $porcentaje_IT=($porcentaje->porcentaje);
			  $descripcion_IT=($descripcion_porcentaje);
			}
		
		}
			if(( !isset($descripcion_porcentaje_cs))||(!isset($porcentaje_IVA))||( !isset($porcentaje_hm))||( !isset($porcentaje_ADM))||(!isset($porcentaje_UTIL))||( !isset($porcentaje_IT)))
			{
				$mensaje="uno de los parametros de porcentaje no esta configurado adecuadamente";
				return $mensaje;
			}
			else{
		 
				$suma=$acum_B + $monto_cs;
				$O= $suma*$porcentaje_IVA/100;
				//$format = number_format(floatval(0), 2);
					//$O=number_format ($O , 2 );
			 //  $OF=number_format(floatval($O), 2, '.', ','); 
			   $G=$acum_B+$monto_cs+$O;
			   //$GF=number_format(floatval($G),2, ',', '.');  	
				   			 
				   $numero=1;
				   $acum_C=0;     
		
				   foreach ($item_herramienta as $item_herramienta){
					   $parcial=$item_herramienta->cantidad * $item_herramienta->precio_insumo;
					   $acum_C+=(double)$parcial;
								
						//$C=number_format(floatval($acum_C), 2, ',', '.');  
						$numero++;
				}
			  
				 $H=$G*$porcentaje_hm/100;		
				 $I=$acum_C+$H;
				 $J=$acum_A+$G+$I;
				
				 
				 $L=$J*$porcentaje_ADM/100;
				
		
				//M UTILIDAD
				 $M=($J+$L)*$porcentaje_UTIL/100;
				
				// N PARCIAL
				 $N=floatval($J)+floatval($L)+floatval($M);
				
		
				   // IT
				$P=($N)*($porcentaje_IT)/100;
				
		
				 // Q TOTAL PRECIO UNITARIO
				  $Q=floatval($N)+floatval($P);
				  
		
				 // PRECIO ADOPTADO
				 $PA= $Q;//round($Q, 2);
				 //$PA=number_format(floatval($PA), 2, ',', '.');  
				 $PA_R=round($PA, 3);
		
		
		}
		return $PA_R;
		
		}


		public function fix_file(){

		$select="SELECT DISTINCT especificacion, item
		FROM  item
		WHERE estado = 'AC' and especificacion IS NOT NULL";

		$item = $this->db->query($select)->result();

		$name_archivos = [];
		$dañados=[];
		//especificacion
		foreach($item as $key => $value){
			
						if(($item[$key]->especificacion != '')|| ($item[$key]->especificacion != null)){

							//echo $item[$key]->especificacion."<br>" ;
							 if (is_readable($item[$key]->especificacion)) {
								// echo $item[$key]->especificacion."<br>";
								
							} else {
								
								array_push ( $dañados , $item[$key]->item);
								
							}
 
						//	print_r($item[$key]->especificacion);
							if(file_exists($item[$key]->especificacion)){	

								$filename=$item[$key]->especificacion;
								$nameAr=explode("/",$filename );
								$name1=$nameAr[3];
								$name2=explode(".", $name1);
								$newName=  $name2[0]."_c";
								$newName= $newName.".pdf";
								$srcfile=$filename;//realpath(__DIR__ . '/../../public/archivos/especificaciones/'.$name1);
								$srcfile_new=realpath(__DIR__ . '/../../public/archivos/especificaciones/').'/'.$newName;  
								

								exec('sudo chmod 777 -R public');
								exec('sudo gs -dBATCH -dNOPAUSE -q -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -sOutputFile='.$srcfile_new.'  '.$srcfile.''); 
								exec('sudo mv '.$srcfile_new.'  '.$srcfile.'' );
						
							}
						}

				}

				 $data['dañados']=$dañados;
				 audit("SE HA REALIZADO LA CONVERSION DE VERSIONES DE LAS ESPECIFICACIONES TÉCNICAS");
				$this->load->view('items/fixed', $data); 
 
		}

	}
