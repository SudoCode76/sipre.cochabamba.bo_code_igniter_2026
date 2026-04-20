<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style>
			
label, input, select, textarea{
    color: black !important;
    font-size:14px !important;
    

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
	                <span><?php echo lang('insumo.medida') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newunidadmedida" class="button fontello-plus palette-Green-400 bg limpiar_campos"><?php echo lang('registrar.unidadmedida') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('nombre.unidadmedida') ?></th>
	                                <th><?php echo lang('abr') ?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($unidad_medida as $um): ?>
									<tr>
									<td><?php echo $numero ?></td>
										<td><?php echo $um->descripcion ?></td>
										<td><?php echo $um->abreviatura ?></td>
										<td><?php if($um->estado==="AC"){ $estado="ACTIVO";}
													else{ $estado="INACTIVO"; }
													echo $estado;

										 ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $um->id_unidad_medida ?>">
											
													<button data-open="editunidadmedida" class="button palette-Green-400 bg tooltipster-swinging editunidadmedida" title="<?php echo lang('editar.unidadmedida') ?>" content="<?php echo $um->id_unidad_medida ?>">
													<i class="fontello-edit" ></i>
						                          	</button>

						                          	  	<button data-open="eliminar"  class="button palette-Red-900 bg tooltipster-swinging eliminar" title="<?php echo lang('eliminar') ?>" content="<?php echo $um->id_unidad_medida ?>">
													<i class="fontello-trash" ></i>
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

<!-- Modal Agregar unidad de medida   -->

<div class="reveal" id="newunidadmedida" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-unidad-de-medida') ?>">
    	<h3 class="center"><?php echo lang('registrar.unidadmedida') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.unidadmedida') ?>
					<input type="text" required  name="unidad_med" maxlength="100"  id="um" class="casilla" >
					
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('abr') ?>
					<input type="text" required  name="abr" maxlength="100"   class="casilla" >
					
				</label>
			</div>


			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('unidad_medida[estado]', $estados, null, array('id'=>'tipo_estado','name'=>'unidad_medida[estado]')) ?>
				</label>
			</div>



			  <input type="hidden" class="reset"  name="unidad_medida[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_unidad_medida', 'class'=>'button palette-Teal-400 bg', 'id'=>'btn_agregar_um'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar unidad de medida  -->

<!-- Modal Editar unidad de medida  -->
<div class="reveal" id="editunidadmedida" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-unidad-de-medida') ?>">
    	<h3 class="center"><?php echo lang('editar.unidadmedida') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('nombre.unidadmedida') ?>
					<input type="text" required name="unidad_med" maxlength="100" class="casilla" id="nombre_unidad_medida_edit" >
					<input type="hidden" name="unidad_med_ant" class="casilla" id="nombre_unidad_medida_ant_edit" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('abr') ?>
					<input type="text" required  name="abr" maxlength="100"  id="abr_edit" class="casilla" >
					<input type="hidden" name="abr_ant" class="casilla" id="abr_ant_edit" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('unidad_medida[estado]', $estados, null, array('id'=>'tipo_estado_edit','name'=>'unidad_medida[estado]')) ?>
				</label>
			</div>

				<input type="hidden" name="id_unidad_medida" value="" id="id_unidad_medida">
				  <input type="hidden"  name="unidad_medida[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_unidad_medida', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar unidad de medida -->

<!-- Modal Eliminar unidad de medida -->
<div class="reveal" id="eliminar" data-reveal>  
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
  
 <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('eliminar-unidad-medida') ?>" class="modal-content" >
    	<div class="container">    	
			<div class="large-12 columns center">
				<img src="<?php echo base_url('public/media/delete.png'); ?>" width="100" height="100" align="center" />
			</div>
    			
	
		<div class="large-12 columns mensaje">
			<p> Usted va a eliminar la unidad de medida : <span id="nombre_unidad_medida_elim"> </span> 
				&nbsp;<span id="abr_elim"></span></p>					
		</div>
			<input type="hidden" name="id_unidad_medida" value="" id="id_unidad_medida_elim">
			<input type="hidden" name="nombre_unidad_medida" value="" id="txt_nombre_unidad_medida_elim">
			<input type="hidden" name="abr" value="" id="txt_abr_elim">
			<input type="hidden" name="solicitante" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" id="solicitante">
			

			<div id="autorizacion_content" style="display: none">
      			<div class="large-12 columns auth">
      				<label> Nro Autorizacion:
      				<input type="text" name="autorizacion" id="nro_aut"  value="" required="required" onkeypress="return validarNum(event, this, true)">   
      				</label>   				
      			</div>      			
      		</div>

			<div id="wait_aut" style="display: none">
      			<p style="color: Blue; font-size: 14px;">Esperando autorizacion.........</p>
      		</div>
			
			 <div class="clearfix">
		      <button type="button" id="aut" class="button palette-Red-400 bg " style="color: black"><?php echo lang('solicitar.aut');?></button>
		        <button type="submit" id="delete" class="button palette-Red-400 bg " style="color: black; display: none"><?php echo lang('eliminar');?></button>
      		</div>
      	</div>
   
	</form>
	
</div>
<script>
		
//  validacion solo ingreso numerico
				function validarNum(event, element, _float){
					event = event || window.event;
					var charCode = event.which || event.keyCode;
					if (charCode == 8 || charCode == 13 || (_float ? (element.value.indexOf('.') == -1 ? charCode == 46 : false) : false))
						return true;
					else if ((charCode < 48) || (charCode > 57))
						return false;
					return true;
				}
	</script>

<!-- Fin eliminar subgrupo -->

<script type="text/javascript" charset="utf-8">

/* limpiar campos */
$(document).on('click','.limpiar_campos',function() {
	$('.casilla').val("");

	});

	$(document).on('click','.editunidadmedida',function() {

		var id_unid = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getUnidadmedidas');?>", { id_unidad_medida: id_unid })
			.done(function(data) {
				$("#id_unidad_medida").val(data.id_unidad_medida);
				$("#nombre_unidad_medida_edit").val(data.descripcion);
				$("#nombre_unidad_medida_ant_edit").val(data.descripcion);
				$("#abr_edit").val(data.abreviatura);
				$("#abr_ant_edit").val(data.abreviatura);
				$("#tipo_estado_edit").val(data.estado);
				
			});
	});

$(document).on('click', '.eliminar', function() {
		//$('#id01').css('display','block');
		
		$('#wait_aut').css('display','none');
		$('#autorizacion_content').css('display', 'none');
		

		$("#id_unidad_medida_elim").val("");
		$("#txt_nombre_unidad_medida_elim").val("");
		$("#txt_abr_elim").val("");
		$("#abr_elim").html("");
		$("#nombre_unidad_medida_elim").html("");

		var id_unid = $(this).attr('content');
		var tbl="unidad_medida";

			$.getJSON("<?php echo site_url('servicio/getUnidadmedidas');?>", { id_unidad_medida: id_unid })
			.done(function(data) {
				$("#id_unidad_medida_elim").val(data.id_unidad_medida);
				$("#txt_nombre_unidad_medida_elim").val(data.descripcion);
				$("#txt_abr_elim").val(data.abreviatura);
				$("#abr_elim").html(data.abreviatura);
				$("#nombre_unidad_medida_elim").html(data.descripcion);
								
			});
			$.getJSON("<?php echo site_url('servicio_eliminacion/getAuth');?>", { id: id_unid, tabla:tbl })
			.done(function(data_aut) {
				if(data_aut==null){
					$('#autorizacion_content').css('display', 'none');
					$('#autorizacion').val();
					$('#autorizacion').css('display', 'none');	
					$('#aut').css('display', 'none');		
					$('#wait_aut').css('display', 'block');
				}
				else if(data_aut > 0) {

					$('#autorizacion_content').css('display', 'block');
					$('#delete').css('display', 'block');
					$('#aut').css('display', 'none');
					$('#nro_aut').val(data_aut);
					$('#wait_aut').css('display', 'none');
				}

				else if(data_aut==0){ 
						$('#autorizacion_content').css('display', 'none');
						$('#autorizacion').val();
						$('#autorizacion').css('display', 'none');
						$('#aut').css('display', 'block');
						 $('#delete').css('display', 'none');
						
						
				}
			});

	});


	

	/* solicitar autorizacion*/
$(document).on('click','#aut',function() {

	
							
			var nombre_elemento=$("#txt_nombre_unidad_medida_elim").val(); 
						
		 	var id_elemento=$("#id_unidad_medida_elim").val();
			var tbl="unidad_medida";
			var tipo="unidad_medida";
			var solicitante=$("#solicitante").val();
			
				$.post('<?php echo site_url("servicio_eliminacion/solicitar_aut");?>', {id_elemento: id_elemento, elemento:nombre_elemento, tipo_elemento:tipo,  tabla: tbl, solicitante:solicitante, estado:"PE"}, function (data) {
						console.log(data);
					});

					$('#autorizacion_content').css('display', 'block');
					$('#delete').css('display', 'block');
					$('#aut').css('display', 'none');
				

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

document.getElementById("um").addEventListener("keydown", teclear);

var flag = false;
var teclaAnterior = "";

function teclear(event) {
  teclaAnterior = teclaAnterior + " " + event.keyCode;
  var arregloTA = teclaAnterior.split(" ");
  if (event.keyCode == 32 && arregloTA[arregloTA.length - 2] == 32) {
    event.preventDefault();
  }
}
document.getElementById("nombre_unidad_medida_edit").addEventListener("keydown", teclear);

var flag = false;
var teclaAnterior = "";

function teclear(event) {
  teclaAnterior = teclaAnterior + " " + event.keyCode;
  var arregloTA = teclaAnterior.split(" ");
  if (event.keyCode == 32 && arregloTA[arregloTA.length - 2] == 32) {
    event.preventDefault();
  }
}

</script>

<?php $this->load->view('seccion/pie'); ?>
