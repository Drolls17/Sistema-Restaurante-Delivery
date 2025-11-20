<?php
class Producto{
    private $db;
    public function __construct() {
        $this->db = new Database();
    }

    public function obtenerTodosLosProductos(): array {
        $this->db->query("SELECT id_producto AS id, nombre_producto AS nombre, descripcion_producto AS descripcion, precio_producto AS precio, image_producto AS imagen, p.estado FROM producto p
            INNER JOIN tipo_producto tp ON p.id_tipo_producto=tp.id_tipo_producto
            GROUP BY id_producto");
        return $this->db->results();
    }

    public function obtenerProductosDisponibles(): array {
    $this->db->query("SELECT id_producto AS id, nombre_producto AS nombre, descripcion_producto AS descripcion, precio_producto AS precio, image_producto AS imagen, p.estado
        FROM producto p
        INNER JOIN tipo_producto tp ON p.id_tipo_producto=tp.id_tipo_producto
        WHERE p.estado = 1
        GROUP BY id_producto");
    return $this->db->results();
    }

    public function obtenerProductosDisponiblesPorCategoria($idTipo): array {
    $this->db->query("SELECT id_producto AS id, nombre_producto AS nombre, descripcion_producto AS descripcion, precio_producto AS precio, image_producto AS imagen
        FROM producto p
        INNER JOIN tipo_producto tp ON p.id_tipo_producto = tp.id_tipo_producto
        WHERE p.estado = 1 AND tp.id_tipo_producto = :id
        GROUP BY id_producto");
    $this->db->bind(':id', $idTipo, PDO::PARAM_INT);
    return $this->db->results();
    }


    public function agregarProductos($nombre, $descripción, $precio, $estado, $imagen, $tipo): bool{
        $this->db->query("INSERT INTO producto (nombre_producto, descripcion_producto, precio_producto, estado, image_producto, id_tipo_producto)
        VALUES (:nombre, :descripcion, :precio, :estado, :img, :tipo)");
        $this->db->bind(':nombre', $nombre, PDO::PARAM_STR);
        $this->db->bind(':descripcion', $descripción, PDO::PARAM_STR);
        $this->db->bind(':precio', $precio, PDO::PARAM_STR);
        $this->db->bind(':estado', $estado, PDO::PARAM_INT);
        $this->db->bind(':img', $imagen, PDO::PARAM_STR);
        $this->db->bind(':tipo', $tipo, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function obtenerProductoId($id): array{
        $this->db->query("SELECT id_producto AS id, nombre_producto AS nombre, descripcion_producto AS descripcion, precio_producto AS precio, image_producto AS imagen, nombre_tipo_producto FROM producto p
        INNER JOIN tipo_producto tp ON p.id_tipo_producto=tp.id_tipo_producto
        WHERE id_producto=:id
        GROUP BY id_producto");
        $this->db->bind(":id", $id, PDO::PARAM_INT);
        return $this->db->result();
    }

    public function actualizarProducto($id, $nombre, $descripción, $precio, $imagen, $tipo):bool {
        $this->db->query("UPDATE producto SET nombre_producto=:nombre, descripcion_producto=:descripcion, precio_producto=:precio,
        image_producto=:img, id_tipo_producto=:tipo WHERE id_producto=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        $this->db->bind(':nombre', $nombre, PDO::PARAM_STR);
        $this->db->bind(':descripcion', $descripción, PDO::PARAM_STR);
        $this->db->bind(':precio', $precio, PDO::PARAM_STR);
        $this->db->bind(':img', $imagen, PDO::PARAM_STR);
        $this->db->bind(':tipo', $tipo, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function deshabilitarProducto($id):bool{
        $this->db->query("UPDATE producto SET estado=0 WHERE id_producto=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->execute();
    }
    public function obtenerTodosLosTiposProductos(): array {
        $this->db->query("SELECT * FROM tipo_producto");
        return $this->db->results();
    }

    public function filtroPorCategoria($id): array {
        $this->db->query("SELECT id_producto AS id, nombre_producto AS nombre, descripcion_producto AS descripcion, precio_producto AS precio, image_producto AS imagen, p.estado FROM producto p 
        INNER JOIN tipo_producto tp ON p.id_tipo_producto=tp.id_tipo_producto
        WHERE tp.id_tipo_producto=:id
        GROUP BY id_producto");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->results();
    }

    public function habilitarProducto($id):bool{
        $this->db->query("UPDATE producto SET estado=1 WHERE id_producto=:id");
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        return $this->db->execute();
    }

}