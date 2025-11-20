<?php
require_once '../app/core/Controller.php';

class OrdenController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index()
    {
        // Órdenes guardadas temporalmente en sesión
        $ordenes = $_SESSION['ordenes'] ?? [];
        $MetodoPagoModel = $this->loadModel('MetodoPago');

        // Filtrar órdenes por tipo
        $ordenesMesa = array_filter($ordenes, fn($o) => $o['tipo'] === 'mesa');
        $ordenesDelivery = array_filter($ordenes, fn($o) => $o['tipo'] === 'delivery');

        // Agregar el detalle del método de pago sin reemplazar el ID
        foreach ($ordenesMesa as &$orden) {
    $orden['metodo_pago_detalle'] = $MetodoPagoModel->obtenerMetodoPorId($orden['pago'] ?? null);
}
unset($orden);

foreach ($ordenesDelivery as &$orden) {
    $orden['metodo_pago_detalle'] = $MetodoPagoModel->obtenerMetodoPorId($orden['pago'] ?? null);
}
unset($orden);

        $this->renderView("Publico/Ordenes", [
            "ordenesMesa"      => $ordenesMesa,
            "ordenesDelivery"  => $ordenesDelivery,
            "title"            => "Órdenes del Día"
        ]);
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Capturar el id del empleado desde la sesión
            $id_empleado = $_SESSION['id_empleado'] ?? null;

            $ordenesMesa = json_decode($_POST['ordenesMesa'] ?? '[]', true);
            $ordenesDelivery = json_decode($_POST['ordenesDelivery'] ?? '[]', true);

            $PedidoModel = $this->loadModel("Pedido");

            // Guardar mesas
            foreach ($ordenesMesa as $o) {
                $this->guardarPedido($PedidoModel, $o, $id_empleado);
            }

            // Guardar deliverys
            foreach ($ordenesDelivery as $o) {
                $this->guardarPedido($PedidoModel, $o, $id_empleado);
            }

            unset($_SESSION['ordenes']);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'mensaje' => "Órdenes guardadas correctamente"
            ]);
            exit;
        }
    }

    private function guardarPedido($PedidoModel, $orden, $id_empleado)
{
    // 1. Registrar cliente
    $clienteModel = $this->loadModel('Cliente'); 
    $id_cliente = $clienteModel->agregarCliente($orden['cliente'], $orden['dni'], $orden['telefono']);

    // 2. Calcular total
    $total = 0;
    foreach ($orden['platos'] as $p) {
        $total += $p['precio'] * $p['cantidad'];
    }

    // 3. Registrar pedido (ahora incluye id_empleado)
    $id_pedido = $PedidoModel->crearPedido([
        'id_cliente'     => $id_cliente,
        'id_tipo_pedido' => $orden['tipo'] === "mesa" ? 2 : 1,
        'id_mesa'        => $orden['mesa'] ?? null,
        'direccion'      => $orden['direccion'] ?? null,
        'telefono'       => $orden['telefono'],
        'id_metodo_pago' => $orden['pago'],
        'id_empleado'    => $id_empleado
    ]);

    // 4. Registrar detalles
    foreach ($orden['platos'] as $p) {
        $PedidoModel->agregarDetalle(
            $id_pedido,
            $p['id'],
            $p['cantidad'],
            $p['precio']
        );
    }
}

}
