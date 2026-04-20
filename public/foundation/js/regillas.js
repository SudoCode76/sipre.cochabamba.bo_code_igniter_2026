function regillas(){
	var tipo="mat";	
	var tp="mat";
	var tbody = $('#lista_items_mat tbody');
	var table_mat =$('#lista_items_mat').DataTable();
	
        //en caso de ser item ya registrado en la base de datos
        
         var id_insumo  = $('#id_insumo_box_mat').val();
         var insumo= $('#insumo_box_mat').val();
         var precio=  $('#precio_box_mat').val();
         var unidad_medida= $('#unidad_box_mat').val();
         var id_unidad_medida= $('#id_unidad_box_mat').val();      
         var canti=$('#cantidad_box_mat').val();	
		 var parcial= parseFloat(precio)* parseFloat(canti);
			 parcial=parcial.toFixed(3); 

	if(id_insumo!= '' && insumo!='' && precio!=''){

	
		// verificar si existe ya el insumo en la grilla
			
		var r=0;
		
			//revisar no duplicidad del insumo
		
		 // $('.insumo_mat').each(function() { 
			// var id_insumo_existente=$('.insumo_mat').val();
			// 	if(id_insumo_existente===id_insumo)
			// 			{ r=1; alert("El elemento ya se encuentra en la lista"); }
			// 			limpiar_casillas_mat();
			// 			return false;
			// 		});
			

				table_mat
					    .column( 0 )
					    .data()
					    .each( function ( value, index) {
					        //console.log( 'Data in index: '+index+' is: '+value );
						   var ar=value.split(" ");
					       var ar_id=ar[5].split("-"); 
					       	var	id_existente=parseInt(ar_id[2]);
					       	if(id_existente==id_insumo)
								{ r=1; alert("El elemento ya se encuentra en la lista"); 
									limpiar_casillas_mat();
									return false;
								}
							 //console.log("---"+ar_id);
							// console.log("****"+id_funcion);
					    } );
	

			//	var iditem=$('.id_item_proyecto').val();
				if(r==0)
				{ 

				    table_mat.row.add([
                    '<div id="ins-'+id_insumo+'"><textarea readonly="readonly" name="insumo[]" width="100%" id="insumo-'+tp+'-'+id_insumo+'">'+insumo+'</textarea><input type="hidden" name="id_insumo[]"  id="id_insumo-'+tp+'-'+id_insumo+'" class="insumo_mat"  value="'+id_insumo+'"/></div>',	
                    '<div><textarea readonly="readonly" name="unidad[]" class="unidad_mat" width="100%" id="unidad-'+tp+'-'+id_insumo+'">'+unidad_medida+'</textarea><input type="hidden" name="id_unidad[]"  id="id_unidad-'+tp+'-'+id_insumo+'" value="'+id_unidad_medida+'" /></div>', 							
					'<div><textarea  name="canti[]" class="cantidad_mat" width="100%" id="cantidad-'+tp+'-'+id_insumo+'" onkeyup= "recalcular_precio_mat('+id_insumo+')">'+canti+'</textarea><input type="hidden" name="c[]"  id="c-'+tp+'-'+id_insumo+'" value="'+canti+'" /></div>',  
					'<div><textarea readonly="readonly" name="precio[]" class="precio_mat" width="100%" id="precio-'+tp+'-'+id_insumo+'">'+precio+'</textarea></div>',
					'<div><textarea readonly="readonly" name="parcial[]" class="parcial_mat" width="100%" id="parcial-'+tp+'-'+id_insumo+'">'+parcial+'</textarea></div>', 
					'<div><button type="button" class="button palette-Red-800 bg button_eliminar_item_mat" id="button_eliminar_item-'+tp+'-'+id_insumo+'" > <i class="fontello-trash"></i> </button></div> '				
					   ]).draw(false);		
					
					$('#insumo-'+tipo+'-'+id_insumo+'').text(insumo)	;	
					$('#id_insumo-'+tipo+'-'+id_insumo+'').val(id_insumo)	;	
					$('#unidad-'+tipo+'-'+id_insumo+'').text(unidad_medida)	;	
					$('#id_unidad-'+tipo+'-'+id_insumo+'').val(id_unidad_medida)	;
					$('#precio-'+tipo+'-'+id_insumo+'').text(precio)	;	
					$('#cantidad-'+tipo+'-'+id_insumo+'').text(canti)	;
					$('#c-'+tipo+'-'+id_insumo+'').val(canti)	;	
					$('#parcial-'+tipo+'-'+id_insumo+'').val(parcial)	;	
					var rowCount = $('#lista_items_mat tbody tr').length; //alert(rowCount);
					$('#cant_insumos_mat').val(rowCount);
							
					// limpiar casillas
					limpiar_casillas_mat();
					subtotal_mat();
	}
					

///fin de la verificacion


		
	//});
}
	
	
	
		
}
function validar_campos_mat(){
		// validacion de no campos vacios 
		
		//var cant=$('#cantidad_box_mat').val(); 
		var cant=$('#cantidad_mat').val(); //alert("---"+cant+"----");
		var ins=$('#item_material_mat').val(); //alert("//////"+ins+"/////");
			var y=0;
			
			
			if((cant=="")||(cant<=0)){
				$('#cantidad_mat').css('border','1px solid red');
				$('#msg-cant-mat').css('color','red');	
				$('#msg-cant-mat').css('display','block');	
			 y=1;
			}
			
			if((ins==null)||(ins==" ")){
			//	$('#cantidad_mat').css('border','1px solid red');
				$('#msg-material_mat').css('color','red');
				$('#msg-material_mat').css('display','block');	
				y=1;
			}
				
		return y;	
	//	}
		// fin validacion
}

	
function crear_elemento_eliminar_mat(indice){
	var fila_del="";
	
	fila_del+='<div id="fila_rem'+indice+'"><input type="hidden" name="del_id_item[]" id="del_id_item'+indice+'" value="'+indice +'">';
	$('#contenedor_eliminados_mat').append(fila_del);

	var el = $('#contenedor_eliminados_mat > div').length;
	
	$('#cant_deleted_mat').val(el);

}
//Eliminar fila.
$('#lista_items_mat').on('click', '.button_eliminar_item_mat', function(){	
	var table_mat =$('#lista_items_mat').DataTable();
	// buscar si el item eliminado esta insertado en la base de datos
	var id=$(this).attr("id");// alert("id es------- " +id);
	var args=id.split("-");
    var indice=args[2]; //alert("indice+++++"+indice);
  //  var tipo=args[1];//alert("indice+++++**************"+tipo);
  //id_insumo-mat-60
  var findclass="store_mat";
     var clase= $(this).hasClass(findclass); //$('#id_insumo-'+tipo+'-'+indice+'').attr("class"); 
    // alert("la clase de la fila es-----:"+ clase);
	
	//var fila= $('#contenedor_eliminados_mat > div').length;// alert(fila);

	if(clase){
		crear_elemento_eliminar_mat(indice);
	}

	//$(this).parents('tr').eq(0).remove();
	//
	var row_mat = $(this).closest("tr").get(0);
	  table_mat
        .row( row_mat)
        .remove()
        .draw();

	subtotal_mat();
	limpiar_casillas_mat();
	var rowCount = $('#lista_items_mat tbody tr').length; //alert(rowCount);
	$('#cant_insumos_mat').val(rowCount);
});

