/*
http://192.168.105.219:6080/arcgis/services/imagenes/imagen2019_500/MapServer/WMSServer
http://192.168.105.219:6080/arcgis/services/planificacion/usoSueloWms/MapServer/WMSServer
http://192.168.105.219:6080/arcgis/services/planificacion/viasWms/MapServer/WMSServer
http://192.168.105.219:6080/arcgis/services/catastro/manzanasWms/MapServer/WMSServer
http://192.168.105.219:6080/arcgis/services/catastro/predios_cba/MapServer/WMSServer
http://192.168.105.219:6080/arcgis/services/planificacion/limites/MapServer/WMSServer
http://192.168.105.219:6080/arcgis/services/planificacion/otbsDb/MapServer/WMSServer
*/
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
//variables que no se tocan
var mousePositionControl;
var capa_base;
var projection;
var map;
var contextmenu_items = [];
var contextmenu;
//// Creación del vector source generico
var vectorSource = new ol.source.Vector();
var concat_imagenes;
var parametrosLayer = {
    'FORMAT': "image/png",
    //'VERSION': '1.3.0',
    'VERSION': '1.1.1',
    'LAYERS': '0',
    'STYLES': '',
    'TRANSPARENT': 'true'
};
const ROOT_URL_MAP = 'http://192.168.105.219:6080/arcgis/services/';
/*
 * http://192.168.105.219:6080 =>Para red interna
 *  http://186.121.246.219:6080 =>Para red pública  
 */
// Funcion para crear MAPA
function CrearMapa() {
    mousePositionControl = new ol.control.MousePosition({
        className: 'custom-mouse-position',
        target: document.getElementById(id_location),
        coordinateFormat: ol.coordinate.createStringXY(5), projection: 'EPSG:32719',
        undefinedHTML: '&nbsp;'
    });

    capa_base = new ol.layer.Image({
        opacity: 0.9,
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'imagenes/imagen2018_500/MapServer/WMSServer',
            url : 'http://192.168.105.219:6080/arcgis/services/imagenes/imagen2019_500/MapServer/WMSServer',
            params: parametrosLayer
        })
    });
    capa_base.set('name', 'base_catastro');
    capa_base.set('visible', true);


