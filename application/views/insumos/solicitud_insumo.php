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
  */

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
									<span><?php echo lang('solicitud.insumo') ?></span>
								</h3>
					</div>
				
	        <!-- /.box-header -->
	            <div class="box-body">
				 <div class="row">
				  <div class="large-12 columns"></div>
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

<!-- Modal Agregar cotizacion  -->

<script>
	
(function($){

   jQuery(document).ready(function(){
    
	jQuery('#example').DataTable({
		 dom: 'Blfrtip',
		   data: <?php echo $solicitud_insumo ?>,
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
    data: "fecha",
   
},
{ 
    title: "Solicitante",
    data: "nombre_completo",
   
},
{ 
    title: "Ubicación",
    data: "ubicacion",
   
},
{ 
    title: "Justificacion",
    data: "justificacion",
   
},
{ 
    title: "Estado",
    data: null,
    render: function (data, type, full, meta) 
    {
       var estado_aprobacion = '';
       
       if(data.estado_aprobacion == "AP")
       {
            estado = '<span class="success" style="color: black !important;">APROBADO</span>';
       }

       else if(data.estado_aprobacion == "PD")
       {
            estado = '<span class="alert" style="color: Green !important;">PENDIENTE</span>';
       }
       else if(data.estado_aprobacion == "RC")
       {
            estado = '<span class="alert" style="color: Red !important;">RECHAZADO</span>';
       }
       
	  
       return estado;
    },
    
},
{ 
    title: "MOTIVO",
    data: "notificacion",
   
},
{ 
    title: "Opciones",
    className: 'text-center',
    data: null,
    render: function (data, type, full, meta) 
    {
		if(data.estado_aprobacion == "PD"){
		var button='';
		button += '<span>';
		button+='<form action="<?php echo site_url('insumo/edit_solicitud')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button += '<input type="hidden" name="id_solicitud" value="'+data.id_solicitud+'">';
		button+=' <button type="submit" class="button palette-Teal-600 bg tooltipster-swinging editsolicitud"   target="_blank" title="<?php echo lang('editar.solicitud') ?>" content="'+data.id_solicitud +'">';
        button +='<i class="fontello-edit"></i>';
		button += '</button>';
		button += '</form>';
        button += '</span>';
		
		}
		else {

		var button='';
		button += '<span>';
		button+='<form action="<?php echo site_url('insumo/edit_solicitud')?>" method="post" accept-charset="utf-8" style="display:inline;"  target="_blank" >';
		button += '<input type="hidden" name="id_solicitud" value="'+data.id_solicitud+'">';
		button+=' <button type="submit" class="button palette-Teal-600 bg tooltipster-swinging editsolicitud"   target="_blank" title="<?php echo lang('editar.solicitud') ?>" content="'+data.id_solicitud +'" disabled="disabled">';
        button +='<i class="fontello-edit"></i>';
		button += '</button>';
		button += '</form>';
        button += '</span>';	
		}

				
		var button2 = '';
        button2 += '<span >';
        button2 += '<button data-open="vercotizacion" class="button palette-Teal-400 bg tooltipster-swinging vercotizacion" title="<?php echo lang('ver.cotizacion') ?>" content="'+data.id_solicitud+'">';
        button2 +='<i class="fontello-eye"></i>';
        button2 += '</button>';
        button2 += '</span>';


        var opt= button +  button2 ; //+  button1 +  button2+  button3;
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

<!-- galeria cotizaciones  vercotizacion-->
	
<div class="large reveal" id="vercotizacion" data-reveal="">

			<button class="close-button" data-close aria-label="Close modal" type="button">
					<span aria-hidden="true">&times;</span>
			</button>


				<form method="post" data-abide accept-charset="utf-8" enctype="multipart/form-data"  action="<?php echo site_url('cotizacion') ?>">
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

								<div class="row">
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



<script>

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
		$.getJSON("<?php echo site_url('servicio/getSolicitud');?>", { id_solicitud: id })
			.done(function(data) { 
				console.log(data);
					$("#ver_cotizacion_insumo").val(data[0].descripcion);	
					$("#id_cotizacion_log_insumo").val(data[0].id_log);		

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

								if(data[0].archivo!=null){

									
													table.row.add([
													1,
													data[0].fecha,
													'<a href="'+ data[0].archivo + ' "  target="blank"  > propuesta oficial vigente</a>',
													'<a href="'+ data[0].archivo1 + '" target="blank">propuesta alternativa vigente</a>',
													'<a href="'+ data[0].archivo2 + '" target="blank">propuesta alternativa vigente</a>'
												
												]).draw(false);
				                
										}
					});	
				});	
		
					

	});	

	</script>
	
<?php $this->load->view('seccion/pie'); ?>