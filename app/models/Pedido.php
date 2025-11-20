<?php
class Pedido {
    private $db;
    
    public function __construct() {
        $this->db = new Database;
    }

    // Crear pedido según tipo 
    public function crearPedido($data): int {

        $this->db->query("INSERT INTO pedido
                (id_cliente, id_tipo_pedido, id_mesa, direccion_envio, id_metodo_pago, fecha_hora)
            VALUES
                (:id_cliente, :id_tipo_pedido, :id_mesa, :direccion_envio, :id_metodo_pago, NOW())
        ");

        $this->db->bind(':id_cliente',      $data['id_cliente']);
        $this->db->bind(':id_tipo_pedido',  $data['id_tipo_pedido']); 
        $this->db->bind(':id_mesa',         $data['id_mesa']);        // NULL si Delivery
        $this->db->bind(':direccion_envio', $data['direccion']);      // NULL si Mesa
        $this->db->bind(':id_metodo_pago',  $data['id_metodo_pago']);

        $this->db->execute();
        return $this->db->lastInsertId();
    }
    public function agregarDetalle($id_pedido, $id_producto, $cantidad, $precio): bool {
        $this->db->query("INSERT INTO detalle_pedido (id_pedidos, id_producto, cantidad, precio_unitario)
            VALUES (:id_pedido, :id_producto, :cantidad, :precio)
        ");

        $this->db->bind(':id_pedido', $id_pedido);
        $this->db->bind(':id_producto', $id_producto);
        $this->db->bind(':cantidad', $cantidad);
        $this->db->bind(':precio', $precio);

        return $this->db->execute();
    }
    public function obtenerHistorialPedidos(): array {
        $this->db->query("SELECT ROW_NUMBER() OVER (ORDER BY p.fecha_hora DESC) as numero, c.nombre_cliente as nombre, c.dni as dni, p.id_pedidos as pedido, tp.descripcion_tipo_pedido as tipo, mp.descripcion_metodo_pago as metodo, fecha_hora as fecha FROM pedido p inner join cliente c on p.id_cliente = c.id_cliente 
        inner join tipo_pedido tp on tp.id_tipo_pedido = p.id_tipo_pedido inner join metodo_pago mp on mp.id_metodo_pago = p.id_metodo_pago");
        return $this->db->results();
    }

    public function obtenerPedidoId($id)
    {
        $this->db->query("SELECT p.id_pedidos, p.fecha_hora, p.direccion_envio,
                c.nombre_cliente, c.dni
            FROM pedido p
            INNER JOIN cliente c ON p.id_cliente = c.id_cliente
            WHERE p.id_pedidos = :id
        ");

        $this->db->bind(':id', $id);
        return $this->db->result();
    }

    public function obtenerItemsPorPedido($id)
    {
        // Productos individuales
        $this->db->query("SELECT dp.cantidad,
                pr.nombre_producto AS descripcion,
                dp.precio_unitario AS precio
            FROM detalle_pedido dp
            INNER JOIN producto pr ON pr.id_producto = dp.id_producto
            WHERE dp.id_pedidos = :id
        ");
        $this->db->bind(':id', $id);
        $productos = $this->db->results();

        // Combos
        $this->db->query("SELECT dc.cantidad,
                cb.nombre_combo AS descripcion,
                dc.precio_unitario AS precio
            FROM detalle_combo dc
            INNER JOIN combo cb ON cb.id_combo = dc.id_combo
            WHERE dc.id_pedidos = :id
        ");
        $this->db->bind(':id', $id);
        $combos = $this->db->results();

        return array_merge($productos, $combos);
    }
}
