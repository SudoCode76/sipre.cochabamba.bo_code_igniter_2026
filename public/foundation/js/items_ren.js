	
function items(){ 
	var tbody = $('#lista_items_proy tbody');
		var table_proy =jQuery('#lista_items_proy').DataTable({
			 //"aLengthMenu": [[5, 10, 15, -1], [5, 10, 15, "Todos"]],
			
			'info': false,
            "serverSide": false,
			"sDom": 'lBfrtip',
			"bPaginate":false,
        	"bProcessing": true,
        	"lengthChange": true,
			"destroy":true,
            "searching": false,
			"sPaginationType":"full_numbers",
			//"iDisplayLength": 10,
			 responsive: true,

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
			"order": [[ 9, "asc" ]],
			"columnDefs": [
                    {
                        "targets": [ 9 ],
                        "visible": false,
                        "searchable": true
                    }
				],

				 stateSave: true
				});
	//var fila_contenido = tbody.find('tr').first().html();
	//Agregar fila nueva.
	//$('#lista_items .button_agregar_item').click(function(){
		$('#cantidad_proy').css('border','1px solid gray');
		$('#prioridad').css('border','1px solid gray');
		$('#msg-item').css('display','none');	
		$('#msg-cantidad').css('display','none');	
		$('#msg-prioridad').css('display','none');	
		
		// num_indice= Math.abs(rowCount);
		//num_indice= Math.abs(rowCount-2);
		
		
		//en caso de ser item ya registrado en la base de datos
		var prio=	$('#prioridad').val(); 

		var grupo=	$('#grupo_proyecto').val(); 
		var idgrupo=	$('#id_grupo_proyecto').val();

		var id_subgrupo=$("#id_subgrupo_proyecto").val();
		var subgrupo=$("#subgrupo_proyecto").val();

		
		var nombre_item=$('#nombre_item_proyecto').val();
		var id_item=$('#id_item_proyecto').val();
		
		var precio_item=$("#precio_item").val(); //alert("nombre_item----"+nombre_item);
			precio_item=parseFloat(precio_item).toFixed(3);
		var cantidad=$("#cantidad_proy").val();

		var id_unidad=$("#id_unidad").val();
		var nombre_unidad_medida=$("#nombre_unidad_medida").val();

		
		var parcial= parseFloat(precio_item)* parseFloat(cantidad);
			parcial=parcial.toFixed(3);  //alert("<-----"+parcial+"----->");

		var enlace= $('#especificacion_tecnica').val();  //alert(enlace);
		var enl= $('#especificacion_tecnica').val(); 
	
		// validacion de no campos vacios 
		var noVacio = true;
		var cant=($('#cantidad_proy').val()=="")? false : true;
		var pri=($('#prioridad').val()=="")? false : true;
		var items=($('#nombre_item_proyecto').val()=="")? false : true;
			
		if(cant && pri && grupo && items){
			noVacio = (noVacio && true);
		
		}else{
			noVacio = (noVacio && false);
			
			if(cant==false){
				$('#cantidad_proy').css('border','1px solid red');
				$('#msg-cantidad').css('color','red');	
				$('#msg-cantidad').css('display','block');	
			}
			if(pri==false){
				$('#prioridad').css('border','1px solid red');
				$('#msg-prioridad').css('color','red');	
				$('#msg-prioridad').css('display','block');	
			}
			if(items==false){
				$('#msg-item').css('color','red');
				$('#msg-item').css('display','block');	

			}
				
			return false;
		}
		// fin validacion
		// verificar si existe ya el item en la grilla
		// prioridad no repetida


		
		var r=0;
		var p=0;
		//var ident=iditem;
		//revisar no duplicidad de la prioridad
		$('.prio').each(function() { 
			var prio_ant=$('.prio').val(); //alert("prioridad_anterior----"+prio_ant);
			if(prio_ant===prio){
				 alert("Un item con esa prioridad ya existe, por favor modifique el dato");
				 limpiar_casillas_proy();
				  p=1;
				  return false;
				}
		 });
		 // $('.iditem').each(function() { 
			// var id_item_existente=$('.iditem').val();
			
   //  			if(id_item_existente===id_item)
			// 			{ r=1; alert("El elemento ya se encuentra en la lista"); return false;}
			// 	});
	


					table_proy
						    .column( 0 )
						    .data()
						    .each( function ( value, index) {
						        //console.log( 'Data in index: '+index+' is: '+value );
							   var ar=value.split(" ");
						       var ar_id=ar[6].split("-"); 
						       	var	id_existente=parseInt(ar_id[1]);
						       	if(id_existente==id_item)
									{ r=1; alert("El elemento ya se encuentra en la lista"); 
										limpiar_casillas_proy();
										return false;
									}
						    } );

			//	var iditem=$('.id_item_proyecto').val();
			if((r==0)&&(p==0))
				{ 

				 table_proy.row.add([
		 		'<td > <textarea  name="elemento[pri]" class="pri" width="100%" id="pri-'+id_item+'" onblur= "validadarprioridad('+id_item+')">'+prio+'</textarea>  <input type="hidden" name="prio[]" id="prio-'+id_item+'" class="prio" value="'+prio+'" /><span id="sprio-'+id_item+'" style="color:red"></span></td>',				
		 		'<td><textarea readonly="readonly" name="elemento[grupo]" class="grupo" width="100%" id="grupo-'+id_item+'">'+grupo+'</textarea><input type="hidden" name="idgrupo[]"  id="idgrupo-'+id_item+'" value="'+idgrupo+'" /></td>', 				
		 	'<td><textarea readonly="readonly" name="elemento[subgrupo]" class="subgrupo" width="100%" id="subgrupo-'+id_item+'">'+subgrupo+'</textarea><input type="hidden" name="idsubgrupo[]" id="idsubgrupo-'+id_item+'" value="'+id_subgrupo+'"/></td>',
		 '<td><textarea readonly="readonly" name="elemento[item]" width="100%" id="item-'+id_item+'">'+nombre_item+'</textarea><input type="hidden" name="iditem[]" id="iditem-'+id_item+'" class="iditem"  value="'+ id_item+'"/></td>', 
		 '<td><textarea readonly="readonly" name="elemento[unidad]" class="unidad" width="100%" id="unidad-'+id_item+'">'+nombre_unidad_medida+'</textarea><input type="hidden" name="idunidad[]" id="idunidad-'+id_item+'" value="'+id_unidad+'" /></td>', 
		 '<td><textarea name="canti[]" class="cantidad" width="100%" id="cantidad-'+id_item+'" onkeyup= "recalcular_precio('+id_item+')" />'+cantidad+'</textarea></td>', 
		 '<td><textarea readonly="readonly" name="precio[]" class="precio" width="100%" id="precio-'+id_item+'">'+precio_item+'</textarea></td>', 
		 '<td><textarea readonly="readonly" name="parcial[]" class="parcial" width="100%" id="parcial-'+id_item+'">'+parcial+'</textarea></td>', 
		 '<td><a href="<?php echo base_url('+ enlace +') ?>" content="'+enlace +'" target="blank" name="docs[]" class="docs" width="100%" id="docs-'+id_item+'" onclick="validar_especificacion(this)">Especificaciones Tecnicas_'+prio+'</a></td>', 
		 '<td id="td-'+id_item+'" class="col">'+prio+'</td>', 			
					'<td><button type="button" class="btn btn-danger button_eliminar_item_proy" id="button_eliminar_item-'+id_item+'"> Eliminar </button></td> '					
					 ]).draw(false);		
					


	
					// $('#pri-'+id_item+'').val(prio)	;	
					// $('#td-'+id_item+'').html(prio)	;	
					// $('#prio-'+id_item+'').val(prio)	;	
					// $('#grupo-'+id_item+'').text(grupo)	;	
					// $('#idgrupo-'+id_item+'').val(idgrupo)	;
					// $('#subgrupo-'+id_item+'').text(subgrupo)	;	
					// $('#idsubgrupo-'+id_item+'').val(id_subgrupo); 
					// // alert("nombre_item++++----"+nombre_item);
					// $('#item-'+id_item+'').val(nombre_item)	;	
					// $('#iditem-'+id_item+'').val(id_item)	;	
					// $('#unidad-'+id_item+'').val(nombre_unidad_medida)	;	
					// $('#idunidad-'+id_item+'').val(id_unidad)	;
					// $('#precio-'+id_item+'').val(precio_item)	;		
					// $('#cantidad-'+id_item+'').val(cantidad)	;	
					$('#parcial-'+id_item+'').val(parcial)	;	
					var rowCount = $('#lista_items_proy tbody tr').length; 
					$('#cant_items').val(rowCount);
				
					// limpiar casillas
					limpiar_casillas_proy();
		
	}
					
	
	var origen="item";
	subtotal_proy(origen);
	
		
}
function restaurar_casilla(){
	var cant=($('#cantidad_proy').val()=="")? false : true;
	var pri=($('#prioridad').val()=="")? false : true;
	var items=($('#nombre_item_proyecto').val()=="")? false : true;
	if((cant==false)||(cant<=0)){
		$('#cantidad').css('border','1px solid red');
		$('#msg-cantidad').css('color','red');	
		$('#msg-cantidad').css('display','block');	
	}else{$('#cantidad_proy').css('border','1px solid gray');
			$('#msg-cantidad').css('display','none');	
		}
	
	if(pri==false){
		$('#prioridad').css('border','1px solid red');
		$('#msg-prioridad').css('color','red');	
		$('#msg-prioridad').css('display','block');	
	}else{
		$('#prioridad').css('border','1px solid gray');
		$('#msg-prioridad').css('display','none');	
	}

	if(items==false){
		$('#msg-item').css('color','red');
		$('#msg-item').css('display','block');	

	}else{
		$('#msg-item').css('display','none');	
		}
}
	
	
	


