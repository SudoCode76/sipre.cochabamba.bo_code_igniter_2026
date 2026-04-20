
<?php
if (!defined('BASEPATH')) redirect('pagina-principal','refresh'); ?>
<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>
<?php date_default_timezone_set('America/La_Paz'); ?>

<div class="row">
	<div class="large-12 columns">
		<?php $this->load->view('seccion/mensaje') ?>
	</div>
</div>

<div class="row" style="clear: both;">
	<div class="large-12 columns">
		<div class="box no-shadow ">
	        <div class="box-header panel palette-Teal-600 bg">
	            <!-- tools box -->

	            <h3 class="box-title palette-White"><i class="ti-view-list"></i>
	                <span><?php echo lang('item.list') ?></span>
	            </h3>
	        </div>
				



	        <!-- /.box-header -->
	        <div class="box-body">
                <div class="row">
    

                    <div class="large-12 columns">
                        <h5> Se ha realizado el cambio de formato PDF-1.7 a PDF-1.4  de manera exitosa.</h5>
                        <?php  if(count($dañados)>0){ ?>
                            <hr>
                        <p>La siguiente lista corresponde a aquellas especificaciones técnicas dañadas o faltantes.Se sugiere volver a adjuntar las especificaciones de los items mencionados en la lista   </p>
                    
                    </div>
                        <div class="large-12 columns">
                          
                            <?php 
                                $num=1;
                                    for($i=0; $i<count($dañados); $i++){
                                        
                                        echo $num.")  ".$dañados[$i]."<br>";
                                        $num++;
                                    }
                           
                                }   
                            ?>
                           
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
