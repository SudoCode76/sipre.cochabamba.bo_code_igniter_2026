<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>
<style type="text/css" media="screen">
/* #map {
      height: 400px;
      width: 80%;
      margin: 0 auto;
    }
#example{
	 color: black !important;
    font-size:12px !important;

}
textarea{
	text-transform: none !important;
} */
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
	                <span><?php echo lang('solicitud.insumo') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					
					
	<?=form_open_multipart('editar-solicitud', 'data-abide no-validate'); ?>
	
	<!-- <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-solicitud') ?>"> -->
    	<h3 class="center"> <?php echo lang('editar.solicitud') ?></h3>
		<div class="row">

			<div class="inmueble-index" id="mapa_con_inmuebles">
			<div class="large-12 columns">
					<h4 ><?php echo lang('ubicacion') ?></h4>
			</div>
		<div class="large-12 medium-12 small-12 columns">
                <div class="row">
                    <div class="large-12 medium-12 small-12 columns">
                        <center>
                            <div id="map">
                                <div id="popup" class="ol-popup">
                                    <a href="#" id="popup-closer" class="ol-popup-closer"></a>
                                    <div id="popup-content"></div>
                                </div>
                            </div>
                             <div id="wrapper">
           								<div id="location"></div>
            							<div id="scale"></div>

            							 <div id="registrar_coord_s"></div>
            							<div id="registrar_coord_e"></div>
            							<input type="hidden" name="solicitud[latitud]" value="" id="x">

            							<input type="hidden" name="solicitud[longitud]" value="" id="y">

            						<div class="large-12 medium-12 small-12 columns">
            							<div class="large-4 medium-6 small-6 columns">
            								<label>Distrito:<input type="text" name="solicitud[distrito]" value=""  id="distrito" readonly="readonly" ></label>
            							</div>
            							<div class="large-4 medium-6 small-6 columns">
            								<label>Zona:<input type="text" name="solicitud[zona]" value=""  id="zona" readonly="readonly">
            							</div>

            							<div class="large-4 medium-6 small-6 columns">
            								<label>Otb:<input type="text" name="solicitud[otb]" value=""  id="otb" > 
            							</div>            							
            						</div>
        					</div>
                        </center>
                    </div>
         		
      			</div>

            		
			<div class="large-12 columns">
				<div>
					<input type="hidden" name="solicitud_id_solicitud" value="<?php echo $id_solicitud ?>" id="id_solicitud_edit">
					
				</div>
					<div class="large-6 columns">
						<label>
							<?php echo lang('descripcion') ?>
							<input type="text" required name="solicitud[descripcion]" maxlength="100" id="descripcion_edit" size="100%" keypress="return check(event)">
							<span class="form-error"><?php echo lang('alpha.space') ?></span>
						</label>
					</div>

					<div class="large-6 columns">
						<label>
							<?php echo lang('precio') ?>
							<input type="text" required  name="solicitud[precio]"  pattern="^\d*(\.\d{0,2})?$"  class="casilla" id="precio_edit" size="100%">
							<span class="form-error"><?php echo lang('alpha.numeric') ?></span>
						</label>
					</div>
			</div>


			<div class="columns small-10 large-12" id="buscar_medida" >  
			  	<label>	<?php echo lang('insumo.medida') ?></label>            
				  <div class="columns small-12 large-12 expanded">
					<select class="itemName form-control expanded"  name="solicitud[unidad_medida]" id="unidad_medida_edit" size="100%"></select>
				</div>
            </div>

				

			<div class="large-12 columns" id="mostrar_medida">
				<label>
					<?php //echo lang('insumo.medida') ?>
					<?php //echo  form_dropdown(array('name'=>'insumo[unidad_medida]','id'=>'unidad_medida_edit' , 'class'=>'casilla', 'required'=>'required'), $dropdown_medida) ?>
				   <input type="hidden" required  name="ins[unidad_medida]"  id="unidad_medida_edit1"> 
				   <input type="hidden" required  name="sol[unidad_medida]"  id="id_unidad_medida_edit1"> 
				</label>
			</div> 
		

			<div class="columns small-10 large-12 " >
						 <div class="large-6 columns">
							<label>
						 	<?php echo lang('ubicacion') ?>
					                 <textarea name="solicitud[ubicacion]" id="ubicacion_edit" rows="2"  cols="100%"  maxlength="119" onkeyup="countChars(this,150,'msg_ubicacion_edit');" required="required"></textarea>
					                 <p id="msg_ubicacion_edit"></p>
			                 </label>      
			             </div>

						<div class="large-6 columns">
							<label>
						 	<?php echo lang('justificacion') ?>
					                 <textarea name="solicitud[justificacion]" id="justificacion_edit" rows="2"  cols="100%"  maxlength="119" onkeyup="countChars(this,150,'msg_justificacion1');" required="required" ></textarea>
					                 <p id="msg_justificacion1"></p>
			                 </label>      
			            </div>
			</div>

			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="solicitud[fecha]" value="<?php echo  Date ('d-m-Y h:m');?>" >
					 <input type="hidden" required  name="id_solicitud" id="id_solicitud_rev" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="solicitud[usuario_solicitante]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>
			<div class="large-12 columns" >
						<div class="large-4 columns">
						<h6>Cambiar cotización</h6>
						<input type="checkbox" name="adj" id="adj" value="SI" style='width:40px; height:40px'>
						</div>
						<div class="large-12 columns" >
								<div class="large-12 columns" id='cotizacion_cargada'>
										<div class="large-4 columns">
											<h6>Cotizacion Válida</h6>
											<a id="arch" target='blank'><img src="../public/media/cotizacion.png" width="150px"></a>
											<input type="hidden"  name="coti[arch]" id="arch_load" >
										</div>
										
										<div class="large-4 columns">
											<h6>Cotizacion Popuesta 1</h6>
											<a id="arch1" target='blank'><img src="../public/media/cotizacion.png" width="150px"></a>
											<input type="hidden"  name="coti[arch1]" id="arch_load1" >
										</div>
										<div class="large-4 columns">
											<h6>Cotizacion Popuesta 2</h6>
											<a id="arch2" target='blank'><img src="../public/media/cotizacion.png" width="150px"></a>
											<input type="hidden"  name="coti[arch2]" id="arch_load2" >
										</div>
								</div>

										<!-- adjuntar solicitud -->

										<div class="large-12 columns" id='mostrar_file_upload' style='display:none'>

										<?php $this->load->view('seccion/head_file'); ?>
											<div class="input_file large-4 columns">  
												<?=form_label( lang('valido'), 'valido'); ?>
												<!-- <input id="input-b1" name="valido" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png , image/gif" > -->

												<div class="input_file"> 
													<input id="input-b1" name="valido" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf" >				

												</div>
												
											</div>

											
											<div class="input_file large-4 columns" id="fila2">					
													<?=form_label( lang('propuesta'), 'propuesta'); ?> 
												<!-- <input type="file" name="propuesto_1" required="required" class="reset"  accept="image/png, image/jpeg, application/pdf,  application/docx, application/odt">
										-->
													
													<input id="input-b1" name="propuesto_1" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf" >				
												</div>

												<div class="input_file large-4 columns" id="fila2">					
													<?=form_label( lang('propuesta'), 'propuesta'); ?> 
												<!-- <input type="file" name="propuesto_1" required="required" class="reset"  accept="image/png, image/jpeg, application/pdf,  application/docx, application/odt">
										-->
													<input id="input-b1" name="propuesto_2" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf" >					
												</div>
												
										</div>

										<!-- adjuntar solicitud -->
							</div>
			</div>
							
						

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_solicitud', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	<!-- </form> -->
	<?=form_close() ?>
				</div>
	     

	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>
