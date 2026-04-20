function regillas_maquinaria(){
	var tipo="mq";	
	var tp="mq";
	var tbody = $('#lista_items_mq tbody');
	var table_mq =$('#lista_items_mq').DataTable();
        //en caso de ser item ya registrado en la base de datos
        
         var id_insumo  = $('#id_insumo_box_mq').val();
         var insumo= $('#insumo_box_mq').val();
         var precio=  $('#precio_box_mq').val();
         var unidad_medida= $('#unidad_box_mq').val();
         var id_unidad_medida= $('#id_unidad_box_mq').val();      
         var canti=$('#cantidad_box_mq').val();	//cantidad
      	 var parcial= parseFloat(precio)* parseFloat(canti);
			 parcial=parcial.toFixed(3); 

		// verificar si existe ya el insumo en la grilla
		var r=0;
		
			//revisar no duplicidad del insumo
	
				table_mq
					    .column( 0 )
					    .data()
					    .each( function ( value, index) {
					        //console.log( 'Data in index: '+index+' is: '+value );
						   var ar=value.split(" ");
					       var ar_id=ar[5].split("-"); 
					       	var	id_existente=parseInt(ar_id[2]);
					       	if(id_existente==id_insumo)
								{ r=1; alert("El elemento ya se encuentra en la lista"); 
									limpiar_casillas_mq();
									return false;
								}
							 //console.log("---"+ar_id);
							// console.log("****"+id_funcion);
					    } );
				if(r==0)
				{ 
					// empezamos a crear la fila
								
					   table_mq.row.add([
                    '<div id="ins-'+id_insumo+'"><textarea readonly="readonly" name="insumo[]" width="100%" id="insumo-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_insumo[]"  id="id_insumo-'+tp+'-'+id_insumo+'" class="insumo_mq" /></div>',	
                    '<div><textarea readonly="readonly" name="unidad[]" class="unidad_mq" width="100%" id="unidad-'+tp+'-'+id_insumo+'"></textarea><input type="hidden" name="id_unidad[]"  id="id_unidad-'+tp+'-'+id_insumo+'" /></div>', 							
					'<div><textarea  name="canti[]" class="cantidad_mq" width="100%" id="cantidad-'+tp+'-'+id_insumo+'" onblur="recalcular_precio_mq('+id_insumo+')"></textarea><input type="hidden" name="c[]"  id="c-'+tp+'-'+id_insumo+'" value="'+canti+'" /></div>', 
					'<div><textarea readonly="readonly" name="precio[]" class="precio_mq" width="100%" id="precio-'+tp+'-'+id_insumo+'"></textarea></div>',
					'<div><textarea readonly="readonly" name="parcial[]" class="parcial_mq" width="100%" id="parcial-'+tp+'-'+id_insumo+'"></textarea></div>', 
					'<div><button type="button" class="button palette-Red-800 bg button_eliminar_item_mq" id="button_eliminar_item-'+tp+'-'+id_insumo+'" > <i class="fontello-trash"></i> </button></div> '				
					   ]).draw(false);	


					$('#insumo-'+tipo+'-'+id_insumo+'').text(insumo)	;	
					$('#id_insumo-'+tipo+'-'+id_insumo+'').val(id_insumo)	;	
					$('#unidad-'+tipo+'-'+id_insumo+'').text(unidad_medida)	;	
					$('#id_unidad-'+tipo+'-'+id_insumo+'').val(id_unidad_medida)	;
					$('#precio-'+tipo+'-'+id_insumo+'').text(precio)	;	
					$('#cantidad-'+tipo+'-'+id_insumo+'').text(canti)	;
					$('#c-'+tipo+'-'+id_insumo+'').val(canti)	;	
					$('#parcial-'+tipo+'-'+id_insumo+'').val(parcial)	;	
					var rowCount = $('#lista_items_mq tbody tr').length; //alert(rowCount);
					$('#cant_insumos_mq').val(rowCount);
							
					// limpiar casillas
					limpiar_casillas_mq();
					subtotal_mq();
	}
					

///fin de la verificacion

}
function validar_campos_mq(){
	// validacion de no campos vacios 
	
	var cant=$('#cantidad_mq').val();// alert("---"+cant+"----");
	var ins=$('#item_material_mq').val(); //alert("//////"+ins+"/////");
		var y=0;
		
		if((cant=="")||(cant<=0)){
			$('#cantidad_mq').css('border','1px solid red');
			$('#msg-cant-mq').css('color','red');	
			$('#msg-cant-mq').css('display','block');	
		 y=1;
		}
		
		if((ins==null)||(ins==" ")){
			
			$('#msg-material_mq').css('color','red');
			$('#msg-material_mq').css('display','block');	
			y=1;
		}
			
	return y;	
	}
	// fin val

	
	function crear_elemento_eliminar_mq(indice){
		var fila_del="";
		
		fila_del+='<div id="fila_rem'+indice+'"><input type="hidden" name="del_id_item[]" id="del_id_item'+indice+'" value="'+indice +'">';
		$('#contenedor_eliminados_mq').append(fila_del);
	
		var el = $('#contenedor_eliminados_mq > div').length;
		
		$('#cant_deleted_mq').val(el);
	
	}
//Eliminar fila.
$('#lista_items_mq').on('click', '.button_eliminar_item_mq', function(){	
	var table_mq =$('#lista_items_mq').DataTable();
	// buscar si el item eliminado esta insertado en la base de datos
	var id=$(this).attr("id");// alert("id es------- " +id);
	var args=id.split("-");
    var indice=args[2]; //alert("indice+++++"+indice);
  //  var tipo=args[1];//alert("indice+++++**************"+tipo);
  //id_insumo-mat-60
  var findclass="store_mq";
     var clase= $(this).hasClass(findclass); //$('#id_insumo-'+tipo+'-'+indice+'').attr("class"); 
    // alert("la clase de la fila es-----:"+ clase);
	
	//var fila= $('#contenedor_eliminados_mo > div').length;// alert(fila);

	if(clase){
		crear_elemento_eliminar_mq(indice);
	}


	var row_mq = $(this).closest("tr").get(0);
	  table_mq
        .row( row_mq)
        .remove()
        .draw();

	//$(this).parents('tr').eq(0).remove();
	subtotal_mq();
	limpiar_casillas_mq();
	var rowCount = $('#lista_items_mq tbody tr').length;// alert(rowCount);
	$('#cant_insumos_mq').val(rowCount);
});

/* calcular subtotal*/
function subtotal_mq(){  //alert("llama al metodo desde el metodo......regillas  :");
subtotal_parcial=0;
	$('.parcial_mq').each(function() {  
		subtotal_parcial += parseFloat($(this).val()); 
	}); 
$('#monto_total_precio_mq').val(subtotal_parcial);
subtotal_parcial=subtotal_parcial.toFixed(2);	
var mostrar_monto	=subtotal_parcial + "  Bs.";
$('#txt_monto_total_mq').html(mostrar_monto);
$('#monto_total_precio_sp_mq').html(mostrar_monto);
	//alert("el subtotal es:"+subtotal_parcial);

}
/**************/

function limpiar_casillas_mq(){

			
	$('#insumo_mq').text("")	;
	$('#id_insumo_mq').val("")	;	
	$('#precio_mq').val("")	;	
	$('#cantidad_mq').val("")	;
	$('#id_unidad_mq').val("")	;		
	$('#unidad_medida_mq').val("")	;	
	$('#item_material_mq option:selected').remove(); 
 
}