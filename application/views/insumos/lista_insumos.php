<?php
if (session_status() == PHP_SESSION_NONE) { redirect('welcome','refresh');} 
else{

?>

<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera');?>


<div class="row">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        

	        <div class="box-header panel palette-Teal-700 bg">
	            <!-- tools box -->
	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('insumo.info') ?></span>
	            </h3>
	        </div>
	     


	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                   

	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                               <th><?php echo lang('insumo.desc') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
	                                <th><?php echo lang('insumo.precio') ?></th> 
	                                <th><?php echo lang('insumo.fecha') ?></th>
	                                
	                             

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>
								
								<?php foreach ($insumo as $insumo): ?>
									<tr>
									<td><?php echo $numero ?></td>
										<td><?php echo $insumo->descripcion ?></td>
										<td><?php echo $insumo->nombre_unidad_medida ?></td>
										<td><?php echo $insumo->precio ?></td>
										<td><?php echo $insumo->fecha ?></td>
										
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
	    

<?php $this->load->view('seccion/pie'); }?>
