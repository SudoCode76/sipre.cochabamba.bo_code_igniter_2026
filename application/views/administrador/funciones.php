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
	                <span><?php echo lang('funciones') ?></span>
	            </h3> 
	        </div>
	                                

	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newfuncion" class="button palette-Teal-400 bg"><?php echo lang('registrar.funcion') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th width="3%"><?php echo lang('n') ?></th>
	                                <th width="15%"><?php echo lang('descripcion') ?></th>
	                                <th width="10%"><?php echo lang('controlador') ?></th>
	                                <th width="8%"><?php echo lang('nombre.funcion') ?></th>
	                                <?php foreach ($roles as $rol): ?>
	                                	<th width="5%"><?php echo ucfirst(strtolower($rol->nombre_rol));  ?></th>
	                                <?php endforeach; ?>
	                                <th width="6%"><?php echo lang('estado')?></th>
	                                <th width="15%"><?php echo lang('opciones') ?></th>

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($funciones as $funcion): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $funcion->descripcion ?></td>
										<td><?php echo $funcion->clase ?></td>
										<td><?php echo $funcion->nombre_funcion ?></td>
										<?php foreach ($roles as $rol): ?>
	                                		<td class="center"><?php echo ($this->main->total('permiso', array('id_rol'=>$rol->id_rol, 'id_funcion'=>$funcion->id_funcion))) ? '<i class="ti-check"></i>' : '' ?></td>
	                                	<?php endforeach; ?>
										<td><?php echo ($funcion->estado === 'AC') ? 'ACTIVO' : 'INACTIVO' ; ?></td>
										<td>
		                                	<div class="small button-group" >
											  	
												<button data-open="editfuncion" class="button palette-Green-200 bg editfuncion tooltipster-swinging" title="<?php echo lang('editar') ?>" content="<?php echo $funcion->id_funcion ?>"><i class="fontello-edit" ></i>
                                                </button>

                                              <!--  <button data-open="asignfuncion" class="button palette-Teal-400 bg asignfuncion tooltipster-swinging" title="<?php /*echo lang('asignar') ?>" content="<?php echo $funcion->id_funcion ?>"><i class="fontello-forward" ></i>
                                                </button>

                                                 <button data-open="cancelarfuncion" class="button palette-Teal-800 bg cancelfuncion tooltipster-swinging" title="<?php //echo lang('cancelar.asignacion') ?>" content="<?php echo $funcion->id_funcion */?>"><i class="fontello-cancel" ></i>
                                                </button>
												-->
												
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

<!-- Modal Agregar Funcion  -->

<div class="reveal" id="newfuncion" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrarfuncion') ?>">
    	<h3 class="center"><?php echo lang('registrar.funcion') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+" name="funcion[descripcion]">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('controlador') ?>
					<input type="text" required pattern="[a-zA-Z]+" name="funcion[clase]">
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.funcion') ?>
					<input type="text" name="funcion[nombre_funcion]">
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('funcion[estado]', $estados) ?>
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_funcion', 'class'=>'button palette-Teal-800 bg'), lang('registrar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Agregar Funcion -->

<!-- Modal Editar Funcion  -->

<div class="reveal" id="editfuncion" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editarfuncion') ?>">
    	<h3 class="center"><?php echo lang('editar.funcion') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+" name="funcion[descripcion]" id="funcion_descripcion">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('controlador') ?>
					<input type="text" required pattern="[a-zA-Z]+" name="funcion[clase]" id="funcion_clase">
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.funcion') ?>
					<input type="text" name="funcion[nombre_funcion]" id="funcion_nombre_funcion">
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('funcion[estado]', $estados, null, array('id'=>'funcion_estado')) ?>
				</label>
			</div>

			<input type="hidden" name="id_funcion" value="" id="funcion_id_funcion" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_funcion', 'class'=>'button palette-Teal-800 bg'), lang('editar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Editar Funcion -->


<!-- Modal Asignar Funcion  -->

