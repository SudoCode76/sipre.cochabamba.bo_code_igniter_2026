<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style type="text/css">
.select2{
   
    font-size:12px !important; 
    color: black !important;
    width: 200px;
}
	select, input[type]{
		height: 30px; 
		border-radius: 5px; 
		width: 100%;
		font-size: 11px !important;
		}
				
label, input, select, textarea{
    color: black !important;
    font-size:14px !important;
    text-transform: uppercase;

}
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

<div class="row" style="clear: both;">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        <div class="box-header panel palette-Teal-600 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('item.list') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newitem" class="button fontello-plus palette-Teal-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a>
					</div>
	        <!-- Table -->
	         
	                    <table class="stack dinamico" id="#example">
	                        <thead>
	                            <tr>

	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('grupo') ?></th>
	                                <th><?php echo lang('subgrupo') ?></th>
	                                <th><?php echo lang('item.i') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
	                               <!-- <th><?php /* echo lang('cantidad') ?></th>
	                                <th><?php echo lang('unitario') ?></th>
	                                <th><?php echo lang('parcial') */ ?></th> -->
	                                <th><?php echo lang('opciones') ?></th>	
	                             

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>
								
								<?php foreach ($item as $item): ?>
									
								
									
									<tr>
									<td><?php echo $numero ?></td>
									<td><?php echo $item->nombre_grupo ?></td>
									<td><?php echo $item->descripcion ?></td>
										<td><?php echo $item->item ?></td>
										<td><?php echo $item->medida ?></td>
										<!-- <td><?php //echo $insumo->precio ?></td> -->
										
										
										<td>
		                 					 <div class="small button-group " content="<?php echo $item->id_item ?>">
											
							   <button data-open="edititem" class="button palette-Teal-200 bg tooltipster-swinging edititem" title="<?php echo lang('editar') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-edit" ></i>
						       </button>

						        <button data-open="mat-item" class="button palette-Teal-300 bg tooltipster-swinging mat-item" title="<?php echo lang('material') ?>" content="<?php echo $item->id_item ?>" onclick="limpiar()">
													<i class="fontello-briefcase" ></i>
						      	</button>
						      		 
						        <button data-open="mano-obra" class="button palette-Teal-300 bg tooltipster-swinging mano-obra" title="<?php echo lang('mano.obra') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-users" ></i>
						       </button>

						       <button data-open="maquinaria" class="button palette-Teal-300 bg tooltipster-swinging maquinaria" title="<?php echo lang('maquinaria') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-wrench" ></i>
						       </button>


						        <button data-open="archivos" class="button palette-Teal-400 bg tooltipster-swinging archivos" title="<?php echo lang('archivos') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-doc-1" ></i>
						       </button>


						        <a href="<?php echo site_url('Items/analisis_precio/'.$item->id_item.'')?>" class="button palette-Teal-600 bg tooltipster-swinging analisis"  target='blank' title="<?php echo lang('analisis') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-calculator" ></i>
						        </a>


								 <button data-open="recalcular" class="button palette-Teal-800 bg tooltipster-swinging recalcular" title="<?php echo lang('recalcular') ?>"  target='blank' content="<?php echo $item->id_item ?>">
													<i class="icon-loading" ></i>
						        </button>

						          <a href="<?php echo site_url('Items/desglose_materiales/'.$item->id_item.'')?>" class="button palette-Teal-400 bg tooltipster-swinging analisis"  target='blank' title="<?php echo lang('desglose.mano.obra') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-shop" ></i>
						        </a>

						        <a href="<?php echo site_url('Items/desglose_mano_obra/'.$item->id_item.'')?>" class="button palette-Teal-600 bg tooltipster-swinging analisis"  target='blank' title="<?php echo lang('desglose.mat') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-users-outline" ></i>
						        </a>

						      

						        <a href="<?php echo site_url('Items/desglose_herramientas/'.$item->id_item.'')?>" class="button palette-Teal-200 bg tooltipster-swinging analisis"  target='blank' title="<?php echo lang('desglose.herramientas') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-wrench-outline" ></i>
						        </a>

											</div>
	                  					</td>
									</tr>
									<?php $numero++; ?>
								<?php endforeach ?>
	                        </tbody>
	                    </table>
	               
	            <!-- end Table -->

	       </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>
	    



<!-- Modal Agregar item  -->

<div class="reveal" id="newitem" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('registrar-item') ?>">
    	<h3 class="center"> <?php echo lang('registrar.item') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend></legend>
	

			<div class="large-12 columns">
				<label>
					<?php echo lang('grupo') ?>
					 <?php echo  form_dropdown(array('name'=>'item[grupo]','id'=>'item_grupo' , 'class'=>'casilla', 'required'=>'required'), $dropdown_grupo) ?>
			
				</label>
			</div>
			

			<div class="large-12 columns">
				<label>
						<?php echo lang('subgrupo') ?>
						<select name="item[subgrupo]" id="item_subgrupo">
								<option value="">SELECCIONAR</option>
						</select>
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="item[item]" maxlength="100" class="casilla" keypress="return check(event)">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="columns small-10 large-12">  
			  	<label>	<?php echo lang('insumo.medida') ?> 
          			<select class="itemName form-control" style="width:500px;"  name="item[id_unidad]"></select>
      			</label>
  			</div>

  		
	</fieldset>


			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('item[estado]', $estado, null, array('id'=>'item_estado')) ?>
				</label>
			</div>
			
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar item -->


<!-- agregar archivos (especificaciones tecnicas y ficha tecnica) -->
<div class="reveal" id="archivos" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('registrar-item-archivo') ?>">
    	<h3 class="center"> <?php echo lang('archivos') ?></h3>
		<div class="row">
		
		
	
					<input type="hidden" name="item[id_item]"  id="id_item_archivo" class="casilla">
					
					<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="item[item]" id="item_archivo" readonly="readonly">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


  			<div class="columns small-10 large-12">  
			  			<div class="columns small-10 large-6">
						  	<label  class="upload_fo">	<?php echo lang('especificacion') ?> 
			          			<input type="file" name="especificacion" value="" placeholder="Seleccione especificacion tecnica" required="required">
			      			</label>
			  			</div>

						<div class="columns small-10 large-6"> 
				  				<label>  <?php echo lang('especificacion.ant') ?> 
				          		<a  target='blank'  id="item_especificacion_ant_enl">Ver especificaciones técnicas </a>      	
				          		<input type="hidden" name="especificacion_ant" id="item_especificacion_ant_txt" >
				      			</label>	
				  		</div>
			  </div>

			<div class="columns small-10 large-12">
									

						<div class="columns small-10 large-6">  
								<label class="upload_fo">	<?php echo lang('ficha') ?> 
						         <input type="file" name="ficha" value="" placeholder="" required="required">
						      	</label>
						</div>

  						<div class="columns small-10 large-6">	
				  				<label class="upload_fo">	<?php echo lang('ficha.ant') ?> 		  				
				          		<a  target='blank'  id="item_ficha_ant_enl">Ver Ficha técnica </a>      			 
				      			<input type="hidden" name="ficha_ant" readonly="readonly" id="item_ficha_ant_txt">
				      			</label>
				  		</div>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_arch', 'class'=>'button palette-Teal-400 bg'), lang('agregar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar archivos -->




