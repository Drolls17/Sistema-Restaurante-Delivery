<?php
class MetodoPagoController extends Controller{

    public function agregarPago(){
        try {
            $descripcion_metodo_pago=$_POST['desc'];
            $referencia=$_POST['ref'];
            $estado=1;
            $modelo=$this->loadModel('MetodoPago');
            $modelo->agregarMetodoPago($descripcion_metodo_pago, $referencia, $estado);
            echo "<script>alert('Exito al agregar');window.location.href='index.php?url=metodoPago';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al agregar');window.location.href='index.php?url=metodoPago';</script>";
        }
    }

    public function actualizarElemento(){
        try {
            $id=$_POST['id_tipo_pago'];
            $descripcion_metodo_pago=$_POST['desc'];
            $referencia=$_POST['ref'];
            $modelo=$this->loadModel('MetodoPago');
            $modelo->actualizarMetodoPago($descripcion_metodo_pago, $id, $referencia);
            echo "<script>alert('Exito al actualizar');window.location.href='index.php?url=metodoPago';</script>";
        }
        catch (Exception $e) {
            //throw $th;
            echo "<script>alert('Error al actualizar');window.location.href='index.php?url=metodoPago';</script>";
        }
    }

    public function actualizar(){
        $id=$_POST['id'] ?? $_GET['id'] ;
        $modelo=$this->loadModel('MetodoPago');
        $metodoAnt=$modelo->obtenerMesaPorId($id);
        $this->renderAdminView('Admin/MetodoPago/actualizarMetodoPago', $metodoAnt, 'Actualizar metodo de pago');
    }

    public function cambioEstado(){
        try {
            $id=$_POST['id'];
            $estado=$_POST['estado'];
            $modelo=$this->loadModel('MetodoPago');
            $modelo->habilitarMetodo($id, $estado);
            echo "<script>alert('Exito');window.location.href='index.php?url=metodoPago';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error');window.location.href='index.php?url=metodoPago';</script>";
        }
    }
    public function index(){
        $modelo=$this->loadModel('MetodoPago');
        $metodos=$modelo->obtenerTodosMetodosPago();
        $this->renderAdminView('Admin/MetodoPago/metodoPago', ['pagos'=>$metodos], 'Metodos de Pago');
    }

    public function agregar(){
        $this->renderAdminView('Admin/MetodoPago/agregarMétodoPago', [], 'Agregar Metodo de Pago');
    }
}