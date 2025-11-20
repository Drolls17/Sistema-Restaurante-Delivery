<?php
class RolController extends Controller{

    public function deshabilitarRol()  {
        try {
            $id=$_POST['id'];
            $modelo=$this->loadModel('Rol');
            $modelo->deshabilitarRol($id);
            echo "<script>alert('Rol deshabilitado exitosamente.');window.location.href='index.php?url=roles';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error al deshabilitar rol');window.location.href='index.php?url=roles';</script>";
        }
    }

    public function habilitarRol()  {
        try {
            $id=$_POST['id'];
            $modelo=$this->loadModel('Rol');
            $modelo->habilitarRol($id);
            echo "<script>alert('Rol habilitado exitosamente.');window.location.href='index.php?url=roles';</script>";
        } 
        catch (Exception $e) {
            echo "<script>alert('Error al habilitar rol');window.location.href='index.php?url=roles';</script>";
        }
    }

    public function obtenerPorId(): array{
        $id=$_POST['id'];
        $modelo=$this->loadModel('Rol');
        return $modelo->obtenerRolPorId($id);
    }

    public function agregarRol(){
        try {
            $nombre=$_POST['nombre'];
            $descripcion=$_POST['desc'];
            $estado=1;
            $modelo=$this->loadModel('Rol');
            $modelo->agregarRol($nombre, $descripcion, $estado);
            echo "<script>alert('Rol registrado exitosamente.');window.location.href='index.php?url=roles';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al registrar rol');window.location.href='index.php?url=roles';</script>";
        }
    }

    public function actualizarRol(){
        try {
            $id=$_POST['id_rol'];
            $nombre=$_POST['nombre'];
            $descripcion=$_POST['desc'];
            $modelo=$this->loadModel('Rol');
            $modelo->actualizarRol($id, $nombre, $descripcion);
            echo "<script>alert('Rol actualizado exitosamente.');window.location.href='index.php?url=roles';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al actualizar');window.location.href='index.php?url=roles';</script>";
        }
    }

    public function actualizar()  {
        $this->renderAdminView('Admin/Roles/actualizarRoles', [], 'Actualizar Rol');
    }

    public function agregar(){
        $this->renderAdminView('Admin/Roles/agregarRoles', [], 'Agregar Rol');
    }
    public function index(){
        $modelo=$this->loadModel('Rol');
        $roles=$modelo->obtenerTodosLosRoles();
        $this->renderAdminView('Admin/Roles/roles', ['roles'=>$roles], 'Gestión de Roles');
    }
}