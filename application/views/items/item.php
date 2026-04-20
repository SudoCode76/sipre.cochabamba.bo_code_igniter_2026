<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style type="text/css">
.select2{
   
    font-size:12px !important; 
    color: black !important;
    width: 200px;
}
	select, input[type]{
		height: 30px; 
		border-radius: 5px; 
		width: 100%;
		font-size: 11px !important;
		}
	          

label, input, select, textarea, label{
    color: black !important;
    font-size:12px !important;
   

}
.dinamico{
	 color: black !important;
    font-size:14px !important;

}


.page-item 
{
    color: black !important;
}

table { 
    border-spacing: 0;
    border-collapse: collapse;
	color:black !important;

}

</style>
<div class="row">
	<div class="large-12 columns">
		<?php $this->load->view('seccion/mensaje') ?>
	</div>
</div>

<div class="row" style="clear: both;">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        <div class="box-header panel palette-Teal-600 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('item.list') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-6 columns">
						<a data-open="newitem" class="button fontello-plus palette-Teal-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a>
					</div>

					<div class="large-6 columns">
						<!-- <form  method="post" action="<?php echo site_url('fix-file') ?>" target="blank">
								<button type="submit" class="palette-Light-blue-800 bg button expanded"  id="fix_file"><?= mb_strtoupper(lang('fix.archivo'), 'UTF-8') ?>
								</button>
						</form> -->					
						
					</div>

					<div class="large-12 columns">


					
						<!-- <a data-open="soporte" class="button fontello-plus palette-Teal-400 bg soporte" ><?php //echo lang('soporte.archivo') ?></a> -->
					</div>

					<!-- busqueda especifica -->
					<div  class="large-8 columns">
				<fieldset>
					<legend>
					Busqueda Especifica
					</legend>
				
			
					<div  class="large-5 columns">
						<form  method="post" action="<?php echo site_url('item_search') ?>" >
							<?php echo form_dropdown(array('name'=>'grupos', 'id'=>'select_grupos'), $dropdown_grupo1) ?>
					</div>
									
					<div  class="large-5 columns">
						
							<?php //echo  form_dropdown(array('name'=>'sgrupos', 'id'=>'select_subgrupos'), $dropdown_sgrupo) ?>		
							<select name="sgrupos" id="select_subgrupos">
								<option value="">Seleccionar</option>
							</select>
					</div>
					<input type="text" name="formato" value="PCA" style="display:none">
					<div  class="large-2 columns">		
						<!-- <button type="button" class="button fontello-search palette-Blue-400 bg buscar_grupos"><?php echo lang('buscar') ?></button> -->
						</form>
					</div>
				</div>
				</fieldset>
				</div>
					

					<!-- fin busqueda especifica  -->




	        <!-- Table -->
	         
	                    <table id="listado_item"  class="display" style="width:100%; ">
	                        <thead>
						
	                            <tr>

	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('grupo') ?></th>
	                                <th><?php echo lang('subgrupo') ?></th>
	                                <th><?php echo lang('item.i') ?></th>
									<th><?php echo lang('item.precio') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
									<th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	                             

	                            </tr>
	                        </thead>
	                        <tbody>
				
	                        </tbody>
	                    </table>	

						<div class="wrapper">
							<div class="container">
								
								<div class="row">
								<div class="col-sm-12">
									
									<ul id="pagination-demo" class="pagination-sm"></ul>
								</div>
								</div>

								<div id="page-content" class="page-content">Pagina 1</div>
							</div>
						</div>
	               
	            <!-- end Table -->

	       </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>

<!-- Modal Agregar item  -->

<div class="reveal" id="newitem" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('registrar-item') ?>">
    	<h3 class="center"> <?php echo lang('registrar.item') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend></legend>
	

			<div class="large-12 columns">
				<label>
					<?php echo lang('grupo') ?>
					 <?php echo  form_dropdown(array('name'=>'item[grupo]','id'=>'item_grupo' , 'class'=>'casilla', 'required'=>'required'), $dropdown_grupo) ?>
			
				</label>
			</div>
			

			<div class="large-12 columns">
				<label>
						<?php echo lang('subgrupo') ?>
						<select name="item[subgrupo]" id="item_subgrupo">
								<option value="">SELECCIONAR</option>
						</select>
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="item[item]" maxlength="100" class="casilla" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="columns small-10 large-12">  
			  	<label>	<?php echo lang('insumo.medida') ?> 
          			<select class="itemName form-control" style="width:500px;"  name="item[id_unidad]"></select>
      			</label>
  			</div>

  		
	</fieldset>


			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<!-- <?php echo form_dropdown('item[estado]', $estado, null, array('id'=>'item_estado')) ?> -->
				</label>
					<select name="item[estado]" required="required"  >
						<option value="">Seleccionar</option>
						<option value="AC">ACTIVO</option>
						<option value="DC">INACTIVO</option>
					</select>
			</div>
			
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar item -->

<!-- editar item -->

