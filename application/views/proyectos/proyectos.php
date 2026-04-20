<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>


 <style>
	
	
.map {
        width: 600px;
        height:400px;
      }


table , textarea, label, input{
	 color: black !important;	
    font-size:14px !important;

}
.spanFormat{
	text-align: left;
	display:table-cell;
	min-width: 10px;
	padding-right: 10px;
}
.docs{
	color:#42A5F5!important;
}
.reveal-modal {
    border:0 none;
    box-shadow:none;
}
.reveal-modal-bg {
    background-color: transparent;
}

#nuevo 
{
	box-shadow: 1px 1px 1px gray;
	border: solid 1px gray;
	margin: 25px auto;
}
.resum_total_registros
{
	background:#0d4e49;
	color:#ffffff;
	font-size:20px;
}
</style>

<div class="row">
	<div class="large-12 columns">
		<?php $this->load->view('seccion/mensaje') ?>
	</div>
</div>





<div class="row">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        <div class="box-header panel palette-Teal-800 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('proyecto') ?></span>
	            </h3>
	        </div>

	        <!-- /.box-header -->
	        <div class="box-body">
		        

		        <!-- Table -->
		            <div class="row">
		                <div class="large-12 columns">
		                    <table id="example">
		                        <thead>
		                            <tr>
		                                <th><?php echo lang('n') ?></th>
		                                <th><?php echo lang('nombre.proyecto') ?></th>
										<!-- <th><?php //echo lang('medida') ?></th> -->
		                                <th><?php echo lang('ubicacion') ?></th>
		                                <th><?php echo lang('fecha') ?></th>
		                                <th><?php echo lang('responsable') ?></th>
		                                <th><?php echo lang('solicitante') ?></th>
		                                <th><?php echo lang('condicion') ?></th>
		                                <th><?php echo lang('observacion') ?></th>
		                                <th><?php echo lang('estado') ?></th>
		                                <th><?php echo lang('opciones') ?></th>	
		                            </tr>
		                        </thead>
		                        <tbody>
							
	                        </tbody>
	                    </table>
	                </div>
	            </div>
	            <!-- end Table -->
				
	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>




<!-- agregar items al proyecto -->

