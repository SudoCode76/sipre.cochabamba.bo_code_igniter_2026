<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style type="text/css" media="screen">
	.dinamico{
	 color: black !important;
    font-size:12px !important;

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
	                <span><?php echo lang('porcentaje.calculo.fndr') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<!-- <a data-open="newporcentaje" class="button fontello-plus palette-Green-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a> -->
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                 <th><?php echo lang('id') ?></th>
	                                <th><?php echo lang('descripcion') ?></th>
	                                <th><?php echo lang('porcentaje.calculo') ?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($porcentaje as $pc): ?>
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $pc->codigo ?></td>
										<td><?php echo $pc->descripcion ?></td>
										<td><?php echo $pc->porcentaje ?></td>
										<td><?php if($pc->estado==="AC"){ $estado="ACTIVO";}
													else{ $estado="INACTIVO"; }
													echo $estado;

										 ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $pc->id_porcentaje ?>">
											
													<button data-open="editporcentaje" class="button palette-Green-400 bg tooltipster-swinging editporcentaje" title="<?php echo lang('editar.porcentaje') ?>" content="<?php echo $pc->id_porcentaje ?>">
													<i class="fontello-edit" ></i>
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

	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>

<!-- Modal Agregar tipo insumo   -->

<div class="reveal" id="newporcentaje" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-porcentaje-fndr') ?>">
    	<h3 class="center"><?php echo lang('porcentaje.calculo.fndr') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('codigo') ?>
					<input type="text" required  name="porcentaje[codigo]" maxlength="100" class="casilla">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="porcentaje[descripcion]" maxlength="100" class="casilla">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('porcentaje') ?>
					<input type="text" name="porcentaje[porcentaje]"  class="decimales" required="required">
					<span class="form-error"><?php echo lang('alpha.numeric') ?></span>
				</label>
			</div>
			

			<div class="large-12 columns">
				<label>
					<?php echo lang('observacion') ?>
					<textarea name="porcentaje[observacion]"  id="observacion" onkeyup="countChars(this,300,'mesg_obs');" ></textarea>
					 <p id="mesg_obs"></p>
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('porcentaje[estado]', $estados, null, array('id'=>'estado')) ?>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					
					<input type="hidden"  name="porcentaje[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_porcentaje', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar tipo insumo  -->

<!-- Modal Editar tipo insumo  -->
<div class="reveal" id="editporcentaje" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-porcentaje-fndr') ?>">
    	<h3 class="center"><?php echo lang('porcentaje.calculo.fndr') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('codigo') ?>
					<input type="text" required  name="codigo" maxlength="30" class="casilla" id="codigo_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
				<input type="hidden" required  name="codigo_ant" maxlength="30" class="casilla" id="codigo_ant_edit">
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="porcentaje[descripcion]" maxlength="100" class="casilla" id="descripcion_edit" readonly>
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
					<input type="hidden"  name="descripcion_ant"  class="casilla" id="descripcion_ant_edit">
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('porcentaje') ?>
					<input type="text" name="porcentaje[porcentaje]"  class="decimales" id="porcentaje_edit" required="required">
					<span class="form-error"><?php echo lang('alpha.numeric') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('observacion') ?>
					<textarea name="porcentaje[observacion]"  id="observacion_edit" onkeyup="countChars(this,300,'msg_obs');" ></textarea>
		                 <p id="msg_obs"></p>
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('porcentaje[estado]', $estados, null, array('id'=>'estado_edit')) ?>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					
					<input type="hidden"  name="porcentaje[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
				<input type="hidden" name="id_porcentaje" id="id_porcentaje_edit" >
			</div>
			
			
			

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_porcentaje', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar tipo insumo -->



<script type="text/javascript" charset="utf-8">

/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	});

	$('.editporcentaje').click(function() {

		var id_pc = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getPorcentaje_fndr');?>", { pc: id_pc })
			.done(function(datos) {
				$("#codigo_edit").val(datos.codigo);
				$("#codigo_ant_edit").val(datos.codigo);
				$("#descripcion_edit").val(datos.descripcion);
				$("#descripcion_ant_edit").val(datos.descripcion);	
				$("#porcentaje_edit").val(datos.porcentaje);
				$("#descripcion_ant_edit").val(datos.descripcion);
				$("#estado_edit").val(datos.estado);
				$("#id_porcentaje_edit").val(datos.id_porcentaje);
				$("#observacion_edit").val(datos.observacion);
				
				
				
			});
	});


$(function () {
  $('.enteros').on('input', function () {
      this.value = this.value.replace(/[^0-9]/g, '');
    });

  $('.decimales').on('input', function () {
        this.value = this.value.replace(/[^0-9.]/g, '');
    });
});


	
</script>

<?php $this->load->view('seccion/pie'); ?>
