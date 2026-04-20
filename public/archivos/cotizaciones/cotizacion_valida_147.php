<?php $this->load->view('seccion/cabeza'); ?>
<?php $this->load->view('seccion/cabecera'); ?>


    <div class="row">
        <div class="large-12 columns">
            <?php $this->load->view('seccion/mensaje') ?>
        </div>
    </div>

    <div class="row">
        <div class="large-12 columns">
            <form method="post" accept-charset="utf-8" action="<?php echo site_url('alumbrado-publico') ?>">
                <div class="row">
                    <div class="large-12 columns effects button-group" id="effects">
                        <button  type="submit" name="antiguo" value="1"  class="large-1 button palette-Red-800 bg hvr-pulse-grow"><i class="fontello-calendar"></i><?php echo lang('anio.antiguo') ?></button>
                        <button  type="submit" name="anterior" value="1" class="large-1 button palette-Red-800 bg hvr-pulse-grow"><i class="fontello-calendar"></i><?php echo lang('anio.anterior') ?></button>
                        <button  type="submit" name="actual" value="1"  class="large-1 button palette-Red-800 bg hvr-pulse-grow"><i class="fontello-calendar"></i><?php echo lang('anio.actual') ?></button>
                        <a data-open="filtros" class="large-1 button palette-Red-800 bg hvr-pulse-grow"><i class="fa fa-filter"></i><?php echo lang('filtros') ?></a>
                        <a data-open="material" class="large-2 button palette-Red-800 bg hvr-pulse-grow"><i class="fontello-lightbulb"></i><?php echo lang('material.almacen') ?></a>
                        <a data-open="aprobar" class="large-2 button palette-Red-800 bg hvr-pulse-grow"><i class="fontello-plus"></i><?php echo lang('agregar.existencia') ?></a>
                        <a data-open="registrar" class="large-2 button palette-Red-800 bg hvr-pulse-grow"><i class="fontello-plus"></i><?php echo lang('registrar.reclamo') ?></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MAPA-->

    <div class="row">
        <div class="large-12 columns">
            <div class="box no-shadow ">
                <div class="box-header panel palette-Grey-800 bg">
                    <h3 class="box-title palette-White"><i class="fontello-map"></i>
                        <span><?php echo lang('mapa') ?></span>
                    </h3>
                </div>
                 <div class="box-body">
                    <div class="row">
                        <div class="large-12 columns">
                            <center>
                                <div id="map">
                                    <div id="popup" class="ol-popup">
                                        <a href="#" id="popup-closer" class="ol-popup-closer"></a>
                                        <div id="popup-content"></div>
                                    </div>
                                </div>
                                <div id="wrapper">
                                    <div id="location"></div>
                                    <div id="scale"></div>
                                </div>
                            </center>
                        </div>
                    </div>
                 </div>
             </div>
        </div>
    </div>

            <br>

    <div class="row">
        <div class="large-12 columns">
            <div class="box no-shadow ">
                <div class="box-header panel palette-Grey-800 bg">
                    <!-- tools box -->

                    <h3 class="box-title palette-White"><i class="ti-view-list"></i>
                        <span><?php echo lang('reclamos') ?></span>
                    </h3>
                </div>

                <!-- /.box-header -->
                <div class="box-body">

                <!-- Table -->
                    <div class="row">
                        <div class="large-12 columns">
                            <table class="stack dinamico">
                                <thead>
                                    <tr>
                                        <th width="3%"><?php echo lang('n') ?></th>
                                        <th width="8%"><?php echo lang('reclamante')?></th>
                                        <th width="10%"><?php echo lang('incidente')?></th>
                                        <th width="6%"><?php echo lang('codigo.corto') ?></th>
                                        <th width="7%"><?php echo lang('subalcaldia') ?></th>
                                        <th width="6%"><?php echo lang('distrito') ?></th>
                                        <th width="7%"><?php echo lang('otb') ?></th>
                                        <th width="7%"><?php echo lang('categoria')?></th>
                                        <th width="7%"><?php echo lang('tecnico.asignado')?></th>
                                        <th width="7%"><?php echo lang('aceptado.por')?></th>
                                        <th width="7%"><?php echo lang('ayudante')?></th>
                                        <th width="5%"><?php echo lang('fecha.asignacion')?></th>
                                        <th width="9%"><?php echo lang('informe.tecnico')?></th>
                                        <th width="5%"><?php echo lang('cantidad')?></th>
                                        <th width="8%"><?php echo lang('opciones') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $numero = 1; ?>

                                    <?php foreach ($reclamos as $reclamo): ?>
                                        <tr>
                                            <td><?php echo $numero ?></td>
                                            <td><?php echo $reclamo->reclamante ?></td>
                                            <td><?php echo $reclamo->incidente ?></td>
                                            <td><?php echo $reclamo->codigo_reclamo ?></td>
                                            <td><?php echo $reclamo->subalcaldia ?></td>
                                            <td><?php echo $reclamo->distrito ?></td>
                                            <td><?php echo $reclamo->otb ?></td>
                                            <td><?php echo $reclamo->nombre_categoria ?></td>
                                            <td><?php echo $reclamo->tecnico_encargado ?></td>
                                            <td><?php echo $reclamo->aceptado_por ?></td>
                                            <td><?php echo $reclamo->ayudante ?></td>
                                            <td><?php echo $reclamo->fecha_asignacion ?></td>
                                            <td><?php echo $reclamo->informe_tecnico ?></td>
                                            <td><?php echo $reclamo->cantidad_material ?></td>

                                            <td>
                                                <div class="small button-group editcategoria" content="<?php echo $reclamo->id_categoria ?>" >

                                                    <button data-open="info" class="button palette-Red-800 bg info tooltipster-swinging" title="<?php echo lang('informacion') ?>" content="<?php echo $reclamo->id_reclamo ?>">
                                                        <i class="fontello-clipboard" ></i>
                                                    </button>


                                                    <button data-open="asignar" class="button palette-Red-800 bg reclamo tooltipster-swinging" title="<?php echo lang('asignar') ?>" content="<?php echo $reclamo->id_reclamo ?>">
                                                    <i class="fontello-right" ></i>
                                                    </button>

                                                    <button data-open="descontar" class="button palette-Red-800 bg descontar tooltipster-swinging" title="<?php echo lang('descontar') ?>" content="<?php echo $reclamo->ci_tecnico_encargado ?>" id_reclamo="<?php echo $reclamo->id_reclamo ?>">
                                                    <i class="fontello-minus" ></i>
                                                    </button>

                                                    <a href="<?php echo site_url('centralreclamos/reporte_reclamo/'.$reclamo->id_reclamo) ?>" target="_blank" class="button palette-Red-800 bg tooltipster-swinging" title="<?php echo lang('imprimir') ?>">
                                                        <i class="fontello-print"></i>
                                                    </a>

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

    <div class="row">
        <div class="large-12 columns">
            <div class="box no-shadow ">
                <div class="box-header panel palette-Grey-800 bg">
                    <!-- tools box -->

                    <h3 class="box-title palette-White"><i class="ti-view-list"></i>
                        <span><?php echo lang('registro.ubicacion') ?></span>
                    </h3>
                </div>

                <!-- /.box-header -->
                <div class="box-body">

                <!-- Table -->
                    <div class="row">
                        <div class="large-12 columns">
                            <table class="stack dinamico">
                                <thead>
                                    <tr>
                                        <th width="20%"><?php echo lang('n') ?></th>
                                        <th width="40%"><?php echo lang('nombre.completo')?></th>
                                        <th width="40%"><?php echo lang('fecha.registro') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $numero = 1; ?>

                                    <?php foreach ($rastreo as $tecnico): ?>
                                        <tr>
                                            <td><?php echo $numero ?></td>
                                            <td><?php echo $tecnico->nombre_completo ?></td>
                                            <td><?php echo $tecnico->hora_registro ?></td>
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

    <!-- Modal Asignar Reclamo  -->

    <div class="reveal" id="asignar" data-reveal="">
        <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('alumbrado/asignar') ?>">
            <h3 class="center"><?php echo lang('asignar.reclamo') ?></h3>
            <div class="row">

                <div class="large-12 columns">
                    <label>
                        <?php echo lang('tecnico.asignado') ?>
                    </label>
                        <?php echo form_dropdown(array('name'=>'tecnico_encargado', 'class'=>'select2 large-12'), $dropdown_tecnico) ?>
                        <span class="form-error"><?php echo lang('required') ?></span>

                </div>

                <div class="large-12 columns">
                    <label>
                        <?php echo lang('ayudante') ?>
                        <input type="text" name="asignar[ayudante]"  />
                    </label>
                </div>

                <div class="large-12 columns">
                    <label>
                        <?php echo lang('fecha.asignacion') ?>
                        <input type="text" name="asignar[fecha_asignacion]" class="datepicker" />
                    </label>
                </div>

                <input type="hidden" name="id_reclamo" value="" id="asignar_id_reclamo";  />

                <div class="large-12 columns center">
                    <?php echo form_submit(array('name'=>'categorizado', 'class'=>'button palette-Red-800 bg'), lang('asignar')); ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Fin Asignar Reclamos -->

    <!-- Modal Descontar Material  -->

    <div class="reveal" id="descontar" data-reveal="">
        <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('alumbrado/descontar') ?>">
            <h3 class="center"><?php echo lang('descontar') ?></h3>
            <div class="row">

                <div class="large-12 columns">
                    <table>
                        <thead>
                            <tr>
                                <th><?php echo lang('material') ?></th>
                                <th width="20%"><?php echo lang('disponible')?></th>
                                <th width="20%"><?php echo lang('utilizado') ?></th>
                            </tr>
                        </thead>
                        <tbody id="tbody-material">

                        </tbody>
                    </table>
                </div>

                 <input type="hidden" name="descontar_id_reclamo" value="" id="descontar_id_reclamo";  />

                <div class="large-12 columns">

                    <label>
                        <?php echo lang('cantidad.material.utilizado') ?>
                        <input type="number" name="cantidad_material" ></input>
                    </label>    
                                    
                    <label>
                        <?php echo lang('informe.tecnico') ?>
                        <textarea name="informe_tecnico" rows="3"></textarea>
                    </label>

                </div>

                <div class="large-12 columns center">
                    <label>
                        <?php echo lang('reclamo.solucionado') ?>
                        <input type="checkbox" name="descontar_esta_solucionado" value="1">
                    </label>
                </div>

                <div class="large-12 columns center">
                    <button  type="submit" name="send_descontar" value="1"  class="button palette-Red-800 bg"><?php echo lang('enviar') ?></button>
                </div>
            </div>
        </form>
    </div>

    <!-- Fin Descontar Material -->

    <!-- Modal Info  -->

    <div class="reveal" id="info" data-reveal="">
        <h3 class="center"><?php echo lang('informacion.reclamo') ?></h3>

        <div class="row">
            <div class="large-6 columns">
                <label>
                    <?php echo lang('codigo') ?>
                     <input type="text" readonly="readonly" id="info_codigo">
                </label>
            </div>

            <div class="large-6 columns">
                <label>
                    <?php echo lang('reclamante') ?>
                     <input type="text" readonly="readonly" id="info_reclamante">
                </label>
            </div>
        </div>

        <div class="row">
            <div class="large-6 columns">
                <label>
                    <?php echo lang('telefonos') ?>
                     <input type="text" readonly="readonly" id="info_telefonos">
                </label>
            </div>

            <div class="large-6 columns">
                <label>
                    <?php echo lang('subalcaldia') ?>
                     <input type="text" readonly="readonly" id="info_subalcaldia">
                </label>
            </div>
        </div>

        <div class="row">
            <div class="large-6 columns">
                <label>
                    <?php echo lang('distrito') ?>
                     <input type="text" readonly="readonly" id="info_distrito">
                </label>
            </div>

            <div class="large-6 columns">
                <label>
                    <?php echo lang('otb') ?>
                     <input type="text" readonly="readonly" id="info_otb">
                </label>
            </div>
        </div>


        <div class="row">
             <div class="large-12 columns">
                <label>
                    <?php echo lang('incidente') ?>
                    <textarea id="info_incidente" rows="4" readonly="readonly"></textarea>
                </label>
            </div>
        </div>

        <div class="row">
            <div class="large-6 columns">
                <label>
                    <?php echo lang('oficina') ?>
                     <input type="text" readonly="readonly" id="info_oficina">
                </label>
            </div>

            <div class="large-6 columns">
                <label>
                    <?php echo lang('categoria') ?>
                     <input type="text" readonly="readonly" id="info_categoria">
                </label>
            </div>
        </div>

        <div class="row">
             <div class="large-6 columns">
                <label>
                    <?php echo lang('fecha.registro') ?>
                     <input type="text" readonly="readonly" id="info_registro">
                </label>
            </div>

            <div class="large-6 columns">
                <label>
                    <?php echo lang('fecha.comunicacion') ?>
                     <input type="text" readonly="readonly" id="info_comunicacion">
                </label>
            </div>
        </div>


        <div class="row">
            <div class="large-6 columns">
                <label>
                    <?php echo lang('tecnico.asignado') ?>
                     <input type="text" readonly="readonly" id="info_tecnico">
                </label>
            </div>

            <div class="large-6 columns">
                <label>
                    <?php echo lang('fecha.asignacion') ?>
                     <input type="text" readonly="readonly" id="info_asignacion">
                </label>
            </div>
        </div>

        <div class="row">
            <div class="large-6 columns">
                <label>
                    <?php echo lang('estado') ?>
                     <input type="text" readonly="readonly" id="info_estado">
                </label>
            </div>
            <div class="large-6 columns">
                <label>
                    <?php echo lang('prioridad') ?>
                     <input type="text" readonly="readonly" id="info_prioridad">
                </label>
            </div>
        </div>
    </div>
