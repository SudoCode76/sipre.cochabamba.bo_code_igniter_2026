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

input[class=insumo]{ font-size:9px; border:none; background-color: Teal;  }
label, input, select, textarea{
    color: black !important;
    font-size:14px !important;
    text-transform: uppercase;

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
	                    <table class="stack dinamico" id="#example">
	                        <thead>
	                            <tr>

	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('descripcion') ?></th>
	                                <th><?php echo lang('insumo.precio') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
	                                <th><?php echo lang('insumo.tipo') ?></th>
	                                <th><?php echo lang('insumo.fecha') ?></th>
	                                <th><?php echo lang('insumo.estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	
	                             

	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>
								
								<?php foreach ($insumo as $insumo): ?>
									
								
									
									<tr>
									<td><?php echo $numero ?></td>
										<td><?php echo $insumo->descripcion ?></td>
										<td><?php echo $insumo->precio ?></td>
										<td><?php echo $insumo->nombre_unidad_medida ?></td>
										<td><?php echo $insumo->nombre_tipo ?></td>
										<td><?php echo $insumo->fecha_cotiz ?></td>
										<td><?php if($insumo->estado==="AC"){ $estado = "ACTIVO"; }
										else{ $estado="INACTIVO";}  echo $estado; ?></td>
										<td>
		                 					 <div class="small button-group " content="<?php echo $insumo->id_insumo ?>">
											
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

<!-- Modal Agregar Insumo  -->

<div class="reveal" id="newinsumo" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-insumo') ?>">
    	<h3 class="center"> <?php echo lang('registrar.insumo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="insumo[descripcion]" maxlength="100" class="casilla" keypress="return check(event)">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" pattern="^\d*(\.\d{0,2})?$"  required  name="insumo[precio]"  class="casilla">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			 <div class="columns small-10 large-12">  
			  	<label>	<?php echo lang('insumo.medida') ?> 
                    <select class="itemName form-control" style="width:500px;"  name="insumo[unidad_medida]"></select>
               </label>
              </div>



		<!--	<div class="large-12 columns">
				<label>
					<?php //echo lang('insumo.medida') ?>
					<?php //echo  form_dropdown(array('name'=>'insumo[unidad_medida]','id'=>'unidad_medida' , 'class'=>'casilla', 'required'=>'required'), $dropdown_medida) ?>
				  <span class="form-error"><?php //echo lang('numeric') ?></span>
				</label>
			</div> -->

			<div class="large-12 columns">
				<label>
					<?php echo lang('insumo.tipo') ?>
					 <?php echo  form_dropdown(array('name'=>'insumo[tipo]','id'=>'tipo' , 'class'=>'casilla', 'required'=>'required'), $dropdown_tipo) ?>
				  <span class="form-error"><?php echo lang('numeric') ?></span>
				</label>
			</div>


			<div class="large-12 columns">
				<label>
					<?php echo lang('fecha.cotiz') ?>
					 <input type="date" required  name="insumo[fecha_cotiz]"  >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('observacion') ?>
					 <textarea name="insumo['observacion']" onkeyup="countChars(this,300,'msg_obs');" ></textarea>
		                 <p id="msg_obs"></p>
				</label>
			</div>



			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('insumo[estado]', $estados, null, array('id'=>'insumo_estado')) ?>
				</label>
			</div>
			


			
			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="insumo[fecha]" value="<?php echo  Date ('d-m-Y');?>" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="insumo[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_insumo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin Agregar insumo -->

<!-- Modal Editar insumo  -->
<div class="reveal" id="editinsumo" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-insumo') ?>">
    	<h3 class="center"> <?php echo lang('editar.insumo') ?></h3>
		<div class="row">

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="insumo[descripcion]" maxlength="100" id="descripcion_edit" keypress="return check(event)">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" required  name="insumo[precio]"  pattern="^\d*(\.\d{0,2})?$"  class="casilla" id="precio_edit">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
			
		<div class="columns small-10 large-12" id="buscar_medida" style="display: none;">  
			  	<label>	<?php echo lang('insumo.medida') ?>
                    <select class="itemName form-control" style="width:500px;"  name="insumo[unidad_medida]" id="unidad_medida_edit"></select>
                </label>
              </div>
         

				

			<div class="large-12 columns" id="mostrar_medida">
				<label>
					<?php echo lang('insumo.medida') ?>
					<?php //echo  form_dropdown(array('name'=>'insumo[unidad_medida]','id'=>'unidad_medida_edit' , 'class'=>'casilla', 'required'=>'required'), $dropdown_medida) ?>
				   <input type="text" required  name="ins[unidad_medida]"  id="unidad_medida_edit1"> 
				   <input type="hidden" required  name="ins[unidad_medida]"  id="id_unidad_medida_edit1"> 
				</label>
			</div> 

			<div class="large-12 columns">
				<label>
					<?php echo lang('insumo.tipo') ?>
					 <?php echo  form_dropdown(array('name'=>'insumo[tipo]','id'=>'tipo_edit' , 'class'=>'casilla','required'=>'required'), $dropdown_tipo) ?>
				  <span class="form-error"><?php echo lang('numeric') ?></span>
				</label>
			</div>
			


			<div class="large-12 columns">
				<label>
					<?php echo lang('fecha.cotiz') ?>
					 <input type="date" required  name="insumo[fecha_cotiz]"  id="fecha_cotiz_edit">

				</label>
			</div>

			
			<div class="large-12 columns">
				<label>
					<?php echo lang('observacion') ?>
					 <textarea name="insumo[observacion]" onkeyup="countChars(this,300,'msg_obs1');" id="obs_edit"></textarea>
		                 <p id="msg_obs1"></p>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('insumo[estado]', $estados, null, array('id'=>'insumo_estado_edit')) ?>
				</label>
			</div>
			


			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="insumo[fecha]" value="<?php echo  Date ('d-m-Y');?>" >
					 <input type="hidden" required  name="id_insumo" id="id_insumo" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="insumo[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_insumo', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar insumo -->



<!-- Fin dar desvincular insumo -->





<script type="text/javascript" charset="utf-8">



/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	//$('#$linea_nro_largo').val("SELECCIONAR");

});
/**/

	$('.editinsumo').click(function() {
		$("#mostrar_medida").show();
		$("#buscar_medida").hide();
		var id_ins = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getInsumo');?>", { id_insumo: id_ins })
			.done(function(data) {
				$("#descripcion_edit").val(data[0].descripcion);
				$("#precio_edit").val(data[0].precio);
				//$("#unidad_medida_edit").val(data[0].unidad_medida);
				$("#tipo_edit").val(data[0].tipo);
				$("#insumo_estado_edit").val(data[0].estado);
				$("#id_insumo").val(data[0].id_insumo);
				$("#fecha_cotiz_edit").val(data[0].fecha_cotiz);
				$("#unidad_medida_edit1").val(data[0].nombre_unidad_medida);
				$("#id_unidad_medida_edit1").val(data[0].id_unidad_medida);
				$("#obs_edit").val(data[0].observacion);
				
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


//combos unidad medida
//

$('#mostrar_medida').click(function() {
	$("#mostrar_medida").hide();
	$("#buscar_medida").show();
	//document.getElementById("mostrar_medida").style.display="none";
});
</script>

<script type="text/javascript">


      $('.itemName').select2({
        placeholder: '--- Select Item ---',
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