//suelos - 
 capa_suelos = new ol.layer.Image({
        opacity: 0.9,
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'imagenes/imagen2018_500/MapServer/WMSServer',
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/usoSueloWms/MapServer/WMSServer',
            params: parametrosLayer
        })
    });
    capa_suelos.set('name', 'base_catastro');
    capa_suelos.set('visible', true);
    
 // otbs
    capa_otbs = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'planificacion/limites/MapServer/WMSServer',
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/OTBS/MapServer/WMSServer',
            params: {
                'FORMAT': 'image/png',
                'VERSION': '1.1.1',
                'LAYERS': '0',
                'STYLES': ''
            }
        })
    });
    capa_otbs.set('name', 'capa_otbs');
    capa_otbs.set('visible', true);
    

    capa_otb= new ol.layer.Image({
        opacity: 0.9,
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'imagenes/imagen2018_500/MapServer/WMSServer',
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/otbsDb/MapServer/WMSServer',
            params: parametrosLayer
        })
    });
    capa_otb.set('name', 'capa_otbs');
    capa_otb.set('visible', true);
    
    // fin otbs*/

    capa_limites = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'planificacion/limites/MapServer/WMSServer',
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/limites/MapServer/WMSServer',
            params: {
                'FORMAT': 'image/png',
                'VERSION': '1.1.1',
                'LAYERS': '0,1,2,3,4',
                'STYLES': ''
            }
        })
    });
    capa_limites.set('name', 'capa_limites');
    capa_limites.set('visible', true);







    capa_manzanas = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'catastro/manzanasWms/MapServer/WMSServer',
            url: 'http://192.168.105.219:6080/arcgis/services/catastro/manzanasWms/MapServer/WMSServer',
            params: parametrosLayer
        })
    });
    capa_manzanas.set('name', 'capa_manzanas');
    capa_manzanas.set('visible', true);


    capa_predios = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'catastro/prediosWms/MapServer/WMSServer',   
            url: 'http://192.168.105.219:6080/arcgis/services/catastro/predios_cba/MapServer/WMSServer',                 
            params: parametrosLayer
        })
    });
    capa_predios.set('name', 'capa_predios');
    capa_predios.set('visible', true);


    capa_vias = new ol.layer.Image({
        source: new ol.source.ImageWMS({
            ratio: 1,
            //url: ROOT_URL_MAP + 'planificacion/viasWms/MapServer/WMSServer',
            url: 'http://192.168.105.219:6080/arcgis/services/planificacion/viasWms/MapServer/WMSServer',
            params: parametrosLayer
        })
    });
    capa_vias.set('name', 'capa_vias');
    capa_vias.set('visible', true);

   


    projection = new ol.proj.Projection({
        code: 'EPSG:32719',
        units: 'm',
        axisOrientation: 'neu'
    });

    //alert(this.map);
    map = new ol.Map({
        controls: ol.control.defaults({
            attribution: false
        }), /*.extend([mousePositionControl]),*/
        target: id_map, // el id del mapa        
        layers: [capa_base,capa_limites,capa_otbs, capa_manzanas, capa_predios, capa_vias], //capa_otb
        view: new ol.View({
            projection: projection
        })
    });


    map.getView().fit(bounds, map.getSize());
    map.getView().setResolution(map.getView().getResolution() / 17.5);       
    map.getView().on('change:resolution', function (evt) {
        var resolution = evt.target.get('resolution');
        var units = map.getView().getProjection().getUnits();
        var dpi = 25.4 / 0.28;
        var mpu = ol.proj.METERS_PER_UNIT[units];
        var scale = resolution * mpu * 39.37 * dpi;
        if (scale >= 9500 && scale <= 950000) {
            scale = Math.round(scale / 1000) + "K";
        } else if (scale >= 950000) {
            scale = Math.round(scale / 1000000) + "M";
        } else {
            scale = Math.round(scale);
        }         
        document.getElementById(id_scale).innerHTML = "Escala = 1 : " + scale;
    });
    
    

    // definiciones para el popup
    var container = document.getElementById(id_popup);
    //var content = document.getElementById(id_popup_content);
    var closer = document.getElementById(id_popup_closer);
    closer.onclick = function ()
    {
        popup.setPosition(undefined);
        closer.blur();
        return false;
    };

    var popup = new ol.Overlay({
        element: container
    });
    map.addOverlay(popup);
    // fin definiciones para el popup
    map.on('singleclick', function (evt)
    {
        var feature = map.forEachFeatureAtPixel(evt.pixel,
                function (feature, layer)
                {
                    return feature;
                });

        console.log("-- 310 --");
        console.log(feature);

        if (feature) {
            $longitud = feature.get('posicion_marcador');
            if (typeof ($longitud) == 'undefined')
            {
                codigo_feature = feature.get('posicion_usuario');
            } else {
                popup.setPosition(undefined);
                closer.blur();
                return false;
            }
        } else {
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

    //feature - menu icono - habilitado solo para quien crea inmuebles
    //if (isResponsable) {
        contextmenu.on('open', function (evt) {
            var feature = map.forEachFeatureAtPixel(evt.pixel, function (ft, l)
            {
                return ft;
            });
           console.log(" ---- llamado a feature ---- ");
          // console.log(feature);
            //alert(feature.get('cod_sitio'));
            if (feature && feature.get('type') == 'removable')
            {
                contextmenu.clear();
                removeMarkerItem.data = {marker: feature};
                contextmenu.push(removeMarkerItem);
            } else {
                contextmenu.clear();// se vacian los items del menu
                contextmenu_items = itemMenuIcono(feature);
                contextmenu.extend(contextmenu_items);//  Se agregan los items del menu
                contextmenu.extend(contextmenu.getDefaultItems());
            }
        });
   // }
}
// END FUNCTION CREAR MAPA
/*function GraficaMarcadores(urlAjax) {

    var consultaSql = decodeURIComponent(getCookie('consulta')).replace(/\+/g, ' ');

    $.ajax({
        url: urlAjax,
        data: {consulta: consultaSql},
        type: 'post',
        dataType: 'json',
        error: function (data) {
            console.log("--- ERROR ---");
            //console.log(data);
        },
        success: function (data) {
            console.log("===  consulta datos en inmuebles ===");
            $.each(data, function (idx, obj1) // iteramos por todos los registros que devuelve la consulta
            { console.log(obj1);
                posicion_x = obj1.x;  
                posicion_y = obj1.y;    
                $('#registrar_coord_s').val(posicion_y);
                $('#registrar_coord_e').val(posicion_x);
                coordenada = [posicion_x, posicion_y];
                cod_inmueble = obj1.cod_inmueble;
                tipo_inmueble = obj1.tipo_inmueble;
                num_sec_usu_ofi = obj1.num_sec_usu_ofi;
               
                zona = obj1.zona;
                 OTB = obj1.OTB; //alert("/"+otb+"/");
                distrito = obj1.distrito;
                subdistrito = obj1.subdistrito;
                manzano = obj1.manzano;
                via = obj1.via;
                observaciones = obj1.observaciones;
                nombre_forma = obj1.nombre;
                superficie = obj1.superficie;
                otorgado_por = obj1.otorgado_por;
                por = obj1.por;
                fojas = obj1.fojas;
                nombre_fisico = obj1.nombre_fisico;
                iconoUrl = "iconos/24_" + nombre_fisico;
                inmueble_nombre = obj1.inmueble_nombre;
                // ============================================================
                estilo = '<style>\n\
                        table {  width:100%; } \n\
                        table, th, td { border: 1px solid black; } \n\
                        th, td { padding-left: 2px;padding-right:2px; text-align: left; vertical-align: text-top;}\n\
                        table#t01 tr:nth-child(even) { background-color: #eee; } \n\
                        table#t01 tr:nth-child(odd) {  background-color:#fff; }  \n\
                        table#t01 th { background-color: black;  color: white; } </style>';

                // inmueble_nombre
                tabla = "<p> <b>" + inmueble_nombre + "</b> </p> \n\
                         <table id='t01'> \n\
                            <tr> \n\
                                <td>" + "<b>Cód. catastral: </b>" + codigo_catastral + "</td> " +
                        "<td>" + "<b>Tipo: </b>" + tipo_inmueble + "</td> " +
                        "<td>" + '<b>Forma: </b>' + nombre_forma + "</td> " +
                        "</tr> " +
                        "<tr>\n\
                            <td>" + '<b>Distrito: </b>' + distrito + "</td> " +
                        "<td>" + '<b>Subdistrito: </b>' + subdistrito + "</td> " +
                        "<td>" + '<b>Zona: </b>' + zona + "</td>" +
                         "<td>" + '<b>Otb: </b>' + otb + "</td>" +
                        "</tr> " +
                        "</table>";

                // ==================================================================
                var html_contenido = estilo + tabla;
                // ==================================================================
                var iconFeature = new ol.Feature({
                    geometry: new ol.geom.Point(coordenada)
                });

                //crear icono ->imagen y texto del icono
                var iconStyle = [new ol.style.Style({
                        image: new ol.style.Icon(({
                            anchor: [0.5, 0.5],
                            anchorXUnits: 'fraction',
                            anchorYUnits: 'fraction',
                            rotateWithView: false,
                            scale: 0.6,
                            opacity: 0.45,
                            src: iconoUrl
                        }))
                    }),
                    new ol.style.Style({
                        text: new ol.style.Text({
                            text: codigo_catastral,
                            offsetY: -25,
                            scale: 1.1,
                            stroke: new ol.style.Stroke({color: '#536878', width: '4'}),
                            fill: new ol.style.Fill({color: '#fafbfd'})
                        })
                    })
                ];

                iconFeature.setStyle(iconStyle);
                iconFeature.set('html_contenido', html_contenido);//css y tabla
                iconFeature.set('cod_inmueble', cod_inmueble); // id inmueble
                iconFeature.set('codigo_catastral', codigo_catastral); //codigo catastral
                vectorSource.addFeature(iconFeature);
            });
        }
    });

    // map.getView().fit(extent, map.getSize()); //ajustamos el zoom del mapa para mostrar todos los elementos existentes
    vectorLayer = new ol.layer.Vector({
        source: vectorSource
    });

    //vectorSource.clear();

    // Funcion remove layer mapa
    removeLayersMap();
    map.addLayer(vectorLayer);


    setTimeout(function () {
        extent = vectorLayer.getSource().getExtent();
        map.getView().fit(extent, map.getSize());
    }, 50); //delay is in milliseconds

} // end function GraficaMarcadores
*/
function GraficaMarcadores(x,y) {

                  x=8073649.5;
                y=799038.44;
                 posicion_x = x;  
                posicion_y = y;    
                coordenada = [posicion_x, posicion_y];
             //   cod_inmueble = obj1.cod_inmueble;
              var iconFeature = new ol.Feature({
                    geometry: new ol.geom.Point(coordenada)
                });

                //crear icono ->imagen y texto del icono
                var iconStyle = [new ol.style.Style({
                        image: new ol.style.Icon(({
                            anchor: [0.5, 0.5],
                            anchorXUnits: 'fraction',
                            anchorYUnits: 'fraction',
                            rotateWithView: false,
                            scale: 0.6,
                            opacity: 0.45,
                            src: "../edit_solicitud/img/pre_marcador.png"
                        }))
                    }),
                    new ol.style.Style({
                        text: new ol.style.Text({
                            text: "ubicacion Actual",
                            offsetY: -25,
                            scale: 1.1,
                            stroke: new ol.style.Stroke({color: '#536878', width: '4'}),
                            fill: new ol.style.Fill({color: '#fafbfd'})
                        })
                    })
                ];

                iconFeature.setStyle(iconStyle);
                vectorSource.addFeature(iconFeature);
                  vectorLayer = new ol.layer.Vector({
                    source: vectorSource
                    });

                removeLayersMap();
                map.addLayer(vectorLayer);


                setTimeout(function () {
                    extent = vectorLayer.getSource().getExtent();
                    map.getView().fit(extent, map.getSize());
                }, 50); //delay is in milliseconds



}
/*fin graficar*/
function HallarDatosOtbs(view, viewResolution, source, coordenadas) {

    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});

   var nombre_otb = "";

    $.ajax(
            {
                url: url,
                type: 'GET',
                dataType: 'text',
                async: false,
                success: function (output_string){                
                    
                    otb = HallarValorEtiqueta('OTB', output_string); 
                     nombre_otb = String(otb); 
                    console.log("datos otb ",output_string);                    
                    console.log("otb segun coordenadas: ", nombre_otb);

                   // alert("*********!!"+ nombre_otb+"!!***********************");
                    $('#otb').val(nombre_otb);
                }
            });

    return {"otb": nombre_otb};
} // END HallarDatosOtbs