<!-- Fin Editar Categoria -->

<!-- Modal Consultar Material  -->

    <div class="reveal" id="material" data-reveal="">
        <h3 class="center"><?php echo lang('material.almacen') ?></h3>
        <div class="row">
            <div class="large-12 columns">
                <label>
                    <?php echo lang('nombre.material') ?>
                    <input type="text" name="material" id="consulta_material"  />
                </label>
            </div>
        </div>

        <div class="row">
            <div class="large-12 columns">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre de Material</th>
                            <th>Cantidad Disponible</th>
                        </tr>
                    </thead>
                    <tbody id="table-result">

                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- Fin Consultar Material -->

<!-- Modal Asignar Material a un Usuario  -->

    <div class="reveal" id="aprobar" data-reveal="">
        <h3 class="center"><?php echo lang('agregar.existencia') ?></h3>
        <div class="row">
            <div class="large-12 columns">
                <label>
                    <?php echo lang('nro.egreso') ?>
                    <div class="input-group">
                        <input class="input-group-field" type="number" id="nro_egreso" />
                        <div class="input-group-button">
                            <button class="button secondary" id="add_material" > <?php  echo lang('registrar') ?></button>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <div class="row">
            <div class="large-12 columns">
                <table>
                    <thead>
                        <tr>
                            <th><?php echo lang('encargado') ?></th>
                            <th><?php echo lang('fecha')?></th>
                            <th><?php echo lang('material') ?></th>
                            <th><?php echo lang('cantidad') ?></th>
                        </tr>
                    </thead>
                    <tbody id="tbody-result">

                    </tbody>
                </table>

                <p id="message-result"></p>
            </div>
        </div>
    </div>

