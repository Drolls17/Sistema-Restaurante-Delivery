<?php
class NumMesa {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function obtenerTodosMesas(): array
    {
        $this->db->query("SELECT * FROM mesa;");
        return $this->db->results();
    }

    public function obtenerMesaPorId($id): array 
    {
        $this->db->query("SELECT * FROM mesa WHERE id_mesa=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->result();
    }

    public function agregarMesa($numero, $estado): bool {
        $this->db->query("INSERT INTO mesa (numero_mesa, estado) 
                          VALUES (:numero_mesa, :estado)");
        $this->db->bind(':numero_mesa', $numero, PDO::PARAM_INT);
        $this->db->bind(':estado', $estado, PDO::PARAM_BOOL);
        return $this->db->execute();
    }

    public function actualizarMesa($numero, $id): void 
    {
        $this->db->query("UPDATE mesa SET numero_mesa=:numero_mesa WHERE id_mesa=:id;");
        $this->db->bind(':numero_mesa', $numero, PDO::PARAM_INT);
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->execute();
    }

    public function habilitarMesa($id, $estado){
        $this->db->query('UPDATE mesa SET estado=:estado WHERE id_mesa=:id');
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':estado', $estado, PDO::PARAM_BOOL);
        return $this->db->execute();
    }
}
