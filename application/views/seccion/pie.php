
<!-- <footer>
   <div id="footer"><a target="_blank" href="http://www.cochabamba.bo"><img style="width: 5%" src="<?php echo base_url('public/media/logo_p.png') ?>" alt="" /></a></div>
</footer>-->
</div>
                <!-- End of Container Begin -->
               
            </div>
            <!-- end paper bg -->
        </div>
    </div>

               

    <!-- end of off-canvas-wrap -->
    <!-- end of inner-wrap -->
    <!-- main javascript library -->
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/preloader-script.js') ?>"></script>
        
        <!-- foundation javascript -->
<!--<script src="<?php //echo base_url('public/fondamix/js/what-input.js') ?>"></script>-->
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/foundation.js') ?>"></script>

<!-- main edumix javascript -->
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/slimscroll/jquery.slimscroll.js') ?>"></script>
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/slicknav/jquery.slicknav.js') ?>"></script>
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/sliding-menu.js') ?>"></script>
<script type='text/javascript' src="<?php echo base_url('public/fondamix/js/scriptbreaker-multiple-accordion-1.js')?>"></script>
<script type="text/javascript" src="<?php echo base_url('public/fondamix/js/circle-progress/jquery.circliful.js')?>"></script>
<!-- additional javascript -->

    <script src="<?php echo base_url('public/fondamix/js/datatables/jquery.dataTables.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('public/fondamix/js/footable/js/footable_9e40a019.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('public/fondamix/js/footable/js/footable.sort_9e40a019.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('public/fondamix/js/footable/js/footable.filter_9e40a019.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('public/fondamix/js/footable/js/footable.paginate_9e40a019.js') ?>" type="text/javascript"></script>
    <script src="<?php echo base_url('public/fondamix/js/footable/js/footable.paginate_9e40a019.js') ?>" type="text/javascript"></script>



    <!-- <script type="text/javascript" src="<?php //echo base_url('public/foundation/js/jquery-3.2.1.min.js') ?>"></script> -->
    <script type="text/javascript" src="<?php echo base_url('public/foundation/js/items.js') ?>"></script>
    <script type="text/javascript" src="<?php echo base_url('public/foundation/js/regillas.js') ?>"></script>
    <script type="text/javascript" src="<?php echo base_url('public/foundation/js/regillas_mano_obra.js') ?>"></script>
    <script type="text/javascript" src="<?php echo base_url('public/foundation/js/regillas_maquinaria.js') ?>"></script>
     <script type="text/javascript" src="<?php echo base_url('public/foundation/js/regillas_rol.js') ?>"></script>
     <!-- Select 2 -->
     <!-- <script src="<?php //echo base_url('public/select2/js/jquery.js') ?>"></script>-->
      <script src="<?php echo base_url('public/fondamix/js/vendor/modernizr.js')?>"></script>
      <script src="<?php echo base_url('public/bxslider/jquery.bxslider.js') ?>"></script> 




<!-- <script type='text/javascript' src="<?php //echo base_url('public/foundation/js/dataTables.buttons.min.js') ?>"></script> -->
<script type='text/javascript' src="<?php echo base_url('public/foundation/js/dataTables.responsive.min.js') ?>"></script>

<!-- <script type='text/javascript' src="<?php //echo base_url('public/foundation/js/jzip.min.js') ?>"></script> -->
<script type='text/javascript' src="<?php echo base_url('public/foundation/js/pdfmake.min.js') ?>"></script>
<!-- <script type='text/javascript' src="<?php //echo base_url('public/foundation/js/vfs_fonts.min.js') ?>"></script> -->


  
    