<div class="full reveal" id="itemproyecto" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('item-proyecto') ?>">
    	<h3 class="center"> <?php echo lang('item.proyecto') ?></h3>
		<div class="row">
			

			<div class="columns small-10 large-12">
					<div class="columns small-10 large-6">
								<label><?php echo lang('proyecto'); ?>: <span id="nombre_proyecto"></span> </label>
							
					</div>

					
					
					<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
								 <p align="center"><?php echo lang('precio.proyecto'); ?>  </p>
								 <p align="center" id="monto_total_precio_sp" style=" font-size: 14px; font-weight: bold;"></p>
							
					</div>

					<div class="columns small-10 large-3"></div>

			</div>
			<div class="container">
								<div class="columns small-10 large-6">  
								  	<label>	<?php echo lang('grupo') ?> <br>
					             		<input type="text" name="proyecto[nombre_grupo]" id="grupo_proyecto" readonly="readonly">
					             		
					      			</label>
					  			 </div>

								
								<div class="columns small-10 large-6">  
								  	<label>	<?php echo lang('subgrupo') ?> <br>
					             		<input type="text" name="proyecto[descripcion]" id="subgrupo_proyecto" readonly="readonly">
					             	
					      			</label>
					  			 </div>

					
								<div class="columns small-10 large-4">  
								  	<label>	<?php echo lang('item.i') ?> <br>
					             		<select class="item form-control reset" style="width:100%"  name="proyecto[item]" id="item_proyecto" onclick=" restaurar_casilla_proy()" disabled></select>
					             		<span id="msg-item" style="display:none">Debe seleccionar un item</span>
					             		<span id="msg-item-duplicado" style="color:red; display:none">El item ya se encuentra en la lista</span>
										
					      			</label>
					  			 </div>



								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('precio') ?>
						       				<input type="text" name="item[precio]" id="precio_item"  class="reset"  readonly="readonly" >
						       				<span class="form-error"><?php echo lang('alpha.numeric') ?></span>
						       		</label>
								</div>


								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('cantidad') ?>
						       				<input type="text" name="proyecto[cantidad]"   id="cantidad_proy"  class="reset"  onkeypress="return validarNum(event, this, true);" onclick=" restaurar_casilla_proy()" >
						       				<span class="form-error"><?php echo lang('alpha.numeric') ?></span>
											   <span id="msg-cantidad" style="display:none">Debe ingresar la cantidad</span>
						       		</label>
								</div>
								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('prioridad') ?>
						       				<input type="text" name="proyecto[prioridad]"   id="prioridad"  class="reset"  onkeypress="return validarNum(event, this, true);" onclick=" restaurar_casilla_proy()">
						       				<span class="form-error"><?php echo lang('alpha.space') ?></span>
											<span id="msg-prioridad" style="display:none">Debe ingresar el orden o prioridad del item</span>
											<span id="msg-prioridad_duplicado" style="display:none">Prioridad duplicada</span>
											
						       		</label>
								</div>
								<input type="text" style="display:none" name="proyecto[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
								<input type="text" style="display:none" name="proyecto[cant]" id="cant_items"  value="0" > 
								<input type="text" style="display:none" name="proyecto[cant_eliminados]" id="cant_deleted"  value="0" > 

								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('medida') ?>
						       				<input type="text" name="abr"   id="i_abreviatura"  class="reset"  readonly>
						       				<!-- <span class="form-error"><?php echo lang('alpha.space') ?></span> -->
											<span id="msg-prioridad" style="display:none">Debe ingresar el orden o prioridad del item</span>
											<span id="msg-prioridad_duplicado" style="display:none">Prioridad duplicada</span>
						       		</label>
								</div>



								<div class="columns small-10 large-2"><br>
									<!--a href="#" class="button palette-Teal-400 bg" id="agregar" title="<?php echo lang('agregar') ?>">
											<i class="fontello-plus" ></i>
						       		</a-->
									   
									  
								</div>
								
						</div>
						<div class="columns small-10 large-12" style="border:solid 1px #ccc;">
							<div class="columns small-10 large-6" style="border-right:solid 1px #ccc; padding-top:7px;">				
										<div class="columns small-10 large-3" >
											<p>OBRAS PUBLICAS <input type="radio" name="criterio" value="OP" id="OP"></p>
										</div>
										<div class="columns small-10 large-2" >
											<p>FPS <input type="radio" name="criterio" value="FPS" id="FPS"></p>
										</div>
										<div class="columns small-10 large-2" >
											<p>FNDR <input type="radio" name="criterio" value="FNDR" id="FNDR" ></p>
										</div>
										<div class="columns small-10 large-2" >
											<p>UPRE <input type="radio" name="criterio" value="UPRE" id="UPRE"></p>
										</div>
										<div class="columns small-10 large-3" >
											<p>PREDERTMINADO <input type="radio" name="criterio" value="ACTUAL" id="ACTUAL" >
											</p>
										</div>
									</div>

									<div class="columns small-10 large-6" style="padding-top:7px;" >
										<!-- 	<div class="columns small-10 large-4" >
												<form method="post" data-abide accept-charset="utf-8" action="<?php //echo site_url('p-precios-unitarios') ?>" target="_blank">
												<input type="hidden" name="print_proy" value="" id="id_proyecto_print">
												<input type="hidden" name="tipo" value="" id="id_proyecto_tipo">											
												<button  type="submit" class="button palette-Green-400 bg print_unitarios" id="btn_print_unitarios"  target="_blank"disabled="disabled"  >
												<i class="fontello-print"></i> 
												<?php //echo lang ('print.pu');?>											
												</button>
												</form>
											</div>
 -->
										<input type="hidden" name="print_proy" value="" id="id_proyecto_print">
											<input type="hidden" name="tipo" value="" id="id_proyecto_tipo">	
										<div class="large-3 columns">
                            				<button type="submit" class="button palette-Green-400 bg print_unitarios" formaction="<?= site_url('p-precios-unitarios') ?>" id="btn_print_unitarios" formtarget="_blank" disabled="disabled" >	<?php echo lang ('print.pu');?>	
                          				  </button>

                       					 </div>



										<div class="columns small-10 large-2" >
											<button type="button" class="button palette-Blue-900 bg order" id="btn_order"  disabled="disabled" >
											<?php echo lang ('order');?>
											 </button>	
										</div>

											<div class="columns small-10 large-6" >
										

												
												<button type="submit" class="button palette-Green-400 bg btn_print" formaction="<?= site_url('pliegos-print') ?>" id="btn_print" formtarget="_blank" disabled="disabled" >	<?php echo lang ('print');?>	
                          				  		</button>

												<!-- <button type="submit" class="button palette-Blue-400 bg imprimir" id="btn_print"  disabled="disabled"  target="_blank">  <i class="fontello-print"></i> 
												<?php //echo lang ('print');?> 
												</button> -->
												
											</div> 
									</div>
													
						</div>
									
				
		
		<!-- campos ocultos enviados a controlador -->
		<input type="hidden" name="proyecto[id_proyecto]" value="" id="id_proyecto_box">
		<input type="hidden" name="item_precio"  id="monto_total_precio" value="0">	
		<input type="hidden" name="cantidad_agregados"  id="cantidad_agregados" value="0">	
		<input type="hidden" name="proyecto[id_grupo]" id="id_grupo_proyecto" >
		<input type="hidden" name="proyecto[id_subgrupo]" id="id_subgrupo_proyecto" >
		<input type="hidden" name="proyecto[id_item]" id="id_item_proyecto" >
		<input type="hidden" name="proyecto[nombre_item]" id="nombre_item_proyecto" >
		
		<input type="hidden" name="item[unidad_medida]" id="id_unidad" >
		<input type="hidden" name="item[nombre_unidad_medida]" id="nombre_unidad_medida" >
		<input type="hidden" name="item[especificacion]" id="especificacion_tecnica" >
		<input type="hidden" name="enl" id="especificacion_tecnica_enl" >
		<!-- fin campos ocultos -->
				
		
		
			<table id="lista_items_proy" class="table stack " name="proy_item">
			<caption>
			
			</caption>
				<thead>
				<tr>
					<th colspan="2" class="resum_total_registros"><button type="button" class="button palette-Teal-400 bg button_agregar_item_proy" id="btn_agregar_proy"  > Agregar </button></th>
					<th colspan="9" class="resum_total_registros">
					<span id="cantidad_registros"></span>
					 </th>
					
					
				</tr>
					<tr style="background:#DDE6ED ">

						<th> <?php echo lang ('prioridad');?> </th>
						<th><?php echo lang ('grupo');?></th>
						<th> <?php echo lang ('subgrupo');?> </th>
						<th> <?php echo lang ('item.i');?> </th>
						<th> <?php echo lang ('unidad');?> </th>
						<th> <?php echo lang ('cantidad');?> </th>
						<th> <?php echo lang ('unitario');?> </th>
						<th> <?php echo lang ('parcial');?> </th>
						<th> <?php echo lang ('docs');?> </th>
						<th> <?php echo lang ('order.print');?> </th>
						<th> <?php echo lang ('quitar');?> </th>

					</tr>
				</thead>
				<tbody>
					
				</tbody>
				<tfoot>
					<tr  style="background: #6f8197; color: black; padding-top: 5px">
					<th id="cont_total" colspan="11"><?php echo lang('total') ?>	
					<input type="hidden" name="proyecto[total]" id="monto_total"  value="0" > 
						
						<p id="txt_monto_total"></p>
					</th>
					</tr>

					 
				</tfoot>
			</table>
			
	
							
							<div class="columns small-10 large-12" id="contenedor_eliminados" style="font-size:9px;">	</div>
					
					<br>
					
				</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item_proyecto', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_items'), lang('registrar')); ?>
			</div>

		
	</form>
</div>
	
	


<!-- fin agregar proyecto -->

<!-- Modal recalcular proyecto  -->

