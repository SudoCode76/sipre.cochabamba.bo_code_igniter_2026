<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>
<style>
label, input, select, textarea{
    color: black !important;
    font-size:14px !important;
    text-transform: none !important ;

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
	                <span><?php echo lang('gestion.solicitud') ?></span>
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
	                                <th><?php echo lang('descripcion') ?></th>
	                                <th><?php echo lang('insumo.precio') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
	                                <th><?php echo lang('insumo.fecha') ?></th>
	                                <th><?php echo lang('insumo.estado') ?></th>
	                                <th><?php echo lang('solicitante') ?></th>
	                                <th><?php echo lang('ubicacion') ?></th>
	                                <th><?php echo lang('justificacion') ?></th>
	                                <th><?php echo lang('notificacion') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                             

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>


								<?php foreach ($solicitud_insumo as $insumo): ?>
									<tr>
									<td><?php echo $numero ?></td>
										<td><?php echo $insumo->descripcion ?></td>
										<td><?php echo $insumo->precio ?></td>
										<td><?php echo $insumo->nombre_unidad_medida ?></td>
										<td><?php echo $insumo->fecha ?></td>
										<td><?php if($insumo->estado_aprobacion === 'AP'){ echo "APROBADO"; } 
										else if($insumo->estado_aprobacion === 'PD'){ echo "PENDIENTE"; } 
										else if($insumo->estado_aprobacion === 'RC'){ echo "RECHAZADO"; } 

										 'RECHAZADO' ;?></td>
										<td><?php echo $insumo->nombre_completo?></td>
										<td><?php echo $insumo->ubicacion ?></td>
										<td><?php echo $insumo->justificacion ?></td>
										<td><?php echo $insumo->notificacion ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $insumo->id_solicitud ?>">
											
												<?php if($insumo->estado_aprobacion==="PD") {  ?>
													<button data-open="gestionarsolicitud" class="button palette-Teal-600 bg tooltipster-swinging gestionarsolicitud" title="<?php echo lang('gestion.solicitud') ?>" content="<?php echo $insumo->id_solicitud ?>">
													<i class="fontello-edit" ></i>
						                          	</button>
												<?php }
												 else {  ?>
														
													<button data-open="revertirsolicitud" class="button palette-Geen-600 bg tooltipster-swinging revertirsolicitud" title="<?php echo lang('revertir.solicitud') ?>" content="<?php echo $insumo->id_solicitud ?>">
													<i class="fontello-reply" ></i>
						                          	</button>
														


											<?php	 }?>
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


<!-- Modal Gestionar solicitud  -->
<div class="reveal" id="gestionarsolicitud" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-condicion-solicitud') ?>">
    	<h3 class="center"> <?php echo lang('condicion.solicitud') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="solicitud[descripcion]" maxlength="100" id="descripcion_edit" readonly="readonly">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" required  name="solicitud[precio]"  pattern="^\d*(\.\d{0,2})?$"  class="casilla" id="precio_edit" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
			

			<div class="columns small-10 large-12" id="buscar_medida" style="display: none;">  
			  	<label>	<?php echo lang('insumo.medida') ?>
                    <select class="itemName form-control" style="width:500px;"  name="solicitud[unidad_medida]" id="unidad_medida_edit"></select>
                </label>
              </div>

				

			<div class="large-12 columns" id="mostrar_medida">
				<label>
					<?php echo lang('insumo.medida') ?>
					<?php //echo  form_dropdown(array('name'=>'insumo[unidad_medida]','id'=>'unidad_medida_edit' , 'class'=>'casilla', 'required'=>'required'), $dropdown_medida) ?>
				   <input type="text" required  name="ins[unidad_medida]"  id="unidad_medida_edit1"> 
				   <input type="hidden" required  name="sol[unidad_medida]"  id="id_unidad_medida_edit1"> 
				</label>
			</div> 

		<!--	<div class="large-12 columns">
				<label>
					<?php //echo lang('insumo.medida') ?>
					<?php //echo  form_dropdown(array('name'=>'solicit[unidad_medida]','id'=>'unidad_medida_edit' , 'class'=>'casilla', 'disabled'=>'disabled'), $dropdown_medida) ?>
					<input type="hidden" name="solicitud[unidad_medida]" id="id_unidad_medida">
				 
				</label>
			</div> -->

		<!--	<div class="large-12 columns">
				<label>
					<?php //echo lang('insumo.tipo') ?>
					 <?php //echo  form_dropdown(array('name'=>'solicitu[tipo]','id'=>'tipo_edit' , 'class'=>'casilla', 'disabled'=>'disabled'), $dropdown_tipo)  ?>
					 <input type="hidden" name="solicitud[tipo]" id="id_tipo">
				 
				</label>
			</div>
 -->
			<div class="columns small-10 large-12 " >
				<label>
			 	<?php echo lang('ubicacion') ?>
		                 <textarea name="sol[ubicacion]" id="ubicacion_edit" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_ubicacion_edit');" ></textarea>
		                 <p id="msg_ubicacion_edit"></p>
                 </label>      
             </div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('solicitante') ?>
					<input type="text" required name="soli[usuario_solicitante]" maxlength="100" id="usuario_solicitante" readonly="readonly">
					<input type="hidden" required name="sol[usuario_solicitante]"  id="id_usuario_solicitante" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="columns small-10 large-12 " >
				<label>
			 	<?php echo lang('justificacion') ?>
		                 <textarea name="sol[justificacion]" id="justificacion" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_justificacion1');" required="required" ></textarea>
		                 <p id="msg_justificacion1"></p>
                 </label>      
            </div>

            <div class="columns small-10 large-12 " >
				<label>
			 	<?php echo lang('motivo') ?>
		                 <textarea name="sol[notificacion]" id="notificacion" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_notificacion1');" required="required" ></textarea>
		                 <p id="msg_notificacion1"></p>
                 </label>      
            </div>



			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					
					<?php echo form_dropdown('sol[estado_aprobacion]', $estados_ap, null, array('id'=>'solicitud_estado')) ?> 
				</label>
			</div>

			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="sol[fecha_aprobacion]" value="<?php echo  Date ('d-m-Y');?>" >
					 <input type="hidden" required  name="id_solicitud" id="id_solicitud" >
					  <input type="hidden"  name="solicitud[fecha_cotiz]" id="fecha_sol" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="sol[usuario_aprobacion]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_solicitud', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar solicitud -->


<div class="reveal" id="revertirsolicitud" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('revertir-solicitud') ?>">
    	<h3 class="center"> <?php echo lang('revertir.solicitud') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="solicitud[descripcion]" maxlength="100" id="descripcion_rev" readonly="readonly">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" required  name="solicitud[precio]"  pattern="^\d*(\.\d{0,2})?$"  class="casilla" id="precio_rev" readonly="readonly">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('insumo.medida') ?>
					<?php echo  form_dropdown(array('name'=>'solicit[unidad_medida]','id'=>'unidad_medida_rev' , 'class'=>'casilla', 'disabled'=>'disabled'), $dropdown_medida) ?>
					<input type="hidden" name="solicitud[unidad_medida]" id="id_unidad_medida_rev">
				 
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('solicitante') ?>
					<input type="text" required name="soli[usuario_solicitante]" maxlength="100" id="usuario_solicitante_rev" readonly="readonly">
					<input type="hidden" required name="sol[usuario_solicitante]"  id="id_usuario_solicitante_rev" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

		<!--	<div class="large-12 columns">
				<label>
					<?php //echo lang('insumo.tipo') ?>
					 <?php //echo  form_dropdown(array('name'=>'solicitu[tipo]','id'=>'tipo_rev' , 'class'=>'casilla', 'disabled'=>'disabled'), $dropdown_tipo)  ?>
					 <input type="hidden" name="solicitud[tipo]" id="id_tipo_rev">
				 
				</label>
			</div>

		-->

			<div class="columns small-10 large-12 " >
				<label>
			 	<?php echo lang('motivo.reversion') ?>
		                 <textarea name="solicitud[observacion]" id="obs_rev" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_obs_rev');" ></textarea>
		                 <p id="msg_obs_rev"></p>
                 </label>      
             </div>

			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="solicitud[fecha_aprobacion]" value="<?php echo  Date ('d-m-Y');?>" >
					 <input type="hidden" required  name="id_solicitud" id="id_solicitud_rev" >
					  <input type="hidden"  name="solicitud[estado_aprobacion]" id="estado_rev" >


				</label>
			</div>

			 <input type="hidden"  name="sol[fecha_rev]" value="<?php echo  Date ('d-m-Y');?>" >

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="solicitud[usuario_rev]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'revertir_solicitud', 'class'=>'button palette-Teal-400 bg'), lang('revertir.solicitud')); ?>
			</div>
		</div>
	</form>
</div>


<script type="text/javascript" charset="utf-8">



/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	//$('#$linea_nro_largo').val("SELECCIONAR");

});
/**/

	$('.gestionarsolicitud').click(function() {
			$("#mostrar_medida").show();
			$("#buscar_medida").hide();

		var id_sol = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getSolicitud');?>", { id_solicitud: id_sol })
			.done(function(data) {
				$("#descripcion_edit").val(data[0].descripcion);
				$("#precio_edit").val(data[0].precio);
				$("#unidad_medida_edit").val(data[0].unidad_medida);
				$("#tipo_edit").val(data[0].tipo);
				$("#id_unidad_medida").val(data[0].unidad_medida);
				$("#id_tipo").val(data[0].tipo);
				$("#estado_edit").val(data[0].estado_aprobacion);
				$("#id_solicitud").val(data[0].id_solicitud);
				$("#ubicacion_edit").val(data[0].ubicacion);
				$("#usuario_solicitante").val(data[0].nombre_completo);
				$("#id_usuario_solicitante").val(data[0].usuario_solicitante);	
				$("#fecha_sol").val(data[0].fecha);
				$("#id_unidad_medida_edit1").val(data[0].unidad_medida);
				$("#unidad_medida_edit1").val(data[0].nombre_unidad_medida);
				$("#justificacion").val(data[0].justificacion);
				$("#notificacion").val(data[0].notificacion);
				
			});
	});

	$('.revertirsolicitud').click(function() {

		var id_sol = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getSolicitud');?>", { id_solicitud: id_sol })
			.done(function(data) {
				$("#descripcion_rev").val(data[0].descripcion);
				$("#precio_rev").val(data[0].precio);
				$("#unidad_medida_rev").val(data[0].unidad_medida);
				$("#tipo_rev").val(data[0].tipo);
				$("#id_unidad_medida_rev").val(data[0].unidad_medida);
				$("#id_tipo_rev").val(data[0].tipo);
				$("#estado_rev").val(data[0].estado_aprobacion);
				$("#id_solicitud_rev").val(data[0].id_solicitud);
				$("#usuario_solicitante_rev").val(data[0].nombre_completo);
				$("#id_usuario_solicitante_rev").val(data[0].usuario_solicitante);	
				
			});
	});

	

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


/* valida la longitud de texto escrito en un textarea*/
function countChars(obj,long, ident){
    var maxLength = long;
    var strLength = obj.value.length;
    var charRemain = (maxLength - strLength);
    
    if(charRemain < 0){
        document.getElementById(ident).innerHTML = '<span style="color: red;">Usted esta excediendo el limite de '+maxLength+' characteres</span>';
    }else{
        document.getElementById(ident).innerHTML = charRemain+' caracteres restantes';
    }
}
$('#mostrar_medida').click(function() {
	$("#mostrar_medida").hide();
	$("#buscar_medida").show();
	
});
</script>
<script type="text/javascript">


      $('.itemName').select2({
        placeholder: '--- Seleccionar  ---',
        ajax: {
          url: 'Search',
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
<?php $this->load->view('seccion/pie'); ?>