<div class="reveal" id="edititem" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>

    <h3 class="center"> <?php echo lang('editar.item') ?></h3>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('editar-item') ?>" >
    	
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('grupo') ?>
					 <?php echo  form_dropdown(array('name'=>'item[grupo]','id'=>'item_grupo_edit' , 'required'=>'required'), $dropdown_grupo) ?>
							<input type="hidden" name="grupo_ant" id="grupo_ant">
				</label>
				<span class="form-error" id="error_select_grupo" style="display:none; color : red">seleccionar una opcion </span>
			</div>
			

			<div class="large-12 columns ">
				<label>
						<?php echo lang('subgrupo') ?>
						<select name="item[subgrupo]" id="item_subgrupo_edit" required="required">
								<option>SELECCIONAR</option>
						</select>
						</label>
								<input type="hidden" name="subgrupo_ant" id="subgrupo_ant">
								<span class="form-error" id="error_select" style="display:none; color : red">seleccionar una opcion </span>
								
				
			</div>




			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required="required" name="item[item]" maxlength="100" class="casilla"  id="item_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
					<input type="hidden" name="id_item" value="" id="id_item_edit">
				</label>
			</div>

			<div class="columns small-10 large-12">  
			  			 <label>	<?php echo lang('insumo.medida') ?> : 
          			<select class="itemName form-control" style="width:500px; display: none"  name="item[id_unidad]" id="select_unidad"></select>
      			</label>
      			<input type="hidden" name="unidad_medida" id="unidad_medida_ant" style="width:500px; border-radius: 3px; height: 25px;">
      			<input type="hidden" name="id_unidad_medida" id="id_unidad_medida_ant">
  	</div>

  		
	


			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<select name="item[estado]" required="required"  id="item_estado_edit">
						<option value="">Seleccionar</option>
						<option value="AC">ACTIVO</option>
						<option value="DC">INACTIVO</option>
					</select>
					<!-- <?php //echo form_dropdown('item[estado]', $estado, null, array('id'=>'item_estado_edit', 'name'=>'item[estado]')) ?> -->
				</label>
			</div>
			
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'editar'), lang('editar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar item -->

<!-- agregar archivos (especificaciones tecnicas y ficha tecnica) -->
<div class="reveal" id="archivos" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('registrar-item-archivo') ?>" id="form_archivos">
    	<h3 class="center"> <?php echo lang('archivos') ?></h3>
		<div class="row">
		
		 		<input type="hidden" name="item[id_item]"  id="id_item_archivo" class="casilla">
					
					<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="item[item]" id="item_archivo" readonly="readonly">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


  			<div class="columns small-10 large-12">  
			  			<div class="columns small-10 large-6">
						  	<label  class="upload_fo">	<?php echo lang('especificacion') ?> 
			          			<input type="file" name="especificacion" value="" placeholder="Seleccione especificacion tecnica" required="required" accept="application/pdf">
			      			</label>
			  			</div>

						<div class="columns small-10 large-6"> 
				  				<label>  <?php echo lang('especificacion.ant') ?> 
				          		<a   target="blank"  id="item_especificacion_ant_enl">Ver especificaciones técnicas </a>      	
				          		<input type="hidden" name="especificacion_ant" id="item_especificacion_ant_txt" >
				      			</label>	
				  		</div>
			</div>

			<div class="columns small-10 large-12">
									

						<div class="columns small-10 large-6">  
								<label class="upload_fo">	<?php echo lang('ficha') ?> 
						         <input type="file" name="ficha" value="" placeholder="" required="required" accept="application/pdf">
						      	</label>
						</div>

  						<div class="columns small-10 large-6">	
				  				<label class="upload_fo">	<?php echo lang('ficha.ant') ?> 		  				
				          		<a   target="blank"  id="item_ficha_ant_enl">Ver Ficha técnica </a>      			 
				      			<input type="hidden" name="ficha_ant" readonly="readonly" id="item_ficha_ant_txt">
				      			</label>
				  		</div>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_arch', 'class'=>'button palette-Teal-400 bg'), lang('agregar')); ?>
			</div>
		</div>
	</form>
	<div id="msg_archivos" style="display:none"> <h1>El item esta inactivo ....!</h1></div>
</div>

<!-- Fin Agregar archivos -->




<!-- agregar material -->

<div class="full reveal" id="mat-item" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('material-item') ?>" id="form-mat">
    	<h3 class="center"> <?php echo lang('material.item') ?></h3>
		<div class="row">
			<div class="columns small-10 large-12">
					<div class="columns small-10 large-6">
								<p>ITEM: <span id="nombre_item_mat"></span> </p>
								<p>UNIDAD DE MEDIDA:  <span id="unidad_item_mat"></span></p>
								<input type="hidden" name="mat[id_item]" value="" id="id_item_box_mat">
					</div>
					
					<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
						<p align="center"><?php echo lang('precio.item'); ?>  </p>
						<p  align="center" id="monto_total_precio_sp_mat" style=" font-size: 14px; font-weight: bold;"></p>
						
					</div>
					<div class="columns small-10 large-3"></div>
			</div>	
							
								<div class="columns small-10 large-6">  
								  	<label>	<?php echo lang('material') ?> <br>
					             		<select class="material form-control reset" style="width:100%"  name="item[material]" id="item_material_mat" require="require"></select>
					      			</label>
									  <span id="msg-material_mat" style="display:none">Debe seleccionar un item</span>
					  			 </div>



								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('cantidad') ?>
						       				<input type="text" name="mat[cantidad]"   id="cantidad_mat"  class="reset casilla" require="require" style="height: 30px; border-radius: 5px; width: 150px" onkeypress="return validarNum(event, this, true)">
						       				<span class="form-error"><?php echo lang('alpha.space') ?></span>
						       		</label>
									   <span id="msg-cant-mat" style="display:none">Debe ingresar una cantidad</span>
								</div>
															<!-- campos ocultos referentes al item  -->

								<input type="hidden" name="mat[precio]" value="" id="precio_box_mat">
								<input type="hidden" name="mat[unidad]" value="" id="unidad_box_mat">
								<input type="hidden" name="mat[id_unidad]" value="" id="id_unidad_box_mat">
								<input type="hidden" name="mat[id_insumo]" value="" id="id_insumo_box_mat">
								<input type="hidden" name="mat[insumo]" value="" id="insumo_box_mat">
								<input type="hidden" name="mat[canti]" value="" id="cantidad_box_mat">
								<input type="hidden" name="material[item_precio]"  id="monto_total_precio_mat" value="">
								<input type="hidden" name="material[tipo_material]"  id="tipo_material" value="1">								
						</div>

					<div class="columns small-10 large-12" style="border:solid 1px #ccc;">
					<fieldset>
							<legend><?php echo lang('divider');?></legend>
						<div class="row">
				<table id="lista_items_mat" class="table stack dinamico" cellspacing="0"  cellpadding="0" >
				<thead>
				<tr><th colspan="10">
					<button type="button" class="button palette-Teal-400 bg button_agregar_item" id="btn_agregar_mat"   > Agregar </button></th></tr>
					<tr style="background:#DDE6ED ">

						<th> <?php echo lang ('insumo');?> </th>
						<th><?php echo lang ('unidad');?></th>
						<th> <?php echo lang ('cantidad');?> </th>
						<th> <?php echo lang ('unitario');?> </th>
						<th> <?php echo lang ('parcial');?> </th>
						<th> <?php echo lang ('quitar');?> </th>
					</tr>
				</thead>
				<tbody>
						
				</tbody>
				<tfoot>
				
					 
				</tfoot>
			</table>

					<p  style="background: #6f8197; color: black; padding-top: 5px">
					<h1 id="cont_total_mat" colspan="10"><?php echo lang('total') ?>	
					<input type="hidden" name="mat[total]" id="monto_total_mat"  value="0" > 
					<input type="hidden" name="mat[cant]" id="cant_insumos_mat"  value="0" > 
					<input type="hidden" name="mat[cant_eliminados]" id="cant_deleted_mat"  value="0" > 
					<p id="txt_monto_total_mat"></p>
					</h1>
					</p>
						

							<div class="columns small-10 large-12" id="contenedor_eliminados_mat" style="font-size:9px;">	</div>
					</div>
					</fieldset>
					<br>
					<input type="hidden" name="mat[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
				</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_insumos_mat'), lang('registrar')); ?>
			</div>

			</form>
			<div id="msg-error-display" style="display:none"> <h1>El item se encuentra inactivo!</h1> </div>
				
			</div>
		</div>
	</div>
	


<!-- fin agregar material -->



<!-- agregar de obra -->

<div class="full reveal" id="mano-obra" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('material-item') ?>" id="form-mo">
    	<h3 class="center"> <?php echo lang('mano.obra') ?></h3>
		<div class="row">
			<div class="columns small-10 large-12">
				<div class="columns small-10 large-6">
					<p>ITEM: <span id="nombre_item_mo"></span> </p>
					<p>UNIDAD DE MEDIDA:  <span id="unidad_item_mo"></span></p>
					<input type="hidden" name="mat[id_item]" value="" id="id_item_box_mo">
				</div>
					
				<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
					<p align="center"><?php echo lang('precio.item'); ?>  </p>
					<p  align="center" id="monto_total_precio_sp_mo" style=" font-size: 14px; font-weight: bold;"></p>
				</div>
				<div class="columns small-10 large-3"></div>
		</div>	
			<div class="columns small-10 large-6">  
				<label>	<?php echo lang('mano.obra') ?> <br>
					<select class="mano form-control reset" style="width:100%"  name="item[material]" id="item_material_mo"></select>
				</label>
			    <span id="msg-material_mo" style="display:none">Debe ingresar un insumo</span>
			</div>
	
			<div class="columns small-10 large-2">									
	       		<label><?php echo lang('cantidad') ?>
   				<input type="text" name="mat[cantidad]"   id="cantidad_mo"  class="reset casilla" style="height: 30px; border-radius: 5px; width: 150px" onkeypress="return validarNum(event, this, true)">
   				<span class="form-error"><?php echo lang('alpha.space') ?></span>
	       		</label>
			   <span id="msg-cant-mo" style="display:none">Debe ingresar cantidad</span>
			</div>
								<!-- campos ocultos referentes al item  -->

								<input type="hidden" name="mat[precio]" value="" id="precio_box_mo">
								<input type="hidden" name="mat[unidad]" value="" id="unidad_box_mo">
								<input type="hidden" name="mat[id_unidad]" value="" id="id_unidad_box_mo">
								<input type="hidden" name="mat[id_insumo]" value="" id="id_insumo_box_mo">
								<input type="hidden" name="mat[insumo]" value="" id="insumo_box_mo">
								<input type="hidden" name="mat[canti]" value="" id="cantidad_box_mo">
								<input type="hidden" name="material[item_precio]"  id="monto_total_precio_mo" value="">								
							<!--	<input type="hidden" name="material[tipo_material]"  id="tipo_material" value="2">	-->

		<div class="columns small-10 large-12" style="border:solid 1px #ccc;">
			<table id="lista_items_mo" class="table stack dinamico">
				<thead>
				<tr><th colspan="10"><button type="button" class="button palette-Teal-400 bg button_agregar_item" id="btn_agregar_mo"   > Agregar </button></th></tr>
					<tr style="background:#DDE6ED ">

						<th> <?php echo lang ('insumo');?> </th>
						<th><?php echo lang ('unidad');?></th>
						<th> <?php echo lang ('cantidad');?> </th>
						<th> <?php echo lang ('unitario');?> </th>
						<th> <?php echo lang ('parcial');?> </th>
						<th> <?php echo lang ('quitar');?> </th>
					</tr>
				</thead>
				<tbody>
						
				</tbody>
				<tfoot>
										 
				</tfoot>
			</table>
						
						<p  style="background: #6f8197; color: black; padding-top: 5px">
					<h1 id="cont_total_mo" colspan="10"><?php echo lang('total') ?>	
					<input type="hidden" name="mat[total]" id="monto_total_mo"  value="0" > 
					<input type="hidden" name="mat[cant]" id="cant_insumos_mo"  value="0" > 
					<input type="hidden" name="mat[cant_eliminados]" id="cant_deleted_mo"  value="0" > 
					<p id="txt_monto_total_mo"></p>
					</h1>
					</p>
			<div class="columns small-10 large-12" id="contenedor_eliminados_mo" style="font-size:9px;">	</div>
			<br>
			<input type="hidden" name="mat[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
				
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_insumos_mo'), lang('registrar')); ?>
			</div>
			</form>

			<div id="msg-error-display-mo" style="display:none"> El item esta inactivo..!</div>
				
			</div>
		</div>
	</div>


<!-- fin agregar mano de obra -->

<!-- agregar herramientas -->

<div class="full reveal" id="maquinaria" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('material-item') ?>" id="form-mq">
    	<h3 class="center"> <?php echo lang('maquinaria') ?></h3>
		<div class="row">
			<div class="columns small-10 large-12">
				<div class="columns small-10 large-6">
					<p>ITEM: <span id="nombre_item_mq"></span> </p>
					<p>UNIDAD DE MEDIDA:  <span id="unidad_item_mq"></span></p>
					<input type="hidden" name="mat[id_item]" value="" id="id_item_box_mq">
				</div>
					
				<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
					<p align="center"><?php echo lang('precio.item'); ?>  </p>
					<p  align="center" id="monto_total_precio_sp_mq" style=" font-size: 14px; font-weight: bold;"></p>
				</div>
			 
		    </div>	
			<div class="columns small-10 large-6">  
				<label>	<?php echo lang('maquinaria') ?> <br>
					<select class="maquinarias form-control reset" style="width:100%"  name="item[material]" id="item_material_mq"></select>
				</label>
			    <span id="msg-material_mq" style="display:none">Debe seleccionar un insumo</span>
			</div>
			<div class="columns small-10 large-2">									
				<label><?php echo lang('cantidad') ?>
					<input type="text" name="mat[cantidad]"   id="cantidad_mq"  class="reset casilla" style="height: 30px; border-radius: 5px; width: 150px" onkeypress="return validarNum(event, this, true)">
					<span id="msg-cant-mq" style="display:none">Debe ingresar cantidad</span>
				</label>
				
			</div>
								<!-- campos ocultos referentes al item  -->

								<input type="hidden" name="mat[precio]" value="" id="precio_box_mq">
								<input type="hidden" name="mat[unidad]" value="" id="unidad_box_mq">
								<input type="hidden" name="mat[id_unidad]" value="" id="id_unidad_box_mq">
								<input type="hidden" name="mat[id_insumo]" value="" id="id_insumo_box_mq">
								<input type="hidden" name="mat[insumo]" value="" id="insumo_box_mq">
								<input type="hidden" name="mat[canti]" value="" id="cantidad_box_mq">
								<input type="hidden" name="material[item_precio]"  id="monto_total_precio_mq" value="">								
								<input type="hidden" name="tpm"  value="3">	

		<div class="columns small-10 large-12" style="border:solid 1px #ccc;">
	
			<table id="lista_items_mq" class="table stack dinamico">
				<thead>
				<tr><th colspan="10"><button type="button" class="button palette-Teal-400 bg button_agregar_item_mq" id="btn_agregar_mq"   > Agregar </button></th></tr>
				<tr style="background:#DDE6ED ">

						<th> <?php echo lang ('insumo');?> </th>
						<th><?php echo lang ('unidad');?></th>
						<th> <?php echo lang ('cantidad');?> </th>
						<th> <?php echo lang ('unitario');?> </th>
						<th> <?php echo lang ('parcial');?> </th>
						<th> <?php echo lang ('quitar');?> </th>
				</tr>
				</thead>
				<tbody>
					
				</tbody>
				<tfoot>
				
				</tfoot>
			</table>
			<p  style="background: #6f8197; color: black; padding-top: 5px">
					<h1 id="cont_total_mq" colspan="10"><?php echo lang('total') ?>	
					<input type="hidden" name="mat[total]" id="monto_total_mq"  value="0" > 
					<input type="hidden" name="mat[cant]" id="cant_insumos_mq"  value="0" > 
					<input type="hidden" name="mat[cant_eliminados]" id="cant_deleted_mq"  value="0" > 
					<p id="txt_monto_total_mq"></p>
					</h1>
					</p>
			<div class="columns small-10 large-12" id="contenedor_eliminados_mq" style="font-size:9px;">	</div>
			<br>
				<input type="hidden" name="mat[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
				
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_insumos_mq'), lang('registrar')); ?>
			</div>
			</form>
			<div id="msg-error-display-mq" style="display:none"> El item esta inactivo..!</div>
		</div>
		</div>
	


<!-- fin agregar herramientas -->




<!-- Modal recalcular item  -->

<div class="reveal" id="recalcular" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('recalcular-item') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('recalcular') ?></h3>
		<div class="row">		
		<fieldset>
			<legend> Recalcular Precios Unitarios por periodos de tiempo</legend>
			
			<div class="large-12 columns">				
					<label><?php echo lang('item.i'); ?>
						<input type="text" name="recalcular[nombre_item]" id='nombre_item_rc' readonly="readonly" style="font-size: 10px !important;">
						<input type="hidden" name="recalcular[id_item]" id='id_item_rc'>
				    </label>			
			</div>
			<div class="large-12 columns">	
					<label>
						<?php echo lang('fecha.impresion') ?>
						<input type="date" name="recalcular[fecha]" required="required" >				
					</label>				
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

<!-- Fin recalcular item -->



<!-- Modal recalcular desgloses  -->

<div class="reveal" id="recalcular_desglose" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('recalcular-item-desgloses') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('recalcular.desgloses') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend> Recalcular Hoja de Desglose segun tipo de insumo </legend>
			
			<div class="large-12 columns">				
					<label><?php echo lang('item.i'); ?>
						<input type="text" name="recalcular_d[nombre_item]" id='nombre_item_rcd' readonly="readonly" style="font-size: 10px !important;">
						<input type="hidden" name="recalcular_d[id_item]" id='id_item_rcd'>
				    </label>			
			</div>

			<div class="large-12 columns">
				<label><?php echo lang('insumo.tipo.d'); ?></label>
					<select name="recalcular_d[tipo]" id="tipo_material_d" required="required">
						<option value="">Seleccionar</option>
						<option value="1">Material</option>
						<option value="2">Mano de Obra</option>
						<option value="3">Maquinaria y Herramientas</option>
					</select>
				
			</div>


			<div class="large-12 columns">
				<!--div class="large-6 columns" -->

					<label>
						<?php echo lang('fecha.impresion') ?>
						<input type="date" name="recalcular_d[fecha]" required="required" >
				
					</label>
				
			</div>
	</fieldset>

		
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="recalcular_d[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'reclacular_desglose', 'class'=>'button palette-Teal-400 bg'), lang('recalcular.desgloses')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin recalcular desgloses material  -->



<!-- galeria especificaciones tecnicas-->
	
	<!--div class="reveal" id="ver_especificacion" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>


	<form method="post" data-abide accept-charset="utf-8" enctype="multipart/form-data"  action="<?php echo site_url('cotizacion') ?>">
    	<h3 class="center titulo"> <?php echo lang('h.especificacion') ?></h3>
		<div class="row">
			
			<div class="large-12 columns" >
				<label>
					<?php echo lang('item') ?>					
				   <input type="text" required  name="item[item]"  id="ver_cotizacion_item" readonly="readonly" class="insumo"> 
				   <input type="hidden" required  name="item[id_item]"  id="ver_id_cotizacion_insumo" > 

				    <input type="hidden" required  name="cotizacion[id_log_insumo]"  id="ver_id_cotizacion_log_insumo"> 
				</label>
			</div> 

			

			<div class="large-12 columns" id="contenedor_cotizaciones_historial" style="padding:15px">

				
			</div>


			


		</div>
	</form>
	
</div-->
<!-- fin galeria -->

<?php $this->load->view('seccion/pie'); ?>
<!-- crear datatable -->
<script>
	
(function($){
   jQuery(document).ready(function(){


	/* nuevo*/


	var table = $('#listado_item').DataTable({
		
        lengthMenu: [[10, 20, 50, 100, 1000, -1], [10, 20, 50, 100, 1000, "All"]],
        "lengthChange": true,
        //responsive: true,
        "processing": true,
        "serverSide": true,
        "paging": true,
        //colReorder: true,
        "searching": true,
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "sInfoEmpty": "",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix": "",
            "sSearch": 'Buscar:',
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            },
            "buttons": {
                "copy": "Copiar",
                "colvis": "Visibilidad"
            }
        },
        //datos
        "ajax": {
			"url": "<?php echo site_url('servicio/listar_item');?>",  
           
            //sirve para enviar variables en la peticion http
            "data": function (d) {
               
                d.search_custom = d.search.value;
				d.filter_grupo = $('#select_grupos').val();
				d.filter_subgrupo = $('#select_subgrupos').val();
				d.formato = 'PCA'; 
				
            }
        },
      
        "columns": [
            {
                sortable: false,
                "render": function (data, type, row, meta) {
                    var value = meta.row + meta.settings._iDisplayStart + 1; //contador de numeros.
                    return value.toString();
                }
            },
    		{ "data": "grupo" },
            { "data": "subgrupo" },
            { "data": "nombre_item" },
			{ "data": "precio_calculado.toString()" },
            { "data": "medida" },
            { "data": "estado" },
          
           
            {
                sortable: false,
                "render": function (data, type, row, meta) {
                  
					var button = '';
					console.log(row.estado);
					if(row.estado=='INHABILITADO'){
						button += '<span >';
						button += '<button data-open="edititem" class="button palette-Green-400 bg tooltipster-swinging edititem"  title="<?php echo lang('editar') ?>" content="'+row.id_item+'">';
						button +='<i class="fontello-edit"></i>';
						button += '</button>';
						button += '</span>';
		var opt= button;


					}
					else{

					
        button += '<span >';
        button += '<button data-open="edititem" class="button palette-Green-400 bg tooltipster-swinging edititem"  title="<?php echo lang('editar') ?>" content="'+row.id_item+'">';
        button +='<i class="fontello-edit"></i>';
        button += '</button>';
		button += '</span>';
			
         var button1 = '';
        button1 += '<span >';
        button1 += '<button data-open="mat-item" class="button palette-Teal-300 bg tooltipster-swinging mat-item" title="<?php echo lang('material') ?>" content="'+row.id_item+'">';
        button1 +='<i class="fontello-briefcase"></i>';
        button1 += '</button>';
        button1 += '</span>';


         var button2 = '';
        button2 += '<span >';
        button2 += '<button data-open="mano-obra" class="button palette-Teal-500 bg tooltipster-swinging mano-obra" title="<?php echo lang('mano.obra') ?>" content="'+row.id_item+'">';
        button2 +='<i class="fontello-users"></i>';
        button2 += '</button>';
        button2 += '</span>';
		
		var button3='';
        button3 += '<span>';
        button3 += '<button data-open="maquinaria" class="button palette-Teal-800 bg tooltipster-swinging maquinaria"  title="<?php echo lang('maquinaria') ?>" content="'+row.id_item +'">';
        button3 +='<i class="fontello-wrench"></i>';
        button3 += '</button>';
        button3 += '</span>';
	
		var button4='';
		button4 += '<span>';
        button4 += '<button data-open="archivos" class="button palette-Teal-400 bg tooltipster-swinging archivos" title="<?php echo lang('archivos') ?>" content="'+row.id_item +'">';
        button4 +='<i class="fontello-doc-1"></i>';
        button4 += '</button>';
        button4 += '</span>';
		
		var button5='';
		button5 += '<span>';
		button5+='<form action="<?php echo site_url('Items/analisis_precio')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button5 += '<input type="hidden" name="item_id_item" value="'+row.id_item+'">';
		button5+=' <button type="submit" class="button palette-Teal-600 bg tooltipster-swinging analisis"   target="_blank" title="<?php echo lang('analisis') ?>" content="'+row.id_item +'">';
        button5 +='<i class="fontello-calculator"></i>';
		button5 += '</button>';
		button5 += '</form>';
        button5 += '</span>';
				
		var button6='';
		button6 += '<span>';
        button6 += '<button data-open="recalcular" class="button palette-Teal-800 bg tooltipster-swinging recalcular" title="<?php echo lang('recalcular') ?>"   target="blank"  content="'+row.id_item +'">';
        button6 +='<i class="icon-loading"></i>';
        button6 += '</button>';
        button6 += '</span>';
		
		var button7='';
		button7 += '<span>';
		button7+='<form action="<?php echo site_url('Items/desglose_materiales')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button7 += '<input type="hidden" name="item_id_item" value="'+row.id_item+'">';
		button7+=' <button type="submit" class="button palette-Teal-400 bg tooltipster-swinging analisis"   target="blank" title="<?php echo lang('desglose.mat') ?>"  content="'+row.id_item +'">';
        button7 +='<i class="fontello-shop"></i>';
		button7 += '</button>';
		button7 += '</form>';
        button7 += '</span>';
		
		var button8='';
		button8 += '<span>';
		button8+='<form action="<?php echo site_url('Items/desglose_mano_obra')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button8 += '<input type="hidden" name="item_id_item" value="'+row.id_item+'">';
		button8+='  <button type="submit" class="button palette-Teal-600 bg tooltipster-swinging analisis"   target="_blank" title="<?php echo lang('desglose.mano.obra') ?>"  content="'+row.id_item +'">';
        button8 +='<i class="fontello-users-outline"></i>';
		button8 += '</button>';
		button8 += '</form>';
        button8 += '</span>';
		
		var button9='';
		button9 += '<span>';
		button9+='<form action="<?php echo site_url('Items/desglose_herramientas')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button9 += '<input type="hidden" name="item_id_item" value="'+row.id_item+'">';
		button9+='<button type="submit" class="button palette-Teal-800 bg tooltipster-swinging analisis"   target="_blank" title="<?php echo lang('desglose.herramientas') ?>" content="'+row.id_item +'">';
        button9 +='<i class="fontello-wrench-outline"></i>';
		button9 += '</button>';
		button9 += '</form>';
        button9 += '</span>';
		
		var button10='';
		button10 += '<span>';
        button10 += '<button data-open="recalcular_desglose" class="button palette-Red-800 bg tooltipster-swinging recalcular_desglose" title="<?php echo lang('recalcular.desgloses')?>"   target="blank"  content="'+row.id_item +'">';
        button10 +='<i class="fontello-loop"></i>';
        button10 += '</button>';
		button10 += '</span>';
		
		
	
		var opt= button +  button1 +  button2+  button3+  button4 +  button5 +  button6+  button7+  button8+  button9+  button10;
	}
return opt;
      
                }
            }
        ],
		dom: 'Blfrtip',
        buttons: ['pageLength', {
            extend: 'excelHtml5',
            titleAttr: 'Exportar el resporte a EXEL',
            autoFilter: true,
            title: 'Reporte de Boleta de Infracción',
            text: 'EXPORTAR EXEL',
            //message: "Any message for header inside the file. I am not able to put message in next row in excel file but you can use \n",
            customize: function (xlsx) {
            }
        },
          
        ]
    });
	/**fin nuevo */

   


   
  
    
     $('#select_grupos').on('change', function () {
                    table.columns(1).search( this.value ).draw();
                } );
                $('#select_subgrupos').on('change', function () {
                    table.columns(2).search( this.value ).draw();
                } );

						   




	});



        
})(jQuery); 