/**/

/*Request URL: http://192.168.105.219:6080/arcgis/services/planificacion/OTBS/MapServer/WMSServer?SERVICE=WMS&VERSION=1.1.1&REQUEST=GetFeatureInfo&FORMAT=image%2Fpng&TRANSPARENT=true&QUERY_LAYERS=0%2C1%2C2%2C3%2C4&LAYERS=0%2C1%2C2%2C3%2C4&STYLES=&INFO_FORMAT=application%2Fjson&FEATURE_COUNT=50&X=NaN&Y=NaN&SRS=EPSG%3A32719&WIDTH=101&HEIGHT=101&BBOX=NaN%2CNaN%2CNaN%2CNaN
http://192.168.105.219:6080/arcgis/services/planificacion/OTBS/MapServer/WMSServer?SERVICE=WMS&VERSION=1.1.1&REQUEST=GetFeatureInfo&FORMAT=image%2Fpng&TRANSPARENT=true&QUERY_LAYERS=0&LAYERS=0&STYLES=&INFO_FORMAT=application%2Fjson&FEATURE_COUNT=50&X=50&Y=50&SRS=EPSG%3A32719&WIDTH=101&HEIGHT=101&BBOX=799393.6540397884%2C8080324.63012011%2C799876.1627807714%2C8080807.138861094
/**/