<!-- agregar material -->

<div class="large reveal" id="mat-item" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('material-item') ?>">
    	<h3 class="center"> <?php echo lang('material.item') ?></h3>
		<div class="row">
			

			<div class="columns small-10 large-12">
					<div class="columns small-10 large-6">
								<p>ITEM: <span id="nombre_item"></span> </p><p>UNIDAD DE MEDIDA:  <span id="unidad_item"></span></p>
								<input type="hidden" name="mat[id_item]" value="" id="id_item_box">
					</div>
					
					<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
								<p align="center"><?php echo lang('precio.item'); ?>  </p>
							 <p  align="center" id="monto_total_precio_sp" style=" font-size: 14px; font-weight: bold;"></p>
								<input type="hidden" name="item_precio"  id="monto_total_precio" value="">	
					</div>
					<div class="columns small-10 large-3"></div>

			</div>


					
								<div class="columns small-10 large-6">  
								  	<label>	<?php echo lang('material') ?> <br>
					             		<select class="material form-control reset" style="width:100%"  name="item[material]" id="item_material"></select>
					      			</label>
					  			 </div>



								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('cantidad') ?>
						       				<input type="text" name="mat[cantidad]"   id="cantidad"  class="reset casilla" style="height: 30px; border-radius: 5px; width: 150px" onkeypress="return validarNum(event, this, true)">
						       				<span class="form-error"><?php echo lang('alpha.space') ?></span>
						       		</label>
								</div>

								<div class="columns small-10 large-4"><br>
									<a href="#" class="button palette-Teal-400 bg" id="agregar" title="<?php echo lang('agregar') ?>">
											<i class="fontello-plus" ></i>
						       		</a>
								</div>
								
						</div>

					<div class="columns small-10 large-12" style="border:solid 1px #ccc;">
					<fieldset>
							<legend><?php echo lang('divider');?></legend>
						<div class="">
							<div class="columns small-10 large-12 " style="background: #33cccc; color: black;	">
								<div class="columns small-10 large-2"><?php echo lang ('insumo');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('unidad');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('cantidad');?></div>
									<div class="columns small-10 large-2"><?php echo lang ('unitario');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('parcial');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('quitar');?></div>
							</div>
							<div class="columns small-10 large-12 " id="contenedor_material" style="font-size:9px; padding: 0;">	</div>
							<div class="columns small-10 large-12" id="cont_total" style="background: #6f8197; color: black; display: none; padding-top: 5px">
								<div class="columns small-10 large-8"><?php echo lang('total') ?> </div>
								<div class="columns small-10 large-4">
									<input type="hidden" name="mat[total]" id="monto_total"  value="0" class="casilla"> 
									<input type="hidden" name="mat[cant]" id="cant_insumos"  value="0"  class="casilla"> 
									<input type="hidden" name="mat[cant_eliminados]" id="cant_deleted"  value="0" class="casilla" > 
									<p id="txt_monto_total" class="casilla"></p>
							  </div>
							</div>
							<div class="columns small-10 large-12" id="contenedor_eliminados" style="font-size:9px;">	</div>
					</div>
					</fieldset>
					<br>
					<input type="hidden" name="mat[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
				</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_insumos'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- fin agregar material -->



<!-- agregar de obra -->

<div class="large reveal" id="mano-obra" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('material-item') ?>">
    	<h3 class="center"> <?php echo lang('mano.obra') ?></h3>
		<div class="row">
		
			<div class="columns small-10 large-12">
					<div class="columns small-10 large-6">
								<p>ITEM: <span id="nombre_item_mo"></span> </p><p>UNIDAD DE MEDIDA:  <span id="unidad_item_mo"></span></p>
								<input type="hidden" name="mat[id_item]"  id="id_item_box_mano_obra">							
					</div>
					
					<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
								<p align="center"><?php echo lang('precio.item'); ?>  </p>
								<p  align="center" id="monto_total_reg_precio_sp" style=" font-size: 14px; font-weight: bold;"></p>
								<input type="hidden" name="item_precio"  id="monto_total_reg_precio" value="">	
					</div>
					<div class="columns small-10 large-3"></div>

			</div>


					
								<div class="columns small-10 large-6">  
								  	<label>	<?php echo lang('mano.obra') ?> <br>
					             		<select class="mano form-control reset" style="width:100%"  name="item[material]" id="item_mano_obra"></select>
					      			</label>
					  			 </div>



								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('cantidad') ?>
						       				<input type="text" name="mat[cantidad]" id="cantidad_reg"  class="reset" style="height: 30px; border-radius: 5px; width: 150px" onkeypress="return validarNum(event, this, true)">
						       		</label>
								</div>

								<div class="columns small-10 large-4"><br>
									<a href="#" class="button palette-Teal-400 bg" id="agregar_reg" title="<?php echo lang('agregar') ?>">
											<i class="fontello-plus" ></i>
						       		</a>
								</div>
								
						</div>

					<div class="columns small-10 large-12" style="border:solid 1px #ccc;">
				
					<div class="columns small-10 large-12 " style="background: #33cccc; color: black;">
								<div class="columns small-10 large-2"><?php echo lang ('insumo');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('unidad');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('cantidad');?></div>
									<div class="columns small-10 large-2"><?php echo lang ('unitario');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('parcial');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('quitar');?></div>
							</div>
							<div class="columns small-10 large-12" id="contenedor_mano_obra" style="font-size:9px;padding: 0;">	</div>
							<div class="columns small-10 large-12" id="cont_total_reg" style="background: #6f8197; color: black; display: none; padding-top: 5px">
								<div class="columns small-10 large-8"><?php echo lang('total') ?> </div>
								<div class="columns small-10 large-4">
									<input type="hidden" name="mat[total]" id="monto_total_reg"  value="0" > 
									<input type="hidden" name="mat[cant]" id="cant_insumos_reg"  value="0" > 
									<input type="hidden" name="mat[cant_eliminados]" id="cant_deleted_reg"  value="0" > 
									<p id="txt_monto_total_reg"></p>
							  </div>
							</div>
							<div class="columns small-10 large-12" id="contenedor_eliminados_mano_obra" style="font-size:9px;">	</div>
					
					<br>
					<input type="hidden" name="mat[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
				</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_mano_obra'), lang('registrar')); ?>
			</div>
			</form>
		</div>
	