<div class="reveal" id="recalcular_proyecto" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('recalcular-proyecto') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('recalcular.proy') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend> Recalcular Precios Unitarios por periodos de tiempo</legend>
			
			<div class="large-12 columns">				
					<label><?php echo lang('proyecto'); ?>
						<input type="text" name="recalcular[nombre_proyecto]" id='nombre_proyecto_rc' readonly="readonly" style="font-size: 10px !important;">
						<input type="hidden" name="recalcular[id_proyecto]" id='id_proyecto_rc'>
				    </label>			
			</div>


			<div class="large-12 columns">
				<!--div class="large-6 columns" -->

					<label>
						<?php echo lang('fecha.impresion') ?>
						<input type="date" name="recalcular[fecha]" required="required" >
				
					</label>
				<!--/div>
			

				<div class="large-6 columns">

					<label>
							<?php //echo lang('fecha.f') ?>
							<input type="date" name="recalcular[fecha_fin]" >
					</label>
				</div -->
			</div>
  		
	</fieldset>

		
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg'), lang('recalc')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Modal resumen incidencia  -->

<div class="reveal" id="resumen_incidencia" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('resumen-incidencia') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('resumen.incidencia') ?></h3>
		<div class="row">
		<label>Proyecto:<input type="text" name="resumen[nombre_proyecto]" id='nombre_proyecto_incidencia' readonly="readonly" style="font-size: 10px !important;">
		</label>
		<fieldset>
			<legend> Configuracion de Parametos para Resumen por incidencia</legend>
			
			<div class="large-12 columns" id="divRadios">	
				<div id="msg-radio" style="color:red ; display:none">
					seleccione una opcion por favor 
				</div>
				<ul>
					<li><input type="radio" name="formato" value="PCA"> &nbsp; Porcentaje de cálculo actual</li>
					<li><input type="radio" name="formato" value="PC_FPS">&nbsp; Porcentaje de cálculo FPS</li>
					<li><input type="radio" name="formato" value="PC_UPRE">&nbsp; Porcentaje de cálculo UPRE</li>
					<li><input type="radio" name="formato" value="PC_FNDR">&nbsp; Porcentaje de cálculo FNDR</li>
					<li><input type="radio" name="formato" value="PC_OBRAS">&nbsp; Porcentaje de cálculo OBRAS PUBLICAS</li>
				</ul>			
			</div>

			
						
							<input type="hidden" name="resumen[id_proyecto]" id='id_proyecto_incidencia'>


					<input type="hidden" name="resumen[fecha]" >		
 		
	</fieldset>

		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="resumen[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_resume', 'class'=>'button palette-Teal-400 bg', 'id'=>'generar_resumen'), lang('generar.resumen')); ?>
			</div>
		</div>
	</form>
</div>


<!-- modal presupuesto general con cargas sociales -->

<!-- Modal resumen incidencia  -->

<div class="reveal" id="pre_general" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('presupuesto-general')?>" target="_blank">
    	<h3 class="center"> <?php echo lang('presupuesto.general') ?></h3>
		<div class="row">
		<label>Proyecto:<input type="text" name="pre[nombre_proyecto]" id='nombre_proyecto_pre' readonly="readonly" style="font-size: 10px !important;">
		</label>
		<fieldset>
			<legend> Configuracion de Parametos para Generar Presupuesto General</legend>
			
			<div class="large-12 columns" id="divRadiospre">	
				<div id="msg-radio-pre" style="color:red ; display:none">
					seleccione una opcion por favor 
				</div>
				<ul>
					<li><input type="radio" name="formato_pre" value="PCA"> &nbsp; Porcentaje de cálculo actual</li>
					<li><input type="radio" name="formato_pre" value="PC_FPS">&nbsp; Porcentaje de cálculo FPS</li>
					<li><input type="radio" name="formato_pre" value="PC_UPRE">&nbsp; Porcentaje de cálculo UPRE</li>
					<li><input type="radio" name="formato_pre" value="PC_FNDR">&nbsp; Porcentaje de cálculo FNDR</li>
					<li><input type="radio" name="formato_pre" value="PC_OBRAS">&nbsp; Porcentaje de cálculo OBRAS PUBLICAS</li>
				</ul>			
			</div>

			
						
							<input type="text" name="pr_id_proyecto" id='id_proyecto_pre' style="display:none">


					<input type="hidden" name="pre[fecha]" >		
 		
	</fieldset>

		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="pre[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_resume', 'class'=>'button palette-Teal-400 bg', 'id'=>'generar_pre'), lang('guardar.presupuesto')); ?>
			</div>
		</div>
	</form>
</div>

<!-- fin modal presupuesto general -->

<!-- Modal calcular desgloses  -->

<div class="reveal" id="calcular_desglose" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('calcular-desglose') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('desgloses') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend>  Hoja de Desglose segun tipo de insumo del proyecto </legend>
			
			<div class="large-12 columns">				
					<label><?php echo lang('item.i'); ?>
						<input type="text" name="desglose[nombre_proy]" id='nombre_proy_d' readonly="readonly" style="font-size: 10px !important;">
						<input type="hidden" name="desglose[id_proy]" id='id_proy_d'>
				    </label>			
			</div>

			<div class="large-12 columns">
				<label><?php echo lang('insumo.tipo.d'); ?></label>
					<select name="desglose[tipo]" id="tipo_material_d" required="required">
						<option value="">Seleccionar</option>
						<option value="1">Material</option>
						<option value="2">Mano de Obra</option>
						<option value="3">Maquinaria y Herramientas</option>
					</select>
				
			</div>


			<!-- <div class="large-12 columns">
				
					<label>
						<?php echo lang('fecha.impresion') ?>
						<input type="date" name="desglose[fecha]" required="required" >
				
					</label>
				
			</div> -->
	</fieldset>

		
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="desglose[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'calcular_desglose', 'class'=>'button palette-Teal-400 bg'), lang('calcular.desgloses')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin calcular desgloses   -->


<?php $this->load->view('seccion/pie'); ?>
 
<!-- crear datatable -->
<script>
	
