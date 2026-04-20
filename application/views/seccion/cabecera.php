 <?php $funcion = $this->router->fetch_method(); ?>
 <?php $control = $this->router->fetch_class(); ?>
 <?php $usuario = $this->session->userdata('usuario'); ?>
<!--  -->
 <style>
     .datos_principales{
  color: #ffffff;
  display: block;
  height: 16px;
  overflow: inherit;
  font-size: 10px;
}
a i{
    color: #83e7e7 !important;
}
ul li a{
    color: #c7eff7 !important;
}
 </style>

 <div class="wrap-fluid" id="paper-bg">

    <?php
    
    $id_unid=$this->session->userdata('usuario')->id_unidad ;
    $nom_unidad=$this->main->get('unidad',array('id_unidad'=>$id_unid));
    
    ?>

    <nav class="top-bar" data-topbar role="navigation" id="example-menu">
        <div class="top-bar-left large-4 columns">
            <div class="large-12 columns datos_principales">
                <span><?php echo lang('nombre.sistema');?></span>
            </div>
            <div class="large-8 columns datos_principales">
                <span><?php echo $this->session->userdata('usuario')->funcionario;?></span>
            </div>
            <div class="large-4 columns datos_principales">
                <span><?php echo "UNIDAD: ". $nom_unidad->descripcion; ?></span>
            </div>

        </div>
        <div class="top-bar-right large-8 columns">

            <ul class = "menu dropdown icon-top text-white vertical medium-horizontal" data-dropdown-menu>
            
       <!--  home -->
                 <li class="dropdown tool  <?php echo ($this->router->fetch_class()==='Welcome') ? 'active' : '' ; ?>">
                    <a href="<?php echo site_url() ?>">
                        <i class="fontello-home"></i><?php echo lang('inicio') ?>
                    </a>
                </li>
            <!-- fin  home  -->

           <!-- ITEM -->

               <?php  if(mostrar('ITEMS')): ?>


                     <li class="dropdown tool  <?php echo ($control==='items')? 'active' : '' ; ?>">
                    <a href="#">
                       <i class="fontello-note"></i><?php echo lang('item.i') ?>
                    </a>

                    <ul class="menu submenu is-dropdown-submenu first-sub vertical bg-white">
                        
                    <?php if(mostrar('ITEMS','INDEX')): ?>

                    <li> 
                        <?php $active = ($funcion==='index' AND $control==='items')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('item','<i class="fontello-th-list"></i>'.lang('item.i').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>

                 <?php if(mostrar('ITEMS','FNDR')): ?>

                    <li> 
                        <?php $active = ($funcion==='fndr' AND $control==='items')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('items/fndr','<i class="fontello-th-large-outline"></i>'.lang('analisis.fndr').$active, array('class'=> 'text-gray')); ?>
                    </li>
                 <?php endif; ?>


                 <?php if(mostrar('ITEMS','UPRE')): ?>

                    <li> 
                        <?php $active = ($funcion==='upre' AND $control==='items')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('items/upre','<i class="fontello-th-large-outline"></i>'.lang('analisis.upre').$active, array('class'=> 'text-gray')); ?>
                    </li>
                 <?php endif; ?>
                 <?php if(mostrar('ITEMS','FPS')): ?>

                    <li> 
                        <?php $active = ($funcion==='fps' AND $control==='items')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('items/fps','<i class="fontello-th-large-outline"></i>'.lang('analisis.fps').$active, array('class'=> 'text-gray')); ?>
                    </li>
                 <?php endif; ?>

                  <?php if(mostrar('ITEMS','OBRAS_PUBLICAS')): ?>

                    <li> 
                        <?php $active = ($funcion==='obras_publicas' AND $control==='items')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('items/obras_publicas','<i class="fontello-th-large-outline"></i>'.lang('analisis.obras_publicas').$active, array('class'=> 'text-gray')); ?>
                    </li>
                 <?php endif; ?>

                 <?php if(mostrar('ITEMS','PROMAN')): ?>

                    <li> 
                        <?php $active = ($funcion==='proman' AND $control==='items')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('items/proman','<i class="fontello-th-large-outline"></i>'.lang('analisis.proman').$active, array('class'=> 'text-gray')); ?>
                    </li>
                    <?php endif; ?>


                 </ul>
             <?php endif; ?>
            <!-- fin item-->



          

                <!-- modificar menu proyecto --> 


               <?php  if(mostrar('PROYECTO')): ?>
                 <li class="dropdown tool  <?php echo ($control==='proyecto') ? 'active' : '' ; ?>">
                    <a href="#">
                       <i class="fontello-puzzle"></i><?php echo lang('proyecto') ?>
                    </a>

                    <ul class="menu submenu is-dropdown-submenu first-sub vertical bg-white">
                        
                    <?php if(mostrar('PROYECTO','NUEVO_PROYECTO')): ?>

                    <li> 
                        <?php $active = ($funcion==='nuevo_proyecto' AND $control==='proyecto')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('nuevo-proyecto','<i class="fontello-th-large-outline"></i>'.lang('nuevo.proyecto').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>

                  <?php if(mostrar('PROYECTO', 'PROYECTO')): ?>

                    <li> 
                        <?php $active = ($funcion==='index' AND $control==='proyecto')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('proyecto','<i class="fontello-th-large-outline"></i>'.lang('proyecto').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>

            </ul>
             <?php endif; ?>
            <!-- fin insumo-->
                <!-- fin modificar rpeuyecto  -->  
            
            <!-- insumo -->

               <?php  if(mostrar('INSUMO')): ?>
                 <li class="dropdown tool  <?php echo ($control==='insumo') ? 'active' : '' ; ?>">
                    <a href="#">
                       <i class="fontello-puzzle"></i><?php echo lang('insumo') ?>
                    </a>

                    <ul class="menu submenu is-dropdown-submenu first-sub vertical bg-white">
                        
                    <?php if(mostrar('INSUMO','LISTA_INSUMO')): ?>

                    <li> 
                        <?php $active = ($funcion==='lista_insumo' AND $control==='insumo')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('listar-insumos','<i class="fontello-th-large-outline"></i>'.lang('lista.insumo').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>

                  <?php if(mostrar('INSUMO', 'INSUMO')): ?>

                    <li> 
                        <?php $active = ($funcion==='insumo' AND $control==='insumo')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('insumo','<i class="fontello-th-large-outline"></i>'.lang('insumo').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>

                <?php if(mostrar('INSUMO', 'SOLICITUD')): ?>

                    <li> 
                        <?php $active = ($funcion==='solicitud' AND $control==='insumo')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('solicitud-insumo','<i class="fontello-pin-outline"></i>'.lang('solicitud.insumo').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>

                 <?php if(mostrar('INSUMO', 'NUEVA_SOLICITUD')): ?>

                    <li> 
                        <?php $active = ($funcion==='nueva_solicitud' AND $control==='insumo')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('solicitud-nueva-insumo','<i class="fontello-puzzle"></i>'.lang('nuevo_sol.insumo').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>



                   <?php if(mostrar('INSUMO', 'GESTIONAR_SOLICITUD')): ?>

                    <li> 
                        <?php $active = ($funcion==='gestionar_solicitud' AND $control==='insumo')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('gestion-solicitud','<i class="fontello-check-outline"></i>'.lang('gestion.solicitud').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>


                  <?php if(mostrar('INSUMO', 'REVERTIR_SOLICITUD_IND')): ?>

                    <li> 
                        <?php $active = ($funcion==='revertir_solicitud_ind' AND $control==='insumo')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('revertir-solicitud_ind','<i class="fontello-check"></i>'.lang('revertir.solicitud').$active, array('class'=> 'text-gray')); ?>
                    </li>
                <?php endif; ?>


            </ul>
             <?php endif; ?>
            <!-- fin insumo-->

             <!-- Parametros -->
            <?php if(mostrar('PARAMETROS')): ?>
                <li class="dropdown tool  <?php echo ($control==='parametros') ? 'active' : '' ; ?>">
                    <a href="#">
                       <i class="fontello-params"></i><?php echo lang('parametros') ?>
                    </a>

                    <ul class="menu submenu is-dropdown-submenu first-sub vertical bg-white" style="width: 210px !important">
                        
                        <?php if(mostrar('PARAMETROS', 'TIPOINSUMO')): ?>
                        <li>
                            <?php $active = ($funcion==='tipoinsumo' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('tipo-insumo','<i class="fontello-puzzle-outline"></i>'.lang('insumo.tipo').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                         <?php if(mostrar('PARAMETROS', 'UNIDAD_MEDIDA')): ?>
                        <li>
                            <?php $active = ($funcion==='unidad_medida' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('unidad-de-medida','<i class="fontello-flow-parallel"></i>'.lang('insumo.medida').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                            <?php if(mostrar('PARAMETROS', 'GRUPOS')): ?>
                        <li>
                            <?php $active = ($funcion==='grupos' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/grupos','<i class="fontello-th"></i>'.lang('insumo.grupo').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>



                         <?php if(mostrar('PARAMETROS', 'SUBGRUPOS')): ?>
                        <li>
                            <?php $active = ($funcion==='subgrupos' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/subgrupos','<i class="ti-sharethis"></i>'.lang('insumo.subgrupo').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>



                            <?php if(mostrar('PARAMETROS', 'PORCENTAJE_CALCULO')): ?>
                        <li>
                            <?php $active = ($funcion==='porcentaje_calculo' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/porcentaje_calculo','<i class="fontello-calculator"></i>'.lang('insumo.porcentaje').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                         <?php if(mostrar('PARAMETROS', 'PORCENTAJE_CALCULO')): ?>
                        <li>
                            <?php $active = ($funcion==='porcentaje_calculo_upre' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/porcentaje_calculo_upre','<i class="fontello-calculator"></i>'.lang('porcentaje.upre').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>


                        <?php if(mostrar('PARAMETROS', 'PORCENTAJE_CALCULO')): ?>
                        <li>
                            <?php $active = ($funcion==='porcentaje_calculo_fps' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/porcentaje_calculo_fps','<i class="fontello-calculator"></i>'.lang('porcentaje.fps').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        <?php if(mostrar('PARAMETROS', 'PORCENTAJE_CALCULO')): ?>
                        <li>
                            <?php $active = ($funcion==='porcentaje_calculo_fndr' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/porcentaje_calculo_fndr','<i class="fontello-calculator"></i>'.lang('porcentaje.FNDR').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        <?php if(mostrar('PARAMETROS', 'PORCENTAJE_CALCULO')): ?>
                        <li>
                            <?php $active = ($funcion==='porcentaje_calculo_obras' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/porcentaje_calculo_obras','<i class="fontello-calculator"></i>'.lang('porcentaje.obras').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        <?php if(mostrar('PARAMETROS', 'PORCENTAJE_CALCULO')): ?>
                        <li>
                            <?php $active = ($funcion==='porcentaje_calculo_proman' AND $control==='parametros')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('parametros/porcentaje_calculo_proman','<i class="fontello-calculator"></i>'.lang('porcentaje.proman').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>


                     </ul>
             <?php endif; ?>
            <!-- fin Parametros-->
          

          
                 
                <?php if(mostrar('ADMINISTRADOR')): ?>
                <li class="dropdown tool  <?php echo ($control==='administrador') ? 'active' : '' ; ?>">
                    <a href="#">
                       <i class="fontello-users"></i><?php echo lang('administracion') ?>
                    </a>

                    <ul class="menu submenu is-dropdown-submenu first-sub vertical bg-white">
                   

                        <?php if(mostrar('ADMINISTRADOR', 'USUARIOS')): ?>
                        <li>
                            <?php $active = ($funcion==='usuarios' AND $control==='administrador')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/usuarios','<i class="fa fa-user fa-fw"></i>'.lang('usuarios').$active, array('class'=> 'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        <?php if(mostrar('ADMINISTRADOR', 'FUNCIONES')): ?>
                        <li>
                            <?php $active = ($funcion==='funciones' AND $control==='administrador')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/permisos-de-usuario','<i class="fa fa-cogs fa-fw"></i>'.lang('funciones').$active, array('class' => 'text-gray')); ?>
                        </li>
                        <?php endif; ?>



                      <!--   <?php if(mostrar('ADMINISTRADOR', 'UNIDAD')): ?>
                        <li>
                            <?php $active = ($funcion==='unidad' AND $control==='administrador')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/departamentos','<i class="fontello-commerical-building"></i>'.lang('unidad').$active,array('class'=>'text-gray')); ?>
                        </li>
                        <?php endif; ?>

 -->

                        <?php if(mostrar('ADMINISTRADOR', 'ROLES')): ?>
                        <li>
                            <?php $active = ($funcion==='roles' AND $control==='administrador') ? '<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/rol-de-usuario','<i class="fontello-police"></i>'.lang('roles').$active, array('class'=>'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        <?php if(mostrar('ADMINISTRADOR', 'GESTIONES')): ?>
                        <li>
                            <?php $active = ($funcion==='gestiones' AND $control==='administrador')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/gestiones','<i class="fontello-calendar"></i>'.lang('gestiones').$active, array('class'=>'text-gray')); ?>
                        </li>
                        <?php endif; ?>


                        <!-- autorizaciones -->

                        <?php if(mostrar('ADMINISTRADOR', 'AUTORIZACION')): ?>
                        <li>
                            <?php $active = ($funcion==='autorizacion' AND $control==='administrador') ? '<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/autorizacion','<i class="fontello-ok"></i>'.lang('autorizacion').$active, array('class'=>'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        <?php if(mostrar('ADMINISTRADOR', 'GESTIONES')): ?>
                        <li>
                            <?php $active = ($funcion==='gestiones' AND $control==='administrador')?'<span class="text palette-Red-800 fontello-record" style="float: right"></span>' : '' ;?>
                            <?php echo anchor('administracion/gestiones','<i class="fontello-calendar"></i>'.lang('gestiones').$active, array('class'=>'text-gray')); ?>
                        </li>
                        <?php endif; ?>

                        


                    </ul>
                </li>
            <?php endif; ?>


            <li class="dropdown tool  <?php echo ($this->router->fetch_class()==='perfil') ? 'active' : '' ; ?>">
                    <a href="#">
                        <i class="fontello-user"></i><?php echo lang('perfil.usuario') ?>
                    </a>

                    <ul class="menu submenu is-dropdown-submenu first-sub vertical bg-white">

                       <!--  <li>
                            <?php echo anchor('','<i class="fontello-user"></i>'.ellipsize(ucwords(strtolower($this->session->userdata('usuario')->funcionario)),19,0.5), array('class'=> 'text-gray')); ?>
                        </li> -->



                        <li>
                            <?php $active=($funcion=='cambiar' AND $control=='Perfil') ? '<span class="text palette-Grey-800 fontello-record" style="float: right"></span>':'' ;?>
                            <?php echo anchor('cambiar-contrasena','<i class="fontello-key"></i>'.lang('cambiar.contrasenia').$active, array('class'=> 'text-gray')); ?>
                        </li>

                        <li>
                            <?php $active=($funcion==='logout' AND $control=='Perfil') ? '<span class="text palette-Teal-A700 fontello-record" style="float: right"></span>':'' ;?>
                            <?php echo anchor('cerrar-sesion','<i class="fontello-lock"></i>'.lang('cerrar.sesion').$active, array('class'=> 'text-gray')); ?>
                        </li>
                    </ul>
                </li>

           </ul>

            <!-- Right Nav Section -->
        </div>
    </nav>
    <!-- end of Top Nav -->
                <!-- breadcrumbs -->
    <div class="row">
        <div class="large-12">
        <ul class="breadcrumbs">
            <?php echo $this->breadcrumbs->show(); ?>
        </ul>
    </div>
    </div>
