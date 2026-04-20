
var format = 'image/png';
var bounds = [788396.9511477941, 8059108.1417208575, 811711.388216491, 8090058.166346149];
// Definir los id de los divs
var id_map = 'map';
var id_popup = 'popup';
var id_popup_closer = 'popup-closer';
var id_popup_content = 'popup-content';
var id_wrapper = 'wrapper';
var id_location = 'location';
var id_scale = 'scale';
// Fin de definicion de los divs

//variables que no se tocan
var mousePositionControl;
var capa_base;
var projection;
var map;
var contextmenu_items = [];
var contextmenu;
var vectorSource = new ol.source.Vector({// Creación del vector source generico
});
var concat_imagenes;

function ActualizarRegistroLetrero(id_letrero, nombre_comuna, posicion_x, posicion_y)
{

    //alert(nombre_comuna);
    $.ajax(
            {
                url: '/ws/actualizar_data_letrero.php',
                data: {id: id_letrero, comuna: nombre_comuna, posicion_x: posicion_x, posicion_y: posicion_y},
                type: 'GET',
                async: false,
                dataType: 'text',
                success: function (output_string)
                {
                    //alert(output_string);
                    // Es un WS que no devuelve nada, solo actualiza los datos del letrero  :-)
                }
            });
}

function getCookie(name)
{
    var value = "; " + document.cookie;
    var parts = value.split("; " + name + "=");
    if (parts.length == 2)
        return parts.pop().split(";").shift();
}

function ArreglaConsulta(consulta)
{
    consulta = consulta.replace("SELECT * ",
            "SELECT i.cod_inmueble cod_inmueble, ti.nombre tipo_inmueble, ti.nombre_fisico nombre_fisico,i.num_sec_usu_ofi num_sec_usu_ofi, i.codigo_catastral codigo_catastral, i.zona zona, i.distrito distrito, i.subdistrito subdistrito, i.manzano manzano, i.via via, i.x x, i.y y, i.observaciones observaciones, i.fecha_hora_creacion fecha_hora_creacion, f.nombre nombre_forma, i.agua_potable agua_potable, i.alcantarillado alcantarillado,     i.energia_electrica energia_electrica, i.cerramiento_vertical cerramiento_vertical, i.cerramiento_horizontal cerramiento_horizontal,      i.superficie superficie, i.topografia topografia, i.colindante_norte, colindante_norte, i.colindante_sud colindante_sud, i.colindante_este,    i.colindante_oeste colindante_oeste, i.urb_frac urb_frac, i.otorgado_por otorgado_por, i.por por, i.testimonio testimonio, i.fecha_testimonio fecha_testimonio,   i.fojas fojas, i.partida partida, i.matricula matricula, i.rm rm, i.rbm rbm, i.rta rta, i.om om ");
    consulta = consulta.replace("FROM \"inmueble\"",
            "FROM inmueble i \n\
        LEFT JOIN formas f ON f.cod_forma=i.cod_forma \n\
        LEFT JOIN tipos_inmueble ti ON i.cod_ti=ti.cod_ti");
    consulta = consulta.replace("\"cod_ti\"", "i.cod_ti");
    consulta = consulta.replace("\"estado\"", "i.estado");
    return consulta;

}



