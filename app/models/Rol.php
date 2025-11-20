<?php
class Rol{
    private $db;
    public function __construct() {
        $this->db=new DataBase();
    }

    public function obtenerTodosLosRoles(): array{
        $this->db->query("SELECT * FROM rol");
        return $this->db->results();
    }

    public function obtenerRolPorId($id): array {
        $this->db->query("SELECT id_rol, nombre_rol, descripcion_rol FROM rol WHERE id_rol=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->result();
    }

    public function agregarRol($nombre, $descripcion, $estado): bool{
        $this->db->query("INSERT INTO rol(nombre_rol, descripcion_rol, estado) VALUES (:nombre, :descripcion, :estado)");
        $this->db->bind(':nombre', $nombre, PDO::PARAM_STR);
        $this->db->bind(':descripcion', $descripcion, PDO::PARAM_STR);
        $this->db->bind(':estado', $estado, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function actualizarRol($id, $nombre, $descripcion): bool{
        $this->db->query("UPDATE rol SET nombre_rol=:nombre, descripcion_rol=:descripcion WHERE id_rol=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':nombre', $nombre, PDO::PARAM_STR);
        $this->db->bind(':descripcion', $descripcion, PDO::PARAM_STR);
        return $this->db->execute();
    }

    public function habilitarRol($id): bool{
        $this->db->query("UPDATE rol SET estado=1 WHERE id_rol=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function deshabilitarRol($id): bool{
        $this->db->query("UPDATE rol SET estado=0 WHERE id_rol=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->execute();
    }
}
?>