(function($){


   jQuery(document).ready(function(){
	   
    
	jQuery('#example').DataTable({
		 dom: 'Blfrtip',
		   data: <?php echo $proyecto_json ?>,
		   destroy:true,
			 pageLength: 5,
			 lengthMenu: [ [5, 10, 25, 50, -1], [5, 10, 25, 50, "All"] ],
			 responsive:true,
			 scrollCollapse: true,
        paging:         true,
       
        fixedColumns: true,
       
            "language":{
                            "lengthMenu": "Mostrar _MENU_",
                            "zeroRecords": "No se encontró nada",
                            "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                            "infoEmpty": "No hay registros disponibles",
                            "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                            "search": "Buscar",
                            "previous": "Anterior",
                            "oPaginate": { "sNext":"Siguiente", "sLast": "Último", "sPrevious": "Anterior", "sFirst":"Primero" },
                            "oAria": 
                                    {
                                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                                    }
                        },
			
			 buttons: [ 'print'],
			
columns: [
{
  title: "Nº",
  
 "render": function (data, type, full, meta) 
 {
	 var valueincrement = meta.row+1;
	 return valueincrement;
 }
},

{ 
    title: "<?php echo lang('nombre.proyecto') ?>",
    data: "nombre_proyecto",
   
},
// { 
//     title:"<?php //echo lang('medida') ?>",
//     data: "abreviatura",
    
// },
{ 
    title: "<?php echo lang('ubicacion') ?>",
    data: "ubicacion",
    
},
{ 
    title: "<?php echo lang('fecha') ?>",
    data: "fecha",
    
},
{ 
    title: "<?php echo lang('responsable') ?>",
    data: "nombre_responsable",
    
},
{ 
    title: "<?php echo lang('solicitante') ?>",
    data: "sol",
    
},
{ 
    title: "<?php echo lang('condicion') ?>",
	data: null,
	render: function (data, type, full, meta) 
    {
		var cond=0;
	  if( data.aprobado ==='AP'){ cond = "APROBADO"; }
	  else if(data.aprobado==="PD"){ cond="PENDIENTE"; }
	  else if(data.aprobado==="RV"){cond="REVISADO";}
	  else if(data.aprobado==="RC"){cond="RECHAZADO";}
													
		return cond; 
	}	
	
},
{ 
    title: "<?php echo lang('observacion') ?>",
    data: "observaciones",
    
},
{ 
    title: "Estado",
    data: null,
    render: function (data, type, full, meta) 
    {
       var estado = '';
       
       if(data.estado == "AC")
       {
            estado = '<span class="success" style="color: black !important;">HABILITADO</span>';
       }

       else
       {
            estado = '<span class="alert" style="color: Red !important;">INHABILITADO</span>';
       }
       
       return estado;
    },
    
},
{ 
    title: "Opciones",
    className: 'text-center',
    data: null,
    render: function (data, type, full, meta) 
    {

		
		var button='';
		button += '<span>';
		button+='<form action="<?php echo site_url('edit-proyecto') ?>" method="post" accept-charset="utf-8" style="display:inline;" target="_blank" >';
		button += '<input type="hidden" name="pr_id_proyecto" value="'+data.id_proyecto+'">';
		button+=' <button type="submit" class="button palette-Green-400 bg tooltipster-swinging p_rubro"  title="<?php echo lang('editar.proyecto')  ?>"  content="'+data.id_proyecto +'">';
        button +='<i class="fontello-edit"></i>';
		button += '</button>';
		button += '</form>';
		button += '</span>';
		
	
				
		var button1='';
		button1 += '<span>';
        button1 += '<button data-open="itemproyecto" class="button palette-Teal-400 bg tooltipster-swinging itemproyecto" title="<?php echo lang('item.proyecto') ?>" content="'+data.id_proyecto +'">';
        button1 +='<i class="fontello-th-list"></i>';
        button1 += '</button>';
		button1 += '</span>';
		
			
		var button2='';
		button2 += '<span>';
		button2+='<form action="<?php echo site_url('Proyecto/presupuesto_rubro')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button2 += '<input type="hidden" name="pr_id_proyecto" value="'+data.id_proyecto+'">';
		button2+='  <button type="submit" class="button palette-Teal-200 bg tooltipster-swinging p_rubro"  target="_blank" title="<?php echo lang('p.rubro') ?>"  content="'+data.id_proyecto +'">';
        button2 +='<i class="fontello-money"></i>';
		button2 += '</button>';
		button2 += '</form>';
        button2 += '</span>';
		
		
		var button3='';
		button3 += '<span>';
        button3 += '<button data-open="recalcular_proyecto" class="button palette-Teal-400 bg tooltipster-swinging recalcular_proyecto" title="<?php echo lang('recalcular.pres') ?>" content="'+data.id_proyecto +'">';
        button3 +='<i class="fontello-news"></i>';
        button3 += '</button>';
		button3 += '</span>';
		

		var button4='';
		button4 += '<span>';
        button4 += '<button data-open="resumen_incidencia" class="button palette-Teal-800 bg tooltipster-swinging resumen_incidencia" title="<?php echo lang('p.incidencia') ?>" target="_blank"  content="'+data.id_proyecto +'">';
        button4 +='<i class="fontello-vcard"></i>';
        button4 += '</button>';
		button4 += '</span>';
	
		var button5='';
		button5 += '<span>';
        button5 += '<button data-open="pre_general" class="button palette-Teal-800 bg tooltipster-swinging pre_general" title="<?php echo lang('desglose.items') ?>" target="_blank"  content="'+data.id_proyecto +'">';
        button5 +='<i class="fontello-clipboard"></i>';
        button5 += '</button>';
		button5 += '</span>';					

		

		var button6='';
		button6 += '<span>';
        button6 += '<button data-open="calcular_desglose" class="button palette-Green-800 bg tooltipster-swinging calcular_desglose" title="<?php echo lang('desgloses') ?>" target="_blank" content="'+data.id_proyecto +'">';
        button6 +='<i class="fontello-flow-split"></i>';
        button6 += '</button>';
		button6 += '</span>';
			
		var opt= button +  button1 +  button2+  button3+  button4 +  button5 +  button6;
return opt;
      
    },
   width:'20%'
}
],
columnDefs: [
            { responsivePriority: 1, targets: 0 },
            { responsivePriority: 10001, targets: 4 },
            { responsivePriority: 2, targets: -2 }
             ]
				});

	});
        
})(jQuery);				
						      					
									
</script>
<!-- fin datatable -->

