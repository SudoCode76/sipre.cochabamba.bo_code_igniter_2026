<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Servicio extends CI_Controller {


	public function __construct() {
		parent::__construct();
		$this->load->helper('path');
		
	}

	/**
	 * @author Ing. Patricia Pinto
	 * @copyright Gobierno Autonomo Municipal de Cochabamba
	 * @return json Datos de una Unidad
	 */
	public function getUnidad(){
		$unidad = $this->main->get('unidad', array('id_unidad' => $this->input->get('id_unidad')));
		echo json_encode($unidad);
	}


	public function getUnidadId(){
		$unidad = $this->main->get('unidad', array('descripcion' => $this->input->get('desc')));
		echo json_encode($unidad);
	}

	
	public function getGestion(){
		$gestion = $this->main->get('gestion', array('id_gestion' => $this->input->get('id_gestion')));
		echo json_encode($gestion);
	}

	

	public function getRol(){
		$rol = $this->main->get('rol', array('id_rol'=>$this->input->get('id_rol')));
		echo json_encode($rol);
	}

	public function getUsuario(){

		$id_usuario =$this->input->get('id_usuario');
		$select_usr = 'usuario.*, unidad.id_unidad, unidad.descripcion as nombre_unidad';
		$this->db->join('unidad', 'unidad.id_unidad = usuario.id_unidad');

		$usuario = $this->main->getSelect('usuario', array($select_usr), array('id_usuario'=>$id_usuario));
		echo json_encode($usuario);
	}

	public function getNombreUsuario(){

		$id_usuario =$this->input->get('id_usuario');
		$usuario = $this->main->get('usuario',  array('id_usuario'=>$id_usuario));
		echo json_encode($usuario);
	}

	public function getFuncion(){

		$funcion = $this->main->get('funcion', array('id_funcion'=>$this->input->get('id_funcion')));
		echo json_encode($funcion);
	}

	public function getFuncion_rol(){

		$funcion = $this->main->get('permiso', array('id_funcion'=>$this->input->get('id_funcion'), 'id_rol'=>$this->input->get('id_rol') , 'estado'=>'AC'));
		echo json_encode($funcion);
	}
public function getPermiso_rol(){
		$id_rol=$this->input->get('id_rol');

		$select = 'permiso.*, funcion.id_funcion, funcion.nombre_funcion';
		$this->db->join('funcion', 'funcion.id_funcion = permiso.id_funcion' );	
		$permiso = $this->main->getListSelect('permiso', $select, null, array('id_rol'=>$id_rol, 'permiso.estado'=>'AC'));
		echo json_encode($permiso);
	}
	

	
	/**
	 * @author Ing. Patricia Pinto
	 * @copyright Gobierno Autonomo Municipal de Cochabamba
	 * @return json Datos de un tipo insumo
	 */
	public function getTipoinsumo(){
		$id_tipoinsumo = $this->input->get('id_tipoinsumo');

			$select_tipo = 'tipo_insumo.*';
			$tipoinsumo = $this->main->getSelect('tipo_insumo', $select_tipo ,array('id_tipo'=>$id_tipoinsumo));
				
		echo json_encode($tipoinsumo);
	}



	public function getUnidadmedidas(){
		$id_unidad_med = $this->input->get('id_unidad_medida');
		$select_um = 'unidad_medida.*';
		$unidad_medida = $this->main->getSelect('unidad_medida', $select_um ,array('id_unidad_medida'=>$id_unidad_med));
		echo json_encode($unidad_medida);
	}

	
	public function getUnidadmedida(){
		$id_unidad_med = $this->input->get('id_unidad_medida');
		$select_um = 'unidad_medida.*';
		$unidad_medida = $this->main->getListSelect('unidad_medida', $select_um ,array('id_unidad_medida'=>$id_unidad_med));
		echo json_encode($unidad_medida);
	}



	 

public function getGrupos(){
		$id_gr = $this->input->get('id_grupo');
		$select_gr = 'grupo.*';
		$grupo = $this->main->getListSelect('grupo', $select_gr ,array('id_grupo'=>$id_gr));	
		echo json_encode($grupo);
	}
	public function getGrupo(){
		$id_gr = $this->input->get('id_grupo');
		$select_gr = 'grupo.*';
		$grupo = $this->main->getSelect('grupo', $select_gr  ,array('id_grupo'=>$id_gr));	
		echo json_encode($grupo);
	}


public function getSubgrupos(){
		$id_sgr = $this->input->get('id_grupo');
		$select = 'sub_grupo.*';
		$subgrupo = $this->main->getListSelect('sub_grupo', $select, array('descripcion'=>'ASC') ,array('sub_grupo.id_grupo'=>$id_sgr,'estado'=>'AC'));	
		echo json_encode($subgrupo);
	}
public function getSubgrupo(){
		$id_gr = $this->input->get('id_grupo');
		$select = 'sub_grupo.*, grupo.id_grupo, grupo.nombre_grupo';
		$this->db->join('grupo', 'grupo.id_grupo = sub_grupo.id_grupo');
		$subgrupo = $this->main->getSelect('sub_grupo', $select, array('sub_grupo.id_subgrupo'=>$id_gr));	
		echo json_encode($subgrupo);
	}


public function getInsumo(){
		$id_ins = $this->input->get('id_insumo');
		$select_ins = "insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida ";
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = insumo.tipo');	
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');	
			$insumo = $this->main->getListSelect('insumo', $select_ins, null, array('id_insumo'=>$id_ins));
	
		echo json_encode($insumo);
	}

public function getInsumoName(){
		$id_ins = $this->input->get('id_insumo');

		

		$select_ins = "insumo.descripcion , insumo.id_insumo ";
		$insumo = $this->main->getListSelect('insumo', $select_ins, null, array('id_insumo'=>$id_ins));
	
		echo json_encode($insumo);
	}



	public function getLogInsumo(){
		$id_ins = $this->input->get('id_insumo');

		

		$select = "log_insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida ";
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = log_insumo.tipo');	
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = log_insumo.unidad_medida');	
			$insumo = $this->main->getListSelect('log_insumo', $select, array('id_log'=>'DESC'), array('id_insumo'=>$id_ins));
	
		echo json_encode($insumo);
	}

public function getInsumo_mat(){
		$id_ins = $this->input->get('id_ins');
		$select_ins = "insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida ";
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = insumo.tipo');	
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');	
			$insumo = $this->main->getListSelect('insumo', $select_ins, null, array('id_insumo'=>$id_ins ));
	
		echo json_encode($insumo);
	}

	




public function getSolicitud(){
		$id_sol = $this->input->get('id_solicitud');	

		$select_sol = "solicitud_insumo.*, tipo_insumo.id_tipo, tipo_insumo.descripcion as nombre_tipo, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, usuario.id_usuario, usuario.funcionario as nombre_completo ";
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo = solicitud_insumo.tipo');	
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = solicitud_insumo.unidad_medida');	
		$this->db->join('usuario', 'usuario.id_usuario = solicitud_insumo.usuario_solicitante');	
			$solicitud = $this->main->getListSelect('solicitud_insumo', $select_sol, null, array('id_solicitud'=>$id_sol));
	
		echo json_encode($solicitud);
	}



	public function getPorcentaje()
	{

		$select = 'porcentaje_calculo.*';
		$pc = $this->input->get('pc');
		$porcentaje = $this->main->getSelect('porcentaje_calculo', $select ,array('id_porcentaje'=>$pc));
		echo json_encode($porcentaje);
	}

	public function getPorcentaje_upre()
	{

		$select = 'porcentaje_calculo_upre.*';
		$pc = $this->input->get('pc');
		$porcentaje = $this->main->getSelect('porcentaje_calculo_upre', $select ,array('id_porcentaje'=>$pc));
		echo json_encode($porcentaje);
	}

	public function getPorcentaje_fps()
	{

		$select = 'porcentaje_calculo_fps.*';
		$pc = $this->input->get('pc');
		$porcentaje = $this->main->getSelect('porcentaje_calculo_fps', $select ,array('id_porcentaje'=>$pc));
		echo json_encode($porcentaje);
	}

	public function getPorcentaje_fndr()
	{

		$select = 'porcentaje_calculo_fndr.*';
		$pc = $this->input->get('pc');
		$porcentaje = $this->main->getSelect('porcentaje_calculo_fndr', $select ,array('id_porcentaje'=>$pc));
		echo json_encode($porcentaje);
	}


	public function getPorcentaje_obras()
	{

		$select = 'porcentaje_calculo_obras.*';
		$pc = $this->input->get('pc');
		$porcentaje = $this->main->getSelect('porcentaje_calculo_obras', $select ,array('id_porcentaje'=>$pc));
		echo json_encode($porcentaje);
	}

	

	public function getPorcentaje_proman()
	{

		$select = 'porcentaje_calculo_proman.*';
		$pc = $this->input->get('pc');
		$porcentaje = $this->main->getSelect('porcentaje_calculo_proman', $select ,array('id_porcentaje'=>$pc));
		echo json_encode($porcentaje);
	}



	public function getProyecto()
	{

		$id = $this->input->get('id_proy');
		$select = 'proyecto.*';	
		//$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = proyecto.unidad');	
		$datos=$this->main->getSelect('proyecto', $select ,array('id_proyecto'=>$id));
		// echo"<pre>";
		// print_r($id);
		// echo"</pre>";
		// die();
		echo json_encode($datos);
	}


	public function getProyecto_ajax()
	{

		$id = $this->input->post('id_proy');
		$select = 'proyecto.*';		
		$datos=$this->main->getSelect('proyecto', $select ,array('id_proyecto'=>$id));
		// echo"<pre>";
		// print_r($id);
		// echo"</pre>";
		// die();
		echo json_encode($datos);
	}
public function getOficinasAsignadas()
	{
		$id_funcion = $this->input->get('id_funcion');

		$oficinas = $this->main->getListSelect('permiso', 'oficina.nombre_oficina, agencia', array('nombre_oficina'=>'ASC'), array('id_funcion'=>$id_funcion), null, null, array('oficina'=>'id_oficina'));

		echo json_encode(array('oficinas'=>$oficinas));
	}
	



	public function getItem()
	{
		$id = $this->input->get('id');
		$select='item.*, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion';
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');	
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$item = $this->main->getSelect('item', $select, array('id_item'=>$id, 'item.estado' =>'AC'));

		echo json_encode($item);
	}
	


	public function getItem_edit()
	{
		$id = $this->input->get('id');
		$select='item.*, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida,
		 grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion';
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');	
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$item = $this->main->getSelect('item', $select, array('id_item'=>$id));

		echo json_encode($item);
	}
	public function getItem_insumo()
	{
		$id = $this->input->get('id');
		$id_ins = $this->input->get('id_ins');
		$select='item_insumo.*';
		$item_insumo = $this->main->getSelect('item_insumo', $select, array('id_item'=>$id,'id_insumo'=>$id_ins,'estado'=>'AC'));
		echo json_encode($item_insumo);
	}

	public function getCotizacionActual()
	{
		$id = $this->input->get('id_insumo');
		$select_ins = "cotizaciones.*,  insumo.id_insumo, insumo.descripcion";

		
			$this->db->join('insumo', 'insumo.id_insumo=cotizaciones.id_insumo');
			
			$cotizacion = $this->main->getListSelect('cotizaciones', $select_ins, array('id_cotizacion'=>'ASC'), array('cotizaciones.id_insumo'=>$id, 'insumo.estado'=>'AC', 'cotizaciones.estado'=>'AC'));
			
		echo json_encode($cotizacion);
	}
	

	public function insumo_archivo()
	{
		$id = $this->input->get('id_log');
		$select_ins = "cotizaciones.*, log_insumo.id_log, log_insumo.id_insumo, insumo.id_insumo, insumo.descripcion";

		
			$this->db->join('insumo', 'insumo.id_insumo=cotizaciones.id_insumo');
			$this->db->join('log_insumo', 'log_insumo.id_log = cotizaciones.id_log_insumo ');

			$cotizacion = $this->main->getListSelect('cotizaciones', $select_ins, array('cotizaciones.id_log_insumo'=>'ASC', 'id_cotizacion'=>'ASC'), array('cotizaciones.id_log_insumo'=>$id, 'insumo.estado'=>'AC', 'cotizaciones.estado'=>'AC'));
			
		echo json_encode($cotizacion);
	}
	
public function historico_cotizacion()
	{
		$id = $this->input->get('id_insumo');
		$select_ins = "cotizaciones.*, log_insumo.id_log, log_insumo.id_insumo, insumo.id_insumo, insumo.descripcion";

			
			$this->db->join('insumo', 'insumo.id_insumo=cotizaciones.id_insumo');
			$this->db->join('log_insumo', 'log_insumo.id_log = cotizaciones.id_log_insumo ');

			$cotizacion = $this->main->getListSelect('cotizaciones', $select_ins, array('fecha'=>'DESC','cotizaciones.id_log_insumo'=>'ASC', 'id_cotizacion'=>'ASC'), array('cotizaciones.id_insumo'=>$id));
			
		echo json_encode($cotizacion);
	}

		
public function cotizacion_sol()
{
	$id = $this->input->get('id_solicitud');
	$select_ins = "cotizaciones.*,  solicitud_insumo.id_insumo, solicitud_insumo.descripcion";

		
		$this->db->join('solicitud_insumo', 'solicitud_insumo.id_solicitud=cotizaciones.id_solicitud');
		

		$cotizacion = $this->main->getListSelect('cotizaciones', $select_ins, array('fecha'=>'DESC', 'cotizacion.id_cotizacion'=>'ASC'), array('cotizaciones.id_solicitud'=>$id));
		
	echo json_encode($cotizacion);
}

	public function historico_cotizacion_total()
	{
		$id = $this->input->get('id_insumo');
		$select_ins = "cotizaciones.*, insumo.id_insumo, insumo.descripcion";

			$this->db->join('insumo', 'insumo.id_insumo=cotizaciones.id_insumo');
			//$this->db->join('log_insumo', 'log_insumo.id_log = cotizaciones.id_log_insumo ');

			$cotizacion = $this->main->getListSelect('cotizaciones', $select_ins, array('fecha'=>'DESC','condicion'=>'DESC','id_cotizacion'=>'DESC', 'cotizaciones.id_log_insumo'=>'ASC' ), array('cotizaciones.id_insumo'=>$id));
			
		echo json_encode($cotizacion);
	}

	public function historico_cotizacion_total_sol()
	{
		$id = $this->input->get('id_solicitud');
		$select_ins = "cotizaciones.*, solicitud_insumo.id_solicitud, solicitud_insumo.descripcion";

			$this->db->join('solicitud_insumo', 'solicitud_insumo.id_solicitud=cotizaciones.id_solicitud');
			

			$cotizacion = $this->main->getListSelect('cotizaciones', $select_ins, array('fecha'=>'DESC','condicion'=>'DESC','id_cotizacion'=>'DESC', 'cotizaciones.id_log_insumo'=>'ASC' ), array('cotizaciones.id_solicitud'=>$id));
			echo json_encode($cotizacion);
	}
	
	public function getItem_insumos()
	{
		$id = $this->input->get('id');
		$tipo = $this->input->get('tipo');
		$select='item_insumo.* , insumo.id_insumo, insumo.descripcion , insumo.precio, insumo.unidad_medida, unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida';
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('item', 'item.id_item=item_insumo.id_item ');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		
			$item_insumos = $this->main->getListSelect('item_insumo', $select, null, array('item_insumo.id_item'=>$id,'item_insumo.estado'=>'AC','insumo.estado'=>'AC','insumo.tipo'=>$tipo));
			
		echo json_encode($item_insumos);
	}


	public function getItem_insumos_total()
	{
		$id = $this->input->get('id');
		
		$select='item_insumo.* , insumo.id_insumo, insumo.descripcion , insumo.precio, insumo.unidad_medida, unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida';
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('item', 'item.id_item=item_insumo.id_item ');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		
			$item_insumos = $this->main->getListSelect('item_insumo', $select, null, array('item_insumo.id_item'=>$id,'item_insumo.estado'=>'AC'));
			
		echo json_encode($item_insumos);
	}

public function getItem_insumos_total_precio()
	{
		$precio=0;
		$id = $this->input->get('id');
		
		$select='item_insumo.* , insumo.id_insumo, insumo.descripcion , insumo.precio, insumo.unidad_medida, unidad_medida.id_unidad_medida, unidad_medida.descripcion as medida';
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');
		$this->db->join('item', 'item.id_item=item_insumo.id_item ');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = insumo.unidad_medida');
		
			$item_insumos = $this->main->getListSelect('item_insumo', $select, null, array('item_insumo.id_item'=>$id,'item_insumo.estado'=>'AC'));
			foreach ($item_insumos as $item_insumos) 
			{
				$cant=round($item_insumos->cantidad, 4);
				$precio=round($item_insumos->precio, 2);
				$parcial=$cant*$precio;
				//echo "__". $item_insumos->cantidad."+".$item_insumos->precio."=".$parcial;
				$precio=$precio+$parcial;
			}
			
		echo json_encode($precio);
			//echo json_encode($item_insumos);
	}

	public function getProyecto_items()
	{
		$id = $this->input->get('id');
		$select='proyecto_item.*, item.id_item,item.especificacion, item.id_unidad, unidad_medida.descripcion as medida,item.item, item.subgrupo, item.grupo, grupo.nombre_grupo, grupo.id_grupo, sub_grupo.descripcion, sub_grupo.id_subgrupo';
		$this->db->join('item', 'item.id_item=proyecto_item.id_item ');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		
		$item_proyecto = $this->main->getlistSelect('proyecto_item', $select, array('prioridad'=>'ASC'), array('id_proyecto'=>$id,'proyecto_item.estado'=>'AC'));
		
		
		echo json_encode($item_proyecto);
	}


	public function getProyecto_item_grid()
	{
		$id = $this->input->get('id');
		$id_item=$this->input->get('id_item');
		$select='proyecto_item.*, item.id_item,item.especificacion, item.id_unidad, unidad_medida.descripcion as medida,item.item, item.subgrupo, item.grupo, grupo.nombre_grupo, grupo.id_grupo, sub_grupo.descripcion, sub_grupo.id_subgrupo';
		$this->db->join('item', 'item.id_item=proyecto_item.id_item ');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		
		$item_proyecto = $this->main->getSelect('proyecto_item', $select, array('id_proyecto'=>$id, 'proyecto_item.id_item'=>$id_item, 'proyecto_item.estado'=>'AC'));
		
		
		echo json_encode($item_proyecto);
	}


	public function getAcumulados(){
		$id = $this->input->get('id');
		$id_item=$this->input->get('id_item');
		$tipo=$this->input->get('tipo');
		$select1 = "item_insumo.*, item.id_item as item_id, item.item as nombre_item, insumo.precio,  insumo.id_insumo, insumo.tipo, tipo_insumo.id_tipo, proyecto.id_proyecto, proyecto_item.id_proyecto";

		
		$this->db->join('item', 'item.id_item = item_insumo.id_item');
		$this->db->join('insumo', 'insumo.id_insumo = item_insumo.id_insumo');			
		$this->db->join('tipo_insumo', 'tipo_insumo.id_tipo  = insumo.tipo');
		$this->db->join('proyecto_item', 'proyecto_item.id_item = item.id_item');	
		$this->db->join('proyecto', 'proyecto.id_proyecto = proyecto_item.id_proyecto');
		
		
		$data['item_material'] =  $this->main->getListSelect('item_insumo', $select1,  array('insumo.tipo'=>'ASC'), array('item_insumo.estado'=>'AC','proyecto_item.estado'=>'AC','proyecto_item.id_proyecto'=>$proyecto, 'insumo.tipo'=>$tipo, 'proyecto_item.id_proyecto'=>$id, 'proyecto_item.id_item'=>$id_item));
		echo json_encode($item_proyecto);

	}

	public function getMD5(){
		$clave = $this->input->get('clave');
		$newclave=md5(strtoupper($clave));
		echo json_encode($newclave);
	}

	public function getAutorizaciones()
	{

		$id = $this->input->get('id');
		$select = 'autorizaciones.*';		
		$datos=$this->main->getSelect('autorizaciones', $select ,array('num_sec'=>$id));
		echo json_encode($datos);
	}
// lista de items del proyecto para cargado de grilla

public function getProyecto_items_grilla()
	{
		$id = $this->input->get('id');
		$tipo = $this->input->get('tipo');
			
		$select='proyecto_item.id_proyecto_item, proyecto_item.id_proyecto, proyecto_item.id_item, proyecto_item.estado,
		CEIL(proyecto_item.cantidad * 100) / 100 AS cantidad ,  
		proyecto_item.precio, proyecto_item.id_usuario, proyecto_item.prioridad,
		item.id_item,item.especificacion, item.id_unidad,
		unidad_medida.descripcion as medida,item.item, item.subgrupo, item.grupo, 
		grupo.nombre_grupo, grupo.id_grupo, sub_grupo.descripcion, sub_grupo.id_subgrupo';
		$this->db->join('item', 'item.id_item=proyecto_item.id_item ');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		
		$item_proyecto = $this->main->getlistSelect('proyecto_item', $select, array('prioridad'=>'ASC'), array('id_proyecto'=>$id,'proyecto_item.estado'=>'AC'));
// armamos array con pŕecios unitarios del item de acuerdo a la incidencia

		for($i=0;$i<count($item_proyecto);$i++){
			$id_item=$item_proyecto[$i]->id_item;
		
           $item_proyecto[$i]->precio=$this->precioItemIncidencia($id_item,$tipo);
		/*   $val=$this->analisis_precio_unitarios_list($id_item, $tipo);
		  $val= number_format(floatval($val), 2, '', '.');  // 2, ',', '.'
			$item_proyecto[$i]->precio=$val; */
			
		}
	
	echo json_encode($item_proyecto);
	}

// fin lista


/****************************************************************************************/
/************* obtener item para proyecto con precio unitario con incidencia**********
/*****************************************************************************************/
public function getItemIncidencia()
	{
		$id = $this->input->get('id');
		$tipo = $this->input->get('tipo');
		$select='item.*, unidad_medida.id_unidad_medida, unidad_medida.descripcion as nombre_unidad_medida, grupo.id_grupo, grupo.nombre_grupo, sub_grupo.id_subgrupo, sub_grupo.descripcion';
		$this->db->join('unidad_medida', 'unidad_medida.id_unidad_medida = item.id_unidad');
		$this->db->join('grupo', 'grupo.id_grupo = item.grupo');	
		$this->db->join('sub_grupo', 'sub_grupo.id_subgrupo = item.subgrupo');
		$item = $this->main->getSelect('item', $select, array('id_item'=>$id, 'item.estado' =>'AC'));

		$precioI=$this->precioItemIncidencia($id,$tipo);
		//$precioI= bcdiv($precioI, 1, 4);
		$item->precio=$precioI;
// echo "<pre>";
// print_r($item->precio);
// echo "</pre>";
// die();
		
		echo json_encode($item);
	}
	


/******************************************************************************************/


	/*
	 *  Calcular precio unitario
	 * @descript: Metodo de  recalculo de precios unitarios de items "precios con incidencias" para agregar a regilla de proyectos
	 *  @author 	Patricia Pinto
	 *  @copyright 	Gobierno Autonomo Municipal de Cochabamba
	 */
	public function precioItemIncidencia($id_item,$tipo)
	{	
	// $id_item=$this->input->get('id_item');		
	// $tipo=$this->input->get('tipo');
	// $cant=$this->input->get('cant');	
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
	elseif($tipo=='PC_PROMAN'){$tabla='porcentaje_calculo_proman';}

	$select3="$tabla.descripcion as criterio, $tabla.porcentaje, $tabla.codigo";
	$porcentaje=$this->main->getListSelect($tabla ,$select3, null, array('estado'=>'AC'));

	//  calculo precios con incidencias
	//$precio_unitario=$this->analisis_precio_unitarios_list($item, $formato);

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
	  $cant=$item_material->cantidad;
	  $cant=round($cant, 4);
	  $precio=$item_material->precio_insumo;
	  $precio=round($precio, 4);
	 $parcial=$cant * $precio;
   
	$acum_A+=(double)$parcial;
   
  }



 $numero=1;
 $acum_B=0;


 foreach ($item_mano_obra as $item_mano_obra){
	$parcial=round($item_mano_obra->cantidad , 4) * round($item_mano_obra->precio_insumo, 2);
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
	   

  }
  else{

	  $suma=$acum_B + $monto_cs;
	  $O= $suma*$porcentaje_IVA/100;
	  $G=$acum_B+$monto_cs+$O;
	
		 $numero=1;
		 $acum_C=0;     

		 foreach ($item_herramienta as $item_herramienta){
			 $parcial=round($item_herramienta->cantidad,4) * round($item_herramienta->precio_insumo,2);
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
	   //$PA=number_format(floatval($PA), 2, ',', '.');
	   $PA_R=round($PA, 2);
	   
	//   $lit=convertir($PA);
	//   $txt='SON: '.$lit.' BOLIVIANOS.';4

// 	echo "<pre>";
// print_r($PA."----".$id_item);
// echo "</pre>";
// die();

	//$data['precio']=$PA_R;
	// $data['cant']=$cant;
	//$this->main->update('item', $actualizar, array('id_item'=>$id_item));

	return($PA_R);

     }


}

public function getSubgrupoCombo(){
	$id_grupo=$this->input->get('grupo');
	if($id_grupo==""){
		$subgrupo = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',null);
	}
	else{
		$subgrupo = $this->main->getListSelect('sub_grupo','id_subgrupo, descripcion',null,  array('id_grupo' => $id_grupo));
	}
	
	echo json_encode($subgrupo);
}


public function getPrecioUnitario()
{
	$id_item=$this->input->get('id_item');
	$formato=$this->input->get('formato');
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
	 //  $OF=number_format(floatval($O), 2, ',', '.'); 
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
		 $PA=number_format(floatval($PA), 2, ',', '.');  
		 $PA_R=round($PA, 2);



}
echo json_encode($PA_R);

}