/**** */
/**buscar por grupo */

								
</script>
<!-- fin datatable -->
<script type="text/javascript" charset="utf-8">



/* limpiar campos */
$(document).on('click','.limpiar_campos',function() {
	$('.casilla').val("");
});
/**/

// adjuntar archivos
$(document).on('click','.archivos',function() {

		var id_item = $(this).attr('content');
			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {
				if(item !=null ){
				$('#msg_archivos').hide();
				$('#form_archivos').show();
				$("#id_item_archivo").val(item.id_item);
				$("#item_archivo").val(item.item); 
				$("#item_especificacion_ant_txt").val(item.especificacion); 
				$("#item_ficha_ant_txt").val(item.ficha); 
				$("#item_especificacion_ant_enl").attr('href', item.especificacion); 
				$("#item_ficha_ant_enl").attr('href', item.ficha); 
				if(item.especificacion==null){  $("#item_especificacion_ant_enl").html("<br>No se cargó la especificación técnica"); }
				else{$("#item_especificacion_ant_enl").html("<br>Ver Archivo existente");}

				if(item.ficha==null){  $("#item_ficha_ant_enl").html("<br>No se cargó la ficha técnica"); }
				else{$("#item_ficha_ant_enl").html("<br>Ver Archivo existente");}

			}else{
				$('#msg_archivos').show();
				$('#form_archivos').hide();
			}
			});

});

