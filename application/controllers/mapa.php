<?php 
class Mapas extends CI_Controller
{
     
    function __construct()
    {
        parent::__construct();
        $this -> load -> helper(array('form', 'url'));        
        //Carga helper de formulario y de url para toda la clase
    }
     
    public function index()
    {
        $data = array();
        $this -> load -> library('pagination'); // Para paginar resultados
        $this -> load -> model('mapa'); // modelo mapa
 
        $per_page = 5;
        $data['marcasTotal'] = $this -> mapa -> cuentaMarcas();
         
                $total = $this -> mapa -> cuentaMarcas();
         
        if($total >= 1)
        {
            $resMarcas = $this -> mapa -> marcasQuery($per_page, (int)$this -> uri -> segment(3)); // Query para el listado de marcas
            $marcas = array();
            foreach($resMarcas AS $gmarker) // Los resultados van a un arreglo que permitirá manejar mucho más fácil en  la vista los datos obtenidos.
            {
                $marcas[] = array(
                'idMarca' => $gmarker -> id,
                'nombreMarca' => $gmarker -> nombre,
                'direccionMarca' => $gmarker -> direccion,
                'latMarca' => $gmarker -> lat,
                'lngMarca' => $gmarker -> lng,
                'tipoMarca' => $gmarker -> tipo,
                'imagenMarca' => $gmarker -> imagen     
                );
            }
             
            $config['base_url'] = 'index/';
                        $config['total_rows'] = $total;
                        $config['per_page'] = $per_page;
  
                        $this -> pagination -> initialize($config);
             
                        $data['conMarcas'] = 'Existen ' . $total . 'marcas registradas en base de datos.';
                        $data['sinMarcas']  = '';
        }
        else
        {
            $data['sinMarcas']  = 'Actualmente no existen temas registrados.';
            $data['conMarcas'] = '';
        }
        $data['marcas'] = $marcas;
        $this -> load -> view('mapa', $data);
    }
}

?>