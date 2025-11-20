<?php 
/* 
 * Esta clase contiene los metodos que se heredan de otros controladores 
 * para que se puedan renderizar vistas y cargar modelos.
 */
class Controller {
    // Método para cargar un modelo
    // Toma el nombre del modelo como argumento
    // Carga el modelo correspondiente d ela ubicacion (carpeta 'models')
    protected function loadModel($model): object 
    {
        // require_once asegura que el archivo se cargue solo una vez
        // Si el archivo ya estaba cargado, no se volverá a cargar
        // Incluye el archivo del modelo.
        //require_once '../app/models/' . $model . '.php'; // concatenacion
        require_once "../app/models/$model.php"; // interpolacion
        // Crea una nueva instancia del modelo y se devuelve el objeto
        return new $model;
    }
    // Método para renderizar una vista
    // Toma la ruta de la vista, un array de datos y un título como argumentos.
    protected function renderView($ruta, $data = [], $title = "App Restaurante"): void
    {
        // Extrae los datos del array como variables individuales.
        extract($data);

        require_once "../app/views/layout.php";
    }

    protected function renderAdminView($ruta, $data = [], $title = "App Restaurante - Admin"): void
    {
        // Extrae los datos del array como variables individuales.
        extract($data);

        require_once "../app/views/layoutAdmin.php";
    }

    protected function renderLoginView($ruta, $data = [], $title= "App Restaurante - Inicio de Sesión"){
        extract($data);

        require_once "../app/views/layoutLogin.php";
    }
}