<script type="text/javascript" charset="utf-8">
	//habilitar caja de fecha
	$(document).ready(function() {
    $(document).on("click","#checkbox", function() {
        var condiciones = $("#checkbox").is(":checked");
        if (condiciones) {
            document.getElementById('fecha_box').style.display = 'block';
            //event.preventDefault();
        }else{
        	document.getElementById('fecha_box').style.display = 'none';
        }
    });
});


</script>
<script type="text/javascript" charset="utf-8">
	
//recalcular proyecto
$(document).on('click','.recalcular_proyecto',function() {

	var id_pr = $(this).attr('content'); 
			$.getJSON("<?php echo site_url('servicio/getProyecto');?>", { id_proy: id_pr })
			.done(function(datos) {
				$("#nombre_proyecto_rc").val(datos.nombre_proyecto);
				$("#id_proyecto_rc").val(datos.id_proyecto);
				
			});

});


/* limpiar campos */
$(document).on('click', '.limpiar_campos',function() {
	$('.casilla').val("");

	});


/* resumen incidencia*/
$(document).on('click', '.resumen_incidencia',function() { 
	var id_pr = $(this).attr('content'); 
			$.getJSON("<?php echo site_url('servicio/getProyecto');?>", { id_proy: id_pr })
			.done(function(datos) {
				$("#nombre_proyecto_incidencia").val(datos.nombre_proyecto);
				$("#id_proyecto_incidencia").val(datos.id_proyecto);
				
			});
});

/* presupuesto general*/
$(document).on('click', '.pre_general',function() { 
	var id_pr = $(this).attr('content'); 
			$.getJSON("<?php echo site_url('servicio/getProyecto');?>", { id_proy: id_pr })
			.done(function(datos) {
				$("#nombre_proyecto_pre").val(datos.nombre_proyecto);
				$("#id_proyecto_pre").val(datos.id_proyecto);
				
			});
});

// modal agregar items