// recalcular_form

$(document).on('click', '.recalcular',function() {

	var id_item = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_rc").val(item.id_item);
				$("#nombre_item_rc").val(item.item);
			});

});

// recalcular_form_desgloses

$(document).on('click', '.recalcular_desglose', function() {

var id_item = $(this).attr('content');

		$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
		.done(function(item) {
			$("#id_item_rcd").val(item.id_item);
			$("#nombre_item_rcd").val(item.item);
		});

});
		// fin adjuntar archivos
	$(document).on('click', '.edititem',function() {

		var id_item = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_edit").val(item.id_item);
				$("#item_grupo_edit").val(item.grupo);
				$("#item_edit").val(item.item);
				$('#item_estado_edit').val(item.estado);	
			    $("#item_especificacion_edit_span").attr('href', item.especificacion); 
				$("#item_ficha_edit_span").attr('href', item.ficha); 
				$("#unidad_medida_ant").val(item.nombre_unidad_medida);
				$("#id_unidad_medida_ant").val(item.id_unidad_medida);
				$('#grupo_ant').val(item.grupo);
				$('#subgrupo_ant').val(item.subgrupo);	


				var $option = $("<option selected></option>").val(item.id_unidad_medida).text(item.nombre_unidad_medida);

				$('#select_unidad').append($option).trigger('change');

				//$('#select_unidad option:selected').val(item.id_unidad_medida);
				//$("#select_unidad").val(item.id_unidad_medida).trigger('change.select2');


				//$('#select_unidad').add()

			
					if(	$("#item_grupo_edit").val()!=null)
					{
					  $.getJSON("<?php echo site_url('Servicio/getSubgrupos');?>", { id_grupo: $("#item_grupo_edit").val()})
	              .done(function(data)
	               {
	                     var select = document.getElementById("item_subgrupo_edit");
	                         select.options.length = 0;

	                    /* var miOption=document.createElement("option");
	                         miOption.text = "SELECCIONAR";
	                         miOption.value = null;
	                         item_subgrupo_edit.appendChild(miOption); */
							$("#item_subgrupo_edit").append('<option value="">SELECCIONAR</option>');                          
	                           for(var i=0; i<  Object.keys(data).length;  i++)
	                              {
	                               // Añadimos las propiedades value y label
	                               
	                                 miOption=$("#item_subgrupo_edit").append('<option value='+data[i].id_subgrupo+' >'+data[i].descripcion+'</option>');
	                               /*  miOption.text = data[i].descripcion;  
	                                 miOption.setAttribute("value",data[i].id_subgrupo); 
	                                 item_subgrupo_edit.appendChild(miOption);*/

						        	if($("#item_subgrupo_edit").val(item.subgrupo)===data[i].id_subgrupo){
										miOption.setAttribute("selected",true);
										//$("#item_subgrupo_edit").append('<option value='+data[i].id_subgrupo+' selected=true>'+data[i].descripcion+'</option>');   
						            	}
	                               }
	                 });
	             
				}

				$("#item_subgrupo_edit").val(item.subgrupo); 
				
			});
	});

	