<!-- fin agregar mano de obra -->

<!-- agregar herramientas -->

<div class="large reveal" id="maquinaria" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('material-item') ?>">
    	<h3 class="center"> <?php echo lang('maquinaria') ?></h3>
		<div class="row">
			<div class="columns small-10 large-12">
					<div class="columns small-10 large-6">
								<p>ITEM: <span id="nombre_item_mq"></span> </p><p>UNIDAD DE MEDIDA:  <span id="unidad_item_mq"></span></p>
								<input type="hidden" name="mat[id_item]"  id="id_item_box_mq">
							
					</div>
					
					<div class="columns small-10 large-3" style="padding: 5px; background: #6f8197; color: white; ">
								<p align="center"><?php echo lang('precio.item'); ?>  </p>
							<p  align="center" id="monto_total_mq_precio_sp" style=" font-size: 14px; font-weight: bold;"></p>
								<input type="hidden" name="item_precio"  id="monto_total_mq_precio" value="">	
					</div>
					<div class="columns small-10 large-3"></div>

			</div>
				
		
			
					
								<div class="columns small-10 large-6">  
								  	<label>	<?php echo lang('maquinaria') ?> <br>
					             		<select class="maquinarias form-control reset" style="width:100%"  name="item[material]" id="item_mq"></select>
					      			</label>
					  			</div>



								<div class="columns small-10 large-2">									
						       		<label><?php echo lang('cantidad') ?>
						       				<input type="text" name="mat[cantidad]" id="cantidad_mq" class="reset" style="height: 30px; border-radius: 5px; width: 150px" onkeypress="return validarNum(event, this, true)">
						       		</label>
								</div>

								<div class="columns small-10 large-4"><br>
									<a href="#" class="button palette-Teal-400 bg" id="agregar_mq" title="<?php echo lang('agregar') ?>">
											<i class="fontello-plus" ></i>
						       		</a>
								</div>
								
						</div>

					<div class="columns small-10 large-12" style="border:solid 1px #ccc; padding: 0;">
				
							<div class="columns small-10 large-12 " style="background: #33cccc; color: black; padding: 0; ">
								<div class="columns small-10 large-2"><?php echo lang ('insumo');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('unidad');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('cantidad');?></div>
									<div class="columns small-10 large-2"><?php echo lang ('unitario');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('parcial');?></div>
								<div class="columns small-10 large-2"><?php echo lang ('quitar');?></div>
							</div>
							<div class="columns small-10 large-12" id="contenedor_mq" style="font-size:9px; padding: 0; width: 100%; margin: 0;">	</div>
							<div class="columns small-10 large-12" id="cont_total_mq" style="background: #6f8197; color: black; display: none; padding-top: 5px">
								<div class="columns small-10 large-8"><?php echo lang('total') ?> </div>
								<div class="columns small-10 large-4">
									<input type="hidden" name="mat[total]" id="monto_total_mq"  value="0" > 
									<input type="hidden" name="mat[cant]" id="cant_insumos_mq"  value="0" > 
									<input type="hidden" name="mat[cant_eliminados]" id="cant_deleted_mq"  value="0" > 
									<p id="txt_monto_total_mq"></p>
							  </div>
							</div>
							<div class="columns small-10 large-12" id="contenedor_eliminados_mq" style="font-size:9px;">	</div>

					<br>
					<input type="hidden" name="mat[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>"  > 
				</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_mq'), lang('registrar')); ?>
			</div>
		</form>
		</div>
	


<!-- fin agregar herramientas -->

<!-- Modal Editar item  -->
<div class="reveal" id="edititem" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('editar-item') ?>">
    	<h3 class="center"> <?php echo lang('editar.item') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend></legend>
	

			<div class="large-12 columns">
				<label>
					<?php echo lang('grupo') ?>
					 <?php echo  form_dropdown(array('name'=>'item[grupo]','id'=>'item_grupo_edit' , 'required'=>'required'), $dropdown_grupo) ?>
							<input type="hidden" name="grupo_ant" id="grupo_ant">
				</label>
			</div>
			

			<div class="large-12 columns">
				<label>
						<?php echo lang('subgrupo') ?>
						<select name="item[subgrupo]" id="item_subgrupo_edit">
								<option value="">SELECCIONAR</option>
						</select>
							<input type="hidden" name="subgrupo_ant" id="subgrupo_ant">
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="item[item]" maxlength="100" class="casilla" keypress="return check(event)" id="item_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
					<input type="hidden" name="id_item" value="" id="id_item_edit">
				</label>
			</div>

			<div class="columns small-10 large-12">  
			  			 <label>	<?php echo lang('insumo.medida') ?> 
          			<select class="itemName form-control" style="width:500px; display: none"  name="item[id_unidad]"></select>
      			</label>
      			<input type="hidden" name="unidad_medida" id="unidad_medida_ant" style="width:500px; border-radius: 3px; height: 25px;">
      			<input type="hidden" name="id_unidad_medida" id="id_unidad_medida_ant">
  	</div>

  		
	</fieldset>


			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('item[estado]', $estado, null, array('id'=>'item_estado_edit')) ?>
				</label>
			</div>
			
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_item', 'class'=>'button palette-Teal-400 bg'), lang('editar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar item -->



<!-- Modal recalcular item  -->

<div class="reveal" id="recalcular" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('recalcular-item') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('recalcular') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend> Recalcular Precios Unitarios por periodos de tiempo</legend>
			
			<div class="large-12 columns">				
					<label><?php echo lang('item.i'); ?>
						<input type="text" name="recalcular[nombre_item]" id='nombre_item_rc' readonly="readonly" style="font-size: 10px !important;">
						<input type="hidden" name="recalcular[id_item]" id='id_item_rc'>
				    </label>			
			</div>


			<div class="large-12 columns">
				<!--div class="large-6 columns" -->

					<label>
						<?php echo lang('fecha.impresion') ?>
						<input type="date" name="recalcular[fecha]" required="required">
				
					</label>
				<!--/div>
			

				<div class="large-6 columns">
					<label>
							<?php //echo lang('fecha.f') ?>
							<input type="date" name="recalcular[fecha_fin]" >
					</label>
				</div -->
			</div>


			

  		
	</fieldset>

		
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg'), lang('recalc')); ?>
			</div>
		</div>
	</form>
</div>


<!-- Fin recalcular item -->
<?php $this->load->view('seccion/pie'); ?>

<script type="text/javascript" charset="utf-8">



/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");
	$('#txt_monto_total').innerHTML(0);

	$('#$monto_total').val(0);

});
/**/
function limpiar(){
$('.casilla').val("");
	$('#txt_monto_total').innerHTML(0);

	$('#$monto_total').val(0);
}

