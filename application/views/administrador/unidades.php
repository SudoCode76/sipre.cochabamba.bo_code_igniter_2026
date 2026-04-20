<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<style type="text/css" media="screen">
.dinamico{
	 font-size:14px !important; 
    color: black !important;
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
	                <span><?php echo lang('unidades') ?></span>
	            </h3> 
	        </div>
	                                

	        <!-- /.box-header -->
	        <div class="box-body">
	        <!-- Table -->
	         <div class="row">
					<div class="large-12 columns">
						<a data-open="newunidad" class="button palette-Teal-400 bg"><?php echo lang('nuevo') ?></a>
					</div>
				</div>
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('nombre.unidad') ?></th>
	                                <th><?php echo lang('opciones') ?></th>
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($unidad as $unidad): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $unidad->descripcion ?></td>	
										<td>
		                                	<div class="small button-group edit" content="<?php echo $unidad->id_unidad ?>">
											  	<button data-open="editunidad" class="button palette-Green-400 bg tooltipster-swinging" title="<?php echo lang('editar') ?>">
											  		<i class="fontello-edit" ></i>
                                                </button>


                                               



                                               <!-- <button data-open="quitarunidad" class="button palette-Blue-200 bg tooltipster-swinging" title="<?php //echo lang('quitar') ?>">
											  		<i class="fontello-cancel" ></i>


                                                </button> -->



											</div>
	                                	</td>
									</tr>
									<?php $numero++; ?>
								<?php endforeach ?>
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

<!-- Modal Agregar Unidad  -->

<div class="reveal" id="newunidad" data-reveal="">
	  <button class="close-button" data-close aria-label="Close modal" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrarunidad') ?>">
    	<h3 class="center"><?php echo lang('registrar.unidad') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('unidad') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+" name="unidad[descripcion]">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('unidad[estado]', $estados) ?>
				</label>
			</div>

		<!--	<div class="large-12 columns">
				<label>
					<?php //echo lang('gestion') ?>
					<?php //echo form_dropdown('unidad[gestion]', $dropdown_gestiones) ?>
				</label>
			</div> -->


			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_unidad', 'class'=>'button palette-Teal-500 bg'), lang('registrar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Agregar Unidad -->


<!-- Modal Editar Unidad  -->

<div class="reveal" id="editunidad" data-reveal="">
	  <button class="close-button" data-close aria-label="Close modal" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editarunidad') ?>">
    	<h3 class="center"><?php echo lang('editar.unidad') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('direccion') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+" name="unidad[descripcion]" id="edit_unidad">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>

					 <input type="hidden" required  name="descripcion_ant" id="edit_unidad_ant">
				</label>
			</div>

			<div class="large-12 columns">

				
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown(array('name'=>'unidad[estado]', 'id'=>'edit_estado'), $estados) ?>
				</label>
			</div>

			<!--div class="large-12 columns">
				<label>
					<?php //echo lang('gestion') ?>
					<?php //echo form_dropdown( array('name'=>'unidad[gestion]', 'id'=>'edit_gestion'), $dropdown_gestiones) ?>
				</label>
			</div-->


			<input type="hidden" name="id_unidad" value="" id="id_unidad" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_unidad', 'class'=>'button palette-Green-400 bg'), lang('editar')); ?>
			</div>		
		</div>
	</form>
</div>
</div>
<!-- Fin Editar Unidad -->

<script type="text/javascript" charset="utf-8">
	$('.edit').click(function() {
		
		var id_unidad = $(this).attr('content');


			$.getJSON("<?php echo site_url('servicio/getUnidad');?>", { id_unidad: id_unidad })

			.done(function(data) {
				$("#edit_unidad").val(data.descripcion);
				$("#edit_unidad_ant").val(data.descripcion);	//continuar revision			
				$("#edit_gestion").val(data.gestion);
				$("#edit_estado").val(data.estado);
				$("#id_unidad").val(data.id_unidad);
			});
	});
</script>
<script>
	
	function js_Eliminar(id_elem) {
	if (window.confirm("¿Está seguro que desea eliminar el registro seleccionado?")) {
	   	   location.href = "administrador/bajaunidad?id_elem=" + id_elem;
	}
}
</script>
<?php $this->load->view('seccion/pie'); ?>