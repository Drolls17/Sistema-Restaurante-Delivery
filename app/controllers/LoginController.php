<?php
require_once '../app/core/Controller.php';
require_once '../app/models/Empleado.php';

class LoginController extends Controller
{
    public function crearUsuario(){
        $this->renderLoginView('loginRegistro', [], 'Registro de usuario');
    }
    // Muestra el formulario de login
    public function index()
    {
        $this->renderLoginView("loginInicio", [], 'Inico de Sesión');
    }

    // Procesa el inicio de sesión
    public function autentificarUsuario(): array
    {
            $errores=[];
            $modelo=$this->loadModel('Login');
            $user=trim($_POST['user']);
            $contraseña=$_POST['pass'];
            $usuario=$modelo->obtenerEmpleadoPorUsuario($user);
            return $usuario;
}

    public function crearCuenta(){
        $data = json_decode(file_get_contents("php://input"), true);
        $nombre_empleado=$data['nombres'];
        $apellido_paterno_empleado=$data['apellidoP'];
        $apellido_materno_empleado=$data['apellidoM'];
        $telefono_empleado=$data['telf'];
        $fecha_ingreso=date("Y-m-d");
        $dni_empleado=$data['DNI'];
        $nombre_usuario=trim($data['user']);
        $id_rol=2;
        $hash= password_hash($data['clave'],PASSWORD_DEFAULT);
        $clave=$hash;
        $modelo=$this->loadModel('Empleado');
        $ok=$modelo->agregarEmpleado($nombre_empleado, $apellido_paterno_empleado, $apellido_materno_empleado, $dni_empleado, $telefono_empleado, $nombre_usuario, $fecha_ingreso, $id_rol, $clave);
         header("Content-Type: application/json");
         if ($ok) {
            echo json_encode(["status" => "success", "msg" => "Insert correcto"]);
        } else {
            echo json_encode(["status" => "error", "msg" => "Insert falló"]);
        }
    }
    public function cerrarSesión(){
        session_start();
        session_unset();
        session_destroy();

       echo "<scipt> alert('Saliendo')window.location.href = http://localhost/app-restaurante/public/index.php?url=Login</script>";
    }
}