function GraficaMarcadores()
{
    var consulta = getCookie('consulta');
    consulta = decodeURIComponent(consulta).replace(/\+/g, ' ');
    consulta = ArreglaConsulta(consulta);
    //alert(consulta);    
    $.ajax({
        url: 'get_inmuebles.php',
        data: {consulta_busqueda: consulta},
        type: 'GET',
        dataType: 'text',
        success: function (output_string)
        {
            //if(output_string!='[]')  // tenemos elementos
            {
                $.each(JSON.parse(output_string), function (idx, obj1) // iteramos por todos los registros que devuelve la consulta
                {
                    posicion_x = obj1.x;
                    posicion_y = obj1.y;

                    coordenada = [posicion_x, posicion_y];

                    cod_inmueble = obj1.cod_inmueble;

                    //alert(cod_inmueble);

                    tipo_inmueble = obj1.tipo_inmueble;
                    num_sec_usu_ofi = obj1.num_sec_usu_ofi;
                    codigo_catastral = obj1.codigo_catastral;
                    zona = obj1.zona;
                    distrito = obj1.distrito;
                    subdistrito = obj1.subdistrito;
                    manzano = obj1.manzano;
                    via = obj1.via;
                    observaciones = obj1.observaciones;
                    fecha_hora_creacion = obj1.fecha_hora_creacion;

                    nombre_forma = obj1.nombre_forma;

                    if (obj1.agua_potable == 1)
                        agua_potable = 'Si';
                    else
                        agua_potable = 'No';

                    if (obj1.alcantarillado == 1)
                        alcantarillado = 'Si';
                    else
                        alcantarillado = 'No';

                    if (obj1.energia_electrica == 1)
                        energia_electrica = 'Si';
                    else
                        energia_electrica = 'No';

                    cerramiento_vertical = obj1.cerramiento_vertical;
                    cerramiento_horizontal = obj1.cerramiento_horizontal;
                    superficie = obj1.superficie;
                    topografia = obj1.topografia;
                    colindante_norte = obj1.colindante_norte;
                    colindante_sud = obj1.colindante_sud;
                    colindante_este = obj1.colindante_este;
                    colindante_oeste = obj1.colindante_oeste;
                    urb_frac = obj1.urb_frac;
                    otorgado_por = obj1.otorgado_por;
                    por = obj1.por;
                    testimonio = obj1.testimonio;
                    fecha_testimonio = obj1.fecha_testimonio;
                    fojas = obj1.fojas;
                    partida = obj1.partida;
                    matricula = obj1.matricula;
                    rm = obj1.rm;
                    rbm = obj1.rbm;
                    rta = obj1.rta;
                    om = obj1.om;
                    nombre_fisico = obj1.nombre_fisico;
                    inmueble_nombre = obj1.inmueble_nombre;
                    // ****************
                    estilo = '<style>\n\
                        table {  width:100%; } \n\
                        table, th, td { border: 1px solid black; border-collapse: collapse;} \n\
                        th, td { padding-left: 2px; text-align: left; vertical-align: text-top;}\n\
                        table#t01 tr:nth-child(even) { background-color: #eee; } \n\
                        table#t01 tr:nth-child(odd) {  background-color:#fff; }  \n\
                        table#t01 th { background-color: black;  color: white; } </style>';

                    //tabla= "<table id='t01'>   <tr> <th>Firstname</th>  <th>Lastname</th> <th>Age</th> </tr> <tr>  <td>Jill</td> <td>Smith</td> <td>50</td> </tr> <tr> <td>Eve</td> <td>Jackson</td> <td>94</td> </tr> <tr> <td>John</td> <td>Doe</td> <td>80</td> </tr> </table> ";
                    tabla =
                            inmueble_nombre + " <br>\n\
                          <table id='t01'>  \n\
                            <tr> \n\
                                <td>" + "<b>Tipo: </b>" + tipo_inmueble + "</td> " +
                            "<td>" + '<b>Vía: </b>' + via + "</td> " +
                            "<td>" + '<b>C. norte: </b>' + colindante_norte + "</td> " +
                            "<td>" + '<b>Topografía: </b>' + topografia + "</td> " +
                            "<td>" + '<b>Rm: </b>' + rm + "</td> " +
                            "<td>" + '<b>Matrícula: </b>' + matricula + "</td>" +
                            "<td>" + '<b>Rbm: </b>' + rbm + "</td> " +
                            "<td>" + '<b>FH. creación: </b>' + fecha_hora_creacion + "</td>" +
                            "<td>" + '<b>Manzano: </b>' + manzano + "</td> " +
                            "</tr> " +
                            "<tr> <td>" + "<b>Cód. catastral: </b>" + codigo_catastral + "</td> " +
                            "<td>" + '<b>Forma: </b>' + nombre_forma + "</td> " +
                            "<td>" + '<b>C. sud: </b>' + colindante_sud + "</td> " +
                            "<td>" + '<b>Urb. Frac.: </b>' + urb_frac + "</td> " +
                            "<td>" + '<b>Ener. Eléct.: </b>' + energia_electrica + "</td> " +
                            "<td>" + '<b>C. este: </b>' + colindante_este + "</td> " +
                            "<td>" + '<b>Otorgado por: </b>' + otorgado_por + "</td> " +
                            "<td>" + '<b>Zona: </b>' + zona + "</td>" +
                            "<td>" + '<b>Subdistrito: </b>' + subdistrito + "</td>" +
                            "</tr> " +
                            "<tr> <td>" + '<b>Zona: </b>' + zona + "</td> " +
                            "<td>" + '<b>Rta: </b>' + rta + "</td> " +
                            "<td>" + '<b>Observaciones: </b>' + observaciones + "</td>" +
                            "<td>" + '<b>Agua potable: </b>' + agua_potable + "</td> " +
                            "<td>" + '<b>C. oeste: </b>' + colindante_oeste + "</td> " +
                            "<td>" + '<b>Por: </b>' + por + "</td> " +
                            "<td>" + '<b>Fojas: </b>' + fojas + "</td> " +
                            "<td>" + '<b>Alcantarillado: </b>' + alcantarillado + "</td> " +
                            "<td>" + '<b>F. testimonio: </b>' + fecha_testimonio + "</td> " +
                            "</tr>" +
                            "<tr> <td>" + '<b>Distrito: </b>' + distrito + "</td> " +
                            "<td>" + '<b>Cerr. Ver.: </b>' + cerramiento_vertical + "</td> " +
                            "<td>" + '<b>Testimonio: </b>' + testimonio + "</td> " +
                            "<td>" + '<b>Partida: </b>' + partida + "</td> " +
                            "<td>" + '<b>Superficie: </b>' + superficie + "</td> " +
                            "<td>" + '<b>Cerr. Hor.: </b>' + cerramiento_horizontal + "</td> " +
                            "<td>" + '<b>Manzano: </b>' + manzano + "</td> " +
                            "<td>" + '<b>Subdistrito: </b>' + subdistrito + "</td> " +
                            "<td>" + '<b>Om: </b>' + om + "</td> " +
                            "</tr> " +
                            "</table>" +
                            "</div>"
                            //"<img src=\"imagenes/gisae_small.png\" onload=\" this.parentNode.removeChild(this); var j = jQuery.noConflict();  $(\'.bxslider\').bxSlider({mode: \'fade\', captions: true}); \" />"+
                            //"<div><br><ul class=\"bxslider\"> ";                // el cierre del div se hace despues de la concatenacion del ajax

                            ;
                    var html_contenido = estilo + tabla;

                    //alert(html_contenido);
                    //********************************************
                    var iconFeature = new ol.Feature({
                        geometry: new ol.geom.Point(coordenada),
                    });

                    icono = "iconos/24_" + nombre_fisico;

                    var iconStyle = [new ol.style.Style({
                            image: new ol.style.Icon(({

                                anchor: [0.5, 1],

                                anchorXUnits: 'fraction',
                                anchorYUnits: 'fraction',
                                rotateWithView: false,
                                //scale: 0.75,
                                scale: 1,
                                src: icono,
                            }))
                        }),
                        new ol.style.Style({
                            text: new ol.style.Text({
                                text: codigo_catastral,
                                offsetY: -42,
                                stroke: new ol.style.Stroke({color: '#000000', width: '4'}),
                                fill: new ol.style.Fill({color: '#ffffff'})
                            })
                        }),
                    ];
                    iconFeature.setStyle(iconStyle);
                    iconFeature.set('html_contenido', html_contenido);// debemos tener definido el html_contenido previamente
                    iconFeature.set('cod_inmueble', cod_inmueble);
                    iconFeature.set('codigo_catastral', codigo_catastral);
                    vectorSource.addFeature(iconFeature);

                });

            }

        }
    });
    // map.getView().fit(extent, map.getSize()); //ajustamos el zoom del mapa para mostrar todos los elementos existentes

    vectorLayer = new ol.layer.Vector({
        source: vectorSource,
    });
    vectorSource.clear();

    // extent = vectorLayer.getSource().getExtent();

    map.getLayers().forEach(function (layer, i)
    {
        if (layer.get('name') !== 'base_catastro' && layer.get('name') !== 'capa_limites' &&
                layer.get('name') !== 'capa_vias' && layer.get('name') !== 'capa_manzanas' &&
                layer.get('name') !== 'capa_predios' && layer.get('name') !== 'capa_otbs'
                )
            map.removeLayer(layer);
    });
    map.addLayer(vectorLayer);

    setTimeout(function () {
        extent = vectorLayer.getSource().getExtent();
        map.getView().fit(extent, map.getSize());

    }, 50); //delay is in milliseconds


}



