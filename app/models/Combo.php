<?php
class Combo {
    private $db;
    public function __construct() {
        $this->db = new Database();
    }
    public function obtenerTodosLosCombos(): array {
        $this->db->query("SELECT * FROM combo");
        return $this->db->results();
    }
    public function obtenerComboPorId($id) : array 
    {
        //Sentencia preparada
        $this->db->query("SELECT * FROM combo WHERE id_combo=:id;");
        //Asociar parametros
        $this->db->bind(':id', $id);
        //Ejecutamos y obtenemos el resultado
        return $this->db->result();
    }
    
    public function agregarCombo($nombre_combo, $descripcion_combo, $precio_combo, $estado): bool {
        $this->db->query("INSERT INTO combo (nombre_combo, descripcion_combo, precio_combo, estado) 
                          VALUES (:nombre, :descripcion, :precio, :estado)");
        $this->db->bind(':nombre', $nombre_combo, PDO::PARAM_STR);
        $this->db->bind(':descripcion', $descripcion_combo, PDO::PARAM_STR);
        $this->db->bind(':precio', $precio_combo, PDO::PARAM_STR);
        $this->db->bind(':estado', $estado, PDO::PARAM_INT);
        return $this->db->execute();
    }
    public function actualizarCombo($id, $nombre_combo, $descripcion_combo, $precio_combo) : void 
    {
        //Sentecnia preparada
        $this->db->query("UPDATE combo SET nombre_combo=:nombre,descripcion_combo=:descripcion,precio_combo=:precio WHERE id_combo=:id;");
        //Enlazar parametros
        $this->db->bind(':nombre', $nombre_combo, PDO::PARAM_STR);
        $this->db->bind(':descripcion', $descripcion_combo, PDO::PARAM_STR);
        $this->db->bind(':precio', $precio_combo, PDO::PARAM_STR);
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        //Ejecutamos la sentencia SQL
        $this->db->execute();
    }
    public function desactivarCombo($id) : void 
    {
        //Sentencia preparada
        $this->db->query("UPDATE combo SET estado=0 WHERE id_combo=:id;");
        //Enlazar parametros
        $this->db->bind(':id', $id, PDO::PARAM_INT);
        //Ejecutamos la sentencia SQL
        $this->db->execute();
    }
    public function todoProductoCombo(): array{
        $this->db->query("SELECT * FROM producto_combo");
        return $this->db->results();
    }
    public function obtenerProductoComboPorId($id) : array 
    {
        //Sentencia preparada
        $this->db->query("SELECT c.id_combo as idc, p.id_producto as idp, nombre_combo as nombre, descripcion_combo as descripcion, precio_combo as precio, nombre_producto as nombrep FROM combo c inner join producto_combo pc on c.id_combo=pc.id_combo inner join producto p on pc.id_producto=p.id_producto WHERE c.id_combo=:id;");
        //Asociar parametros
        $this->db->bind(':id', $id);
        //Ejecutamos y obtenemos el resultado
        return $this->db->result();
    }
    public function agregarProductoCombo($id_combo, $id_producto, $cantidad) : bool {
        $this->db->query("INSERT INTO producto_combo (id_combo, id_producto, cantidad) 
                          VALUES (:id, :idpro,:cantidad)");
        $this->db->bind(':id', $id_combo, PDO::PARAM_STR);
        $this->db->bind(':idpro', $id_producto, PDO::PARAM_STR);
        $this->db->bind(':cantidad', $cantidad, PDO::PARAM_STR);
        return $this->db->execute();
    }
    public function eliminarProductosDeCombo($id_combo) {
        $this->db->query("DELETE FROM producto_combo WHERE id_combo=:id");
        $this->db->bind(':id', $id_combo);
        $this->db->execute();
    }
    public function getLastInsertId(): int {
    return $this->db->lastInsertId();
    }
    public function obtenerCombosDisponibles(): array {
    $this->db->query("SELECT * FROM combo WHERE estado = 1");
    return $this->db->results();
    }
    public function obtenerProductosComboPublico($id): array
    {
        $this->db->query("
            SELECT p.*, pc.cantidad
            FROM producto_combo pc
            INNER JOIN producto p ON pc.id_producto = p.id_producto
            WHERE pc.id_combo = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->results();
    }
    public function obtenerComboPublico($id)
    {
        $this->db->query("SELECT * FROM combo WHERE id_combo = :id AND estado = 1");
        $this->db->bind(':id', $id);
        return $this->db->result(); 
    }
}