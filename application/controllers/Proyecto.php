<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proyecto extends CI_Controller {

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
	// 	// $this->edit_proyecto(null);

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

		$select = "proyecto.* ,usuario.id_usuario, usuario.funcionario, usuario.id_unidad, (select funcionario from usuario where id_usuario = proyecto.solicitante) as sol";
		$this->db->join('usuario', 'usuario.id_usuario = proyecto.id_usuario');
		
		$data['proyecto'] = $this->main->getListSelect('proyecto', $select,  array('nombre_proyecto'=>'ASC')); 
		$data['proyecto_json'] = json_encode($data['proyecto']);

		$personas = $this->main->getListSelect('usuario' , 'id_usuario, funcionario',array('funcionario'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_persona'] = $this->main->dropdown($personas, 'SELECCIONAR');
	

		$data['drp_estado']  =	array(''=>'SELECCIONAR','AC'=>'ACTIVO','DC'=>'INACTIVO');
		$data['condicion']  =	array(''=>'SELECCIONAR','PD'=>'PENDIENTE','RV'=>'REVISADO', 'AP'=>'ACEPTADO');

		

		audit("SE HA LISTADO LOS PROYECTOS EXISTENTES");
		$this->load->view('proyectos/proyectos', $data);
	}


	public function nuevo_proyecto()
	{
		$personas = $this->main->getListSelect('usuario' , 'id_usuario, funcionario',array('funcionario'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_persona'] = $this->main->dropdown($personas, 'SELECCIONAR');
	

		$data['drp_estado']  =	array(''=>'SELECCIONAR','AC'=>'ACTIVO','DC'=>'INACTIVO');
		$data['condicion']  =	array(''=>'SELECCIONAR','PD'=>'PENDIENTE','RV'=>'REVISADO', 'AP'=>'ACEPTADO');

		$this->load->view('proyectos/nuevo_proyectos', $data);
	}




	public function edit_proyecto()  
	{
		$data['dato']=$this->input->post('pr_id_proyecto');
		$personas = $this->main->getListSelect('usuario' , 'id_usuario, funcionario',array('funcionario'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_persona'] = $this->main->dropdown($personas, 'SELECCIONAR');
	

		$data['drp_estado']  =	array(''=>'SELECCIONAR','AC'=>'ACTIVO','DC'=>'INACTIVO');
		$data['condicion']  =	array(''=>'SELECCIONAR','PD'=>'PENDIENTE','RV'=>'REVISADO', 'AP'=>'ACEPTADO');

		
		$this->load->view('proyectos/editar_proyecto.php', $data);
	}
	
	
	/**
	 *  Registra proyectos
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function registrar_proyecto()
	{
		$proyecto = array_map('strtoupper', $this->input->post('proyecto'));
	

	// echo "<pre>";
	// print_r($proyecto);
	// echo "</pre>";	
	//die();
		$this->form_validation->set_rules('proyecto[nombre_proyecto]', lang('proyecto'), 'trim|required');
		$this->form_validation->set_rules('proyecto[fecha]', lang('fecha'), 'trim|required');
		$this->form_validation->set_rules('proyecto[latitud]', lang('ubicacion'), 'trim|required');
		$this->form_validation->set_rules('proyecto[responsable]', lang('responsable'), 'trim|required');
		$this->form_validation->set_rules('proyecto[solicitante]', lang('solicitante'), 'trim|required');
		$this->form_validation->set_rules('proyecto[observaciones]', lang('observacion'), 'trim|required');
		$this->form_validation->set_rules('proyecto[estado]', lang('estado'), 'trim|required');
		$this->form_validation->set_rules('proyecto[aprobado]', lang('condicion'), 'trim|required');
		
	
		if ($this->form_validation->run())
		{
			$existe = $this->main->total('proyecto', array('nombre_proyecto'=>$proyecto['nombre_proyecto']));
			if($existe){
				$this->session->set_flashdata('success', lang('registro.duplicado'));
      			audit("SE HA REGISTRADO EL PROYECTO ".$proyecto['nombre_proyecto']);
      			redirect('proyecto');
			}
			else{
				$this->main->insert('proyecto', $proyecto);

      			$this->session->set_flashdata('success', lang('registro.proyecto'));

      			audit("SE HA REGISTRADO EL PROYECTO ".$proyecto['nombre_proyecto']);

      			redirect('proyecto');
      			}
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('proyecto');
		}
	}

	/**
	 *  Edita y Actualiza un tipo de insumo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */

	public function editar_proyecto()
	{
	
		$proyecto = array_map('strtoupper', $this->input->post('proyecto'));
		
		$this->form_validation->set_rules('proyecto[nombre_proyecto]', lang('proyecto'), 'trim|required');
		$this->form_validation->set_rules('proyecto[fecha]', lang('fecha'), 'trim|required');
		$this->form_validation->set_rules('proyecto[ubicacion]', lang('ubicacion'), 'trim|required');
		$this->form_validation->set_rules('proyecto[responsable]', lang('responsable'), 'trim|required');
		$this->form_validation->set_rules('proyecto[solicitante]', lang('solicitante'), 'trim|required');
		$this->form_validation->set_rules('proyecto[observaciones]', lang('observacion'), 'trim|required');
		$this->form_validation->set_rules('proyecto[estado]', lang('estado'), 'trim|required');
		$this->form_validation->set_rules('proyecto[aprobado]', lang('condicion'), 'trim|required');
		

		if ($this->form_validation->run())
		{
		
				$this->main->update('proyecto', $proyecto, array('id_proyecto'=>$this->input->post('id_proyecto')));

	      		$this->session->set_flashdata('info', lang('actualizado.proyecto'));

	      		audit("SE HA EDITADO UN PROYECTO".$proyecto['nombre_proyecto']);

	      		redirect('proyecto');
	      		
		}

		else
		{
			$this->session->set_flashdata('alert', validation_errors());
			redirect('proyecto');
		}
	}

	/**
	 *  Registra Materiales por items actualizado el 15/04/2020
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function registrar_item_proyecto()
	{
		$proyecto = array_map('strtoupper', $this->input->post('proyecto'));
		$elemento = array_map('strtoupper', $this->input->post('elemento'));
		$prio = array_map('strtoupper', $this->input->post('prio'));
		$iditem = array_map('strtoupper', $this->input->post('iditem'));
		$canti = array_map('strtoupper', $this->input->post('canti'));
		$precio = array_map('strtoupper', $this->input->post('precio'));
		$proy['precio']= $this->input->post('item_precio');		
		$cantidad=$proyecto['cant']; //proyecto[cant]	
		$eliminados=$proyecto['cant_eliminados'];
		$agregados=$this->input->post('cantidad_agregados');
		
		$item['fecha']=Date ('d-m-Y');	
		if (($agregados>0) ||($eliminados>0))
		{
			if($agregados>0)
			{			
				for($i=0; $i<$agregados; $i++)
					{	
						$item['id_proyecto']=$proyecto['id_proyecto'];	
						$item['id_item']=$iditem[$i];//$this->input->post('iditem-'.$i.'');
							$item['precio']=$precio[$i];//$this->input->post('precio-'.$i.'');
							$item['cantidad']=$canti[$i];//$this->input->post('cantidad-'.$i.'');
							$item['prioridad']=$prio[$i];//$this->input->post('prio-'.$i.'');
							$item['estado']="AC";
							$item['id_usuario']=$proyecto['usuario'];						
							
							$existe = $this->main->total('proyecto_item', array('id_proyecto'=>$proyecto['id_proyecto'],'id_item'=>$item['id_item'],'estado'=>'AC'));
							
							if($existe){

							$id_proyecto=$proyecto['id_proyecto'];	
							$id_item=$iditem[$i];
							$items['precio']=$precio[$i];
							$items['cantidad']=$canti[$i];
							$items['prioridad']=$prio[$i];
							$estado="AC";
							$items['id_usuario']=$proyecto['usuario'];						
							
								$this->main->update('proyecto_item', $items, array('id_proyecto'=>$id_proyecto, 'id_item'=>$id_item, 'estado'=>$estado));
							}
							else{
							
								$this->main->insert('proyecto_item', $item);
								audit("SE HA AGREGADO EL ITEM ".$item['id_item']."DEL".$proyecto['id_proyecto']);
								}
					}	
				}
			if($eliminados>0)
			{
				for($k=1; $k<=$eliminados; $k++)
				{
					$items['estado']="DC";
					print_r($this->input->post('del_id_item'.$k.''));
					$sql=$this->main->update('proyecto_item', $items, array('id_proyecto'=>$proyecto['id_proyecto'],'id_item'=>$this->input->post('del_id_item'.$k.'')));
					
				}
							
		      			 audit("SE HA QUITADO EL ITEM ".$item['id_item']."DEL".$proyecto['id_proyecto']);

		      			
			}

					$this->main->update('proyecto', $proy, array('id_proyecto'=>$proyecto['id_proyecto']));
					$this->session->set_flashdata('success', lang('registro.item_proyecto'));

		      			
		}
		else
		{	  for($i=0; $i<count($iditem); $i++)
				{	
						$id_proyecto=$proyecto['id_proyecto'];	
						$id_item=$iditem[$i];
						$items['precio']=$precio[$i];
						$items['cantidad']=$canti[$i];
						$items['prioridad']=$prio[$i];
						$estado="AC";
						$items['id_usuario']=$proyecto['usuario'];						
						
							$this->main->update('proyecto_item', $items, array('id_proyecto'=>$id_proyecto, 'id_item'=>$id_item, 'estado'=>$estado));
				}
			$this->session->set_flashdata('alert', validation_errors());
			redirect('proyecto');
		}
      		redirect('proyecto');
			
	}


	// presupuesto por rubros
	public function presupuesto_rubro()	
	{	
		$proyecto=$this->input->post('pr_id_proyecto');
		 $select = "proyecto_item.*, proyecto.id_proyecto, proyecto.nombre_proyecto, item.id_item as item_id, item.item as nombre_item, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo ";

		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		$this->db->join('item', 'item.id_item = proyecto_item.id_item');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');		
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		
		$data['items_proyecto'] =  $this->main->getListSelect('proyecto_item', $select,  array( 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$proyecto ),null,null,null,array(' grupo.id_grupo',' grupo.nombre_grupo',' sub_grupo.id_subgrupo','proyecto_item.id_proyecto_item','proyecto.id_proyecto','item.id_item'));
// sacamos los acumulados
   		$proy=$data['items_proyecto'];
   		$miArray = new stdClass(); 
   		$acum_mat=0;
   		$miArray=array();
   		$nproy=count($proy);
		$k=0;
	
	foreach ($proy  as $items_proyecto)
		{
          $id=$items_proyecto->id_proyecto;
          $id_item=$items_proyecto->id_item;
          $desc_item=$items_proyecto->nombre_item;
		  $nombre_proy=$items_proyecto->nombre_proyecto;
		  
		  $id_grupo=$items_proyecto->id_grupo;
		  $grupo=$items_proyecto->nombre_grupo;
		  $id_subgrupo=$items_proyecto->id_subgrupo;
		  $subgrupo=$items_proyecto->subgrupo;
         

          $m=$this->getAcumulados($id,$id_item,'1');
          $mano=$this->getAcumulados($id,$id_item,'2');
          $hrm=$this->getAcumulados($id,$id_item,'3');
		
		 
         
        if(empty($m)){
        	    $miArray[$k]=array( 'id_proyecto'=>$id,
							        'id_item'=>$id_item,
							        'descripcion'=>$desc_item,
							        'materiales'=>0
			          				);
        }
        if(empty($mano)){
        	    $miArray[$k]=array( 'id_proyecto'=>$id,
							        'id_item'=>$id_item,
							        'descripcion'=>$desc_item,
							        'mano_obra'=>0
			          				);
        }
         if(empty($hrm)){
        	    $miArray[$k]=array( 'id_proyecto'=>$id,
							        'id_item'=>$id_item,
							        'descripcion'=>$desc_item,
							        'herramientas'=>0
			          				);
        }
       // else{
		   if(!empty($m) || !empty($mano) || !empty($hrm) ){
        	$n=count($m);
        	$nm=count($mano);
        	$nh=count($hrm);
           	$acum_mat=0;
           	$acum_mano=0;
           	$acum_hrm=0;
        	
       
		         for ($i=0; $i<$n; $i++) 
		            { 
					   $cant=$m[$i]->cantidad; 
					   $cant=round($cant, 4);
					   $precio=$m[$i]->precio; 
					   $precio=round($precio, 2);
		               $parcial=$cant*$precio;
		               $acum_mat=$acum_mat+ $parcial;
		              
		             }
		              for ($a=0; $a<$nm; $a++) 
		            { 
					   $cant=$mano[$a]->cantidad; 
					   $cant=round($cant, 4);
					   $precio=$mano[$a]->precio; 
					   $precio=round($precio, 2);
		               $parcial=$cant*$precio;
		               $acum_mano=$acum_mano+ $parcial;
		              
		             }

		            for ($b=0; $b<$nh; $b++) 
		            { 
					   $cant=$hrm[$b]->cantidad; 
					   $cant=round($cant, 4);
					   $precio=$hrm[$b]->precio; 
					   $precio=round($precio, 2);
		               $parcial=$cant*$precio;
		               $acum_hrm=$acum_hrm+ $parcial;
		              
		             }
		           
		             $miArray=array(    	
		             	'id_proyecto'=>$id,
		             	'nombre_proy'=>$nombre_proy,		             	 
						'id_item'=>$id_item,
						'descripcion'=>$desc_item,
						'materiales'=>$acum_mat,
						'mano_obra'=>$acum_mano,
						'herramientas'=>$acum_hrm,
						'id_grupo'=>$id_grupo,
						'grupo'=>$grupo,
						'id_subgrupo'=>$id_subgrupo,
						'subgrupo'=>$subgrupo
			           ); 

		              $convertedObj[$k] = $this->ToObject($miArray); 
		    		  //print_r($miArray);
					  $data['miArray']= $convertedObj;

		   }
		    $k++;
         }
		
               
		//audit("SE HA LISTADO LOS ITEMS EXISTENTES EN EL PROYECTO");
		$this->load->view('proyectos/presupuesto_rubros', $data);
	}



	// recalcular presupuesto por rubros
	
	// presupuesto por rubros
	public function Recal_presupuesto_rubro()
	{
		 $recalcular = array_map('strtoupper', $this->input->post('recalcular'));
		 $fecha=$recalcular['fecha'];
		 $id_proyecto=$recalcular['id_proyecto'];
		
		$this->form_validation->set_rules('proyecto[nombre_proyecto]', lang('proyecto'), 'trim|required');
		 

		 $select = "proyecto_item.*, proyecto.id_proyecto, proyecto.nombre_proyecto, item.id_item as item_id, item.item as nombre_item, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo ";

		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		$this->db->join('item', 'item.id_item = proyecto_item.id_item');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');		
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');


		//$data['items_proyecto'] =  $this->main->getListSelect('proyecto_item1', $select,  array( 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$id_proyecto ));

			
	 $data['items_proyecto'] =  $this->main->getListSelect('proyecto_item', $select,  array( 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$recalcular['id_proyecto'] ),null,null,null,array(' grupo.id_grupo',' grupo.nombre_grupo',' sub_grupo.id_subgrupo','proyecto_item.id_proyecto_item','proyecto.id_proyecto','item.id_item'));

		 //sacamos los acumulados
   		$proy=$data['items_proyecto'];
   		$miArray = new stdClass(); 
   		$miArray=array();
   		$nproy=count($proy);
   		$k=0;
   		 
   		  $acum_mat=0;							        	
		  $acum_hrm=0;
		  $acum_mano=0;
	foreach ($proy  as $items_proyecto)
		{
          $id=$items_proyecto->id_proyecto;
          $id_item=$items_proyecto->id_item;
          $desc_item=$items_proyecto->nombre_item;
          $nombre_proy=$items_proyecto->nombre_proyecto;

          $id_grupo=$items_proyecto->id_grupo;
		  $grupo=$items_proyecto->nombre_grupo;
		  $id_subgrupo=$items_proyecto->id_subgrupo;
		  $subgrupo=$items_proyecto->subgrupo;
         
         
         
					$this->db->select('item_insumo.id_item_insumo, item_insumo.id_insumo, item_insumo.id_item, item_insumo.cantidad,item.id_item as item_id, item.item as nombre_item, log_insumo.precio, log_insumo.fecha as fecha_log, log_insumo.id_log, log_insumo.id_insumo, log_insumo.tipo, tipo_insumo.id_tipo, proyecto_item.id_proyecto,  proyecto_item.id_item')
							 		->from('item_insumo')
					                ->where('log_insumo.fecha  <= ',$fecha)
					                ->where('log_insumo.tipo = ','1')
					                ->where('proyecto_item.estado = ','AC')
					                ->where('item_insumo.estado = ','AC')
					                ->where('proyecto_item.id_item = ',$id_item)
					                ->where('proyecto_item.id_proyecto = ',$id)
					                ->join('item', 'item.id_item = item_insumo.id_item')
					                ->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					                ->join('tipo_insumo', 'tipo_insumo.id_tipo = log_insumo.tipo')                
									->join('proyecto_item', 'proyecto_item.id_item = item_insumo.id_item')
									->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto')
									
									->order_by ('log_insumo.tipo ASC, log_insumo.id_insumo ASC, id_log DESC, item_insumo.id_item_insumo ASC');
									$q1 = $this->db->get();

					        		$m = $q1->result();
									
							$this->db->select('item_insumo.id_item_insumo, item_insumo.id_insumo, item_insumo.id_item, item_insumo.cantidad,item.id_item as item_id, item.item as nombre_item, log_insumo.precio, log_insumo.fecha as fecha_log, log_insumo.id_log, log_insumo.id_insumo, log_insumo.tipo, tipo_insumo.id_tipo, proyecto_item.id_proyecto,  proyecto_item.id_item')
							 		->from('item_insumo')
					                ->where('log_insumo.fecha  <= ',$fecha)
					                ->where('log_insumo.tipo = ','2')
					                ->where('proyecto_item.estado = ','AC')
					                ->where('item_insumo.estado = ','AC')
					                ->where('proyecto_item.id_item = ',$id_item)
					                ->where('proyecto_item.id_proyecto = ',$id)
					                ->join('item', 'item.id_item = item_insumo.id_item')
					                ->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					                ->join('tipo_insumo', 'tipo_insumo.id_tipo = log_insumo.tipo')                
									->join('proyecto_item', 'proyecto_item.id_item = item_insumo.id_item')
									->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto')
									
									->order_by ('log_insumo.tipo ASC, log_insumo.id_insumo ASC, id_log DESC, item_insumo.id_item_insumo ASC');
									$q2 = $this->db->get();

					        		$mano = $q2->result();

							
					        		$this->db->select('item_insumo.id_item_insumo, item_insumo.id_insumo, item_insumo.id_item, item_insumo.cantidad,item.id_item as item_id, item.item as nombre_item, log_insumo.precio, log_insumo.fecha as fecha_log, log_insumo.id_log, log_insumo.id_insumo, log_insumo.tipo, tipo_insumo.id_tipo, proyecto_item.id_proyecto,  proyecto_item.id_item')
							 		->from('item_insumo')
					                ->where('log_insumo.fecha  <= ',$fecha)
					                ->where('log_insumo.tipo = ','3')
					                ->where('proyecto_item.estado = ','AC')
					                ->where('item_insumo.estado = ','AC')
					                ->where('proyecto_item.id_item = ',$id_item)
					                ->where('proyecto_item.id_proyecto = ',$id)
					                ->join('item', 'item.id_item = item_insumo.id_item')
					                ->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					                ->join('tipo_insumo', 'tipo_insumo.id_tipo = log_insumo.tipo')                
									->join('proyecto_item', 'proyecto_item.id_item = item_insumo.id_item')
									->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto')
									
									->order_by ('log_insumo.tipo ASC, log_insumo.id_insumo ASC, id_log DESC, item_insumo.id_item_insumo ASC');
									$q3 = $this->db->get();
									$hrm = $q3->result();
									
							

										if(empty($m)){

								        	$miArray[$k]=array( 'id_proyecto'=>$id,
															    'id_item'=>$id_item,
															    'descripcion'=>$desc_item,
															    'materiales'=>0
											          			);
								        }
								        else{
								        	 $logm=0;
								        	
								        	 $loghrm=0;
								        	 $id_insumom="";
								        	
								        	 $id_insumohrm="";
								        	 $acum_mat=0;						        	
								        
									        	foreach ($m as $m) 
									        	{	 
									        		if($m->id_insumo == $id_insumom)
									                 {
											             $logm=0;
									        			 $id_insumom=$m->id_insumo;
											         }
											         else{
											              	if($m->id_log>=$logm)
												             { 
																	$cant=$m->cantidad; 
																	$cant=round($cant, 4);
																   $precio=$m->precio; 
																   $precio=round($precio, 2);
													               $parcial=$cant*$precio;
													               $acum_mat=$acum_mat+ $parcial;
													               $logm=$m->id_log;	
													               $id_insumom=$m->id_insumo;
					           	 							  }
											              }
												}
											}
								        
								       
								        if(empty($mano)){
								        	$miArray[$k]=array( 'id_proyecto'=>$id,
															    'id_item'=>$id_item,
															    'descripcion'=>$desc_item,
															    'mano_obra'=>0
											          			);
								        }else{ 
								        	  $logmano=0;
											  $id_insumo_mano="";
											  $acum_mano=0;
									        	foreach ($mano as $mano) 
									        	{	 //echo $m->id_insumo."+++";
									        		if($mano->id_insumo == $id_insumo_mano)
									                 {
											             $logmano=0;
									        			 $id_insumo_mano=$mano->id_insumo;
											         }
											         else{
											              	if($mano->id_log>=$logmano)
												             { 
																	$cant=$mano->cantidad; 
																	$cant=round($cant, 4);
																   $precio=$mano->precio; 
																   $precio=round($precio, 2);
													               $parcial=$cant*$precio;
													               $acum_mano=$acum_mano+ $parcial;
													               $logmano=$mano->id_log;
													           	   // echo $cant."*".$precio."=".$acum_mano;
													               $id_insumo_mano=$mano->id_insumo;
													              // echo "mat".$id_insumom;
					           	 							  }
											              }
												}
											}
								        


									if(empty($hrm)){
								        	$miArray[$k]=array( 'id_proyecto'=>$id,
															    'id_item'=>$id_item,
															    'descripcion'=>$desc_item,
															    'mano_obra'=>0
											          			);
								        }else{ 
								        	  $loghrm=0;
											  $id_insumo_hrm="";
											  $acum_hrm=0;
									        	foreach ($hrm as $hrm) 
									        	{	 //echo $m->id_insumo."+++";
									        		if($hrm->id_insumo == $id_insumo_hrm)
									                 {
											             $logmano=0;
									        			 $id_insumo_hrm=$hrm->id_insumo;
											         }
											         else{
											              	if($hrm->id_log>=$loghrm)
												             { 
																	$cant=$hrm->cantidad; 
																	$cant=round($cant, 4);
																   $precio=$hrm->precio; 
																   $precio=round($precio, 2);
													               $parcial=$cant*$precio;
													               $acum_hrm=$acum_hrm+ $parcial;
													               $loghrm=$hrm->id_log;
													           	 //   echo $cant."*".$precio."=".$acum_hrm;
													               $id_insumo_hrm=$hrm->id_insumo;
													              // echo "mat".$id_insumom;
					           	 							  }
											              }
												}
											}
						//if((!empty($m)&&(!empty($mano))&&(!empty($hrm)))
					//	{
					
					  $miArray=array(    	
		             	'id_proyecto'=>$id,
		             	'nombre_proy'=>$nombre_proy,		             	 
						'id_item'=>$id_item,
						'descripcion'=>$desc_item,
						'materiales'=>$acum_mat,
						'mano_obra'=>$acum_mano,
						'herramientas'=>$acum_hrm,
						'id_grupo'=>$id_grupo,
						'grupo'=>$grupo,
						'id_subgrupo'=>$id_subgrupo,
						'subgrupo'=>$subgrupo
			           ); 
			        

					 $convertedObj[$k] = $this->ToObject($miArray); 
		    		  //print_r($miArray);
					  $data['miArray']= $convertedObj;

					  $k++;
				

			

		 }
		 
		 
 
			/*  print_r("<pre>");
			// echo "*********************************items proyecto ************************************************";
			// print_r( $data['items_proyecto']);
			// echo "*********************************mi array  ************************************************";
		 	print_r( $data['miArray']);
		 	print_r("</pre>");
		 	die(); 
 */

		audit("SE HA RECALCULADO EL MONTO DEL PROYECTO  ".$id_proyecto." CON  FECHA ". $fecha." EL DIA ".Date ('d-m-Y'));
		$this->load->view('proyectos/presupuesto_rubros', $data);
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



	public function getAcumulados($id,$id_item,$tipo){
		
		$select1 = "item_insumo.*, item.id_item as item_id, item.item as nombre_item, insumo.precio,  insumo.id_insumo, insumo.tipo, tipo_insumo.id_tipo, proyecto.id_proyecto, proyecto_item.id_proyecto";

		
		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');			
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo  = insumo.tipo');
		$this->db->join('proyecto_item', 'proyecto_item.id_item = item.id_item');	
		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		
		
		$item_material =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC'), array('item_insumo.estado'=>'AC','proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$id, 'insumo.tipo'=>$tipo, 'proyecto_item.id_proyecto'=>$id, 'proyecto_item.id_item'=>$id_item));
		//$info=json_encode($item_material);

		return $item_material;

	}


	// recalcular acumulados
	
	public function Reclacular_getAcumulados($id,$id_item,$tipo, $fecha){

		$this->db->select('item_insumo.id_item_insumo, item_insumo.id_insumo, item_insumo.id_item, item_insumo.cantidad,item.id_item as item_id, item.item as nombre_item, log_insumo.precio, log_insumo.fecha as fecha_log, log_insumo.id_log, log_insumo.id_insumo, log_insumo.tipo, tipo_insumo.id_tipo, proyecto_item.id_proyecto,  proyecto_item.id_item')
		 		->from('item_insumo')
                ->where('log_insumo.fecha  <= ',$fecha)
                ->where('log_insumo.tipo = ',$tipo)
                ->where('proyecto_item.estado = ','AC')
                ->where('item_insumo.estado = ','AC')
                ->where('proyecto_item.id_item = ',$id_item)
                ->where('proyecto_item.id_proyecto = ',$id)
                ->join('item', 'item.id_item = item_insumo.id_item')
                ->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
                ->join('tipo_insumo', 'tipo_insumo.id_tipo = log_insumo.tipo')                
				->join('proyecto_item', 'proyecto_item.id_item = item_insumo.id_item')
				->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto')
				
				->order_by ('log_insumo.tipo ASC, log_insumo.id_insumo ASC, id_log DESC, item_insumo.id_item_insumo ASC');
				$q2 = $this->db->get();

        		$data = $q2->result();


		return $data;

	}

	public function super_unique($array,$key)
		{

		$temp_array = array();

		foreach ($array as &$v) {

		   if (!isset($temp_array[$v[$key]]))

		   $temp_array[$v[$key]] =& $v;

		}

		$array = array_values($temp_array);

		return $array;
		}



		public function resumen_incidencia()
		{

		 $resumen = array_map('strtoupper', $this->input->post('resumen'));
		 $proyecto = $resumen['id_proyecto'];
		 $formato = $this->input->post('formato');
		 $ahora=Date ('d-m-Y');
		 

		 if(($resumen['fecha']==null)&&($resumen['fecha']=="")){
		 	$resumen['fecha']=$ahora;
		 }

		 if($formato==="PCA")
		 {
		 	$select3="porcentaje_calculo.descripcion as criterio, porcentaje_calculo.porcentaje, porcentaje_calculo.codigo";

			$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo',$select3, null, array('estado'=>'AC'));
		 }
		 elseif($formato==="PC_FPS")
		 {			  // porcentaje actual del sistema formato FPS
				 
				 	$select3="porcentaje_calculo_fps.descripcion as criterio, porcentaje_calculo_fps.porcentaje, porcentaje_calculo_fps.codigo";

					$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fps',$select3, null, array('estado'=>'AC'));
		 			
		}elseif($formato==="PC_UPRE")
		{

		  // porcentaje actual del sistema formato UPRE
		 
		 	$select3="porcentaje_calculo_upre.descripcion as criterio, porcentaje_calculo_upre.porcentaje, porcentaje_calculo_upre.codigo";

			$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_upre',$select3, null, array('estado'=>'AC'));
		 
		}
		else if($formato==="PC_FNDR")
		{


		  // porcentaje actual del sistema formato FNDR
		
		 	$select3="porcentaje_calculo_fndr.descripcion as criterio, porcentaje_calculo_fndr.porcentaje, porcentaje_calculo_fndr.codigo";

			$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fndr',$select3, null, array('estado'=>'AC'));
		 }
		 else if($formato==="PC_OBRAS")
		{


		  // porcentaje actual del sistema formato FNDR
		
		 	$select3="porcentaje_calculo_obras.descripcion as criterio, porcentaje_calculo_obras.porcentaje, porcentaje_calculo_obras.codigo";

			$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_obras',$select3, null, array('estado'=>'AC'));
		 }



		/* $select = "proyecto_item.*, proyecto.id_proyecto, proyecto.nombre_proyecto, item.id_item as item_id, item.item as nombre_item, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo ";

		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		$this->db->join('item', 'item.id_item = proyecto_item.id_item');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');		
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		
		$data['items_proyecto'] =  $this->main->getListSelect('proyecto_item', $select,  array( 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$proyecto ));

*/

		// calcular valor total item y %
		
		$select = "proyecto_item.*, proyecto.id_proyecto, proyecto.nombre_proyecto, item.id_item as item_id, 
		item.item as nombre_item, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo ";

		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		$this->db->join('item', 'item.id_item = proyecto_item.id_item');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');		
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		
		$data['items_proyecto'] =  $this->main->getListSelect('proyecto_item', $select, 
		 array( 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ),
		 array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$proyecto ),null,null,null,
		 array('grupo.id_grupo', 'grupo.nombre_grupo', 'sub_grupo.id_subgrupo', 'sub_grupo.descripcion','proyecto.id_proyecto','proyecto_item.id_proyecto_item','item.id_item','item.item'));
	// sacamos los acumulados
   		$proy=$data['items_proyecto'];
   		$miArray = new stdClass(); 
   		$acum_mat=0;
   		$miArray=array();
   		$nproy=count($proy);
   		$k=0;
   		 //print_r($proy);
	foreach ($proy  as $items_proyecto)
		{
          $id=$items_proyecto->id_proyecto;
          $id_item=$items_proyecto->id_item;
          $desc_item=$items_proyecto->nombre_item;
		  $nombre_proy=$items_proyecto->nombre_proyecto; 
		  $id_grupo=$items_proyecto->id_grupo;
		  $grupo=$items_proyecto->nombre_grupo;
		  $id_subgrupo=$items_proyecto->id_subgrupo;
		  $subgrupo=$items_proyecto->subgrupo;
         

          $m=$this->getAcumulados($id,$id_item,'1');
          $mano=$this->getAcumulados($id,$id_item,'2');
          $hrm=$this->getAcumulados($id,$id_item,'3');

        // echo "<pre>";
        // print_r($hrm);
        // echo "</pre>";
        // die();
         
        if(empty($m)||empty($mano)||empty($hrm)){
	        if(empty($m)){
	        	    $miArray[$k]=array( 'id_proyecto'=>$id,
								        'id_item'=>$id_item,
								        'descripcion'=>$desc_item,
								        'materiales'=>0
				          				);
	        }
	        if(empty($mano)){
	        	    $miArray[$k]=array( 'id_proyecto'=>$id,
								        'id_item'=>$id_item,
								        'descripcion'=>$desc_item,
								        'mano_obra'=>0
				          				);
	        }
	        if(empty($hrm)){
	        	    $miArray[$k]=array( 'id_proyecto'=>$id,
								        'id_item'=>$id_item,
								        'descripcion'=>$desc_item,
								        'herramientas'=>0
				          				);
	        }
   		 }
        if($miArray){
        	$n=count($m);
        	$nm=count($mano);
        	$nh=count($hrm);
           	$acum_mat=0;
           	$acum_mano=0;
           	$acum_hrm=0;
        	 print_r($nm);
       
		         for ($i=0; $i<$n; $i++) 
		            { 
					   $cant=$m[$i]->cantidad; 
					   $cant=round($cant, 4);
					   $precio=$m[$i]->precio; 
					   $precio=round($precio, 2);
		               $parcial=$cant*$precio;
		               $acum_mat=$acum_mat+ $parcial;
		              
		             }
		              for ($a=0; $a<$nm; $a++) 
		            { 
					   $cant=$mano[$a]->cantidad; 
					   $cant=round($cant, 4);
					   $precio=$mano[$a]->precio; 
					   $precio=round($precio, 2);
		               $parcial=$cant*$precio;
		               $acum_mano=$acum_mano+ $parcial;
		              
		             }

		            for ($b=0; $b<$nh; $b++) 
		            { 
					   $cant=$hrm[$b]->cantidad; 
					   $cant=round($cant, 4);
					   $precio=$hrm[$b]->precio; 
					   $precio=round($precio, 2);
		               $parcial=$cant*$precio;
		               $acum_hrm=$acum_hrm+ $parcial;
		              
		             }
		           
		             $miArray=array(    	
		             	'id_proyecto'=>$id,
		             	'nombre_proy'=>$nombre_proy,		             	 
						'id_item'=>$id_item,
						'descripcion'=>$desc_item,
						'materiales'=>$acum_mat,
						'mano_obra'=>$acum_mano,
						'herramientas'=>$acum_hrm,
						'id_grupo'=>$id_grupo,
						'grupo'=>$grupo,
						'id_subgrupo'=>$id_subgrupo,
						'subgrupo'=>$subgrupo
			           ); 

		              $convertedObj[$k] = $this->ToObject($miArray); 
		    		  // print_r($miArray);
					  $data['miArray']= $convertedObj;

		   }
		    $k++;
         }
 

			/* echo "<pre>";
			 print_r( $data['miArray']);
			 echo "</pre>";
			 die();*/
		//audit("SE HA GENERADO EL RESUMEN POR INCIDENCIA DEL PROYECTO  ".$id_proyecto." EN FECHA". $fecha);
		$this->load->view('proyectos/resumen_incidencia', $data);
		}


		/**
	 *  desglose_insumo
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function calcular_desglose()
		{
			$desglose = array_map('strtoupper', $this->input->post('desglose'));
			$id_proy = $desglose['id_proy'];
			$tipo = $desglose['tipo'];

			// echo "<pre>";
			// print_r($desglose);
			// echo "</pre>";
			// die();
			$select = " proyecto_item.id_item as pi_id_item, proyecto_item.id_proyecto as pi_id_proyecto, proyecto_item.estado,	proyecto_item.prioridad,
						proyecto.id_proyecto, proyecto.nombre_proyecto,
						item.id_item as ii_id_item, item.item as nombre_item, 
						item_insumo.id_item as ii_id_item, item_insumo.id_insumo as ii_id_insumo, item_insumo.cantidad,
						insumo.id_insumo as i_id_insumo, insumo.descripcion as i_nombre_insumo, insumo.tipo , insumo.precio, insumo.unidad_medida,
						unidad_medida.abreviatura as u_unidad_medida					
						";
			$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
			$this->db->join('item', 'item.id_item = proyecto_item.id_item');
			$this->db->join('item_insumo', 'item_insumo.id_item = proyecto_item.id_item');
			$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
			$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
			
			$data['item_material'] = $this->main->getListSelect('proyecto_item', $select,  
			array('proyecto_item.prioridad'=>'ASC'), array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$id_proy, 'insumo.tipo'=>$tipo,  'proyecto_item.estado'=>'AC', 'insumo.estado'=>'AC'),null, null, null,null);

		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('proyectos/desglose_mat', $data);
		}
		
			/**
	 *  desglose_items
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function desglose_items()
	{
		
			$id_proy=$this->input->post('pr_id_proyecto');
			$tipo=$this->input->post('formato_pre');

			// primero actualizar precios de los items que estan involucrados
			$itemSql= $this->main->getListSelect('proyecto_item', 'id_item',array('id_item'=> 'ASC'), 
			 array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$id_proy));

	/*	
 echo "<pre>";
 print_r($tipo);
 echo "<br>";
 print_r($itemSql);
 echo "</pre>";
 die(); 
			  for($p=0; $p<count($itemSql); $p++){
				$id_itm=$itemSql[$p]->id_item;
				
				$resp=$this->precioItemIncidencia($id_itm,$tipo);
				echo "<pre>";
 print_r($resp);
  echo "</pre>";
			 } 
			
*/

			// empezar a crear arrays de datos para desglose
		$select = " proyecto_item.id_item as pi_id_item,
				    proyecto_item.id_proyecto as pi_id_proyecto, 
		            proyecto_item.estado,
			        proyecto_item.prioridad,
			        proyecto_item.cantidad as cantidad_item,
					proyecto.id_proyecto,
					proyecto.nombre_proyecto,
					item.id_item as ii_id_item, 
					item.item as nombre_item,
					item.grupo, item.subgrupo,
					item.id_unidad,
					item.precio,
					unidad_medida.abreviatura as u_unidad_medida,
					grupo.id_grupo, 
					grupo.nombre_grupo,
					sub_grupo.id_subgrupo, 
					sub_grupo.descripcion as nombre_subgrupo
									
					";
		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		$this->db->join('item', 'item.id_item = proyecto_item.id_item');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		
		//data['item_material']

		$item_material = $this->main->getListSelect('proyecto_item', $select,  
		array('proyecto_item.prioridad'=>'ASC'), array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$id_proy),null, null, null,
		array('proyecto.id_proyecto','proyecto_item.prioridad','proyecto_item.cantidad', 'item.grupo', 'grupo.id_grupo','sub_grupo.id_subgrupo',
		'item.subgrupo','proyecto_item.id_proyecto','item.id_item','unidad_medida.abreviatura','proyecto_item.id_item','proyecto_item.estado'));
		if(count($item_material)>0 )
		{
			
	 	for($p=0; $p<count($item_material); $p++){
			$id_itm=$item_material[$p]->pi_id_item;
			$canti=$item_material[$p]->cantidad_item;
			
			$precio=$this->precioItemIncidencia($id_itm,$tipo);
			$precioF= number_format(floatval($precio), 2, ',', '.'); 
			
			$parcial= $canti * $precio ;
			$parcialF=number_format(floatval($parcial) ,  2, ',', '.'); 

			$miArray[$p]=array( 
				'ii_id_item'=>$item_material[$p]->ii_id_item,			
				'pi_id_proyecto'=>$item_material[$p]->pi_id_proyecto,
				'estado'=>$item_material[$p]->estado,
				'prioridad'=>$item_material[$p]->prioridad, 
				'cantidad_item'=>$item_material[$p]->cantidad_item,
				'nombre_proyecto'=>$item_material[$p]->nombre_proyecto,
				'nombre_item'=>$item_material[$p]->nombre_item,
				'nombre_grupo'=>$item_material[$p]->nombre_grupo,
				'nombre_subgrupo'=>$item_material[$p]->nombre_subgrupo,
				'u_unidad_medida'=>$item_material[$p]->u_unidad_medida,
				'precio'=>$precio,
				'parcial'=>$parcialF	 							
				);
				//$i++;
				}
		}else{
			$miArray=[];
		}
		$data['item_material']=$miArray;
		/*  

		 [pi_id_proyecto] => 22
            [estado] => AC
            [prioridad] => 11
            [cantidad_item] => 29.43
            [id_proyecto] => 22
            [nombre_proyecto] => REMODELACION BLOQUE JICA HOSPITAL COCHABAMBA D.10
            [ii_id_item] => 1238
            [nombre_item] => EXCAVACIÓN CON MAQUINARIA H < 2M
            [grupo] => 7
            [subgrupo] => 39
            [id_unidad] => 62
            [precio] => 26.304232
            [u_unidad_medida] => m³
            [id_grupo] => 7
            [nombre_grupo] => 2.- OBRA GRUESA
            [id_subgrupo] => 39
            [nombre_subgrupo] => OBRAS CIVILES ARQ. 1
        )
 */





/* 

 echo "<pre>";
 print_r($miArray);
 echo "</pre>";
 die();  */
	audit("SE HA LISTADO LOS ITEMS EXISTENTES");
	$this->load->view('proyectos/desglose_items', $data);
	}
	
	/*
	 *  desglose_items
	 * @descript: Metodo de actualizacion de precios unitarios de items "precios con incidencias" 
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function precioItemIncidencia($id_item, $tipo)
	{			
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
	//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
	$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
	$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
	
	$item_mano_obra =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

	$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

	$this->db->join('item', 'item.id_item = item_insumo.id_item');
	//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
	$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
	$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
	$item_herramienta = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));
	$tabla='porcentaje_calculo';
	if($tipo=='PCA'){$tabla='porcentaje_calculo';}
	elseif($tipo=='PC_FPS'){$tabla='porcentaje_calculo_fps';}
	elseif($tipo=='PC_UPRE'){$tabla='porcentaje_calculo_upre';}
	elseif($tipo=='PC_FNDR'){$tabla='porcentaje_calculo_fndr';}
	elseif($tipo=='PC_OBRAS'){$tabla='porcentaje_calculo_obras';}
	$select3="$tabla.descripcion as criterio, $tabla.porcentaje, $tabla.codigo";
	$porcentaje=$this->main->getListSelect($tabla ,$select3, null, array('estado'=>'AC'));

	//  calculo precios con incidencias
		

$n=count($item_material);

if(empty($item_material)){
  //$A=0;
  $acum_A=0;
}

if(empty($item_mano_obra)){
  //$E=0;
  $acum_B=0;
}

if(empty($item_herramienta)){
$acum_C=0;
}
// $item=$id_item;

// $unidad=$unidad_item;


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
  }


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
		$monto_csF=number_format(floatval($monto_cs), 2, '.', ','); 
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
	   

  }
  else{

	  $suma=$acum_B + $monto_cs;
	  $O= $suma*$porcentaje_IVA/100;
	  $G=$acum_B+$monto_cs+$O;
	
		 $numero=1;
		 $acum_C=0;     

		 foreach ($item_herramienta as $item_herramienta){
			 $parcial=$item_herramienta->cantidad * $item_herramienta->precio_insumo;
			 $acum_C+=(double)$parcial;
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
	  $Q=floatval($N)+floatval($P);
	   

	   // PRECIO ADOPTADO
	   $PA= $Q;//round($Q, 2);
	//    $PA=number_format(floatval($PA), 2, '.', ',');
	//    $PA_R=round($PA, 2);
	
	//   $lit=convertir($PA);
	//   $txt='SON: '.$lit.' BOLIVIANOS.';4

// 	echo "<pre>";
// print_r($PA."----".$id_item);
// echo "</pre>";
// die();

	$actualizar['precio']=$PA;
	//$this->main->update('item', $actualizar, array('id_item'=>$id_item));
	/* echo "<pre>"; 
	print_r($PA);
	echo "</pre>";
	die(); */
			return $PA;

     }


}


	/* * impresion de precios unitarios del proyecto
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function imprimir_precios_unitarios()
	{ 
	
	 $id_proy=$this->input->post('print_proy');
	 $tipo=$this->input->post('tipo');
		// listamos todos los items del proyecto, para luego generar sus precios unitarios 
		

		$proyItemSql= $this->main->getListSelect('proyecto_item', 'id_item, prioridad',array('prioridad'=>'ASC','id_item'=> 'ASC'), 
			 array('proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$id_proy,'proyecto_item.id_item!='=>null));

							
				// echo "<pre>*****".$id_proy;
				// print_r($proyItemSql);
				// echo "*****</pre>";
				// die();
			 for($p=0; $p<count($proyItemSql); $p++){
				$id_item=$proyItemSql[$p]->id_item;
			
				
				$selectmm = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, 
				sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida, 
				 item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo,
				  insumo.descripcion";

				$this->db->join('item', 'item.id_item = item_insumo.id_item');
				//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
				$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
				$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
				$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
				$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		
				$data['item_material'][$p] = $this->main->getListSelect('item_insumo', $selectmm,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC', 'insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));
		
				// $selectm = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

				// 	$this->db->join('item', 'item.id_item = item_insumo.id_item');
				// 	$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
				// 	$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
				// 	$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
				// 	$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
					
				// 	$data['item_material'][$p]=  $this->main->getListSelect('item_insumo1', $selectm,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

				

					$select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

					$this->db->join('item', 'item.id_item = item_insumo.id_item');
					//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
					$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
					$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
					$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
					$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
					
					$data['item_mano_obra'][$p]=  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC', 'insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

					// $data['item_mano_obra']=  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

					$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.abreviatura as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

						$this->db->join('item', 'item.id_item = item_insumo.id_item');
						//$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
						$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
						$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
						$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
						$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
						$data['item_herramienta'][$p]= $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC', 'insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));


						// $data['item_herramienta']= $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

						
						$select4="item.*, unidad_medida.descripcion,unidad_medida.abreviatura, unidad_medida.id_unidad_medida";
						$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
						$data['datos_item'][$p]=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));

						// $data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.id_item'=>$id_item));

		}		//end for
			 
	

						if($tipo == "PC_OBRAS"){ 
							$select3="porcentaje_calculo_obras.descripcion as criterio, porcentaje_calculo_obras.porcentaje, porcentaje_calculo_obras.codigo";
							$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_obras',$select3, null, array('estado'=>'AC'));
		
							}
						else if($tipo=="PC_FPS"){ 
							$select3="porcentaje_calculo_fps.descripcion as criterio, porcentaje_calculo_fps.porcentaje, porcentaje_calculo_fps.codigo";
							$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fps',$select3, null, array('estado'=>'AC'));
							}
						else if($tipo=="PC_FNDR"){ 
							$select3="porcentaje_calculo_fndr.descripcion as criterio, porcentaje_calculo_fndr.porcentaje, porcentaje_calculo_fndr.codigo";
							$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fndr',$select3, null, array('estado'=>'AC'));
						}
						else if($tipo=="PC_UPRE"){ 
							$select3="porcentaje_calculo_upre.descripcion as criterio, porcentaje_calculo_upre.porcentaje, porcentaje_calculo_upre.codigo";
							$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_upre',$select3, null, array('estado'=>'AC'));
						}
						else if($tipo=="PCA"){ 
							$select3="porcentaje_calculo.descripcion as criterio, porcentaje_calculo.porcentaje, porcentaje_calculo.codigo";
							$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo',$select3, null, array('estado'=>'AC'));
					    }

			
// echo "<pre>";
// print_r($data['porcentaje']);
//  print_r($tipo);
// // print_r($data['item_herramienta']);
// echo "</pre>";
// die();		 
				$this->load->view('proyectos/analisis_precios_print', $data);



	}


} // end class




 