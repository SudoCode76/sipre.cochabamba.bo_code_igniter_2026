<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>

<style type="text/css" media="screen">
.dinamico{
	 font-size:14px !important; 
    color: black !important;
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
	                <span><?php echo lang('roles') ?></span>
	            </h3> 
	        </div>
	                                

	        <!-- /.box-header -->
	        <div class="box-body">
	        <div class="row">
					<div class="large-12 columns">
						<a data-open="newrol" class="button palette-Teal-400 bg"><?php echo lang('registrar.rol') ?></a>
					</div>
				</div>
	        <!-- Table -->
	            <div class="row">
	                <div class="large-12 columns">
	                    <table class="stack dinamico">
	                        <thead>
	                            <tr>
	                                <th><?php echo lang('n') ?></th>
	                                <th><?php echo lang('rol') ?></th>
	                                <th><?php echo lang('estado') ?></th>
	                                <th><?php echo lang('opciones') ?></th>
	                            </tr>
	                        </thead>
	                        <tbody>
								<?php $numero = 1; ?>

								<?php foreach ($roles as $rol): ?>	
									<tr>
										<td><?php echo $numero ?></td>
										<td><?php echo $rol->nombre_rol ?></td>
										<td><?php echo ($rol->estado === 'AC') ? 'ACTIVO' : 'INACTIVO' ; ?></td>
										<td>
		                                	<div class="small button-group editrol" content="<?php echo $rol->id_rol ?>">

		                                		<button data-open="editrol" class="button palette-Teal-800 bg tooltipster-swinging" title="<?php echo lang('editar') ?>">
		                                			<i class="fontello-edit" ></i>
                                                </button>
                                                <button data-open="asignar_funcion" class="button palette-Blue-200 bg tooltipster-swinging asignar_funcion" title="<?php echo lang('asignar.funcion') ?>" content="<?php echo $rol->id_rol ?>">
		                                			<i class="fontello-forward" ></i>
                                                </button>
											</div>
	                                	</td>
									</tr>
									<?php $numero++; ?>
								<?php endforeach ?>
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


<!-- Modal Agregar Rol  -->

<div class="reveal" id="newrol" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/registrarrol') ?>">
    	<h3 class="center"><?php echo lang('registrar.rol') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('rol') ?>
					 <input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="rol[nombre_rol]">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>
			
		

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('rol[estado]', $estados) ?>
				</label>
			</div>

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_rol', 'class'=>'button palette-Teal-800 bg'), lang('registrar')); ?>
			</div>	
		</div>
	</form>
</div>

<!-- Fin Agregar Rol -->

<!-- Modal Editar Rol  -->

<div class="reveal" id="editrol" data-reveal="">
	<button class="close-button" data-close aria-label="Close modal" type="button">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/editarrol') ?>">
    	<h3 class="center"><?php echo lang('editar.rol') ?></h3>
		<div class="row">
			<div class="large-12 columns">
				<label>
					<?php echo lang('rol') ?>
					 <input type="text" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" name="rol[nombre_rol]" id="rol_nombre_rol">
					 <span class="form-error"><?php echo lang('alpha.space') ?></span>
				</label>
			</div>

			<div class="large-12 columns">
				<label>
					<?php echo lang('estado') ?>
					<?php echo form_dropdown('rol[estado]', $estados, null, array('id'=>'rol_estado')) ?>
				</label>
			</div>

			<input type="hidden" name="id_rol" value="" id="rol_id_rol" />

			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'new_rol', 'class'=>'button palette-Teal-400 bg'), lang('editar')); ?>
			</div>	
		</div>
	</form>
</div>

