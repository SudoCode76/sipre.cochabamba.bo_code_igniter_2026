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
	        <div class="box-header panel palette-Teal-600 bg">
	            <!-- tools box -->
	                                 
	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('autorizacion') ?></span>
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
	                                <th><?php echo lang('fecha') ?></th>
	                                <th><?php echo lang('elemento') ?></th>
	                                <!--  <th><?php echo lang('categoria') ?></th> -->
	                                <th><?php echo lang('modulo') ?></th>
	                                <th><?php echo lang('solicitante') ?></th>
	                                 <th><?php echo lang('num_aut') ?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($autorizacion as $aut): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $aut->fecha ?></td>
										<td><?php echo $aut->elemento ?></td>
										<!-- <td><?php echo $aut->tipo_elemento ?></td> -->
										<td><?php echo $aut->tabla ?></td>
										<td><?php echo $aut->funcionario ?></td>										
										<td><?php echo $aut->nro_autorizacion ?></td>
										<?php 
										if($aut->estado == 'AP') { $est='AUTORIZADO';}
										elseif($aut->estado == 'NP') {
											$est='NO PROCEDE' ;	} elseif($aut->estado == 'FN'){ $est="FINALIZADO"; } 
											else{ $est="PENDIENTE"; } ?>
												
										<td><?php echo $est;	?></td>
										<td>
		                                	<div class="small button-group autorizacion" content="<?php echo $aut->num_sec ?>">
											<?php	if($aut->estado=="PE"){ ?>

												<button data-open="autorizar" class="button palette-Teal-800 bg tooltipster-swinging" title="<?php echo lang('procesar.aut') ?>">
		                                			<i class="fontello-key" ></i>
                                                </button>
										<?php	}else{ ?>
														<!-- <button data-open="autorizar" class="button palette-Teal-800 bg tooltipster-swinging"  disabled="disabled" title="<?php echo lang('procesar.aut') ?>">
		                                			     <i class="fontello-key" ></i>
                                                     </button> -->

												<?php	}	?>
		                                		
                                              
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


<!-- Modal Agregar Rol  -->

<div class="reveal" id="autorizar" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/asignar_aut') ?>">
    	<h3 class="center"><?php echo lang('procesar.aut') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('elemento') ?>
					 <input type="text" name="auth[elemento]" readonly="readonly" id="elem" >
					  <input type="hidden" name="auth[num_sec]" id="num_sec">
					 
				</label>
			</div>
			
			<div class="large-12 columns" style="display: none" id="auth_content">
				<label>
					<?php echo lang('num_aut') ?>
					 <input type="text" name="auth[nro_autorizacion]" readonly="readonly" id="num_auto">
					 					 
				</label>
			</div>

		

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<select name="auth[estados_aut]" id="estado_autorizacion">
						<option value="">Seleccionar</option>
						<option value="AP">AUTORIZADO</option>
						<option value="NP">NO PROCEDE</option>
					</select>
					
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_rol', 'class'=>'button palette-Teal-800 bg'), lang('registrar')); ?>
			</div>	
		</div>
	</form>
</div>

<!-- Fin Agregar Rol -->



<script type="text/javascript">
	$(document).ready(function(){

				$('.autorizacion').click(function() {
					
					var num_sec = $(this).attr('content');


						$.getJSON("<?php echo site_url('servicio/getAutorizaciones');?>", { id: num_sec })

						.done(function(data) {
							$("#elem").val(data.elemento);
							$("#num_sec").val(data.num_sec);

							
						});
				});


			$('#estado_autorizacion').on('change', function() {
				
					var est=$('#estado_autorizacion option:selected').val(); 

					if(est=='AP'){
						var num = Math.round(Math.random() * (10000 - 1) + 10); 
						var id= $("#num_sec").val();
						var nro= id+num; 
						$('#num_auto').val(nro);
						$('#auth_content').css('display','block');
					}
					else{
						$('#num_auto').val(0);
						$('#auth_content').css('display','none');
					}
				});

			
				

	});	
</script>

<?php $this->load->view('seccion/pie'); ?>
