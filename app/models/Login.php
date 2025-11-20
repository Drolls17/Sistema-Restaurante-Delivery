<?php
class Login{

    private $db;
    public function __construct() {
        $this->db=new DataBase();
    }

    public function obtenerEmpleadoPorUsuario($user): array{
        $this->db->query("SELECT id_empleado, nombre_empleado, dni_empleado, telefono_empleado, apellido_paterno_empleado, apellido_materno_empleado, nombre_usuario, nombre_rol, clave FROM empleado e
        INNER JOIN rol r ON e.id_rol=r.id_rol
        WHERE nombre_usuario=:user");
        $this->db->bind(':user', $user, PDO::PARAM_STR);
        return $this->db->result();
    }

    

}