/* combos dinamicos*/


$(document).ready(function(){  

$(document).on('change' ,'#item_grupo',function() {
     var valueSelected = $("#item_grupo :selected").val(); 
      if(valueSelected!=""){

          $.getJSON("<?php echo site_url('Servicio/getSubgrupos');?>", { id_grupo: valueSelected })
              .done(function(data)
               {
                     var select = document.getElementById("item_subgrupo");
                         select.options.length = 0;

                            //item_subgrupo.appendChild(miOption);//ya no genera el  combo 
						$("#item_subgrupo").append('<option>SELECCIONAR</option>');                       
                           for(var i=0; i<  Object.keys(data).length;  i++)
                              {
								$("#item_subgrupo").append('<option value='+data[i].id_subgrupo+'>'+data[i].descripcion+'</option>');
                               }
                 });
        }
        else{
        	$("#item_subgrupo_edit").val(null);
           		$("#item_subgrupo_edit").append('<option>SELECCIONAR</option>');  
        }
         
                                  
   });
        
});


/*fin combo dinamico*/
//restaurar formato form 
// para material
$('#item_material_mat').on('click' ,function() {
	$('#msg-material_mat').css('display','none');

});
$('#cantidad_mat').on('click' ,function() {
	$('#msg-cant-mat').css('display','none');
	$('#cantidad_mat').css('border','1px solid gray');

});

// para mano de obra
$('#item_material_mo').on('click' ,function() {
	$('#msg-material_mo').css('display','none');
	
	
});
$(document).on('click','#cantidad_mo' ,function() {
	$('#msg-cant-mo').css('display','none');
	$('#cantidad_mo').css('border','1px solid gray');

});
// para maquinaria 
$(document).on('click' ,'#item_material_mq',function() {
	$('#msg-material_mq').css('display','none');

});
$(document).on('click','#cantidad_mq' ,function() {
	$('#msg-cant-mq').css('display','none');
	$('#cantidad_mq').css('border','1px solid gray');

});



$(document).on('click','#editar' ,function() {
	var elem=$("#item_subgrupo_edit :selected").val();
	var elemtxt=$("#item_subgrupo_edit :selected").text(); 
	var elem2=$("#item_grupo_edit :selected").val();
				if((elem2==null)||(elem2==""))
				{
					$('#error_select_grupo').show();
					return false;
				}
			else{ $('#error_select_grupo').hide();	}

				if((elemtxt=="SELECCIONAR")||(elem=="")||(elem==null)){
					$('#error_select').show();
					return false;
				}
				else{	$('#error_select').hide();	}
});

	$(document).on('click',"#item_subgrupo_edit" ,function() {	$('#error_select').show(); });
	$(document).on('click',"#item_grupo_edit" ,function() {	 $('#error_select_grupo').hide();	 });

/* combos dinamicos edit*/



$(document).on('change',"#item_grupo_edit" ,function() {
 

     var valueSelected = $("#item_grupo_edit :selected").val(); 
      if((valueSelected!="")||(valueSelected==null)){

          $.getJSON("<?php echo site_url('Servicio/getSubgrupos');?>", { id_grupo: valueSelected })
              .done(function(data)
               {
                     var select = document.getElementById("item_subgrupo_edit");
                         select.options.length = 0;

                     $("#item_subgrupo_edit").append('<option>SELECCIONAR</option>');                       
                           for(var i=0; i<  Object.keys(data).length;  i++)
                              {
								$("#item_subgrupo_edit").append('<option value='+data[i].id_subgrupo+'>'+data[i].descripcion+'</option>');
                               }
                 });
        	}
           else{   
           		$("#item_subgrupo_edit :selected").text("SELECCIONAR");
           		
          }
                                  
   });




/*fin combo dinamico*/

</script>
<script>
	//jQuery (function ($) {
$(document).on('click','.mat-item',function() {
//Destroy the old Datatable
$('#lista_items_mat').DataTable().clear().destroy();
$('#lista_items_mat').dataTable( { "bFilter": false, "bInfo": false } );
//Create new Datatable
$('#lista_items_mat').DataTable();

		var id_item = $(this).attr('content');
		$('#id_item_box_mat').val(id_item);
		var tipo="1";
		
		var i= $("#contenedor_material_mat > div").length ; 
		var cont= $("#contenedor_eliminados_mat > div").length ; 
		var subtotal_parcial=0;

		$('.fila').each(function() 
			{
				$('.fila').remove();
			});
			
				$('.fila_del').each(function() {
					$('.fila_del').remove(); 							
				});
				/***/
				$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
			.done(function(item) {
				if(item.estado=='DC'){
					$('#btn_agregar_mat').attr("disabled", true);
					$('#guardar_insumos_mat').attr("disabled", true);
				
				   }
				   else{
				   	$('#btn_agregar_mat').attr("disabled", false);
				   	$('#guardar_insumos_mat').attr("disabled", false);
				   }

			document.getElementById("nombre_item_mat").innerHTML=item.item;
			document.getElementById("unidad_item_mat").innerHTML=item.nombre_unidad_medida;

			});
			//consultamos si hay materiales asignados 
			var table_mat =$('#lista_items_mat').DataTable({
					'info': false,
            "serverSide": false,
			"sDom": 'lBfrtip',
			"bPaginate":false,
        	"bProcessing": true,
        	"lengthChange": true,
			"destroy":true,
            "searching": false,
			"sPaginationType":"full_numbers",
			//"iDisplayLength": 10,
			 responsive: true,

				});
			$.getJSON("<?php echo site_url('servicio/getItem_insumos');?>", { id: id_item , tipo:tipo})
			.done(function(insumos) {
				
				var objetoJson=insumos;
					var cantidadMateriales = Object.keys(objetoJson).length; 
					var id_item=$('#id_item_box_mat').val();
					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadMateriales; i++){  //alert("entra al for ");
							var cant=insumos[i].cantidad; 
               				var id_insumo=insumos[i].id_insumo; 
               				var insumo=insumos[i].descripcion;
               				var precio=insumos[i].precio; 
						    var unidad_medida=insumos[i].medida;
							var id_unidad_medida=insumos[i].id_unidad_medida; 
							var parcial= parseFloat(precio)* parseFloat(cant);
							 parcial=parcial.toFixed(2); //alert("<-----"+parcial+"----->");
							
								//empezamos a crear las filas
		//var iditem=id_item;
		var tp="mat";
		var tbody = $('#lista_items_mat tbody');
		var rowCount = $('#lista_items_mat tr').length; //alert(rowCount);
		var fila_nueva = $('<tr id="fila-'+tp+'-'+id_insumo+'" class="fila"></tr>');
				
				    table_mat.row.add([
                    '<div id="ins-'+id_insumo+'"><textarea readonly="readonly" name="insumo[]" width="100%" id="insumo-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_insumo[]"  id="id_insumo-'+tp+'-'+id_insumo+'" class="insumo_mat" /></div>',	
                    '<div><textarea readonly="readonly" name="unidad[]" class="unidad_mat" width="100%" id="unidad-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_unidad[]"  id="id_unidad-'+tp+'-'+id_insumo+'" /></div>', 							
					'<div><textarea  name="canti[]" class="cantidad_mat" width="100%" id="cantidad-'+tp+'-'+id_insumo+'" onkeyup= "recalcular_precio_mat('+id_insumo+')"></textarea><input type="hidden" name="c[]"  id="c-'+tp+'-'+id_insumo+'" value="'+cant+'" /></div>',  
					'<div><textarea readonly="readonly" name="precio[]" class="precio_mat" width="100%" id="precio-'+tp+'-'+id_insumo+'"></textarea></div>',
					'<div><textarea readonly="readonly" name="parcial[]" class="parcial_mat" width="100%" id="parcial-'+tp+'-'+id_insumo+'"></textarea></div>', 
					'<div><button type="button" class="button palette-Red-800 bg  button_eliminar_item_mat store_mat" id="button_eliminar_item-'+tp+'-'+id_insumo+'" > <i class="fontello-trash"></i> </button></div> '				
					   ]).draw(false);		

				
					$('#insumo-'+tp+'-'+id_insumo+'').text(insumo)	;
					//$('#ins-'+id_insumo+'').text(insumo)	;	
					$('#id_insumo-'+tp+'-'+id_insumo+'').val(id_insumo)	;	
					$('#unidad-'+tp+'-'+id_insumo+'').text(unidad_medida)	;	
					$('#id_unidad-'+tp+'-'+id_insumo+'').val(id_unidad_medida)	;
					$('#precio-'+tp+'-'+id_insumo+'').text(precio)	;	
					$('#cantidad-'+tp+'-'+id_insumo+'').text(cant)	;	
					$('#c-'+tp+'-'+id_insumo+'').val(cant)	;	
					$('#parcial-'+tp+'-'+id_insumo+'').val(parcial)	;	
					rowCount = $('#lista_items_mat tbody tr').length;// alert(rowCount);
					$('#cant_items').val(rowCount);					
                 	$('#cant_insumos').val(i);                 			
                 			
					}

				subtotal_mat();
				

			});
			
	});