// adjuntar archivos
$('.archivos').click(function() {

		var id_item = $(this).attr('content');
			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_archivo").val(item.id_item);
				$("#item_archivo").val(item.item); 
				$("#item_especificacion_ant_txt").val(item.especificacion); 
				$("#item_ficha_ant_txt").val(item.ficha); 
				$("#item_especificacion_ant_enl").attr('href', item.especificacion); 
				$("#item_ficha_ant_enl").attr('href', item.ficha); 
				if(item.especificacion==null){  $("#item_especificacion_ant_enl").html("<br>No se gargó la especificación técnica"); }
				else{$("#item_especificacion_ant_enl").html("<br>Ver Archivo existente");}

				if(item.ficha==null){  $("#item_ficha_ant_enl").html("<br>No se gargó la ficha técnica"); }
				else{$("#item_ficha_ant_enl").html("<br>Ver Archivo existente");}
			});

});

// recalcular_form

$('.recalcular').click(function() {

	var id_item = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_rc").val(item.id_item);
				$("#nombre_item_rc").val(item.item);
			});

});
		// fin adjuntar archivos
	$('.edititem').click(function() {

		var id_item = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_edit").val(item.id_item);
				$("#item_grupo_edit").val(item.grupo);
				$("#item_edit").val(item.item);
				//$("#item_especificacion_edit_txt").val(item.especificacion); 
			//	$("#item_ficha_edit_txt").val(item.ficha); 
			    $("#item_especificacion_edit_span").attr('href', item.especificacion); 
				$("#item_ficha_edit_span").attr('href', item.ficha); 
				$("#unidad_medida_ant").val(item.nombre_unidad_medida);
				$("#id_unidad_medida_ant").val(item.id_unidad_medida);
				//$(".select2-selection__placeholder").html(item.nombre_unidad_medida);

					if(	$("#item_grupo_edit").val()!=null)
							{
									 $.getJSON("<?php echo site_url('Servicio/getSubgrupos');?>", { id_grupo: $("#item_grupo_edit").val()})
	              .done(function(data)
	               {
	                     var select = document.getElementById("item_subgrupo_edit");
	                         select.options.length = 0;

	                     var miOption=document.createElement("option");
	                         miOption.text = "SELECCIONAR";
	                         miOption.value = null;
	                         item_subgrupo_edit.appendChild(miOption); 
	                                                       
	                           for(var i=0; i<  Object.keys(data).length;  i++)
	                              {
	                               // Añadimos las propiedades value y label
	                               
	                                 miOption=document.createElement("option");
	                                 miOption.text = data[i].descripcion;  
	                                 miOption.setAttribute("value",data[i].id_subgrupo); 
	                                 item_subgrupo_edit.appendChild(miOption);

						                               	if($("#item_subgrupo_edit").val(item.subgrupo)===data[i].id_subgrupo){
						                               				 miOption.setAttribute("selected",true); 
						                               	}
	                               }
	                 });
	             
							}

				$("#item_subgrupo_edit").val(item.subgrupo); 
				
			});
	});

	



/* combos dinamicos*/

$(document).ready(function(){  

$("#item_grupo").on('change' ,function() {
 

     var valueSelected = $("#item_grupo :selected").val(); 
      if(valueSelected!=""){

          $.getJSON("<?php echo site_url('Servicio/getSubgrupos');?>", { id_grupo: valueSelected })
              .done(function(data)
               {
                     var select = document.getElementById("item_subgrupo");
                         select.options.length = 0;

                     var miOption=document.createElement("option");
                         miOption.text = "SELECCIONAR";
                         miOption.value = null;
                         item_subgrupo.appendChild(miOption);//ya no genera el  combo 
                                                       
                           for(var i=0; i<  Object.keys(data).length;  i++)
                              {
                               // Añadimos las propiedades value y label
                                 miOption=document.createElement("option");
                                 miOption.text = data[i].descripcion;  
                                 miOption.setAttribute("value",data[i].id_subgrupo);
                                 item_subgrupo.appendChild(miOption);
                               }
                 });
        				}
           else{    alert("Seleccionar un grupo");}
                                  
   });
});



/*fin combo dinamico*/


/* combos dinamicos edit*/

$(document).ready(function(){  

$("#item_grupo_edit").on('change' ,function() {
 

     var valueSelected = $("#item_grupo_edit :selected").val(); 
      if(valueSelected!=""){

          $.getJSON("<?php echo site_url('Servicio/getSubgrupos');?>", { id_grupo: valueSelected })
              .done(function(data)
               {
                     var select = document.getElementById("item_subgrupo_edit");
                         select.options.length = 0;

                     var miOption=document.createElement("option");
                         miOption.text = "SELECCIONAR";
                         miOption.value = null;
                         item_subgrupo_edit.appendChild(miOption);
                                                       
                           for(var i=0; i<  Object.keys(data).length;  i++)
                              {
                               // Añadimos las propiedades value y label
                                 miOption=document.createElement("option");
                                 miOption.text = data[i].descripcion;  
                                 miOption.setAttribute("value",data[i].id_subgrupo);
                                 item_subgrupo_edit.appendChild(miOption);
                               }
                 });
        				}
           else{    alert("Seleccionar un grupo");
           		$("#item_subgrupo_edit").val(null);
          }
                                  
   });
});



/*fin combo dinamico*/

</script>
<script>
$('.mat-item').click(function() {

		var id_item = $(this).attr('content');
		var tipo="1";
		var i= $("#contenedor_material > div").length ; 
		var cont= $("#contenedor_eliminados > div").length ; 

						for(var k=0; k<i; k++)
						{
							$('#fila'+k+'').remove();

						}
						for(var c=0; c<cont; c++){
							$('#del_item'+c+'').remove(); 

						}

			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {

				document.getElementById("nombre_item").innerHTML=item.item;
				document.getElementById("unidad_item").innerHTML=item.nombre_unidad_medida;
				$("#id_item_box").val(item.id_item);
					if(item.precio===null){$('#monto_total_precio').val(0);
						 $('#monto_total_precio_sp').html(0);}
					else{
							$('#monto_total_precio').val(item.precio);
							$('#monto_total_precio_sp').html(formatNumber.new(item.precio));
						}

			});

			//consultamos si hay materiales asignados 
			
			$.getJSON("<?php echo site_url('servicio/getItem_insumos');?>", { id: id_item , tipo:tipo})
			.done(function(insumos) {
				var objetoJson=insumos;
					var cantidadMateriales = Object.keys(objetoJson).length; 

					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadMateriales; i++){ 
						agregar_regilla('div_cant', 'c_cantidad',insumos[i].cantidad,'fila', 'div1', 'c1', insumos[i].id_insumo, 'c2',insumos[i].descripcion,'div2', 'c3',insumos[i].precio,'div4', 'c5', insumos[i].medida, i,'boton_m','monto_total', 'txt_monto_total','contenedor_material','contenedor_eliminados', 'id_item_box','cant_deleted','div_parcialm','caja_parcialm');
						
						var monto_total=$('#monto_total').val(); 
               					
               			var parcial=insumos[i].cantidad * insumos[i].precio; 
						var total=parseFloat(monto_total)+ parseFloat(parcial); 
							total=total.toFixed(2);
                 			$('#monto_total').val(total);
                 			$('#cant_insumos').val(i);
                 			
                 			$('#cont_total').show();
                 			document.getElementById('txt_monto_total').innerHTML=formatNumber.new(total, "Bs.");
					}

			});
	});

