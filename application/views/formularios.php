<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>


<div class="row">
	<div class="large-12 columns">
		<?php $this->load->view('seccion/mensaje') ?>
	</div>
</div>

<div class="row">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        <div class="box-header panel palette-Teal-700 bg">
	            <!-- tools box -->
	                                 
	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('relaciones') ?></span>
	            </h3> 
	        </div>
	                                

	        <!-- /.box-header -->
	        <div class="box-body">
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('nombre.formulario') ?></th>
	                                <th><?php echo lang('nombre.vista') ?></th>
	                                <th><?php echo lang('nombre.tabla') ?></th>
	                                <th><?php echo lang('estado')?></th>
	                                <th><?php echo lang('opciones') ?></th>

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($formularios as $formulario): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $formulario->nombre_formulario ?></td>
										<td><?php echo $formulario->nombre_vista ?></td>
										<td><?php echo $formulario->nombre_tabla ?></td>

										<td><?php echo ($formulario->estado === 'AC') ? 'ACTIVO' : 'INACTIVO' ; ?></td>
										<td>
		                                	<div class="small button-group" >
											  	
												<button data-open="editformulario" class="button palette-Teal-700 bg editformulario tooltipster-swinging" title="<?php echo lang('editar') ?>" content="<?php echo $formulario->id_formulario ?>"><i class="fontello-edit" ></i>
                                                </button>

                                                <button data-open="asignformulario" class="button palette-Teal-700 bg asignformulario tooltipster-swinging" title="<?php echo lang('asignar') ?>" content="<?php echo $formulario->id_formulario ?>"><i class="fontello-forward" ></i>
                                                </button>

                                                 <button data-open="cancelrelacion" class="button palette-Teal-700 bg cancelrelacion tooltipster-swinging" title="<?php echo lang('cancelar.asignacion') ?>" content="<?php echo $formulario->id_formulario ?>"><i class="fontello-cancel" ></i>
                                                </button>

												<button data-open="hospitales" class="button palette-Teal-700 bg viewhospitales tooltipster-swinging" title="<?php echo lang('hospitales') ?>" content="<?php echo $formulario->id_formulario ?>"><i class="fontello-commerical-building" ></i>
                                                </button>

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
	            <div class="row">
					<div class="large-12 columns">
						<a data-open="newformulario" class="button palette-Teal-700 bg"><?php echo lang('registrar.formulario') ?></a>
					</div>
				</div>
	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>

<!-- Modal Agregar Formulario  -->

<div class="reveal" id="newformulario" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrarformulario') ?>">
    	<h3 class="center"><?php echo lang('registrar.formulario') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.formulario') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+$" name="formulario[nombre_formulario]">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.vista') ?>
					<input type="text" required pattern="[a-zA-Z\_]+$" name="formulario[nombre_vista]">
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.tabla') ?>
					<input type="text" pattern="[a-zA-Z\_\-\s]+$" name="formulario[nombre_tabla]" >
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('formulario[estado]', $estados) ?>
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_funcion', 'class'=>'button palette-Teal-700 bg'), lang('registrar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Agregar Funcion -->

<!-- Modal Editar Funcion  -->

<div class="reveal" id="editformulario" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editarformulario') ?>">
    	<h3 class="center"><?php echo lang('editar.formulario') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.formulario') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+$" name="formulario[nombre_formulario]" id="formulario_nombre_formulario">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.vista') ?>
					<input type="text" required pattern="[a-zA-Z\_]+$" name="formulario[nombre_vista]" id="formulario_nombre_vista">
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.tabla') ?>
					<input type="text" pattern="[a-zA-Z\_\-\s]+$" name="formulario[nombre_tabla]" id="formulario_nombre_tabla" >
					<span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('formulario[estado]', $estados, null, array('id'=>'formulario_estado')) ?>
				</label>
			</div>

			<input type="hidden" name="id_formulario" value="" id="formulario_id_formulario">

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_formulario', 'class'=>'button palette-Teal-700 bg'), lang('editar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Editar Formulario -->


<!-- Modal Asignar Formulario  -->