// en caso de cambiar la cantidad en la grilla, recalcular el subtotal
					
function recalcular_precio_mat(id_insumo){
	var c=$('#c-mat-'+id_insumo+'').val(); 
	var cant=$('#cantidad-mat-'+id_insumo+'').val(); 
	if(cant>0){
		var precio=$('#precio-mat-'+id_insumo+'').val();
		var subt=cant*precio;
		$('#parcial-mat-'+id_insumo+'').val(subt); 
		//console.log(subt);
		$('#c-mat-'+id_insumo+'').val(cant)
			$('#cantidad-mat-'+id_insumo+'').css('border', 'solid #cccccc 1px');
	
	subtotal_mat();
	}else{
		// var c=$('#c-mat-'+id_insumo+'').val(); 
		// var precio=$('#precio-mat-'+id_insumo+'').val();
		// var subt=c*precio;
		// $('#parcial-mat-'+id_insumo+'').val(subt); 
		$('#cantidad-mat-'+id_insumo+'').css('border', 'solid red 1px');
		// subtotal_mat();
		// alert('ingrese cantidad');
		return false;
	}
}
</script>
<script>
 
		$(document).ready(function(){  
			$(document).on('click','#btn_agregar_mat' ,function() { 
			var cc=	 validar_campos_mat(); 

			if(cc==1){
				return false;
			}
			else{	var ins=$('#item_material_mat :selected').val(); 
				
			
					 $.getJSON("<?php echo site_url('Servicio/getInsumo_mat');?>", { id_ins: ins}) 
               			.done(function(datos) {
							   // crear grilla
							 
							 
               				var cant=$('#cantidad_mat').val();
               				var id_insumo=datos[0].id_insumo; 
               				var insumo=datos[0].descripcion;
               				var precio=datos[0].precio; 
							var unidad_medida=datos[0].nombre_unidad_medida;
							var id_unidad_medida=datos[0].unidad_medida; 
							
							   $('#id_insumo_box_mat').val(id_insumo);
							   $('#insumo_box_mat').val(insumo);
							   $('#precio_box_mat').val(precio);
							   $('#unidad_box_mat').val(unidad_medida);
							   $('#id_unidad_box_mat').val(id_unidad_medida);
							   $('#cantidad_box_mat').val(cant);
							

               				var i= $("#contenedor_material_mat > div").length; 
					
								 regillas();													  
               				    subtotal_mat();
                  });
              
				}

				});
			
		});

	</script>

<script>
	// llenado datos basico form mano de obra
$(document).on('click','.mano-obra', function() {

$('#lista_items_mo').DataTable().clear().destroy();
$('#lista_items_mo').dataTable( { "bFilter": false, "bInfo": false } );
//Create new Datatable
$('#lista_items_mo').DataTable();

	var id_item = $(this).attr('content');
		$('#id_item_box_mo').val(id_item); 
		var tipo="2";
		var i= $("#contenedor_material_mo > div").length ; 
		var cont= $("#contenedor_eliminados_mo > div").length ; 
		var subtotal_parcial=0;

		$('.fila').each(function() 
			{
				$('.fila').remove();
			});
			
				$('.fila_del').each(function() {
					$('.fila_del').remove(); 							
				});
				/***/
				$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
			.done(function(item) {
				if(item.estado=='DC'){
					$('#btn_agregar_mo').attr("disabled", true);
					$('#guardar_insumos_mo').attr("disabled", true);
				
				   }
				   else{
				   	$('#btn_agregar_mo').attr("disabled", false);
				   	$('#guardar_insumos_mo').attr("disabled", false);
				   }
			document.getElementById("nombre_item_mo").innerHTML=item.item;
			document.getElementById("unidad_item_mo").innerHTML=item.nombre_unidad_medida;

			});
			//consultamos si hay materiales asignados 
			var table_mo =$('#lista_items_mo').DataTable({
					'info': false,
            "serverSide": false,
			"sDom": 'lBfrtip',
			"bPaginate":false,
        	"bProcessing": true,
        	"lengthChange": true,
			"destroy":true,
            "searching": false,
			"sPaginationType":"full_numbers",
			//"iDisplayLength": 10,
			 responsive: true,

				});
			$.getJSON("<?php echo site_url('servicio/getItem_insumos');?>", { id: id_item , tipo:tipo})
			.done(function(insumos) {
				var objetoJson=insumos;
					var cantidadMateriales = Object.keys(objetoJson).length; 
					var id_item=$('#id_item_box_mo').val();
					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadMateriales; i++){ 
							var cant=insumos[i].cantidad; 
               				var id_insumo=insumos[i].id_insumo; 
               				var insumo=insumos[i].descripcion;
               				var precio=insumos[i].precio; 
						    var unidad_medida=insumos[i].medida;
							var id_unidad_medida=insumos[i].id_unidad_medida; 
							var parcial= parseFloat(precio)* parseFloat(cant);
							 parcial=parcial.toFixed(2); 
							var tp="mo";
				
		var tbody = $('#lista_items_mo tbody');
		var rowCount = $('#lista_items_mo tr').length; //alert(rowCount);
		var fila_nueva = $('<tr id="fila-'+tp+'-'+id_insumo+'" class="fila"></tr>');


		    table_mo.row.add([
                    '<div id="ins-'+id_insumo+'"><textarea readonly="readonly" name="insumo[]" width="100%" id="insumo-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_insumo[]"  id="id_insumo-'+tp+'-'+id_insumo+'" class="insumo_mo" /></div>',	
                    '<div><textarea readonly="readonly" name="unidad[]" class="unidad_mo" width="100%" id="unidad-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_unidad[]"  id="id_unidad-'+tp+'-'+id_insumo+'" /></div>', 							
					'<div><textarea  name="canti[]" class="cantidad_mo" width="100%" id="cantidad-'+tp+'-'+id_insumo+'" onkeyup="recalcular_precio_mo('+id_insumo+')"></textarea><input type="hidden" name="c[]"  id="c-'+tp+'-'+id_insumo+'" value="'+cant+'" /></div>', 
					'<div><textarea readonly="readonly" name="precio[]" class="precio_mo" width="100%" id="precio-'+tp+'-'+id_insumo+'"></textarea></div>',
					'<div><textarea readonly="readonly" name="parcial[]" class="parcial_mo" width="100%" id="parcial-'+tp+'-'+id_insumo+'"></textarea></div>', 
					'<div><button type="button" class="button palette-Red-800 bg button_eliminar_item_mo store_mo" id="button_eliminar_item-'+tp+'-'+id_insumo+'" > <i class="fontello-trash"></i> </button></div> '				
					   ]).draw(false);	

					$('#insumo-'+tp+'-'+id_insumo+'').text(insumo)	;	
					$('#id_insumo-'+tp+'-'+id_insumo+'').val(id_insumo)	;	
					$('#unidad-'+tp+'-'+id_insumo+'').text(unidad_medida)	;	
					$('#id_unidad-'+tp+'-'+id_insumo+'').val(id_unidad_medida)	;
					$('#precio-'+tp+'-'+id_insumo+'').text(precio)	;	
					$('#cantidad-'+tp+'-'+id_insumo+'').text(cant)	;	
					$('#c-'+tp+'-'+id_insumo+'').val(cant)	;	
					$('#parcial-'+tp+'-'+id_insumo+'').val(parcial)	;	
				    rowCount = $('#lista_items_mo tbody tr').length;// alert(rowCount);
					$('#cant_items_mo').val(rowCount);					
                 	$('#cant_insumos_mo').val(i);                 			
                 			
					}

					subtotal_mo();

			});
	});
	//fin llenado basico form mano de obra	

