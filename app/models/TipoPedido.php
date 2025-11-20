<?php

class TipoPedido {
    private $db;
    public function __construct() {
        $this->db = new Database;
    }
    public function obtenerTodasTipoPedidos() : array
    {
        $this->db->query("SELECT * FROM tipo_pedido;");
        return $this->db->results();
    }
    public function obtenerMesaPorId($id) : array 
    {
        $this->db->query("SELECT id_metodo_pago, descripcion_metodo_pago FROM tipo_pedido WHERE id_tipo_pedido=:id;");
        $this->db->bind(':id', $id);
        return $this->db->result();
    }
    public function agregarMesa($descripcion_tipo_pedido, $estado, $referencia): bool {
        $this->db->query("INSERT INTO tipo_pedido (descripcion_tipo_pedido, estado, referencia) 
                          VALUES (:descripcion, :estado, :ref)");
        $this->db->bind(':descripcion', $descripcion_tipo_pedido, PDO::PARAM_STR);
        $this->db->bind(':estado', $estado, PDO::PARAM_BOOL);
        $this->db->bind(':ref', $referencia, PDO::PARAM_STR);
        return $this->db->execute();
    }
    public function actualizarMesa($descripcion_tipo_pedido, $id, $referencia) : void 
    {
        //Sentecnia preparada
        $this->db->query("UPDATE tipo_pedido SET descripcion_tipo_pedido=:descripcion, referencia=:ref WHERE id_tipo_pedido=:id;");
        //Enlazar parametros
        $this->db->bind(':descripcion', $descripcion_tipo_pedido, PDO::PARAM_STR);
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':ref', $referencia, PDO::PARAM_STR);
        //Ejecutamos la sentencia SQL
        $this->db->execute();
    }

    public function cambioEstado($id, $estado){
         $this->db->query('UPDATE tipo_pedido SET estado=:estado WHERE id_tipo_pedido=:id');
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':estado', $estado, PDO::PARAM_BOOL);
        return $this->db->execute();
    }
}