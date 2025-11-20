<?php
class TipoPedidoController extends Controller{

    public function actualizarTipoPedido(){
        try {
            $id=$_POST['id_tipo_pedido'];
            $descripcion_tipo_pedido=$_POST['desc'];
            $referencia=$_POST['ref'];
            $modelo=$this->loadModel('TipoPedido');
            $modelo->actualizarMesa($descripcion_tipo_pedido, $id, $referencia);
            echo "<script>alert('Exito');window.location.href='index.php?url=tipoPedido';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error');window.location.href='index.php?url=tipoPedido';</script>";
        }
    }

    public function agregarTipoPedido(){
        try {
            $descripcion_tipo_pedido=$_POST['desc'];
            $estado=1;
            $referencia=$_POST['ref'];
            $modelo=$this->loadModel('TipoPedido');
            $modelo->agregarMesa($descripcion_tipo_pedido, $estado, $referencia);
            echo "<script>alert('Exito');window.location.href='index.php?url=tipoPedido';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error');window.location.href='index.php?url=tipoPedido';</script>";
        }
    }
    public function cambioEstado(){
        try {
            $id=$_POST['id'];
            $estado=$_POST['estado'];
            $modelo=$this->loadModel('TipoPedido');
            $modelo->cambioEstado($id, $estado);
            echo "<script>alert('Exito');window.location.href='index.php?url=tipoPedido';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error');window.location.href='index.php?url=tipoPedido';</script>";
        }
    }
    public function index(){
        $modelo = $this->loadModel('TipoPedido');
        $tipos=$modelo->obtenerTodasTipoPedidos();
        $this->renderAdminView('Admin/TipoPedidos/tipoPedidos', ['tipos'=>$tipos], 'Tipos de Pedidos');
    }

    public function actualizar(){
        $id=$_POST['id'] ?? $_GET['id'];
        $modelo = $this->loadModel('TipoPedido');
        $tiposAnt=$modelo->obtenerMesaPorId($id);
        $this->renderAdminView('Admin/TipoPedidos/actualizarTipoPedidos', $tiposAnt, 'Actualizar Tipo de Pedidos');
    }

    public function agregar(){
        $this->renderAdminView('Admin/TipoPedidos/agregarTipoPedidos', [], 'Agregar Tipo de Pedido');
    }
}