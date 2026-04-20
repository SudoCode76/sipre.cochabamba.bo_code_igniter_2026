<?php if (!defined('BASEPATH'))	redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style>
			
label, input, select, textarea{
    color: black !important;
    font-size:14px !important;
    text-transform: uppercase;

}
.dinamico{
	 color: black !important;
    font-size:14px !important;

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
	                <span><?php echo lang('insumo') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newinsumo" class="button fontello-plus palette-Green-400 bg limpiar_campos"><?php echo lang('registrar.insumo') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('insumo.nombre') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
	                                <th><?php echo lang('insumo.precio') ?></th>
	                                <th><?php echo lang('insumo.desc') ?></th>
	                                <th><?php echo lang('insumo.estado') ?></th>
	                                <th><?php echo lang('insumo.fecha') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                             

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($insumo as $insumo): ?>
									<tr>
									<td><?php echo $numero ?></td>
										<td><?php echo $insumo->nombre_insumo ?></td>
										<td><?php echo $insumo->unidad_medida ?></td>
										<td><?php echo $insumo->precio ?></td>
										<td><?php echo $insumo->descripcion ?></td>
										<td><?php echo $insumo->estado ?></td>
										<td><?php echo $insumo->fecha ?></td>

										<td>
		                 					 <div class="small button-group asignartelefono" content="<?php echo $insumo->id_insumo ?>">
											
													<button data-open="editinsumo" class="button palette-Green-400 bg tooltipster-swinging editinsumo" title="<?php echo lang('editar.insumo') ?>" content="<?php echo $insumo->id_insumo ?>">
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

<!-- Modal Agregar telefono  -->







<script type="text/javascript" charset="utf-8">


</script>

<?php $this->load->view('seccion/pie'); ?>