<!-- Fin Asignar Material a un Usuario-->

<!-- Modal Registrar Reclamo  -->

    <div class="reveal" id="registrar" data-reveal="">
        <form method="post" data-abide accept-charset="utf-8" action="<?php echo site_url('alumbrado/registrar') ?>">
            <h3 class="center"><?php echo lang('registrar.reclamo') ?></h3>
            <div class="row">
                <div class="large-7 columns">
                     <label>
                        <?php echo lang('reclamante') ?>
                        <input type="text" name="registrar[reclamante]" required pattern="[a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" />
                        <span class="form-error"><?php echo lang('alpha.space') ?></span>
                    </label>
                </div>

                <div class="large-5 columns">
                     <label>
                        <?php echo lang('telefono') ?>
                        <input type="text" name="registrar[telefonos]" pattern="[0-9]+" />
                        <span class="form-error"><?php echo lang('numeric') ?></span>
                    </label>
                </div>
            </div>

            <div class="row">
                <div class="large-7 columns">
                     <label>
                        <?php echo lang('subalcaldia') ?>
                        <input type="text" name="registrar[subalcaldia]" required pattern="[a-zA-Z\s]+" id="registrar_subalcaldia"/>
                        <span class="form-error"><?php echo lang('alpha.space') ?></span>
                    </label>
                </div>

                <div class="large-5 columns">
                     <label>
                        <?php echo lang('distrito') ?>
                        <input type="text" name="registrar[distrito]" pattern="[0-9]+" id="registrar_distrito"/>
                        <span class="form-error"><?php echo lang('numeric') ?></span>
                    </label>
                </div>
            </div>
            <div class="row">
                <div class="large-7 columns">
                     <label>
                        <?php echo lang('otb') ?>
                        <input type="text" name="registrar[otb]" required pattern="[0-9a-zA-ZñÑáéíóúÁÉÍÓÚ\s\.]+" id="registrar_otb" />
                        <span class="form-error"><?php echo lang('alpha.space') ?></span>
                    </label>
                </div>

                <div class="large-5 columns">
                     <label>
                        <?php echo lang('zona') ?>
                        <input type="text" name="registrar[zona]" required pattern="[0-9a-zA-ZñÑáéíóúÁÉÍÓÚ\s]+" id="registrar_zona" />
                        <span class="form-error"><?php echo lang('alpha.space') ?></span>
                    </label>
                </div>
            </div>

            <div class="row">
                <div class="large-12 columns">
                    <label>
                        <?php echo lang('categoria') ?>
                        <?php echo form_dropdown(array('name'=>'id_categoria'), $dropdown_categoria) ?>
                        <span class="form-error"><?php echo lang('required') ?></span>
                    </label>
                </div>
            </div>

            <div class="row">
                <div class="large-12 columns">
                    <label>
                        <?php echo lang('incidente') ?>
                        <textarea name="registrar[incidente]" rows="3" id="registrar_incidente"></textarea>
                    </label>
                </div>
            </div>

            <input type="hidden" name="registrar_coord_e" value="" id="registrar_coord_e"  />
            <input type="hidden" name="registrar_coord_s" value="" id="registrar_coord_s"  />

            <div class="large-12 columns center">
                <?php echo form_submit(array('name'=>'categorizado', 'class'=>'button palette-Red-800 bg'), lang('registrar')); ?>
            </div>
        </form>
    </div>

    <!-- Fin Registrar Reclamos -->

    <!-- Modal Filtros Reclamo  -->

    <div class="reveal" id="filtros" data-reveal="">
        <form method="post" accept-charset="utf-8" action="<?php echo site_url('alumbrado-publico') ?>">
            <h3 class="center"><?php echo lang('filtrar') ?></h3>
            <div class="row">
                <div class="large-12 columns">
                     <label>
                        <?php echo lang('incidente') ?>
                        <input type="text" name="buscar" pattern="[0-9a-zA-ZñÑáéíóúÁÉÍÓÚ\s\.]+$" id="buscar" value="<?php echo set_value('buscar') ?>"/>
                        <span class="form-error"><?php echo lang('alpha.space') ?></span>
                    </label>
                </div>

                <div class="large-12 columns">
                    <label>
                        <?php echo lang('categoria') ?>
                        <?php echo form_dropdown(array('name'=>'categoria'), $dropdown_categoria, set_value('categoria')) ?>
                    </label>
                </div>

                <div class="large-12 columns">
                    <label>
                        <?php echo lang('tecnico.asignado') ?>
                        <?php echo form_dropdown(array('name'=>'tecnico'), $dropdown_tecnico, set_value('tecnico')) ?>
                    </label>
                </div>


                <div class="large-12 columns">
                    <label>
                        <?php echo lang('subalcaldia') ?>
                        <?php echo form_dropdown(array('name'=>'id_subalcaldia'), $dropdown_subalcaldias, set_value('subalcaldia'), ['id'=>'filtro-subalcaldias']) ?>
                    </label>
                </div>


                 <div class="large-12 columns">
                    <label>
                        <?php echo lang('distrito') ?>
                        <?php echo form_dropdown(array('name'=>'id_distrito'), $dropdown_distritos, set_value('distrito'), ['id'=>'filtro-distritos']) ?>
                    </label>
                </div>

                <div class="large-12 columns">
                    <label>
                        <?php echo lang('otb') ?>
                        <?php echo form_dropdown(array('name'=>'id_otb'), null, set_value('otb'), ['id'=>'filtro-otbs']) ?>
                    </label>
                </div>

                <input type="hidden" id="subalcaldia" name="subalcaldia">
                <input type="hidden" id="distrito" name="distrito">
                <input type="hidden" id="otb" name="otb">



                <div class="large-6 columns center">
                    <button  type="submit" name="mostrar" value="1" class="large-6 button palette-Red-800 bg"><i class="fontello-th-list"></i><?php echo lang('mostrar') ?></button>
                </div>

                <div class="large-6 columns center">
                    <button formtarget="_blank" type="submit" name="imprimir" value="1" class="large-6 button palette-Red-800 bg"><i class="fontello-print"></i><?php echo lang('imprimir') ?></button>
                </div>
            </div>
        </form>
    </div>

    <!-- Fin Filtros Reclamos -->

