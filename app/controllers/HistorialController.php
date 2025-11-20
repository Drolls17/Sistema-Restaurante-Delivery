<?php

use LDAP\Result;
require_once __DIR__ . '/../core/Controller.php';
class HistorialController extends Controller {
    public function index() {
        $pedidoModel = $this->loadModel('Pedido');
        $historial=$pedidoModel->obtenerHistorialPedidos();
        $this->renderAdminView('Admin/Pedidos/pedidos', ['historial'=>$historial], 'Historial Pedidos');
    }
    
}