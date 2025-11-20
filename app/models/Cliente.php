<?php
class Cliente {
    private $db;
    public function __construct() {
        $this->db = new Database();
    }
    public function obtenerTodosLosClientes(): array {
        $this->db->query("SELECT id_cliente, nombre_cliente, dni, telefono_cliente FROM cliente");
        return $this->db->results();
    }
    public function obtenerClientePorId($id) : array 
    {
        //Sentencia preparada
        $this->db->query("SELECT * FROM cliente WHERE id_cliente=:id;");
        //Asociar parametros
        $this->db->bind(':id', $id);
        //Ejecutamos y obtenemos el resultado
        return $this->db->result();
    }
    public function agregarCliente($nombre_cliente, $dni, $telefono_cliente): int {
    $this->db->query("INSERT INTO cliente (nombre_cliente, dni, telefono_cliente) 
                      VALUES (:nombre, :dni, :telefono)");
    $this->db->bind(':nombre', $nombre_cliente, PDO::PARAM_STR);
    $this->db->bind(':dni', $dni, PDO::PARAM_STR);
    $this->db->bind(':telefono', $telefono_cliente, PDO::PARAM_STR);
    $this->db->execute();
    return $this->db->lastInsertId();
}

}
