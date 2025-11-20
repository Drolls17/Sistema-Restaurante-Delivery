<?php

class DataBase {
    // Definimos propiedades privadas para los parámetros de conexión a la BD.
    // Los valores que usamos en esta clase vienen del archivo 'config.php'
    private $host = DB_HOST; //Host/Servidor de la BD
    private $user = DB_USER; // Ususario de la BD
    private $password = DB_PASS; // Contraseña del usuario de la BD
    private $dbname = DB_NAME; // Nombre de la BD
    private $dbport = DB_PORT; // Puerto del servidor de BD
    // Definimos un manejador (handler) para la BD
    private $dbh;
    // Definimos un manejador para las sentencias
    private $stmt;
    // Definimos un manejador para los posibles errores
    private $error;
    //Métodos
    //Método constructor para inicializar la conexión la BD
    public function __construct() {
        // Crear un DSN (Data Source Name) para la conexión a la BD - connection string
        // Usaremos PDO (PHP Data Objects) para las operaciones con la BD
        $dsn = "mysql:host=$this->host;dbname=$this->dbname;port=$this->dbport";
        // Establecemos las opciones para la conexion con la BD
        $options = [
            //Usamos persistencia para la conexión
            //Esto previene que se establezca una nueva conexión cada vez
            //que se crea una instancia de la clase DataBase
            PDO::ATTR_PERSISTENT => true,
            //Establecemos el modo de error
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];
        //Crear la conexión a la BD
        try 
        {
            $this->dbh = new PDO($dsn, $this->user, $this->password, $options);
        } 
        catch (PDOException $e) 
        {
            $this->error = $e->getMessage();
            echo $this->error;
        }
    }
    //Método para preparar una sentencia SQL
    public function query(string $sql): void 
    {
        //Preparar la sentencia SQL
        //Esto prepara la sentencia SQL para ser ejecutada en la BD
        $this->stmt = $this->dbh->prepare($sql);
    }
    //Método para ejecutar la sentencia SQL
    public function execute(): bool 
    {
        //Ejecuta la sentencia SQL y devuelve el resultado
        return $this->stmt->execute();
    }
    //Método para obtener los resultados como un array asociativo
    public function results() : array 
    {
        //Ejecutamos la sentencia SQL
        $this->execute();
        //Obtener los resultados de la sentencia SQL
        //Usamos fetchAll() porque la consulta devuelve un conjunto de resultados
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    //Método para obtener un solo resultado como un array asociativo
    public function result() : array 
    {
        //Ejecutamos la sentencia SQL
        $this->execute();
        //Obtener el resultado y devolverlo como array asociativo
        //Usamos fetch() porque la consulta devuelve un solo resultado
        $resultado = $this->stmt->fetch(PDO::FETCH_ASSOC);
        if($resultado==false){
            return [];
        }
        return $resultado;
}
    //Método para asociar/enlazar un valor a un parámetro en la sentencia SQL
    public function bind($param, $value, $type = PDO::PARAM_STR) : void 
    {
        $this->stmt->bindValue($param, $value, $type);
    }
    public function lastInsertId(): int {
    return $this->dbh->lastInsertId();
    }
}