<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>
<!-- <?php// $this->load->view('seccion/cabeza'); ?> -->


<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>
<?php echo doctype('html5'); ?>

<html class="no-js" lang="en">

<head>
    <?php echo meta('Content-type', 'text/html; charset=utf-8', 'equiv'); ?>
    <?php echo meta(array('name' => 'viewport', 'content' => 'width=device-width, initial-scale=1.0')); ?>
    <?php header('Access-Control-Allow-Origin: *'); ?>

    <title>SISTEMA PRECIOS UNITARIOS DE PREINVERSION</title>
    



<link rel="icon" href="<?php echo base_url('public/media/favicon.ico')?>" type="image/ico"> 
    <!-- Jquery -->


    <!-- Custom styles for this template -->
     <script type='text/javascript' src="<?php echo base_url('public/foundation/js/vendor/jquery.js') ?>"></script>


<!-- Custom styles for this template -->
 <?php echo link_tag('public/plugins/css/mystyle.css') ?>
  <?php echo link_tag('public/fondamix/css/mystyle.css') ?>

    <?php echo link_tag('public/fondamix/css/foundation.css') ?>
    <?php echo link_tag('public/select2/css/select2.min.css') ?>
     <?php echo link_tag('public/select2/css/select2-foundation-theme.css') ?>
    

    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/foundation.min.js')?>"></script>


        
    <!-- Fonts Css -->
  
   <?php echo link_tag('public/fondamix/css/palette.css') ?>
   
    <?php echo link_tag('public/fondamix/sass/css/dashboard.css') ?>
    
    <?php echo link_tag('public/fondamix/css/dripicon.css') ?>
    <?php echo link_tag('public/fondamix/css/typicons.css') ?>
    <?php echo link_tag('public/fondamix/css/font-awesome.css') ?>
    <?php echo link_tag('public/fondamix/css/themify-icons.css') ?>
    <?php echo link_tag('public/fondamix/css/elusive-icons.css') ?>
    <?php echo link_tag('public/fondamix/css/Montserrat-Hairline.css') ?>
    <?php echo link_tag('public/fondamix/sass/css/theme.css') ?>
<!--table-->
   <!--table-->
    <?php echo link_tag('public/plugins/DataTables/css/jquery.dataTables.css') ?>
    <?php echo link_tag('public/fondamix/js/footable/css/footable.core_9e40a019.css') ?>
    <?php echo link_tag('public/fondamix/js/footable/css/footable.standalone.css') ?>
    <?php echo link_tag('public/fondamix/js/footable/css/footable-demos.css') ?>
     <?php echo link_tag('public/bxslider/jquery.bxslider.css') ?>     
  
    <!--   css mapa urbanismo   -->
     
      <?php echo link_tag('public/mapa/css/ol.css') ?>
      <?php echo link_tag('public/mapa/css/estilomapa.css') ?>
      <?php echo link_tag('public/mapa/css/popup.css') ?>   
       <?php echo link_tag('public/mapa/css/ol3-contextmenu.min.css') ?>   

    
     
  <!-- olPrimusFiltrosAdmin.js  -->
    <!--  fin  css mapa urbanismo   -->
    <link rel="stylesheet" href="<?= base_url(); ?>/assets/leaflet/leaflet.css" />
<script src="<?= base_url(); ?>/assets/leaflet/leaflet.js"></script>

    <!-- pace loader -->
     <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/jquery.js') ?>"></script>
   <!-- <script src="<?php //echo  base_url('public/fondamix/js/pace/pace.js') ?>" ></script>

    <?php echo link_tag('public/fondamix/js/pace/themes/orange/pace-theme-flash.css') ?>
    <?php echo link_tag('public/fondamix/js/slicknav/slicknav.css') ?> -->
     <script src="<?php  echo  base_url('public/plugins/DataTables/js/jquery.dataTables.js') ?>" ></script>
 <!--  tooltip -->
    <?php echo link_tag('public/fondamix/js/tip/tooltipster.css') ?>
    <script src="<?php echo base_url('public/fondamix/js/tip/jquery.tooltipster.js') ?>" type="text/javascript"></script>

   <!-- Select 2 -->
    
    <script src="<?php echo base_url('public/select2/js/jquery.js') ?>"></script>
    <script src="<?php echo base_url('public/select2/js/select2.min.js') ?>"></script>
    <script src="<?php echo base_url('public/select2/js/i18n/es.js') ?>"></script>
   
 <!--  tooltip -->

      <script type='text/javascript' src="<?php echo base_url('public/foundation/js/funciones_propias.js') ?>"></script>

 

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body> 





