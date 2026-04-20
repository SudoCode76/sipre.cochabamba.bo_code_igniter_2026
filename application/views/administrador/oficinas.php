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
	        <div class="box-header panel palette-Orange-800 bg">
	            <!-- tools box -->
	            
	                                    
	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('departamentos') ?></span>
	            </h3> 
	        </div>
	                    

	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newoficina" class="button palette-Orange-800 bg"><?php echo lang('registrar.oficina') ?></a>
					</div>
				</div>            
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('departamento') ?></th>
	                                <th><?php echo lang('codigo') ?></th>
	                                <th><?php echo lang('gestion')?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($oficinas as $oficina): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										
										<td><?php echo $oficina->nombre_oficina ?></td>
										<td><?php echo $oficina->codigo_oficina ?></td>
										<td><?php echo $oficina->codigo_gestion ?></td>
										<td><?php echo ($oficina->estado === 'AC') ? 'ACTIVO' : 'INACTIVO' ; ?></td>
										<td>
		                                	<div class="small button-group editoficina" content="<?php echo $oficina->id_oficina ?>">
											  	<button data-open="editoficina" class="button palette-Orange-800 bg tooltipster-swinging" title="<?php echo lang('editar') ?>">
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

<!-- Modal Agregar Oficina  -->

<div class="reveal" id="newoficina" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registraroficina') ?>">
    	<h3 class="center"><?php echo lang('registrar.oficina') ?></h3>
		<div class="row">

			<!--div class="large-12 columns">
				<label>
					<?php //echo lang('direccion') ?>
					<?php //echo form_dropdown('oficina[id_agencia]', $dropdown_agencias) ?>
				</label>
			</div-->


			<div class="large-12 columns">
				<label>
					<?php echo lang('departamento') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+" name="oficina[nombre_oficina]">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('codigo') ?>
					<input type="text" required pattern="[a-zA-Z]+" name="oficina[codigo_oficina]">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('oficina[estado]', $estados) ?>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('gestion') ?>
					<?php echo form_dropdown('oficina[id_gestion]', $dropdown_gestiones) ?>
				</label>
			</div>



			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_oficina', 'class'=>'button palette-Orange-800 bg'), lang('registrar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Agregar Unidad -->

<!-- Modal Editar Oficina  -->

<div class="reveal" id="editoficina" data-reveal="">
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editaroficina') ?>">
    	<h3 class="center"><?php echo lang('editar.oficina') ?></h3>
		<div class="row">

			<!--div class="large-12 columns">
				<label>
					<?php //echo lang('direccion') ?>
					<?php //echo form_dropdown(array('name'=>'oficina[id_agencia]', 'id'=>'oficina_id_agencia'), $dropdown_agencias) ?>
				</label>
			</div-->


			<div class="large-12 columns">
				<label>
					<?php echo lang('departamento') ?>
					 <input type="text" required pattern="[a-zA-Z\s]+" name="oficina[nombre_oficina]" id="oficina_nombre_oficina">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('codigo') ?>
					<input type="text" required pattern="[a-zA-Z]+" name="oficina[codigo_oficina]" id="oficina_codigo_oficina">
					<span class="form-error"><?php echo lang('campo.requerido') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown(array('name'=>'oficina[estado]', 'id'=>'oficina_estado'), $estados) ?>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('gestion') ?>
					<?php echo form_dropdown(array('name'=>'oficina[id_gestion]', 'id'=>'oficina_id_gestion') , $dropdown_gestiones) ?>
				</label>
			</div>

			<input type="hidden" name="id_oficina" value="" id="oficina_id_oficina" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_oficina', 'class'=>'button palette-Orange-800 bg'), lang('editar')); ?>
			</div>		
		</div>
	</form>
</div>

<!-- Fin Editar Oficina -->

<script type="text/javascript" charset="utf-8">
	$('.editoficina').click(function() {
		
		var id_oficina = $(this).attr('content');


			$.getJSON('<?php echo site_url('servicio/getOficina');?>', { id_oficina: id_oficina })

			.done(function(data) {
				//$("#oficina_id_agencia").val(data.id_agencia);
				$("#oficina_nombre_oficina").val(data.nombre_oficina);
				$("#oficina_codigo_oficina").val(data.codigo_oficina);
				$("#oficina_estado").val(data.estado);
				$("#oficina_id_gestion").val(data.id_gestion);
				$("#oficina_id_oficina").val(data.id_oficina);
			});
	});
</script>

<?php $this->load->view('seccion/pie'); ?>