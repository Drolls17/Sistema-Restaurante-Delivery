<?php
require_once '../app/core/Controller.php';

class PedidoController extends Controller {

    public function __construct() {
        if(session_status() == PHP_SESSION_NONE){
            session_start();
        }
    }

    // Vista del carrito
    public function index() {
        $carrito = $_SESSION['carrito'] ?? [];
        $this->renderView('Publico/pedido', ['carrito' => $carrito], 'Tu Carrito');
    }

    // Agregar producto o combo al carrito
    public function agregar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $tipo = $_POST['tipo'] ?? 'producto';
        $categoria = $_POST['categoria'] ?? 'general';
        $id = $_POST['id']; // ID único

        $nombre = $_POST['nombre'] ?? 'Producto';
        $precio = floatval($_POST['precio'] ?? 0);
        $imagen = $_POST['imagen'] ?? '';
        $cantidad = intval($_POST['cantidad'] ?? 1);

        if(!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        if(isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$id] = [
                'id' => $id,
                'nombre' => $nombre,
                'precio' => $precio,
                'imagen' => $imagen,
                'cantidad' => $cantidad,
                'categoria' => $categoria
            ];
        }

        echo json_encode([
            'success' => true,
            'mensaje' => "$nombre se agregó a tu carrito"
        ]);
    }
}


    // Eliminar un item del carrito
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if($id && isset($_SESSION['carrito'][$id])) {
                unset($_SESSION['carrito'][$id]);
            }
            echo json_encode(['success' => true]);
        }
    }

    // Vaciar carrito completo
    public function vaciar() {
        unset($_SESSION['carrito']);
        echo json_encode(['success' => true]);
    }

    // Confirmar pedido y guardar en BD
    public function confirmar() 
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

    $carrito = $_SESSION['carrito'] ?? [];

    if (empty($carrito)) {
        echo json_encode([
            'success' => false,
            'mensaje' => 'El carrito está vacío'
        ]);
        return;
    }

    // Recibir datos del formulario
    $data = [
        'id_cliente'      => $_POST['id_cliente'],
        'id_tipo_pedido'  => $_POST['id_tipo_pedido'], // 1 Mesa / 2 Delivery
        'id_mesa'         => $_POST['id_mesa'] ?? null,
        'direccion'       => $_POST['direccion'] ?? null,
        'telefono'        => $_POST['telefono'] ?? null,
        'id_metodo_pago'  => $_POST['id_metodo_pago'],
        'total'           => 0
    ];

    // Calcular total
    foreach ($carrito as $item) {
        $data['total'] += $item['precio'] * $item['cantidad'];
    }

    // Modelo
    $db = $this->loadModel('Pedido');

    // Crear pedido
    $idPedido = $db->crearPedido($data);

    if (!$idPedido) {
        echo json_encode([
            'success' => false,
            'mensaje' => 'Error al crear el pedido'
        ]);
        return;
    }

    // Insertar detalles
    foreach ($carrito as $item) {

        // Si es combo
        if (!empty($item['productos'])) {
            foreach ($item['productos'] as $p) {
                $db->agregarDetalle($idPedido, $p['id'], $p['cantidad'], $p['precio'] ?? 0);
            }
        } 
        // Producto individual
        else {
            $id_real = preg_replace('/^(producto_|combo_)[^_]*_/', '', $item['id']);
            $db->agregarDetalle($idPedido, $id_real, $item['cantidad'], $item['precio']);
        }
    }

    unset($_SESSION['carrito']);

    echo json_encode([
        'success' => true,
        'mensaje' => 'Pedido registrado correctamente',
        'idPedido' => $idPedido
    ]);
}


}