<div class="reveal" id="asignfuncion" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/asignarfuncion') ?>">
    	<h3 class="center"><?php echo lang('asignar.funcion') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('roles') ?>
					<?php echo form_dropdown(array('name'=>'asignar_rol'), $dropdown_roles) ?>
				</label>
			</div>
			

			<div class="large-12 columns">
				<label>
					<?php echo lang('departamento') ?>
					<?php echo form_dropdown(array('name'=>'asignar_unidad', 'conexion'=>'1', 'tipo'=>'oficina'), $dropdown_unidad) ?>
				</label>
			</div>

			<input type="hidden" name="asignacion_id_funcion" value="" id="asignacion_funcion_id_funcion" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'asign_funcion', 'class'=>'button palette-Teal-800 bg'), lang('asignar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Asignar Funcion -->

<!-- Modal Cancelar Asignacion  -->

<div class="reveal" id="cancelarfuncion" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/cancelarasignacion') ?>">
    	<h3 class="center"><?php echo lang('cancelar.asignacion') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('roles') ?>
					<?php echo form_dropdown(array('name'=>'cancelar_id_rol'), $dropdown_roles) ?>
				</label>
			</div>

			<!--div class="large-12 columns">
				<label>
					<?php //echo lang('direccion') ?>
					<?php //echo form_dropdown(array('name'=>'cancelar_agencia','class'=>'agencia', 'conexion'=>'2'), $dropdown_agencias) ?>
				</label>
			</div-->

			<div class="large-12 columns">
				<label>
					<?php echo lang('departamento') ?>
					<?php echo form_dropdown(array('name'=>'cancelar_unidad', 'conexion'=>'2', 'tipo'=>'oficina'), $dropdown_unidad) ?>
				</label>
			</div>

			<input type="hidden" name="cancelar_id_funcion" value="" id="cancel_funcion_id_funcion" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'cancel_funcion', 'class'=>'button palette-Teal-800 bg'), lang('quitar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Cancelar Asignacion -->

<!-- Modal Oficinas Asignadas  -->

<div class="reveal" id="oficinas" data-reveal="">
	
	<h3 class="center"><?php echo lang('departamentos.asignados') ?></h3>
	<div class="row">
		<div class="large-12 columns">
			<table>
				<thead>
					<tr>
						<th><?php echo lang('departamentos') ?></th>
						<th><?php echo lang('direccion') ?></th>
					</tr>
				</thead>
				<tbody id="tbody-oficinas">
					
				</tbody>
			</table>
		</div>	
	</div>
</div>

<!-- Fin Oficinas Asignadas -->

<script type="text/javascript" charset="utf-8">
	$('.editfuncion').click(function() {
		
		var id_funcion = $(this).attr('content');


			$.getJSON("<?php echo site_url('servicio/getFuncion');?>", { id_funcion: id_funcion })

			.done(function(data) {
				$("#funcion_id_funcion").val(data.id_funcion);
				$("#funcion_descripcion").val(data.descripcion);
				$("#funcion_clase").val(data.clase);
				$("#funcion_nombre_funcion").val(data.nombre_funcion);
				$("#funcion_estado").val(data.estado);
			});
	});

	$('.asignfuncion').click(function(){

		var id_funcion = $(this).attr('content');

		$("#asignacion_funcion_id_funcion").val(id_funcion);	
	});

	$('.cancelfuncion').click(function(){

		var id_funcion = $(this).attr('content');

		$("#cancel_funcion_id_funcion").val(id_funcion);	
	});

	$('.viewoficinas').click(function(){

		var id_funcion = $(this).attr('content');

		$.getJSON("<?php echo site_url('servicio/getOficinasAsignadas');?>", { id_funcion: id_funcion })

		.done(function(data) {
            $('#tbody-oficinas').empty();

            $.each(data.oficinas, function(index,value) {
                $('#tbody-oficinas').append('<tr><td>'+value.nombre_oficina+'</td><td>'+value.agencia+'</td></tr>');
            });
        });
	});
</script>

<?php $this->load->view('seccion/pie'); ?>