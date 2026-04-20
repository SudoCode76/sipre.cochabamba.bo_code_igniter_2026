function regillas_rol(){
	
	var tbody = $('#lista_roles tbody');
	var table_roles =$('#lista_roles').DataTable();
	   
		// verificar si existe ya la funcion esta  en la grilla
			
		var r=0;				
			//revisar no duplicidad de la funcion
		var id_funcion=$('#funcion').val(); //alert('funcion_enviada'+id_funcion);
		var descripcion=$('#funcion_desc').val(); 
		var datos=$('#lista_roles tbody tr').length;
			
			table_roles
			    .column( 1 )
			    .data()
			    .each( function ( value, index) {
			        //console.log( 'Data in index: '+index+' is: '+value );
				   var ar=value.split(" ");
			       var ar_id=ar[5].split("-"); 
			       	var	id_existente=parseInt(ar_id[1]);
			       	if(id_existente==id_funcion)
						{ r=1; alert("El elemento ya se encuentra en la lista"); 
							limpiar_casillas_rol();
							return false;
						}
					// console.log("---"+id_existente);
					// console.log("****"+id_funcion);
			    } );
			//	var iditem=$('.id_item_proyecto').val();
				if(r==0)
				{ 

				     table_roles.row.add([
				           
				            '<label>'+descripcion+'</label>',
				            '<input type="hidden" name="funciones[]"  class="func_rol" id="id_funcion-'+id_funcion+'"  value="'+id_funcion+'" />',
				            '<input type="hidden" name="descripcion[]"  id="desc-'+id_funcion+'"  value="'+descripcion+'" />', 							
							'<div><button type="button" class="button palette-Red-400 bg tooltipster-swinging button_eliminar_funcion store_rol" id="button_eliminar_rol-'+id_funcion+'" > <i class="fontello-trash" ></i></button></div> '				
							   ]).draw(false);			
					
					
					limpiar_casillas_rol();
					
				}
					

///fin de la verificacion


		
	//});
	
	
	
	
		
}
function validar_campos_funciones(){
		// validacion de no campos vacios 
		
		
		var selfuncion=$('#funcion').val(); //alert("---"+cant+"----");
		
			
			if(selfuncion==""){
				$('#funcion').css('border','1px solid red');
				
			}
				
	
}

	
function crear_elemento_eliminar_funcion(indice){
	var fila_del="";
	
	fila_del+='<div id="fila_rem'+indice+'"><input type="hidden" name="del_func[]" id="del_id_funcion'+indice+'" value="'+indice +'">';
	$('#contenedor_eliminados_funcion').append(fila_del);

	var el = $('#contenedor_eliminados_funcion> div').length;
	
	$('#eliminados').val(el);

}
//Eliminar fila.
$('#lista_roles').on('click', '.button_eliminar_funcion', function(){	
	var table_roles =$('#lista_roles').DataTable();
	// buscar si funcion a eliminar esta insertado en la base de datos
	var id=$(this).attr("id");
	var args=id.split("-");
    var indice=args[1]; 
  var findclass="store_funcion";
     var clase= $(this).hasClass(findclass); 

	if(clase){
		crear_elemento_eliminar_funcion(indice);
	}

	
	var row_funcion = $(this).closest("tr").get(0);
	  table_roles
	    .row( row_funcion)
        .remove()
        .draw();

	
	limpiar_casillas_rol();
	var rowCount = $('#lista_roles tbody tr').length;// alert(rowCount);
	$('#cant_funcion').val(rowCount);
});


/**************/

function limpiar_casillas_rol(){

			
	$('#descripcion').val("")	;
	$('#funcion_id').val("")	;	
	$('#funcion').prop('selectedIndex',0);	
}
