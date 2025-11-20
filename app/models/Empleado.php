<?php
class Empleado {
    private $db;
    public function __construct() {
        $this->db = new Database();
    }
    public function obtenerTodosLosEmpleados(): array {
        $this->db->query("SELECT id_empleado, nombre_empleado, dni_empleado, telefono_empleado, apellido_paterno_empleado, apellido_materno_empleado, nombre_usuario, fecha_ingreso, nombre_rol, clave FROM empleado e
INNER JOIN rol r ON e.id_rol=r.id_rol
GROUP BY id_empleado");
        return $this->db->results();
    }

    public function agregarEmpleado($nombre_empleado, $apellido_paterno_empleado, $apellido_materno_empleado, $dni_empleado, $telefono_empleado, $nombre_usuario, $fecha_ingreso, $id_rol, $clave): bool {
        $this->db->query("INSERT INTO empleado (nombre_empleado, dni_empleado, telefono_empleado, apellido_paterno_empleado, apellido_materno_empleado, nombre_usuario, fecha_ingreso, id_rol, clave) 
                          VALUES (:nombre, :dni, :telefono, :apellido_paterno, :apellido_materno, :usuario, :fecha_ingreso, :id_rol, :clave)");
        $this->db->bind(':nombre', $nombre_empleado, PDO::PARAM_STR);
        $this->db->bind(':apellido_paterno', $apellido_paterno_empleado, PDO::PARAM_STR);
        $this->db->bind(':apellido_materno', $apellido_materno_empleado, PDO::PARAM_STR);
        $this->db->bind(':dni', $dni_empleado, PDO::PARAM_STR);
        $this->db->bind(':telefono', $telefono_empleado, PDO::PARAM_STR);
        $this->db->bind(':usuario', $nombre_usuario, PDO::PARAM_STR);
        $this->db->bind(':fecha_ingreso', $fecha_ingreso,PDO::PARAM_STR);
        $this->db->bind(':id_rol', $id_rol, PDO::PARAM_INT);
        $this->db->bind(':clave', $clave, PDO::PARAM_STR);
        return $this->db->execute();
    }

    public function actualizarEmpleado($id_empleado, $nombre_empleado, $apellido_paterno_empleado, $apellido_materno_empleado, $dni_empleado, $telefono_empleado, $nombre_usuario, $id_rol, $clave): bool {
        $this->db->query("UPDATE empleado SET nombre_empleado = :nombre, dni_empleado = :dni, telefono_empleado = :telefono, apellido_paterno_empleado = :apellido_paterno, apellido_materno_empleado = :apellido_materno, nombre_usuario = :usuario, id_rol = :id_rol, clave=:clave WHERE id_empleado = :id");
        $this->db->bind(':id', $id_empleado, PDO::PARAM_INT);
        $this->db->bind(':nombre', $nombre_empleado, PDO::PARAM_STR);
        $this->db->bind(':apellido_paterno', $apellido_paterno_empleado, PDO::PARAM_STR);
        $this->db->bind(':apellido_materno', $apellido_materno_empleado, PDO::PARAM_STR);
        $this->db->bind(':dni', $dni_empleado, PDO::PARAM_STR);
        $this->db->bind(':telefono', $telefono_empleado, PDO::PARAM_STR);
        $this->db->bind(':usuario', $nombre_usuario, PDO::PARAM_STR);
        $this->db->bind(':id_rol', $id_rol, PDO::PARAM_INT);
        $this->db->bind(':clave', $clave, PDO::PARAM_STR);
        return $this->db->execute();
    }

    public function eliminarEmpleado($id_empleado): bool {
        $this->db->query("DELETE FROM empleado WHERE id_empleado = :id");
        $this->db->bind(':id', $id_empleado, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function obtenerEmpleadoPorId($id_empleado): array {
        $this->db->query("SELECT id_empleado, nombre_empleado, dni_empleado, telefono_empleado, apellido_paterno_empleado, apellido_materno_empleado, nombre_usuario, nombre_rol, clave FROM empleado e
        INNER JOIN rol r ON e.id_rol=r.id_rol WHERE id_empleado = :id");
        $this->db->bind(':id', $id_empleado, PDO::PARAM_INT);
        return $this->db->result();
    }

    public function buscarEmpleado($busqueda): array{
        $this->db->query("SELECT id_empleado, nombre_empleado, dni_empleado, telefono_empleado, apellido_paterno_empleado, apellido_materno_empleado, nombre_usuario, fecha_ingreso, nombre_rol, clave FROM empleado e
        INNER JOIN rol r ON e.id_rol=r.id_rol
        WHERE nombre_empleado LIKE :busca
        GROUP BY id_empleado");
        $this->db->bind(':busca', "%$busqueda%", PDO::PARAM_STR);
        return $this->db->results();
    }
}