function crear_elemento_eliminar(fila, iditem, contenedor_eliminados){
	var fila_del="";
	var ind=fila+1;
	fila_del+='<div id="fila_rem'+ind+'" class="fila_del"><input type="hidden" name="del_id_item'+ind+'" id="del_id_item'+fila+'" value="'+iditem +'">';
	$('#contenedor_eliminados').append(fila_del);
	$('#cant_deleted').val(ind);
	
}
//Eliminar fila.
$('#lista_items_proy').on('click', '.button_eliminar_item_proy', function(){	
	var table_proy =jQuery('#lista_items_proy').DataTable();
	// buscar si el item eliminado esta insertado en la base de datos
	$(this).addClass('selected');
	var id_proy=$('#id_proyecto_box').val(); 
	var id=$(this).attr("id"); 
	var args=id.split("-");
	var indice=args[1];
	var iditem= $('#iditem-'+indice + '').val();
	var findclass="store_proy";
	var clase= $(this).hasClass(findclass); 
	
	var fila= $('#contenedor_eliminados > div').length;
	if(clase){
		crear_elemento_eliminar(fila, iditem,contenedor_eliminados);
	}

	
	var row = $(this).closest("tr").get(0);
	  table_proy
        .row( row)
        .remove()
        .draw();

  

	subtotal_proy("eliminar");
	limpiar_casillas_proy();
	var rowCount = $('#lista_items_proy tbody tr').length; 
	$('#cant_items').val(rowCount);
});
/* calcular subtotal*/
function subtotal_proy(origen){ 
subtotal_parcial=0;
$('.parcial').each(function() {  
	subtotal_parcial += parseFloat($(this).val()); 
	
}); 

subtotal_parcial=subtotal_parcial.toFixed(2);		
document.getElementById('txt_monto_total').innerHTML=formatNumber.new(subtotal_parcial, "Bs.");
document.getElementById('monto_total_precio_sp').innerHTML=formatNumber.new(subtotal_parcial, "Bs.");
}
/**************/

function limpiar_casillas_proy(){
		
	$('#prioridad').val("")	;	

	$('#grupo_proyecto').val("")	;	
	$('#id_grupo_proyecto').val("")	;
	$('#id_subgrupo_proyecto').val("")	;	
	$('#subgrupo_proyecto').val("")	;
	$('#nombre_item_proyecto').val("")	;	
	$('#id_item_proyecto').val("")	;	
	$('#precio_item').val("")	;	
	$('#cantidad_proy').val("")	;
	$('#id_unidad').val("")	;		
	$('#nombre_unidad_medida').val("")	;	
	$('#especificacion_tecnica').val("")	;	
	$('#item_proyecto option:selected').remove(); 
}