function HallarDatosOtbs(view, viewResolution, source, coordenadas)
{
    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});
//    alert(url);

    // var nombre_comuna;

    $.ajax(
            {
                url: url,
                type: 'GET',
                dataType: 'text',
                async: false,
                success: function (output_string)
                {
                    nombre_otb = HallarValorEtiqueta('OTB', output_string);
                    nombre_otb = String(nombre_otb);
                }
            });
    return {"nombre": nombre_otb};
}

function HallarDatosCapaLimites(view, viewResolution, source, coordenadas)
{
    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});
    //alert(url);
    var nombre_comuna;

    $.ajax(
            {
                url: url,
                type: 'GET',
                dataType: 'text',
                async: false,
                success: function (output_string)
                {
                    nombre_comuna = HallarValorEtiqueta('Comuna', output_string);
                    nombre_comuna = String(nombre_comuna);
                    nombre_comuna = nombre_comuna.replace('Comuna ', '');

                    nombre_distrito = HallarValorEtiqueta('distrito', output_string);
                    nombre_distrito = String(nombre_distrito);
                    nombre_distrito = nombre_distrito.replace('distrito:=', '');

                    nombre_subdistrito = HallarValorEtiquetaSubDistrito(output_string);
                    nombre_subdistrito = String(nombre_subdistrito);
                    nombre_subdistrito = nombre_subdistrito.replace('SubDistrito:', '');

                    nombre_zona = HallarValorEtiquetaZona(output_string);
                    nombre_zona = String(nombre_zona);
                    nombre_zona = nombre_zona.replace('Zona:', '');
                }
            });
    return {
        "nombre_comuna": nombre_comuna,
        "nombre_distrito": nombre_distrito,
        "nombre_subdistrito": nombre_subdistrito,
        "nombre_zona": nombre_zona
    };
}

function HallarDatosCapaPredios(view, viewResolution, source, coordenadas)
{
    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});
    var nombre_comuna;
    //alert(url);
    $.ajax(
            {
                url: url,
                type: 'GET',
                dataType: 'text',
                async: false,
                success: function (output_string)
                {
                    //alert(output_string);
                    manzana = HallarValorEtiqueta('Nro.Manzana=', output_string);
                    manzana = String(manzana);
                    manzana = manzana.replace('Nro.Manzana=', '');

                    predio = HallarValorEtiqueta('Nro.Predio=', output_string);
                    predio = String(predio);
                    predio = predio.replace('Nro.Predio=', '');

                    codigo_catastral = HallarValorEtiqueta('CódigoCatastral=', output_string);
                    codigo_catastral = String(codigo_catastral);
                    codigo_catastral = codigo_catastral.replace('CódigoCatastral=', '');

                    //alert(codigo_catastral);
                }
            });
    return {
        "manzana": manzana,
        "predio": predio,
        "codigo_catastral": codigo_catastral,
    };
}

function HallarDatosCapaVias(view, viewResolution, source, coordenadas)
{
    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});
    var nombre_comuna;
//alert(url);
    $.ajax(
            {
                url: url,
                type: 'GET',
                dataType: 'text',
                async: false,
                success: function (output_string)
                {

                    tipo = HallarValorEtiqueta('Tipo', output_string);
                    tipo = String(tipo);
                    tipo = tipo.trim();

                    nombre = HallarValorEtiqueta('Nombre', output_string);
                    nombre = String(nombre);
                    nombre = nombre.trim();

                }
            });
    return {
        "tipo": tipo,
        "nombre": nombre,
    };
}

function HallarValorEtiquetaSubDistrito(fuente)
{
    posicion_etiqueta = fuente.indexOf('SubDistrito:');
    if (posicion_etiqueta != -1)
    {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posicion_zona = cadena_sobrante.indexOf('Zona:');
        cadena_buscada = cadena_sobrante.substring(0, posicion_zona - 1);
        //alert(cadena_buscada);
        return cadena_buscada;
    } else
        return 'No definido';

}

function HallarValorEtiquetaZona(fuente)
{
    posicion_etiqueta = fuente.indexOf('Zona:');

    if (posicion_etiqueta != -1)
    {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posición_segunda_comilla = nth_occurrence(cadena_sobrante, '"', 1);

        cadena_buscada = cadena_sobrante.substring(0, posición_segunda_comilla);
        return cadena_buscada;
    } else
        return 'No definido';

}
function HallarValorEtiqueta(etiqueta, fuente)
{
    posicion_etiqueta = fuente.indexOf(etiqueta);

    if (posicion_etiqueta != -1)
    {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posición_segunda_comilla = nth_occurrence(cadena_sobrante, '"', 2);
        cadena_buscada = cadena_sobrante.substring(0, posición_segunda_comilla + 1);
        return obtenerTextoEnComillas(cadena_buscada);
    } else
        return 'No definido';

}

