function material(){
	
	var tbody = $('#lista_items_proy tbody');

	//var fila_contenido = tbody.find('tr').first().html();
	//Agregar fila nueva.
	//$('#lista_items .button_agregar_item').click(function(){
		$('#cantidad').css('border','1px solid gray');
		$('#prioridad').css('border','1px solid gray');
		$('#msg-item').css('display','none');	
		$('#msg-cantidad').css('display','none');	
		$('#msg-prioridad').css('display','none');	
		
		
		//en caso de ser item ya registrado en la base de datos
        var cant=$('#cantidad').val();	//cantidad


		var id_item=$('#id_item_proyecto').val();
		
		var precio_item=$("#precio_item").val(); 
			precio_item=parseFloat(precio_item).toFixed(3);
		var id_unidad=$("#id_unidad").val();
		var nombre_unidad_medida=$("#nombre_unidad_medida").val();

		
		var parcial= parseFloat(precio_item)* parseFloat(cantidad);
			parcial=parcial.toFixed(3); 

		var enlace= $('#especificacion_tecnica').val(); 
	
		// validacion de no campos vacios 
		var noVacio = true;
		var cant=($('#cantidad').val()=="")? false : true;
		var pri=($('#prioridad').val()=="")? false : true;
		var items=($('#nombre_item_proyecto').val()=="")? false : true;
			
		if(cant && pri && grupo && items){
			noVacio = (noVacio && true);
		
		}else{
			noVacio = (noVacio && false);
			
			if(cant==false){
				$('#cantidad').css('border','1px solid red');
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
			var prio_ant=$('.prio').val(); 
			if(prio_ant===prio){
				 alert("Un item con esa prioridad ya existe, por favor modifique el dato");
				  p=1;
				  return false;
				}
		 });
		 $('.iditem').each(function() { 
			var id_item_existente=$('.iditem').val();
			
    			if(id_item_existente===id_item)
						{ r=1; alert("El elemento ya se encuentra en la lista"); return false;}
				});
	

			//	var iditem=$('.id_item_proyecto').val();
				if((r==0)&&(p==0))
				{ 
					// empezamos a crear la fila
					var fila_nueva = $('<tr id="fila'+id_item+'"></tr>');
					var row = "";
					row +='<td ><textarea readonly="readonly" name="elemento[pri]" class="pri" width="100%" id="pri-'+id_item+'"></textarea><input type="hidden" name="prio[]" id="prio-'+id_item+'" class="prio"/></td>'; 				
					row +='<td><textarea readonly="readonly" name="elemento[grupo]" class="grupo" width="100%" id="grupo-'+id_item+'"></textarea><input type="hidden" name="idgrupo[]"  id="idgrupo-'+id_item+'" /></td>'; 				
					row +='<td><textarea readonly="readonly" name="elemento[subgrupo]" class="subgrupo" width="100%" id="subgrupo-'+id_item+'"></textarea><input type="hidden" name="idsubgrupo[]" id="idsubgrupo-'+id_item+'" /></td>'; 
					row +='<td><textarea readonly="readonly" name="elemento[item]" width="100%" id="item-'+id_item+'" class="iditem"></textarea><input type="hidden" name="iditem[]" id="iditem-'+id_item+'" class="iditem" /></td>'; 
					row +='<td><textarea readonly="readonly" name="elemento[unidad]" class="unidad" width="100%" id="unidad-'+id_item+'"></textarea><input type="hidden" name="idunidad[]" id="idunidad-'+id_item+'" /></td>'; 
					row +='<td><textarea  name="canti[]" class="cantidad" width="100%" id="cantidad-'+id_item+'"  onkeyup= "recalcular_precio_mat('+id_insumo+')"></textarea></td>'; 
					row +='<td><textarea readonly="readonly" name="precio[]" class="precio" width="100%" id="precio-'+id_item+'"></textarea></td>'; 
					row +='<td><textarea readonly="readonly" name="parcial[]" class="parcial" width="100%" id="parcial-'+id_item+'"></textarea></td>'; 
					row +='<td><a href="'+ enlace + '" target="blank" name="elemento[docs]" class="docs" width="100%" id="docs-'+id_item+'">Especificaciones Tecnicas</a></td>'; 
					row +='<td><button type="button" class="btn btn-danger button_eliminar_item" id="button_eliminar_item-'+id_item+'"> Eliminar </button></td> '; 					
							
					// agregamos la fila
					fila_nueva.append(row);
					tbody.append(fila_nueva);
					
					$('#pri-'+id_item+'').val(prio)	;	
					$('#prio-'+id_item+'').val(prio)	;	
					$('#grupo-'+id_item+'').text(grupo)	;	
					$('#idgrupo-'+id_item+'').val(idgrupo)	;
					$('#subgrupo-'+id_item+'').text(subgrupo)	;	
					$('#idsubgrupo-'+id_item+'').val(id_subgrupo); 
					
					$('#item-'+id_item+'').val(nombre_item)	;	
					$('#iditem-'+id_item+'').val(id_item)	;	
					$('#unidad-'+id_item+'').val(nombre_unidad_medida)	;	
					$('#idunidad-'+id_item+'').val(id_unidad)	;
					$('#precio-'+id_item+'').val(precio_item)	;		
					$('#cantidad-'+id_item+'').val(cantidad)	;	
					$('#parcial-'+id_item+'').val(parcial)	;	
					var rowCount = $('#lista_items tbody tr').length; 
					$('#cant_items').val(rowCount);
				
					
					// limpiar casillas
					limpiar_casillas();
		
	}
					

///fin de la verificacion


		
	//});
	
	var origen="item";
	subtotal(origen);
	
		
}
function restaurar_casilla(){
	var cant=($('#cantidad').val()=="")? false : true;
	var pri=($('#prioridad').val()=="")? false : true;
	var items=($('#nombre_item_proyecto').val()=="")? false : true;
	if(cant==false){
		$('#cantidad').css('border','1px solid red');
		$('#msg-cantidad').css('color','red');	
		$('#msg-cantidad').css('display','block');	
	}else{$('#cantidad').css('border','1px solid gray');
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
	fila_del+='<div id="fila_rem'+ind+'"><input type="hidden" name="del_id_item'+ind+'" id="del_id_item'+fila+'" value="'+iditem +'">'
	$('#contenedor_eliminados').append(fila_del);
	$('#cant_deleted').val(ind);
	// var id_box_cont=contador_eliminados.id; 
	// var nombre_cont= id_contenedor.id; 
	// var cont= $('#'+nombre_cont+ '> div').length ;  

}
//Eliminar fila.
$('#lista_items').on('click', '.button_eliminar_item', function(){	
	// buscar si el item eliminado esta insertado en la base de datos
	var id_proy=$('#id_proyecto_box').val(); 
	var id=$(this).attr("id"); 
	var args=id.split("-");
	var indice=args[1]; 
	var iditem= $('#iditem-'+indice + '').val();
	var clase=$('#iditem-'+indice + '').attr("class"); 
	
	var fila= $('#contenedor_eliminados > div').length;// alert(fila);

	if(clase){
		crear_elemento_eliminar(fila, iditem,contenedor_eliminados);
	}

	$(this).parents('tr').eq(0).remove();
	subtotal("eliminar");
	limpiar_casillas();
	var rowCount = $('#lista_items tbody tr').length; 
	$('#cant_items').val(rowCount);
});
/* calcular subtotal*/
function subtotal(origen){  
subtotal_parcial=0;
$('.parcial').each(function() {  
	subtotal_parcial += parseFloat($(this).val()); 
	
}); 
subtotal_parcial=roundTo(subtotal_parcial, 2);
//subtotal_parcial=subtotal_parcial.toFixed(2);		
document.getElementById('txt_monto_total').innerHTML=formatNumber.new(subtotal_parcial, "Bs.");
document.getElementById('monto_total_precio_sp').innerHTML=formatNumber.new(subtotal_parcial, "Bs.");
}
function roundTo(value, places){
	var power = Math.pow(10, places);
	return Math.round(value * power) / power;
}
/**************/

function limpiar_casillas(){

			
	$('#prioridad').val("")	;	
	$('#grupo_proyecto').val("")	;	
	$('#id_grupo_proyecto').val("")	;
	$('#id_subgrupo_proyecto').val("")	;	
	$('#subgrupo_proyecto').val("")	;
	$('#nombre_item_proyecto').val("")	;	
	$('#id_item_proyecto').val("")	;	
	$('#precio_item').val("")	;	
	$('#cantidad').val("")	;
	$('#id_unidad').val("")	;		
	$('#nombre_unidad_medida').val("")	;	
	$('#especificacion_tecnica').val("")	;	
	$('#select2-item_proyecto-container').val("");
	$('.item').empty().trigger("change");
}