$(document).on('click', '.itemproyecto',function() {

	$('#btn_print').prop('disabled',true);
	$('input:radio[name=criterio]').prop('checked', false);

	//Destroy the old Datatable
jQuery('#lista_items_proy').DataTable().clear().destroy();
// jQuery('#lista_items_proy').dataTable( { "bFilter": false,  } );
//Create new Datatable
// jQuery('#lista_items_proy').DataTable();


		var id_pr = $(this).attr('content');
		$('#id_proyecto_print_esp').val(id_pr);
		//var i= $("#contenedor_items > div").length ; 
		var cont= $("#contenedor_eliminados > div").length ; 
		var rowCount = $('#lista_items_proy tr').length; //alert(rowCount);
		num_indice= Math.abs(rowCount-2);
						
		$('.fila').each(function() 
			{
				$('.fila').remove();
			});
			
				$('.fila_del').each(function() {
					$('.fila_del').remove(); 							
				});

			$.getJSON("<?php echo site_url('servicio/getProyecto');?>", { id_proy: id_pr })
			.done(function(data) {
				
				$("#nombre_proyecto").html(data.nombre_proyecto);
				$("#id_proyecto_box").val(data.id_proyecto);
				$("#id_proyecto_print").val(data.id_proyecto);
				//$("#id_proyecto_print_esp").val(data.id_proyecto);
				$("#usuario").val(data.id_usuario);
				// $("#proy_unidad").val(data.unidad);
				$("#proy_abreviatura").html(data.abreviatura);
				
			});

			    $('input[type="radio"]').bind('click', function(){
				jQuery('#lista_items_proy').DataTable().clear().destroy();

		var opcion=$('input[id="' + $(this).attr('id') + '"]').val();
	 	var tipo='';
		
		if(opcion=="OP"){ tipo='PC_OBRAS';}
		else if(opcion=="FPS"){ tipo='PC_FPS';}
		else if(opcion=="FNDR"){ tipo='PC_FNDR';}
		else if(opcion=="UPRE"){ tipo='PC_UPRE';}
		else if(opcion=="PCA"){ tipo='PCA';}
		
	
			

		if(opcion!==''){

			$('#item_proyecto').prop('disabled',false);
			$('#btn_print').prop('disabled',false);
			$('#btn_order').prop('disabled',false);
			$('#btn_print_unitarios').prop('disabled',false);
			var table_proy =jQuery('#lista_items_proy').DataTable({
			 //"aLengthMenu": [[5, 10, 15, -1], [5, 10, 15, "Todos"]],
			
			'info': false,
            "serverSide": false,
			//"sDom": 'lBfrtip',
			"bPaginate":false,
        	"bProcessing": true,
        	//"lengthChange": true,
			"destroy":true,
            "searching": false,
			"sPaginationType":"full_numbers",
			 "language":{
                            "lengthMenu": "Mostrar _MENU_",
                            "zeroRecords": "No se encontró nada",
                            "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                            "infoEmpty": "No hay registros disponibles",
                            "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                            "search": "Buscar",
                            "previous": "Anterior",
                            "oPaginate": { "sNext":"Siguiente", "sLast": "Último", "sPrevious": "Anterior", "sFirst":"Primero" },
                            "oAria": 
                                    {
                                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                                    }
                        },
			"order": [[ 9, "asc" ]],
			"columnDefs": [
                    {
                        "targets": [ 9 ],
                        "visible": false,
                        "searchable": true
                    }
				],

				 stateSave: true
				});
			// //consultamos si hay items asignados 
			
			 $.getJSON("<?php echo site_url('servicio/getProyecto_items_grilla');?>", { id: id_pr,tipo:tipo })
			 .done(function(proy) {
				
				
					var cantidadItems = Object.keys(proy).length;
					$('#cantidad_registros').html('CANTIDAD TOTAL DE ITEMS: ' + cantidadItems);
					/*** bloqueamos el boton print para precios y especificacion en caso de no existir elementos */
						if(cantidadItems>0){
							
							$('#btn_print').prop('disabled',false);
							$('#btn_order').prop('disabled',false);
							$('#btn_print_unitarios').prop('disabled',false);
						}
						else{
							$('#btn_print').prop('disabled',true);
							$('#btn_order').prop('disabled',true);
							$('#btn_print_unitarios').prop('disabled',true);
						}
			// generamos la lista de items asignados 
			for(var i=0; i<cantidadItems; i++){ 	
			//		var cantidad=parseFloat(formatNumber.new(proy[i].cantidad)).toFixed(3);
					var parcial=proy[i].cantidad * proy[i].precio;
						parcial=parcial.toFixed(2); 					
						prio=proy[i].prioridad; 
						grupo=proy[i].nombre_grupo;
						idgrupo=proy[i].id_grupo;
						id_subgrupo=proy[i].id_subgrupo;
						subgrupo=proy[i].descripcion;
						nombre_item=proy[i].item;
						id_item=proy[i].id_item;
						precio_item= proy[i].precio;
					//	precio_item=precio_item.toFixed(2);
						cantidad=proy[i].cantidad;
						id_unidad=proy[i].id_unidad;
						nombre_unidad_medida=proy[i].medida;
						enlace=proy[i].especificacion;
						enl=proy[i].especificacion;
		//empezamos a crear las filas
		var iditem=id_item;
		var tbody = $('#lista_items_proy tbody');
		var rowCount = $('#lista_items_proy >tbody >tr').length; 
		num_indice= Math.abs(rowCount-2);
		var fila_nueva = $('<tr id="fila'+id_item+'" class="fila"></tr>');

		 table_proy.row.add([
		 		'<td > <textarea  name="elemento[pri]" class="pri" cols="2" id="pri-'+id_item+'" onblur= "validadarprioridad('+id_item+')">'+prio+'</textarea>          <input type="hidden" name="prio[]" id="prio-'+id_item+'" class="prio" value="'+prio+'" /><span id="sprio-'+id_item+'" style="color:red"></span></td>',				
		 		'<td><textarea readonly="readonly" name="elemento[grupo]" class="grupo" id="grupo-'+id_item+'">'+grupo+'</textarea><input type="hidden" name="idgrupo[]"  id="idgrupo-'+id_item+'" value="'+idgrupo+'" /></td>', 				
		 	'<td><textarea readonly="readonly" name="elemento[subgrupo]" class="subgrupo" id="subgrupo-'+id_item+'">'+subgrupo+'</textarea><input type="hidden" name="idsubgrupo[]" id="idsubgrupo-'+id_item+'" value="'+id_subgrupo+'"/></td>',
		 '<td><textarea readonly="readonly" name="elemento[item]" cols ="1000" rows="5" id="item-'+id_item+'">'+nombre_item+'</textarea><input type="hidden" name="iditem[]" id="iditem-'+id_item+'" class="store iditem"  value="'+ id_item+'"/></td>', 
		 '<td><textarea readonly="readonly" name="elemento[unidad]" class="unidad" id="unidad-'+id_item+'">'+nombre_unidad_medida+'</textarea><input type="hidden" name="idunidad[]" id="idunidad-'+id_item+'" value="'+id_unidad+'" /></td>', 

		 '<td><textarea name="canti[]" class="cantidad" id="cantidad-'+id_item+'" cols="5" onkeyup= "recalcular_precio('+id_item+')" onkeypress="return validarNum(event, this, true);"  />'+cantidad+'</textarea></td>', 
		 '<td><textarea readonly="readonly" name="precio[]" class="precio" id="precio-'+id_item+'">'+precio_item+'</textarea></td>', 
		 '<td><textarea readonly="readonly" name="parcial[]" class="parcial" id="parcial-'+id_item+'">'+parcial+'</textarea></td>', 
		 '<td><a href="<?php echo base_url("'+ enlace +'") ?>" content="'+enlace +'" target="blank" name="docs[]" class="docs" width="100%" id="docs-'+id_item+'" onclick="validar_especificacion(this)">Especificaciones Tecnicas_'+prio+'</a></td>', 
		 '<td id="td-'+id_item+'" class="col">'+prio+'</td>', 				
  		 '<td><button type="button" class="button palette-Red-800 bg button_eliminar_item_proy store_proy" id="button_eliminar_item-'+id_item+'" > <i class="fontello-trash"></i> </button></td> '

		 	  ]).draw(false);	
			
		$('#pri-'+id_item+'').val(prio)	;	
		$('#td-'+id_item+'').html(''+ prio+'')	;	
		$('#prio-'+id_item+'').val(prio)	;	
		$('#grupo-'+id_item+'').text(grupo)	;	
		$('#idgrupo-'+id_item+'').val(idgrupo)	;
		$('#subgrupo-'+id_item+'').text(subgrupo)	;	
		$('#idsubgrupo-'+id_item+'').val(id_subgrupo)	;
		$('#item-'+id_item+'').val(nombre_item)	;	
		$('#iditem-'+id_item+'').val(id_item)	;	
		$('#unidad-'+id_item+'').val(nombre_unidad_medida)	;	
		$('#idunidad-'+id_item+'').val(id_unidad)	;
		$('#precio-'+id_item+'').val(precio_item)	;		
		$('#cantidad-'+id_item+'').val(cantidad)	;	
		$('#parcial-'+id_item+'').val(parcial)	;	
		
		$('#cant_items').val(rowCount);
	}
	var origen="proy";
	subtotal_proy(origen);
		});
		
		}
	  });
	});


$(document).on('click','#btn_agregar_proy' ,function() { 
    var existe=0;
    var pri=$('#prioridad').val(); 
	
	$('.pri').each(function() {  
		var valor=$(this).val(); 
			
		if(parseInt(pri) == parseInt(valor)){
			
			$('#msg-prioridad_duplicado').show();
			existe=1;				  				
			 return false; 
			}
			else{ existe=0;
			$('#msg-prioridad_duplicado').hide();	}
		});

		if(existe==0){items();}			
				$('#msg-prioridad_duplicado').hide();	
				$('#item_proyecto option:selected').remove(); 
				$('#precio_item').val("");
				$('#prioridad').val("");
				$('#cantidad_proy').val("");
				$('#i_abreviatura').val("");

				var rowCount = $('#lista_items_proy >tbody >tr').length;  

			//	i= Math.abs(rowCount-3);
			$("#cantidad_agregados").val(rowCount); 

	 });