<div class="reveal" id="asignformulario" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/asignarformulario') ?>">
    	<h3 class="center"><?php echo lang('asignar.formulario') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('hospital') ?>
					<?php echo form_dropdown(array('name'=>'asignar_hospital', 'class'=>'hospital', 'conexion'=>'1'), $hospitales) ?>
				</label>
			</div>
			<div class="large-12 columns">
				<label>
					<?php echo lang('especialidad') ?>
					<?php echo form_dropdown(array('name'=>'asignar_especialidad', 'conexion'=>'1', 'tipo'=>'especialidad' ), null) ?>
				</label>
			</div>

			<input type="hidden" name="asignacion_id_formulario" value="" id="asignacion_formulario_id_formulario" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'asign_funcion', 'class'=>'button palette-Teal-700 bg'), lang('asignar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Asignar Funcion -->

<!-- Modal Cancelar Asignacion  -->

<div class="reveal" id="cancelrelacion" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/cancelarAsignacionFormulario') ?>">
    	<h3 class="center"><?php echo lang('cancelar.asignacion') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('hospital') ?>
					<?php echo form_dropdown(array('name'=>'cancelar[id_hospital]','class'=>'hospital', 'conexion'=>'2'), $hospitales) ?>
				</label>
			</div>
			<div class="large-12 columns">
				<label>
					<?php echo lang('especialidad') ?>
					<?php echo form_dropdown(array('name'=>'cancelar[id_especialidad]', 'conexion'=>'2', 'tipo'=>'especialidad'), null ) ?>
				</label>
			</div>

			<input type="hidden" name="cancelar[id_formulario]" value="" id="cancelar_relacion_id_formulario" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'cancel_funcion', 'class'=>'button palette-Teal-700 bg'), lang('quitar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Cancelar Asignacion -->

<!-- Modal hospitales Asignadas  -->

<div class="reveal" id="hospitales" data-reveal="">
	
	<h3 class="center"><?php echo lang('hospitales.asignados') ?></h3>
	<div class="row">
		<div class="large-12 columns">
			<table>
				<thead>
					<tr>
						<th><?php echo lang('hospitales') ?></th>
					</tr>
				</thead>
				<tbody id="tbody-hospitales">
					
				</tbody>
			</table>
		</div>	
	</div>
</div>

<!-- Fin Oficinas Asignadas -->

<script type="text/javascript" charset="utf-8">
	$('.editformulario').click(function() {
		
		var id_formulario = $(this).attr('content');


			$.getJSON('<?php echo site_url('servicio/getFormulario');?>', { id_formulario: id_formulario })

			.done(function(data) {
				$("#formulario_id_formulario").val(data.id_formulario);
				$("#formulario_nombre_formulario").val(data.nombre_formulario);
				$("#formulario_nombre_vista").val(data.nombre_vista);
				$("#formulario_nombre_tabla").val(data.nombre_tabla);
				$("#formulario_estado").val(data.estado);
			});
	});

	$('.asignformulario').click(function(){

		var id_formulario = $(this).attr('content');

		$("#asignacion_formulario_id_formulario").val(id_formulario);	
	});

	$('.cancelrelacion').click(function(){

		var id_formulario = $(this).attr('content');

		$("#cancelar_relacion_id_formulario").val(id_formulario);	
	});

	$('.viewhospitales').click(function(){

		var id_funcion = $(this).attr('content');

		$.getJSON('<?php echo site_url('servicio/getHospitalesAsignadas');?>', { id_funcion: id_funcion })

		.done(function(data) {
            $('#tbody-hospitales').empty();
            $.each(data.hospitales, function(index,value) {
                $('#tbody-hospitales').append('<tr><td>'+value.nombre+'</td></tr>');
            });
        });
	});



    $('.hospital').change(function(){
        hospital = $(this);
        $.getJSON( "<?php echo site_url('servicio/getListEspecialidad');?>", { id_hospital: hospital.val()} )
            .done(function( data ) {
                $('select[conexion="'+hospital.attr('conexion')+'"][tipo="especialidad"]').empty();
                $.each(data, function(index, value) {
                    $('select[conexion="'+hospital.attr('conexion')+'"][tipo="especialidad"]').append($('<option>').text(value.value).attr('value', value.key));
                });
                $('select[conexion="'+hospital.attr('conexion')+'"][tipo="especialidad"]');
            })
            .fail(function( jqxhr, textStatus, error ) {
                var err = textStatus + ", " + error;
                console.log( "Request Failed: " + err );
        });
    });
</script>

<?php $this->load->view('seccion/pie'); ?>