function HallarDatosCapaLimites(view, viewResolution, source, coordenadas) {

    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});

    var nombre_comuna;
    var codigo_catastral;
    var nombre_distrito;
    var nombre_subdistrito;
    var nombre_zona;
    var manzano;
   
    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'text',
        async: false,
        success: function (output_string)
        {
            /*console.log("datos limites");
            console.log("*************"+output_string+"////");*/

            nombre_comuna = HallarValorEtiqueta('Comuna', output_string);
            nombre_comuna = String(nombre_comuna);
            $('#comuna').val(nombre_comuna);
            nombre_comuna = nombre_comuna.replace('Comuna ', '');

            nombre_distrito = HallarValorEtiqueta('distrito', output_string);
            nombre_distrito = String(nombre_distrito);
             $('#distrito').val(nombre_distrito);
            nombre_distrito = nombre_distrito.replace('distrito:=', '');

            nombre_subdistrito = HallarValorEtiquetaSubDistrito(output_string);
            nombre_subdistrito = String(nombre_subdistrito);
            $('#subdistrito').val(nombre_subdistrito);
            nombre_subdistrito = nombre_subdistrito.replace('SubDistrito:', '');

            nombre_zona = HallarValorEtiquetaZona(output_string);
            nombre_zona = String(nombre_zona);
            $('#zona').val(nombre_zona);
            nombre_zona = nombre_zona.replace('Zona:', '');
            // manzano
            manzano = HallarValorEtiqueta('Nro.manzana=', output_string);
            manzano = String(manzano);
             $('#manzano').val(manzano);
            manzano = manzano.replace('Nro.manzana=', '');
            // CódigoCatastral
            codigo_catastral = HallarValorEtiqueta('CódigoCatastral=', output_string);           
            codigo_catastral = String(codigo_catastral);
            // $('#codigo_catastral').val(codigo_catastral);
            codigo_catastral = codigo_catastral.replace('CódigoCatastral=', '');

            /* nombre_otb = HallarDatosOtbs();
             alert(nombre_otb);*/
            

            
        }

     
    });
    return {
        "nombre_comuna": nombre_comuna,
        "nombre_distrito": nombre_distrito,
        "nombre_subdistrito": nombre_subdistrito,
        "nombre_zona": nombre_zona,
        "codigo_catastral": codigo_catastral,
        "manzano": manzano,
        
    };
} // END FUNCTION