</script>
<script>
		$(document).ready(function(){  
			$("#agregar").on('click' ,function() { 
				
				var ins=$('#item_material :selected').val(); 
			
					 $.getJSON("<?php echo site_url('Servicio/getInsumo_mat');?>", { id_ins: ins}) 
               			.done(function(datos) {
               				// crear grilla
               				var cant=$('#cantidad').val();
               				var id_insumo=datos[0].id_insumo; 
               				var insumo=datos[0].descripcion;
               				var precio=datos[0].precio; 
               				var unidad_medida=datos[0].nombre_unidad_medida;
               				var cod=datos[0].cod;
               				
               				var i= $("#contenedor_material > div").length; 
               				var r=0;
               				//antes de crear fila verificar si no esta repetido
               				for(var c=0; c<i; c++)
								{ var id='#c1'+c+'';
									var id_ins=$(id).val();
										if(id_ins===id_insumo)	{ r=1; alert("El elemento ya se encuentra en la lista");  }
								}
				if($('#cantidad').val()==""){alert ("ingrese cantidad"); $('#cantidad').focus(); }
						else{
							if(r===0){               				
               						agregar_regilla('div_cant', 'c_cantidad',cant, 'fila', 'div1', 'c1',id_insumo, 'c2', insumo, 'div2', 'c3', precio, 'div4', 'c5', unidad_medida, i, 'boton','monto_total', 'txt_monto_total','contenedor_material','contenedor_eliminados', 'id_item_box','cant_deleted','div_parcialm','caja_parcialm');
                       				}
               				
               				}
               				var monto_total=$('#monto_total').val(); 
               					
               				var parcial=cant * precio; 
               				var total=parseFloat(monto_total)+ parseFloat(parcial); 
               					total=total.toFixed(2);
                 			$('#monto_total').val(total);
                 			$('#cant_insumos').val(i);
                 			
                 			$('#cont_total').show();
                 			document.getElementById('txt_monto_total').innerHTML=formatNumber.new(total, "Bs.");

                 				var valor_item=$("#id_item_box").val();

                 		 actualizar_precio(valor_item, 'monto_total',parcial, 'agregar');   


                  });
              
   

				});
		});

	</script>

<script>
	// llenado datos basico form mano de obra
$('.mano-obra').click(function() {

		var id_item = $(this).attr('content');
		var tipo="2";
		var i= $("#contenedor_mano_obra > div").length ; 
		var cont= $("#contenedor_eliminados_mano_obra > div").length ; 

						for(var k=0; k<i; k++)
						{
							$('#fila_mo'+k+'').remove();

						}
						for(var c=0; c<cont; c++){
							$('#del_item'+c+'').remove(); 

						}

			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {

				document.getElementById("nombre_item_mo").innerHTML=item.item;
				document.getElementById("unidad_item_mo").innerHTML=item.nombre_unidad_medida;
				$("#id_item_box_mano_obra").val(item.id_item);

				if(item.precio===null){$('#monto_total_reg_precio').val(0);
					 $('#monto_total_reg_precio_sp').html(0);
					}
					else{
						$('#monto_total_reg_precio').val(item.precio);
						$('#monto_total_reg_precio_sp').html(formatNumber.new(item.precio));
						}
				
			});

			//consultamos si hay materiales asignados 
			
			$.getJSON("<?php echo site_url('servicio/getItem_insumos');?>", { id: id_item , tipo:tipo})
			.done(function(insumos) {
				var objetoJson=insumos;
					var cantidadMateriales = Object.keys(objetoJson).length; 

					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadMateriales; i++){ 
						agregar_regilla('div_cant_mo', 'c_cantidad_mo',insumos[i].cantidad,'fila_mo', 'div1_mo', 'c1_mo', insumos[i].id_insumo,  'c2_mo',insumos[i].descripcion,'div2_mo', 'c3_mo',insumos[i].precio,'div4_mo', 'c5_mo', insumos[i].medida, i,'boton_mo','monto_total_reg', 'txt_monto_total_reg','contenedor_mano_obra','contenedor_eliminados_mano_obra', "id_item_box_mano_obra",'cant_deleted_reg','div_parcial','caja_parcial');
						
						var monto_total=$('#monto_total_reg').val(); 
               					
               			var parcial=insumos[i].cantidad * insumos[i].precio; 
								var total= parseFloat(monto_total)+ parseFloat(parcial); 
									total=total.toFixed(2);
                 			$('#monto_total_reg').val(total);
                 			$('#cant_insumos_reg').val(i);                 			
                 			$('#cont_total_reg').show();
                 			document.getElementById('txt_monto_total_reg').innerHTML= formatNumber.new(total, "Bs.");
					}

			});
	});
	//fin llenado basico form mano de obra	
</script>
<script>
	// script para crear grillas mano de obra

		$(document).ready(function(){  
			$("#agregar_reg").on('click' ,function() { 
				
				var ins=$('#item_mano_obra :selected').val(); 
				
					 $.getJSON("<?php echo site_url('Servicio/getInsumo_mat');?>", { id_ins: ins}) 
               			.done(function(datos) {
               				// crear grilla
               				var cant=$('#cantidad_reg').val();
               				var id_insumo=datos[0].id_insumo; 
               				var insumo=datos[0].descripcion;
               				var precio=datos[0].precio; 
               								precio=parseFloat(precio).toFixed(3);
               				var unidad_medida=datos[0].nombre_unidad_medida;
               				var cod=datos[0].cod;
               	
               				
               				var i= $("#contenedor_mano_obra > div").length; 
               				var r=0;
               				//antes de crear fila verificar si no esta repetido
               				for(var c=0; c<i; c++)
								{ var id='#c1_mo'+c+'';
									var id_ins=$(id).val();
										if(id_ins===id_insumo)	{ r=1; alert("El elemento ya se encuentra en la lista"); }
								}
				if($('#cantidad_reg').val()==""){alert ("ingrese cantidad"); $('#cantidad_reg').focus(); }
						else{
							if(r===0){              				
               						agregar_regilla('div_cant_mo', 'c_cantidad_mo',cant, 'fila_mo', 'div1_mo', 'c1_mo',id_insumo, 'c2_mo', insumo, 'div2_mo', 'c3_mo', precio, 'div4_mo', 'c5_mo', unidad_medida, i, 'boton_mo','monto_total_reg', 'txt_monto_total_reg','contenedor_mano_obra','contenedor_eliminados_mano_obra', 'id_item_box_mano_obra','cant_deleted_reg','div_parcial','caja_parcial');
                       				}
               				
               				}
               				var monto_total=$('#monto_total_reg').val(); 
               					
               				var parcial=cant * precio; 
               				var total=parseFloat(monto_total)+ parseFloat(parcial); 
               				total=total.toFixed(2);
                 			$('#monto_total_reg').val(total);
                 			$('#cant_insumos_reg').val(i);
                 			
                 			$('#cont_total_reg').show();
                 			document.getElementById('txt_monto_total_reg').innerHTML=formatNumber.new(total, "Bs.");

                 			var valor_item=$("#id_item_box_mano_obra").val();
                 		     actualizar_precio(valor_item, 'monto_total_reg', parcial,'agregar');
                 			

                       	 });
				});
		});

	// fin mano de obra
	
	// agregar maquinario, equipo herramientas
	
	