function EncontrarDatosDistrito(output_string)
{
    indice_cadena_subdistrito = output_string.indexOf('SubDistrito');
    cadena_sobrante = output_string.substring(indice_cadena_subdistrito);
    posicion_cierre = cadena_sobrante.indexOf('</FIELDS>');
    cad_busq = cadena_sobrante.substring(0, posicion_cierre - 2);
    arreglo_cadenas = cad_busq.split(" ");
    numero_subdistrito = arreglo_cadenas[1];

    cantidad = arreglo_cadenas.length;

    var i = 3;
    nombre_subdistrito = "";
    while (i <= (cantidad - 1))
    {
        nombre_subdistrito = nombre_subdistrito + " " + arreglo_cadenas[i];
        i = i + 1;
    }
    //return nombre_subdistrito;
}




function nth_occurrence(string, char, nth)
{
    var first_index = string.indexOf(char);
    var length_up_to_first_index = first_index + 1;
    if (nth == 1)
    {
        return first_index;
    } else
    {
        var string_after_first_occurrence = string.slice(length_up_to_first_index);
        var next_occurrence = nth_occurrence(string_after_first_occurrence, char, nth - 1);

        if (next_occurrence === -1) {
            return -1;
        } else {
            return length_up_to_first_index + next_occurrence;
        }
    }
}