function HallarDatosCapaPredios(view, viewResolution, source, coordenadas) {

    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});

    $.ajax(
            {
                url: url,
                type: 'GET',
                dataType: 'text',
                async: false,
                success: function (output_string)
                {
                    /*console.log(" datos capa predio");
                     console.log(output_string);*/
                    manzana = HallarValorEtiqueta('Nro.manzana=', output_string);
                    manzana = String(manzana);
                    manzana = manzana.replace('Nro.manzana=', '');

                    predio = HallarValorEtiqueta('Nro.Predio=', output_string);
                    predio = String(predio);
                    predio = predio.replace('Nro.Predio=', '');

                    codigo_catastral = HallarValorEtiqueta('CódigoCatastral=', output_string);
                    codigo_catastral = String(codigo_catastral);
                    codigo_catastral = codigo_catastral.replace('CódigoCatastral=', '');
                }
            });
    return {
        "manzana": manzana,
        "predio": predio,
        "codigo_catastral": codigo_catastral,
    };
}// END FUNCTION

function HallarDatosCapaVias(view, viewResolution, source, coordenadas) {

    var tipo = "";
    var nombre = "";

    var url = source.getGetFeatureInfoUrl(
            coordenadas, viewResolution, view.getProjection(),
            {'INFO_FORMAT': 'application/json', 'FEATURE_COUNT': 50});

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
        "nombre": nombre
    };
}

function HallarValorEtiquetaSubDistrito(fuente) {

    posicion_etiqueta = fuente.indexOf('SubDistrito:');
    if (posicion_etiqueta != -1) {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posicion_zona = cadena_sobrante.indexOf('Zona:');
        cadena_buscada = cadena_sobrante.substring(0, posicion_zona - 1);
        //alert(cadena_buscada);
        return cadena_buscada;
    } else {
        return 'No definido';
    }
}// END FUNCTION


function HallarValorEtiquetaZona(fuente)
{
    posicion_etiqueta = fuente.indexOf('Zona:');

    if (posicion_etiqueta != -1)
    {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posición_segunda_comilla = nth_occurrence(cadena_sobrante, '"', 1);

        cadena_buscada = cadena_sobrante.substring(0, posición_segunda_comilla);
        return cadena_buscada;
    } else {
        return 'No definido';
    }
}// END FUNCTION



function HallarValorEtiquetaOtb(fuente)
{
    posicion_etiqueta = fuente.indexOf('OTB:');

    if (posicion_etiqueta != -1)
    {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posición_segunda_comilla = nth_occurrence(cadena_sobrante, '"', 1);

        cadena_buscada = cadena_sobrante.substring(0, posición_segunda_comilla);
        return cadena_buscada;
    } else {
        return 'No definido';
    }
}// END FUNCTION



