<?php
use LDAP\Result;
require_once __DIR__ . '/../core/Controller.php';

class PdfController extends Controller
{
    public function historial($idPedido)
    {
        $modelo = $this->loadModel("Pedidos");

        // 1. Obtener datos generales
        $pedido = $modelo->obtenerPedido($idPedido);

        // 2. Obtener combos
        $combos = $modelo->obtenerCombosDelPedido($idPedido);

        // 3. Obtener productos por combo
        foreach ($combos as &$combo) {
            $combo['productos'] = $modelo->obtenerProductosPorCombo($combo['id_combo']);
        }

        // 4. Obtener productos individuales
        $productosIndividuales = $modelo->obtenerProductosIndividuales($idPedido);

        // 5. Pasar datos a la vista PDF
        $data = [
            "pedido" => $pedido,
            "combos" => $combos,
            "productosIndividuales" => $productosIndividuales
        ];

        $this->renderAdminView("pdf/historialPedido", $data);
    }
}
