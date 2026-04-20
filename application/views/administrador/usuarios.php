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
	        <div class="box-header panel palette-Teal-700 bg">
	            <!-- tools box -->
	                                 
	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('usuarios') ?></span>
	            </h3> 
	        </div>
	                                

	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newusuario" class="button palette-Teal-400 bg"><?php echo lang('nuevo') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                             	<th><?php echo lang('ci') ?></th>
	                             	<th><?php echo lang('nombre.completo') ?></th>
	                                <th><?php echo lang('unidad') ?></th>
	                                <th><?php echo lang('usuario') ?></th>
	                                <th><?php echo lang('rol') ?></th>
	                                <th><?php echo lang('fecha') ?></th>	                                
	                                <th><?php echo lang('opciones') ?></th>

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($usuarios as $usuario): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $usuario->ci ?></td>
										<td><?php echo $usuario->funcionario; ?></td>
										<td><?php echo $usuario->nombre_unidad ?></td>
										<td><?php echo $usuario->username ?></td>
										<td><?php echo $usuario->nombre_rol ?></td>
										<td><?php echo $usuario->fecha ?></td>
										
										
										
										<td>
		                                	<div class="small button-group editusuario" content="<?php echo $usuario->id_usuario ?>">
											  	
												<button data-open="editusuario" class="button palette-Teal-400 bg tooltipster-swinging" title="<?php echo lang('editar') ?>">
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

<!-- Modal Agregar Usuario  -->

<div class="reveal" id="newusuario" data-reveal="">
    <button class="close-button" data-close aria-label="Close modal" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrarusuario') ?>">
    	<h3 class="center"><?php echo lang('usuario') ?></h3>
		<div class="row">
		<fieldset>
			<legend>Datos de usuario</legend>
		
			<div class="large-9 columns">
				<label>
					<?php echo lang('documento.identidad') ?>
					 <input type="text" required pattern="[0-9]+" name="usuario[ci]" maxlength="10" id="numero_ci">
					 <span class="form-error"><?php echo lang('numeric') ?></span>
				</label>
			</div>
			<div class="large-3 columns">
				 <label>
				<?php echo lang('buscar') ?>
				</label>

				  <button  class="button palette-Teal-300 bg"  id="search-dni" style="margin: 0px; " class="casilla">
                    <i class="fontello-search" ></i>
                  </button>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('nombres') ?>
					 <input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="usuario[funcionario]" id="usuario_nombres" >
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('unidad') ?>
				<!--	<?php //echo form_dropdown(array('name'=>'usuario[id_unidad]', 'conexion'=>'2', 'tipo'=>'oficina'), $dropdown_unidad) ?>  -->
					<input type="text" name="unidad[descripcion]" id="usuario_unidad" placeholder="" >
				</label>
			</div>
			

			<div class="large-12 columns">
				<label>
					<?php echo lang('usuario') ?>
					 <input type="text" required pattern="[a-zA-Z]+" name="usuario[username]" id="usuario_username">
					 <span class="form-error"><?php echo lang('alpha') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('contrasenia') ?>
					 <input type="password" required pattern="[a-zA-Z0-9]+" name="usuario[clave]">
					 <span class="form-error"><?php echo lang('alpha.numeric') ?></span>
				</label>
			</div>

			<div class="large-6 columns">
				<label>
					<?php //echo lang('item') ?>
					 <input type="hidden" required  name="usuario[item]" id="usuario_item" >
					 
				</label>
			</div>

			<div class="large-12 columns">
				<label> <?php echo lang('rol') ?>  </label>
					
					<?php echo form_dropdown(array('name'=>'usuario[rol]'), $dropdown_roles) ?>
				
			</div>

						
			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('usuario[estado]', $estados) ?>

				</label>
			</div>

				
		<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="usuario[fecha]" value="<?php echo  Date ('d-m-Y');?>" >
					

				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_user', 'class'=>'button palette-Teal-800 bg'), lang('registrar')); ?>
			</div>	
		</div>
		</fieldset>
	</form>
</div>

<!-- Fin Agregar Usuario -->

<!-- Modal Editar Usuario  -->

