<?php echo doctype('html5'); ?>

<html class="no-js" lang="en">

<head>
    <?php echo meta('Content-type', 'text/html; charset=utf-8', 'equiv'); ?>
    <?php echo meta(array('name' => 'viewport', 'content' => 'width=device-width, initial-scale=1.0')); ?>

    <title>SIPREI</title>
    <link rel="icon" href="<?php echo base_url('public/media/favicon.ico')?>" type="image/ico">

    <!-- Custom styles for this template -->
    <?php echo link_tag('public/plugins/css/mystyle.css') ?>
    <?php echo link_tag('public/fondamix/css/foundation.css') ?>
    <?php echo link_tag('public/fondamix/css/mystyle.css') ?>


    <!-- Custom styles for this template -->
    <?php echo link_tag('public/fondamix/css/palette.css') ?>
    <?php echo link_tag('public/fondamix/sass/css/dashboard.css') ?>
    <?php echo link_tag('public/fondamix/css/style.css') ?>
        
    <!-- Fonts Css -->
    <?php echo link_tag('public/fondamix/css/dripicon.css') ?>
    <?php echo link_tag('public/fondamix/css/typicons.css') ?>
    <?php echo link_tag('public/fondamix/css/font-awesome.css') ?>
    <?php echo link_tag('public/fondamix/css/themify-icons.css') ?>
    <?php echo link_tag('public/fondamix/css/Montserrat-Hairline.css') ?>
    <?php echo link_tag('public/fondamix/sass/css/theme.css') ?>

    <?php echo link_tag('public/fondamix/css/login.css') ?>


    <!-- pace loader -->
    <script src="<?php echo  base_url('public/fondamix/js/pace/pace.js') ?>" ></script>
    <?php echo link_tag('public/fondamix/js/pace/themes/orange/pace-theme-flash.css') ?>
    <?php echo link_tag('public/fondamix/js/slicknav/slicknav.css') ?>
    <script src="<?php echo base_url('public/fondamix/js/vendor/modernizr.js')?>"></script>


    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>

<body>
    <!-- preloader -->
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>
    <!-- End of preloader -->
    <!-- right sidebar wrapper -->
    <div class="inner-wrap">
        <div class="wrap-fluid">
            <br />
            <br />
            <!-- Container Begin -->
            <div class="large-4 small-centered columns">
                <div class="center"> 
                    <img alt="" class="large-6" src="<?php echo base_url('public/media/logo-dark.png') ?>" />    
                </div>
                <div class="box bg-white">
                    <!-- Profile -->
                    <!-- End of Profile -->
                    <!-- /.box-header -->
                    <div class="box-body " style="display: block;">
                        <div class="row">
                            <div class="large-12 columns">
                                <div class="row">
                                    <div class="edumix-signup-panel">
                                        <form method="post" data-abide accept-charset="utf-8" action="<?php echo current_url() ?>">
                                            <div class="log-in-form">

                                                <div class="large-12 center margin-bottom-20" >
                                                    <img src="<?php echo base_url('public/media/logosiprei.png') ?>" class="large-8" alt="" >                                                 
                                                </div>

                                                <label><?php echo lang('usuario') ?>
                                                    <input type="text" name="login" readonly="readonly" value="<?php echo $this->session->userdata('usuario')->username; ?>" /> 
                                                     <input type="hidden" name="id_usuario" readonly="readonly"  id="id_usuario" value="<?php echo $this->session->userdata('usuario')->id_usuario; ?>" /> 
                                                </label>

                                                <label><?php echo lang('contrasenia.anterior') ?>
                                                    <input type="password" required name="passold" id="passold" onkeypress="hide();" />
                                                    <span class="form-error"><?php echo lang('required') ?></span>
                                                   <div id="msg-old" style="color:red; display:none"> la clave es incorrecta </div> 
                                                     <input type="hidden" required name="passold1" id="passold1" value="<?php echo $this->session->userdata('usuario')->clave; ?>"/>
                                                </label>

                                                 <label><?php echo lang('contrasenia.nueva') ?>
                                                    <input type="password" required name="passnew" id="passnew" />
                                                    <span class="form-error"><?php echo lang('required') ?></span>

                                                </label>

                                                 <label><?php echo lang('contrasenia.confirmar') ?>
                                                    <input type="password" required name="passconf" data-equalto="passnew"/>
                                                    <span class="form-error"><?php echo lang('no.coinciden') ?></span>
                                                </label>


                                                
                                                <p class="margin-bottom-20">
                                                    <button  type="submit" name="send_login" class="large-12 button palette-Green bg hvr-pulse-grow" id="cambiar">
                                                        <i class="fontello-key"></i>
                                                        <?php echo lang('cambiar.contrasenia') ?>
                                                    </button>
                                                </p>

                                                <p class="margin-bottom-20">
                                                   <a href="<?php echo site_url() ?>" class="large-12 button palette-Teal-200 bg tooltipster-swinging"  >
                                                    Cancelar
                                                   </a>
                                                </p>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end .timeline -->
                </div>
                <!-- box -->
            </div>
        </div>
        <!-- End of Container Begin -->
    </div>
    <!-- end paper bg -->
    <div id="gradient"></div>
    <!-- end of inner-wrap -->
    <!-- main javascript library -->
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/jquery.js')?>"></script>
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/preloader-script.js')?>"></script>

    <!-- foundation javascript -->
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/foundation.min.js')?>"></script>

    <!-- main edumix javascript -->
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/slimscroll/jquery.slimscroll.js')?>"></script>
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/slicknav/jquery.slicknav.js')?>"></script>
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/sliding-menu.js')?>"></script>
    <script type='text/javascript' src="<?php echo base_url('public/fondamix/js/scriptbreaker-multiple-accordion-1.js')?>"></script>
    <script type="text/javascript" src="<?php echo base_url('public/fondamix/js/circle-progress/jquery.circliful.js')?>"></script>
    <!-- additional javascript -->
    
    <script>
        $(document).foundation();
    </script>

    <script>
       //validar si se typeo la  clave anterior
       $( "#passold" ).keyup( function() {
             var old=$('#passold').val(); 

            $.getJSON("<?php echo site_url('servicio/getMD5');?>", { clave: old})
            .done(function(data) 
                { console.log(data);             

                     var oldmd5=data;  
                     var old1=$('#passold1').val(); 
                     if(oldmd5!=old1){
                        $('#msg-old').show();
                        return false;
                     }else{
                         $('#msg-old').hide();
                     }
                });
           });   

  function hide(){
     $('#msg-old').hide();
  }

    </script>
</body>

</html>