/* calcular subtotal*/
function subtotal_mat(){  //alert("llama al metodo desde el metodo......regillas  :");
subtotal_parcial=0;
	$('.parcial_mat').each(function() {  
		subtotal_parcial += parseFloat($(this).val());
	
	});
	//subtotal_parcial=subtotal_parcial.toFixed(2);	 
	subtotal_parcial=roundTo(subtotal_parcial, 2); 
$('#monto_total_precio_mat').val(subtotal_parcial);

var mostrar_monto	=subtotal_parcial + "  Bs.";
$('#txt_monto_total_mat').html(mostrar_monto);
$('#monto_total_precio_sp_mat').html(mostrar_monto);
	//alert("el subtotal es:"+subtotal_parcial);

}


function roundTo(value, places){
	var power = Math.pow(10, places);
	return Math.round(value * power) / power;
}

/**************/
$(document).on('click', '#guardar_insumos_mat', function(){
	var rowCount = $('#lista_items_mat tbody tr').length; 
	$('#cant_insumos_mat').val(rowCount); 
})
function limpiar_casillas_mat(){

			
	$('#insumo_mat').text("")	;
	$('#id_insumo_mat').val("")	;	
	$('#precio_mat').val("")	;	
	$('#cantidad_mat').val("")	;
	$('#id_unidad_mat').val("")	;		
	$('#unidad_medida_mat').val("")	;	
	$('#item_material_mat option:selected').remove(); 


}
