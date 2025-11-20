<?php
class MetodoPago {
    private $db;
    public function __construct() {
        $this->db = new Database;
    }
    public function obtenerTodosMetodosPago() : array
    {
        $this->db->query("SELECT * FROM metodo_pago;");
        return $this->db->results();
    }
    public function obtenerMetodoPorId($id) : array 
    {
        $this->db->query("SELECT * FROM metodo_pago WHERE id_metodo_pago=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->result();
    }
    public function agregarMetodoPago($descripcion_metodo_pago, $referencia, $estado): bool {
        $this->db->query("INSERT INTO metodo_pago (descripcion_metodo_pago, referencia, estado) 
                          VALUES (:descripcion, :ref, :estado)");
        $this->db->bind(':descripcion', $descripcion_metodo_pago, PDO::PARAM_STR);
        $this->db->bind(':ref', $referencia, PDO::PARAM_STR);
        $this->db->bind(':estado', $estado, PDO::PARAM_BOOL);
        return $this->db->execute();
    }
    public function actualizarMetodoPago($descripcion_metodo_pago, $id, $referencia) : void 
    {
        //Sentecnia preparada
        $this->db->query("UPDATE metodo_pago SET descripcion_metodo_pago=:descripcion, referencia=:ref WHERE id_metodo_pago=:id;");
        //Enlazar parametros
        $this->db->bind(':descripcion', $descripcion_metodo_pago, PDO::PARAM_STR);
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':ref', $referencia, PDO::PARAM_STR);
        //Ejecutamos la sentencia SQL
        $this->db->execute();
    }
    public function habilitarMetodo($id, $estado){
        $this->db->query('UPDATE metodo_pago SET estado=:estado WHERE id_metodo_pago=:id');
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':estado', $estado, PDO::PARAM_BOOL);
        return $this->db->execute();
    }

}