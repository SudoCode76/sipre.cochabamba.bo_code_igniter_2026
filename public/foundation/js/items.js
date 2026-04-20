	
function items(){ 
	var tbody = $('#lista_items_proy tbody');
	var table_proy =$('#lista_items_proy').DataTable({
			'info': false,
           // "serverSide": false,
		//	"sDom": 'lBfrtip',
			"bPaginate":false,
        	"bProcessing": true,
        	"lengthChange": true,
			"destroy":true,
            "searching": false,
			"sPaginationType":"full_numbers",
			//"iDisplayLength": 10,
			 responsive: true,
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
		
		var precio_item=$("#precio_item").val(); 
			precio_item=parseFloat(precio_item).toFixed(2);
		var cantidad=$("#cantidad_proy").val();

		var id_unidad=$("#id_unidad").val();
		var nombre_unidad_medida=$("#nombre_unidad_medida").val();

		
		var parcial= parseFloat(precio_item)* parseFloat(cantidad);
			parcial=parcial.toFixed(2);  //alert("<-----"+parcial+"----->");

		var enlace= $('#especificacion_tecnica').val(); 
	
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
				  p=1;
				  return false;
				}
		 });
		
			
		//    $('.iditem').each(function() { 		

		// 			var id_item_existente=$(this).val(); alert(id_item_existente);
			
  // 			if(id_item_existente==id_item)
		// // 				{ r=1; alert("El elemento ya se encuentra en la lista"); return false;}
		// 		});


		// 	  //  	var rowCount = $('#lista_items_proy >tbody >tr').length;  
		// 	  // $("#cantidad_agregados").val(rowCount); 

		// });
		
	

			//	var iditem=$('.id_item_proyecto').val();
			if((r==0)&&(p==0))
				{ 
				table_proy.row.add([
					'<td ><textarea  name="elemento[pri]" class="pri"  id="pri-'+id_item+'" onblur= "validadarprioridad('+id_item+')">'+prio+'</textarea><input type="hidden" name="prio[]" id="prio-'+id_item+'" class="prio" value="'+prio+'" /><span id="sprio-'+id_item+'" style="color:red"></span></td>',	
					'<td><textarea readonly="readonly" name="elemento[grupo]" class="grupo"  id="grupo-'+id_item+'">'+grupo+'</textarea><input type="hidden" name="idgrupo[]"  id="idgrupo-'+id_item+'" value="'+idgrupo+'" /></td>', 				
					'<td><textarea readonly="readonly" name="elemento[subgrupo]" class="subgrupo"  id="subgrupo-'+id_item+'">'+subgrupo+'</textarea><input type="hidden" name="idsubgrupo[]" id="idsubgrupo-'+id_item+'" value="'+id_subgrupo+'"/></td>', 
					'<td><textarea readonly="readonly" name="elemento[item]" cols="100" rows="5" id="item-'+id_item+'" class="iditem">'+nombre_item+'</textarea><input type="hidden" name="iditem[]" id="iditem-'+id_item+'" class="iditem" value="'+id_item+'" /></td>', 
					'<td><textarea readonly="readonly" name="elemento[unidad]" class="unidad"  id="unidad-'+id_item+'">'+nombre_unidad_medida+'</textarea><input type="hidden" name="idunidad[]" id="idunidad-'+id_item+'" value="'+id_unidad+'" /></td>', 
					'<td><textarea  name="canti[]" class="cantidad"  id="cantidad-'+id_item+'" onkeypress="return validarNum(event, this, true);"  onkeyup= "recalcular_precio('+id_item+')">'+cantidad+'</textarea></td>', 
					'<td><textarea readonly="readonly" name="precio[]" class="precio"  id="precio-'+id_item+'">'+precio_item+'</textarea></td>', 
					'<td><textarea readonly="readonly" name="parcial[]" class="parcial"  id="parcial-'+id_item+'">'+parcial+'</textarea></td>', 
					'<td><a href="<?php echo base_url('+ enlace +') ?>" content="'+enlace +'" target="blank" name="docs[]" class="docs" width="100%" id="docs-'+id_item+'" onclick="validar_especificacion(this)">Especificaciones Tecnicas_'+prio+'</a></td>', 
					'<td id="td-'+id_item+'" class="col">'+prio+'</td>', 	
					'<td><button type="button" class="button palette-Red-800 bg button_eliminar_item_proy" id="button_eliminar_item-'+id_item+'"> <i class="fontello-trash"></i> </button></td> '					
					 ]).draw(false);		
					
					
					$('#pri-'+id_item+'').val(prio)	;	
					$('#prio-'+id_item+'').val(prio)	;	
					$('#grupo-'+id_item+'').text(grupo)	;	
					$('#idgrupo-'+id_item+'').val(idgrupo)	;
					$('#subgrupo-'+id_item+'').text(subgrupo)	;	
					$('#idsubgrupo-'+id_item+'').val(id_subgrupo); 
					// alert("nombre_item++++----"+nombre_item);
					$('#item-'+id_item+'').val(nombre_item)	;	
					$('#iditem-'+id_item+'').val(id_item)	;	
					$('#unidad-'+id_item+'').val(nombre_unidad_medida)	;	
					$('#idunidad-'+id_item+'').val(id_unidad)	;
					$('#precio-'+id_item+'').val(precio_item)	;		
					$('#cantidad-'+id_item+'').val(cantidad)	;	
					$('#parcial-'+id_item+'').val(parcial)	;	
					var rowCount = $('#lista_items_proy tbody tr').length; //alert(rowCount);



					$('#cant_items').val(rowCount);
				
					
					// limpiar casillas
					limpiar_casillas_proy();
		
	}
					
	
	var origen="item";
	subtotal_proy(origen);
	
		
}
function restaurar_casilla_proy(){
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
	
	
	


function crear_elemento_eliminar_proy(fila, iditem, contenedor_eliminados){
	var fila_del="";
	var ind=fila+1; 
	fila_del+='<div id="fila_rem'+ind+'" class="fila_del"><input type="hidden" name="del_id_item'+ind+'" id="del_id_item'+fila+'" value="'+iditem +'">';
	$('#contenedor_eliminados').append(fila_del);
	$('#cant_deleted').val(ind);
	var rowCount_proy = $('#lista_items_proy >tbody >tr').length;  

	
	$("#cantidad_agregados").val(rowCount_proy); 
	// var id_box_cont=contador_eliminados.id; 
	// var nombre_cont= id_contenedor.id; 
	// var cont= $('#'+nombre_cont+ '> div').length ;  

}
//Eliminar fila.
$('#lista_items_proy').on('click', '.button_eliminar_item_proy', function(){	
	var table_proy =$('#lista_items_proy').DataTable();
	// buscar si el item eliminado esta insertado en la base de datos
	$(this).addClass('selected');
	var id_proy=$('#id_proyecto_box').val();
	var id=$(this).attr("id"); 
	var args=id.split("-");
	var indice=args[1];//
	var iditem= $('#iditem-'+indice + '').val();
	var findclass="store_proy";
	var clase= $(this).hasClass(findclass); 
	//var clase=$('#iditem-'+indice + '').attr("class"); //alert("la clase de la fila es:"+ clase);

	var fila= $('#contenedor_eliminados > div').length; 

	if(clase){
		
		crear_elemento_eliminar_proy(fila, iditem,contenedor_eliminados);
	}

	// table_proy.row('.selected').remove().draw( false );
	//$(this).remove().draw( false );

	//$(this).parents('tr').eq(0).remove().draw( false );
	var row = $(this).closest("tr").get(0);
	  table_proy
        .row( row)
        .remove()
        .draw();

  

	subtotal_proy("eliminar");
	limpiar_casillas_proy();
	var rowCount = $('#lista_items_proy tbody tr').length; //alert(rowCount);
	$('#cant_items').val(rowCount);
});
/* calcular subtotal*/
function subtotal_proy(origen){ // alert("llama al metodo desde :"+origen);
subtotal_parcial=0;
$('.parcial').each(function() {  
	subtotal_parcial += parseFloat($(this).val()); 
	//alert("el subtotal es:"+subtotal_parcial);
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