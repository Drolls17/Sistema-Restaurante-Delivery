<?php
use LDAP\Result;
require_once __DIR__ . '/../core/Controller.php';
class ComboController extends Controller {
    public function paraIdCombo(): array{
        $id=$_POST['id_combo'];
        $ComboModel=$this->loadModel('Combo');
        return $ComboModel->obtenerComboPorId($id);
    }
    public function obtenerProductosDelCombo(): array {
        $id=$_POST['id_combo'];
        $ComboModel = $this->loadModel('Combo');
        return $ComboModel->obtenerProductoComboPorId($id);
    }

    public function actualizarCombo(){
        try {
            $id=$_POST['id_combo'];
            $nombre=$_POST['nombre'];
            $descripción=$_POST['desc'];
            $precio=$_POST['price'];
            $cantidades = $_POST['cantidades'] ?? [];
            $updateCombo=$this->loadModel('Combo');
            $updateCombo->actualizarCombo($id, $nombre, $descripción, $precio);
            $updateCombo->eliminarProductosDeCombo($id);
            foreach ($cantidades as $id_producto => $cantidad) {
            $updateCombo->agregarProductoCombo($id, $id_producto, $cantidad);
            }
            echo "<script>alert('Combo actualizado exitosamente.');window.location.href='index.php?url=combos';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al actualizar Combo');window.location.href='index.php?url=combos';</script>";
        }
    }
    public function deshabilitar(){
        try {
            $id = $_POST['id'];
            $ComboModel=$this->loadModel('Combo');
            $ComboModel->desactivarCombo($id);
            echo "<script>alert('Combo deshabilitado exitosamente');window.location.href='index.php?url=combos';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Error al dehabilitar');window.location.href='index.php?url=combos';</script>";
        }
    }
    public function agregarCombo(){
        try{
        $nombre=$_POST['nombre'];
        $descripción=$_POST['desc'];
        $precio=$_POST['price'];
        $cantidades = $_POST['cantidades'] ?? [];
        $nuevoCombo=$this->loadModel('Combo');
        $nuevoCombo->agregarCombo($nombre, $descripción, $precio, 1);
        $id_combo = $nuevoCombo->getLastInsertId();
        foreach ($cantidades as $id_producto => $cantidad) {
            $nuevoCombo->agregarProductoCombo($id_combo, $id_producto, $cantidad);
        }
        echo "<script>alert('Combo añadido exitosamente.');window.location.href='index.php?url=combos';</script>";
        }
        catch(Exception $e){
        echo "<script>alert('Error al añadir Combo.');window.location.href='index.php?url=combos';</script>" . $e->getMessage();
        }
    }
    public function index() {
        $ComboModel=$this->loadModel('Combo');
        $CombosGod=$ComboModel->obtenerTodosLosCombos();
        $this->renderAdminView('Admin/Combos/combos', ['combos'=>$CombosGod], 'Panel de Combos');
    }
    public function actualizar(){
        $id =$_POST['id_combo'];
        if (!$id) {
            echo "<script>alert('ID de combo no recibido');window.location.href='index.php?url=combos';</script>";
            return;
        }
        $ComboModel=$this->loadModel('Combo');
        $productoModel=$this->loadModel('Producto');
        $comboData = $ComboModel->obtenerComboPorId($id);
        $productoscombo=$ComboModel->obtenerProductoComboPorId($id);
        $productosGod=$productoModel->obtenerTodosLosProductos();
        $this->renderAdminView('Admin/Combos/actualizarCombo', ['combo' => $comboData,'productos'=>$productosGod, 'productoscombos'=>$productoscombo], 'Actualizar Combo');
    }
    public function agregar(){
        $productoModel=$this->loadModel('Producto');
        $productosGod=$productoModel->obtenerTodosLosProductos();
        $this->renderAdminView('Admin/Combos/agregarCombo', ['productos'=>$productosGod], 'Agregar Combo');
    }
    public function mostrar()
    {
        $ComboModel = $this->loadModel('Combo');
        $combos = $ComboModel->obtenerCombosDisponibles();

        $this->renderView('Publico/Combos', [
            'combos' => $combos
        ], 'Combos disponibles');
    }
    public function getComboAjax()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(null);
            return;
        }

        $ComboModel = $this->loadModel("Combo");
        $combo = $ComboModel->obtenerComboPorId($id);
        $productos = $ComboModel->obtenerProductosComboPublico($id);

        echo json_encode([
            "combo" => $combo,
            "productos" => $productos
        ]);
    }

}