$(document).on('blur','#prioridad', function(){

});
/* calcular subtotal*/
function subtotal_proy(origen){  
subtotal_parcial=0;
$('.parcial').each(function() {  
	subtotal_parcial += parseFloat($(this).val()); 
	//alert("el subtotal es:"+subtotal_parcial);
}); 

subtotal_parcial=subtotal_parcial.toFixed(2);		
document.getElementById('txt_monto_total').innerHTML=formatNumber.new(subtotal_parcial, "Bs.");
document.getElementById('monto_total_precio').innerHTML=subtotal_parcial;
document.getElementById('monto_total_precio_sp').innerHTML=formatNumber.new(subtotal_parcial, "Bs.");
}



/**************/


$("#item_proyecto").on('select2:select', function (e) {
	var data = e.params.data;
	$('#cantidad_registros').html("");
    
	var item=data.id;
		var opcion=$('input:radio[name=criterio]:checked').val();
		var tipo='PCA';

		if(opcion=="OP"){ tipo='PC_OBRAS';}
		else if(opcion=="FPS"){ tipo='PC_FPS';}
		else if(opcion=="FNDR"){ tipo='PC_FNDR';}
		else if(opcion=="UPRE"){ tipo='PC_UPRE';}
		else if(opcion=="PCA"){ tipo='PCA';}
    var nombre_item=data.text; 
	 $("#id_item_proyecto").val(item);
	
	 $("#nombre_item_proyecto").val(nombre_item);
	  if(item){
	  		//obtener todos los datos del item
				 $.getJSON("<?php echo site_url('servicio/getItemIncidencia');?>", { id: item, tipo:tipo })
				 .done(function(info_item) {
				 	$("#grupo_proyecto").val(info_item.nombre_grupo);
				 	$("#id_grupo_proyecto").val(info_item.id_grupo);
				 	$("#subgrupo_proyecto").val(info_item.descripcion);
				 	$("#id_subgrupo_proyecto").val(info_item.id_subgrupo);
				 	$("#precio_item").val(info_item.precio);
				 	$("#id_unidad").val(info_item.id_unidad_medida);
				 	$("#nombre_unidad_medida").val(info_item.nombre_unidad_medida);
				 	$("#especificacion_tecnica").val(info_item.especificacion);
				 	$("#especificacion_tecnica_enl").val(info_item.especificacion);
					 $("#i_abreviatura").val(info_item.nombre_unidad_medida);

				 	// verifica si hay duplicado
				 	var id_item=$('#id_item_proyecto').val(); 
				 	  $('.iditem').each(function() { 
							var id_item_existente=$(this).val(); 
					
    							if(id_item_existente==id_item)
									{ r=1; //alert("El elemento ya se encuentra en la lista"); 
										$('#item_proyecto option:selected').remove(); 
										$('#precio_item').val("");
										$('#msg-item').hide();
										$('msg-prioridad').hide();										
										$('msg-cantidad').hide();
										$('#msg-item-duplicado').show();

										return false;}
										else{
											$('#msg-item-duplicado').hide();
										}
					  });


				 	// fin verificacion


				 	
				 });
			  }
});
					
function recalcular_precio(id){
	var cant=$('#cantidad-'+id+'').val(); 
	var precio=$('#precio-'+id+'').val();
	var subt=cant*precio;
	$('#parcial-'+id+'').val(subt); 
	
	var origen="proy";
	subtotal_proy(origen);

}

function validadarprioridad(id){
	var table_proy =jQuery('#lista_items_proy').DataTable();
	var pri=$('#pri-'+id+'').val(); 
	var pri_ini=$('#prio-'+id+'').val(); 
	var id_pri='pri-'+id; 
	var fila = $('#pri-'+id+'').closest("tr");
     //var p= fila.find('td:eq(0)').text(); alert(p);
	//  recorrer tabla para buscar duplicado 
	
	var band=0;
	$('.pri').each(function() {  
		var valor=$(this).val(); 
		var id_valor=this.id; 
		
		if((parseInt(pri)==parseInt(valor))&&(id_valor!=id_pri)){
			$('#pri-'+id+'').val(pri_ini);  
			$('#sprio-'+id+'').html('duplicado'); 
			//fila.find('td:eq(9)').text(pri_ini);
			band=0;				  				
			 return false; 
			}
			else{ band=1;
				$('#pri-'+id+'').val(valor); 
				$('#pri-'+id+'').text(pri);  	}
		});

	if(band==1){
			$('#pri-'+id+'').val(pri); 
			$('#prio-'+id+'').val(pri); 
			$('#docs-'+id+'').text('Especificaciones Tecnicas_'+pri);
			
			table_proy.columns(9).visible(true);
		    var id_col=fila.find('td:eq(9)').text();  
			fila.find('td:eq(9)').text(pri);
			table_proy.columns(9).visible(false);
			var table_proy=jQuery('#lista_items_proy').DataTable({
		"bPaginate":false,
              "destroy":true,
              "searching": false,
			  "sPaginationType":"full_numbers",
			 
			  "order": [[ 9, "asc" ]],
		"columnDefs": [
                    {
                        "targets": [ 9 ],
                        "visible": false,
                        "searchable": true
                    }
                ]
			});
			
				}
				$('#pri-'+id+'').keydown(function(event) {
			  	$('#sprio-'+id+'').html('');
			  });
}


$(document).on('click','#btn_order',function() {
	var table_proy=jQuery('#lista_items_proy').DataTable({
		"bPaginate":false,
              "destroy":true,
              "searching": false,
			  "sPaginationType":"full_numbers",
			  
			  "order": [[ 9, "asc" ]],
		"columnDefs": [
                    {
                        "targets": [ 9 ],
                        "visible": false,
                        "searchable": true
                    }
                ]
			});
	});



  </script>
  
   
    <script>
    	// var formOK = false;

		// function validatePDF(objFileControl){
		// 	var file = objFileControl.value;
		// 	var len = file.length;
		// 	var ext = file.slice(len - 4, len);

		// 	if(ext.toUpperCase() == ".PDF"){
		// 		formOK = true;
		// 	}
		// 	else{
		// 		formOK = false;
		// 		alert("Only PDF files allowed.");
		// 		$(objFileControl).val(null);
		// 	}
		// }
    </script>

