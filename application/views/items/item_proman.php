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
	select, input[type]{
		height: 30px; 
		border-radius: 5px; 
		width: 100%;
		font-size: 11px !important;
		}
	          

label, input, select, textarea, label{
    color: black !important;
    font-size:12px !important;
   

}
.dinamico{
	 color: black !important;
    font-size:14px !important;

}


.page-item 
{
    color: black !important;
}

table { 
    border-spacing: 0;
    border-collapse: collapse;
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
	        <div class="box-header panel palette-Teal-600 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('item.list.op') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
			<div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newitem" class="button fontello-plus palette-Teal-400 bg limpiar_campos"><?php echo lang('nuevo') ?></a>
					</div>
					<!-- busqueda especifica -->
					<div  class="large-8 columns">
				<fieldset>
					<legend>
					Busqueda Especifica
					</legend>
				
			
					<div  class="large-5 columns">
						<form  method="post" action="<?php echo site_url('item_search') ?>" >
							<?php echo  form_dropdown(array('name'=>'grupos', 'id'=>'select_grupos'), $dropdown_grupo1) ?>
					</div>
									
					<div  class="large-5 columns">
						
							<?php //echo  form_dropdown(array('name'=>'sgrupos', 'id'=>'select_subgrupos'), $dropdown_sgrupo) ?>		
							<select name="sgrupos" id="select_subgrupos">
								<option value="">Seleccionar</option>
							</select>
					</div>
					<input type="text" name="formato" value="PC_PROMAN" style="display:none">
					<div  class="large-2 columns">		
						<button type="button" class="button fontello-search palette-Blue-400 bg buscar_grupos"><?php echo lang('buscar') ?></button>
						</form>
					</div>
				</div>
				</fieldset>
				</div>
					

					<!-- fin busqueda especifica  -->




					<table id="listado_item"  class="display" style="width:100%; ">
	                        <thead>
						
	                            <tr>

	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('grupo') ?></th>
	                                <th><?php echo lang('subgrupo') ?></th>
	                                <th><?php echo lang('item.i') ?></th>
									<th><?php echo lang('item.precio') ?></th>
	                                <th><?php echo lang('insumo.medida') ?></th>
									<th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>	                             

	                            </tr>
	                        </thead>
	                        <tbody>
				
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




<!-- Modal recalcular item  -->

<div class="reveal" id="recalcular" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8"  enctype="multipart/form-data"  action="<?php echo site_url('recalcular-item-proman') ?>" target="_blank">
    	<h3 class="center"> <?php echo lang('recalcular') ?></h3>
		<div class="row">
		
		<fieldset>
			<legend> Recalcular Precios Unitarios por periodos de tiempo</legend>
			
			<div class="large-12 columns">				
					<label><?php echo lang('item.i'); ?>
						<input type="text" name="recalcular[nombre_item]" id='nombre_item_rc' readonly="readonly" style="font-size: 10px !important;">
						<input type="hidden" name="recalcular[id_item]" id='id_item_rc'>
				    </label>			
			</div>


			<div class="large-12 columns">
				<!--div class="large-6 columns" -->

					<label>
						<?php echo lang('fecha.impresion') ?>
						<input type="date" name="recalcular[fecha]" required="required">
				
					</label>
				<!--/div>
			

				<div class="large-6 columns">
					<label>
							<?php //echo lang('fecha.f') ?>
							<input type="date" name="recalcular[fecha_fin]" >
					</label>
				</div -->
			</div>


			

  		
	</fieldset>

		
 		<div class="large-12 columns">
				<label>
				   <input type="hidden" required  name="item[id_usuario]" value="<?php echo $this->session->userdata('usuario')->id_usuario;  ?>" >
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_item', 'class'=>'button palette-Teal-400 bg'), lang('registrar')); ?>
			</div>
		</div>
	</form>
</div>

<!-- Fin recalcular item -->


<script type="text/javascript" charset="utf-8">

	
(function($){
   jQuery(document).ready(function(){


	/* nuevo*/


	var table = $('#listado_item').DataTable({
		
        lengthMenu: [[10, 20, 50, 100, 1000, -1], [10, 20, 50, 100, 1000, "All"]],
        "lengthChange": true,
        //responsive: true,
        "processing": true,
        "serverSide": true,
        "paging": true,
        //colReorder: true,
        "searching": true,
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            "sInfoEmpty": "",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix": "",
            "sSearch": 'Buscar:',
            "sUrl": "",
            "sInfoThousands": ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            },
            "buttons": {
                "copy": "Copiar",
                "colvis": "Visibilidad"
            }
        },
        //datos
        "ajax": {
			"url": "<?php echo site_url('servicio/listar_item');?>",  
           
            //sirve para enviar variables en la peticion http
            "data": function (d) {
               
                d.search_custom = d.search.value;
				d.filter_grupo = $('#select_grupos').val();
				d.filter_subgrupo = $('#select_subgrupos').val();
				d.formato = 'PC_PROMAN'; 
				
            }
        },
      
        "columns": [
            {
                sortable: false,
                "render": function (data, type, row, meta) {
                    var value = meta.row + meta.settings._iDisplayStart + 1; //contador de numeros.
                    return value.toString();
                }
            },
    		{ "data": "grupo" },
            { "data": "subgrupo" },
            { "data": "nombre_item" },
			{ "data": "precio_calculado.toString()" },
            { "data": "medida" },
            { "data": "estado" },
          
           
            {
                sortable: false,
                "render": function (data, type, row, meta) {

					/* <a href="<?php //echo site_url('Items/analisis_precio_fndr/'.$item->id_item.'')?>" class="button palette-Teal-600 bg tooltipster-swinging analisis"  target='_blank' title="<?php echo lang('analisis') ?>" content="<?php echo $item->id_item ?>">
													<i class="fontello-calculator" ></i>
						        </a> */

		var button5='';
		button5 += '<span>';
		button5+='<form action="<?php echo site_url('Items/analisis_precio_proman')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button5 += '<input type="hidden" name="item_id_item" value="'+row.id_item+'">';
		button5+=' <button type="submit" class="button palette-Teal-600 bg tooltipster-swinging analisis"   target="_blank" title="<?php echo lang('analisis') ?>" content="'+row.id_item +'">';
        button5 +='<i class="fontello-calculator"></i>';
		button5 += '</button>';
		button5 += '</form>';
        button5 += '</span>';
				
		var button6='';
		button6 += '<span>';
        button6 += '<button data-open="recalcular" class="button palette-Teal-800 bg tooltipster-swinging recalcular" title="<?php echo lang('recalcular') ?>"   target="blank"  content="'+row.id_item +'">';
        button6 +='<i class="icon-loading"></i>';
        button6 += '</button>';
        button6 += '</span>';
		
		
	
		var opt=  button5 +  button6;
		return opt;
      
                }
            }
        ],
		dom: 'Blfrtip',
        buttons: ['pageLength', {
            extend: 'excelHtml5',
            titleAttr: 'Exportar el resporte a EXEL',
            autoFilter: true,
            title: 'Reporte de Boleta de Infracción',
            text: 'EXPORTAR EXEL',
            //message: "Any message for header inside the file. I am not able to put message in next row in excel file but you can use \n",
            customize: function (xlsx) {
            }
        },
          
        ]
    });
	/**fin nuevo */

   


   
  
    
     $('#select_grupos').on('change', function () {
                    table.columns(1).search( this.value ).draw();
                } );
                $('#select_subgrupos').on('change', function () {
                    table.columns(2).search( this.value ).draw();
                } );

						   




	});



        
})(jQuery); 