$('.maquinarias').click(function() {

		var id_item = $(this).attr('content');
		var tipo="3";
		var i= $("#contenedor_mq > div").length ; 
		var cont= $("#contenedor_eliminados_mq > div").length ; 

						for(var k=0; k<i; k++)
						{
							$('#fila_mq'+k+'').remove();

						}
						for(var c=0; c<cont; c++){
							$('#del_item_mq'+c+'').remove(); 

						}

			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {

				document.getElementById("nombre_item_mq").innerHTML=item.item;
				document.getElementById("unidad_item_mq").innerHTML=item.nombre_unidad_medida;
				$("#id_item_box_mq").val(item.id_item);

					if(item.precio==null){
						$('#monto_total_mq_precio').val(0);
						$('#monto_total_mq_precio_sp').html(0);
						}else{
							$("#monto_total_mq_precio").val(item.precio);
							$("#monto_total_mq_precio_sp").html(formatNumber.new(item.precio));
							}
						
				
			});

			//consultamos si hay materiales asignados 
			
			$.getJSON("<?php echo site_url('servicio/getItem_insumos');?>", { id: id_item , tipo:tipo})
			.done(function(insumos) {
				var objetoJson=insumos;
					var cantidadMateriales = Object.keys(objetoJson).length; 

					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadMateriales; i++){ 
						agregar_regilla('div_cant_mq', 'c_cantidad_mq',insumos[i].cantidad,'fila_mq', 'div1_mq', 'c1_mq', insumos[i].id_insumo,  'c2_mq',insumos[i].descripcion,'div2_mq', 'c3_mq',insumos[i].precio,'div4_mq', 'c5_mq', insumos[i].medida, i,'boton_mq','monto_total_mq', 'txt_monto_total_mq','contenedor_mq','contenedor_eliminados_mq', 'id_item_box_mq','cant_deleted_mq','div_parcial_mq','caja_parcial_mq');
						
						var monto_total=$('#monto_total_mq').val(); 
               					
               			var parcial=insumos[i].cantidad * insumos[i].precio; 
																		var total= parseFloat(monto_total)+ parseFloat(parcial); 
																						total=total.toFixed(2);
                 			$('#monto_total_mq').val(total);
                 			$('#cant_insumos_mq').val(i);
                 			
                 			$('#cont_total_mq').show();
                 			document.getElementById('txt_monto_total_mq').innerHTML= formatNumber.new(total, "Bs.");
					}
			});
	});
	//fin llenado basico form maquinaria
</script>




