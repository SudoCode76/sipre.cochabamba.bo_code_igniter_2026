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
	                <span><?php echo lang('insumo.subgrupo') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newsubgrupo" class="button fontello-plus palette-Green-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a>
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
	                               <th><?php echo lang('descripcion') ?></th>
	                               <th><?php echo lang('nombre.grupo') ?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($subgrupo as $sgr): ?>
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $sgr->codigo ?></td>
										<td><?php echo $sgr->descripcion ?></td>
										<td><?php echo $sgr->nombre_grupo ?></td>
										<td><?php if($sgr->estado==="AC"){ $estado="ACTIVO";}
													else{ $estado="INACTIVO"; }
													echo $estado;

										 ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $sgr->id_subgrupo ?>">
											
													<button data-open="editsubgrupo" class="button palette-Green-400 bg tooltipster-swinging editsubgrupo" title="<?php echo lang('editar') ?>" content="<?php echo $sgr->id_subgrupo ?>">
													<i class="fontello-edit" ></i>
						                          	</button>



						                          	<button  data-open="eliminar" class="button palette-Red-900 bg tooltipster-swinging eliminar" title="<?php echo lang('eliminar') ?>" content="<?php echo $sgr->id_subgrupo ?>">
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

<!-- Modal Agregar subgrupo   -->

<div class="reveal" id="newsubgrupo" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-subgrupo') ?>">
    	<h3 class="center"><?php echo lang('registrar.subgrupo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('codigo') ?>
					<input type="text" required  name="sb[codigo]" maxlength="100" class="casilla">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="sb[descripcion]" maxlength="100" class="casilla" >
					<!--<span class="form-error"><?php echo lang('alpha.space') ?></span> -->
				</label>
			</div>
			
			<div class="large-12 columns">
				<label>
					<?php echo lang('grupo') ?>
					<?php echo form_dropdown('sb[id_grupo]', $dropdown_grupos, null, array('id'=>'id_grupo')) ?>
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


			
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('sb[estado]', $estados, null, array('id'=>'grupo_estado')) ?>
				</label>
			</div>

			

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_subgrupo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar subgrupo  -->

<!-- Modal Editar subgrupo -->
<div class="reveal" id="editsubgrupo" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-subgrupo') ?>">
    	<h3 class="center"><?php echo lang('editar.subgrupo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('id.grupo') ?>
					<input type="text" required  name="codigo" maxlength="100" class="casilla" id="id_subgrupo_edit">

					<input type="hidden" required  name="codigo_ant" maxlength="100" class="casilla" id="id_subgrupo_ant_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="sb[descripcion]" maxlength="100" class="casilla" id="descripcion_edit" >
					<input type="hidden" required name="descripcion_ant" class="casilla" id="descripcion_edit_ant" >
					<!-- <span class="form-error"><?php echo lang('alpha.space') ?></span> -->
				</label>
			</div>
			
			<div class="large-12 columns">
				<label>
					<?php echo lang('grupo') ?>
					<?php echo form_dropdown('sb[id_grupo]', $dropdown_grupos, null, array('id'=>'id_grupo_edit')) ?>
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('sb[estado]', $estados, null, array('id'=>'sb_estado_edit')) ?>
				</label>
			</div>

				<input type="hidden" name="id_subgrupo" value="" id="id_sbgrupo_edit">

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_subgrupo', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar subgrupo -->

<!-- Modal Eliminar subgrupo -->

<div class="reveal" id="eliminar" data-reveal>  
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
 <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('eliminar-subgrupo') ?>" class="modal-content" >
    	<div class="container">    	
			<div class="large-12 columns center">
				<img src="<?php echo base_url('public/media/delete.png'); ?>" width="100" height="100" align="center" />
			</div>
    			
	
		<div class="large-12 columns mensaje">
			<p> Usted va a eliminar  el Sub Grupo : <span id="codigo_subgrupo_elim"> </span> 
				&nbsp;<span id="descripcion_elim"></span></p>					
		</div>
			<input type="hidden" name="id_subgrupo" value="" id="id_subgrupo_elim">
			<input type="hidden" name="sgrupo[nombre_subgrupo]" value="" id="txt_nombre_subgrupo_elim">
			<input type="hidden" name="sgrupo[codigo_subgrupo]" value="" id="txt_codigo_subgrupo_elim">
			<input type="hidden" name="sgrupo[solicitante]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" id="solicitante">

			<div id="autorizacion_content" style="display: none">
      			<div class="large-12 columns auth">
      				<label> Nro Autorizacion:
      				<input type="text" name="sgrupo[autorizacion]" value="" required="required" id="nro_aut" onkeypress="return validarNum(event, this, true)" >   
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
</div>

<!-- Fin eliminar subgrupo -->

<script type="text/javascript" charset="utf-8">

/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	});


$(document).on('click','.editsubgrupo',function() {
		var id_sgr = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getSubgrupo');?>", { id_grupo: id_sgr })
			.done(function(dato) {
				$("#id_subgrupo_edit").val(dato.codigo);
				$("#id_subgrupo_ant_edit").val(dato.codigo);
				$("#descripcion_edit").val(dato.descripcion);
				$("#descripcion_edit_ant").val(dato.descripcion);
				$("#id_grupo_edit").val(dato.id_grupo);
				$("#sb_estado_edit").val(dato.estado);
				$("#id_sbgrupo_edit").val(dato.id_subgrupo);
				
			});
	});


	$(document).on('click', '.eliminar', function() {
		//$('#id01').css('display','block');
		
		$('#wait_aut').css('display','none');
		$('#autorizacion_content').css('display', 'none');
		$("#codigo_subgrupo_elim").html("");
				$("#descripcion_elim").html("");
				$("#id_subgrupo_elim").val("");
				$("#txt_codigo_subgrupo_elim").val("");
				$("#txt_descripcion_elim").val("");
		var id_sgr = $(this).attr('content');
		var tbl="sub_grupo";
			$.getJSON("<?php echo site_url('servicio/getSubgrupo');?>", { id_grupo: id_sgr })
			.done(function(dato) {
				$("#codigo_subgrupo_elim").html(dato.codigo);
				$("#descripcion_elim").html(dato.descripcion);
				$("#id_subgrupo_elim").val(dato.id_subgrupo);
				$("#txt_codigo_subgrupo_elim").val(dato.codigo);
				$("#txt_nombre_subgrupo_elim").val(dato.descripcion);
				
			});

			$.getJSON("<?php echo site_url('servicio_eliminacion/getAuth');?>", { id: id_sgr, tabla:tbl })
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

							
			var nombre_subgrupo=$("#txt_nombre_subgrupo_elim").val();	
		 	var id_sgr=$("#id_subgrupo_elim").val();
			var tbl="sub_grupo";
			var tipo="sub_grupo";
			var solicitante=$("#solicitante").val();
			
			$.post("<?php echo site_url('servicio_eliminacion/solicitar_aut');?>", {id_elemento: id_sgr, elemento:nombre_subgrupo, tipo_elemento:tipo,  tabla: tbl, solicitante:solicitante, estado:"PE"}, function (data) {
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
	
</script>

<?php $this->load->view('seccion/pie'); ?>
