<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] 												= "welcome";
$route['no_autorizado'] 												= "welcome/no_autorizado";
//$route['pagina-principal'] 													= "welcome";




/* Perfil de Usuario */
$route['cerrar-sesion'] 													= 'Perfil/logout';
$route['cambiar-contrasena']												= 'Perfil/cambiar';


/* Administracion */
$route['administracion/usuarios'] 											= 'administrador/usuarios';
$route['administracion/permisos-de-usuario'] 								= 'administrador/funciones';
$route['administracion/rol-de-usuario'] 									= 'administrador/roles';
$route['administracion/departamentos'] 										= 'administrador/unidad';
$route['administracion/categorias'] 										= 'administrador/categorias';
$route['administracion/gestiones'] 											= 'administrador/gestiones';
$route['administracion/bajaunidad'] 										= 'administrador/bajaunidad';
$route['administracion/autorizacion'] 										= 'administrador/autorizacion';
$route['searchFuncion']                                                     = 'Search_funcion/index';


/* Otras Rutas */
$route['registrar-tipoinsumo']												= 'parametros/registro_tipoinsumo';
$route['editar-tipoinsumo']												= 'parametros/editar_tipoinsumo';
$route['registrar-insumo']													= 'insumo/registrar_insumo';
$route['registrar-unidad-de-medida']										= 'parametros/registrar_unidad_medida';
$route['registrar-grupo']													= 'parametros/registrar_grupo';
$route['registrar-subgrupo']												= 'parametros/registrar_subgrupo';
$route['registrar-solicitud']												= 'insumo/registrar_solicitud';
$route['registrar-condicion-solicitud']										= 'insumo/registrar_condicion_solicitud';
$route['revertir-solicitud']												= 'insumo/revertir_solicitud';

$route['solicitud-nueva-insumo']										    = 'insumo/nueva_solicitud';

$route['registrar-porcentaje']												= 'parametros/registrar_porcentaje';

$route['registrar-porcentaje-upre']											= 'parametros/registrar_porcentaje_upre';

$route['registrar-porcentaje-fps']											= 'parametros/registrar_porcentaje_fps';

$route['registrar-porcentaje-fndr']											= 'parametros/registrar_porcentaje_fndr';
$route['registrar-porcentaje-obras']										= 'parametros/registrar_porcentaje_obras';

$route['registrar-proyecto']												= 'Proyecto/registrar_proyecto';
$route['registrar-item']													= 'items/registrar_item';
$route['registrar-item-archivo']											= 'items/registrar_item_archivos';

$route['editar-item']														= 'items/editar_item';

$route['gestion-solicitud']													= 'insumo/gestionar_solicitud';

$route['tipo-insumo']														= 'parametros/tipoinsumo';
$route['grupo']																= 'parametros/grupos';
$route['subgrupo']															= 'parametros/subgrupos';

$route['insumo']															= 'insumo/insumo';
$route['listar-insumos']													= 'insumo/lista_insumo';
$route['proyecto']															= 'proyecto/index';
$route['item']																= 'items/index';
$route['item_search']														= 'items/index_search';
$route['fndr']																= 'items/fndr';
$route['fps']																= 'items/fps';
$route['upre']																= 'items/upre';
$route['solicitud-insumo']													= 'insumo/solicitud';
$route['lista-insumos']														= 'insumo/lista_insumo_pdf';



$route['unidad-de-medida']													= 'parametros/unidad_medida';
$route['editar-tipoinsumo']													= 'parametros/editar_tipoinsumo';
$route['editar-unidad-de-medida']											= 'parametros/editar_unidad_medida';
$route['eliminar-unidad-medida']											= 'parametros/eliminar_unidad_medida';
$route['editar-grupo']														= 'parametros/editar_grupo';
$route['eliminar-grupo']													= 'parametros/eliminar_grupo';
$route['editar-subgrupo']													= 'parametros/editar_subgrupo';
$route['eliminar-subgrupo']													= 'parametros/eliminar_subgrupo';


$route['editar-insumo']														= 'insumo/editar_insumo';
$route['eliminar-insumo']													= 'insumo/eliminar_insumo';
$route['editar-solicitud']													= 'insumo/editar_solicitud';
$route['editar-porcentaje']													= 'parametros/editar_porcentaje';
$route['editar-porcentaje-upre']											= 'parametros/editar_porcentaje_upre';

$route['editar-porcentaje-fps']												= 'parametros/editar_porcentaje_fps';

$route['editar-porcentaje-fndr']											= 'parametros/editar_porcentaje_fndr';
$route['editar-porcentaje-obras']											= 'parametros/editar_porcentaje_obras';
$route['editar-porcentaje-proman']											= 'parametros/editar_porcentaje_proman';


$route['editar-proyecto']													= 'proyecto/editar_proyecto';
$route['revertir-solicitud_ind']											= 'insumo/index_rev';
$route['cotizacion']														= 'insumo/cotizaciones';

$route['ver-historial-insumo']                                              = 'insumo/ver_historial_insumo';


$route['material-item']														= 'items/registrar_material_item';
$route['recalcular-item']													= 'items/recalcular_item';
$route['recalcular-item-upre']												= 'items/recalcular_item_upre';
$route['recalcular-item-fps']												= 'items/recalcular_item_fps';
$route['recalcular-item-fndr']												= 'items/recalcular_item_fndr';
$route['recalcular-item-obras']												= 'items/recalcular_item_obras';
$route['recalcular-item-desgloses']											= 'items/recalcular_items_desgloses';

$route['recalcular-proyecto']												= 'Proyecto/Recal_presupuesto_rubro';

$route['resumen-incidencia']												= 'Proyecto/resumen_incidencia';


$route['item-proyecto']														= 'proyecto/registrar_item_proyecto';
$route['nuevo-proyecto']													= 'proyecto/nuevo_proyecto';
	
$route['edit-proyecto']														= 'Proyecto/edit_proyecto';

$route['edit_solicitud/(:num)']												= 'insumo/edit_solicitud/$1';
$route['calcular-desglose']										        	= 'proyecto/calcular_desglose';

$route['proyecto']															= 'proyecto/index';
$route['presupuesto-general']												= 'proyecto/desglose_items';
		
$route['porcentaje-calculo']												= 'parametros/porcentaje_calculo';
$route['porcentaje-calculo-upre']											= 'parametros/porcentaje_calculo_upre';
$route['porcentaje-calculo-fps']											= 'parametros/porcentaje_calculo_fps';
$route['porcentaje-calculo-fndr']											= 'parametros/porcentaje_calculo_fndr';
$route['porcentaje-calculo-obras']											= 'parametros/porcentaje_calculo_obras';
$route['porcentaje-calculo-proman']											= 'parametros/porcentaje_calculo_proman';

$route['pliegos-print']					        		                    = 'PDFMerger/merge';
//$route['pliegos-print']					        		                    = 'data/upload';

$route['p-precios-unitarios']										    	= 'proyecto/imprimir_precios_unitarios';
$route['fix-file']										    	            = 'items/fix_file';
$route['search'] 															= "Search/index";
$route['404_override'] 														= 'error404/index';

$route['translate_uri_dashes'] = FALSE;
