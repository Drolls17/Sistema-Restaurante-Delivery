<?php

use LDAP\Result;
require_once __DIR__ . '/../core/Controller.php';
class EmpleadoController extends Controller {

    public function pasarID(): array{
        $id = intval($_POST['id']);
        $modelo= $this->loadModel('Empleado');
        return $modelo->obtenerEmpleadoPorId($id);
    }

    public function actualizarEmpleado(){
        try {
            $idEmpleado = intval($_POST['id_emp']) ?? 0;
            $nombreEmpleado = $_POST['nombre'] ?? 'gay';
            $dniEmpleado = $_POST['dni'] ?? '';
            $telefonoEmpleado = $_POST['telf'] ?? '';
            $apellidoPaterno = $_POST['apellido1'] ?? '';
            $apellidoMaterno = $_POST['apellido2'] ?? '';
            $usuario = $_POST['user'] ?? '';
            $clave=$_POST['clave'];
            $rolEmpleado = intval($_POST['rol']) ?? 1;
            $employeeModel = $this->loadModel('Empleado');
            $employeeModel->actualizarEmpleado($idEmpleado, $nombreEmpleado, $apellidoPaterno, $apellidoMaterno, $dniEmpleado, $telefonoEmpleado, $usuario, $rolEmpleado, $clave);

            echo "<script>alert('Empleado actualizado exitosamente.');window.location.href='index.php?url=empleados';</script>";
        }
         catch (Exception $e) {
            // Manejo de errores
            echo "<script>alert('Error al actualizar el empleado.');window.location.href='index.php?url=empleados';</script>" . $e->getMessage();
        }
    }



    public function nuevoEmpleado(){
        try {
            $nombreEmpleado = $_POST['nombre'] ?? '';
            $dniEmpleado = $_POST['dni'] ?? '';
            $telefonoEmpleado = $_POST['telf'] ?? '';
            $apellidoPaterno = $_POST['apellido1'] ?? '';
            $apellidoMaterno = $_POST['apellido2'] ?? '';
            $usuario = $_POST['user'] ?? '';
            $fechaIngreso = $_POST['fecha'] ?? date('Y-m-d');
            $rolEmpleado = intval($_POST['rol']) ?? 1;
            $clave=password_hash($_POST['clave'],PASSWORD_DEFAULT);
            $employeeModel = $this->loadModel('Empleado');
         // Asumiendo un valor por defecto
            $employeeModel->agregarEmpleado($nombreEmpleado, $apellidoPaterno, $apellidoMaterno, $dniEmpleado, $telefonoEmpleado, $usuario, $fechaIngreso, $rolEmpleado, $clave);
            echo "<script>alert('Empleado agregado exitosamente.');window.location.href='index.php?url=empleados';</script>";
        }
         catch (Exception $e) {
            // Manejo de errores
            echo "<script>alert('Empleado agregado exitosamente.');window.location.href='index.php?url=empleados';</script>" . $e->getMessage();
        }

    }
    public function index() {
        $empleadoModel = $this->loadModel('Empleado');
        $empleados=$empleadoModel->obtenerTodosLosEmpleados();
        $this->renderAdminView('Admin/Empleados/empleados', ['empleados'=>$empleados], 'Panel de Empleados');
    }

    public function actualizar() {
        $modelo=$this->loadModel('Rol');
        $roles=$modelo->obtenerTodosLosRoles();
        $this->renderAdminView('Admin/Empleados/actualizarEmpleado', ['roles'=>$roles], 'Actualizar Empleado');
    }

    public function agregar() {
         $modelo=$this->loadModel('Rol');
        $roles=$modelo->obtenerTodosLosRoles();
        $this->renderAdminView('Admin/Empleados/agregarEmpleado', ['roles' => $roles], 'Agregar Empleado');
    }

    public function busquedaEmpleado()   {
        header("Content-Type: application/json");
        $raw = file_get_contents("php://input");
        $data = json_decode($raw, true);
        if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['error' => 'JSON inválido']);
            exit;
        }
        $busqueda = $data['busqueda'] ?? '';
        $modelo = $this->loadModel('Empleado');
        $result = $modelo->buscarEmpleado($busqueda);
        echo json_encode($result);
        exit;
    }
}