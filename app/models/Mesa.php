<?php
class NumMesa {
    private $db;
    public function __construct() {
        $this->db = new Database;
    }
    public function obtenerTodasMesas() : array
    {
        $this->db->query("SELECT * FROM mesa;");
        return $this->db->results();
    }
    public function obtenerMesaPorId($id) : array 
    {
        $this->db->query("SELECT * FROM mesa WHERE id_mesa=:id;");
        $this->db->bind(':id', $id);
        return $this->db->result();
    }
    public function agregarMesa($numero_mesa): bool {
        $this->db->query("INSERT INTO mesa (numero_mesa) VALUES (:numero)");
        $this->db->bind(':numero', $numero_mesa, PDO::PARAM_STR);
        return $this->db->execute();
    }
    public function actualizarMesa($numero_mesa, $id) : void 
    {
        //Sentecnia preparada
        $this->db->query("UPDATE mesa SET numero_mesa=:numero WHERE id_mesa=:id;");
        //Enlazar parametros
        $this->db->bind(':numero', $numero_mesa, PDO::PARAM_STR);
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        //Ejecutamos la sentencia SQL
        $this->db->execute();
    }
    public function obtenerMetodosPago(): array {
    $this->db->query("SELECT * FROM metodo_pago WHERE estado = 1");
    return $this->db->results();
    }    
    public function obtenerMesas(): array {
    $this->db->query("SELECT * FROM mesa WHERE estado = 1");
    return $this->db->results();
    }  
}