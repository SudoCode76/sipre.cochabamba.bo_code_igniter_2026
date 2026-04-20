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


	public function __construct() {
		parent:: __construct();

		if(!$this->session->usuario)
			login();
	}


	public function index()
	{


		$select = "item.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida";
		//$this->db->join('grupo', 'grupo.id_grupo = sub_grupo.id_subgrupo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');

		$data['item'] = $this->main->getListSelect('item', $select,  array('item'=>'ASC'));

		

		$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		
		$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


		$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item', $data);
	}

	//fndr
	public function fndr()
	{


		$select = "item.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida";
		//$this->db->join('grupo', 'grupo.id_grupo = sub_grupo.id_subgrupo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');

		$data['item'] = $this->main->getListSelect('item', $select,  array('item'=>'ASC'));

		

		$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		
		$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


		$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_fndr', $data);
	}

	//fndr
	public function fps()
	{


		$select = "item.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida";
		//$this->db->join('grupo', 'grupo.id_grupo = sub_grupo.id_subgrupo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');

		$data['item'] = $this->main->getListSelect('item', $select,  array('item'=>'ASC'));

		

		$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		
		$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


		$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_fps', $data);
	}

	// upre
	
	public function upre()
	{


		$select = "item.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida";
		//$this->db->join('grupo', 'grupo.id_grupo = sub_grupo.id_subgrupo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');

		$data['item'] = $this->main->getListSelect('item', $select,  array('item'=>'ASC'));

		

		$data['estado']  =	array('AC'=>'ACTIVO', 'DC'=>'INACTIVO');
		
		$grupo = $this->main->getListSelect('grupo' , 'id_grupo, nombre_grupo',array('nombre_grupo'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_grupo'] = $this->main->dropdown($grupo, 'SELECCIONAR');


		$medida = $this->main->getListSelect('unidad_medida' , 'id_unidad_medida, descripcion',array('descripcion'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_medida'] = $this->main->dropdown($medida, 'SELECCIONAR');

		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/item_upre', $data);
	}

	/**
	 * Listado de proyecto del sistema
	 *
	 * @author 		Patricia M. Pinto Rodriguez
	 * @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 *
	 */

	public function items()
	{
		$select = "proyecto.* ";

		$data['proyecto'] = $this->main->getListSelect('proyecto', $select,  array('nombre_proyecto'=>'ASC'));		

		$personas = $this->main->getListSelect('usuario' , 'id_usuario, funcionario',array('funcionario'=>'DESC'), array('estado'=>'AC'));
		$data['dropdown_persona'] = $this->main->dropdown($personas, 'SELECCIONAR');
		$data['condicion']  =	array(''=>'SELECCIONAR','PD'=>'PENDIENTE','RV'=>'REVISADO', 'AP'=>'ACEPTADO');
		
		$data['estado']  =	array(''=>'SELECCIONAR','AC'=>'ACTIVO', 'DC'=>'INACTIVO');

		audit("SE HA LISTADO LOS PROYECTOS EXISTENTES");
		$this->load->view('administrador/proyecto', $data);
	}
	
	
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
			         $this->session->set_flashdata('success',lang('registro.duplicado'));   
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


	public function registrar_item_archivos()
	{
		$item = array_map('strtoupper', $this->input->post('item'));
		$esp=  $this->input->post('especificacion');
		$ficha=  $this->input->post('ficha');
		$esp_ant=  $this->input->post('especificacion_ant');
		$ficha_ant=  $this->input->post('ficha_ant');
		
		

		
        if(file_exists($esp_ant)){ unlink($esp_ant); }
					    
						
					/*archivos especificaciones tecnicas*/ 
							$mi_imagen = 'especificacion';
						    $config['upload_path'] = "public/especificaciones/";
						    $config['file_name'] = "e_t_".$item['item'];
						    $config['allowed_types'] = "*";
						    //$config['max_size'] = "50000";
						    $config['max_width'] = "2000";
						    $config['max_height'] = "2000";
						   
						    $this->load->library('upload', $config);
						    $this->upload->initialize($config);
						    if (!$this->upload->do_upload($mi_imagen)) {
									//*** ocurrio un error
						        $data['uploadError'] = $this->upload->display_errors();
						        echo $this->upload->display_errors();
						        return;
						    } else
					            {	 
									$archivo['especificacion'] = "public/especificaciones/".$this->upload->data('file_name');
									$data['uploadSuccess'] = $this->upload->data();
					            }

			  			

			  		if(file_exists($ficha_ant)){ unlink($ficha_ant);  }
					  

			  			  /* archivos fichas */

			  			  	$mi_imagen2 = 'ficha';
						    $config['upload_path'] = "public/fichas_tecnicas/";
						    $config['file_name'] = "ficha_".$item['item'];
						    $config['allowed_types'] = "*";
						   // $config1['max_size'] = "50000";
						    $config['max_width'] = "2000";
						    $config['max_height'] = "2000";
						    
						    $this->load->library('upload', $config);
						    $this->upload->initialize($config); 
						    if (!$this->upload->do_upload($mi_imagen2)) {
									//*** ocurrio un error
						        $data['uploadError'] = $this->upload->display_errors();
						        echo $this->upload->display_errors();
						        return;
						    } else
					            {	
									$archivo['ficha'] ="public/fichas_tecnicas/". $this->upload->data('file_name');
									$data['uploadSuccess'] = $this->upload->data();
					            }

			  			
					$this->main->update('item', $archivo, array('id_item'=>$item['id_item'])); 



		/*fin archivos*/
		
				

      			$this->session->set_flashdata('success', lang('registro.item'));

      			audit("SE HA REGISTRADO EL ITEM ".$item['item']);

      			redirect('item');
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
		$id_insumo = array_map('strtoupper', $this->input->post('id_insumo'));
		$canti = array_map('strtoupper', $this->input->post('canti'));
		$it['fecha_item']=Date ('d-m-Y');
		$cantidad=$mat['cant'];
		$eliminados=$mat['cant_eliminados'];
		$item['id_item']=$mat['id_item'];
		$item['fecha']=Date ('d-m-Y');
		$tpm = $this->input->post('tpm');
		 echo "<pre>";
		 echo "array mattttt";
		 print_r($id_insumo);
		//echo "array mat";
		// print_r($it);
		 echo "</pre>";/*
		// echo "----";
		// echo $cantidad."//////".$eliminados;
		// echo "----";
	*/
//die();	
  		
  			$sel = "item_insumo.*";
			$items_exist = $this->main->getListSelect('item_insumo', $sel, null, array('tipo'=>$tpm));

		if ($cantidad>0)
		{
			
				for($i=0; $i<$cantidad; $i++)
				{	
					$item['id_insumo']=$id_insumo[$i];	
					$item['id_item']=$item['id_item'];
					$item['estado']="AC";
					$item['id_usuario']=$mat['usuario'];
					$item['cantidad']=$canti[$i];
					$item_m['cantidad']=$canti[$i];
					$item_m['fecha']=Date ('d-m-Y');
					$item_m['estado']="AC";
					$item['tipo']=$tpm;
					$b=0;
					$b1=0;
				
					/********* verificar que items se van a inactivar y cuales a modificar ******/
					/*** caso: cuando el item eliminado fue nuevamente creado en la grilla****/
					/*if($eliminados>0)
					{
						$elim = array_map('strtoupper', $this->input->post('del_id_item'));
						for($k=0; $k<$eliminados; $k++)
						{	$items['estado']="DC";	
							if($item['id_insumo']==$elim[$k]){
							//	$this->main->update('item_insumo', $item_m, array('id_insumo'=>$item['id_insumo'], 'id_item'=>$item['id_item']));
							$b=1;	$elim[$k]=0;
							}
						}
					}			
*/
					//echo "----".$$item['id_insumo']."----";



		
				// buscamos el elemento en la base de datos
				/*	$existe = $this->main->total('item_insumo', array('id_item'=>$mat['id_item'],'id_insumo'=>$item['id_insumo']));
					 echo "<pre> ggggggg";
					 print_r($items_exist);
					 echo "ggggg</pre>";
					 die();

					
					if($existe){
						$b1=1;

					}	*/


					
					if(($b==1)||($b1==1))
					{
						$this->main->update('item_insumo', $item_m, array('id_insumo'=>$item['id_insumo'], 'id_item'=>$item['id_item']));
					}
					else{
						$this->main->insert('item_insumo', $item);
						audit("SE HA AGREGADO EL INSUMO ".$item['id_insumo']." AL ".$item['id_item']);

					 }
						  
					
					}

				//empezar a inabilitar los eliminados 

				for($k=0; $k<$eliminados; $k++)
				{	
					if($elim[$k]>0){
						$items['estado']="DC";	
						$this->main->update('item_insumo', $items, array('id_insumo'=>$elim[$k], 'id_item'=>$item['id_item']));
					}
					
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
		public function analisis_precio($id_item)
		{

			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo.descripcion as criterio, porcentaje_calculo.porcentaje, porcentaje_calculo.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		

		public function recalcular_item(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

			$item=	$recalcular['id_item'];	
		    $to=$recalcular['fecha'];


			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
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
      



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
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



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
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

		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));

		$this->load->view('items/recalcular_analisis_precios', $data);


		}


	// analisis upre
	/**
	 *  analisis de precios unitarios
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function analisis_precio_upre($id_item)
		{

			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_upre.descripcion as criterio, porcentaje_calculo_upre.porcentaje, porcentaje_calculo_upre.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_upre',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));
		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_upre(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));
			$item=$recalcular['id_item'];
					
		$to=$recalcular['fecha'];


			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                      ->where('item_insumo.id_item = ',$item)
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



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
                     ->where('item_insumo.id_item = ',$item)
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
                     ->where('item_insumo.id_item = ',$item)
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
		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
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
		public function analisis_precio_fps($id_item)
		{

			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_fps.descripcion as criterio, porcentaje_calculo_fps.porcentaje, porcentaje_calculo_fps.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fps',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));
		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_fps(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

					
		$to=$recalcular['fecha'];
		$item=$recalcular['id_item'];

			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                     ->where('item_insumo.id_item = ',$item)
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



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
                     ->where('item_insumo.id_item = ',$item)
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
                     ->where('item_insumo.id_item = ',$item)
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

		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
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
		public function analisis_precio_fndr($id_item)
		{

			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	    $select1 = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		$select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));

		$select3="porcentaje_calculo_fndr.descripcion as criterio, porcentaje_calculo_fndr.porcentaje, porcentaje_calculo_fndr.codigo";
		$data['porcentaje']=$this->main->getListSelect('porcentaje_calculo_fndr',$select3, null, array('estado'=>'AC'));
		
		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));
		
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/analisis_precios', $data);
		}

		public function recalcular_item_fndr(){
			$recalcular = array_map('strtoupper', $this->input->post('recalcular'));

					
		$to=$recalcular['fecha'];
		$item=$recalcular['id_item'];


			$this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','1')
                        ->where('item_insumo.id_item = ',$item)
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



        $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','2')
                        ->where('item_insumo.id_item = ',$item)
                    ->join('item', 'item.id_item = item_insumo.id_item')
					->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo')
					->join('grupo', 'grupo.id_grupo = item.grupo')
					->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo')
					->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo')
					->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida')
					->order_by ('id_insumo DESC, id_log DESC');
					

        $q1 = $this->db->get();

        $data['item_mano_obra'] = $q1->result();



        	  $this->db->select('item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, log_insumo.tipo as tipo_insumo, log_insumo.precio as precio_insumo, log_insumo.descripcion, log_insumo.id_log')
                    ->from('item_insumo')
                    ->where('log_insumo.fecha  <= ',$to)
                     ->where('log_insumo.tipo = ','3')
                        ->where('item_insumo.id_item = ',$item)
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

		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$item));
		

		$this->load->view('items/recalcular_analisis_precios', $data);


		}


		
		

		/**
	 *  desglose_materiales
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function desglose_materiales($id_item)
		{

			$select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');

		$data['item_material'] = $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'1'));

	   		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/desglose_mat', $data);
		}
		
	/*desglose de mano de obra		
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function desglose_mano_obra($id_item)
		{

			

	   $select = "item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo, insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		
		$data['item_mano_obra'] =  $this->main->getListSelect('item_insumo', $select,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'2'));

		
		$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));


		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/desglose_mano', $data);
		}


		

		/**
	 *  desglose herramientas
	 *
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
		public function desglose_herramientas($id_item)
		{

			

	  $select2 ="item_insumo.*, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion as subgrupo , unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida,  item.item, item.id_unidad as unidad_item, insumo.tipo as tipo_insumo,insumo.precio as precio_insumo, insumo.descripcion";

		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('log_insumo', 'log_insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');
		$data['item_herramienta'] = $this->main->getListSelect('item_insumo', $select2,  array('insumo.tipo'=>'ASC', 'nombre_grupo'=>'ASC', 'subgrupo'=>'ASC' ), array('item_insumo.estado'=>'AC','item_insumo.id_item'=>$id_item, 'insumo.tipo'=>'3'));


			$select4="item.*, unidad_medida.descripcion, unidad_medida.id_unidad_medida";
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$data['datos_item']=$this->main->getListSelect('item',$select4, null, array('item.estado'=>'AC', 'item.id_item'=>$id_item));
		
		audit("SE HA LISTADO LOS ITEMS EXISTENTES");
		$this->load->view('items/desglose_herramienta', $data);
		}
		
	}