<!-- Fin Editar Rol -->
<!-- asignar funciones    asignar_funcion-->
<div class="reveal" id="asignar_funcion" data-reveal="">

	<button class="close-button" data-close aria-label="Close modal" type="button" id="close">
   		 <span aria-hidden="true">&times;</span>
    </button>
	<form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('administrador/asignarfuncion') ?>">
    	<h3 class="center"> <?php echo lang('asignar.funcion') ?></h3>
		<div class="row">
			<div class="large-12 columns" style="font-size:12px; color: #009; font-weight: bold; font-style: italic">
				
					ROL:
					 <span id="nombre_r" > ROL: </span>
					 <input type="hidden"  name="func[id_rol]" id="id_rol_asignado">
					 <input type="hidden"  name="func[nombre_rol]" id="nombre_rol_asignado">
					 <input type="hidden"  name="cantidad" id="cantidad_filas">
					 <input type="hidden"  name="cant_eliminados" id="eliminados">
					 
				
			</div>
				<div class="columns small-10 large-8">
				<label>
					<?php echo lang('funciones');?>
					<?php echo  form_dropdown(array('name'=>'rol_funcion[id_funcion]','id'=>'funcion' , 'class'=>'casilla'), $dropdown_funciones) ?>
				</label>
			</div>

			<div class="columns small-10 large-2"><br>
				<a href="#" class="button palette-Teal-400 bg" id="agregar" title="<?php echo lang('agregar') ?>">
					<i class="fontello-plus" ></i>
				</a>
			</div>

			<div class="columns small-10 large-12" style="border:solid 1px #ccc;"  id="contenedor">
					<fieldset>
						<legend>Lista de funciones asignadas al rol</legend>

							<div class="columns small-10 large-12" style="background: #33cccc">
								<div class="columns small-10 large-10"><label><?php echo lang ('funciones');?></label></div>
								<div class="columns small-10 large-2"><label><?php echo lang ('quitar');?></label></div>
							</div>
							<div class="columns small-10 large-12" id="contenedor_funciones">
								
								
							</div>
							<div class="columns small-10 large-12"> <br></div>
					</fieldset>

			</div>

			<div class="columns small-10 large-12" id="contenedor_eliminados">
				<!-- aqui array de items eliminados -->
			</div>
			<div class="large-12 columns center">
				<?php echo form_submit(array('name'=>'funcion_rol', 'class'=>'button palette-Teal-400 bg', 'id'=>'guardar_funciones'), lang('guardar')); ?>
			</div>	

		</div>
	</form>
</div>
<!-- fin asignar funciones -->

<script type="text/javascript">
	$('.editrol').click(function() {
		
		var id_rol = $(this).attr('content');


			$.getJSON("<?php echo site_url('servicio/getRol');?>", { id_rol: id_rol })

			.done(function(data) {
				$("#rol_nombre_rol").val(data.nombre_rol);
				$("#rol_estado").val(data.estado);
				$("#rol_id_rol").val(data.id_rol);

			});
	});

// recuperar rol para asignar funcion
$('.asignar_funcion').click(function() {
		
		var id_rol = $(this).attr('content');
		var i= $("#contenedor_funciones > div").length ; 
		var cont= $("#contenedor_eliminados > div").length ; 

						for(var k=0; k<i; k++)
						{
							$('#fila'+k+'').remove();

						}
						for(var c=0; c<cont; c++){
							$('#del_fila'+c+'').remove();

						}
		$("#cantidad_filas").val(i);
		$.getJSON("<?php echo site_url('servicio/getRol');?>", { id_rol: id_rol })

			.done(function(data) {
				document.getElementById("nombre_r").innerHTML=data.nombre_rol;
				$("#id_rol_asignado").val(data.id_rol);
				$("#nombre_rol_asignado").val(data.nombre_rol);

			});

			//consultamos si hay funciones asignadas 
			//
			$.getJSON("<?php echo site_url('servicio/getPermiso_rol');?>", { id_rol: id_rol })
			.done(function(permiso) {
				var objetoJson=permiso;
					var cantidadFunciones = Object.keys(objetoJson).length; 

					
					// generamos la lista de funciones asignadas 
					for(var i=0; i<cantidadFunciones; i++){ 
						agregar_regilla(permiso[i].id_funcion, permiso[i].nombre_funcion, permiso[i].descripcion, i);
					}

			});
			
	});

