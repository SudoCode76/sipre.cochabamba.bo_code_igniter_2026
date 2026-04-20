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
label, input, select, textarea{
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
					
			<?=form_open_multipart('registrar-solicitud', 'data-abide no-validate'); ?>

			
	<!-- <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-solicitud') ?>"> -->
    	<h3 class="center"> <?php echo lang('registrar.solicitud') ?></h3>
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
            								<label>Distrito:<input type="text" name="solicitud[distrito]" value=""  id="distrito" readonly="readonly"></label>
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
			<div class="large-6 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="solicitud[descripcion]" maxlength="100" class="casilla" size="100%" > 
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-6 columns">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" pattern="^\d*(\.\d{0,2})?$"  required  name="solicitud[precio]"  class="casilla" size="100%">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
		</div>
			

			 <div class="columns small-10 large-12">  
			  	<label>	<?php echo lang('insumo.medida') ?>
                    <select class="itemName form-control" style="width:400px;"  name="solicitud[unidad_medida]" id="unidad_medida" size="100%"></select>
                </label>
              </div>



			

			
			 <div class="columns small-10 large-12 " >
			 	<div class="large-6 columns">
					<label>
				 	<?php echo lang('ubicacion') ?>
			                 <textarea name="solicitud[ubicacion]" id="ubicacion" rows="2"   cols="100%" maxlength="119" onkeyup="countChars(this,150,'msg_ubicacion');" required="required" ></textarea>
			                 <p id="msg_ubicacion"></p>
	                 </label>      
             </div>

              <div class="large-6 columns">
				<label>
			 	<?php echo lang('justificacion') ?>
		                 <textarea name="solicitud[justificacion]" id="justificacion" rows="2"   cols="100%" maxlength="119" onkeyup="countChars(this,150,'msg_justificacion');" required="required"></textarea>
		                 <p id="msg_justificacion"></p>
                 </label>      
             </div>

			</div>
			<div class="large-12 columns">
				<label>
					<?php //echo lang('estado') ?>
					<input type="hidden" name="solicitud[estado_aprobacion]" value="PD" >
					<!--<?php //echo form_dropdown('solicitud[estado_aprobacion]', $estados_ap, null, array('id'=>'solicitud_estado')) ?> -->
				</label>
			</div>


			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="solicitud[fecha]" value="<?php echo  Date ('d-m-Y h:m');?>" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="solicitud[usuario_solicitante]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			
<!-- adjuntar solicitud -->

				<div class="large-12 columns">

				<?php $this->load->view('seccion/head_file'); ?>
                    <div class="input_file large-4 columns">  
                        <?=form_label( lang('valido'), 'valido'); ?>
                           <!-- <input id="input-b1" name="valido" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png , image/gif" > -->

                         <div class="input_file"> 
                        	 <input id="input-b1" name="valido" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png "  required="required">				

                        </div>
                      	
                    </div>
               
                       
                       <div class="input_file large-4 columns" id="fila2">					
							<?=form_label( lang('propuesta'), 'propuesta'); ?> 
						<!-- <input type="file" name="propuesto_1" required="required" class="reset"  accept="image/png, image/jpeg, application/pdf,  application/docx, application/odt">
 -->
						 	
						 	<input id="input-b1" name="propuesto_1" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png " >				
						</div>

						<div class="input_file large-4 columns" id="fila2">					
							<?=form_label( lang('propuesta'), 'propuesta'); ?> 
						<!-- <input type="file" name="propuesto_1" required="required" class="reset"  accept="image/png, image/jpeg, application/pdf,  application/docx, application/odt">
 -->
						 	<input id="input-b1" name="propuesto_2" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png " >					
						</div>
                           
                  </div>

<!-- adjuntar solicitud -->



<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'solicitud_insumo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
		<?=form_close() ?>
	<!-- </form> -->





				</div>
	     

	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>

<!-- Modal Agregar solicitud  -->


<!-- Fin Agregar solicitud -->

<!-- Fin editar solicitud -->



<script type="text/javascript" charset="utf-8">
// cargado de mapa
/*
$('[data-reveal]').on('open.zf.reveal', function() {
	var modal = $(".newproyecto");
	var latitud =  '-17.3894997'; //data.latitud;
	var longitud = '-66.1567993'; //data.longitud;


  var map = L.map('map').setView([latitud, longitud], 13);

   L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		 	 attribution: '&copy; OpenStreetMap contributors',
		    minZoom: 12,
		    maxZoom: 17
		   }).addTo(map);

 	 var marker = L.marker([latitud, longitud],
		    {draggable: true}).addTo(map);

		    marker.on('dragend', function(event) {
		 	var position = marker.getLatLng();
		 	marker.setLatLng(position, {
		     draggable: 'true'
		 	}).bindPopup(position).update();
		 	$("#latitude").val(position.lat);
		 	$("#longitude").val(position.lng).keyup();
		    });

});
*/
/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	//$('#$linea_nro_largo').val("SELECCIONAR");

});
//adjuntar cotizacion

   //cambiar texto de la libreria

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

//});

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
	
/* 
$('#mostrar_medida').click(function() {
	$("#mostrar_medida").hide();
	$("#buscar_medida").show();
	
}); */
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
$ruta = base_url(["/inmueble/ajax-inmuebles"]); 

echo '  
    $(document).on("pjax:complete", GraficaMarcadores(\'' . $ruta . '\'));
    $(document).on("ready",GraficaMarcadores(\'' . $ruta . '\')+);

   ';
?>