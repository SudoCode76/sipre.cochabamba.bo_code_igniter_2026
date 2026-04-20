<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>

<?php echo doctype('html5'); ?>

<html class="no-js" lang="en">

<style>
	form{
		color:black;
	}
</style>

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

     <script src="<?php echo base_url('public/mapa/js/jquery-3.3.1.min.js') ?>"></script>
      <script src="<?php echo base_url('public/mapa/js/ol.js') ?>"></script>
       <script src=" <?php echo base_url('public/mapa/js/_ol_mapas_edit.js') ?>"></script>
        <script src="<?php echo base_url('public/mapa/js/ol3-contextmenu.js') ?>"></script>
     
  <!-- olPrimusFiltrosAdmin.js  -->
    <!--  fin  css mapa urbanismo   -->
   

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


<!-- <?php //$this->load->view('seccion/cabeza'); ?> -->
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>
 <style>
	
	
#mapa {
      height: 400px;
      width: 80%;
      margin: 0 auto;
    }


label, input, select, textarea, #proyecto_responsable, #proyecto_solicitante{
	color: black !important;
	font-size:14px !important;
	text-transform: none !important;

}

</style>


<div class="row">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        <div class="box-header panel palette-Teal-800 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('proyecto') ?></span>
	            </h3>
	        </div>
				

				



	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-proyecto') ?>" >
    	<h3 class="center"><?php echo lang('editar.proyecto') ?></h3>
		<div class="row">

	
		
			<div class="large-12 columns">
					<h4><?php echo lang('ubicacion') ?></h4>
			</div>
				    <div class="large-12 medium-12 small-12 columns">
			                <div class="row">
			                        <div class="large-12 medium-12 small-12 columns">
			                        <center>
			                            <div id="mapa">
			                                <div id="popup" class="ol-popup">
			                                    <a href="#" id="popup-closer" class="ol-popup-closer"></a>
			                                    <div id="popup-content"></div>
			                                </div>
			                            </div>
			                             <div id="wrapper_edit">
			           								 <div id="location"></div>
			            							<div id="scale"></div>
														<input type="hidden" name="proyecto[latitud]"   id="x" value="">

			            							<input type="hidden" name="proyecto[longitud]"   id="y" value="">
			            							
			            							<!-- <input type="text" name="proyecto[latitud_e]"   id="registrar_coord_e" value="">

			            							<input type="text" name="proyecto[longitud_s]"   id="registrar_coord_s" value=""> -->

			            						<div class="large-12 medium-12 small-12 columns">
			            							<div class="large-4 medium-6 small-6 columns">
			            								<label>Distrito:<input type="text" name="proyecto[distrito]" value=""  id="distrito" readonly="readonly" ></label>
			            							</div>
			            							<div class="large-4 medium-6 small-6 columns">
			            								<label>Zona:<input type="text" name="proyecto[zona]" value=""  id="zona" readonly="readonly">
			            							</div>
													<div class="large-4 medium-6 small-6 columns">
			            								<label>Otb:<input type="text" name="proyecto[otb]" value=""  id="otb" > 
			            							</div>
			            							
			            						</div>

			            							
											<input type="hidden" name="id_proyecto" value="<?php echo $dato; ?>" id="id_proy">

			        					</div>
			                        </center>
			                    </div>
			         		
			      			</div>

					</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('ubicacion.desc') ?>
					<textarea name="proyecto[ubicacion]" value="" id="ubicacion" required="required"></textarea>  
				</label>
			</div>

			<div class="large-12 columns">
			  <div class="large-6 columns">
				<label>
					<?php echo lang('proyecto') ?>
					<input type="text" value="" id="nombre_proyecto" required  name="proyecto[nombre_proyecto]" maxlength="100" class="casilla" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

				<div class="large-6 columns">
					<label>
						<?php echo lang('fecha') ?>
						<input type="date" value="" id="fecha" required name="proyecto[fecha]" class="casilla">
					</label>
				</div>
			</div>

			<div class="large-12 columns">
			  <div class="large-6 columns">
				<label>
					<?php echo lang('responsable') ?>
					<?php echo form_dropdown('proyecto[responsable]', $dropdown_persona, null, array('id'=>'proyecto_responsable','required'=>'required', 'style'=>'font-size:9px' )) ?>
					<input type="hidden" name="proyecto[nombre_responsable]" id="nombre_responsable">
				</label>
			</div>

			<div class="large-6 columns">
				<label>
					<?php echo lang('solicitante') ?>
					<?php echo form_dropdown('proyecto[solicitante]', $dropdown_persona, null, array('id'=>'proyecto_solicitante','required'=>'required')) ?>
				</label>
			</div>
		</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('observacion') ?>
					<textarea  name="proyecto[observaciones]" class="casilla" rows="2" cols="50"  maxlength="150" onkeyup="countChars(this,150,'msg_obs');"  id="observaciones" required="required"></textarea>
		                 <p id="msg_obs"></p>
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>



			<div class="large-12 columns">
					

					<div class="large-4 columns">
						<label>
							<?php echo lang('condicion') ?>
							<?php echo form_dropdown('proyecto[aprobado]', $condicion, null, array('id'=>'proyecto_cond','required'=>'required')) ?>
						</label>
					</div>


					<div class="large-4 columns">
						<label>
							<?php echo lang('estado') ?>
							<?php echo form_dropdown('proyecto[estado]', $drp_estado, null, array('id'=>'proyecto_estado','required'=>'required')) ?>
						</label>
					</div>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="proyecto[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>


			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_proyecto', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
	</div>
	</form>
