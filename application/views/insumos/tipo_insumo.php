<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style type="text/css" media="screen">
	.dinamico{
	 color: black !important;
    font-size:12px !important;

}
	          

label, input, select, textarea{
    color: black !important;
    font-size:12px !important;
    text-transform: uppercase;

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
	                <span><?php echo lang('insumo.tipo') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newtipoinsumo" class="button fontello-plus palette-Green-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('nombre.tipoinsumo') ?></th>
	                                <th><?php echo lang('insumo.estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($tipoinsumo as $ti): ?>
									<tr>
									<td><?php echo $numero ?></td>
										<td><?php echo $ti->descripcion ?></td>
										<td><?php if($ti->estado==="AC"){ $estado="ACTIVO";}
													else{ $estado="INACTIVO"; }
													echo $estado;

										 ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $ti->id_tipo ?>">
											
													<button data-open="edittipoinsumo" class="button palette-Green-400 bg tooltipster-swinging edittipoinsumo" title="<?php echo lang('editar.tipoinsumo') ?>" content="<?php echo $ti->id_tipo ?>">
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

<div class="reveal" id="newtipoinsumo" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-tipoinsumo') ?>">
    	<h3 class="center"><?php echo lang('registrar.tipoinsumo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.tipoinsumo') ?>
					<input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="tipoinsumo[descripcion]" maxlength="100" class="casilla" id="name_tipo_insumo">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('tipoinsumo[estado]', $estados, null, array('id'=>'tipo_estado')) ?>
				</label>
			</div>

			

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_tipoinsumo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar tipo insumo  -->

<!-- Modal Editar tipo insumo  -->
<div class="reveal" id="edittipoinsumo" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-tipoinsumo') ?>">
    	<h3 class="center"><?php echo lang('editar.tipoinsumo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.tipoinsumo') ?>
					<input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="tipoinsumo[descripcion]" maxlength="100" class="casilla" id="nombre_tipo_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
				<input type="hidden" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="descripcion_ant" maxlength="100" class="casilla" id="nombre_tipo_edit_ant">
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('tipoinsumo[estado]', $estados, null, array('id'=>'tipo_estado_edit', 'name'=>'tipoinsumo[estado]')) ?>
				</label>
			</div>

				<input type="hidden" name="id_tipo" value="" id="id_tipo">

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_tipoinsumo', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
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

	$('.edittipoinsumo').click(function() {

		var id_tipo = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getTipoinsumo');?>", { id_tipoinsumo: id_tipo })
			.done(function(data) {
				$("#id_tipo").val(data.id_tipo);
				$("#nombre_tipo_edit").val(data.descripcion);
				$("#nombre_tipo_edit_ant").val(data.descripcion);
				
				$("#tipo_estado_edit").val(data.estado);
				
			});
	});

	
</script>

<?php $this->load->view('seccion/pie'); ?>