function obtenerTextoEnComillas(texto)
{
    const regex = /(["'])(.*?)\1/g;
    var grupo, resultado = [];

    while ((grupo = regex.exec(texto)) !== null)
    {
        //el grupo 1 contiene las comillas utilizadas
        //el grupo 2 es el texto dentro de éstas
        resultado.push(grupo[2]);
    }
    return resultado;
}
function CrearMapa() {
    mousePositionControl = new ol.control.MousePosition({
        className: 'custom-mouse-position',
        target: document.getElementById(id_location),
        coordinateFormat: ol.coordinate.createStringXY(5), projection: 'EPSG:32719',
        undefinedHTML: '&nbsp;'
    });

    capa_base = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/usoSueloSistemas/MapServer/WMSServer',
            params: {
                'FORMAT': format,
                'VERSION': '1.1.1',
                'LAYERS': '0,1,2',
                //'LAYERS': '7',
                'STYLES': '',
            },
        })
    });
    capa_base.set('name', 'base_catastro');
    capa_base.set('visible', true);


    capa_limites = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/limites/MapServer/WMSServer',
            params: {
                'FORMAT': format,
                'VERSION': '1.1.1',
                'LAYERS': '0,1,2,3,4',
                //'LAYERS': '7',
                'STYLES': '',
            },
        })
    });
    capa_limites.set('name', 'capa_limites');
    capa_limites.set('visible', true);


    capa_otbs = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/OTBS/MapServer/WMSServer',
            params: {
                'FORMAT': format,
                'VERSION': '1.1.1',
                'LAYERS': '0',
                'STYLES': '',
            },
        })
    });
    capa_otbs.set('name', 'capa_otbs');
    capa_otbs.set('visible', true);

    capa_vias = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/viasCache/MapServer/WMSServer',
            params: {
                'FORMAT': format,
                'VERSION': '1.1.1',
                'LAYERS': '0',
                //'LAYERS': '7',
                'STYLES': '',
            },
        })
    });
    capa_vias.set('name', 'capa_vias');
    capa_vias.set('visible', true);


    capa_manzanas = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            url: 'http://192.168.105.219:6080/arcgis/services/catastro/manzanasCache/MapServer/WMSServer',
            params: {
                'FORMAT': format,
                'VERSION': '1.1.1',
                'LAYERS': '0',
                'STYLES': '',
            },
        })
    });
    capa_manzanas.set('name', 'capa_manzanas');
    capa_manzanas.set('visible', true);


    capa_predios = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: 'http://192.168.105.219:6080/arcgis/services/catastro/prediosCache/MapServer/WMSServer',
              url: 'http://192.168.105.219:6080/arcgis/services/catastro/prediosDbSistemas/MapServer/WMSServer',

            params: {
                'FORMAT': format,
                'VERSION': '1.1.1',
                'LAYERS': '0',
                'STYLES': '',
            },
        })
    });
    capa_predios.set('name', 'capa_predios');
    capa_predios.set('visible', true);
    projection = new ol.proj.Projection({
        code: 'EPSG:32719',
        units: 'm',
        axisOrientation: 'neu'
    });

    //alert(this.map);
    map = new ol.Map({
        controls: ol.control.defaults({
            attribution: false
        }).extend([mousePositionControl]),
        target: id_map, // el id del mapa
        layers: [
            capa_base, capa_otbs, capa_manzanas, capa_predios, capa_limites, capa_vias

        ],
        view: new ol.View({
            projection: projection,
            resolutions: [156543.03390625, 78271.516953125, 39135.7584765625, 19567.87923828125, 9783.939619140625, 4891.9698095703125, 2445.9849047851562, 1222.9924523925781, 611.4962261962891, 305.74811309814453, 152.87405654907226, 76.43702827453613, 38.218514137268066, 19.109257068634033, 9.554628534317017, 4.777314267158508, 2.388657133579254, 1.194328566789627, 0.5971642833948135, 0.29858214169740677, 0.14929107084870338, 0.07464553542435169, 0.037322767712175846, 0.018661383856087923, 0.009330691928043961, 0.004665345964021981, 0.0023326729820109904, 0.0011663364910054952, 5.831682455027476E-4, 2.915841227513738E-4, 1.457920613756869E-4]
        })
    });

    map.getView().fit(bounds, map.getSize());
    map.getView().setResolution(map.getView().getResolution() / 2);


    map.getView().on('change:resolution', function (evt)
    {

        var resolution = evt.target.get('resolution');
        var units = map.getView().getProjection().getUnits();
        var dpi = 25.4 / 0.28;
        //alert(map.getView().getResolution());
        var mpu = ol.proj.METERS_PER_UNIT[units];
        var scale = resolution * mpu * 39.37 * dpi;
        var scale1 = resolution * mpu * 39.37 * dpi;
        if (scale >= 9500 && scale <= 950000)
        {
            scale = Math.round(scale / 1000) + "K";
        } else
        if (scale >= 950000)
        {
            scale = Math.round(scale / 1000000) + "M";

        } else
        {
            scale = Math.round(scale);
        }
        document.getElementById(id_scale).innerHTML = "Escala = 1 : " + scale1;


        if (scale1 < 3500)
            capa_otbs.set('visible', false);
        else
            capa_otbs.set('visible', true);
    });


    // definiciones para el popup
    var container = document.getElementById(id_popup);
    var content = document.getElementById(id_popup_content);
    var closer = document.getElementById(id_popup_closer);
    closer.onclick = function ()
    {
        popup.setPosition(undefined);
        closer.blur();
        return false;
    };

    var popup = new ol.Overlay({
        element: container,

    });
    map.addOverlay(popup);
    // fin definiciones para el popup
    map.on('singleclick', function (evt)
    {
        // alert('Hola');

        var feature = map.forEachFeatureAtPixel(evt.pixel,
                function (feature, layer)
                {
                    return feature;
                });

        if (feature)
        {
            $longitud = feature.get('posicion_marcador');
            if (typeof ($longitud) == 'undefined')
            {
                codigo_feature = feature.get('posicion_usuario');
                if (codigo_feature != 'posicion_usuario')
                {
                    var geometry = feature.getGeometry();
                    var coord = geometry.getCoordinates();
                    // Obtenemos las imagenes respectivas de los documentos adjuntos

                    var cod_inm = feature.get('cod_inmueble');
                    $.ajax(
                            {
                                url: 'ws/get_imagenes_inmuebles.php',
                                data: {
                                    cod_inmueble: cod_inm
                                },
                                type: 'GET',
                                async: false,
                                dataType: 'text',
                                success: function (output_string)
                                {

                                    concat_imagenes = '';
                                    $.each(JSON.parse(output_string), function (idx, obj1)
                                    {
                                        //alert(output_string);
                                        nombre_archivo = obj1.path_fisico;
                                        nombre = obj1.nombre;
                                        concat_imagenes = concat_imagenes + "<li><center><img src=\"fotografias/200_" + nombre_archivo + "\" title=\"" + nombre + "\" /></center></li> ";
                                    });
                                    concat_imagenes = concat_imagenes + '</ul></div>';
                                    //alert(concat_imagenes);
                                }
                            });
                    // fin de la obtencion de las imagenes de los documentos adjuntos


                    //content.innerHTML = feature.get('html_contenido')+concat_imagenes;
                    content.innerHTML = feature.get('html_contenido');
                    popup.setPosition(coord);

                }
            } else
            {
                popup.setPosition(undefined);
                closer.blur();
                return false;
            }

        } else
        {
            popup.setPosition(undefined);
            closer.blur();
            return false;
        }

    });
    // funciones básicas del menu de contexto



    elastic = function (t)
    {
        return Math.pow(2, -10 * t) * Math.sin((t - 0.075) * (2 * Math.PI) / 0.3) + 1;
    };

    center = function (obj)
    {
        var pan = ol.animation.pan({
            duration: 1000,
            easing: elastic,
            source: map.getView().getCenter()
        });
        map.beforeRender(pan);
        map.getView().setCenter(obj.coordinate);
    };

    //fin de funciones basicas del menu de contexo
    contextmenu_items = [];
    contextmenu = new ContextMenu(
            {
                width: 180,
                items: contextmenu_items
            });

    map.addControl(contextmenu);

    // Creacion por defecto del marcador si existe

    //Llamada AJAX
    /*
     $.ajax(
     {
     url: '/ws/get_data_letrero.php',
     data: {id:id_letrero},
     type:'GET',
     async: false,
     dataType: 'text',
     success: function(output_string)
     {
     if(output_string!='[]')
     {
     $.each(JSON.parse(output_string), function(idx, obj1)
     {
     razon_social= obj1.razon_social;
     posicion_x=obj1.posicion_x;
     posicion_y=obj1.posicion_y;
     razon_social=obj1.razon_social;
     estado=obj1.estado;
     coordenada=[posicion_x, posicion_y];
     codigo_licencia=obj1.codigo_licencia;
     tipo_letrero=obj1.tipo_letrero;
     tipo_material=obj1.tipo_material;
     superficie=obj1.superficie;
     imagen=obj1.filename;
     
     if (estado=='AC')
     icono="iconos\/marcador_verde.png";
     if (estado=='IN')
     icono="iconos\/marcador_gris.png";
     if (estado=='PE')
     icono="iconos\/marcador_amarillo.png";
     
     if ((posicion_x!=null) && (posicion_y!=null))
     {
     //*****************
     var html_contenido;
     var imagen_fisica;
     if ((imagen!=null) && (imagen!=''))
     {
     imagen_fisica=window.location.origin+"/uploads/"+imagen;
     html_foto="<img src=\""+imagen_fisica+"\"/>";
     html_contenido='<b>Fotografía: </b>'+html_foto+'<b>Código de licencia: </b>'+codigo_licencia+'<b><br>Tipo: </b>'+tipo_letrero+'<br><b>Material: </b>'+tipo_material+'<br><b>Superficie: </b>'+superficie;
     }
     else
     {
     html_contenido='<b>Código de licencia: </b>'+codigo_licencia+'<b><br>Tipo: </b>'+tipo_letrero+'<br><b>Material: </b>'+tipo_material+'<br><b>Superficie: </b>'+superficie;
     }
     
     //alert('Estas son las coordenadas iniciales'+coordenada);
     var iconFeature = new ol.Feature({
     geometry: new ol.geom.Point(coordenada),
     });
     
     var iconStyle = [new ol.style.Style({
     image: new ol.style.Icon(({
     anchor:[0.5,1],
     anchorXUnits: 'fraction',
     anchorYUnits: 'fraction',
     rotateWithView: false,
     scale: 0.2,
     src:icono,
     }))
     }),
     new ol.style.Style({
     text: new ol.style.Text({
     text: razon_social,
     offsetY: -55,
     stroke: new ol.style.Stroke({color:'#000000' , width: '4'}),
     fill: new ol.style.Fill({color: '#ffffff'})
     })
     }),
     ];
     
     iconFeature.setStyle(iconStyle);
     
     iconFeature.set('html_contenido',html_contenido);
     
     vectorSource.clear();
     vectorSource.addFeature(iconFeature);
     
     vectorLayer = new ol.layer.Vector({
     source: vectorSource,
     });
     
     // Drag and drop feature
     var dragInteraction = new ol.interaction.Modify({
     features: new ol.Collection([iconFeature]),
     style: null,
     pixelTolerance: 20
     });
     
     // Add the event to the drag and drop feature
     dragInteraction.on('modifyend',function(e)
     {
     var f=e.features.getArray()[0];
     var coordenadas=f.getGeometry().getCoordinates();
     var view = map.getView();
     var viewResolution = view.getResolution();
     var source = capa_base.getSource();
     nombre_comuna= HallarComuna( view, viewResolution, source, capa_base, coordenadas);
     posicion_x=coordenadas[0];
     posicion_y=coordenadas[1];
     ActualizarRegistroLetrero(id_letrero, nombre_comuna, posicion_x, posicion_y);
     
     
     },iconFeature)
     
     map.getLayers().forEach(function(layer, i)
     {
     if (layer.get('name')!=='base_catastro')
     map.removeLayer(layer);
     });
     map.addLayer(vectorLayer);
     map.addInteraction(dragInteraction);
     //*****************
     }
     });
     }
     }
     });
     */
    // Fin de llamada AJAX



    // fin de creacion del marcador si es que existe

    contextmenu.on('open', function (evt) {

        var feature = map.forEachFeatureAtPixel(evt.pixel, function (ft, l)
        {
            return ft;
        });

        //alert(feature.get('cod_sitio'));
        if (feature && feature.get('type') == 'removable')
        {
            contextmenu.clear();
            removeMarkerItem.data = {marker: feature};
            contextmenu.push(removeMarkerItem);
        } else
        {
            contextmenu.clear();// se vacian los items del menu
            contextmenu_items = DevuelveItemsMenu(feature);
            contextmenu.extend(contextmenu_items);//  Se agregan los items del menu
            contextmenu.extend(contextmenu.getDefaultItems());
        }
    });
}

