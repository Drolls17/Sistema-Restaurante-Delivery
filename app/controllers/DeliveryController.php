<?php
require_once "../app/core/Controller.php";
require_once "../app/models/Delivery.php";

class DeliveryController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
        {
            $deliveryModel = new Delivery();
            $metodos = $deliveryModel->obtenerMetodosPago();

            $this->renderView("Publico/Delivery", [
                "title" => "Pedido Delivery",
                "metodos" => $metodos
            ]);
        }

    public function guardarPedido()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $dni = $_POST['dni'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $direccion = $_POST['direccion'] ?? '';
            $pago = $_POST['pago'] ?? '';
            $idEmpleado = $_SESSION['id_empleado'];
            $fecha = date("Y-m-d H:i");
            $carrito = $_SESSION['carrito'] ?? [];

            $deliveryModel = new Delivery();

            // 1. Guardar cliente
            $id_cliente = $deliveryModel->guardarCliente( $nombre,  $dni,  $telefono);
            // 2. Guardar pedido
            $id_pedido = $deliveryModel->guardarPedido([
                'id_cliente'     => $id_cliente,
                'id_tipo_pedido' => 1,
                'direccion_envio'=> $direccion,
                'telefono'       => $telefono,
                'id_metodo_pago' => $pago,
                'fecha_hora'     => $fecha,
                'id_empleado'    => $idEmpleado
            ]);


            // 3. Guardar detalle del pedido
            foreach ($carrito as $item) {
                $deliveryModel->guardarDetallePedido([
                    'id_pedido' => $id_pedido,
                    'id_producto' => $item['id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio']
                ]);
            }

            unset($_SESSION['carrito']);

            echo "<script>alert('Orden registrada en la base de datos'); window.location.href='?controller=Orden&method=index';</script>";
        }
    }
}
