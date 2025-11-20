<?php
require_once "../app/core/Controller.php";
require_once "../app/models/Mesa.php";
require_once "../app/models/Delivery.php";

class MesaController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        $mesaModel = new NumMesa();

        $mesas = $mesaModel->obtenerMesas();  
        $metodosPago = $mesaModel->obtenerMetodosPago();  

        $this->renderView("Publico/Mesa", [
            "title" => "Pedido en Mesa",
            "mesas" => $mesas,
            "metodos" => $metodosPago
        ]);
    }


    public function guardarPedido()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $dni = $_POST['dni'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $mesa = $_POST['mesa'] ?? '';
            $pago = $_POST['pago'] ?? '';
            $estado = 0;

            $carrito = $_SESSION['carrito'] ?? [];

            if (!isset($_SESSION['ordenes'])) {
                $_SESSION['ordenes'] = [];
            }

            $_SESSION['ordenes'][] = [
                "tipo" => "mesa",
                "cliente" => $nombre,
                "dni" => $dni,
                "telefono" => $telefono,
                "mesa" => $mesa,
                "pago" => $pago,
                "estado" => $estado,
                "fecha" => date("Y-m-d H:i"),
                "platos" => $carrito
            ];

            unset($_SESSION['carrito']);

            echo "<script>alert('Orden tomada'); window.location.href='?controller=Orden&method=index';</script>";
        }
    }
}