public function listar_item()
{
	
	
	$start=$this->input->get('start');
	$draw=$this->input->get('draw');
	$length=$this->input->get('length');
	$search_custom=$this->input->get('search_custom');
	$filter_grupo=$this->input->get('filter_grupo');
	$filter_subgrupo=$this->input->get('filter_subgrupo');
	$formato=$this->input->get('formato');


	$search_finder = '';
	if($search_custom != ''){
		$search_finder = "WHERE  
		item.item ILIKE '%".$search_custom."%' or 		
		item.estado ILIKE '%".$search_custom."%'
		";
	}
	if($filter_grupo!='' ){
		$search_finder = "WHERE  grupo.id_grupo=$filter_grupo";
		
	}
	if($filter_subgrupo!='' ){
		$search_finder = "WHERE sub_grupo.id_subgrupo=$filter_subgrupo	";
	}

	if($filter_grupo!='' && $filter_subgrupo!='' && $search_custom != '' ){
		$search_finder = "WHERE (grupo.id_grupo=$filter_grupo and  sub_grupo.id_subgrupo=$filter_subgrupo)  and item.item ILIKE '%".$search_custom."%' or 	item.estado ILIKE '%".$search_custom."%'";
	}

	 $select_count = "SELECT DISTINCT
				item.id_item, 
				item.item, 
				item.id_unidad, 
				item.precio,
				(CASE item.estado
				WHEN 'AC' THEN 'HABILITADO'
				when 'DC' then 'INHABILITADO' end) as estado,
				item.grupo as grupo, 
				item.subgrupo as subgrupo, 
				grupo.id_grupo, 
				grupo.nombre_grupo, 
				sub_grupo.id_subgrupo, sub_grupo.descripcion , 
				unidad_medida.id_unidad_medida,
				unidad_medida.abreviatura as medida	, count(item.item)	as filas		
					from item
					inner join grupo  on 	item.grupo = grupo.id_grupo
					inner join sub_grupo  on 	sub_grupo.id_subgrupo = item.subgrupo 
					inner join unidad_medida  on 	unidad_medida.id_unidad_medida = item.id_unidad  
					 $search_finder 
					 GROUP by   grupo.id_grupo, sub_grupo.id_subgrupo, item.id_item,  unidad_medida.id_unidad_medida


					  ";
					$item_count=$this->db->query($select_count)->result();  
					$count=count($item_count);

	
				$select = "SELECT DISTINCT
				item.id_item, 
				item.item, 
				item.id_unidad, 
				item.precio,
				(CASE item.estado
				WHEN 'AC' THEN 'HABILITADO'
				when 'DC' then 'INHABILITADO' end) as estado,
				item.grupo as grupo, 
				item.subgrupo as subgrupo, 
				grupo.id_grupo, 
				grupo.nombre_grupo, 
				sub_grupo.id_subgrupo, sub_grupo.descripcion , 
				unidad_medida.id_unidad_medida,
				unidad_medida.abreviatura as medida				
					from item
					inner join grupo  on 	item.grupo = grupo.id_grupo
					inner join sub_grupo  on 	sub_grupo.id_subgrupo = item.subgrupo 
					inner join unidad_medida  on 	unidad_medida.id_unidad_medida = item.id_unidad
					$search_finder   order by grupo.nombre_grupo ASC,	sub_grupo.descripcion ASC , item.item ASC, 
					item.id_item ASC
					offset ". $start." limit " . $length.";";
				$item=$this->db->query($select)->result();

					$i=0;
					$filas=count($item);
					if(count($item)>0 )
					{
						foreach($item as $item){
							$precio=$this->analisis_precio_unitarios_list($item->id_item, 	$formato);
							//$precio=number_format(floatval($precio), 2, ',', '.'); 
							//$precio = bcdiv($precio, '1', 2);
							$miArray[$i]=array( 
								'id_item'=>$item->id_item,
								'nombre_item'=>$item->item,
								'precio_calculado'=>$precio, 
								'grupo'=>$item->nombre_grupo,
								'subgrupo'=>$item->descripcion,
								'medida'=>$item->medida,
								'estado'=>$item->estado								
								);
								$i++;
								}
						}else{
							$miArray=[];
						}


	

	
	$data =$miArray;

/* 	 echo "<pre>";
 print_r($data);
 echo "</pre>";
 die();
 */
	return $this->output
	->set_content_type('application/json')
	->set_status_header(200)
	->set_output(json_encode([
	'draw' =>  $draw,
	'recordsTotal' => $count,
	'recordsFiltered' => $count,
	'data' => $data]));

	/* 	return $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode( $miArray ));
 */
	//audit("SE HA LISTADO LOS ITEMS EXISTENTES");
	//$this->load->view('items/item', $data);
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
	 //  $OF=number_format(floatval($O), 2, ',', '.'); 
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
		 $PA=number_format( floatval($Q) , 2, ',', '.');  
		//$PA_R=round($PA, 2);


}
return $PA;

}

}
