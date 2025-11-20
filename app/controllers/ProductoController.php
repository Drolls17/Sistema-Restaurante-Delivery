<?php
use LDAP\Result;
require_once __DIR__ . '/../core/Controller.php';
class ProductoController extends Controller {

    public function cargarCategorias() : array {
        $modelo=$this->loadModel('Producto');
        return $modelo->obtenerTodosLosTiposProductos();
    }
    public function paraIdProducto(): array{
        $id=$_POST['id'];
        $productoModel=$this->loadModel('Producto');
        return $productoModel->obtenerProductoId($id);
    }
    public function actualizarProducto(){
        try {
            $id=$_POST['id_prod'];
            $nombre=$_POST['nombre'];
            $descripción=$_POST['desc'];
            $precio=$_POST['price'];
            $imagen=$_POST['img'];
            $tipo=intval($_POST['tipo']);
            $updateProd=$this->loadModel('Producto');
            $updateProd->actualizarProducto($id, $nombre, $descripción, $precio, $imagen, $tipo);
            echo "<script>alert('Producto actualizado exitosamente.');window.location.href='index.php?url=productos';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al actualizar producto');window.location.href='index.php?url=productos';</script>";
        }
    }
    public function deshabilitar(){
        try {
            $id = $_POST['id'];
            $productoModel=$this->loadModel('Producto');
            $productoModel->deshabilitarProducto($id);
            echo "<script>alert('Producto deshabilitado exitosamente');window.location.href='index.php?url=productos';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al dehabilitar');window.location.href='index.php?url=productos';</script>";
        }
    }

    public function habilitar(){
        try {
            $id = $_POST['id'];
            $productoModel=$this->loadModel('Producto');
            $productoModel->habilitarProducto($id);
            echo "<script>alert('Producto habilitado exitosamente');window.location.href='index.php?url=productos';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al habilitar');window.location.href='index.php?url=productos';</script>";
        }
    }

    public function agregarProducto(){
        try{
        $nombre=$_POST['nombre'];
        $descripción=$_POST['desc'];
        $precio=$_POST['price'];
        $estado=1;
        $imagen=$_POST['img'];
        $tipo=intval($_POST['categ']) ?? 1;
        $nuevoProducto=$this->loadModel('Producto');
        $nuevoProducto->agregarProductos($nombre, $descripción, $precio, $estado, $imagen, $tipo);
        echo "<script>alert('Producto añadido exitosamente.');window.location.href='index.php?url=productos';</script>";
        }
        catch(Exception $e){
        echo "<script>alert('Error al añadir producto.');window.location.href='index.php?url=productos';</script>" . $e->getMessage();
        }
    }
    public function index() {
        $id_tipo=$_GET['categoria'] ?? null;
        $productoModel=$this->loadModel('Producto');
        if($id_tipo){
            $productosGod=$productoModel->filtroPorCategoria($id_tipo);
        } elseif($id_tipo==null) {
            $productosGod=$productoModel->obtenerTodosLosProductos();
        }
        $this->renderAdminView('Admin/Productos/productos', ['productos'=>$productosGod], 'Panel de Productos');
    }
    public function actualizar(){
        $productoModel=$this->loadModel('Producto');
        $tipoproducto=$productoModel->obtenerTodosLosTiposProductos();
        $this->renderAdminView('Admin/Productos/actualizarProducto', ['productos'=>$tipoproducto], 'Actualizar producto');
    }
    public function agregar(){
        $productoModel=$this->loadModel('Producto');
        $tipoproducto=$productoModel->obtenerTodosLosTiposProductos();
        $this->renderAdminView('Admin/Productos/agregarProducto', ['productos'=>$tipoproducto], 'Agregar productos');
    }
    public function agregarCombo(){
        $this->renderAdminView('Admin/Combos/agregarCombo', [], 'Agregar Combo');
    }
}