// en caso de cambiar la cantidad en la grilla, recalcular el subtotal
					
function recalcular_precio_mo(id_insumo){
	var c=$('#c-mo-'+id_insumo+'').val(); 
	var cant=$('#cantidad-mo-'+id_insumo+'').val(); 
	if(cant>0){
		var precio=$('#precio-mo-'+id_insumo+'').val();
		var subt=cant*precio;
		$('#parcial-mo-'+id_insumo+'').val(subt); 
		//console.log(subt);
		$('#c-mo-'+id_insumo+'').val(cant)
			$('#cantidad-mo-'+id_insumo+'').css('border', 'solid #cccccc 1px');
	
	subtotal_mo();
	}else{
		// var c=$('#c-mo-'+id_insumo+'').val(); 
		// var precio=$('#precio-mo-'+id_insumo+'').val();
		// var subt=c*precio;
		// $('#parcial-mo-'+id_insumo+'').val(subt); 
		$('#cantidad-mo-'+id_insumo+'').css('border', 'solid red 1px');
		// subtotal_mo();
		// alert('ingrese cantidad');
		return false;
	}
}
</script>
<script>
	// script para crear grillas mano de obra

	$(document).ready(function(){  
			$(document).on('click','#btn_agregar_mo' ,function() { 
				var cc_mo=	validar_campos_mo(); 

			if(cc_mo==1){
				return false;
			}
			else{
				var ins=$('#item_material_mo :selected').val(); 
				 $.getJSON("<?php echo site_url('Servicio/getInsumo_mat');?>", { id_ins: ins}) 
               			.done(function(datos) {
							   // crear grilla
							if(datos){
               				var cant=$('#cantidad_mo').val(); 
               				var id_insumo=datos[0].id_insumo; 
               				var insumo=datos[0].descripcion;
               				var precio=datos[0].precio; 
							var unidad_medida=datos[0].nombre_unidad_medida;
							var id_unidad_medida=datos[0].unidad_medida; 
							}
							else{
							 id_insumo="";
							 insumo="";
               				 precio=""; 
							 unidad_medida="";
							 id_unidad_medida=""; 
							}
						   // asignamos los valores a los input hidde
							   $('#id_insumo_box_mo').val(id_insumo);
							   $('#insumo_box_mo').val(insumo);
							   $('#precio_box_mo').val(precio);
							   $('#unidad_box_mo').val(unidad_medida);
							   $('#id_unidad_box_mo').val(id_unidad_medida);
							   $('#cantidad_box_mo').val(cant);				
							
               				var i= $("#contenedor_material_mo > div").length; 
							
								//aqui agregamos el material al presionar el boton agregar 
								regillas_mano_obra();							  
               					subtotal_mo();
                  });   
				}
			});
		});


	// fin mano de obra
	
	// agregar maquinario, equipo herramientas
	
	
$(document).on('click','.maquinaria',function() {

	$('#lista_items_mq').DataTable().clear().destroy();
	$('#lista_items_mq').dataTable( { "bFilter": false, "bInfo": false } );
	//Create new Datatable
	$('#lista_items_mq').DataTable();

	//	$('#cont_total_mq').hide();
		var subtotal_parcial_mq=0;
		var id_item = $(this).attr('content');
		$('#id_item_box_mq').val(id_item);
		var tipo="3";
		var i= $("#contenedor_mq > div").length ; 
		var cont= $("#contenedor_eliminados_mq > div").length ; 
		$('.fila').each(function() 
			{
				$('.fila').remove();
			});
			
				$('.fila_del').each(function() {
					$('.fila_del').remove(); 							
				});
		
				/***/
				$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
			.done(function(item) {
					if(item.estado=='DC'){
					$('#btn_agregar_mq').attr("disabled", true);
					$('#guardar_insumos_mq').attr("disabled", true);
				
				   }
				   else{
				   	$('#btn_agregar_mq').attr("disabled", false);
				   	$('#guardar_insumos_mq').attr("disabled", false);
				   }
			
				document.getElementById("nombre_item_mq").innerHTML=item.item;
				document.getElementById("unidad_item_mq").innerHTML=item.nombre_unidad_medida;
				
			});
			//consultamos si hay materiales asignados 
			var table_mq =$('#lista_items_mq').DataTable({
					'info': false,
            "serverSide": false,
			"sDom": 'lBfrtip',
			"bPaginate":false,
        	"bProcessing": true,
        	"lengthChange": true,
			"destroy":true,
            "searching": false,
			"sPaginationType":"full_numbers",
			//"iDisplayLength": 10,
			 responsive: true,

				});
			$.getJSON("<?php echo site_url('servicio/getItem_insumos');?>", { id: id_item , tipo:tipo})
			.done(function(insumos) {
				var objetoJson=insumos;
					var cantidadMateriales = Object.keys(objetoJson).length; 
					var id_item=$('#id_item_box_mq').val();
					
					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadMateriales; i++){ 
							var cant=insumos[i].cantidad; 
               				var id_insumo=insumos[i].id_insumo; 
               				var insumo=insumos[i].descripcion;
               				var precio=insumos[i].precio; 
						    var unidad_medida=insumos[i].medida;
							var id_unidad_medida=insumos[i].id_unidad_medida; 
							var parcial= parseFloat(precio)* parseFloat(cant);
							 parcial=parcial.toFixed(2); // alert("<-----"+parcial+"----->");
							
								//empezamos a crear las filas
		//var iditem=id_item;
		var tp="mq";
		var tbody = $('#lista_items_mq tbody');
		var rowCount = $('#lista_items_mq tr').length; //alert(rowCount);
		var fila_nueva = $('<tr id="fila-'+tp+'-'+id_insumo+'" class="fila"></tr>');

		   table_mq.row.add([
                    '<div id="ins-'+id_insumo+'"><textarea readonly="readonly" name="insumo[]" width="100%" id="insumo-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_insumo[]"  id="id_insumo-'+tp+'-'+id_insumo+'" class="insumo_mq" /></div>',	
                    '<div><textarea readonly="readonly" name="unidad[]" class="unidad_mq" width="100%" id="unidad-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_unidad[]"  id="id_unidad-'+tp+'-'+id_insumo+'" /></div>', 							
					'<div><textarea  name="canti[]" class="cantidad_mq" width="100%" id="cantidad-'+tp+'-'+id_insumo+'" onkeyup=" recalcular_precio_mq('+id_insumo+')"></textarea><input type="hidden" name="c[]"  id="c-'+tp+'-'+id_insumo+'" /></div>', 
					'<div><textarea readonly="readonly" name="precio[]" class="precio_mq" width="100%" id="precio-'+tp+'-'+id_insumo+'"></textarea></div>',
					'<div><textarea readonly="readonly" name="parcial[]" class="parcial_mq" width="100%" id="parcial-'+tp+'-'+id_insumo+'"></textarea></div>', 
					'<div><button type="button" class="button palette-Red-800 bg button_eliminar_item_mq store_mq" id="button_eliminar_item-'+tp+'-'+id_insumo+'" > <i class="fontello-trash"></i> </button></div> '				
					   ]).draw(false);	

					
					$('#insumo-'+tp+'-'+id_insumo+'').text(insumo)	;	
					$('#id_insumo-'+tp+'-'+id_insumo+'').val(id_insumo)	;	
					$('#unidad-'+tp+'-'+id_insumo+'').text(unidad_medida)	;	
					$('#id_unidad-'+tp+'-'+id_insumo+'').val(id_unidad_medida)	;
					$('#precio-'+tp+'-'+id_insumo+'').text(precio)	;	
					$('#cantidad-'+tp+'-'+id_insumo+'').text(cant)	;	
					$('#c-'+tp+'-'+id_insumo+'').val(cant)	;	
					$('#parcial-'+tp+'-'+id_insumo+'').val(parcial)	;	
				    rowCount = $('#lista_items_mq tbody tr').length;
				    $('#cant_items_mq').val(rowCount);					
                 	$('#cant_insumos_mq').val(i);                 			
                 			
					}

					subtotal_mq();

			});
	});