<script type="text/javascript">

   $(document).ready(function(){
        
  
      (function($) {
        "use strict";
       $('.dinamico').dataTable({
            "order": [
                [0, "asc"]
            ],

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
                        }
        });

    })(jQuery);



    (function($) {
        "use strict";
        $('#footable-res2').footable().bind('footable_filtering', function(e) {
            var selected = $('.filter-status').find(':selected').text();
            if (selected && selected.length > 0) {
                e.filter += (e.filter && e.filter.length > 0) ? ' ' + selected : selected;
                e.clear = !e.filter;
            }
        });

        $('.clear-filter').click(function(e) {
            e.preventDefault();
            $('.filter-status').val('');
            $('table.demo').trigger('footable_clear_filter');
        });

        $('input[type="search"]').change(function(e) {
            e.preventDefault();
            $('table.demo').trigger('footable_filter', {
                filter: $('#filter').val()
            });
        });

        $('.filter-api').click(function(e) {
            e.preventDefault();

            //get the footable filter object
            var footableFilter = $('table').data('footable-filter');

            alert('about to filter table by "tech"');
            //filter by 'tech'
            footableFilter.filter('tech');

            //clear the filter
            if (confirm('clear filter now?')) {
                footableFilter.clearFilter();
            }
        });


        
    })(jQuery);


   
 });

    </script>
<script type="text/javascript">


      $('.itemName').select2({
        placeholder: '--- Select Item ---',
        ajax: {
          url: 'Search',
          dataType: 'json',
          delay: 100,
          processResults: function (data) { 
            return {
              results: data
            }; 
          },
          cache: true
        }
      });


</script>
   

  <script type="text/javascript">
    // (function($) {
    //     "use strict";
    //     $('.dinamico').dataTable({
    //         "order": [
    //             [0, "asc"]
    //         ],

    //         "language":{
    //                         "lengthMenu": "Mostrar _MENU_",
    //                         "zeroRecords": "No se encontró nada",
    //                         "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
    //                         "infoEmpty": "No hay registros disponibles",
    //                         "infoFiltered": "(Filtrado de _MAX_ registros totales)",
    //                         "search": "Buscar",
    //                         "previous": "Anterior",
    //                         "oPaginate": { "sNext":"Siguiente", "sLast": "Último", "sPrevious": "Anterior", "sFirst":"Primero" },
    //                         "oAria":
    //                                 {
    //                                     "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
    //                                     "sSortDescending": ": Activar para ordenar la columna de manera descendente"
    //                                 }
    //                     }
    //     });
    // })(jQuery);


    // (function($) {
    //     "use strict";
    //     $('#footable-res2').footable().bind('footable_filtering', function(e) {
    //         var selected = $('.filter-status').find(':selected').text();
    //         if (selected && selected.length > 0) {
    //             e.filter += (e.filter && e.filter.length > 0) ? ' ' + selected : selected;
    //             e.clear = !e.filter;
    //         }
    //     });

    //     $('.clear-filter').click(function(e) {
    //         e.preventDefault();
    //         $('.filter-status').val('');
    //         $('table.demo').trigger('footable_clear_filter');
    //     });

    //     $('.filter-status').change(function(e) {
    //         e.preventDefault();
    //         $('table.demo').trigger('footable_filter', {
    //             filter: $('#filter').val()
    //         });
    //     });

    //     $('.filter-api').click(function(e) {
    //         e.preventDefault();

    //         //get the footable filter object
    //         var footableFilter = $('table').data('footable-filter');

    //         alert('about to filter table by "tech"');
    //         //filter by 'tech'
    //         footableFilter.filter('tech');

    //         //clear the filter
    //         if (confirm('clear filter now?')) {
    //             footableFilter.clearFilter();
    //         }
    //     });
    // })(jQuery);
    </script>

    <script>
        jQuery(document).foundation();
    </script>



    
<script>

    // jQuery(".top-bar-right ul li ul li a").on("touchend", function(event) {
    //     window.location.href = $(this).attr("href");
    // });

    // jQuery('.pagination .paginate_button a').click(function(){
    //     if($(this).attr('href'))
    //     {
    //         $('#publicForm').attr('action', $(this).attr('href'));
    //         //console.log($(this).attr('href'));
    //         $('#publicForm').submit();
    //     }

        //return false;
    //});
</script>   
   



 </body>
</html>