<style type="text/css" media="screen">
#map {
      height: 400px;
      width: 80%;
      margin: 0 auto;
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
	                <span><?php echo lang('solicitud.insumo') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">

	        	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-solicitud') ?>">
    	<h3 class="center"> <?php echo lang('registrar.solicitud') ?></h3>
		<div class="row">

			<div class="large-12 columns">
					<label><?php echo lang('mapa') ?></label>
				<div class="row">
         		
            		<div id="map" style="width:100%; height: 350px;"></div>
         		
      			</div>



            		<input type="hidden" name="solicitud[latitud]" value="" id="latitude">

            		<input type="hidden" name="solicitud[longitud]" value="" id="longitude">


			</div>


		<div class="large-12 columns">
			<div class="large-6 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="solicitud[descripcion]" maxlength="100" class="casilla" keypress="return check(event)"> 
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-6 columns">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" pattern="^\d*(\.\d{0,2})?$"  required  name="solicitud[precio]"  class="casilla">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
		</div>
			

			 <div class="columns small-10 large-12">  
			  	<label>	<?php echo lang('insumo.medida') ?>
                    <select class="itemName form-control" style="width:400px;"  name="solicitud[unidad_medida]" id="unidad_medida"></select>
                </label>
              </div>



			

			
			 <div class="columns small-10 large-12 " >
			 	<div class="large-6 columns">
					<label>
				 	<?php echo lang('ubicacion') ?>
			                 <textarea name="solicitud[ubicacion]" id="ubicacion" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_ubicacion');" required="required"></textarea>
			                 <p id="msg_ubicacion"></p>
	                 </label>      
             </div>

              <div class="large-6 columns">
				<label>
			 	<?php echo lang('justificacion') ?>
		                 <textarea name="solicitud[justificacion]" id="justificacion" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_justificacion');" required="required"></textarea>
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
				
					 <input type="hidden" required  name="solicitud[fecha]" value="<?php echo  Date ('d-m-Y');?>" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="solicitud[usuario_solicitante]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'solicitud_insumo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
					
				</div>
	     

	        </div>
	        <!-- /.box-body -->
	    </div>
	</div>
</div>


<!-- Fin Agregar solicitud -->

<!-- Modal Editar solicitud  -->
<div class="medium reveal" id="editsolicitud" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-solicitud') ?>">
    	<h3 class="center"> <?php echo lang('editar.solicitud') ?></h3>
		<div class="row">
				<div class="large-12 columns">
					<label><?php echo lang('mapa') ?></label>
					<div class="row" id="map">	         		
	            		<div id="mapa" style="width:100%; height: 350px;"></div>         		
	      			</div>
	            		<input type="hidden" name="solicitud[latitud]" value="" id="latitud_edit">
	            		<input type="hidden" name="solicitud[longitud]" value="" id="longitud_edit">
				</div>

			<div class="large-12 columns">
					<div class="large-6 columns">
						<label>
							<?php echo lang('descripcion') ?>
							<input type="text" required name="solicitud[descripcion]" maxlength="100" id="descripcion_edit" keypress="return check(event)">
							<span class="form-error"><?php echo lang('alpha.space') ?></span>
						</label>
					</div>

					<div class="large-6 columns">
						<label>
							<?php echo lang('precio') ?>
							<input type="text" required  name="solicitud[precio]"  pattern="^\d*(\.\d{0,2})?$"  class="casilla" id="precio_edit">
							<span class="form-error"><?php echo lang('alpha.space') ?></span>
						</label>
					</div>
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
		

			<div class="columns small-10 large-12 " >
						 <div class="large-6 columns">
							<label>
						 	<?php echo lang('ubicacion') ?>
					                 <textarea name="solicitud[ubicacion]" id="ubicacion_edit" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_ubicacion_edit');" required="required"></textarea>
					                 <p id="msg_ubicacion_edit"></p>
			                 </label>      
			             </div>

						<div class="large-6 columns">
							<label>
						 	<?php echo lang('justificacion') ?>
					                 <textarea name="solicitud[justificacion]" id="justificacion_edit" rows="2"   maxlength="119" onkeyup="countChars(this,150,'msg_justificacion1');" required="required" ></textarea>
					                 <p id="msg_justificacion1"></p>
			                 </label>      
			            </div>
			</div>

			<div class="large-12 columns">
				<label>
				
					 <input type="hidden" required  name="solicitud[fecha]" value="<?php echo  Date ('d-m-Y');?>" >
					 <input type="hidden" required  name="id_solicitud" id="id_solicitud_rev" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="solicitud[usuario_solicitante]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_solicitud', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin editar solicitud -->



<script type="text/javascript" charset="utf-8">
// cargado de mapa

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


/* limpiar campos */
$('.limpiar_campos').click(function() {
	$('.casilla').val("");

	//$('#$linea_nro_largo').val("SELECCIONAR");

});
/**/

	$('.editsolicitud').click(function() {			
		mapa.remove();
	//	document.getElementById('map').innerHTML = "<div id='mapa' style='width: 100%; height: 100%;'></div>";
	 $( "<div id=\"mapa\" style=\"height: 500px;\"></div>" ).appendTo("#mapa");
		var id_sol = $(this).attr('content');

		$("#mostrar_medida").show();
		$("#buscar_medida").hide();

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

		 	     $("#latitud_edit").val(latitud);
				$("#longitud_edit").val(longitud).keyup();







		 	    var map = L.map('mapa').setView([latitud, longitud], 13);
		 	   
		 	    map = L.map('mapa').setView([latitud, longitud], 13);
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
				 	$("#latitud_edit").val(position.lat);
				 	$("#longitud_edit").val(position.lng).keyup();
				    });
				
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

<?php //$this->load->view('seccion/pie'); ?>
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/preloader-script.js') ?>"></script>
        
        <!-- foundation javascript -->
<!--<script src="<?php //echo base_url('public/fondamix/js/what-input.js') ?>"></script>-->
  <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/foundation.min.js')?>"></script>
 <script src="<?php echo base_url('public/fondamix/js/vendor/modernizr.js')?>"></script>