// en caso de cambiar la cantidad en la grilla, recalcular el subtotal
					
// function recalcular_precio_mq(id_insumo){
// 	var c=$('#c-mq-'+id_insumo+'').val(); 
// 	var cant=$('#cantidad-mq-'+id_insumo+'').val(); 
// 	if(cant>0){
// 		var precio=$('#precio-mq-'+id_insumo+'').val();
// 		var subt=cant*precio;
// 		$('#parcial-mq-'+id_insumo+'').val(subt); 
// 		console.log(subt);
// 		$('#c-mq-'+id_insumo+'').val(cant)
	
// 	subtotal_mq();
// 	}else{
// 		var c=$('#c-mq-'+id_insumo+'').val(); 
// 		var precio=$('#precio-mq-'+id_insumo+'').val();
// 		var subt=c*precio;
// 		$('#parcial-mq-'+id_insumo+'').val(subt); 
// 		$('#cantidad-mq-'+id_insumo+'').val(c)
// 		subtotal_mq();
// 	}
// }

				
function recalcular_precio_mq(id_insumo){
	var c=$('#c-mq-'+id_insumo+'').val(); 
	var cant=$('#cantidad-mq-'+id_insumo+'').val(); 
	if(cant>0){
		var precio=$('#precio-mq-'+id_insumo+'').val();
		var subt=cant*precio;
		$('#parcial-mq-'+id_insumo+'').val(subt); 
		//console.log(subt);
		$('#c-mq-'+id_insumo+'').val(cant)
			$('#cantidad-mq-'+id_insumo+'').css('border', 'solid #cccccc 1px');
	
	subtotal_mq();
	}else{
		// var c=$('#c-mo-'+id_insumo+'').val(); 
		// var precio=$('#precio-mo-'+id_insumo+'').val();
		// var subt=c*precio;
		// $('#parcial-mo-'+id_insumo+'').val(subt); 
		$('#cantidad-mq-'+id_insumo+'').css('border', 'solid red 1px');
		// subtotal_mo();
		// alert('ingrese cantidad');
		return false;
	}
}
</script>




<script>
	// script para crear grillas maquinaria

	$(document).ready(function(){  
			$(document).on('click' ,'#btn_agregar_mq',function() { 
				var cc_mq=	validar_campos_mq();// alert("--------"+cc_mq+"-------");

if(cc_mq==1){
	return false;
}
else{	
				var ins=$('#item_material_mq :selected').val();// alert("ffff"+ins)
				 $.getJSON("<?php echo site_url('Servicio/getInsumo_mat');?>", { id_ins: ins}) 
               			.done(function(datos) {
							   // crear grilla
							   //	 print_r(datos);
               				var cant=$('#cantidad_mq').val(); //alert(cant);
               				var id_insumo=datos[0].id_insumo; 
               				var insumo=datos[0].descripcion;
               				var precio=datos[0].precio; 
							var unidad_medida=datos[0].nombre_unidad_medida;
							var id_unidad_medida=datos[0].unidad_medida; 
						   // asignamos los valores a los input hidde
							   $('#id_insumo_box_mq').val(id_insumo);
							   $('#insumo_box_mq').val(insumo);
							   $('#precio_box_mq').val(precio);
							   $('#unidad_box_mq').val(unidad_medida);
							   $('#id_unidad_box_mq').val(id_unidad_medida);
							   $('#cantidad_box_mq').val(cant);
							

               				var i= $("#contenedor_material_mq > div").length; 
							   var r=0;
							regillas_maquinaria();
							subtotal_mq();
                  });   
				}
				});
		});


	// fin maquinaria


</script>

<script type="text/javascript">


      $('.material').select2({
        placeholder: '--- Seleccionar ---',
         allowClear: true ,
        ajax: {
          url: 'Search_insumos_mat',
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

 

</script>

<script type="text/javascript">


      $('.mano').select2({
        placeholder: '--- Seleccionar ---',
         allowClear: true ,
        ajax: {
          url: 'Search_insumos_mano',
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

 

</script>

<script type="text/javascript">
/*    placeholder: "Select a customer",
    initSelection: function(element, callback) {                   
    }
});
*/
      $('.maquinarias').select2({
        placeholder: '--- Seleccionar ---',
         allowClear: true ,
        ajax: {
          url: 'Search_insumos_maquinaria',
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

 

</script>



<script>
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



//validacion dse patrones
//



$(document).on('keydown', 'input[pattern]', function(e){
  var input = $(this);
  var oldVal = input.val();
  var regex = new RegExp(input.attr('pattern'), 'g');

  setTimeout(function(){
    var newVal = input.val();
    if(!regex.test(newVal)){
      input.val(oldVal); 
    }
  }, 0);
});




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
function recalcular_precio(id){
	var cant=$('#cantidad-'+id+'').val(); 
	var precio=$('#precio-'+id+'').val();
	var subt=cant*precio;
	$('#parcial-'+id+'').val(subt); 
	console.log(subt);
	var origen="proy";
	subtotal_proy(origen);

}

function validadarprioridad(id){
	var table_proy =jQuery('#lista_items_proy').DataTable();
	var pri=$('#pri-'+id+'').val(); 
	var pri_ini=$('#prio-'+id+'').val(); 
	var id_pri='pri-'+id; console.log(id_pri);
	var fila = $('#pri-'+id+'').closest("tr");
     //var p= fila.find('td:eq(0)').text(); alert(p);
	//  recorrer tabla para buscar duplicado 
	
	var band=0;
	$('.pri').each(function() {  
		var valor=$(this).val(); console.log(valor+"**"+pri);
		var id_valor=this.id; console.log(id_valor+"--"+id_pri);
		
		if((parseInt(pri)==parseInt(valor))&&(id_valor!=id_pri)){
			$('#pri-'+id+'').val(pri_ini);  
			$('#sprio-'+id+'').html('duplicado'); 
			//fila.find('td:eq(9)').text(pri_ini);
			band=0;				  				
			 return false; 
			}
			else{ band=1;	}
		});

	if(band==1){
			$('#pri-'+id+'').val(pri); 
			$('#prio-'+id+'').val(pri); 
			$('#docs-'+id+'').text('Especificaciones Tecnicas_'+pri);
			// var id_col=fila.find('td:eq(9)').text();  console.log("///"+id_col);
			//fila.find('td:eq(9)').text(pri);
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


$(document).on('click', '#guardar_insumos_mat', function(){
	var rowCount = $('#lista_items_mat tbody tr').length; 
	$('#cant_insumos_mat').val(rowCount); 
})


window.onpageshow = function(evt) {
       // If persisted then it is in the page cache, force a reload of the page.
       if (evt.persisted) {
           document.body.style.display = "none";
           location.reload();
       }
};


$(document).on('change', '#select_grupos', function(){

	
   $(".opcion").remove();

	var grupo=$('#select_grupos option:selected').val(); 
	$.getJSON("<?php echo site_url('Servicio/getSubgrupoCombo');?>", { grupo: grupo}) 
               			.done(function(data) {
						if(data){
							for(var i=0; i<data.length; i++){
								var option='<option value="'+data[i].id_subgrupo+'" class="opcion" >'+ data[i].descripcion+'</option>';
								$('#select_subgrupos').append(option);
							}
						}
							

						   });
	

});

// $(document).on('click','.buscar_grupos', function(){
// 	// $('#example').DataTable().clear().destroy();
// 	var gr=$('#select_grupos  option:selected').val(); //alert('grupo'+gr);
// 	var sgr=$('#select_subgrupos  option:selected').val(); //alert('sssgrupo'+sgr);
// 	$.post("<?php echo site_url('items/index');?>", {grupos: gr, sgrupos:sgr}, function (data) {
// 		$('#example').DataTable();
// // console.log(data); // aqui si quieres retornas algun valor de confirmacion o dato que te sirva estado etc, o nada 
// 	 });
// })
</script>
