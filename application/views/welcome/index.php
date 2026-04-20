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
} */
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
<?php $this->load->view('seccion/pie'); ?>