<div class="reveal" id="editusuario" data-reveal="">
    <button class="close-button" data-close aria-label="Close modal" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
	
		<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editarusuario') ?>">
    	<h3 class="center"><?php echo lang('editar.usuario') ?></h3>
		<div class="row">

			<div class="large-9 columns">
				<label>
					<?php echo lang('documento.identidad') ?>
					 <input type="text" required pattern="[0-9]+" name="usuario[ci]" maxlength="10" id="numero_ci_edit">
					 <span class="form-error"><?php echo lang('numeric') ?></span>
				</label>
			</div>
			<div class="large-3 columns">
				 <label>
				<?php echo lang('actualizar.info') ?>
				</label>

				  <button  class="button palette-Teal-300 bg"  id="search-dni_edit" style="margin: 0px; " class="casilla">
                    <i class="fontello-search" ></i>
                  </button>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('nombres') ?>
					 <input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="usuario[funcionario]" id="usuario_nombres_edit" readonly="readonly">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('unidad') ?>
					<!--<?php //echo form_dropdown(array('name'=>'usuario[unidad]', 'conexion'=>'2', 'tipo'=>'oficina'), $dropdown_unidad) ?> -->
					<input type="text" name="unidad[descripcion]" id="usuario_unidad_edit" placeholder="" >
				</label>
			</div>
			
			<div class="large-12 columns">
				<label>
					<?php $usr_rol = array('id'=>'usuario_id_rol') ?>
					<?php echo lang('rol') ?>
					<?php echo form_dropdown(array('name'=>'usuario[rol]'), $dropdown_roles, null, $usr_rol) ?>
				</label>
			</div>

		

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php $usr_est = array('id'=>'usuario_estado_edit') ?>
					<?php echo form_dropdown(array('name'=>'usuario[estado]'), $estados, null, $usr_est) ?>
				</label>
			</div>

			<div class="large-12 columns">
				<label> 		
					 <input type="hidden" required  name="usuario[fecha]" value="<?php echo  Date ('d-m-Y');?>" >
				</label>
			</div>


			<div class="large-6 columns">
				<label>
					<?php //echo lang('item') ?>
					 <input type="hidden" required  name="usuario[item]" id="usuario_item_edit" >
					 
				</label>
			</div>

				<input type="hidden" name="id_usuario" id="id_usuario_edit" placeholder="">
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_user', 'class'=>'button palette-Teal-700 bg'), lang('guardar.cambios')); ?>
			</div>	
		</div>
	</form>
</div>

<!-- Fin editar Usuario -->





<script type="text/javascript" charset="utf-8">

$(document).on('click', '#search-dni', function(event) {
 event.preventDefault();

	var dni = $('#numero_ci').val().toUpperCase(); 


	$.post('http://192.168.104.118/transparencia/servicio/empleados_ci.php',

	        {
	  numdocumento: dni
	             }
	          )


	 .done(function(data)
	 {
	if(data.status === true)
		{

		$("#usuario_nombres").val(data.data.primer_nombre+" "+data.data.otro_nombre+ " "+ data.data.ap_paterno+" "+data.data.ap_materno);
		$("#usuario_unidad").val(data.data.unidad);
		$("#usuario_genero").val(data.data.sexo);
	    $("#usuario_item").val(data.data.nro_item);
		$("#nombre_unidad").val(data.data.unidad);
	        
	      

		}

	 });

});

</script>

<script type="text/javascript" charset="utf-8">

$(document).on('click', '#search-dni_edit', function(event) {
 event.preventDefault();

	var dni = $('#numero_ci_edit').val().toUpperCase(); 


	$.post('http://192.168.104.118/transparencia/servicio/empleados_ci.php',

	        {
	  numdocumento: dni
	             }
	          )


	 .done(function(data)
	 {
	if(data.status === true)
		{

		$("#usuario_nombres_edit").val(data.data.primer_nombre+" "+data.data.otro_nombre+" "+data.data.ap_paterno+" "+data.data.ap_materno);
		
		$("#usuario_unidad_edit").val(data.data.unidad);
		$("#usuario_genero_edit").val(data.data.sexo);
	    $("#usuario_item_edit").val(data.data.nro_item);
		$("#nombre_unidad_edit").val(data.data.unidad);
	 
		}

	 });

});

</script>

<script type="text/javascript" charset="utf-8">

	$('.editusuario').click(function() {
		
		var id_usuario = $(this).attr('content'); 


			$.getJSON("<?php echo site_url('servicio/getUsuario');?>", { id_usuario: id_usuario })

			.done(function(data) {
				
				$("#usuario_unidad_edit").val(data.nombre_unidad);
				$("#usuario_id_rol_edit").val(data.rol);
				$("#usuario_nombres_edit").val(data.funcionario);
				$("#numero_ci_edit").val(data.ci);
				$("#usuario_estado_edit").val(data.estado);
				
				$("#usuario_id_rol").val(data.rol);
				$('#usuario_item_edit').val(data.item);				
				$("#id_usuario_edit").val(data.id_usuario);
			});
	});



</script>





<?php $this->load->view('seccion/pie'); ?>