<!-- Fin editar solicitud -->



<script type="text/javascript" charset="utf-8">

/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	//$('#$linea_nro_largo').val("SELECCIONAR");

});
/**/
 </script>


<script>

$(document).ready(function(){
		
	var id_sol = $('#id_solicitud_edit').val(); //alert(id_sol);

		$("#mostrar_file_load").show();
		$("#mostrar_file_upload").hide(); 

			$.getJSON("<?php echo site_url('servicio/getSolicitud');?>", { id_solicitud: id_sol })
			.done(function(data) {
				$("#descripcion_edit").val(data[0].descripcion);
				$("#precio_edit").val(data[0].precio);
				$("#unidad_medida_edit").val(data[0].unidad_medida);
				$("#tipo_edit").val(data[0].tipo);
				$("#estado_edit").val(data[0].estado_aprobacion);
				$("#id_solicitud_rev").val(data[0].id_solicitud);
				$("#ubicacion_edit").val(data[0].ubicacion);
				$("#unidad_medida_edit1").val(data[0].nombre_unidad_medida);
				$("#id_unidad_medida_edit1").val(data[0].id_unidad_medida);
				$("#justificacion_edit").val(data[0].justificacion);
				var latitud = data[0].latitud;
		 	    var longitud = data[0].longitud;
		 	    // $("#latitud_edit").val(latitud);
				//$("#longitud_edit").val(longitud).keyup();
				 $("#x").val(data[0].latitud);
				 $("#y").val(data[0].longitud);
				 $("#distrito").val(data[0].distrito);
				 $("#zona").val(data[0].zona);
				 $("#otb").val(data[0].otb);

				 $('#arch').attr('href','../'+data[0].archivo);
				 $('#arch1').attr('href','../'+data[0].archivo1);
				 $('#arch2').attr('href','../'+data[0].archivo2);
				 $('#arch_load').val(data[0].archivo);
				 $('#arch_load1').val(data[0].archivo1);
				 $('#arch_load2').val(data[0].archivo2);


				 var url='/'+data[0].archivo;
				 var url1=data[0].archivo1;
				 var url2=data[0].archivo2;
				 var ar= url.split('/');
				 var name_url=ar[3];
				// alert("----"+name_url);

				 var $option = $("<option selected></option>").val(data[0].id_unidad_medida).text(data[0].nombre_unidad_medida);

				$('#unidad_medida_edit').append($option).trigger('change');

				var img='public/media/pdf.png';
				var formato="pdf";
		  
			
	//adjuntar cotizacion

   });

		
});