// asignar funciones
	// grillas funciones
	
		$(document).ready(function(){  
			$("#agregar").on('click' ,function() { 

				//document.getElementById('contenedor').style.display='block';

				var funcion=$('#funcion :selected').val(); //alert(ins);
					 $.getJSON("<?php echo site_url('Servicio/getFuncion');?>", { id_funcion: funcion })
               			.done(function(datos) {
               				// crear grilla
               				
               				var nombre_funcion=datos.nombre_funcion; //alert(desc);
               				var desc=datos.descripcion;
               				var id_funcion=datos.id_funcion;
               				
               				var i= $("#contenedor_funciones > div").length ; 
               				var r=0;
               				//antes de crear fila verificar si no esta repetido
               							
								for(var c=0; c<i; c++)
								{ var id='#id_funcion'+c+'';
									var id_fun=$(id).val();
										if(id_fun===id_funcion)	{ r=1; alert("la funcion ya se encuentra en la lista");  }
								}

               				if(r===0){               				
               				agregar_regilla(id_funcion, nombre_funcion, desc, i);
               				$("#cantidad_filas").val(i);
               				}
                        });
			});
		});
	

	$(document).ready(function(){  
			$("#guardar_funciones").on('click' ,function() { 
			var i= $("#contenedor_funciones > div").length ; 
			$("#cantidad_filas").val(i); 
			
			var cont= $("#contenedor_eliminados > div").length ; 

		$("#eliminados").val(cont);
			});
		});


		function agregar_regilla(id_funcion, nombre_funcion, desc, i)
		{
			 var div1=document.createElement("div");
                 div1.setAttribute('class', 'columns small-10 large-12 ');
                 div1.setAttribute('id', 'fila'+i);
                 if((i%2)==0){
                           div1.setAttribute('style', 'background-color: #dfe; ');
                       }
                 contenedor_funciones.appendChild(div1); // creamos div contenedor de fila

                 var id_div='fila'+i;
                 var divelem1=document.createElement("div");
                 divelem1.setAttribute('class', 'columns small-10 large-1');
                 divelem1.setAttribute('id', 'col_id'+i);
                 document.getElementById(id_div).appendChild(divelem1); // creamos div contenedor de id_insumo

                 // creamos caja id_insumo
                 var caja1=document.createElement("input");
                 	 caja1.setAttribute('type','hidden');
                 	 caja1.setAttribute('name','func-'+i);
                 	 caja1.setAttribute('id', 'id_funcion'+i);
                 	 caja1.setAttribute('value', id_funcion);
                 	
                 	document.getElementById('col_id'+i).appendChild(caja1);

                 //div2
                  var divelem2=document.createElement("div");
                	  divelem2.setAttribute('class', 'columns small-10 large-8');
                 	  divelem2.setAttribute('id', 'col_desc'+i);
                	  document.getElementById(id_div).appendChild(divelem2); 


                 // caja descripcion
                  var caja2=document.createElement("label");
                 	  caja2.setAttribute('id', 'descripcion'+i);
                 	 var node=document.createTextNode(desc);                 	
                 	 caja2.setAttribute('style', 'font-size:12px; display:block; padding-top:2px;');
                 	  caja2.appendChild(node);
                 	    // creacion salto de linea
                	  
                 	document.getElementById('col_desc'+i).appendChild(caja2);

                 	// caja hidden descripcion
                 	 
                  var divelemh=document.createElement("div");
                	  divelemh.setAttribute('class', 'columns small-10 large-1');
                 	  divelemh.setAttribute('id', 'col_descrip'+i);
                	  document.getElementById(id_div).appendChild(divelemh); 

                 // caja descripcion
                  var cajah=document.createElement("input");
                 	 cajah.setAttribute('type','hidden');
                 	 cajah.setAttribute('name','descripcion-'+i);
                 	 cajah.setAttribute('id', 'text_descripcion'+i);
                 	 cajah.setAttribute('value', desc);
                 	document.getElementById('col_descrip'+i).appendChild(cajah);
                //  div boton
                
                
                  var divelem3=document.createElement("div");
                 	  divelem3.setAttribute('class', 'columns small-10 large-2');
                 	  divelem3.setAttribute('id', 'boton'+i);
                document.getElementById(id_div).appendChild(divelem3); 

                 // boton
                  var caja3=document.createElement("a");
                 	  caja3.setAttribute('href','#');
                 	  caja3.setAttribute('tille','Quitar');
                 	  caja3.setAttribute('style', 'display:block; padding-bottom:2px;');
                 	  caja3.setAttribute('onclick',"quitar_rol(fila"+i+","+id_funcion +" )");

                 var elem_i=document.createElement("i");
                 	 elem_i.setAttribute('class', "fontello-minus miboton");
                 	 caja3.appendChild(elem_i);

                 	 
                 	document.getElementById('boton'+i).appendChild(caja3);
             

		}	

// quitar funciones


function quitar_rol(elemento,id_func){
	var node = elemento.id; 
	var id_rol = $("#id_rol_asignado").val();
	var j= $("#contenedor_eliminados > div").length ; 
	//buscar el item a eliminar en la base de datos
	$.getJSON("<?php echo site_url('servicio/getFuncion_rol');?>", { id_rol: id_rol, id_funcion: id_func })
	.done(function(datos) {
		if(datos){
				if((id_func==datos.id_funcion) && (datos.id_rol=== id_rol)){
					crear_elemento_eliminar_rol(datos.id_permiso, j);
				}
		}
	});
	
	
	
		$('#'+node+'').remove();
		
}


// crear array de items a eliminar
// 
function crear_elemento_eliminar_rol(id_permiso, j){

	 var div1=document.createElement("div");
                 div1.setAttribute('class', 'columns small-10 large-12 ');
                 div1.setAttribute('id', 'del_fila'+j);
                 contenedor_eliminados.appendChild(div1); // creamos div contenedor de fila

       // creamos caja id_funcion
                 var caja1=document.createElement("input");
                 	 caja1.setAttribute('type','hidden');
                 	 caja1.setAttribute('name','del_func-'+j);
                 	 caja1.setAttribute('id', 'id_funcion'+j);
                 	 caja1.setAttribute('value', id_permiso);
                 	
                 	document.getElementById('del_fila'+j).appendChild(caja1);

}


</script>

<?php $this->load->view('seccion/pie'); ?>