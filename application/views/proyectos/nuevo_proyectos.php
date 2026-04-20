<?php if (!defined('BASEPATH'))redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>
 <style>
	
	
#map {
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
				



	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-proyecto') ?>" onload="onLoad();">
    	<h3 class="center"><?php echo lang('registrar.proyecto') ?></h3>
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
            							<input type="hidden" name="proyecto[latitud]"   id="x" value="">

            							<input type="hidden" name="proyecto[longitud]"   id="y" value="">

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
        					</div>
                        </center>
                    </div>
         		
      			</div>

			<!--/div-->

			<div class="large-12 columns">
				<label>
					<?php echo lang('ubicacion.desc') ?>
					<textarea name="proyecto[ubicacion]" required="required"></textarea>  
				</label>
			</div>

			<div class="large-12 columns">
			  <div class="large-6 columns">
				<label>
					<?php echo lang('proyecto') ?>
					<input type="text" required  name="proyecto[nombre_proyecto]" maxlength="100" class="casilla" >
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

				<div class="large-6 columns">
					<label>
						<?php echo lang('fecha') ?>
						<input type="date" required name="proyecto[fecha]" class="casilla">
					</label>
				</div>
			</div>

			<div class="large-12 columns">
			  <div class="large-6 columns">
				<label>
					<?php echo lang('responsable') ?>
					<?php echo form_dropdown('proyecto[responsable]', $dropdown_persona, null, array('id'=>'proyecto_responsable','required'=>'required')) ?>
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
					<textarea  name="proyecto[observaciones]" class="casilla" rows="2" cols="50"  maxlength="150" onkeyup="countChars(this,150,'msg_obs');" required="required"></textarea>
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
 
<script type="text/javascript">
 $(document).ready(function(){
        

//$("#nproy").on("click", function() {
	  $('.bxslider').bxSlider({
        mode: 'fade',
        captions: true
    });

    CrearMapa(true);
   

  $("#proyecto_responsable").on('change' ,function() {
   		var opcion=$("#proyecto_responsable").val();
   		 $.getJSON("<?php echo site_url('servicio/getNombreUsuario');?>", { id_usuario: opcion })
				 .done(function(info_usr) { 
				 	$('#nombre_responsable').val(info_usr.funcionario);
				 });
   	 		});
});


</script>