$(".file").fileinput({
      
	//browseClass: "btn btn-primary btn-block",
	  showCaption: false,
	  showRemove: false,
	 // showUpload: false
  });
 $('.fileinput-upload-button').remove(); 

$('.file-caption-name').attr("placeholder", "Adjuntar Archivo requisito");
$('.file-drop-zone-title').text('Arrastra y suelta archivos aquí ...');
$('.btn-file .hidden-xs').text('Adjuntar ...');

$('.file-caption-main').removeClass("input-group"); 
$('.btn-file').removeClass("btn btn-primary"); 
$('.btn-file').addClass("button palette-Light-Teal-800 bg");

$('.file-caption form-control kv-fileinput-caption').css('display','block !important');
$('.input-group-btn input-group-append').css('display','block !important');

$('.input-group-btn input-group-append').addClass("input_file_button");
$('.file-caption-name').addClass("input_file_box");


$('.fileinput-remove').removeClass("btn btn-default btn-secondary"); 
$('.fileinput-remove').addClass("button palette-Red-700 bg");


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
	 

$('#adj').click(function() {

	if ( $('#adj').is(':checked')) {
	$("#cotizacion_cargada").hide();
	$("#mostrar_file_upload").show();
	}else{
		$("#cotizacion_cargada").show();
	$("#mostrar_file_upload").hide();

	}
	
}); 
</script>
<?php $this->load->view('seccion/pie'); ?>
<script type="text/javascript">


      $('.itemName').select2({
        placeholder: '--- Seleccionar  ---',
        ajax: {
          url: "<?php echo site_url('search');?>",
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
 $(document).ready(function(){
        

//$("#nproy").on("click", function() {
	  $('.bxslider').bxSlider({
        mode: 'fade',
        captions: true
    });

    CrearMapa(true);
  //  crear_inmueble();
	
//});
});


</script>

<?php
/* $ruta = base_url(["/inmueble/ajax-inmuebles"]); 

echo '  
    $(document).on("pjax:complete", GraficaMarcadores(\'' . $ruta . '\'));
    $(document).on("ready",GraficaMarcadores(\'' . $ruta . '\')+);

   '; */
?>