<script>
	// recuperar nombre_responsable
	//proyecto_responsable

 
    $("#proyecto_responsable").on('change' ,function() {
   		var opcion=$("#proyecto_responsable").val();
   		 $.getJSON("<?php echo site_url('servicio/getNombreUsuario');?>", { id_usuario: opcion })
				 .done(function(info_usr) { 
				 	$('#nombre_responsable').val(info_usr.funcionario);
				 });
   	 		});
  				
</script>

<script>
	// recuperar nombre_responsable
	//proyecto_responsable

    $("#proyecto_responsable_edit").on('change' ,function() {
   		var opcion=$("#proyecto_responsable_edit").val();
   		 $.getJSON("<?php echo site_url('servicio/getNombreUsuario');?>", { id_usuario: opcion })
				 .done(function(info_usr) { 
				 	$('#nombre_responsable_edit').val(info_usr.funcionario);
				 });
   	 		});
  			
</script>


<script>

/*validar radio**/

$(document).on('click','#generar_resumen' ,function() { 
// validar radio buttons
			 if(!$("#divRadios input[name='formato']").is(':checked')){
			 	$('#msg-radio').show();
			 	return false;
			  	//alert('Favor de seleccionar una opción');
			  }
			  else{$('#msg-radio').hide();}
});

/***/

/*validar radio presupuesto gral**/

$(document).on('click','#generar_pre' ,function() { 
// validar radio buttons
			 if(!$("#divRadiospre input[name='formato_pre']").is(':checked')){
			 	$('#msg-radio-pre').show();
			 	return false;
			  	//alert('Favor de seleccionar una opción');
			  }
			  else{$('#msg-radio-pre').hide();}
});

/***/


/*validar radio print unitarios**/

$(document).on('click','#generar_pu' ,function() { 
// validar radio buttons
			 if(!$("#divRadiosprint input[name='formato_print']").is(':checked')){
			 	$('#msg-radio-print').show();
			 	return false;
			  	//alert('Favor de seleccionar una opción');
			  }
			  else{$('#msg-radio-print').hide();}
});


 $("input[name=formato]").click(function () {  $('#msg-radio').hide();  });
 $("input[name=formato_pre]").click(function () {  $('#msg-radio-pre').hide();  });
 $("input[name=formato_print]").click(function () {  $('#msg-radio-pre').hide();  });

 
// calcular_form_desgloses

$(document).on('click','.calcular_desglose',function() {
	var id_pr = $(this).attr('content'); 
			$.getJSON("<?php echo site_url('servicio/getProyecto');?>", { id_proy: id_pr })
			.done(function(datos) {
				$("#nombre_proy_d").val(datos.nombre_proyecto);
				$("#id_proy_d").val(datos.id_proyecto);
				
			});

});

</script>


<script>

	function check(e) {
    tecla = (document.all) ? e.keyCode : e.which;

    //Tecla de retroceso para borrar, siempre la permite
    if (tecla == 8) {
        return true;
    }

    // Patron de entrada, en este caso solo acepta numeros y letras
    patron = /^[a-zA-Z0-9,.!? ]*$/;
    tecla_final = String.fromCharCode(tecla);
    return patron.test(tecla_final);
}
</script>
<script type="text/javascript">


      $('.item').select2({
        placeholder: '--- Seleccionar ---',
        ajax: {
          url: 'Search_items',
          dataType: 'json',
          delay: 100,
          processResults: function (data) { 
            return {
              results: data
            }; 
          },
          cache: true
        }
      });

 // funcion para dar formato de miles a las sumas totales
	var formatNumber = {
 separador: ",", // separador para los miles
 sepDecimal: '.', // separador para los decimales
	 formatear:function (num){
	 num +='';
	 var splitStr = num.split('.');
	 var splitLeft = splitStr[0];
	 var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
	 var regx = /(\d+)(\d{3})/;
			 while (regx.test(splitLeft)) {
			 splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
			 }
	 			return this.simbol + splitLeft +splitRight;
	 },
	 new:function(num, simbol){
	 this.simbol = simbol ||'';
	 return this.formatear(num);
	 }
};


// para validacion
function validarNum(event, element, _float){
	event = event || window.event;
	var charCode = event.which || event.keyCode;
	if (charCode == 8 || charCode == 13 || (_float ? (element.value.indexOf('.') == -1 ? charCode == 46 : false) : false))
		return true;
	else if ((charCode < 48) || (charCode > 57))
		return false;
	return true;
}

function validar_especificacion(obj){

	var id=obj.id; 
	var hr = $('#'+id+'').attr('href'); 

	if((hr=="null")||(hr=="")||(hr==null))
	 {  
	 		alert("No se adjuntaron archivos ");

		$('#'+id+'').attr("href", "javascript:void(0)");
		return false;
	}
}
// cargar precios unitarios con incidencias

	$('input[type="radio"]').bind('click', function(){
		
	
		var opcion=$('input[id="' + $(this).attr('id') + '"]').val();
		var tipo='PCA';
	
		if(opcion=="OP"){ tipo='PC_OBRAS';}
		else if(opcion=="FPS"){ tipo='PC_FPS';}
		else if(opcion=="FNDR"){ tipo='PC_FNDR';}
		else if(opcion=="UPRE"){ tipo='PC_UPRE';}
		else if(opcion=="PCA"){ tipo='PCA';}
	$('#id_proyecto_tipo').val(tipo);

	 	});

	

/* contar cambios  */
$(document).on('click', '#guardar_items',function() {
	var fila=0;
	 fila= $('#contenedor_eliminados > div').length; 
	$('#cant_deleted').val(fila);
	});


// fin recarga precios unitarios

</script>
