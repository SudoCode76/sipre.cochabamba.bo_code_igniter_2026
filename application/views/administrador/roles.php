<? if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>

<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>


<style type="text/css" media="screen">
	.dinamico {
		font-size: 14px !important;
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
					<span><?php echo lang('roles') ?></span>
				</h3>
			</div>


			<!-- /.box-header -->
			<div class="box-body">
				<div class="row">
					<div class="large-12 columns">
						<a data-open="newrol" class="button palette-Teal-400 bg"><?php echo lang('registrar.rol') ?></a>
					</div>
				</div>
				<!-- Table -->
				<div class="row">
					<div class="large-12 columns">
						<table class="stack dinamico">
							<thead>
								<tr>
									<th><?php echo lang('n') ?></th>
									<th><?php echo lang('rol') ?></th>
									<th><?php echo lang('estado') ?></th>
									<th><?php echo lang('opciones') ?></th>
								</tr>
							</thead>
							<tbody>
								<?php $numero = 1; ?>

								<?php foreach ($roles as $rol) : ?>
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $rol->nombre_rol ?></td>
										<td><?php echo ($rol->estado === 'AC') ? 'ACTIVO' : 'INACTIVO'; ?></td>
										<td>
											<div class="small button-group editrol" content="<?php echo $rol->id_rol ?>">

												<button data-open="editrol" class="button palette-Teal-800 bg tooltipster-swinging" title="<?php echo lang('editar') ?>">
													<i class="fontello-edit"></i>
												</button>
												<button data-open="asignar_funcion" class="button palette-Blue-200 bg tooltipster-swinging asignar_funcion" title="<?php echo lang('asignar.funcion') ?>" content="<?php echo $rol->id_rol ?>">
													<i class="fontello-forward"></i>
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


<!-- Modal Agregar Rol  -->

<div class="reveal" id="newrol" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
		<span aria-hidden="true">&times;</span>
	</button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrarrol') ?>">
		<h3 class="center"><?php echo lang('registrar.rol') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('rol') ?>
					<input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="rol[nombre_rol]">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>



			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('rol[estado]', $estados) ?>
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name' => 'new_rol', 'class' => 'button palette-Teal-800 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar Rol -->

<!-- Modal Editar Rol  -->

<div class="reveal" id="editrol" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
		<span aria-hidden="true">&times;</span>
	</button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editarrol') ?>">
		<h3 class="center"><?php echo lang('editar.rol') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('rol') ?>
					<input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="rol[nombre_rol]" id="rol_nombre_rol">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('rol[estado]', $estados, null, array('id' => 'rol_estado')) ?>
				</label>
			</div>

			<input type="hidden" name="id_rol" value="" id="rol_id_rol" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name' => 'new_rol', 'class' => 'button palette-Teal-400 bg'), lang('editar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Editar Rol -->
<!-- asignar funciones    asignar_funcion-->
<!-- Modal HTML -->
<div class="reveal" id="asignar_funcion" data-reveal>
	<button class="close-button" data-close aria-label="Close modal" type="button" id="close">
		<span aria-hidden="true">&times;</span>
	</button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/asignarfuncion') ?>">
		<h3 class="center"><?php echo lang('asignar.funcion') ?></h3>
		<div class="row">
			<div class="large-12 columns" style="font-size:12px; color: #009; font-weight: bold; font-style: italic">
				<span id="nombre_r">ROL:</span>
				<input type="hidden" name="func[id_rol]" id="id_rol_asignado">
				<input type="hidden" name="func[nombre_rol]" id="nombre_rol_asignado">
				<input type="hidden" name="cantidad" id="cantidad_funcion">
				<input type="hidden" name="cant_eliminados" id="eliminados">
				<input type="hidden" name="funcion_id" id="funcion_id" value="">
				<input type="hidden" name="descripcion" id="funcion_desc" value="">
			</div>
			<div class="columns small-10 large-8">
				<label>
					<?php echo lang('funciones'); ?>
					<select class="funcion_search form-control" style="width:350px;" name="rol_funcion[id_funcion]" id="funcion"></select>
				</label>
			</div>
			<div class="columns small-10 large-2"><br>
				<a href="#" class="button palette-Teal-400 bg" id="agregar_funcion" title="<?php echo lang('agregar') ?>">
					<i class="fontello-plus"></i>
				</a>
			</div>
			<input type="hidden" name="all_funciones" id="all_funciones">
			<div class="columns small-10 large-12" style="border:solid 1px #ccc;" id="contenedor">
				<fieldset>
					<legend>Lista de funciones asignadas al rol</legend>
					<div class="columns small-10 large-12" id="contenedor_funciones">
						<table id="lista_roles" class="table stack dinamico">
							<thead>
								<tr style="background:#DDE6ED">
									<th><?php echo lang('funciones'); ?></th>
									<th></th>
									<th></th>
									<th><?php echo lang('quitar'); ?></th>
								</tr>
							</thead>
							<tbody></tbody>
							<tfoot></tfoot>
						</table>
					</div>
				</fieldset>
			</div>
			<div class="columns small-10 large-12" id="contenedor_eliminados_funcion">
				<!-- Aquí array de items eliminados -->
			</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name' => 'funcion_rol', 'class' => 'button palette-Teal-400 bg', 'id' => 'guardar_funciones'), lang('guardar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- fin asignar funciones -->

<script type="text/javascript">
	$('.editrol').click(function() {

		var id_rol = $(this).attr('content');


		$.getJSON("<?php echo site_url('servicio/getRol'); ?>", {
				id_rol: id_rol
			})

			.done(function(data) {
				$("#rol_nombre_rol").val(data.nombre_rol);
				$("#rol_estado").val(data.estado);
				$("#rol_id_rol").val(data.id_rol);

			});
	});

	// recuperar rol para asignar funcion
	$('.asignar_funcion').click(function() {

		//Destroy the old Datatable
		$('#lista_roles').DataTable().clear().destroy();

		//Create new Datatable
		$('#lista_roles').DataTable();

		var id_rol = $(this).attr('content');
		var i = $("#contenedor_funciones > div").length;
		var cont = $("#contenedor_eliminados_funcion > div").length;


		$('.fila').each(function() {
			$('.fila').remove();
		});

		$('.fila_del').each(function() {
			$('.fila_del').remove();
		});


		$.getJSON("<?php echo site_url('servicio/getRol'); ?>", {
				id_rol: id_rol
			})

			.done(function(data) {
				document.getElementById("nombre_r").innerHTML = data.nombre_rol;
				$("#id_rol_asignado").val(data.id_rol);
				$("#nombre_rol_asignado").val(data.nombre_rol);

			});

		//consultamos si hay funciones asignadas 
		var table_roles = $('#lista_roles').DataTable();
		$.getJSON("<?php echo site_url('servicio/getPermiso_rol'); ?>", {
				id_rol: id_rol
			})
			.done(function(permiso) {
				var objetoJson = permiso;
				var cantidadFunciones = Object.keys(objetoJson).length;


				// generamos la lista de funciones asignadas 
				for (var i = 0; i < cantidadFunciones; i++) {
					//agregar_regilla(permiso[i].id_funcion, permiso[i].nombre_funcion, permiso[i].descripcion, i);
					var descripcion = permiso[i].descripcion;
					var nombre_funcion = permiso[i].nombre_funcion;
					var id_funcion = permiso[i].id_funcion;

					var tbody = $('#lista_roles tbody');
					var rowCount = $('#lista_roles tr').length;
					var fila_nueva = $('<tr id="fila-' + id_rol + '" class="fila"></tr>');

					table_roles.row.add([
						'<label>' + descripcion + '</label>',
						' <input type="hidden" name="funciones[]" class="func_rol" id="id_funcion-' + id_funcion + '"  value="' + id_funcion + '" />',
						'<input type="hidden" name="descripcion[]"  id="desc-' + id_funcion + '"  value="" />',
						'<div><button type="button" class="button palette-Red-400 bg tooltipster-swinging button_eliminar_funcion store_funcion" id="button_eliminar_funcion-' + id_funcion + '" > <i class="fontello-trash" ></i></button></div> '
					]).draw(false);
					$('#id_funcion-' + id_funcion + '').val(id_funcion);
					$('#desc-' + id_funcion + '').val(descripcion);
				}
			});

	});



	// asignar funciones
	// grillas funciones


	$("#agregar_funcion").on('click', function() {

		var funcion = $('#funcion :selected').val();
		$.getJSON("<?php echo site_url('Servicio/getFuncion'); ?>", {
				id_funcion: funcion
			})
			.done(function(datos) {
				// crear grilla
				var nombre_funcion = datos.nombre_funcion;
				var desc = datos.descripcion;
				var id_funcion = datos.id_funcion;
				$('#funcion_desc').val(desc);
				$('#funcion_id').val(id_funcion);
				regillas_rol();
			});
	});
// Cuando se hace clic en el botón de guardar funciones
$('#guardar_funciones').on('click', function() {
    // Extrae todos los datos de la tabla, incluyendo los datos de todas las páginas
    var allFuncData = $('#lista_roles').DataTable().rows().data().toArray();
    var cant = $('#lista_roles tbody tr').length;
	$('#cantidad_funcion').val(cant);
    // Genera un JSON con los datos
    var funcArray = [];
    allFuncData.forEach(function(row) {
        funcArray.push({
            id_funcion: $(row[1]).val(),
            descripcion: $(row[2]).val()
        });
    });
    
    // Asigna los datos al campo oculto para ser enviado con el formulario
    $('#all_funciones').val(JSON.stringify(funcArray));
});

	// $('#guardar_funciones').on('click', function() {
	// 	var cant = $('#lista_roles tbody tr').length;
	// 	$('#cantidad_funcion').val(cant);
	// });
</script>
<script type="text/javascript">
	$(document).ready(function() {
		// Función para inicializar Select2
		function initializeSelect2() {
			$('.funcion_search').select2({
				placeholder: '--- Select Funcion ---',
				ajax: {
					url: '<?php echo site_url('searchFuncion'); ?>', // Asegúrate de que esta URL sea correcta y accesible
					dataType: 'json',
					delay: 100,
					processResults: function(data) {
						console.log("Data received from server:", data); // Depura los datos recibidos
						return {
							results: data
						};
					},
					cache: true
				}
			});
		}

		// Inicializa Select2 cuando el modal se muestra
		$('#asignar_funcion').on('open.zf.reveal', function() {
			initializeSelect2();
		});

		// Código para abrir el modal usando Foundation
		$(document).on('click', '#openModal', function() {
			$('#asignar_funcion').foundation('open');
		});

		// Código para cerrar el modal usando Foundation
		$(document).on('click', '#close', function() {
			$('#asignar_funcion').foundation('close');
		});
	});
</script>



<?php $this->load->view('seccion/pie'); ?>