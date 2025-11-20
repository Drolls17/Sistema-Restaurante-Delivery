<?php 
// Este archivo es el archivo principal de la aplicación
// Gestiona la ruta y el controlador basado en la URL solicitada

class App {
    // Inicializar un controlador por defecto
    protected $controller = 'PublicoController';
    // Inicializar el método por defecto
    protected $method = 'index';
    // Inicializar los parámetros
    protected $params = [];

    // Constructor de la clase App
    public function __construct() {
        // Obtener los componentes o partes de la URL solicitada
        $url = $this->parseUrl(); // devuelve un array
        //var_dump($url);
        // Importar el archiuvo de rutas 'routes.php'
        require_once '../app/routes.php';
        // Revisar si la primera parte de la URL existe en el array devuelto por parseUrl()
        if (isset($url[0])) {
            // Establecer la primera parte de la URL como la ruta
            $ruta = $url[0];
        }
        // Revisar si la segunda parte de la URL existe en el array devuelto por parseUrl()
        if (isset($url[1])) {
            // Agregar la segunda parte de la URL a la ruta
            $ruta = "$url[0]/$url[1]";
        }
        // Revisar si la ruta existe en el array de rutas
        if (isset($rutas[$ruta])) {
            // Se establece el controlador basado en la ruta
            $this->controller = $rutas[$ruta]['controller'];
            //var_dump($this->controller);
            // Se establece el método basado en la ruta
            $this->method = $rutas[$ruta]['method'];
            //var_dump($this->method);
            // Se establecen los parámetros basados en la ruta
            $this->params = array_slice($url, 2);
            //var_dump($this->params);
        }
        else {
            // Si no se encuentra la ruta en el array de rutas, mostramos error
            echo '404 - No encontrado.';
            return; // se termina la ejecución del script
        }
        // Se incluye el archivo del controlador
        require_once "../app/controllers/{$this->controller}.php"; // usando interpolacion
        // Crear un nuevo objeto de la clase del controlador
        $this->controller = new $this->controller;
        // Llamar al método del controlador con los parámetros
        call_user_func_array([$this->controller, $this->method], $this->params);
        // ------------------------------------------------
        // call_user_func_array() se usa para llamar a una función con un array de argumentos
        // estos argumentos se pasan a dicha funcion 
        // Ej.: call_user_func_array([LibroController, actualizarLibro], [$id]);
        // Esto llama al método actualizarLibro($id) con el parámetro $id en la clase LibroController 
        // ------------------------------------------------
    }
    //
    private function parseUrl(): array {
        // Revisa si el parámetro 'url' existe en la solicitud GET
        // el archivo .htaccess se encarga de procesar la URL.
        if (isset($_GET['url'])) {
            $separador = '/';
            $cadenaUrl = filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL);
            // Limpiar la URL quitando los separadores '/'
            // aplicando FILTER_SANITIZE_URL y agregandolo a un array
            return explode($separador, $cadenaUrl);
        }
        // Si no se encuentra el parámetro 'url', se devuelve un array con un string vacio
        return [''];
    }
}