/* limpiar campos */
$(document).on('click', '.limpiar_campos', function() {
	$('.casilla').val("");

	//$('#$linea_nro_largo').val("SELECCIONAR");

});
/**/


// recalcular_form

$(document).on('click','.recalcular',function() {

	var id_item = $(this).attr('content');

			$.getJSON("<?php echo site_url('servicio/getItem_edit');?>", { id: id_item })
			.done(function(item) {
				$("#id_item_rc").val(item.id_item);
				$("#nombre_item_rc").val(item.item);
			});

});


</script>



<script>
	// funcion para dar formato de miles a las sumas totales
	var formatNumber = {
 separador: ",", // separador para los miles
 sepDecimal: '.', // separador para los decimales
	 formatear:function (num){
	 num +='';
	 var splitStr = num.split('.');
	 var splitLeft = splitStr[0];
	 var splitRight = splitStr.length > 1 ? this.sepDecimal + splitStr[1] : '';
	 var regx = /(\d+)(\d{3})/;
			 while (regx.test(splitLeft)) {
			 splitLeft = splitLeft.replace(regx, '$1' + this.separador + '$2');
			 }
	 			return this.simbol + splitLeft +splitRight;
	 },
	 new:function(num, simbol){
	 this.simbol = simbol ||'';
	 return this.formatear(num);
	 }
};


// para validacion
function validarNum(event, element, _float){
	event = event || window.event;
	var charCode = event.which || event.keyCode;
	if (charCode == 8 || charCode == 13 || (_float ? (element.value.indexOf('.') == -1 ? charCode == 46 : false) : false))
		return true;
	else if ((charCode < 48) || (charCode > 57))
		return false;
	return true;
}



//validacion dse patrones
//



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


</script>

</script>
<?php $this->load->view('seccion/pie'); ?>
