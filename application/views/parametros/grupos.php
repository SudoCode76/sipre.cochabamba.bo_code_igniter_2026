<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style>
	
			
label, input, select, textarea{
    color: black !important;
    font-size:14px !important;
    /*text-transform: uppercase;*/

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
	                <span><?php echo lang('insumo.grupo') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newgrupo" class="button fontello-plus palette-Green-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                 <th><?php echo lang('id.grupo') ?></th>
	                                <th><?php echo lang('nombre.grupo') ?></th>
	                               <!-- <th><?php //echo lang('descripcion') ?></th> -->
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($grupo as $gr): ?>
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $gr->codigo_grupo ?></td>
										<td><?php echo $gr->nombre_grupo ?></td>
										<td><?php if($gr->estado==="AC"){ $estado="ACTIVO";}
													else{ $estado="INACTIVO"; }
													echo $estado;

										 ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $gr->id_grupo ?>">
											
													<button data-open="editgrupo" class="button palette-Green-400 bg tooltipster-swinging editgrupo" title="<?php echo lang('editar.grupo') ?>" content="<?php echo $gr->id_grupo ?>">
													<i class="fontello-edit" ></i>
						                          	</button>

						                          	<button  data-open="eliminar" class="button palette-Red-900 bg tooltipster-swinging eliminar"  title="<?php echo lang('eliminar') ?>" content="<?php echo $gr->id_grupo ?>" >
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

<!-- Modal Agregar grupo   -->

<div class="reveal" id="newgrupo" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-grupo') ?>">
    	<h3 class="center"><?php echo lang('registrar.grupo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('id.grupo') ?>
					<input type="text" required  name="grupo[codigo_grupo]" maxlength="100" class="casilla" required="required">
					<!-- <span class="form-error"><?php echo lang('alpha.space') ?></span> -->
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="grupo[nombre_grupo]" maxlength="100" class="casilla" >   
					<!-- onkeypress="return check(event)" -->
					<!-- <span class="form-error"><?php echo lang('alpha.space') ?></span> -->
				</label>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('grupo[estado]', $estados, null, array('id'=>'grupo_estado')) ?>
				</label>
			</div>

			

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_grupo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar grupo  -->

<!-- Modal Editar grupo  -->
<div class="reveal" id="editgrupo" data-reveal>
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-grupo') ?>">
    	<h3 class="center"><?php echo lang('editar.grupo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('id.grupo') ?>
					<input type="text" required  name="codigo_grupo" maxlength="100" class="casilla" id="id_grupo_edit" required="required">

					<input type="hidden" required  name="codigo_ant" maxlength="100" class="casilla" id="id_grupo_ant_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>

				<input type="hidden" required  name="id_grupo_tbl"  id="id_grupo_tbl">

			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="grupo[nombre_grupo]" maxlength="100" class="casilla" id="nombre_grupo_edit" >
					<!-- onkeypress="return check(event)" -->
					<!-- <span class="form-error"><?php echo lang('alpha.space') ?></span> -->

					<input type="hidden" required name="nombre_grupo_ant" maxlength="100" class="casilla" id="nombre_grupo_ant_edit" >

				</label>
			</div>
			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('grupo[estado]', $estados, null, array('id'=>'grupo_edit')) ?>
				</label>
			</div>

				<input type="hidden" name="id_grupo" value="" id="id_grupo_e">

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_grupo', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar grupo -->

<div class="reveal" id="eliminar" data-reveal>  
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	
	 <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('eliminar-grupo') ?>" class="modal-content" >
    	<div class="container">
    		
    	
			<div class="large-12 columns center">
				<img src="<?php echo base_url('public/media/delete.png'); ?>" width="100" height="100" align="center" />
			</div>
    			
		
			<div class="large-12 columns mensaje">
				<h6> Usted va a eliminar el grupo: <span  id="codigo_grupo_elim"></span>&nbsp;<span id="nombre_grupo_elim"></span></h6>
					
			</div>
			<input type="hidden" name="id_grupo" value="" id="id_grupo_elim">
			<input type="hidden" name="grupo[nombre_grupo]" value="" id="txt_nombre_grupo_elim">
			<input type="hidden" name="grupo[codigo_grupo]" value="" id="txt_codigo_grupo_elim">
			<input type="hidden" name="grupo[solicitante]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" id="solicitante">
			<div id="autorizacion_content" style="display: none">
      			<div class="large-12 columns auth">
      				<label> Nro Autorizacion:
      				<input type="text" name="grupo[autorizacion]" value="" required="required" id="nro_aut" onkeypress="return validarNum(event, this, true)">   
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
<!-- Fin eliminar grupo -->





<script type="text/javascript" charset="utf-8">

/* limpiar campos */
$(document).on('click','.limpiar_campos',function() {
	$('.casilla').val("");

	});

	$(document).on('click','.editgrupo',function() {

		var id_gr = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getGrupo');?>", { id_grupo: id_gr })
			.done(function(data) {
				$("#id_grupo_edit").val(data.codigo_grupo);
				$("#id_grupo_ant_edit").val(data.codigo_grupo);
				$("#nombre_grupo_edit").val(data.nombre_grupo);
				$("#nombre_grupo_ant_edit").val(data.nombre_grupo);
				$("#grupo_edit").val(data.estado);
				$("#id_grupo_e").val(data.id_grupo);
				
			});
	});


$(document).on('click', '.eliminar', function() {
		//$('#id01').css('display','block');
		
		$('#wait_aut').css('display','none');
		$('#autorizacion_content').css('display', 'none');
		// $('#aut').css('display', 'none');
		$("#codigo_grupo_elim").html("");				
				$("#nombre_grupo_elim").html("");	
				$("#txt_codigo_grupo_elim").val("");				
				$("#txt_nombre_grupo_elim").val("");				
				$("#id_grupo_elim").val("");

		var id_gr = $(this).attr('content');
		var tbl="grupo";
			$.getJSON("<?php echo site_url('servicio/getGrupo');?>", { id_grupo: id_gr })
			.done(function(data) {
				$("#codigo_grupo_elim").html(data.codigo_grupo);				
				$("#nombre_grupo_elim").html(data.nombre_grupo);	
				$("#txt_codigo_grupo_elim").val(data.codigo_grupo);				
				$("#txt_nombre_grupo_elim").val(data.nombre_grupo);				
				$("#id_grupo_elim").val(data.id_grupo);
				
			});

			$.getJSON("<?php echo site_url('servicio_eliminacion/getAuth');?>", { id: id_gr, tabla:tbl })
			.done(function(data_aut) {
				console.log(data_aut);
				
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

	
							
			var nombre_grupo=$("#txt_nombre_grupo_elim").val();				
		 	var id_gr=$("#id_grupo_elim").val();
			var tbl="grupo";
			var tipo="grupo";
			var solicitante=$("#solicitante").val();
			
						$.post("<?php echo site_url('servicio_eliminacion/solicitar_aut');?>", {id_elemento: id_gr, elemento:nombre_grupo, tipo_elemento:tipo,  tabla: tbl, solicitante:solicitante, estado:"PE"}, function (data) {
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
    patron = /^[a-zA-ZÀ-ÿ\u00f1\u00d1]+(\s*[a-zA-ZÀ-ÿ\u00f1\u00d1]*)*[a-zA-ZÀ-ÿ\u00f1\u00d1]+$/g; // /^[a-zA-Z0-9,.!? ]*$/;
    tecla_final = String.fromCharCode(tecla);
    return patron.test(tecla_final);
}
</script>

<?php $this->load->view('seccion/pie'); ?>