</div>
</div>
</div>


<!-- Fin Agregar proyecto  -->
<?php $this->load->view('seccion/pie'); ?>
    <script src="<?php echo base_url('public/bxslider/jquery.bxslider.js') ?>"></script> 


<script type="text/javascript">
   
 
   
$(document).ready(function(){
  //Código que se ejecutará al cargar la página 
  var id_proy=$('#id_proy').val();


  var x,y;
 $.getJSON("<?php echo site_url('servicio/getProyecto');?>", 
 	{ id_proy: id_proy})
			.done(function(data) 
			{ 
				var ruta=data;
				$('#x').val(data.latitud);  //alert(data.latitud);
				$('#y').val(data.longitud); //alert(data.longitud);
				$('#zona').val(data.zona); 	
				$('#otb').val(data.otb); 
				$('#distrito').val(data.distrito); 
				$('#nombre_proyecto').val(data.nombre_proyecto); 
				$('#fecha').val(data.fecha); 	
				$('#ubicacion').val(data.ubicacion); 	
				$('#proyecto_responsable').val(data.responsable); 
				$('#nombre_responsable').val(data.nombre_responsable); 				
				// $('#proyecto_unidad').val(data.unidad); 
				$('#proyecto_solicitante').val(data.solicitante); 
				$('#proyecto_cond').val(data.aprobado); 
				$('#proyecto_estado').val(data.estado); 
				$('#observaciones').val(data.observaciones); 
				
				// var option = $("<option selected></option>").val(data.unidad)

				// $('#proyecto_unidad').append(option).trigger('change');

 				
 			  x =  $('#x').val(); 
 			  console.log("latitudddd", x);
    	      y =  $('#y').val(); 
    	      console.log("longitud", y); 
    	       	 $('.bxslider').bxSlider({
			        mode: 'fade',
			        captions: true
			    });

    	       CrearMapa1();
    	      GraficaMarcadores();
    	   //     addMarker(y,x,icono) ;
    	   // setTimeout(function(){  GraficaMarcadores(x,y); }, 3000);
    	      
    	      // graficar(x,y);	
    	        	 	
			});	
						
	
});

  //$(document).on("ready", CrearMapa1());
 //$(document).on("ready",GraficaMarcadores($('#x').val(), $('#y').val()));
// var ruta="<?php //echo site_url('servicio/getProyecto_');?>";
//  var id_proy=$('#id_proy').val();
  // $(document).on("pjax:complete", GraficaMarcadores());
  // $(document).on("ready",GraficaMarcadores());
</script>
 