<script type="text/javascript" charset="utf-8" async defer>
    
    $(document).ready(function () {
        $.getJSON("http://192.168.105.182:8081/api/Comunas")
            
        .done(function(data){
        
            if (data.Success = true)
            {
                $('#filtro-subalcaldias').empty();

                $('#filtro-subalcaldias').append("<option value=''>Elija una Sub-Alcaldia</option>");
                $.each(data.ListaComunas, function(index,value) {
                    $('#filtro-subalcaldias').append("<option value='"+value.idSubAlcaldia+"'>"+value.subAlcaldia+"</option>");
                });
            }
        });
    });

    $('#filtro-subalcaldias').change(function () { 
        
        $("#subalcaldia").val($( "#filtro-subalcaldias option:selected" ).text());

        var id_subalcaldia = $("#filtro-subalcaldias").val();


        $.getJSON("http://192.168.105.182:8081/api/ComunaDistritos/"+id_subalcaldia)
        
        .done(function(data){
        
        if (data.Success = true)
        {
            var distritos = [];
            $('#filtro-distritos').empty();
            $('#filtro-otbs').empty();


            $('#filtro-distritos').append("<option value=''>Elija un Distrito</option>");
            $.each(data.ListaDistritos, function(index,value) {

                if($.inArray( value.distrito, distritos) == -1 )
                {
                    distritos.push(value.distrito);
                    $('#filtro-distritos').append("<option value='"+value.idDistrito+"'>"+value.distrito+"</option>");
                }
            });
        }
        
    });

});


