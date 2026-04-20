<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>

<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<style type="text/css">

select, .select2{
   
    font-size:12px !important; 
    color: black !important;
    width: 200px;

}
select, .select2-selection__rendered{
    color:#000 !important;
}
select, .select2-results__option select2-results__message{
    color:#000 !important;
}
select, .select2-results__options{
	color: black !important;
}
span .select2-results{
    color: black !important;
}
select, .select2-dropdown{
    color: black !important;
}
ul li .select2-results__option select2-results__option--highlighted{
    color: black !important;
}
.seccion{
	border-bottom: solid gray 1px;

}
.titulo{ color: Teal;}
input[class=insumo]{ font-size:9px; border:none; background-color: Teal;  }
label, input, select, textarea,table, td{
    color: black !important;
    font-size:14px !important;
    text-transform: none !important;
   

}
table, form{
	 color: black !important;
    font-size:14px !important;

}
body {
	color:black !important;
}
th{
	color:black !important;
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
	        <div class="box-header panel palette-Teal-400 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('insumo') ?></span>
	            </h3>
	        </div>
				
	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
			<div  class="large-12 columns">
	        	<div  class="large-2 columns">
	        			<div class="large-6 columns">
						<button data-open="newinsumo" class="button fontello-plus palette-Green-400 bg limpiar_campos newinsumo"><?php echo lang('registrar.insumo') ?></button>
						</div>
	        	</div>
				
			</div>
	        <!-- Table -->
	            <div class="row">
	            	
	                <div class="large-12 columns">
	                    <table  id="example">
	                       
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

<div class="medium reveal" id="newinsumo" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('registrar-insumo') ?>">
    	<h3 class="center" style="color: black;"> <?php echo lang('registrar.insumo') ?></h3>
		<div class="row">
		 	 <div class="columns small-10 large-12">			 
			  	<label>	<?php echo lang('insumo.search') ?> 
                    <select class="itemSearch form-control" style="width:400px;"  name="insumos[descripcion_S]" id="insumo_search" >
                    </select>
                </label>
                
              </div>

               <div class="columns small-10 large-12">  
			  	<label>	<?php echo lang('agregar.ins') ?> 
                    <input type="checkbox" name="agregar_nuevo" value="" id="chk" placeholder="">                    
                </label>
              </div>
        </div>
		<div class="row">

		 <div class="columns small-10 large-12 " id="cont" style="display: none"> 
			 <div class="columns small-10 large-12">
			 	<input type="text" required name="insumo[descripcion]" maxlength="100" class="casilla"  id="descripcion_insumo" autofocus="true" >
						<span class="form-error"><?php echo lang('alpha.space') ?></span>
			 </div>
		 
			<div class="columns small-10 large-12">
				<div class="columns small-10 large-6"> 
					<label class="columns small-10 large-12">
						<?php echo lang('precio') ?>
						<input type="text" pattern="^\d*(\.\d{0,2})?$"  required  name="insumo[precio]"  class="casilla">
						<span class="form-error"><?php echo lang('alpha.space') ?></span>
					</label>
				</div>
			
			 
				 <div class="columns small-10 large-6">  
				  	<label class="columns small-10 large-12">	<?php echo lang('insumo.medida') ?> 
	                    <select class="itemName form-control" style="width:100%; color:black"  name="insumo[unidad_medida]" required="required"></select>
	               </label>

	              </div>
	        </div>
	        <div class="columns small-10 large-12">

				<div class="columns small-10 large-6">  
					<label class="columns small-10 large-12">
						<?php echo lang('insumo.tipo') ?>
						</label>
						<div class="columns small-10 large-12">
							 <?php echo  form_dropdown(array('name'=>'insumo[tipo]','id'=>'tipo' , 'class'=>'casilla', 'required'=>'required'), $dropdown_tipo) ?>
						</div>	
				</div>

				<!--<input type="hidden" name="insumo[tipo]" value="1">-->
			
				 <div class="columns small-10 large-6">  
					<label class="columns small-10 large-12">
						<?php echo lang('fecha.cotiz') ?>
						 <input type="date" required  name="insumo[fecha_cotiz]" class="casilla" >
					</label>
				</div>
			</div>
			<div class="columns small-10 large-12">
	 			<div class="columns small-10 large-6">  
					<label class="columns small-10 large-12">
						<?php echo lang('observacion') ?>
						 <textarea name="insumo[observacion]" onkeyup="countChars(this,300,'msg_obs');" ></textarea>
			                 <p id="msg_obs"></p>
					</label>
				</div>
			



				<div class="columns small-10 large-6">  
					<label class="columns small-10 large-12">
						<?php echo lang('estado') ?></label>
						<div class="columns small-10 large-12">
						<?php echo form_dropdown('insumo[estado]', $estados, null, array('id'=>'insumo_estado')) ?>
					</div>
					
				</div>
			</div>
			
		

			
			<div class="columns small-10 large-12">
				<label>
				
					 <input type="hidden"   name="insumo[fecha]" value="<?php echo  Date ('d-m-Y');?>" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="insumo[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="columns small-10 large-12 center">
				<?php echo form_submit(array('name'=>'new_insumo', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
		
	</form>
</div>
</div>

<!-- Fin Agregar insumo -->

<!-- Modal Editar insumo  -->
<div class="large reveal" id="editinsumo" data-reveal>

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('editar-insumo') ?>" >
    	<h3 class="center" style="color: black;"> <?php echo lang('editar.insumo') ?></h3>
		<div  class="container-fluid">

			<div class="large-12 columns">
				<label>
					<?php echo lang('descripcion') ?>
					<input type="text" required name="insumo[descripcion]" maxlength="100" id="descripcion_edit"  class="reset form-control"  style="width: 1000px">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
					<input type="hidden" required name="descripcion_ant" maxlength="100" id="descripcion_ant_edit" class="reset">
				</label>
			</div>

		<div class="large-12 columns">
			<div class="columns small-10 large-6">
				<label>
					<?php echo lang('precio') ?>
					<input type="text" required  name="insumo[precio]"  pattern="^\d*(\.\d{0,2})?$"  class="casilla reset" id="precio_edit" style="width: 500px">
					<span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
			
				<div class="columns small-10 large-6" id="buscar_medida" >  
					  	<label>	<?php echo lang('insumo.medida') ?>
		                    <select class="itemName form-control" style="width:500px;color:black"  name="insumo[unidad_medida]" id="unidad_medida_edit"></select>
		                </label>
		        </div>
		</div>

		<div class="large-12 columns">
         
			<div class="columns large-6">
				<label>
					<?php echo lang('fecha.cotiz') ?></label>
					 <input type="date" required  name="insumo[fecha_cotiz]"  id="fecha_cotiz_edit">
				
			</div>

			<div class="columns large-6">
				<label class="columns large-12">
					<?php echo lang('insumo.tipo') ?></label>
					 <?php echo  form_dropdown(array('name'=>'insumo[tipo]','id'=>'tipo_edit' , 'class'=>'casilla reset','required'=>'required'), $dropdown_tipo) ?>
				  <span class="form-error"></span>
				
			</div>
		</div>
			

			
			<div class="large-12 columns">
				<div class="columns large-6">
					<label>
						<?php echo lang('observacion') ?>
						 <textarea name="insumo[observacion]" onkeyup="countChars(this,300,'msg_obs1');" id="obs_edit" class="reset" style="width: 500px"></textarea>
			                 <p id="msg_obs1"></p>
					</label>
				</div>

				<div class="columns large-6">
					<label class="columns large-12">
						<?php echo lang('estado') ?></label>
						<?php echo form_dropdown('insumo[estado]', $estados, null, array('id'=>'insumo_estado_edit')) ?>
					
				</div>
		</div>
			


			<div class="large-12 columns">
				<label>
				
					 <input type="hidden"  name="insumo[fecha]" value="<?php echo  Date ('d-m-Y');?>" >
					 <input type="hidden" class="reset"  name="id_insumo" id="id_insumo" >

				</label>
			</div>

			<div class="large-12 columns">
				<label>
				   <input type="hidden" class="reset"  name="insumo[usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'edit_insumo', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>
		</div>
		<input type="hidden" name="insum[tipo]" value="" id="tipo_edit" class="reset">
	</form>
</div>

<!-- Fin editar insumo -->


<!-- Modal Eliminar insumo -->

<div class="reveal" id="eliminar" data-reveal>  
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
  
 <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('eliminar-insumo') ?>" class="modal-content" >
    	<div class="container">    	
			<div class="large-12 columns center">
				<img src="<?php echo base_url('public/media/delete.png'); ?>" width="100" height="100" align="center" />
			</div>
    			
	
		<div class="large-12 columns mensaje">
			<p> Usted va a eliminar  el insumo : <span id="descripcion_elim"> </span> 
			</p>					
		</div>
			<input type="hidden" name="id_insumo" value="" id="id_insumo_elim">
			<input type="hidden" name="nombre_insumo" value="" id="nombre_insumo_elim">	

			<input type="hidden" name="solicitante" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" id="solicitante">
			<div id="autorizacion_content" style="display: none">
      			<div class="large-12 columns auth">
      				<label> Nro Autorizacion:
      				<input type="text" name="autorizacion" value="" id="nro_aut" required="required"  onkeypress="return validarNum(event, this, true)">   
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
<!-- Fin eliminar insumo -->
<script>
	
(function($){


   jQuery(document).ready(function(){
    
	jQuery('#example').DataTable({
		 dom: 'Blfrtip',
		   data: <?php echo $insumos_json ?>,
			 pageLength: 5,
			 responsive:true,
			 scrollCollapse: true,
        paging:         true,
       
        fixedColumns: true,
        //   responsive: {
        //     details: {
        //         display: $.fn.dataTable.Responsive.display.modal( {
        //             header: function ( row ) {
        //                 var data = row.data();
        //                 return 'Details for '+data[0]+' '+data[1];
        //             }
        //         } ),
        //         renderer: $.fn.dataTable.Responsive.renderer.tableAll( {
        //             tableClass: 'table'
        //         } )
        //     }
        // },
            "language":{
                            "lengthMenu": "Mostrar _MENU_",
                            "zeroRecords": "No se encontró nada",
                            "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                            "infoEmpty": "No hay registros disponibles",
                            "infoFiltered": "(Filtrado de _MAX_ registros totales)",
                            "search": "Buscar",
                            "previous": "Anterior",
                            "oPaginate": { "sNext":"Siguiente", "sLast": "Último", "sPrevious": "Anterior", "sFirst":"Primero" },
                            "oAria": 
                                    {
                                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                                    }
                        },
			
			 buttons: [ 'print'],
			
columns: [
{
  title: "Nº",
  
 "render": function (data, type, full, meta) 
 {
	 var valueincrement = meta.row+1;
	 return valueincrement;
 }
},

{ 
    title: "Descripcion",
    data: "descripcion",
   
},
{ 
    title: "Precio",
    data: "precio",
    
},
{ 
    title: "Unidad de medida",
    data: "nombre_unidad_medida",
    
},
{ 
    title: "Abreviatura",
    data: "abreviatura",
    
},

{ 
    title: "Tipo Insumo",
    data: "nombre_tipo",
    
},
{ 
    title: "Fecha Cotización",
    data: "fecha_cotiz",
   
},
{ 
    title: "Estado",
    data: null,
    render: function (data, type, full, meta) 
    {
       var estado = '';
       
       if(data.estado == "AC")
       {
            estado = '<span class="success" style="color: black !important;">HABILITADO</span>';
       }

       else
       {
            estado = '<span class="alert" style="color: Red !important;">INHABILITADO</span>';
       }
       
       return estado;
    },
    
},
{ 
    title: "Opciones",
    className: 'text-center',
    data: null,
    render: function (data, type, full, meta) 
    {
       
       var button = '';
        button += '<span >';
        button += '<button data-open="editinsumo" class="button palette-Green-400 bg tooltipster-swinging editinsumo"  title="<?php echo lang('editar.insumo') ?>" id="edit-'+data.id_insumo+'" content="'+data.id_insumo+'">';
        button +='<i class="fontello-edit"></i>';
        button += '</button>';
        button += '</span>';


         var button1 = '';
        button1 += '<span >';
        button1 += '<button data-open="cotizacion" class="button palette-Blue-400 bg tooltipster-swinging cotizacion" title="<?php echo lang('agregar.cotizacion') ?>" content="'+data.id_insumo+'">';
        button1 +='<i class="fontello-attach"></i>';
        button1 += '</button>';
        button1 += '</span>';


         var button2 = '';
        button2 += '<span >';
        button2 += '<button data-open="vercotizacion" class="button palette-Teal-400 bg tooltipster-swinging vercotizacion" title="<?php echo lang('ver.cotizacion') ?>" content="'+data.id_insumo+'">';
        button2 +='<i class="fontello-eye"></i>';
        button2 += '</button>';
        button2 += '</span>';


         var button3 = '';
        button3 += '<span>';
        button3 += '<button data-open="eliminar" class="button palette-Red-900 bg tooltipster-swinging eliminar" title="<?php echo lang('eliminar') ?>" content="'+data.id_insumo+'">';
        button3 +='<i class="fontello-trash"></i>';
        button3 += '</button>';
        button3 += '</span>';

		 var button4 = '';
		button4 += '<span>';
		button4 += '<form action="<?php echo site_url('ver-historial-insumo')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button4 += '<input type="hidden" name="id_insumo" value="'+data.id_insumo+'">';
		button4 += ' <button type="submit" class="button palette-Orange-600 bg tooltipster-swinging verhistorial"   target="_blank" title="<?php echo lang('ver.logs') ?>" content="'+data.id_insumo +'">';
        button4 += '<i class="fontello-ok"></i>';
		button4 += '</button>';
		button4 += '</form>';
        button4 += '</span>';

		
        var opt= button +  button1 +  button2+  button3 + button4;

		return opt;
      
    },
   width:'20%'
}
],
columnDefs: [
            { responsivePriority: 1, targets: 0 },
            { responsivePriority: 10001, targets: 4 },
            { responsivePriority: 2, targets: -2 }
             ]
				});

	});
        
})(jQuery);
</script>

<!--adjuntar cotizacion -->

<div class="large reveal" id="cotizacion" data-reveal="">
<?php $this->load->view('seccion/head_file'); ?>
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>

  <?=form_open_multipart('cotizacion', 'data-abide no-validate'); ?>

	<!-- <form method="post" data-abide accept-charset="utf-8" enctype="multipart/form-data"  action="<?php echo site_url('cotizacion') ?>"> -->
    	<h3 class="center titulo" style="color: black;"> <?php echo lang('agregar.cotizacion') ?></h3>
		<div class="row">
			<div class="large-12 columns" >
				<label>
					<?php echo lang('insumo') ?>					
				   <input type="text" required  name="insumo[insumo]"  id="cotizacion_insumo"  readonly="readonly" class="reset"> 
				   <input type="hidden" class="reset"  name="cotizacion[id_insumo]"  id="id_cotizacion_insumo"> 
				</label>
			</div> 

			 <!--  <?php  $url = $requisito[0]->adjunto;   
                        $cad=explode('/', $url);
                        $imagen=$cad[1];
                  ?>

                  value="<?php echo $imagen ?>"
 -->

                 <div class="large-12 columns">
                    <div class="input_file large-4 columns">  
                        <?=form_label( lang('valido'), 'valido'); ?>
                           <!-- <input id="input-b1" name="valido" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png , image/gif" > -->

                         <div class="input_file"> 
                        	 <input id="input-b1" name="valido" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png , image/gif" >				

                        </div>
                      	
                    </div>
               
                       
                       <div class="input_file large-4 columns" id="fila2">					
							<?=form_label( lang('propuesta'), 'propuesta'); ?> 
						<!-- <input type="file" name="propuesto_1" required="required" class="reset"  accept="image/png, image/jpeg, application/pdf,  application/docx, application/odt">
 -->
						 	
						 	<input id="input-b1" name="propuesto_1" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png , image/gif" >				
						</div>

						<div class="input_file large-4 columns" id="fila2">					
							<?=form_label( lang('propuesta'), 'propuesta'); ?> 
						<!-- <input type="file" name="propuesto_1" required="required" class="reset"  accept="image/png, image/jpeg, application/pdf,  application/docx, application/odt">
 -->
						 	<input id="input-b1" name="propuesto_2" type="file" class="file" data-browse-on-zone-click="true" accept="application/pdf,image/jpg, image/jpeg , image/png , image/gif" >					
						</div>
                           
                  </div>

		
			<div class="large-12 columns">
				<label>
				
					 <input type="hidden"  name="cotizacion[fecha]" value="<?php echo Date ('d-m-Y');?>" >

				</label>
			</div>


			<div class="large-12 columns center"><br>
				<?php echo form_submit(array('name'=>'cotizacion_insumo', 'class'=>'button palette-Teal-400 bg'), lang('guardar.cambios')); ?>
			</div>


		<!--</div> -->
		  <?=form_close() ?>
	<!-- </form> -->
</div>


<!--fin adjuntar cotizacion --> 


<!-- galeria cotizaciones  vercotizacion-->
	
	<div class="large reveal" id="vercotizacion" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>


	<form method="post" data-abide accept-charset="utf-8" enctype="multipart/form-data"  action="<?php echo site_url('cotizacion') ?>" width="100%">
    	<h3 class="center titulo"> <?php echo lang('ver.cotizacion') ?></h3>
		<div class="row">
			
			<div class="large-12 columns" >
				<label>
					<?php echo lang('insumo') ?>					
				   <input type="text" required  name="insumo[insumo]"  id="ver_cotizacion_insumo" readonly="readonly" class="insumo reset"> 
				   <input type="hidden" class="reset"  name="cotizacion[id_insumo]"  id="ver_id_cotizacion_insumo" > 
				    <input type="hidden" class="reset"  name="cotizacion[id_log_insumo]"  id="ver_id_cotizacion_log_insumo"> 
				</label>
			</div> 

			
<!--- prueba datatable--->

<div class="large-12 columns">
				<div class="large-11 large-centered">
				<table id="vertable" class="stack dinamico" data-page-length='25'>
	                        <thead>
	                            <tr>
									<th style="text-aling:center"><?php echo lang('n') ?></th>
									<th style="text-aling:center"><?php echo lang('fecha') ?></th>
	                                <th style="text-aling:center"><?php echo lang('propuesta.oficial') ?></th>
                                    <th style="text-aling:center"><?php echo lang('propuesta.alternativa1') ?></th>
                                    <th style="text-aling:center"><?php echo lang('propuesta.alternativa2') ?></th>
  	                            </tr>
	                        </thead>
	                        <tbody>
								
	                        </tbody>
	                    </table>
				</div>
			</div>


<!-- fin prueba +-->
			<div class="large-12 columns" id="contenedor_cotizaciones_historial" style="padding:15px">


				
			</div>


			


		</div>
	</form>
	
</div>



<!-- fin cotizaciones -->



<script type="text/javascript" charset="utf-8">


$(document).ready(function() {
	
	$(document).on('click','#chk',function() {
   
        var condiciones = $("#chk").is(":checked");
        if (condiciones) {
            document.getElementById('cont').style.display = 'block';
            //event.preventDefault();
        }else{
        	document.getElementById('cont').style.display = 'none';
        }

        $('#insumo_search option:selected').remove(); 
    });

/** validaciones  */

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


/* limpiar campos */
$(document).on('click','.limpiar_campos',function() {

	$('.casilla').val("");
});

$(document).on('click','.newinsumo',function() {

	$("#descripcion_insumo").focus();
});

	$(document).on('click','.editinsumo',function() {
		$(".reset").val();
		console.log(id_ins);
		var id_ins = $(this).attr('content');;

			$.getJSON("<?php echo site_url('servicio/getInsumo');?>", { id_insumo: id_ins })
			.done(function(data) {
				$("#descripcion_edit").val(data[0].descripcion);
				$("#precio_edit").val(data[0].precio);
				$("#tipo_edit").val(data[0].tipo);
				$("#insumo_estado_edit").val(data[0].estado);
				$("#id_insumo").val(data[0].id_insumo);
				$("#fecha_cotiz_edit").val(data[0].fecha_cotiz);
				$("#obs_edit").val(data[0].observacion);
				$('#descripcion_ant_edit').val(data[0].descripcion);
				var $option = $("<option selected></option>").val(data[0].id_unidad_medida).text(data[0].nombre_unidad_medida);

				$('#unidad_medida_edit').append($option).trigger('change');
				
			});
	});

$(document).on('click','.eliminar',function() {

				$('#wait_aut').css('display','none');
				$('#autorizacion_content').css('display', 'none');

				$("#descripcion_elim").html("");
				$("#id_insumo_elim").val("");	
				$("#nombre_insumo_elim").val("");
		var id_ins = $(this).attr('content');
		var tbl="insumo";
			$.getJSON("<?php echo site_url('servicio/getInsumo');?>", { id_insumo: id_ins })
			.done(function(data) {
				$("#descripcion_elim").html(data[0].descripcion);
				$("#id_insumo_elim").val(data[0].id_insumo);	
				$("#nombre_insumo_elim").val(data[0].descripcion);		
			});

			$.getJSON("<?php echo site_url('servicio_eliminacion/getAuth');?>", { id: id_ins, tabla:tbl })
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
							
			var nombre_elemento=$("#nombre_insumo_elim").val();				
		 	var id_ins=$("#id_insumo_elim").val();
			var tbl="insumo";
			var tipo="insumo";
			var solicitante=$("#solicitante").val();
			
						$.post("<?php echo site_url('servicio_eliminacion/solicitar_aut');?>", {id_elemento: id_ins, elemento:nombre_elemento, tipo_elemento:tipo,  tabla: tbl, solicitante:solicitante, estado:"PE"}, function (data) {
						console.log(data);
					});

					$('#autorizacion_content').css('display', 'block');
					$('#delete').css('display', 'block');
					$('#aut').css('display', 'none');
				

});

//adjuntar cotizacion

   //cambiar texto de la libreria
$('.fileinput-upload-button').remove(); 

$('.file-caption-name').attr("placeholder", "Adjuntar Archivo requisito");
$('.file-drop-zone-title').text('Arrastra y suelta archivos aquí ...');
$('.btn-file .hidden-xs').text('Buscar ...');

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

$(document).on('click','.cotizacion',function() {		

	//limpiar casillas;
		
		$('.reset').val("");
		$('#valida').attr({ href: ''});

		$('#propuesto_enl_1').attr({ href: ''	});

		$('#propuesto_enl_2').attr({ href: ''	 });


		 $('#fila_ant_1').hide();
		 $('#fila_ant_2').hide();
		 $('#fila_ant_3').hide();



		
		var id_ins = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getCotizacionActual');?>", { id_insumo: id_ins })
			.done(function(data) {
				if(data.length>0){
				var longitud=data.length; //id_cotizacion_insumo
				$("#cotizacion_insumo").val(data[0].descripcion);
				$("#id_cotizacion_insumo").val(data[0].id_insumo);				
			//	$("#id_cotizacion_log_insumo").val(data[0].id_log); 
											
						$('#fila_ant_1').show();
						$("#valido_ant").val(data[0].archivo); 
						$('#valida').html('Ver cotización vigente');
						$('#valida').attr('href', data[0].archivo);
						$('#id_cotizacion_ant_val').val(data[0].id_cotizacion);
						
						$('#fila_ant_2').show();
						$('#propuesto_ant_2').val(data[0].archivo1);
						$('#propuesto_enl_1').html('Ver cotización vigente');
						$('#propuesto_enl_1').attr('href', data[0].archivo1);
						$('#id_cotizacion_ant_2').val(data[0].id_cotizacion);

						$('#fila_ant_3').show();
						$('#propuesto_ant_3').val(data[0].archivo2);
						$('#propuesto_enl_2').html('Ver cotización vigente');
						$('#propuesto_enl_2').attr('href', data[0].archivo2);
						$('#id_cotizacion_ant_3').val(data[0].id_cotizacion);

					}else{
						$.getJSON("<?php echo site_url('servicio/getInsumoName');?>", { id_insumo: id_ins })
						.done(function(insumo) {
								$("#cotizacion_insumo").val(insumo[0].descripcion);
								$("#id_cotizacion_insumo").val(insumo[0].id_insumo);			
						});
						
					}

		});
	});
//


$(document).on('click','.archivos',function() {	

		var id_item = $(this).attr('content');
			$.getJSON("<?php echo site_url('servicio/getItem');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_archivo").val(item.id_item);
				$("#item_archivo").val(item.item); 
				$("#item_especificacion_ant_txt").val(item.especificacion); 
				$("#item_ficha_ant_txt").val(item.ficha); 
				$("#item_especificacion_ant_enl").attr('href', item.especificacion); 
				$("#item_ficha_ant_enl").attr('href', item.ficha); 
				if(item.especificacion==null){  $("#item_especificacion_ant_enl").html("<br>No se gargó la especificación técnica"); }
				else{$("#item_especificacion_ant_enl").html("<br>Ver Archivo existente");}

				if(item.ficha==null){  $("#item_ficha_ant_enl").html("<br>No se gargó la ficha técnica"); }
				else{$("#item_ficha_ant_enl").html("<br>Ver Archivo existente");}
			});

});










//ver cotizacion


$(document).on('click','.vercotizacion',function() {	

//Destroy the old Datatable
$('#vertable').DataTable().clear().destroy();

//Create new Datatable
$('#vertable').DataTable();
		var id = $(this).attr('content');
		$("#ver_id_cotizacion_insumo").val(id);

		var longitud=$("#contenedor_cotizaciones_historial > div").length; 

		/*for($i=0; $i<longitud; $i++){
			 $('#fila-'+$i+'').remove();  
		}
*/
		$.getJSON("<?php echo site_url('servicio/getInsumo');?>", { id_insumo: id })
			.done(function(data) { 
				
				console.log(data);
				if(data){

					$("#ver_cotizacion_insumo").val(data[0].descripcion);	
			        $("#id_cotizacion_log_insumo").val(data[0].id_log);	

					var id_sol=data[0].solicitud;  //alert(id);
					//id=parseInt(id); 
				

					if(id_sol !=null)
					   {
						  $.getJSON("<?php echo site_url('servicio/getSolicitud');?>", { id_solicitud: id_sol })
								.done(function(dat) { 
								
										$("#ver_cotizacion_insumo").val(dat[0].descripcion);	
										$("#id_cotizacion_log_insumo").val(dat[0].id_log);		

										var tbody = $('#vertable tbody');
										var rowCount = $('#vertable tr').length; 
										var table = $('#vertable').DataTable();
										var nro=1;  
								

										$.getJSON("<?php echo site_url('servicio/historico_cotizacion_total_sol');?>", { id_solicitud: id })
										.done(function(cotizaciones) { 
										console.log(cotizaciones);
											
		            		
														//	var cotizacion = cotizaciones;
												if(cotizaciones){
												cotizaciones.forEach(function(cotizacion, i) {
												//console.log("Persona " + index + " | Nombre: " + persona.nombre + " Edad: " + persona.Edad)
												nro++;  
														var archivo=cotizacion.archivo;  
														var archivo1=cotizacion.archivo1; 
														var archivo2=cotizacion.archivo2; 
														var id_log=cotizacion.id_log_insumo;
														var fecha=cotizacion.fecha;
														var estado=cotizacion.estado;
														var prop=archivo.split("_"); 
														if((prop[1]==="valida")&&(estado=="AC")){texto="propuesta oficial vigente";}

														else if((prop[1]==="valida")&&(estado=="DC")){  texto="propuesta oficial anterior"; }
														else if((prop[1]==="propuesto1")&&(estado=="AC")){ texto="propuesta alternativa vigente";}
														else if((prop[1]==="propuesto1")&&(estado=="DC")){ texto="propuesta alternativa anterior";}
														else if((prop[1]==="propuesto2")&&(estado=="AC")){ texto="propuesta alternativa vigente";}
														else if((prop[1]==="propuesto2")&&(estado=="DC")){ texto="propuesta alternativa anterior";}	
																		
														table.row.add([
															nro,
															cotizacion.fecha,
															'<a href="'+ archivo + ' "  target="blank"  >' + texto+ '</a>',
															'<a href="'+ archivo1 + '" target="blank">' + texto+ '</a>',
															'<a href="'+ archivo2 + '" target="blank">' + texto+ '</a>'
														
														]).draw(false);
													
					

												});			
															
												}else{ 							
													$("#msg").show();							
														$("#contenedor_cotizaciones_historial").html("<h5 align='center' style='color:teal; ' id='msg'>NO SE ADJUNTARON COTIZACIONES</h5>");
													}

														if(dat[0].archivo!=null){

															
																			table.row.add([
																			1,
																			dat[0].fecha,
																			'<a href="'+ dat[0].archivo + ' "  target="blank"  > propuesta oficial vigente</a>',
																			'<a href="'+ dat[0].archivo1 + '" target="blank">propuesta alternativa vigente</a>',
																			'<a href="'+ dat[0].archivo2 + '" target="blank">propuesta alternativa vigente</a>'
																		
																		]).draw(false);
														
																}
											});	
										});	
		

							}
					else{

						
						$.getJSON("<?php echo site_url('servicio/historico_cotizacion_total');?>", { id_insumo: id })
						.done(function(cotizaciones) { 
						
		            		  
		            		  var tbody = $('#vertable tbody');
		            		  var rowCount = $('#vertable tr').length; 
							  var table = $('#vertable').DataTable();
										//	var cotizacion = response.data;
							if(cotizaciones){
											cotizaciones.forEach(function(cotizacion, i) {
											//console.log("Persona " + index + " | Nombre: " + persona.nombre + " Edad: " + persona.Edad)
													
													var archivo=cotizacion.archivo;  
													var archivo1=cotizacion.archivo1; 
													var archivo2=cotizacion.archivo2; 
													var id_log=cotizacion.id_log_insumo;
													var fecha=cotizacion.fecha;
													var estado=cotizacion.estado;
													var prop=archivo.split("_"); 
													if((prop[1]==="valida")&&(estado=="AC")){texto="propuesta oficial vigente";}
													else if((prop[1]==="valida")&&(estado=="DC")){  texto="propuesta oficial anterior"; }
													else if((prop[1]==="propuesto1")&&(estado=="AC")){ texto="propuesta alternativa vigente";}
													else if((prop[1]==="propuesto1")&&(estado=="DC")){ texto="propuesta alternativa anterior";}
													else if((prop[1]==="propuesto2")&&(estado=="AC")){ texto="propuesta alternativa vigente";}
													else if((prop[1]==="propuesto2")&&(estado=="DC")){ texto="propuesta alternativa anterior";}	
													var nro=i+1;  
													table.row.add([
														nro,
														cotizacion.fecha,
														'<a href="'+ archivo + ' "  target="blank"  >' + texto+ '</a>',
														'<a href="'+ archivo1 + '" target="blank">' + texto+ '</a>',
														'<a href="'+ archivo2 + '" target="blank">' + texto+ '</a>'
													
													]).draw(false);
												
				

											});			
															
						}
					});	


					}

					}else{ $("#msg").show();							
								$("#contenedor_cotizaciones_historial").html("<h5 align='center' style='color:teal; ' id='msg'>NO SE ADJUNTARON COTIZACIONES</h5>");
							}


				});	
		
					

	});	


//combos unidad medida
//
$(document).on('click','#mostrar_medida',function() {	

	$("#mostrar_medida").hide();
	$("#buscar_medida").show();
	
});


     jQuery('.itemName').select2({
        placeholder: '--- Seleccionar ---',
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

 




	  jQuery('.itemSearch').select2({
        placeholder: '--- Seleccionar ---',
        ajax: {
          url: 'Search_insumos',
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

 
});



</script>

<script src="<?=base_url('node_modules/bootstrap-fileinput/js/plugins/sortable.min.js')?>"></script>

<script src="<?=base_url('node_modules/bootstrap-fileinput/js/plugins/purify.min.js')?>"></script>
<script src="<?=base_url('node_modules/bootstrap-fileinput/js/fileinput.js')?>"></script>
   
<?php $this->load->view('seccion/pie'); ?>
