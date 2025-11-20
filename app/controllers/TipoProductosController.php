<?php
class TipoProductosController extends Controller{

    public function actualizarTipo(){
        try {
            $id=$_POST['id_tipo_prod'];
            $nombre=$_POST['nombre'];
            $referencia=$_POST['img'];
            $descripción=$_POST['desc'];
            $modelo=$this->loadModel('TipoProducto');
            $modelo->actualizarTipo($id, $nombre, $referencia, $descripción);
            echo "<script>alert('Tipo actualizado exitosamente');window.location.href='index.php?url=tipoProductos';</script>";
        } 
        catch (Exception $e) {
            //throw $th;
            echo "<script>alert('Error al actualizar');window.location.href='index.php?url=tipoProductos';</script>";
        }
    }

    public function obtenerPorID(): array  {
        $id=$_POST['id'];
        $modelo=$this->loadModel('TipoProducto');
        return $modelo->obtenerTipoPorId($id);
    }

    public function deshabilitar(){
        try {
            $id=$_POST['id'];
            $modelo=$this->loadModel('TipoProducto');
            $modelo->deshabilitarTipo($id);
            echo "<script>alert('Tipo deshabilitado exitosamente');window.location.href='index.php?url=tipoProductos';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error al deshabilitar');window.location.href='index.php?url=tipoProductos';</script>";
        }
    }

    public function habilitar(){
        try {
            $id=$_POST['id'];
            $modelo=$this->loadModel('TipoProducto');
            $modelo->habilitarTipo($id);
            echo "<script>alert('Tipo habilitado exitosamente');window.location.href='index.php?url=tipoProductos';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error al habilitar');window.location.href='index.php?url=tipoProductos';</script>";
        }
    }

    public function agregarTipoProducto(){
        try {
            $nombre=$_POST['nombre'];
            $descripcion=$_POST['descTipo'];
            $referencia=$_POST['imgTipo'];
            $estado=1;
            $tipoModelo=$this->loadModel('TipoProducto');
            $tipoModelo->agregarTipoProducto($nombre, $referencia, $descripcion, $estado);
            echo "<script>alert('Tipo de producto registrado exitosamente');window.location.href='index.php?url=tipoProductos';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error al registrar tipo de producto');window.location.href='index.php?url=tipoProductos';</script>";
        }
    }

    public function index(){
        $tipoModel=$this->loadModel('TipoProducto');
        $tipos=$tipoModel->obtenerTiposProductos();
        $this->renderAdminView('Admin/TipoProductos/tipoProductos', ['tipos'=>$tipos], 'Gestión de Categorias');
    }

    public function agregar(){
        $this->renderAdminView('Admin/TipoProductos/agregarTipoProducto', [], 'Agregar Tipo de Producto');
    }

    public function actualizar(){
        $this->renderAdminView('Admin/TipoProductos/actualizarTipoProducto', [], 'Actualizar Tipo de Producto');
    }

}