<script>
	// script para crear grillas maquinaria

		$(document).ready(function(){  
			$("#agregar_mq").on('click' ,function() { 
				
				var ins=$('#item_mq :selected').val(); 
				
					 $.getJSON("<?php echo site_url('Servicio/getInsumo_mat');?>", { id_ins: ins}) 
               			.done(function(datos) {
               				// crear grilla
               				var cant=$('#cantidad_mq').val();
               				var id_insumo=datos[0].id_insumo; 
               				var insumo=datos[0].descripcion;
               				var precio=datos[0].precio; 
               					precio=parseFloat(precio).toFixed(3);
               				var unidad_medida=datos[0].nombre_unidad_medida;
               				var cod=datos[0].cod;
               				
               				var i= $("#contenedor_mq > div").length; 
               				var r=0;
               				//antes de crear fila verificar si no esta repetido
               				for(var c=0; c<i; c++)
																					{ var id='#c1_mq'+c+'';
																						var id_ins=$(id).val();
																							if(id_ins===id_insumo)	{ r=1; alert("El elemento ya se encuentra en la lista"); }
																					}
				if($('#cantidad_mq').val()==""){alert ("ingrese cantidad"); $('#cantidad_mq').focus(); }
						else{
							if(r===0){              				
               						agregar_regilla('div_cant_mq', 'c_cantidad_mq',cant, 'fila_mq', 'div1_mq', 'c1_mq',id_insumo, 'c2_mq', insumo, 'div2_mq', 'c3_mq', precio, 'div4_mq', 'c5_mq', unidad_medida, i, 'boton_mq','monto_total_mq', 'txt_monto_total_mq','contenedor_mq','contenedor_eliminados_mq', 'id_item_box_mq','cant_deleted_mq','div_parcial_mq','caja_parcial_mq');
                       				}
               				
               				}
               				var monto_total=$('#monto_total_mq').val(); 
               					
               				var parcial=cant * precio; 
               				var total=parseFloat(monto_total)+ parseFloat(parcial); 
               				total=total.toFixed(2);
                 			$('#monto_total_mq').val(total);
                 			$('#cant_insumos_mq').val(i);
                 			
                 			$('#cont_total_mq').show();
                 			document.getElementById('txt_monto_total_mq').innerHTML=formatNumber.new(total, "Bs.");
                 			var valor_item=$("#id_item_box_mq").val();
                 		 actualizar_precio(valor_item, 'monto_total_mq', parcial,'agregar');
                       	 });

               	 
				});
		});

	// fin mano de obra
	// fin maquinaria
			function agregar_regilla(id_d3, id_c4,cant, id_fila, id_d1, id_c1, id_insumo, id_c2, insumo,id_d2, id_c3, precio, id_d4, id_c5, unidad_medida, i, id_boton, id_caja_monto, id_txt_monto, id_contenedor_elem, contenedor_eliminados, dato_item, contador_eliminados,box_parcial,b_parcial)
        {

        	var id_caja_m=id_caja_monto; 
        	var valor_item=$('#'+dato_item+'').val();
        //	var id_caja_monto=id_caja_monto.id;
             var div1=document.createElement("div");
                 div1.setAttribute('class', 'columns small-10 large-12 grid');
                 div1.setAttribute('style', 'width:100%; padding:0px; margin-rigth:1px');
                 div1.setAttribute('id', ''+id_fila+i+'');
                 if((i%2)==0){
                           div1.setAttribute('style', 'background-color: #dfe; ');
                       }
                       else{div1.setAttribute('style', 'background-color: #ffffff; ');}

                 document.getElementById(''+id_contenedor_elem+'').appendChild(div1); // creamos div contenedor de fila

                 var id_div=id_fila+i;
                 var divelem1=document.createElement("div");
					divelem1.setAttribute('class', 'columns small-10 large-2');
					divelem1.setAttribute('id', id_d1+i); //col_id
					divelem1.setAttribute('style', 'font-size:11px;  border: 0; padding:5px 0px; width:100%');
                	document.getElementById(id_div).appendChild(divelem1); // creamos div contenedor de id_insumo

                // creamos caja id_insumo
                 var caja1=document.createElement("input");
					caja1.setAttribute('type','hidden');
					caja1.setAttribute('name','id_insumo-'+i);
					caja1.setAttribute('id', id_c1+i);
					caja1.setAttribute('value', id_insumo);
                     document.getElementById(id_d1+i).appendChild(caja1);
                     // caja insumo
                  var caja2=document.createElement("input");
						caja2.setAttribute('type','hidden');
						caja2.setAttribute('name','insumo'+i);
						caja2.setAttribute('id', id_c2+i);
						caja2.setAttribute('value', insumo);
			                 	 

			      var txt1=document.createElement("span");
			          node1=document.createTextNode(insumo);
			          txt1.appendChild(node1);
                 	    document.getElementById(id_d1+i).appendChild(caja2);
                 	    document.getElementById(id_d1+i).appendChild(txt1);

                
                  var divelem2=document.createElement("div");
                      divelem2.setAttribute('class', 'columns small-10 large-2');
                      divelem2.setAttribute('id', id_d4+i);//col_unidad
                      divelem2.setAttribute('style', 'font-size:11px;   padding:5px 0px;');
                      document.getElementById(id_div).appendChild(divelem2); 

                       // caja unidad
			      var caja3=document.createElement("input");
											  caja3.setAttribute('type','hidden');
											  caja3.setAttribute('name','unidad'+i);
											  caja3.setAttribute('id', id_c5+i);
											  caja3.setAttribute('value', unidad_medida);
						                 	 		                     
				 var txt2=document.createElement("span");
			          node2=document.createTextNode(unidad_medida);
			          txt2.appendChild(node2);
			          document.getElementById(id_d4+i).appendChild(caja3);
			          document.getElementById(id_d4+i).appendChild(txt2);

                     // caja cantidad
                      
                  var divelem3=document.createElement("div");
                      divelem3.setAttribute('class', 'columns small-10 large-2');
                      divelem3.setAttribute('id', id_d3+i);
                     
                      document.getElementById(id_div).appendChild(divelem3); 

                      // caja cantidad
			     var caja4=document.createElement("input");
											 caja4.setAttribute('type','hidden');
											 caja4.setAttribute('name','cant'+i);
											 caja4.setAttribute('id', id_c4+i);
											 caja4.setAttribute('value', cant);
				var txt3=document.createElement("span");
					txt3.setAttribute('style', 'font-size:11px;  padding:5px 7px;');
			        node3=document.createTextNode(cant);
			        txt3.appendChild(node3);
			        document.getElementById(id_d3+i).appendChild(caja4);
			        document.getElementById(id_d3+i).appendChild(txt3);
                				


                     // caja unitario
                      
                  var divelem4=document.createElement("div");
                      divelem4.setAttribute('class', 'columns small-10 large-2');
                      divelem4.setAttribute('id', id_d2+i);
                      
                      document.getElementById(id_div).appendChild(divelem4); 

                      // caja unitario
                      precio=parseFloat(precio).toFixed(3);
			      var caja5=document.createElement("input");
											  caja5.setAttribute('type','hidden');
											  caja5.setAttribute('name','unitario'+i);
											  caja5.setAttribute('id', id_c3+i);
											  caja5.setAttribute('value',precio );
				var txt4=document.createElement("span");
					txt4.setAttribute('style', 'font-size:11px;   padding:5px 7px;');
			        node4=document.createTextNode(precio);
			        txt4.appendChild(node4);
			        document.getElementById(id_d2+i).appendChild(caja5);
			        document.getElementById(id_d2+i).appendChild(txt4);



			                  // caja parcial
                      
                  var divelem5=document.createElement("div");
                      divelem5.setAttribute('class', 'columns small-10 large-2');
                      divelem5.setAttribute('id', box_parcial+i);
                      
                      document.getElementById(id_div).appendChild(divelem5); 

                      // caja parcial
                 var parcial= precio  *  cant;
                 	 parcial=parseFloat(parcial).toFixed(2);
                
			    var caja6=document.createElement("input");
					caja6.setAttribute('type','hidden');
					caja6.setAttribute('name','parcial'+i);
					caja6.setAttribute('id', b_parcial+i);
					caja6.setAttribute('value', parcial);
					caja6.setAttribute('class', 'casilla');

				 var txt5=document.createElement("span");
			       	 txt5.setAttribute('style', 'font-size:11px;  padding:5px 7px;');
			         node5=document.createTextNode(formatNumber.new(parcial, "Bs."));
			         txt5.appendChild(node5);
			         document.getElementById(box_parcial+i).appendChild(caja6);
			         document.getElementById(box_parcial+i).appendChild(txt5);



                //  div boton
                              
                  	var divelemb=document.createElement("div");
                       divelemb.setAttribute('class', 'columns small-10 large-2');
                       divelemb.setAttribute('id', id_boton+i);
                       divelemb.setAttribute('style', 'font-size:11px;  border: 0; padding-left:8px  ');
                		document.getElementById(id_div).appendChild(divelemb); 

                 // boton
                   var cajab=document.createElement("a");
                       cajab.setAttribute('href','#');
                       cajab.setAttribute('tille','Quitar');
                       cajab.setAttribute('style', 'display:block; padding:5px 7px;');
                       cajab.setAttribute('onclick',"quitar("+id_fila+i+","+id_insumo +" , "+b_parcial+i+","+id_caja_m+","+id_txt_monto+","+contenedor_eliminados+","+valor_item+","+contador_eliminados+")");

                	 var elem_i=document.createElement("i");
                      elem_i.setAttribute('class', "fontello-minus miboton");
                      cajab.appendChild(elem_i);
                      document.getElementById( id_boton+i).appendChild(cajab);
                      $('.material').val("").trigger("change");
             								
        }    

