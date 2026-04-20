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
	        <div class="box-header panel palette-Red-800 bg">
	            <!-- tools box -->
	                                 
	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('gestiones') ?></span>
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
	                                <th><?php echo lang('gestion') ?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($gestiones as $gestion): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $gestion->codigo_gestion ?></td>
										<td><?php echo ($gestion->estado === 'AC') ? 'ACTIVO' : 'INACTIVO' ; ?></td>
										<td>
		                                	<div class="small button-group editgestion" content="<?php echo $gestion->id_gestion ?>">
											  	<button data-open="editgestion" class="button palette-Red-800 bg tooltipster-swinging" title="<?php echo lang('editar') ?>">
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
	            <div class="row">
					<div class="large-12 columns">
						<a data-open="newgestion" class="button palette-Red-800 bg"><?php echo lang('registrar.gestion') ?></a>
					</div>
				</div>
	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>

	<!-- Modal Agregar Gestion  -->

	<div class="reveal" id="newgestion" data-reveal="">
		<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrargestion') ?>">
	    	<h3 class="center"><?php echo lang('registrar.gestion') ?></h3>
			<div class="row">
				<div class="large-12 columns">
					<label>
						<?php echo lang('gestion') ?>
						 <input type="text" required pattern="[0-9]{4}" name="gestion[codigo_gestion]">
    					 <span class="form-error"><?php echo lang('numeric') ?></span>
					</label>
				</div>

				<div class="large-12 columns">
					<label>
						<?php echo lang('estado') ?>
						<?php echo form_dropdown('gestion[estado]', $estados) ?>
					</label>
				</div>

				<div class="large-12 columns center">
					<?php echo form_submit(array('name'=>'new_gestion', 'class'=>'button palette-Red-800 bg'), lang('registrar')); ?>
				</div>

						
			</div>
		</form>
	</div>

	<!-- Fin Agregar Gestion -->

	<!-- Modal Editar Gestion  -->

	<div class="reveal" id="editgestion" data-reveal="">
		<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editargestion') ?>">
	    	<h3 class="center"><?php echo lang('editar.gestion') ?></h3>
			<div class="row">
				<div class="large-12 columns">
					<label>
						<?php echo lang('gestion') ?>
						 <input type="text" required pattern="[0-9]{4}" name="gestion[codigo_gestion]" id="gestion_codigo_gestion">
    					 <span class="form-error"><?php echo lang('numeric') ?></span>
					</label>
				</div>

				<div class="large-12 columns">
					<label>
						<?php echo lang('estado') ?>
						<?php echo form_dropdown(array('name'=>'gestion[estado]', 'id'=>'gestion_estado'), $estados) ?>
					</label>
				</div>

				<div class="large-12 columns center">
					<?php echo form_submit(array('name'=>'edit_gestion', 'class'=>'button palette-Red-800 bg'), lang('editar')); ?>
				</div>

				<input type="hidden" name="id_gestion" value="" id="gestion_id_gestion" />	
			</div>
		</form>
	</div>

	<!-- Fin Editar Gestion -->

<script type="text/javascript" charset="utf-8">
	
	

	$('.editgestion').click(function() {
		
		var id_gestion = $(this).attr('content');


			$.getJSON('<?php echo site_url('servicio/getGestion');?>', { id_gestion: id_gestion })

			.done(function(data) {
				$("#gestion_id_gestion").val(data.id_gestion);
				$("#gestion_codigo_gestion").val(data.codigo_gestion);
				$("#gestion_estado").val(data.estado);
			});
	});
</script>

<?php $this->load->view('seccion/pie'); ?>