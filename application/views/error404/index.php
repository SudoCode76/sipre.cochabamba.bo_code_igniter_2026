<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>

 <div class="row">
    <div class="large-12 columns">
        <section class="page-error">
            <div class="error-page">
                <div class="error-content">
                    <h2 class=":">4<i class="ti-face-sad"></i>4</h2>
                    <h3><small><?php echo lang('pagina.noencontrada') ?></small></h3>
                    <div class="container-loading">
                        <div class="ball"></div>
                        <div class="ball"></div>
                        <div class="ball"></div>
                        <div class="ball"></div>
                        <div class="ball"></div>
                        <div class="ball"></div>
                        <div class="ball"></div>
                    </div>
                    <p> No pudimos encontrar la página que buscabas. Puedes regresar a la <a class="error-link" href="<?php echo site_url() ?>"> Página Principal </a></p> 
                </div>
                <!-- /.error-content -->
            </div>
            <!-- /.error-page -->
        </section>
    </div>
</div>


<?php $this->load->view('seccion/pie'); ?>