function getParameterByName(name, url)
{

    if (!url)
        url = window.location.href;
    name = name.replace(/[\[\]]/g, "\\$&");
    var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
            results = regex.exec(url);
    if (!results)
        return null;
    if (!results[2])
        return '';
    return decodeURIComponent(results[2].replace(/\+/g, " "));
}


crear_inmueble = function (obj)
{
    var coordenadas = obj.coordinate;
    var view = map.getView();
    var viewResolution = view.getResolution();
    var source = capa_base.getSource();
    posicion_x = coordenadas[0];
    posicion_y = coordenadas[1];
    $('#registrar_coord_s').val(posicion_y);
    $('#registrar_coord_e').val(posicion_x);
    source = capa_limites.getSource();
    datos_cl = HallarDatosCapaLimites(view, viewResolution, source, coordenadas);

    source = capa_vias.getSource();
    datos_cv = HallarDatosCapaVias(view, viewResolution, source, coordenadas);

    source = capa_otbs.getSource();
    datos_co = HallarDatosOtbs(view, viewResolution, source, coordenadas);

    source = capa_predios.getSource();
    datos_pre = HallarDatosCapaPredios(view, viewResolution, source, coordenadas);

    //alert(datos_cl.nombre_comuna+'\n'+datos_cl.nombre_distrito+'\n'+datos_cl.nombre_subdistrito+'\n'+datos_cl.nombre_subdistrito+'\n'+datos_cl.nombre_zona+'\n'+datos_co.nombre+'\n'+datos_pre.manzana+'\n'+datos_pre.predio+'\n'+datos_pre.codigo_catastral);
    vista = 'create_generico';

    var href_cadena = document.getElementById(vista).href;

    document.getElementById(vista).href = "index.php?r=inmueble%2Fcreate&posicion_x=&posicion_y=&nombre_comuna=&nombre_distrito=&nombre_subdistrito=&nombre_zona=&manzano=&codigo_catastral=";
    href_cadena = document.getElementById(vista).href;

    n = href_cadena.indexOf("posicion_x=");

    href_cadena = href_cadena.replace("posicion_x=", "posicion_x=" + posicion_x);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("posicion_y=");
    href_cadena = href_cadena.replace("posicion_y=", "posicion_y=" + posicion_y);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("nombre_comuna=");
    href_cadena = href_cadena.replace("nombre_comuna=", "nombre_comuna=" + datos_cl.nombre_comuna);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("nombre_distrito=");
    href_cadena = href_cadena.replace("nombre_distrito=", "nombre_distrito=" + datos_cl.nombre_distrito);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("nombre_subdistrito=");
    href_cadena = href_cadena.replace("nombre_subdistrito=", "nombre_subdistrito=" + datos_cl.nombre_subdistrito);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("nombre_zona=");
    href_cadena = href_cadena.replace("nombre_zona=", "nombre_zona=" + datos_cl.nombre_zona);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("manzano=");
    href_cadena = href_cadena.replace("manzano=", "manzano=" + datos_pre.manzana);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("codigo_catastral=");
    href_cadena = href_cadena.replace("codigo_catastral=", "codigo_catastral=" + datos_pre.codigo_catastral);// aca debemos mandar las variables de posicion, zona, etc...

    // alert(href_cadena);

    document.getElementById(vista).href = href_cadena;

    document.getElementById(vista).click();
};