function HallarValorEtiqueta(etiqueta, fuente) {
    posicion_etiqueta = fuente.indexOf(etiqueta);
    if (posicion_etiqueta != -1) {
        cadena_sobrante = fuente.substring(posicion_etiqueta);
        posición_segunda_comilla = nth_occurrence(cadena_sobrante, '"', 2);
        cadena_buscada = cadena_sobrante.substring(0, posición_segunda_comilla + 1);
       
        return obtenerTextoEnComillas(cadena_buscada);
    } else {
        return 'No definido';
    }
}// END FUNCTION



function nth_occurrence(string, char, nth) {
    var first_index = string.indexOf(char);
    var length_up_to_first_index = first_index + 1;
    if (nth == 1) {
        return first_index;
    } else {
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


crear_inmueble  = function (obj)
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

    source = capa_predios.getSource();
    datos_pre = HallarDatosCapaPredios(view, viewResolution, source, coordenadas);
    // otbs
    sourceOtb = capa_otbs.getSource();
    datosOtb = HallarDatosOtbs(view, viewResolution, sourceOtb, coordenadas);     
     console.log(" otb en crear ", datosOtb   );




   // alert(datos_cl.nombre_comuna+'\n'+datos_cl.nombre_distrito+'\n'+datos_cl.nombre_subdistrito+'\n'+datos_cl.nombre_subdistrito+'\n'+datos_cl.nombre_zona+'\n'+datos_co.nombre+'\n'+datos_pre.manzana+'\n'+datos_pre.predio+'\n'+datos_pre.codigo_catastral);
    vista = 'create_generico';

    var href_cadena = document.getElementById(vista).href;

    document.getElementById(vista).href = "index.php?r=inmueble%2Fcreate&posicion_x=&posicion_y=&nombre_comuna=&nombre_distrito=&nombre_subdistrito=&nombre_otb=&nombre_otb=&nombre_zona=&manzano=&codigo_catastral=";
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

     n = href_cadena.indexOf("nombre_otb=");
    href_cadena = href_cadena.replace("nombre_otb=", "nombre_otb=" + datos_co.nombre_otb);// aca debemos mandar las variables de posicion, zona, etc...



    n = href_cadena.indexOf("manzano=");
    href_cadena = href_cadena.replace("manzano=", "manzano=" + datos_pre.manzana);// aca debemos mandar las variables de posicion, zona, etc...

    n = href_cadena.indexOf("codigo_catastral=");
    href_cadena = href_cadena.replace("codigo_catastral=", "codigo_catastral=" + datos_cl.codigo_catastral);// aca debemos mandar las variables de posicion, zona, etc...

    // alert(href_cadena);

    document.getElementById(vista).href = href_cadena;

    document.getElementById(vista).click();
};

//menu para los iconos
function itemMenuIcono(feature) {

    contextmenu_items;

    if (feature) {
        longitud = feature.get('posicion_marcador');
        codigoInmueble = feature.get('cod_inmueble');

        if (parseInt(codigoInmueble) > 0) {
            //opciones de para el inmueble registrado
            contextmenu_items =
                    [
                        {
                            text: 'Centrar aquí',
                            classname: 'bold',
                            icon: 'img/center.png',
                            callback: center
                        },
                        {
                            text: 'Actualizar',
                            classname: 'bold',
                            icon: 'img/actualizar.png',
                            callback: function (obj)
                            {
                                vista = 'update_generico';
                                var href_cadena = document.getElementById(vista).href;
                                n = href_cadena.indexOf("id=");
                                href_cadena = href_cadena.substring(0, n + 3);
                                href_cadena = href_cadena.replace("id=", "id=" + feature.get('cod_inmueble'));
                                document.getElementById(vista).href = href_cadena;
                                document.getElementById(vista).click();
                            }
                        },
                        {
                            text: 'Ver',
                            classname: 'bold',
                            icon: 'img/icono_view.png',
                            callback: function (obj)
                            {
                                vista = 'view_generico';
                                var href_cadena = document.getElementById(vista).href;
                                n = href_cadena.indexOf("id=");
                                href_cadena = href_cadena.substring(0, n + 3);
                                href_cadena = href_cadena.replace("id=", "id=" + feature.get('cod_inmueble'));
                                document.getElementById(vista).href = href_cadena;
                                document.getElementById(vista).click();
                            }
                        },
                               
                    ];

        } else {//ES PREMARCADOR EL MENU DEBE SER CENTRAR, CREAR INMUEBLE, ZOOM IN, ZOOM OUT, ELIMINAR
            contextmenu_items = [
                {
                    text: 'Centrar aquí',
                    classname: 'bold',
                    icon: 'img/center.png',
                    callback: center
                },
                {
                    text: 'Crear inmueble',
                    classname: 'bold',
                    icon: 'img/create_icono_02.png',
                    callback: function (obj)
                    {
                        var coord = feature.getGeometry().getCoordinates();

                        //alert(coord[1]);
                        var coordenadas = coord;//;obj.coordinate;
                        var view = map.getView();
                        var viewResolution = view.getResolution();
                        var source = capa_base.getSource();
                        posicion_x = coordenadas[0]; //console.log('rrrrrrrrrrrrrr'+posicion_x);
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

                        n = href_cadena.indexOf("nombre_otb=");
                        href_cadena = href_cadena.replace("nombre_otb=", "nombre_otb=" + datos_co.nombre_otb);// aca debemos mandar las variables de posicion, zona, etc...

                        n = href_cadena.indexOf("manzano=");
                        href_cadena = href_cadena.replace("manzano=", "manzano=" + datos_pre.manzana);// aca debemos mandar las variables de posicion, zona, etc...

                        n = href_cadena.indexOf("codigo_catastral=");
                        href_cadena = href_cadena.replace("codigo_catastral=", "codigo_catastral=" + datos_pre.codigo_catastral);// aca debemos mandar las variables de posicion, zona, etc...

                        // alert(href_cadena);
                        document.getElementById(vista).href = href_cadena;
                        document.getElementById(vista).click();
                    }
                }, {
                    text: 'Eliminar',
                    classname: 'bold',
                    icon: 'img/eliminar.png',
                    callback: function () {
                        removeSelectedFeature();
                    }
                }
            ];
        }
    } else {

        contextmenu_items = [
            {
                text: 'Centrar aquí',
                classname: 'bold',
                icon: 'img/center.png',
                callback: center
            },
            {
                text: 'Crear marcador',
                icon: 'img/agregar.png',
                callback: function (obj) {

                    var icono = "img/pre_marcador.png";
                    var iconFeature = new ol.Feature({geometry: new ol.geom.Point(obj.coordinate)});
                    var iconStyle = [new ol.style.Style({
                            image: new ol.style.Icon(({
                                anchor: [0.5, 0.85],
                                anchorXUnits: 'fraction',
                                anchorYUnits: 'fraction',
                                rotateWithView: false,
                                scale: 1,
                                src: icono
                            }))
                        })
                    ];
                    iconFeature.setStyle(iconStyle);
                    iconFeature.set('posicion_marcador', 'posicion_marcador');
                    //features_aux = vectorSource.getFeatures();

                    // eliminar marcador
                    removeSelectedFeature();

                    //Añadir marcador
                    vectorSource.addFeature(iconFeature);
                    vectorLayer = new ol.layer.Vector({
                        source: vectorSource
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
                        $('#registrar_coord_s').val(posicion_y); //alert(posicion_x);
                        $('#registrar_coord_e').val(posicion_x);

                        

                        source = capa_limites.getSource();
                        datos_cl = HallarDatosCapaLimites(view, viewResolution, source, coordenadas);

                        source = capa_vias.getSource();
                        datos_cv = HallarDatosCapaVias(view, viewResolution, source, coordenadas);

                        sourceOtb = capa_otbs.getSource();
                        datos_co = HallarDatosOtbs(view, viewResolution, sourceOtb, coordenadas);
                       
                        
                        source = capa_predios.getSource();
                        datos_pre = HallarDatosCapaPredios(view, viewResolution, source, coordenadas);
                       //console.log("datos_pre"+datos_pre);
                    }, iconFeature);
                    // fin del proceso drag and drop

                    // Funcion remove layer mapa
                    removeLayersMap();

                    posicion_x = iconFeature.getGeometry().getCoordinates()[0];
                    posicion_y = iconFeature.getGeometry().getCoordinates()[1];                   
                      $('#x').val(posicion_y);
                      $('#y').val(posicion_x);


                    map.addLayer(vectorLayer);

                    map.addInteraction(dragInteraction);
                    var view = map.getView();
                    var viewResolution = view.getResolution();
                    var source = capa_limites.getSource();
                    datos_cl = HallarDatosCapaLimites(view, viewResolution, source, obj.coordinate);
                    source = capa_vias.getSource();
                    datos_cv = HallarDatosCapaVias(view, viewResolution, source, obj.coordinate);

                    sourceOtb = capa_otbs.getSource();
                    datos_co = HallarDatosOtbs(view, viewResolution, sourceOtb, obj.coordinate);
                    // datos otb

                    source = capa_predios.getSource();
                    datos_pre = HallarDatosCapaPredios(view, viewResolution, source, obj.coordinate);
                }
            },
            '-' // this is a separator
        ];
    }
    return (contextmenu_items);
}

//funciones 
function getCookie(name)
{
    var value = "; " + document.cookie;
    var parts = value.split("; " + name + "=");
    if (parts.length == 2)
        return parts.pop().split(";").shift();
}
// Funcion creada el 16julio2019 - verifica si las capas existen y elimina al resto
function removeLayersMap() {

    map.getLayers().forEach(function (layer, i) {

        if (layer.get('name') !== 'base_catastro' && layer.get('name') !== 'capa_limites' &&
                layer.get('name') !== 'capa_vias' && layer.get('name') !== 'capa_manzanas' &&
                layer.get('name') !== 'capa_predios'  && layer.get('name') !== 'capa_otbs'  && 
                layer.get('name') !== 'capa_otb')
        {
            map.removeLayer(layer);
        }
    });
}

// Funcion para eliminar el marcador
function removeSelectedFeature() {
    var features = vectorSource.getFeatures();
    if (features != null && features.length > 0) {
        for (x in features) {
            codigo_feature = features[x].get('posicion_marcador');
            if (codigo_feature == 'posicion_marcador')
            {
                vectorSource.removeFeature(features[x]);
                break;
            }
        }
    }
}
/*
function addMarker(x,y){

var coordinate=[x,y];
  var icono = "img/pre_marcador.png";
                    var iconFeature = new ol.Feature({geometry: new ol.geom.Point(coordinate)});
                    var iconStyle = [new ol.style.Style({
                            image: new ol.style.Icon(({
                                anchor: [0.5, 0.85],
                                anchorXUnits: 'fraction',
                                anchorYUnits: 'fraction',
                                rotateWithView: false,
                                scale: 1,
                                src: icono
                            }))
                        })
                    ];
                    iconFeature.setStyle(iconStyle);
                    iconFeature.set('posicion_marcador', 'posicion_marcador');
                    //features_aux = vectorSource.getFeatures();

                    // eliminar marcador
                    removeSelectedFeature();

                    //Añadir marcador
                    vectorSource.addFeature(iconFeature);
                    vectorLayer = new ol.layer.Vector({
                        source: vectorSource
                    });

                 
                    map.addLayer(vectorLayer);

                  

}*/
/*

var PETA={
petaSaya: null,
layerVector:null,
main: function(){
this._membuatPeta();
},
_membuatPeta:function(){
this.petaSaya=new ol.Map({
target:'peta',
layers:[
new ol.layer.Tile({
    source: new ol.source.OMS(),
    }),
    this.layerVector,
],
view: new ol.View({
        center:ol.proj.transform([ 8.07432e+06 , 800467], 'EPSG:32719'),
        zoom:13
    })
});
},
_membuatPeta:function(){
var marker, styleMarker, sourceVector;
marker = new ol.Feature({
    geometry: new ol.geom.Point[ol.proj.transform([ 8.07432e+06 , 800467],'EPSG:32719')],
    name:'marker',
    });
styleMarker=new ol.style.Style({
    image: new ol.style.Icon({
    scale: .1,
    src: 'images/marker.png',
    anchor:[.5, .5],
    }),
   });
sourceVector= new ol.source.Vector();
this.layerVector =new ol.layer.Vector({
source: sourceVector,
});
marker.setStyle(styleMarker);
sourceVector.addFeature([marker]);
},
}
PETA.main();  /* 8.07432e+06 , 800467*/

/*****/
/*function graficar(x, y){
        var marker, styleMarker, sourceVector;
            marker = new ol.Feature({
            geometry: new ol.geom.Point[ol.proj.transform([x, y])],
             name:'marker',
    });
    styleMarker=new ol.style.Style
    ({
        image: new ol.style.Icon
            ({
                scale: .1,
                src: 'img/pre_marcador.png',
                anchor:[.5, .5],
            }),
   });
    sourceVector= new ol.source.Vector();
    this.layerVector =new ol.layer.Vector
    ({
        source: sourceVector,
    });
marker.setStyle(styleMarker);
sourceVector.addFeature([marker]);
}

/*****/