$('#filtro-distritos').change(function () { 
        
        $("#subalcaldia").val($( "#filtro-subalcaldias option:selected" ).text());
        $("#distrito").val(parseInt($( "#filtro-distritos" ).val(), 10));
        var id_distrito = $("#filtro-distritos").val();

        $.getJSON("http://192.168.105.182:8081/api/Otb/"+id_distrito)

        .done(function(data){
        
        if (data.Success = true)
        {
            $('#filtro-otbs').empty();
            $('#filtro-otbs').append("<option value=''>Elija una OTB</option>");

            $.each(data.ListaOtb, function(index,value) {

                $('#filtro-otbs').append("<option value='"+value.OTB+"'>"+value.OTB+"</option>");                
            });
        }
    });
});

$('#filtro-otbs').change(function () { 
        
        $("#subalcaldia").val($( "#filtro-subalcaldias option:selected" ).text());
        $("#distrito").val(parseInt($( "#filtro-distritos" ).val(), 10));
        $("#otb").val($( "#filtro-otbs" ).val());
});
    
    $('.prueba').click(function() {
         $('#registrar').foundation('open');
    });

</script>

<script type="text/javascript" charset="utf-8">
    $('.reclamo').click(function() {

        var id_reclamo = $(this).attr('content');

        $("#asignar_id_reclamo").val(id_reclamo);

    });

    $('.descontar').click(function() {

        var id_reclamo = $(this).attr('content');


    });

    $('.info').click(function() {

        var id_reclamo = $(this).attr('content');

        $.getJSON('<?php echo site_url('servicio/getReclamo');?>', { id_reclamo: id_reclamo })

        .done(function(data) {
            var es = moment().locale('es');
            moment.locale('es');
            //var localLocale = moment();

            $("#info_codigo").val(data.codigo_reclamo);
            $("#info_reclamante").val(data.reclamante);
            $("#info_telefonos").val(data.telefonos);
            $("#info_subalcaldia").val(data.subalcaldia);
            $("#info_distrito").val(data.distrito);
            $("#info_otb").val(data.otb);
            $("#info_incidente").val(data.incidente);
            $("#info_id_reclamo").val(data.id_reclamo);
            $("#info_oficina").val(data.nombre_oficina);
            $("#info_categoria").val(data.nombre_categoria);
            $("#info_tecnico").val(data.tecnico_encargado);
            $("#info_registro").val(moment(data.fecha_registro, 'YYYY-MM-DD HH:mm:ss').format('LLL'));

            if(data.fecha_comunicacion != null)
                $("#info_comunicacion").val(moment(data.fecha_comunicacion, 'YYYY-MM-DD HH:mm:ss').format('LLL'));
            else
                $("#info_comunicacion").val(data.fecha_comunicacion);

            if(data.fecha_asignacion != null)
                $("#info_asignacion").val(moment(data.fecha_asignacion, 'YYYY-MM-DD HH:mm:ss').format('LLL'));
            else
                $("#info_asignacion").val(data.fecha_asignacion);

            $("#info_estado").val(data.estado);
            $("#info_prioridad").val(data.prioridad);

        });
    });

    $('#consulta_material').keyup(function() {

        var item = $(this).val();

        $.getJSON('<?php echo site_url('servicio/getMaterialesAlmacen');?>', { item: item })

        .done(function(data){

            $('#table-result').empty();

            console.log(data.result);

            $.each(data.result, function(index,value) {
                $('#table-result').append("<tr><td>"+value.item+"</td>"+"<td>"+value.cant2+"</td></tr>");
            });

        $( "#table-result" ).append("</table>");
        })

        .fail(function( jqxhr, textStatus, error ) {
                $('#table-result').empty();
        });

    });

    $('#add_material').click(function() {

        var nrosalida = $('#nro_egreso').val();

        $.getJSON('<?php echo site_url('servicio/getNroEgreso');?>', { nrosalida: nrosalida })


        .done(function(data){

            $('#tbody-result').empty();

            $.each(data.result, function(index,value) {
                $('#tbody-result').append("<tr><td>"+value.encargado+"</td>"+"<td>"+value.fecha+"</td><td>"+value.item+"</td><td>"+value.cant2+"</td></tr>");
            });

            $('#message-result').empty();
            $('#message-result').append(data.message);
        })

        .fail(function( jqxhr, textStatus, error ) {
                $('#tbody-result').empty();
        });

    });

    $('.descontar').click(function(){

        var ci = $(this).attr('content');
        var id_reclamo = $(this).attr('id_reclamo');

        $('#descontar_id_reclamo').val(id_reclamo);

        $.getJSON('<?php echo site_url('servicio/getMateriales');?>', { ci: ci, id_reclamo: id_reclamo })

        .done(function(data) {
            $('#tbody-material').empty();

            $.each(data.materiales, function(index,value) {
                $('#tbody-material').append('<tr><td>'+value.item+'</td><td>'+value.actual+'</td><td><input type="number" max="'+value.actual+'" min="0" step="1" name="des['+value.id_material+']" /></td></tr>');
            });
        })
    });

</script>

<?php $this->load->view('seccion/pie'); ?>
