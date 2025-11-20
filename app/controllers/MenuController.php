<?php
require_once '../app/core/Controller.php';
require_once '../app/models/Producto.php';

class MenuController extends Controller {

    public function index(): void {
        $title = "Menú";

    $productoModel = new Producto();
    $tipos = $productoModel->obtenerTodosLosTiposProductos();

    $categorias = [];
    foreach ($tipos as $tipo) {
    $categorias[$tipo['nombre_tipo_producto']] =
        $productoModel->obtenerProductosDisponiblesPorCategoria($tipo['id_tipo_producto']);
}


    $data = [
        'categorias' => $categorias
    ];

    $this->renderView('Publico/menu', $data, $title);
    }
}
