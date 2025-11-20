<?php
class Delivery {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }


    public function guardarCliente($nombre, $dni, $telefono) {
    $this->db->query("INSERT INTO cliente (nombre_cliente, dni, telefono_cliente)
                      VALUES (:nombre, :dni, :telefono)");
    $this->db->bind(':nombre', $nombre);
    $this->db->bind(':dni', $dni);
    $this->db->bind(':telefono', $telefono);
    $this->db->execute();
    return $this->db->lastInsertId();
    }


    public function guardarPedido($data) {
        $this->db->query("INSERT INTO pedido (fecha_hora, id_cliente, direccion_envio, id_metodo_pago, id_tipo_pedido, id_empleado)
                          VALUES (:fecha_hora, :id_cliente, :direccion_envio, :id_metodo_pago, :id_tipo_pedido, :id_empleado)");
        $this->db->bind(':fecha_hora', $data['fecha_hora']);
        $this->db->bind(':id_cliente', $data['id_cliente']);
        $this->db->bind(':direccion_envio', $data['direccion_envio']);
        $this->db->bind(':id_metodo_pago', $data['id_metodo_pago']);
        $this->db->bind(':id_tipo_pedido', $data['id_tipo_pedido']);
        $this->db->bind(':id_empleado', $data['id_empleado']);
        $this->db->execute();
        return $this->db->lastInsertId();
    }
    public function obtenerMetodosPago(): array {
    $this->db->query("SELECT * FROM metodo_pago WHERE estado = 1");
    return $this->db->results();
    }   

    public function guardarDetallePedido($detalle) {
        $this->db->query("INSERT INTO detalle_pedido (id_pedidos, id_producto, cantidad, precio_unitario)
                          VALUES (:id_pedido, :id_producto, :cantidad, :precio)");
        $this->db->bind(':id_pedido', $detalle['id_pedido']);
        $this->db->bind(':id_producto', $detalle['id_producto']);
        $this->db->bind(':cantidad', $detalle['cantidad']);
        $this->db->bind(':precio', $detalle['precio_unitario']);
        $this->db->execute();
    }
}