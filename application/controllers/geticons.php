<?php
require('ClaseBaseDatos.php');
$mibd= new BaseDatos('localhost','geoserver','geoserverVivaBolivia77','bienes_inmuebles');
//echo("ssss");

$json_string=$mibd->DevuelveIconos();

echo ($json_string);
 
?>