<?php
class NumMesaController extends Controller{

    public function agregarMesa(){
        try {
            $numero=$_POST['num'];
            $estado=1;
            $modelo=$this->loadModel('NumMesa');
            $modelo->agregarMesa($numero, $estado);
            echo "<script>alert('Exito al agregar');window.location.href='index.php?url=numMesa';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al agregar');window.location.href='index.php?url=numMesa';</script>";
        }
    }

    public function actualizarMesa(){
        try {
            $id=$_POST['id_mesa'];
            $numero=$_POST['num'];
            $modelo=$this->loadModel('NumMesa');
            $modelo->actualizarMesa($numero, $id);
            echo "<script>alert('Exito al actualizar');window.location.href='index.php?url=numMesa';</script>";
        }
        catch (Exception $e) {
            //throw $th;
            echo "<script>alert('Error al actualizar');window.location.href='index.php?url=numMesa';</script>";
        }
    }

    public function actualizar(){
        $id=$_POST['id'] ?? $_GET['id'] ;
        $modelo=$this->loadModel('NumMesa');
        $metodoAnt=$modelo->obtenerMesaPorId($id);
        $this->renderAdminView('Admin/NumeroMesa/actualizarMesa', $metodoAnt, 'Actualizar Mesa');
    }

    public function cambioEstado(){
        try {
            $id=$_POST['id'];
            $estado=$_POST['estado'];
            $modelo=$this->loadModel('NumMesa');
            $modelo->habilitarMesa($id, $estado);
            echo "<script>alert('Exito');window.location.href='index.php?url=numMesa';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error');window.location.href='index.php?url=numMesa';</script>";
        }
    }
    public function index(){
        $modelo=$this->loadModel('NumMesa');
        $metodos=$modelo->obtenerTodosMesas();
        $this->renderAdminView('Admin/NumeroMesa/numMesa', ['mesas'=>$metodos], 'Mesas');
    }

    public function agregar(){
        $this->renderAdminView('Admin/NumeroMesa/agregarMesa', [], 'Agregar Mesas');
    }
}