<?php
class TipoProducto{
    private $db;
    public function __construct(){
        $this->db=new DataBase();
    }

    public function obtenerTiposProductos(): array{
        $this->db->query("SELECT * FROM tipo_producto");
        return $this->db->results();
    }

    public function agregarTipoProducto($nombre, $referencia, $descripción, $estado): bool{
        $this->db->query("INSERT INTO tipo_producto(referencia, nombre_tipo_producto, descripcion_tipo_producto, estado)
        VALUES (:ref, :nombre, :desc_tipo, :estado)");
        $this->db->bind(':nombre', $nombre, PDO::PARAM_STR);
        $this->db->bind(':desc_tipo', $descripción, PDO::PARAM_STR);
        $this->db->bind(':ref', $referencia, PDO::PARAM_STR);
        $this->db->bind(':estado', $estado, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function obtenerTipoPorId($id): array{
        $this->db->query("SELECT id_tipo_producto, nombre_tipo_producto, descripcion_tipo_producto, referencia, estado FROM tipo_producto
        WHERE id_tipo_producto=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->result();
    }

    public function actualizarTipo($id, $nombre, $referencia, $descripción): bool{
        $this->db->query("UPDATE tipo_producto SET nombre_tipo_producto=:nombre, descripcion_tipo_producto=:desc_tipo, referencia=:ref WHERE
        id_tipo_producto=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':nombre', $nombre, PDO::PARAM_STR);
        $this->db->bind(':desc_tipo', $descripción, PDO::PARAM_STR);
        $this->db->bind(':ref', $referencia, PDO::PARAM_STR);
        return $this->db->execute();
    }

    public function deshabilitarTipo($id): bool{
        $this->db->query("UPDATE tipo_producto SET estado=0 WHERE id_tipo_producto=:id ");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function habilitarTipo($id): bool{
        $this->db->query("UPDATE tipo_producto SET estado=1 WHERE id_tipo_producto=:id ");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->execute();
    }

}