// quitar funciones


function quitar(elemento,id_insumo,parcial, id_caja_monto, id_txt_monto, contenedor_eliminados, dato_item, contador_eliminados){
    var node = elemento.id; 
    
    var cont_eliminados= contenedor_eliminados.id;
    var id_item = dato_item;  
    var j= $('#'+cont_eliminados+ '> div').length ; 
    //buscar el item a eliminar en la base de datos
    $.getJSON("<?php echo site_url('servicio/getItem_insumo');?>", { id: id_item, id_ins: id_insumo })
    .done(function(dato) {
        if(dato){
        			id_f="del_ins";
        			id_i="del_item"; 
                   crear_elemento_eliminar(dato.id_item_insumo, j,id_i,	id_f, contenedor_eliminados,contador_eliminados);
                }
    });
        var subt=parcial.id; 
        var descuento=$('#'+subt+'').val();  
        var monto_total=$(id_caja_monto).val();  
        var nuevo_total=monto_total - descuento;
        $(id_caja_monto).val(nuevo_total);    
        $(id_txt_monto).html("Bs. "+nuevo_total); 
        var box=id_caja_monto.id; 

         actualizar_precio(id_item, box, descuento, 'quitar');
        $('#'+node+'').remove();  
      
}


// crear array de items a eliminar
// 
function crear_elemento_eliminar(id_item, j, id_del_fila, id_del_item, id_contenedor,contador_eliminados){

     var div1=document.createElement("div");
                 div1.setAttribute('class', 'columns small-10 large-12 ');
                 div1.setAttribute('id', id_del_fila+j);
                 $(id_contenedor).append(div1); // creamos div contenedor de fila

       // creamos caja id_funcion
                 var caja1=document.createElement("input");
                      caja1.setAttribute('type','hidden');
                      caja1.setAttribute('name','del_id_item-'+j);
                      caja1.setAttribute('id', id_del_item+j);
                      caja1.setAttribute('value', id_item);
                     
                     document.getElementById(id_del_fila+j).appendChild(caja1);
                     var id_box_cont=contador_eliminados.id; 
                     var nombre_cont= id_contenedor.id;  
                   		var cont= $('#'+nombre_cont+ '> div').length ; 
                     $('#'+id_box_cont+'').val(cont);

}

// guardar material
$(document).ready(function(){  
			$("#guardar_insumos").on('click' ,function() { 
			var i= $("#contenedor_material > div").length ; 
			$("#cant_insumos").val(i); 
			});
		});

//guardar mano de obra
$(document).ready(function(){  
			$("#guardar_mano_obra").on('click' ,function() { 
			var i= $("#contenedor_mano_obra > div").length ; 
			$("#cant_insumos_reg").val(i); 
			});
		});

//guardar maquinaria
$(document).ready(function(){  
			$("#guardar_mq").on('click' ,function() { 
			var i= $("#contenedor_mq > div").length ; 
			$("#cant_insumos_mq").val(i); 
			});
		});

// actualizacion precio item

 function actualizar_precio(id_item, id_caja_monto, monto_insumo, accion){  
 				var monto=0;
 			    var acum=0;
 				var id_box=id_caja_monto+"_precio";  
 				var id_box_sp=id_caja_monto+"_precio_sp";  
 			 
    			acum =$('#'+id_box+'').val(); 
    				if(accion=="quitar"){

    				monto= parseFloat(acum)- parseFloat(monto_insumo); 
    				}
    				else if(accion=="agregar"){
    					monto= parseFloat(acum)+ parseFloat(monto_insumo); 
    				}
    				//monto= parseFloat(acum)+parseFloat(monto_grilla); 
    			 $('#'+id_box+'').val(monto);
    				 
    			 $('#'+id_box_sp+'').html(formatNumber.new(monto)); 
    			  $(".reset").val("");
    			 $('.material').empty().trigger("change");
    			
   
   
 }

</script>

<script type="text/javascript">


      $('.material').select2({
        placeholder: '--- Seleccionar ---',
         allowClear: true ,
        ajax: {
          url: 'Search_insumos_mat',
          dataType: 'json',
          delay: 100,
          processResults: function (data) { 
            return {
              results: data
            }; 
          },
          cache: true
        }
      });

 

</script>

<script type="text/javascript">


      $('.mano').select2({
        placeholder: '--- Seleccionar ---',
         allowClear: true ,
        ajax: {
          url: 'Search_insumos_mano',
          dataType: 'json',
          delay: 100,
          processResults: function (data) { 
            return {
              results: data
            }; 
          },
          cache: true
        }
      });

 

</script>

<script type="text/javascript">


      $('.maquinarias').select2({
        placeholder: '--- Seleccionar ---',
         allowClear: true ,
        ajax: {
          url: 'Search_insumos_maquinaria',
          dataType: 'json',
          delay: 100,
          processResults: function (data) { 
            return {
              results: data
            }; 
          },
          cache: true
        }
      });

 

</script>

<script>
	// funcion para dar formato de miles a las sumas totales
	var formatNumber = {
 separador: ",", // separador para los miles
 sepDecimal: '.', // separador para los decimales
	 formatear:function (num){
	 num +='';
	 var splitStr = num.split('.');
	 var splitLeft = splitStr[0];
	 var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
	 var regx = /(\d+)(\d{3})/;
			 while (regx.test(splitLeft)) {
			 splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
			 }
	 			return this.simbol + splitLeft +splitRight;
	 },
	 new:function(num, simbol){
	 this.simbol = simbol ||'';
	 return this.formatear(num);
	 }
};


// para validacion
function validarNum(event, element, _float){
	event = event || window.event;
	var charCode = event.which || event.keyCode;
	if (charCode == 8 || charCode == 13 || (_float ? (element.value.indexOf('.') == -1 ? charCode == 46 : false) : false))
		return true;
	else if ((charCode < 48) || (charCode > 57))
		return false;
	return true;
}



//validacion dse patrones
//



$(document).on('keydown', 'input[pattern]', function(e){
  var input = $(this);
  var oldVal = input.val();
  var regex = new RegExp(input.attr('pattern'), 'g');

  setTimeout(function(){
    var newVal = input.val();
    if(!regex.test(newVal)){
      input.val(oldVal); 
    }
  }, 0);
});




function check(e) {
    tecla = (document.all) ? e.keyCode : e.which;

    //Tecla de retroceso para borrar, siempre la permite
    if (tecla == 8) {
        return true;
    }

    // Patron de entrada, en este caso solo acepta numeros y letras
    patron = /^[a-zA-Z0-9,.!? ]*$/;
    tecla_final = String.fromCharCode(tecla);
    return patron.test(tecla_final);
}


</script>