function DevuelveItemsMenu(feature) {
    contextmenu_items;
    //console.log("  estado feature:  ");
    // console.log(feature);

    if (feature) {
        longitud = feature.get('posicion_marcador');
        codigoInmueble = feature.get('cod_inmueble');
        // console.log("  estado posicion_marcador:  ");
        // console.log(longitud);
        // console.log(" inmueble " + codigoInmueble);

        if (parseInt(codigoInmueble) > 0) {
            //opciones de para el inmueble registrado
            contextmenu_items =
                    [
                        {
                            text: 'Centrar aquí',
                            classname: 'bold',
                            icon: 'center.png',
                            callback: center
                        },
                        {
                            text: 'Actualizar',
                            classname: 'bold',
                            icon: 'actualizar.png',
                            callback: function (obj)
                            {
                                vista = 'update_generico';
                                var href_cadena = document.getElementById(vista).href;
                                n = href_cadena.indexOf("id=");
                                href_cadena = href_cadena.substring(0, n + 3);
                                href_cadena = href_cadena.replace("id=", "id=" + feature.get('cod_inmueble'));
                                document.getElementById(vista).href = href_cadena;
                                document.getElementById(vista).click();

                            },
                        },
                        {
                            text: 'Doc. Adjuntos',
                            classname: 'bold',
                            icon: 'poligonos.png',
                            callback: function (obj)
                            {
                                vista = 'asignacion_generica';
                                var href_cadena = document.getElementById(vista).href;
                                //alert("cadena original"+href_cadena);
                                n = href_cadena.indexOf("cod_inmueble=");
                                href_cadena = href_cadena.replace("cod_inmueble=", "cod_inmueble=" + feature.get('cod_inmueble'));
                                //href_cadena=href_cadena.replace("codigo_catastral=","codigo_catastral="+feature.get('codigo_catastral'));
                                //alert(href_cadena);
                                document.getElementById(vista).href = href_cadena;
                                document.getElementById(vista).click();

                            },
                        },
                        {
                            text: 'Imprimir información',
                            classname: 'bold',
                            icon: 'impresora.png',
                            callback: function (obj)
                            {
                                vista = 'impresion_generica';
                                var href_cadena = document.getElementById(vista).href;
                                //alert("cadena original"+href_cadena);
                                n = href_cadena.indexOf("cod_inmueble=");
                                href_cadena = href_cadena.replace("cod_inmueble=", "cod_inmueble=" + feature.get('cod_inmueble'));
                                //href_cadena=href_cadena.replace("codigo_catastral=","codigo_catastral="+feature.get('codigo_catastral'));
                                document.getElementById(vista).href = href_cadena;
                                document.getElementById(vista).click();

                            },
                        },
                        {
                            text: 'Eliminar inmueble',
                            classname: 'bold',
                            icon: 'eliminar.png',
                            callback: function (obj)
                            {
                                //vectorSource.removeFeature(feature);
                                vista = 'delete_generico';
                                var href_cadena = document.getElementById(vista).href;
                                n = href_cadena.indexOf("id=");
                                href_cadena = href_cadena.substring(0, n + 3);
                                href_cadena = href_cadena.replace("id=", "id=" + feature.get('cod_inmueble'));
                                document.getElementById(vista).href = href_cadena;
                                document.getElementById(vista).click();                                
                            },
                        },
                    ];

        } else {//ES PREMARCADOR EL MENU DEBE SER CENTRAR, CREAR INMUEBLE, ZOOM IN, ZOOM OUT, ELIMINAR
            contextmenu_items =
                    [{
                            text: 'Centrar aquí',
                            classname: 'bold',
                            icon: 'center.png',
                            callback: center
                        },
                        {
                            text: 'Crear inmueble',
                            classname: 'bold',
                            icon: 'center.png',
                            callback: function (obj)
                            {
                                var coord = feature.getGeometry().getCoordinates();
                                // alert(coord[0]);
                                // alert(coord[1]);
                                var coordenadas = coord;//;obj.coordinate;
                                var view = map.getView();
                                var viewResolution = view.getResolution();
                                var source = capa_base.getSource();
                                posicion_x = coordenadas[0];
                                posicion_y = coordenadas[1];
                                source = capa_limites.getSource();
                                datos_cl = HallarDatosCapaLimites(view, viewResolution, source, coordenadas);

                                source = capa_vias.getSource();
                                datos_cv = HallarDatosCapaVias(view, viewResolution, source, coordenadas);

                                source = capa_otbs.getSource();
                                datos_co = HallarDatosOtbs(view, viewResolution, source, coordenadas);

                                source = capa_predios.getSource();
                                datos_pre = HallarDatosCapaPredios(view, viewResolution, source, coordenadas);

                                //alert(datos_cl.nombre_comuna+'\n'+datos_cl.nombre_distrito+'\n'+datos_cl.nombre_subdistrito+'\n'+datos_cl.nombre_subdistrito+'\n'+datos_cl.nombre_zona+'\n'+datos_co.nombre+'\n'+datos_pre.manzana+'\n'+datos_pre.predio+'\n'+datos_pre.codigo_catastral);
                                vista = 'create_generico';

                                var href_cadena = document.getElementById(vista).href;

                                document.getElementById(vista).href = "index.php?r=inmueble%2Fcreate&posicion_x=&posicion_y=&nombre_comuna=&nombre_distrito=&nombre_subdistrito=&nombre_zona=&manzano=&codigo_catastral=";
                                href_cadena = document.getElementById(vista).href;

                                n = href_cadena.indexOf("posicion_x=");

                                href_cadena = href_cadena.replace("posicion_x=", "posicion_x=" + posicion_x);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("posicion_y=");
                                href_cadena = href_cadena.replace("posicion_y=", "posicion_y=" + posicion_y);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("nombre_comuna=");
                                href_cadena = href_cadena.replace("nombre_comuna=", "nombre_comuna=" + datos_cl.nombre_comuna);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("nombre_distrito=");
                                href_cadena = href_cadena.replace("nombre_distrito=", "nombre_distrito=" + datos_cl.nombre_distrito);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("nombre_subdistrito=");
                                href_cadena = href_cadena.replace("nombre_subdistrito=", "nombre_subdistrito=" + datos_cl.nombre_subdistrito);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("nombre_zona=");
                                href_cadena = href_cadena.replace("nombre_zona=", "nombre_zona=" + datos_cl.nombre_zona);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("manzano=");
                                href_cadena = href_cadena.replace("manzano=", "manzano=" + datos_pre.manzana);// aca debemos mandar las variables de posicion, zona, etc...

                                n = href_cadena.indexOf("codigo_catastral=");
                                href_cadena = href_cadena.replace("codigo_catastral=", "codigo_catastral=" + datos_pre.codigo_catastral);// aca debemos mandar las variables de posicion, zona, etc...

                                // alert(href_cadena);

                                document.getElementById(vista).href = href_cadena;

                                document.getElementById(vista).click();
                            },
                        },
                        {
                            text: 'Eliminar',
                            classname: 'bold',
                            icon: 'center.png',
                            callback: function (obj){
                                vectorSource.removeFeature(feature);                                
                            }
                        }
                    ];
        }
    } else {

        contextmenu_items = [
            {
                text: 'Centrar aquí',
                classname: 'bold',
                icon: 'center.png',
                callback: center
            },

            {
                text: 'Operaciones',
                icon: 'view_list.png',
                items: [
                    {
                        text: 'Crear marcador',
                        icon: 'agregar.png',
                        callback: function (obj)
                        {

                            var icono = "pre_marcador.png";
                            var iconFeature = new ol.Feature({
                                geometry: new ol.geom.Point(obj.coordinate),
                                //name: 'Marcador'+i
                            });
                            var iconStyle = [new ol.style.Style({
                                    image: new ol.style.Icon(({
                                        anchor: [0.5, 1],
                                        anchorXUnits: 'fraction',
                                        anchorYUnits: 'fraction',
                                        rotateWithView: false,
                                        scale: 0.6,
                                        src: icono,
                                    }))
                                }),
                            ];
                            iconFeature.setStyle(iconStyle);
                            //iconFeature.set('html_contenido',html_contenido);

                            iconFeature.set('posicion_marcador', 'posicion_marcador');
                            features_aux = vectorSource.getFeatures();

                            if (features_aux != null && features_aux.length > 0)
                            {
                                for (x in features_aux)
                                {
                                    codigo_feature = features_aux[x].get('posicion_marcador');
                                    if (codigo_feature == 'posicion_marcador')
                                    {
                                        source.removeFeature(features_[x]);
                                        break;
                                    }
                                }
                            }

                            vectorSource.addFeature(iconFeature);
                            vectorLayer = new ol.layer.Vector({
                                source: vectorSource,
                            });

                            // Drag and drop feature
                            var dragInteraction = new ol.interaction.Modify({
                                features: new ol.Collection([iconFeature]),
                                style: null,
                                pixelTolerance: 20
                            });
                            //alert('checke');
                            // Add the event to the drag and drop feature
                            dragInteraction.on('modifyend', function (e)
                            {
                                var f = e.features.getArray()[0];
                                var coordenadas = f.getGeometry().getCoordinates();
                                var view = map.getView();
                                var viewResolution = view.getResolution();
                                var source = capa_base.getSource();
                                posicion_x = coordenadas[0];
                                posicion_y = coordenadas[1];
                                $('#registrar_coord_s').val(posicion_y);
                                $('#registrar_coord_e').val(posicion_x);
                                source = capa_limites.getSource();
                                datos_cl = HallarDatosCapaLimites(view, viewResolution, source, coordenadas);

                                source = capa_vias.getSource();
                                datos_cv = HallarDatosCapaVias(view, viewResolution, source, coordenadas);

                                source = capa_otbs.getSource();
                                datos_co = HallarDatosOtbs(view, viewResolution, source, coordenadas);

                                source = capa_predios.getSource();
                                datos_pre = HallarDatosCapaPredios(view, viewResolution, source, coordenadas);

                            }, iconFeature);
                            // fin del proceso drag and drop

                            map.getLayers().forEach(function (layer, i)
                            {
                                if (layer.get('name') !== 'base_catastro' && layer.get('name') !== 'capa_limites' &&
                                        layer.get('name') !== 'capa_vias' && layer.get('name') !== 'capa_manzanas' &&
                                        layer.get('name') !== 'capa_predios' && layer.get('name') !== 'capa_otbs'
                                        )
                                    map.removeLayer(layer);
                            });

                            posicion_x = iconFeature.getGeometry().getCoordinates()[0];
                            posicion_y = iconFeature.getGeometry().getCoordinates()[1];

                            map.addLayer(vectorLayer);
                            map.addInteraction(dragInteraction);
                            var view = map.getView();
                            var viewResolution = view.getResolution();
                            var source = capa_limites.getSource();
                            datos_cl = HallarDatosCapaLimites(view, viewResolution, source, obj.coordinate);

                            source = capa_vias.getSource();
                            datos_cv = HallarDatosCapaVias(view, viewResolution, source, source, obj.coordinate);

                            source = capa_otbs.getSource();
                            datos_co = HallarDatosOtbs(view, viewResolution, source, source, obj.coordinate);

                            source = capa_predios.getSource();
                            datos_pre = HallarDatosCapaPredios(view, viewResolution, source, obj.coordinate);


                        }
                    },
                ]
            },
            '-' // this is a separator
        ];
    }
    
    return (contextmenu_items);
}